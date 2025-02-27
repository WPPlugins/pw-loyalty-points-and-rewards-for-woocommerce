<?php

defined( 'ABSPATH' ) or exit;

final class PWLPAR_Meta_Box_Points {
	public static function output( $post ) {
		if ( $post instanceof WC_Order ) {
			$order = $post;
		} else {
			$order = wc_get_order( $post->ID );
		}

		include __DIR__ . '/views/html-points.php';
	}
}
