<?php
/**
 * Internal link boost (17 Dec 2026).
 *
 * Search Console (14 Sep to 14 Dec): /video-ad-production/ has 209 impressions at position 14 to 20
 * and /ctv-ads/ has 221 impressions at position 10 to 25, but the crawl found only 10 and 5 internal
 * links to them. The Los Angeles page, linked from every page, was ranking for "video ad production"
 * and "advertising video production" instead. This adds "Related" links from the main service
 * landing pages to those two pages. The footer column also lists them (inc/footer.php).
 *
 * @package MDM_Sections
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		$add = array(
			'los-angeles-ca'                => array( array( '/video-ad-production/', 'Video ad production' ), array( '/commercial-video-production/', 'Commercial video production' ) ),
			'commercial-video-production'   => array( array( '/video-ad-production/', 'Video ad production' ), array( '/ctv-ads/', 'CTV ads' ) ),
			'video-marketing-agency'        => array( array( '/video-ad-production/', 'Video ad production' ), array( '/youtube-video-ads/', 'YouTube video ads' ), array( '/ctv-ads/', 'CTV ads' ), array( '/content-creation-agency/', 'Content creation agency' ), array( '/social-media-video-production/', 'Social media video production' ) ),
			'ugc-ad-agency'                 => array( array( '/video-ad-production/', 'Video ad production' ), array( '/tiktok-video-ads/', 'TikTok video ads' ), array( '/social-media-video-production/', 'Social media video production' ), array( '/content-creation-agency/', 'Content creation agency' ) ),
			'ad-creative-agency'            => array( array( '/video-ad-production/', 'Video ad production' ), array( '/vsl-production/', 'VSL production' ), array( '/ctv-ads/', 'CTV ads' ), array( '/content-creation-agency/', 'Content creation agency' ) ),
			'social-media-video-production' => array( array( '/video-ad-production/', 'Video ad production' ), array( '/tiktok-video-ads/', 'TikTok video ads' ), array( '/youtube-video-ads/', 'YouTube video ads' ), array( '/content-creation-agency/', 'Content creation agency' ) ),
			'content-creation-agency'       => array( array( '/social-media-video-production/', 'Social media video production' ), array( '/video-ad-production/', 'Video ad production' ) ),
			'ctv-ads'                       => array( array( '/video-ad-production/', 'Video ad production' ), array( '/youtube-video-ads/', 'YouTube video ads' ), array( '/commercial-video-production/', 'Commercial video production' ) ),
		);
		foreach ( $add as $slug => $links ) {
			if ( empty( $pages[ $slug ] ) ) {
				continue;
			}
			$rel  = isset( $pages[ $slug ]['related'] ) ? (array) $pages[ $slug ]['related'] : array();
			$have = array();
			foreach ( $rel as $r ) {
				$have[ untrailingslashit( strtok( (string) $r[0], '#' ) ) ] = true;
			}
			foreach ( array_reverse( $links ) as $l ) {
				if ( empty( $have[ untrailingslashit( $l[0] ) ] ) ) {
					array_unshift( $rel, $l );
				}
			}
			$pages[ $slug ]['related'] = $rel;
		}
		return $pages;
	},
	60
);

/*
 * Breadcrumb fix (17 Dec 2026). URL Inspection reported every breadcrumb as "Unnamed item": the
 * ListItems carried their name only inside "item" and positions were strings. Runs last, after
 * Rank Math adds its trail, so each ListItem gets a top-level name, an item URL and an integer position.
 */
add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( ! is_array( $data ) ) {
			return $data;
		}
		foreach ( $data as $k => $node ) {
			if ( ! is_array( $node ) || 'BreadcrumbList' !== ( $node['@type'] ?? '' ) || empty( $node['itemListElement'] ) || ! is_array( $node['itemListElement'] ) ) {
				continue;
			}
			$items = array_values( $node['itemListElement'] );
			foreach ( $items as $i => $it ) {
				if ( ! is_array( $it ) ) {
					continue;
				}
				$item = $it['item'] ?? '';
				$name = $it['name'] ?? ( is_array( $item ) ? ( $item['name'] ?? '' ) : '' );
				$url  = is_array( $item ) ? ( $item['@id'] ?? ( $item['url'] ?? '' ) ) : (string) $item;
				$new  = array( '@type' => 'ListItem', 'position' => $i + 1 );
				if ( '' !== $name ) {
					$new['name'] = wp_strip_all_tags( (string) $name );
				}
				if ( '' !== $url ) {
					$new['item'] = $url;
				}
				$items[ $i ] = $new;
			}
			$data[ $k ]['itemListElement'] = $items;
		}
		return $data;
	},
	PHP_INT_MAX
);
