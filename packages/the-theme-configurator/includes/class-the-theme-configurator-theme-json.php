<?php /** @noinspection ReturnTypeCanBeDeclaredInspection, PhpMissingReturnTypeInspection */

final class The_Theme_Configurator_Theme_JSON extends WP_Theme_JSON {
	protected static function remove_keys_not_in_schema( $tree, $schema ) {
		return $tree;
	}
}
