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
			'video-marketing-agency'        => array( array( '/video-ad-production/', 'Video ad production' ), array( '/ctv-ads/', 'CTV ads' ) ),
			'ugc-ad-agency'                 => array( array( '/video-ad-production/', 'Video ad production' ) ),
			'ad-creative-agency'            => array( array( '/video-ad-production/', 'Video ad production' ), array( '/ctv-ads/', 'CTV ads' ) ),
			'social-media-video-production' => array( array( '/video-ad-production/', 'Video ad production' ) ),
			'ctv-ads'                       => array( array( '/video-ad-production/', 'Video ad production' ), array( '/commercial-video-production/', 'Commercial video production' ) ),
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
