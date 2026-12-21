<?php
add_action( 'wp_ajax_update-menu-order-tags', 'wp_cache_flush', 9999 );
add_action( 'wp_ajax_update-menu-order', 'wp_cache_flush', 9999 );
