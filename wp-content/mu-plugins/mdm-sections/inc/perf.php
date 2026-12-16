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

/* WooCommerce block styles and the PayPal payment-method stylesheet are only needed on shop,
   product, cart, checkout and account pages. Everywhere else they are two extra render-blocking files. */
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! function_exists( 'is_woocommerce' ) ) {
			return;
		}
		if ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
			return;
		}
		foreach ( array( 'wc-blocks-style', 'ppcp-pwc-payment-method' ) as $h ) {
			wp_dequeue_style( $h );
		}
	},
	200
);

/**
 * Layout shift fix: the hero text fonts (Poppins, Syncopate, Inter) were found late, so the
 * text swapped fonts after first paint and pushed buttons and sections down (CLS 0.14 to 0.18).
 * Preload the exact Latin files in <head> so they are ready before the first paint.
 */
add_action( 'wp_head', function () {
	if ( is_admin() ) {
		return;
	}
	$upl   = wp_get_upload_dir();
	$files = array( 'poppins-e6a077c3.woff2', 'syncopate-9dd64382.woff2', 'syncopate-5ce37ca8.woff2' );
	foreach ( $files as $f ) {
		$rel = 'elementor/google-fonts/fonts/' . $f;
		if ( ! empty( $upl['basedir'] ) && file_exists( trailingslashit( $upl['basedir'] ) . $rel ) ) {
			echo '<link rel="preload" href="' . esc_url( trailingslashit( $upl['baseurl'] ) . $rel ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		}
	}
	// Inter (latin, variable) used by the section text; found only inside the page body before.
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<link rel="preload" href="https://fonts.gstatic.com/s/inter/v21/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1ZL7.woff2" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Serif&amp;family=Inter:wght@400;500;600;700;800&amp;display=swap">' . "\n";
}, 2 );

// Woo blocks and PayPal styles are added late (printed in the footer), so dequeue them again there.
add_action(
	'wp_footer',
	static function () {
		if ( ! function_exists( 'is_woocommerce' ) || is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
			return;
		}
		foreach ( array( 'wc-blocks-style', 'ppcp-pwc-payment-method' ) as $h ) {
			wp_dequeue_style( $h );
		}
	},
	1
);

// Portfolio grid (Elementor HTML): 133 thumbnails shared one alt text. Number them.
add_filter(
	'elementor/frontend/the_content',
	static function ( $html ) {
		if ( ! is_page( 'portfolio' ) || false === strpos( $html, 'alt="Video ad example"' ) ) {
			return $html;
		}
		$n = 0;
		return preg_replace_callback(
			'/alt="Video ad example"/',
			static function () use ( &$n ) {
				++$n;
				return 'alt="Video ad example ' . $n . ' by Million Dollar Media"';
			},
			$html
		);
	}
);
