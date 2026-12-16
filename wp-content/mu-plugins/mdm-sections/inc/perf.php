<?php
/**
 * Page speed fixes found with Lighthouse (29 Nov 2026, mobile: home 54, commercial video production 66):
 * - brand logo carousels loaded 768px PNGs for logos shown at about 150px, all eagerly: use the 300px size and lazy load;
 * - Astra's flexibility.js (an Internet Explorer flexbox polyfill) blocked rendering on every page: removed;
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mdm_perf_logo_imgs( $html ) {
	if ( ! is_string( $html ) || false === strpos( $html, 'swiper-slide-image' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'#<img([^>]*?class="swiper-slide-image"[^>]*?)\s*/?>#',
		static function ( $m ) {
			$a = preg_replace( '#(/wp-content/uploads/\d{4}/\d{2}/[^"/]+)-768x768\.(png|jpe?g|webp)#', '$1-300x300.$2', $m[1] );
			if ( false === strpos( $a, 'loading=' ) ) {
				$a .= ' loading="lazy"';
			}
			return '<img' . $a . '>';
		},
		$html
	);
}
// Elementor caches widget HTML, so the whole rendered content is filtered.
add_filter( 'elementor/frontend/the_content', 'mdm_perf_logo_imgs', 50 );
add_filter( 'the_content', 'mdm_perf_logo_imgs', 9990 );

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_dequeue_script( 'astra-flexibility' );
		wp_deregister_script( 'astra-flexibility' );
	},
	100
);

/**
 * Home header background video (16 Dec 2026): the 9.3 MB 720p file started downloading on phones as soon as the page loaded.
 * - every device gets a 960px re-encode of the same video (4.6 MB, faststart);
 * - phones show the container's existing background image instead of the video (Elementor "play on mobile" off).
 */
function mdm_perf_header_video( $html ) {
	if ( ! is_string( $html ) || false === strpos( $html, 'million_dollar_header_video_720p_v2.mp4' ) ) {
		return $html;
	}
	$html = str_replace(
		array( 'uploads\/2026\/11\/million_dollar_header_video_720p_v2.mp4', 'uploads/2026/11/million_dollar_header_video_720p_v2.mp4' ),
		array( 'uploads\/2026\/12\/million-dollar-header-video-540p.mp4', 'uploads/2026/12/million-dollar-header-video-540p.mp4' ),
		$html
	);
	return str_replace(
		array( '&quot;background_play_on_mobile&quot;:&quot;yes&quot;', '"background_play_on_mobile":"yes"' ),
		array( '&quot;background_play_on_mobile&quot;:&quot;&quot;', '"background_play_on_mobile":""' ),
		$html
	);
}
add_filter( 'elementor/frontend/the_content', 'mdm_perf_header_video', 60 );
add_filter( 'the_content', 'mdm_perf_header_video', 9991 );
