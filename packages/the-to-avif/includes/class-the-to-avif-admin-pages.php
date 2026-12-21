<?php /** @noinspection SqlNoDataSourceInspection */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class The_To_Avif_Admin_Pages {

	public const TRANSIENT_UNREGISTERED_WEBP     = 'the_to_avif_unregistered_webp_cache';
	public const TRANSIENT_LARGE_IMAGES          = 'the_to_avif_large_images_cache';
	public const TRANSIENT_LOST_IMAGES           = 'the_to_avif_lost_images_cache';
	private const NONCE_LARGE_IMAGE_RESIZE       = 'the_to_avif_large_image_resize_nonce';
	private const NONCE_SCALED_AVIF_FIX          = 'the_to_avif_scaled_fix_nonce';
	private const AJAX_ACTION_START_RESIZE       = 'the_to_avif_large_image_resize_start';
	private const AJAX_ACTION_PROCESS_ONE        = 'the_to_avif_large_image_resize_process_one';
	private const AJAX_ACTION_RESCAN             = 'the_to_avif_large_image_resize_rescan';
	private const AJAX_ACTION_REGENERATE_ONE     = 'the_to_avif_large_image_resize_regenerate_one';
	private const AJAX_ACTION_SCALED_PROCESS_ONE = 'the_to_avif_scaled_fix_process_one';

	/**
	 * Initialize admin pages.
	 *
	 * @return void
	 */
	public static function init() : void {
		if ( is_admin() ) {
			add_action( 'admin_menu', array( self::class, 'register_admin_menu' ) );
			add_action( 'admin_enqueue_scripts', array( self::class, 'enqueue_admin_assets' ) );
			add_action( 'wp_ajax_' . self::AJAX_ACTION_START_RESIZE, array( self::class, 'ajax_large_image_resize_start' ) );
			add_action( 'wp_ajax_' . self::AJAX_ACTION_PROCESS_ONE, array( self::class, 'ajax_large_image_resize_process_one' ) );
			add_action( 'wp_ajax_' . self::AJAX_ACTION_RESCAN, array( self::class, 'ajax_large_image_resize_rescan' ) );
			add_action( 'wp_ajax_' . self::AJAX_ACTION_REGENERATE_ONE, array( self::class, 'ajax_large_image_resize_regenerate_one' ) );
			add_action( 'wp_ajax_' . self::AJAX_ACTION_SCALED_PROCESS_ONE, array( self::class, 'ajax_scaled_avif_process_one' ) );
		}
	}

	/**
	 * Register admin menu pages under Tools.
	 *
	 * @return void
	 */
	public static function register_admin_menu() : void {
		add_submenu_page(
			'tools.php',
			'WEBP Media Library',
			'WEBP Media Library',
			'manage_options',
			'the-to-avif-webp-media',
			array( self::class, 'render_media_library_page' )
		);

		add_submenu_page(
			'tools.php',
			'WEBP Orphan Thumbnails',
			'WEBP Orphan Thumbnails',
			'manage_options',
			'the-to-avif-orphan-webp',
			array( self::class, 'render_orphan_webp_page' )
		);

		add_submenu_page(
			'tools.php',
			'WEBP to AVIF Content Replace',
			'WEBP to AVIF Content',
			'manage_options',
			'the-to-avif-content-replace',
			array( self::class, 'render_content_replace_page' )
		);

		add_submenu_page(
			'tools.php',
			'Large Image Resize',
			'Large Image Resize',
			'manage_options',
			'the-to-avif-large-image-resize',
			array( self::class, 'render_large_image_resize_page' )
		);

		add_submenu_page(
			'tools.php',
			'Lost Upload Images',
			'Lost Upload Images',
			'manage_options',
			'the-to-avif-lost-images',
			array( self::class, 'render_lost_images_page' )
		);
		add_submenu_page(
			'tools.php',
			'AVIF -scaled Fix',
			'AVIF -scaled Fix',
			'manage_options',
			'the-to-avif-scaled-avif-fix',
			array( self::class, 'render_scaled_avif_fix_page' )
		);
	}

	/**
	 * Render page with WEBP attachments registered in Media Library.
	 *
	 * @return void
	 */
	public static function render_media_library_page() : void {
		self::check();

		global $wpdb;

		$restored_count = 0;
		$error_count    = 0;

		if ( isset( $_POST['the_to_avif_restored_webp'] ) ) {
			check_admin_referer( 'the_to_avif_restored_webp_action', 'the_to_avif_restored_webp_nonce' );

			$result = The_To_Avif_File_Service::get_registered_webp_attachments( 1, 1000 );
			$files  = $result['items'];

			foreach ( $files as $file ) {
				if ( empty( $file['absolute_path'] ) || ! is_string( $file['absolute_path'] ) ) {
					continue;
				}

				if ( $file['file_size'] > 0 ) {
					$absolute_path2 = $file['absolute_path'];
				} else {
					$absolute_path2 = str_replace( '.webp', '.avif', $file['absolute_path'] );
				}

				if ( ! file_exists( $absolute_path2 ) ) {
					++$error_count;
					continue;
				}

				$editor = wp_get_image_editor( $absolute_path2 );
				if ( is_wp_error( $editor ) ) {
					++$error_count;
					continue;
				}

				$absolute_path = str_replace( '.webp', '.png', $file['absolute_path'] );

				remove_all_filters( 'image_editor_output_format' );

				$save_result = $editor->save( $absolute_path, 'image/png' );
				if ( is_wp_error( $save_result ) ) {
					++$error_count;
					continue;
				}

				$result = $wpdb->update(
					$wpdb->posts,
					array(
						'guid' => str_replace( WP_CONTENT_DIR, WP_CONTENT_URL, $absolute_path ),
					),
					array(
						'ID' => $file['id'],
					)
				);

				if ( ! $result ) {
					++$error_count;
					continue;
				}

				$metadata = get_post_meta( $file['id'], '_wp_attachment_metadata', true );
				if ( empty( $metadata ) ) {
					$metadata = wp_generate_attachment_metadata( $file['id'], get_attached_file( $file['id'] ) );
				}

				$metadata['original_image'] = wp_basename( $absolute_path );

				update_post_meta( $file['id'], '_wp_attachment_metadata', $metadata );

				++$restored_count;
			}
		}

		$paged    = isset( $_GET['paged'] ) ? (int) $_GET['paged'] : 1;
		$per_page = 50;

		$result = The_To_Avif_File_Service::get_registered_webp_attachments( $paged, $per_page );

		$total = $result['total'];
		$items = $result['items'];

		$total_pages = $total > 0 ? (int) ceil( $total / $per_page ) : 1;

		?>
		<div class="wrap">
			<h1>WEBP Media Library</h1>

			<?php if ( $restored_count > 0 || $error_count > 0 ) : ?>
				<div class="notice notice-success is-dismissible">
					<p>
						<?php if ( $restored_count > 0 ) : ?>
							<?php echo esc_html( $restored_count ); ?> files restored.
						<?php endif; ?>
						<?php if ( $error_count > 0 ) : ?>
							<?php echo esc_html( $error_count ); ?> files could not be restored.
						<?php endif; ?>
					</p>
				</div>
			<?php endif; ?>

			<form method="post"
				  onsubmit="return confirm('Are you sure you want to restore all unregistered WEBP files? This action cannot be undone.');">
				<?php wp_nonce_field( 'the_to_avif_restored_webp_action', 'the_to_avif_restored_webp_nonce' ); ?>
				<p>
					<input type="submit" class="button button-primary" name="the_to_avif_restored_webp"
						   value="Restore all WEBP files"/>
				</p>
			</form>

			<table class="widefat fixed striped">
				<thead>
				<tr>
					<th>ID</th>
					<th>Preview</th>
					<th>Title</th>
					<th>File</th>
					<th>Size</th>
					<th>Date</th>
				</tr>
				</thead>
				<tbody>
				<?php if ( empty( $items ) ) : ?>
					<tr>
						<td colspan="6">No WEBP attachments found.</td>
					</tr>
				<?php else : ?>
					<?php foreach ( $items as $item ) : ?>
						<tr>
							<td><?php echo (int) $item['id']; ?></td>
							<td>
								<?php
								$thumb = wp_get_attachment_image( $item['id'], array( 80, 80 ) );
								if ( $thumb ) {
									echo $thumb;
								}
								?>
							</td>
							<td><?php echo esc_html( $item['title'] ); ?></td>
							<td>
								<a href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noreferrer">
									<?php echo esc_html( $item['relative_path'] ); ?>
								</a>
							</td>
							<td><?php echo esc_html( size_format( $item['file_size'] ) ); ?></td>
							<td><?php echo esc_html( $item['date'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
				</tbody>
			</table>

			<?php if ( $total_pages > 1 ) : ?>
				<div class="tablenav">
					<div class="tablenav-pages">
						<?php
						echo paginate_links(
							array(
								'base'      => add_query_arg( 'paged', '%#%' ),
								'format'    => '',
								'prev_text' => '&laquo;',
								'next_text' => '&raquo;',
								'total'     => $total_pages,
								'current'   => $paged,
							)
						);
						?>
					</div>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	public static function render_scaled_avif_fix_page() : void {
		self::check();

		$paged    = isset( $_GET['paged'] ) ? (int) $_GET['paged'] : 1;
		$per_page = 50;

		$result = The_To_Avif_File_Service::get_scaled_avif_attachments( $paged, $per_page );

		$total       = $result['total'];
		$total_size  = $result['total_size'];
		$items       = $result['items'];
		$total_pages = $total > 0 ? (int) ceil( $total / $per_page ) : 1;

		?>
		<div class="wrap">
			<h1>AVIF -scaled Fix</h1>
			<p>
				<strong>Total attachments:</strong>
				<?php echo (int) $total; ?>
				<br/>
				<strong>Total size:</strong>
				<?php echo esc_html( size_format( (int) $total_size ) ); ?>
			</p>

			<form id="the-to-avif-scaled-fix-form">
				<?php wp_nonce_field( self::NONCE_SCALED_AVIF_FIX, 'the_to_avif_scaled_fix_nonce' ); ?>
				<p>
					<button type="submit" class="button button-primary" id="the-to-avif-scaled-fix-start">To correct</button>
				</p>
				<div id="the-to-avif-scaled-progress" style="max-width:600px;height:16px;background:#e2e4e7;border-radius:2px;overflow:hidden;display:none">
					<div class="bar" style="height:100%;width:0;background:var(--wp-admin-theme-color,#2271b1)"></div>
				</div>
				<p id="the-to-avif-scaled-stats" style="display:none">
					Processed: <span id="the-to-avif-scaled-processed">0</span>,
					Successfully: <span id="the-to-avif-scaled-success">0</span>,
					Errors: <span id="the-to-avif-scaled-errors">0</span>.
				</p>
			</form>

			<table class="widefat fixed striped">
				<thead>
				<tr>
					<th style="width:32px">
						<label>
							<span class="screen-reader-text">All</span>
							<input type="checkbox" id="the-to-avif-scaled-check-all"/>
						</label>
					</th>
					<th>ID</th>
					<th>Original name</th>
					<th>Current path</th>
					<th>Upload date</th>
					<th>Size</th>
				</tr>
				</thead>
				<tbody>
				<?php if ( empty( $items ) ) : ?>
					<tr>
						<td colspan="6">Nothing found.</td>
					</tr>
				<?php else : ?>
					<?php foreach ( $items as $item ) : ?>
						<tr>
							<td>
								<label>
									<span class="screen-reader-text">Select This Image</span>
									<input type="checkbox" class="the-to-avif-scaled-check" data-id="<?php echo (int) $item['id']; ?>"/>
								</label>
							</td>
							<td><?php echo (int) $item['id']; ?></td>
							<td><?php echo esc_html( (string) $item['original_name'] ); ?></td>
							<td><?php echo esc_html( (string) $item['relative_path'] ); ?></td>
							<td><?php echo esc_html( (string) $item['date'] ); ?></td>
							<td><?php echo esc_html( size_format( (int) $item['file_size'] ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
				</tbody>
			</table>

			<?php if ( $total_pages > 1 ) : ?>
				<div class="tablenav">
					<div class="tablenav-pages">
						<?php
						echo paginate_links(
							array(
								'base'      => add_query_arg( 'paged', '%#%' ),
								'format'    => '',
								'prev_text' => '&laquo;',
								'next_text' => '&raquo;',
								'total'     => $total_pages,
								'current'   => $paged,
							)
						);
						?>
					</div>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	public static function ajax_scaled_avif_process_one() : void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => 'forbidden' ), 403 );
		}

		$nonce = isset( $_POST['nonce'] ) ? (string) $_POST['nonce'] : '';
		if ( ! wp_verify_nonce( $nonce, self::NONCE_SCALED_AVIF_FIX ) ) {
			wp_send_json_error( array( 'message' => 'bad_nonce' ), 400 );
		}

		$attachment_id = isset( $_POST['attachmentId'] ) ? (int) $_POST['attachmentId'] : 0;
		if ( $attachment_id <= 0 ) {
			wp_send_json_error( array( 'message' => 'bad_id' ), 400 );
		}

		$result = self::process_scaled_avif_attachment( $attachment_id );

		wp_send_json_success( $result );
	}

	private static function process_scaled_avif_attachment( int $attachment_id ) : array {
		global $wpdb;

		$attached = get_post_meta( $attachment_id, '_wp_attached_file', true );
		if ( ! is_string( $attached ) || '' === $attached ) {
			return array( 'ok' => false );
		}

		$attached = ltrim( $attached, '/' );
		$old_rel  = wp_normalize_path( $attached );

		if ( ! preg_match( '~-scaled\.avif$~i', $old_rel ) ) {
			return array( 'ok' => false );
		}

		$uploads = wp_get_upload_dir();
		$basedir = trailingslashit( $uploads['basedir'] );

		$old_abs = $basedir . $old_rel;
		if ( ! file_exists( $old_abs ) ) {
			return array( 'ok' => false );
		}

		$old_basename = basename( $old_rel );
		$new_basename = preg_replace( '~-scaled\.avif$~i', '.avif', $old_basename );
		$new_rel      = trim( dirname( $old_rel ), './' );
		$new_rel      = ( '' === $new_rel ? '' : $new_rel . '/' ) . $new_basename;
		$new_abs      = $basedir . $new_rel;

		if ( file_exists( $new_abs ) ) {
			return array( 'ok' => false );
		}

		$wpdb->query( 'START TRANSACTION' );

		$renamed = @rename( $old_abs, $new_abs );
		if ( ! $renamed ) {
			$wpdb->query( 'ROLLBACK' );
			return array( 'ok' => false );
		}

		$ok      = true;
		$actions = array();

		$like = '%' . $old_basename . '%';

		$wpdb->query(
			$wpdb->prepare(
				"UPDATE $wpdb->posts SET post_content = REPLACE(post_content, %s, %s) WHERE post_content LIKE %s",
				$old_basename,
				$new_basename,
				$like
			)
		);

		$metadata = wp_get_attachment_metadata( $attachment_id );
		if ( is_array( $metadata ) ) {
			$metadata = self::replace_in_metadata( $metadata, $old_basename, $new_basename, $old_rel, $new_rel );
			wp_update_attachment_metadata( $attachment_id, $metadata );
		}

		$r2                               = update_attached_file( $attachment_id, $new_rel );
		$actions['attached_file_updated'] = (bool) $r2;

		if ( ! $actions['attached_file_updated'] ) {
			$ok = false;
		}

		if ( ! $ok ) {
			$wpdb->query( 'ROLLBACK' );
			return array(
				'ok'      => false,
				'renamed' => false,
			);
		}

		$wpdb->query( 'COMMIT' );

		return array(
			'ok'      => true,
			'renamed' => true,
			'old'     => $old_rel,
			'new'     => $new_rel,
		);
	}

	private static function replace_in_metadata( $metadata, string $from_base, string $to_base, string $from_rel, string $to_rel ) {
		if ( is_array( $metadata ) ) {
			foreach ( $metadata as $k => $v ) {
				$metadata[ $k ] = self::replace_in_metadata( $v, $from_base, $to_base, $from_rel, $to_rel );
			}
			return $metadata;
		}
		if ( is_string( $metadata ) ) {
			return str_replace( array( $from_base, $from_rel ), array( $to_base, $to_rel ), $metadata );
		}
		return $metadata;
	}

	/**
	 * Render page for orphan WEBP files and handle deletion.
	 *
	 * @return void
	 */
	public static function render_orphan_webp_page() : void {
		self::check();

		$deleted_count = 0;
		$error_count   = 0;

		if ( isset( $_POST['the_to_avif_delete_unregistered_webp'] ) ) {
			check_admin_referer( 'the_to_avif_delete_unregistered_webp_action', 'the_to_avif_delete_unregistered_webp_nonce' );

			$files = self::get_cached_unregistered_webp_files();

			foreach ( $files as $file ) {
				if ( empty( $file['absolute_path'] ) || ! is_string( $file['absolute_path'] ) ) {
					continue;
				}

				$deleted = The_To_Avif_File_Service::delete_webp_file( $file['absolute_path'] );

				if ( $deleted ) {
					++$deleted_count;
				} else {
					++$error_count;
				}
			}

			delete_transient( self::TRANSIENT_UNREGISTERED_WEBP );
		}

		if ( isset( $_POST['the_to_avif_rescan_unregistered_webp'] ) ) {
			check_admin_referer( 'the_to_avif_rescan_unregistered_webp_action', 'the_to_avif_rescan_unregistered_webp_nonce' );
			delete_transient( self::TRANSIENT_UNREGISTERED_WEBP );
		}

		$files = self::get_cached_unregistered_webp_files();

		?>
		<div class="wrap">
			<h1>WEBP Orphan Thumbnails</h1>

			<?php if ( $deleted_count > 0 || $error_count > 0 ) : ?>
				<div class="notice notice-success is-dismissible">
					<p>
						<?php if ( $deleted_count > 0 ) : ?>
							<?php echo esc_html( $deleted_count ); ?> files deleted.
						<?php endif; ?>
						<?php if ( $error_count > 0 ) : ?>
							<?php echo esc_html( $error_count ); ?> files could not be deleted.
						<?php endif; ?>
					</p>
				</div>
			<?php endif; ?>

			<p>
				<strong>Total orphan WEBP files:</strong>
				<?php echo count( $files ); ?>
			</p>

			<form method="post">
				<?php wp_nonce_field( 'the_to_avif_rescan_unregistered_webp_action', 'the_to_avif_rescan_unregistered_webp_nonce' ); ?>
				<p>
					<input type="submit" class="button" name="the_to_avif_rescan_unregistered_webp" value="Rescan now"/>
				</p>
			</form>

			<form method="post"
				  onsubmit="return confirm('Are you sure you want to delete all unregistered WEBP files? This action cannot be undone.');">
				<?php wp_nonce_field( 'the_to_avif_delete_unregistered_webp_action', 'the_to_avif_delete_unregistered_webp_nonce' ); ?>
				<p>
					<input type="submit" class="button button-primary" name="the_to_avif_delete_unregistered_webp"
						   value="Delete all unregistered WEBP files"/>
				</p>
			</form>

			<table class="widefat fixed striped">
				<thead>
				<tr>
					<th>Relative path</th>
					<th>Size</th>
					<th>Modified</th>
				</tr>
				</thead>
				<tbody>
				<?php if ( empty( $files ) ) : ?>
					<tr>
						<td colspan="3">No orphan WEBP files found.</td>
					</tr>
				<?php else : ?>
					<?php foreach ( $files as $file ) : ?>
						<tr>
							<td>
								<a href="<?php echo esc_url( $file['url'] ); ?>" target="_blank" rel="noreferrer">
									<?php echo esc_html( $file['relative_path'] ); ?>
								</a>
							</td>
							<td><?php echo esc_html( size_format( (int) $file['file_size'] ) ); ?></td>
							<td>
								<?php
								$modified = ! empty( $file['modified_at'] ) ? (int) $file['modified_at'] : 0;
								if ( $modified > 0 ) {
									echo esc_html( gmdate( 'Y-m-d H:i:s', $modified ) );
								}
								?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}

	/**
	 * Render page to replace WEBP URLs in post content with AVIF URLs.
	 *
	 * @return void
	 */
	public static function render_content_replace_page() : void {
		self::check();

		$processed_posts = 0;
		$updated_posts   = 0;
		$error_count     = 0;

		if ( isset( $_POST['the_to_avif_replace_content_webp'] ) ) {
			check_admin_referer( 'the_to_avif_replace_content_webp_action', 'the_to_avif_replace_content_webp_nonce' );

			$result = self::replace_webp_urls_in_all_post_content();

			$processed_posts = $result['processed_posts'];
			$updated_posts   = $result['updated_posts'];
			$error_count     = $result['errors'];
		}

		$stats = self::get_content_replacement_preview_stats();

		?>
		<div class="wrap">
			<h1>WEBP to AVIF Content Replace</h1>

			<p>
				This tool will scan all posts (including block patterns) and replace image URLs ending with
				<code>.webp</code> with <code>.avif</code> inside post content.
			</p>

			<p>
				<strong>Total posts to scan:</strong>
				<?php echo $stats['total_posts']; ?>
			</p>

			<?php if ( $processed_posts > 0 || $updated_posts > 0 || $error_count > 0 ) : ?>
				<div class="notice notice-success is-dismissible">
					<p>
						Scanned posts: <?php echo $processed_posts; ?>,
						Updated posts: <?php echo $updated_posts; ?>,
						Errors: <?php echo $error_count; ?>
					</p>
				</div>
			<?php endif; ?>

			<form method="post"
				  onsubmit="return confirm('Are you sure you want to replace all .webp URLs with .avif in post content? It is recommended to make a database backup before continuing.');">
				<?php wp_nonce_field( 'the_to_avif_replace_content_webp_action', 'the_to_avif_replace_content_webp_nonce' ); ?>
				<p>
					<input type="submit" class="button button-primary" name="the_to_avif_replace_content_webp"
						   value="Replace WEBP URLs with AVIF in content"/>
				</p>
			</form>
		</div>
		<?php
	}

	/**
	 * Render page for listing and resizing large original images.
	 *
	 * @return void
	 */
	public static function render_large_image_resize_page() : void {
		self::check();

		$max_side = 2048;

		$images      = self::get_cached_large_images( $max_side );
		$total_large = count( $images );

		$paged    = isset( $_GET['paged'] ) ? (int) $_GET['paged'] : 1;
		$per_page = 50;

		$paged    = max( 1, $paged );
		$per_page = max( 1, $per_page );

		$total_pages = $total_large > 0 ? (int) ceil( $total_large / $per_page ) : 1;
		$offset      = ( $paged - 1 ) * $per_page;

		$paged_items = array_slice( $images, $offset, $per_page );

		?>
		<div class="wrap">
			<h1>Large Image Resize</h1>

			<p>
				This tool finds original images registered in the Media Library where either width or height
				is greater than <?php echo $max_side; ?> pixels, and can proportionally resize them so that
				the largest side becomes <?php echo $max_side; ?> pixels.
			</p>

			<div id="the-to-avif-large-resize-notice" class="notice notice-info" style="display:none;">
				<p id="the-to-avif-large-resize-notice-text"></p>
			</div>

			<form id="the-to-avif-large-resize-form" method="post">
				<p>
					<button type="submit" class="button button-primary" id="the-to-avif-large-resize-start">
						Resize all large originals to <?php echo $max_side; ?>px
					</button>
					<button type="button" class="button" id="the-to-avif-large-resize-stop" disabled>
						Stop
					</button>
					<button type="button" class="button" id="the-to-avif-large-resize-rescan">
						Rescan large images
					</button>
				</p>
				<p id="the-to-avif-large-resize-progress" style="margin-top: 6px;">
					Processed: <strong id="the-to-avif-large-resize-processed">0</strong>
					&nbsp;|&nbsp; Resized: <strong id="the-to-avif-large-resize-resized">0</strong>
					&nbsp;|&nbsp; Errors: <strong id="the-to-avif-large-resize-errors">0</strong>
					&nbsp;|&nbsp; Remaining: <strong id="the-to-avif-large-resize-remaining"><?php echo $total_large; ?></strong>
				</p>
			</form>

			<table class="widefat fixed striped">
				<thead>
				<tr>
					<th>ID</th>
					<th>Preview</th>
					<th>Title</th>
					<th>Dimensions</th>
					<th>File</th>
					<th>Actions</th>
				</tr>
				</thead>
				<tbody>
				<?php if ( empty( $paged_items ) ) : ?>
					<tr>
						<td colspan="5">No large images found.</td>
					</tr>
				<?php else : ?>
					<?php foreach ( $paged_items as $image ) : ?>
						<tr>
							<td><?php echo (int) $image['id']; ?></td>
							<td>
								<?php
								$thumb = wp_get_attachment_image( (int) $image['id'], array( 80, 80 ) );
								if ( $thumb ) {
									echo $thumb;
								}
								?>
							</td>
							<td><?php echo esc_html( $image['title'] ); ?></td>
							<td>
								<?php echo esc_html( (int) $image['width'] ); ?>
								&times;
								<?php echo esc_html( (int) $image['height'] ); ?>
							</td>
							<td>
								<a href="<?php echo esc_url( $image['url'] ); ?>" target="_blank" rel="noreferrer">
									<?php echo esc_html( $image['relative_path'] ); ?>
								</a>
							</td>
							<td>
								<button type="button"
										class="button the-to-avif-regenerate-one"
										data-attachment-id="<?php echo (int) $image['id']; ?>">
									Regenerate
								</button>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
				</tbody>
			</table>

			<?php if ( $total_pages > 1 ) : ?>
				<div class="tablenav">
					<div class="tablenav-pages">
						<?php
						echo paginate_links(
							array(
								'base'      => add_query_arg( 'paged', '%#%' ),
								'format'    => '',
								'prev_text' => '&laquo;',
								'next_text' => '&raquo;',
								'total'     => $total_pages,
								'current'   => $paged,
							)
						);
						?>
					</div>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render page for listing and managing lost images in uploads.
	 *
	 * @return void
	 */
	public static function render_lost_images_page() : void {
		self::check();

		$deleted_count = 0;
		$error_count   = 0;
		$errors        = array();

		if ( isset( $_POST['the_to_avif_delete_lost_images'] ) ) {
			check_admin_referer( 'the_to_avif_delete_lost_images_action', 'the_to_avif_delete_lost_images_nonce' );

			$files = self::get_cached_lost_images();

			foreach ( $files as $file ) {
				if ( empty( $file['absolute_path'] ) || ! is_string( $file['absolute_path'] ) ) {
					continue;
				}
				$result = The_To_Avif_File_Service::delete_lost_image_file( $file['absolute_path'] );
				if ( ! empty( $result['ok'] ) ) {
					++$deleted_count;
				} else {
					++$error_count;
					$code     = isset( $result['error'] ) ? (string) $result['error'] : 'unknown_error';
					$errors[] = array(
						'path'  => $file['absolute_path'],
						'error' => $code,
					);
				}
			}

			delete_transient( self::TRANSIENT_LOST_IMAGES );
		}

		if ( isset( $_POST['the_to_avif_rescan_lost_images'] ) ) {
			check_admin_referer( 'the_to_avif_rescan_lost_images_action', 'the_to_avif_rescan_lost_images_nonce' );
			delete_transient( self::TRANSIENT_LOST_IMAGES );
		}

		$files = self::get_cached_lost_images();

		?>
		<div class="wrap">
			<h1>Lost Upload Images</h1>

			<?php if ( $deleted_count > 0 || $error_count > 0 ) : ?>
				<div class="notice notice-info is-dismissible">
					<p>
						Files deleted: <?php echo $deleted_count; ?>.
						Errors: <?php echo $error_count; ?>.
					</p>
					<?php if ( ! empty( $errors ) ) : ?>
						<ul style="margin-left: 20px;">
							<?php foreach ( $errors as $err ) : ?>
								<li><?php echo esc_html( $err['path'] . ' — ' . $err['error'] ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<p>
				<strong>Total lost images:</strong>
				<?php echo count( $files ); ?>
			</p>

			<form method="post" style="margin-bottom: 10px;">
				<?php wp_nonce_field( 'the_to_avif_rescan_lost_images_action', 'the_to_avif_rescan_lost_images_nonce' ); ?>
				<button type="submit" class="button">Rescan</button>
			</form>

			<form method="post" style="display: inline-block;"
				  onsubmit="return confirm('Are you sure you want to delete all lost images? It is recommended to export the list first. This action is irreversible.');">
				<?php wp_nonce_field( 'the_to_avif_delete_lost_images_action', 'the_to_avif_delete_lost_images_nonce' ); ?>
				<button type="submit" name="the_to_avif_delete_lost_images" value="1" class="button button-primary">
					Delete all lost images
				</button>
			</form>

			<table class="widefat fixed striped" style="margin-top: 16px;">
				<thead>
				<tr>
					<th>File name</th>
					<th>Path</th>
					<th>Size</th>
					<th>Date modified (GMT)</th>
				</tr>
				</thead>
				<tbody>
				<?php if ( empty( $files ) ) : ?>
					<tr>
						<td colspan="4">The lost images have not been found.</td>
					</tr>
				<?php else : ?>
					<?php foreach ( $files as $file ) : ?>
						<tr>
							<td><?php echo esc_html( basename( (string) $file['relative_path'] ) ); ?></td>
							<td>
								<a href="<?php echo esc_url( (string) $file['url'] ); ?>" target="_blank" rel="noreferrer">
									<?php echo esc_html( (string) $file['relative_path'] ); ?>
								</a>
							</td>
							<td><?php echo esc_html( size_format( (int) $file['file_size'] ) ); ?></td>
							<td>
								<?php
								$modified = ! empty( $file['modified_at'] ) ? (int) $file['modified_at'] : 0;
								echo $modified > 0 ? esc_html( gmdate( 'Y-m-d H:i:s', $modified ) ) : '';
								?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}

	/**
	 * Enqueue assets for admin pages.
	 *
	 * @return void
	 */
	public static function enqueue_admin_assets() : void {
		if ( ! is_admin() ) {
			return;
		}

		$page = isset( $_GET['page'] ) ? (string) $_GET['page'] : '';

		if ( 'the-to-avif-large-image-resize' === $page ) {
			$js_rel  = 'assets/large-image-resize.js';
			$css_rel = 'assets/admin.css';

			$js_file  = THE_TO_AVIF_PLUGIN_DIR . $js_rel;
			$css_file = THE_TO_AVIF_PLUGIN_DIR . $css_rel;

			$js_ver  = file_exists( $js_file ) ? (string) filemtime( $js_file ) : '1';
			$css_ver = file_exists( $css_file ) ? (string) filemtime( $css_file ) : '1';

			wp_enqueue_script(
				'the-to-avif-large-image-resize',
				plugins_url( $js_rel, THE_TO_AVIF_PLUGIN_FILE ),
				array(),
				$js_ver,
				true
			);

			wp_enqueue_style(
				'the-to-avif-admin',
				plugins_url( $css_rel, THE_TO_AVIF_PLUGIN_FILE ),
				array(),
				$css_ver
			);

			wp_localize_script(
				'the-to-avif-large-image-resize',
				'TheToAvifLargeImageResize',
				array(
					'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
					'nonce'       => wp_create_nonce( self::NONCE_LARGE_IMAGE_RESIZE ),
					'maxSide'     => 2048,
					'concurrency' => 10,
					'actions'     => array(
						'start'         => self::AJAX_ACTION_START_RESIZE,
						'processOne'    => self::AJAX_ACTION_PROCESS_ONE,
						'rescan'        => self::AJAX_ACTION_RESCAN,
						'regenerateOne' => self::AJAX_ACTION_REGENERATE_ONE,
					),
				)
			);
			return;
		}

		if ( 'the-to-avif-scaled-avif-fix' === $page ) {
			$js_rel  = 'assets/scaled-avif-fix.js';
			$css_rel = 'assets/admin.css';

			$js_file  = THE_TO_AVIF_PLUGIN_DIR . $js_rel;
			$css_file = THE_TO_AVIF_PLUGIN_DIR . $css_rel;

			$js_ver  = file_exists( $js_file ) ? (string) filemtime( $js_file ) : '1';
			$css_ver = file_exists( $css_file ) ? (string) filemtime( $css_file ) : '1';

			wp_enqueue_script(
				'the-to-avif-scaled-avif-fix',
				plugins_url( $js_rel, THE_TO_AVIF_PLUGIN_FILE ),
				array(),
				$js_ver,
				true
			);

			wp_enqueue_style(
				'the-to-avif-admin',
				plugins_url( $css_rel, THE_TO_AVIF_PLUGIN_FILE ),
				array(),
				$css_ver
			);

			wp_localize_script(
				'the-to-avif-scaled-avif-fix',
				'TheToAvifScaledFix',
				array(
					'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
					'nonce'       => wp_create_nonce( self::NONCE_SCALED_AVIF_FIX ),
					'concurrency' => 8,
					'action'      => self::AJAX_ACTION_SCALED_PROCESS_ONE,
				)
			);
		}
	}

	/**
	 * AJAX: Start large image resize run (return queue IDs).
	 *
	 * @return void
	 */
	public static function ajax_large_image_resize_start() : void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => 'Forbidden' ), 403 );
		}

		check_ajax_referer( self::NONCE_LARGE_IMAGE_RESIZE, 'nonce' );

		$max_side = isset( $_POST['maxSide'] ) ? (int) $_POST['maxSide'] : 2048;
		$max_side = max( 1, $max_side );

		$images = self::get_cached_large_images( $max_side );
		$ids    = array();

		foreach ( $images as $image ) {
			if ( empty( $image['id'] ) ) {
				continue;
			}

			$id = (int) $image['id'];

			if ( $id <= 0 ) {
				continue;
			}

			$ids[] = $id;
		}

		wp_send_json_success(
			array(
				'ids'       => $ids,
				'total'     => count( $ids ),
				'processed' => 0,
				'resized'   => 0,
				'errors'    => 0,
			)
		);
	}

	/**
	 * AJAX: Resize a single original image.
	 *
	 * @return void
	 */
	public static function ajax_large_image_resize_process_one() : void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => 'Forbidden' ), 403 );
		}

		check_ajax_referer( self::NONCE_LARGE_IMAGE_RESIZE, 'nonce' );

		$max_side = isset( $_POST['maxSide'] ) ? (int) $_POST['maxSide'] : 2048;
		$max_side = max( 1, $max_side );

		$attachment_id = isset( $_POST['attachmentId'] ) ? (int) $_POST['attachmentId'] : 0;

		if ( $attachment_id <= 0 ) {
			wp_send_json_error( array( 'message' => 'Invalid attachmentId' ), 400 );
		}

		$resized = The_To_Avif_File_Service::resize_original_image( $attachment_id, $max_side );

		wp_send_json_success(
			array(
				'attachmentId' => $attachment_id,
				'resized'      => true === $resized,
			)
		);
	}

	/**
	 * AJAX: Rescan list of large original images and reset cache.
	 *
	 * @return void
	 */
	public static function ajax_large_image_resize_rescan() : void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => 'Forbidden' ), 403 );
		}

		check_ajax_referer( self::NONCE_LARGE_IMAGE_RESIZE, 'nonce' );

		$max_side = isset( $_POST['maxSide'] ) ? (int) $_POST['maxSide'] : 2048;
		$max_side = max( 1, $max_side );

		delete_transient( self::TRANSIENT_LARGE_IMAGES );

		$images = self::get_cached_large_images( $max_side );
		$ids    = array();

		foreach ( $images as $image ) {
			if ( empty( $image['id'] ) ) {
				continue;
			}

			$id = (int) $image['id'];

			if ( $id <= 0 ) {
				continue;
			}

			$ids[] = $id;
		}

		wp_send_json_success(
			array(
				'ids'       => $ids,
				'total'     => count( $ids ),
				'processed' => 0,
				'resized'   => 0,
				'errors'    => 0,
			)
		);
	}

	/**
	 * AJAX: Regenerate (resize) a single image and return debug info.
	 *
	 * @return void
	 */
	public static function ajax_large_image_resize_regenerate_one() : void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => 'Forbidden' ), 403 );
		}

		check_ajax_referer( self::NONCE_LARGE_IMAGE_RESIZE, 'nonce' );

		$max_side = isset( $_POST['maxSide'] ) ? (int) $_POST['maxSide'] : 2048;
		$max_side = max( 1, $max_side );

		$attachment_id = isset( $_POST['attachmentId'] ) ? (int) $_POST['attachmentId'] : 0;

		if ( $attachment_id <= 0 ) {
			wp_send_json_error( array( 'message' => 'Invalid attachmentId' ), 400 );
		}

		$result = The_To_Avif_File_Service::resize_original_image_with_debug( $attachment_id, $max_side );

		delete_transient( self::TRANSIENT_LARGE_IMAGES );

		wp_send_json_success(
			array(
				'ok'           => ! empty( $result['ok'] ),
				'attachmentId' => $attachment_id,
				'debug'        => isset( $result['debug'] ) && is_array( $result['debug'] ) ? $result['debug'] : array(),
			)
		);
	}

	/**
	 * Get cached list of unregistered WEBP files using transients.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function get_cached_unregistered_webp_files() : array {
		$cached = get_transient( self::TRANSIENT_UNREGISTERED_WEBP );

		if ( is_array( $cached ) ) {
			return $cached;
		}

		$files = The_To_Avif_File_Service::get_unregistered_webp_files();

		set_transient( self::TRANSIENT_UNREGISTERED_WEBP, $files, 30 * MINUTE_IN_SECONDS );

		return $files;
	}

	/**
	 * Get cached list of lost images using transients.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function get_cached_lost_images() : array {
		$cached = get_transient( self::TRANSIENT_LOST_IMAGES );

		if ( is_array( $cached ) ) {
			return $cached;
		}

		$files = The_To_Avif_File_Service::get_unregistered_image_files();

		set_transient( self::TRANSIENT_LOST_IMAGES, $files, 30 * MINUTE_IN_SECONDS );

		return $files;
	}

	/**
	 * Get cached list of large original images using transients.
	 *
	 * @param int $max_side Maximum side length.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function get_cached_large_images( int $max_side ) : array {
		$cached = get_transient( self::TRANSIENT_LARGE_IMAGES );

		if ( is_array( $cached ) ) {
			return $cached;
		}

		$images = The_To_Avif_File_Service::find_large_original_images( $max_side );

		set_transient( self::TRANSIENT_LARGE_IMAGES, $images, 30 * MINUTE_IN_SECONDS );

		return $images;
	}

	/**
	 * Replace WEBP URLs with AVIF URLs in post content for all relevant posts.
	 *
	 * @return array{processed_posts: int, updated_posts: int, errors: int}
	 */
	private static function replace_webp_urls_in_all_post_content() : array {
		global $wpdb;

		$post_types = get_post_types();

		$excluded = array(
			'attachment',
			'nav_menu_item',
			'custom_css',
			'customize_changeset',
			'oembed_cache',
			'user_request',
			'revision',
		);

		$target_types = array();

		foreach ( $post_types as $type ) {
			if ( in_array( $type, $excluded, true ) ) {
				continue;
			}

			$target_types[] = $type;
		}

		if ( empty( $target_types ) ) {
			return array(
				'processed_posts' => 0,
				'updated_posts'   => 0,
				'errors'          => 0,
			);
		}

		$placeholders = implode(
			',',
			array_fill( 0, count( $target_types ), '%s' )
		);

		$post_ids = $wpdb->get_col(
			$wpdb->prepare(
				"
					SELECT ID
					FROM {$wpdb->posts}
					WHERE post_type IN ($placeholders)
				",
				$target_types
			)
		);

		if ( empty( $post_ids ) ) {
			return array(
				'processed_posts' => 0,
				'updated_posts'   => 0,
				'errors'          => 0,
			);
		}

		$processed_posts = 0;
		$updated_posts   = 0;
		$error_count     = 0;

		$chunks = array_chunk( $post_ids, 100 );

		foreach ( $chunks as $chunk ) {
			foreach ( $chunk as $post_id ) {
				$post_id = (int) $post_id;

				if ( $post_id <= 0 ) {
					continue;
				}

				++$processed_posts;

				$content = get_post_field( 'post_content', $post_id );

				if ( ! is_string( $content ) || '' === $content ) {
					continue;
				}

				$replaced_content = self::replace_webp_urls_in_string( $content );

				if ( $replaced_content === $content ) {
					continue;
				}

				$update_result = wp_update_post(
					array(
						'ID'           => $post_id,
						'post_content' => wp_slash( $replaced_content ),
					),
					true
				);

				if ( is_wp_error( $update_result ) ) {
					++$error_count;
					continue;
				}

				++$updated_posts;
			}
		}

		return array(
			'processed_posts' => $processed_posts,
			'updated_posts'   => $updated_posts,
			'errors'          => $error_count,
		);
	}

	/**
	 * Get preview stats for content replacement page.
	 *
	 * @return array{total_posts: int}
	 */
	private static function get_content_replacement_preview_stats() : array {
		global $wpdb;

		$post_types = get_post_types();

		$excluded = array(
			'attachment',
			'nav_menu_item',
			'custom_css',
			'customize_changeset',
			'oembed_cache',
			'user_request',
			'revision',
		);


		$target_types = array();

		foreach ( $post_types as $type ) {
			if ( in_array( $type, $excluded, true ) ) {
				continue;
			}

			$target_types[] = $type;
		}

		if ( empty( $target_types ) ) {
			return array(
				'total_posts' => 0,
			);
		}

		$placeholders = implode(
			',',
			array_fill( 0, count( $target_types ), '%s' )
		);

		$total_posts = (int) $wpdb->get_var(
			$wpdb->prepare(
				"
					SELECT COUNT(1)
					FROM $wpdb->posts
					WHERE post_type IN ($placeholders)
				",
				$target_types
			)
		);

		return array(
			'total_posts' => $total_posts,
		);
	}

	/**
	 * Replace all .webp URL endings in a content string with .avif.
	 *
	 * @param string $content Content string.
	 *
	 * @return string
	 */
	private static function replace_webp_urls_in_string( string $content ) : string {
		return preg_replace( '~\.webp(?=(["\'\s,]))~i', '.avif', $content );
	}

	private static function check() : void {
		if ( ! current_user_can( 'manage_options' ) ) {
			/** @noinspection ForgottenDebugOutputInspection */
			wp_die( 'You do not have sufficient permissions to access this page.' );
		}
	}
}
