<?php
/**
 * Page speed fixes found with Lighthouse (29 Nov 2026, mobile: home 54, commercial video production 66):
 * - brand logo carousels loaded 768px PNGs for logos shown at about 150px, all eagerly: use the 300px size and lazy load;
 * - Astra's flexibility.js (an Internet Explorer flexbox polyfill) blocked rendering on every page: removed;
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'elementor/widget/render_content',
	static function ( $html, $widget ) {
		if ( ! is_string( $html ) || false === strpos( $html, 'swiper-slide-image' ) ) {
			return $html;
		}
		return preg_replace_callback(
			'#<img([^>]*class="swiper-slide-image"[^>]*)>#',
			static function ( $m ) {
				$a = preg_replace( '#(/wp-content/uploads/\d{4}/\d{2}/[^"/]+)-768x768\.(png|jpe?g|webp)#', '$1-300x300.$2', $m[1] );
				if ( false === strpos( $a, 'loading=' ) ) {
					$a .= ' loading="lazy"';
				}
				return '<img' . $a . '>';
			},
			$html
		);
	},
	10,
	2
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_dequeue_script( 'astra-flexibility' );
		wp_deregister_script( 'astra-flexibility' );
	},
	100
);
