<?php
/**
 * International pages merge (17 Dec 2026, audit H8, owner: "merge the international city pages").
 *
 * The 10 city pages (London, Manchester, Sydney, Melbourne, Toronto, Vancouver, Berlin, Munich,
 * Dubai, Abu Dhabi) shared most of their text with each other and had 1 to 31 impressions in
 * 3 months. Each city's own text now lives as a section of its country page, and the city URL
 * sends a 301 to that section. The city pages leave the sitemap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** City slug => country slug, for the merged cities. */
function mdm_intl_merged_cities() {
	if ( ! function_exists( 'mdm_intl_places' ) ) {
		return array();
	}
	$out = array();
	foreach ( mdm_intl_places() as $slug => $p ) {
		if ( 'city' === $p['type'] ) {
			$out[ $slug ] = $p['country'];
		}
	}
	return $out;
}

/** Fold each city into its country page. */
add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		if ( ! function_exists( 'mdm_intl_places' ) ) {
			return $pages;
		}
		$places = mdm_intl_places();
		$generic = '/cost|how much|how fast|office|own team|on location|film|delivery|work with businesses/i';
		foreach ( $places as $cid => $cn ) {
			if ( 'country' !== $cn['type'] || empty( $pages[ $cid ] ) ) {
				continue;
			}
			$sections = array();
			$faqs     = array();
			$links    = array();
			foreach ( $cn['cities'] as $city ) {
				if ( empty( $pages[ $city ] ) ) {
					continue;
				}
				$c    = $pages[ $city ];
				$name = $places[ $city ]['name'];
				$html = '<span id="' . esc_attr( $city ) . '"></span><p>' . $c['lead'] . '</p>';
				$fl   = array_slice( (array) $c['facts'], 0, 2 ); // the city's own facts (area, best fit)
				if ( $fl ) {
					$html .= '<ul><li>' . implode( '</li><li>', $fl ) . '</li></ul>';
				}
				foreach ( (array) $c['body'] as $sec ) {
					if ( 'Results from our video ads' === $sec[0] || 0 === strpos( $sec[0], 'How we work with' ) ) {
						continue; // shared text, already on the country page
					}
					$html .= '<h3>' . esc_html( $sec[0] ) . '</h3>' . $sec[1];
				}
				$sections[] = array( 'Video ads in ' . $name, $html );
				$n = 0;
				foreach ( (array) $c['faq'] as $f ) {
					if ( $n < 2 && false !== stripos( $f[0], $name ) && ! preg_match( $generic, $f[0] ) ) {
						$faqs[] = $f;
						++$n;
					}
				}
				$links[] = array( $cn['path'] . '#' . $city, 'Video ads in ' . $name );
				unset( $pages[ $city ] );
			}
			if ( ! $sections ) {
				continue;
			}
			$p    = &$pages[ $cid ];
			$last = array_pop( $p['body'] ); // keep "Results from our video ads" last
			$p['body'] = array_merge( $p['body'], $sections, array( $last ) );
			$p['faq']  = array_merge( (array) $p['faq'], $faqs );
			$keep      = array();
			foreach ( (array) $p['related'] as $r ) {
				if ( ! isset( mdm_intl_merged_cities()[ basename( untrailingslashit( $r[0] ) ) ] ) ) {
					$keep[] = $r;
				}
			}
			$p['related'] = array_merge( $links, $keep );
			unset( $p );
		}
		return $pages;
	},
	50
);

/** Old city URL: 301 to its section on the country page. */
add_action(
	'template_redirect',
	static function () {
		if ( ! is_page() || ! function_exists( 'mdm_intl_places' ) ) {
			return;
		}
		$path   = untrailingslashit( (string) wp_parse_url( get_permalink(), PHP_URL_PATH ) );
		$places = mdm_intl_places();
		foreach ( mdm_intl_merged_cities() as $city => $cid ) {
			if ( untrailingslashit( $places[ $city ]['path'] ) === $path ) {
				wp_safe_redirect( home_url( $places[ $cid ]['path'] . '#' . $city ), 301 );
				exit;
			}
		}
	},
	1
);

/** City pages out of the sitemap. */
add_filter(
	'rank_math/sitemap/entry',
	static function ( $url, $type = '', $object = null ) {
		if ( ! is_array( $url ) || empty( $url['loc'] ) || ! function_exists( 'mdm_intl_places' ) ) {
			return $url;
		}
		$path   = untrailingslashit( (string) wp_parse_url( $url['loc'], PHP_URL_PATH ) );
		$places = mdm_intl_places();
		foreach ( array_keys( mdm_intl_merged_cities() ) as $city ) {
			if ( untrailingslashit( $places[ $city ]['path'] ) === $path ) {
				return false;
			}
		}
		return $url;
	},
	10,
	3
);

/** Country titles name the cities now covered on the page. */
add_filter(
	'mdm_seo_meta_map',
	static function ( $map ) {
		$t = array(
			'/video-ad-agency/uk/'        => 'Video Ad Agency UK: London, Manchester and UK-Wide',
			'/video-ad-agency/australia/' => 'Video Ad Agency Australia: Sydney, Melbourne, AU-Wide',
			'/video-ad-agency/canada/'    => 'Video Ad Agency Canada: Toronto, Vancouver, Canada-Wide',
			'/video-ad-agency/germany/'   => 'Video Ad Agency Germany: Berlin, Munich, Germany-Wide',
			'/video-ad-agency/uae/'       => 'Video Ad Agency UAE: Dubai, Abu Dhabi and UAE-Wide',
		);
		foreach ( $t as $path => $title ) {
			if ( isset( $map[ $path ] ) ) {
				$map[ $path ][0] = $title;
			}
		}
		return $map;
	},
	50
);

/** Country Service schema also names the cities served. */
add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( ! is_array( $data ) || empty( $data['mdmIntlService'] ) || ! function_exists( 'mdm_intl_places' ) ) {
			return $data;
		}
		$slug   = get_post_field( 'post_name', get_queried_object_id() );
		$places = mdm_intl_places();
		if ( empty( $places[ $slug ] ) || 'country' !== $places[ $slug ]['type'] ) {
			return $data;
		}
		$area = array( array( '@type' => 'Country', 'name' => $places[ $slug ]['iso'] ) );
		foreach ( $places[ $slug ]['cities'] as $c ) {
			$area[] = array( '@type' => 'City', 'name' => $places[ $c ]['name'], 'containedInPlace' => array( '@type' => 'Country', 'name' => $places[ $slug ]['iso'] ) );
		}
		$data['mdmIntlService']['areaServed'] = $area;
		return $data;
	},
	112
);
