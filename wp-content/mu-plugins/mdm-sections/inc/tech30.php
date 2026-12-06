<?php
/**
 * Technical fixes from the 30 Nov 2026 crawl, applied to the final HTML of every front-end page:
 * - house style: no en dashes or em dashes in visible text, meta tags or JSON-LD ("24–48" becomes "24 to 48");
 * - every image gets alt text (from its file name when the template left it empty);
 * - the public users REST endpoint is closed to visitors (it listed staff names).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mdm_fix_dashes_text( $t ) {
	if ( false === strpos( $t, "\u{2013}" ) && false === strpos( $t, "\u{2014}" ) && false === strpos( $t, '&ndash;' ) && false === strpos( $t, '&#8211;' ) && false === strpos( $t, '&mdash;' ) && false === strpos( $t, '&#8212;' ) && false === strpos( $t, '–' ) && false === strpos( $t, '—' ) ) {
		return $t;
	}
	$d = '(?:\x{2013}|\x{2014}|&ndash;|&#8211;|&mdash;|&#8212;|\\\\u2013|\\\\u2014)';
	// Ranges: "24–48", "$40–$80", "3–5 days" -> "24 to 48".
	$t = preg_replace( '/([\d%kKmM])\s*' . $d . '\s*(\$?\d)/u', '$1 to $2', $t );
	// Separators between words: "dead – YOU" -> "dead, YOU".
	$t = preg_replace( '/\s+' . $d . '\s+/u', ', ', $t );
	// Anything left.
	return preg_replace( '/' . $d . '/u', '-', $t );
}

function mdm_fix_alt( $img ) {
	if ( preg_match( '/\salt="[^"]+"/', $img ) || false !== strpos( $img, 'facebook.com/tr' ) ) {
		return $img;
	}
	$alt = '';
	if ( preg_match( '/\s(?:data-src|src)="([^"]+)"/', $img, $m ) && function_exists( 'mdm_seo_alt_from' ) ) {
		$alt = mdm_seo_alt_from( $m[1] );
	}
	if ( ! $alt ) {
		$alt = 'Million Dollar Media';
	}
	$img = preg_replace( '/\salt=""/', '', $img );
	return preg_replace( '/^<img\b/i', '<img alt="' . esc_attr( $alt ) . '"', $img );
}

function mdm_fix_html( $html ) {
	if ( ! is_string( $html ) || false === stripos( $html, '<html' ) ) {
		return $html;
	}
	// Split into script/style blocks and the rest; JSON-LD is fixed, other scripts and styles are left alone.
	$parts = preg_split( '#(<script\b[^>]*>.*?</script>|<style\b[^>]*>.*?</style>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $parts as $i => $p ) {
		if ( 1 === $i % 2 ) {
			if ( false !== stripos( substr( $p, 0, 60 ), 'application/ld+json' ) ) {
				$parts[ $i ] = mdm_fix_dashes_text( $p );
			}
			continue;
		}
		$p           = preg_replace_callback( '#<img\b[^>]*>#i', static function ( $m ) { return mdm_fix_alt( $m[0] ); }, $p );
		$parts[ $i ] = mdm_fix_dashes_text( $p );
	}
	// Official company profiles replace the old personal profile links in Elementor social icon widgets.
	return str_replace(
		array( 'https://www.facebook.com/vaishali.joshi.658637', 'https://www.linkedin.com/in/vaishali-joshi-milliondollarmedia' ),
		array( 'https://www.facebook.com/profile.php?id=61583427835259', 'https://www.linkedin.com/company/milliondollarmedia' ),
		implode( '', $parts )
	);
}

add_action(
	'template_redirect',
	static function () {
		if ( is_admin() || is_feed() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || 'GET' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : 'GET' ) ) { // phpcs:ignore
			return;
		}
		ob_start( 'mdm_fix_html' );
	},
	2
);

// Visitors cannot list users through the REST API (names of staff accounts). Logged-in editors still can.
add_filter(
	'rest_endpoints',
	static function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);

// Author archives of accounts with no published posts (old staff and test accounts) redirect to the blog.
add_action(
	'template_redirect',
	static function () {
		if ( is_author() ) {
			$a = get_queried_object();
			if ( ! $a || ! count_user_posts( (int) $a->ID, 'post', true ) ) {
				wp_safe_redirect( home_url( '/blogs/' ), 301 );
				exit;
			}
		}
	},
	1
);
