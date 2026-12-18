<?php
/**
 * /llms-full.txt: clean text of the most important pages for AI assistants (built daily from the live pages).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mdm_llms_full_paths() {
	$p = array( '/', '/our-story/', '/video-ad-agency/', '/video-marketing-agency/', '/commercial-video-production/', '/ecommerce-video-ads/', '/ugc-ad-agency/', '/ai-video-ads/', '/ugc-ads-examples/', '/what-is-a-vsl/', '/vsl-production/', '/tiktok-video-ads/', '/youtube-video-ads/', '/how-much-do-video-ads-cost/', '/video-ad-cost-calculator/', '/video-ad-agency-vs-freelancer/', '/med-spa-video-ads/', '/skincare-video-ads/', '/supplement-video-ads/', '/video-production/', '/video-production/texas/', '/video-production/florida/', '/video-production/new-york-ny/', '/video-production/los-angeles-ca/', '/real-estate-video-marketing/', '/hvac-video-marketing-services/', '/plumbing-video-production/', '/home-service-business/', '/solar/', '/saas/', '/strategic-video-marketing-for-coaches/', '/agency-owners/', '/case-studies/', '/case-studies/lead-generation/', '/case-studies/ecommerce/', '/portfolio/', '/facebook-ad-creatives-mastermind/', '/content-creation-agency/', '/social-media-video-production/', '/video-editing-services/', '/ad-creative-agency/', '/testimonial-video-ads/', '/animated-video-production/', '/ctv-ads/', '/sizzle-reel/', '/international/', '/video-ad-agency/uk/', '/video-ad-agency/australia/', '/video-ad-agency/canada/', '/video-ad-agency/germany/', '/video-ad-agency/uae/' );
	foreach ( get_posts( array( 'numberposts' => 14, 'post_status' => 'publish' ) ) as $post ) {
		$p[] = wp_make_link_relative( get_permalink( $post ) );
	}
	return array_values( array_unique( $p ) );
}

function mdm_llms_text_from_html( $h ) {
	if ( preg_match( '#<title>(.*?)</title>#s', $h, $t ) ) {
		$title = html_entity_decode( trim( $t[1] ), ENT_QUOTES, 'UTF-8' );
	} else {
		$title = '';
	}
	$body = preg_match( '#<body[^>]*>(.*)</body>#s', $h, $b ) ? $b[1] : $h;
	$body = preg_replace( '#<(script|style|noscript|svg|form|iframe|header|footer|nav)\b[^>]*>.*?</\1>#is', ' ', $body );
	$body = preg_replace( '#<h([1-3])[^>]*>#i', "\n\n## ", $body );
	$body = preg_replace( '#</h[1-6]>#i', "\n", $body );
	$body = preg_replace( '#<li[^>]*>#i', "\n- ", $body );
	$body = preg_replace( '#<(p|div|section|tr|br|summary|details)\b[^>]*>#i', "\n", $body );
	$txt  = html_entity_decode( wp_strip_all_tags( $body ), ENT_QUOTES, 'UTF-8' );
	$txt  = preg_replace( "/[ \t\x{00A0}]+/u", ' ', $txt );
	$txt  = preg_replace( "/\n\s*\n\s*\n+/", "\n\n", preg_replace( "/\n /", "\n", $txt ) );
	$out  = array();
	foreach ( explode( "\n", $txt ) as $line ) { // drop UI noise: very short lines that are not headings or list items
		$line = trim( $line );
		if ( '' === $line || ( strlen( $line ) < 25 && 0 !== strpos( $line, '## ' ) && 0 !== strpos( $line, '- ' ) ) ) {
			if ( '' === $line ) {
				$out[] = '';
			}
			continue;
		}
		$out[] = $line;
	}
	$txt = trim( preg_replace( "/\n{3,}/", "\n\n", implode( "\n", $out ) ) );
	return array( $title, function_exists( 'mdm_fix_dashes_text' ) ? mdm_fix_dashes_text( $txt ) : $txt );
}

function mdm_llms_full_build() {
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore
	}
	$doc  = "# Million Dollar Media: full text of the main pages\n\n";
	$doc .= '> ' . ( function_exists( 'mdm_brand_sentence' ) ? mdm_brand_sentence() : 'Million Dollar Media is a video ad agency.' ) . "\n\n";
	$doc .= 'Built: ' . gmdate( 'j F Y' ) . '. Short version: ' . home_url( '/llms.txt' ) . "\n\n";
	$n = 0;
	foreach ( mdm_llms_full_paths() as $p ) {
		$r = wp_remote_get( home_url( $p ), array( 'timeout' => 25, 'headers' => array( 'User-Agent' => 'MDM llms-full builder' ) ) );
		if ( is_wp_error( $r ) || 200 !== wp_remote_retrieve_response_code( $r ) ) {
			continue;
		}
		list( $title, $txt ) = mdm_llms_text_from_html( wp_remote_retrieve_body( $r ) );
		$doc .= "\n---\n\n# " . $title . "\nURL: " . home_url( $p ) . "\n\n" . $txt . "\n";
		$n++;
	}
	if ( $n > 5 ) {
		update_option( 'mdm_llms_full', $doc, false );
	}
	return $n;
}

add_action( 'mdm_llms_full_cron', 'mdm_llms_full_build' );
add_action(
	'init',
	static function () {
		if ( ! wp_next_scheduled( 'mdm_llms_full_cron' ) ) {
			wp_schedule_event( time() + 300, 'daily', 'mdm_llms_full_cron' );
		}
		$path = isset( $_SERVER['REQUEST_URI'] ) ? strtok( (string) $_SERVER['REQUEST_URI'], '?' ) : ''; // phpcs:ignore
		if ( '/llms-full.txt' !== $path ) {
			return;
		}
		$doc = (string) get_option( 'mdm_llms_full' );
		if ( '' === $doc ) {
			wp_safe_redirect( home_url( '/llms.txt' ), 302 );
			exit;
		}
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		echo $doc; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	},
	0
);

// Admins can rebuild it on demand (used after deploys).
add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'mdm/v1',
			'/llms-full-build',
			array(
				'methods'             => 'POST',
				'permission_callback' => static function () { return current_user_can( 'manage_options' ); },
				'callback'            => static function () { return array( 'pages' => mdm_llms_full_build(), 'bytes' => strlen( (string) get_option( 'mdm_llms_full' ) ) ); },
			)
		);
	}
);
