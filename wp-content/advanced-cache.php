<?php
/**
 * Serve cached HTML for anonymous visitors before WordPress bootstraps.
 */

if ( PHP_SAPI === 'cli' ) {
	return;
}

if ( ! defined( 'WP_CONTENT_DIR' ) ) {
	return;
}

if ( ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) !== 'GET' ) {
	return;
}

$uri = $_SERVER['REQUEST_URI'] ?? '/';

// Agents asking for Markdown (Accept: text/markdown or ?format=markdown) get it from WordPress, never cached HTML.
if ( false !== stripos( $_SERVER['HTTP_ACCEPT'] ?? '', 'markdown' ) || false !== strpos( $uri, 'format=markdown' ) ) {
	return;
}
$exclude = array( '/wp-admin', '/wp-login', '/cart', '/checkout', '/my-account', 'add-to-cart', '/wp-json' );

foreach ( $exclude as $path ) {
	if ( false !== stripos( $uri, $path ) ) {
		return;
	}
}

// Never serve cached pages to logged-in users (cookie is "wordpress_logged_in_<hash>") or shoppers.
if ( ! empty( $_COOKIE['woocommerce_items_in_cart'] ) ) {
	return;
}
foreach ( array_keys( $_COOKIE ) as $cookie_name ) {
	if ( 0 === strpos( $cookie_name, 'wordpress_logged_in_' ) || 0 === strpos( $cookie_name, 'wp-postpass_' ) ) {
		return;
	}
}

$cache_dir = WP_CONTENT_DIR . '/cache/page-cache';
$cache_key = md5( ( $_SERVER['HTTP_HOST'] ?? '' ) . $uri );
$cache_file = $cache_dir . '/' . $cache_key . '.html';
$cache_ttl = 3600;

if ( is_readable( $cache_file ) && ( time() - filemtime( $cache_file ) ) < $cache_ttl ) {
	header( 'Content-Type: text/html; charset=UTF-8' );
	header( 'X-Page-Cache: HIT' );
	header( 'Vary: Accept' );
	$mdm_host = 'https://' . ( $_SERVER['HTTP_HOST'] ?? 'milliondollarmedia.us' );
	$mdm_path = strtok( $uri, '?' );
	header( 'Link: <' . $mdm_host . '/llms.txt>; rel="describedby"; type="text/markdown", <' . $mdm_host . '/llms-full.txt>; rel="describedby"; type="text/plain", <' . $mdm_host . $mdm_path . '?format=markdown>; rel="alternate"; type="text/markdown"' );
	readfile( $cache_file );
	exit;
}
