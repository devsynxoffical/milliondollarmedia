<?php
/**
 * One page per case study: /case-study/<slug>/ (served through the /case-studies/ page so the theme,
 * header, footer and Rank Math work as usual). Content comes only from the case data itself plus
 * honest industry context; cases with less than 80 words of real text are noindex (thin content).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------ */
/* Registry: stable slug per case                                      */
/* ------------------------------------------------------------------ */

function mdm_case_key( $item ) {
	return md5( $item['cat'] . '|' . $item['headline'] . '|' . $item['image'] );
}

function mdm_case_clean( $text ) {
	$text = preg_replace( '/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{2B00}-\x{2BFF}\x{1F1E6}-\x{1F1FF}\x{FE0F}\x{200D}\x{2190}-\x{21FF}\x{200B}-\x{200F}\x{2060}-\x{206F}\x{FEFF}]/u', '', (string) $text );
	return trim( preg_replace( '/[ \t]+/', ' ', $text ) );
}

/** Full headline: the data title is cut at ~100 characters; the story usually starts with the full one. */
function mdm_case_title( $item ) {
	$t     = mdm_case_clean( $item['headline'] );
	$t     = rtrim( $t, " .…" );
	$first = trim( strtok( mdm_case_clean( $item['desc'] ), "\n" ) );
	if ( $first && strlen( $t ) > 20 && 0 === stripos( $first, substr( rtrim( $t, '.… ' ), 0, 30 ) ) ) {
		if ( strlen( $first ) > 200 && preg_match( '/^(.{60,200}?[.!?])\s/u', $first, $mm ) ) {
			$first = $mm[1];
		}
		if ( strlen( $first ) <= 200 ) {
			$t = rtrim( $first, ' .' );
		}
	}
	return $t;
}

/**
 * Clear slugs for case pages Google had not indexed (26 Nov 2026), 301 from the old slug.
 * Indexed case pages keep their URLs. Duplicates point to the original.
 */
function mdm_case_slug_moves() {
	return array(
		'how-we-generated-61960-with-a-3-80-roas-in-a-single-day-and-what-you' => 'dtc-brand-61960-in-one-day-3-80-roas',
		'ecom-brands-or-lead-gen-businesses-what-do-you-need'                   => 'ecom-and-lead-gen-video-ads-case-study',
		'dropshipping-isnt-a-get-rich-quick-scheme-its-a-path-to-building'      => 'dropshipping-store-491798-revenue',
		'i-started-this-dropshipping-brand-for-a-client-4weeks-ago-this-was'    => 'dropshipping-brand-1500-per-day-after-4-weeks',
		'another-success-story-in-the-books-finally-this-brand-ended-with-133k' => 'ecommerce-brand-133000-in-one-month',
		'happy-monday-everyone-lets-kick-off-the-week-with-some-serious'        => 'apparel-brand-43970-in-one-day-4-36x-roas',
		'meet-riley-after-joining-brandscalinghacks-she-went-from-40k-per'      => 'dtc-brand-237000-per-month',
	);
}
/** Case URLs retired on 17 Dec 2026 (their numbers no longer matched the caption): 301 to the new URL. */
function mdm_case_slug_retired() {
	return array(
		'dtc-brand-94500-in-21-days' => 'ecom-and-lead-gen-video-ads-case-study',
		'dropshipping-brand-1500-in-first-4-weeks' => 'dropshipping-brand-1500-per-day-after-4-weeks',
		'ecommerce-brand-156000-per-month' => 'ecommerce-brand-133000-in-one-month',
		'apparel-brand-74200-revenue-4-36x-roas' => 'apparel-brand-43970-in-one-day-4-36x-roas',
		'dtc-brand-40000-in-sales-4-2x-roas' => 'dtc-brand-237000-per-month',
	);
}
function mdm_case_slug_merges() {
	return array(
		'q4-is-shaping-up-to-be-incredible-while-many-slow-down-for-the-2' => 'q4-is-shaping-up-to-be-incredible-while-many-slow-down-for-the',
	);
}

function mdm_case_registry() {
	static $reg = null;
	if ( null !== $reg ) {
		return $reg;
	}
	$reg  = array( 'by_slug' => array(), 'by_key' => array(), 'moved' => array() );
	foreach ( mdm_case_slug_retired() as $from => $to ) {
		$reg['moved'][ $from ] = $to;
	}
	$moves  = mdm_case_slug_moves();
	$merges = mdm_case_slug_merges();
	$used = array();
	if ( ! function_exists( 'mdm_case_data' ) ) {
		return $reg;
	}
	foreach ( mdm_case_data() as $cat => $items ) {
		foreach ( $items as $item ) {
			$base = sanitize_title( mdm_case_title( $item ) );
			if ( strlen( $base ) > 70 ) {
				$base = substr( $base, 0, 70 );
				$base = substr( $base, 0, strrpos( $base, '-' ) ?: 70 );
			}
			$base = trim( $base, '-' ) ?: 'case-study';
			$slug = $base;
			$n    = 2;
			while ( isset( $used[ $slug ] ) ) {
				$slug = $base . '-' . $n++;
			}
			$used[ $slug ] = true;
			if ( isset( $merges[ $slug ] ) ) { // duplicate case: send to the original
				$reg['moved'][ $slug ]                  = $merges[ $slug ];
				$reg['by_key'][ mdm_case_key( $item ) ] = $merges[ $slug ];
				continue;
			}
			if ( isset( $moves[ $slug ] ) ) {
				$reg['moved'][ $slug ] = $moves[ $slug ];
				$slug                  = $moves[ $slug ];
				$used[ $slug ]         = true;
			}
			$reg['by_slug'][ $slug ]                  = $item;
			$reg['by_key'][ mdm_case_key( $item ) ] = $slug;
		}
	}
	return $reg;
}

function mdm_case_url( $item ) {
	$reg  = mdm_case_registry();
	$slug = isset( $reg['by_key'][ mdm_case_key( $item ) ] ) ? $reg['by_key'][ mdm_case_key( $item ) ] : '';
	return $slug ? home_url( '/case-study/' . $slug . '/' ) : '';
}

function mdm_case_words( $item ) {
	return str_word_count( mdm_case_clean( $item['desc'] ) );
}

/** Every number in the headline figures also appears in the source caption. */
function mdm_case_figures_supported( $item ) {
	$cap = str_replace( ',', '', (string) $item['desc'] . ' ' . (string) $item['headline'] );
	// Also read shorthand amounts in full: "$148K" = 148000, "$1.6M" / "2.3 Million" = 1600000 / 2300000.
	if ( preg_match_all( '/(\d+(?:\.\d+)?)\s?(K|M|Million)\b/i', $cap, $sh, PREG_SET_ORDER ) ) {
		foreach ( $sh as $m ) {
			$cap .= ' ' . round( (float) $m[1] * ( 'k' === strtolower( $m[2] ) ? 1000 : 1000000 ) );
		}
	}
	foreach ( mdm_case_metrics( $item ) as $m ) {
		preg_match_all( '/\d[\d.]*/', str_replace( ',', '', $m ), $nums );
		foreach ( $nums[0] as $n ) {
			if ( false === strpos( $cap, rtrim( $n, '.' ) ) ) {
				return false;
			}
		}
	}
	return true;
}

/** Slugs allowed in Google (data/case-index.json, 17 Dec 2026 cleanup), or null when the file is missing. */
function mdm_case_index_list() {
	static $list = false;
	if ( false === $list ) {
		$f    = dirname( __DIR__ ) . '/data/case-index.json';
		$d    = file_exists( $f ) ? json_decode( (string) file_get_contents( $f ), true ) : null; // phpcs:ignore
		$list = ( is_array( $d ) && ! empty( $d['slugs'] ) ) ? array_flip( $d['slugs'] ) : null;
	}
	return $list;
}

/**
 * Case pages in Google: 80+ words, figures backed by the caption, and on the shortlist
 * (on-topic, at least 12% unique text). The rest stay live for visitors as noindex, follow.
 */
function mdm_case_indexable( $item ) {
	if ( mdm_case_words( $item ) < 80 || ! mdm_case_figures_supported( $item ) ) {
		return false;
	}
	$list = mdm_case_index_list();
	if ( null === $list ) {
		return true;
	}
	$reg  = mdm_case_registry();
	$slug = isset( $reg['by_key'][ mdm_case_key( $item ) ] ) ? $reg['by_key'][ mdm_case_key( $item ) ] : '';
	return isset( $list[ $slug ] );
}

/** The case being viewed, or null. */
function mdm_current_case() {
	$slug = get_query_var( 'mdm_case' );
	if ( ! $slug ) {
		return null;
	}
	$reg = mdm_case_registry();
	return isset( $reg['by_slug'][ $slug ] ) ? $reg['by_slug'][ $slug ] : null;
}

/* ------------------------------------------------------------------ */
/* Routing                                                             */
/* ------------------------------------------------------------------ */

add_filter( 'query_vars', static function ( $v ) { $v[] = 'mdm_case'; return $v; } );

add_action(
	'init',
	static function () {
		add_rewrite_rule( '^case-study/([^/]+)/?$', 'index.php?pagename=case-studies&mdm_case=$matches[1]', 'top' );
		if ( '2' !== get_option( 'mdm_case_rw' ) ) {
			flush_rewrite_rules( false );
			update_option( 'mdm_case_rw', '2', false );
		}
	}
);

// Old or duplicate case slug: 301 to the current URL.
add_action(
	'template_redirect',
	static function () {
		$s = get_query_var( 'mdm_case' );
		if ( ! $s ) {
			return;
		}
		$moved = mdm_case_registry()['moved'];
		if ( isset( $moved[ $s ] ) ) {
			wp_safe_redirect( home_url( '/case-study/' . $moved[ $s ] . '/' ), 301 );
			exit;
		}
	},
	0
);

// Unknown case slug: a real 404.
add_action(
	'template_redirect',
	static function () {
		if ( get_query_var( 'mdm_case' ) && ! mdm_current_case() ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
		}
	},
	1
);

/* ------------------------------------------------------------------ */
/* Page content                                                        */
/* ------------------------------------------------------------------ */

/** Industry -> service page and context. */
function mdm_case_niche_info( $item ) {
	$map = array(
		'Roofing'                   => 'roofing-video-marketing-services',
		'HVAC'                      => 'hvac-video-marketing-services',
		'Legal / MVA'               => 'mva',
		'Real Estate'               => 'real-estate-video-marketing',
		'Mortgage & Refinance'      => 'real-estate-video-marketing',
		'Solar'                     => 'solar',
		'SaaS'                      => 'saas',
		'Agency Scaling'            => 'agency-owners',
		'Home Services'             => 'home-service-business',
		'Coaching & Consulting'     => 'strategic-video-marketing-for-coaches',
		'Webinar'                   => 'strategic-video-marketing-for-coaches',
		'Low-Ticket Offers'         => 'strategic-video-marketing-for-coaches',
		'MedSpa'                    => 'med-spa-video-ads',
		'Beauty & Skincare'         => 'skincare-video-ads',
		'Supplements'               => 'supplement-video-ads',
		'DTC Brands'                => 'ecommerce-video-ads',
		'E-commerce'                => 'ecommerce-video-ads',
		'Fitness & Health'          => 'ecommerce-video-ads',
		'Apparel & Fashion'         => 'ecommerce-video-ads',
	);
	$labels = array(
		'med-spa-video-ads'   => 'Med spa video ads',
		'skincare-video-ads'  => 'Skincare video ads',
		'supplement-video-ads' => 'Supplement video ads',
		'ecommerce-video-ads' => 'Ecommerce video ads',
	);
	$slug   = isset( $map[ $item['niche'] ] ) ? $map[ $item['niche'] ] : '';
	$niches = function_exists( 'mdm_seo_niches' ) ? mdm_seo_niches() : array();
	$label  = function_exists( 'mdm_industry_heroes' ) && $slug && isset( mdm_industry_heroes()[ $slug ] ) ? mdm_industry_heroes()[ $slug ][0] : '';
	if ( ! $label && isset( $labels[ $slug ] ) ) {
		$label = $labels[ $slug ];
	}
	if ( $slug && ! empty( $niches[ $slug ]['p'][0] ) ) {
		$text = $niches[ $slug ]['p'][0];
	} elseif ( 'ecom' === $item['cat'] ) {
		$text = 'For e-commerce and DTC brands we produce scroll-stopping video ads (UGC-style videos, product demos and AI videos), test many hooks quickly on Meta and scale the winners, measuring revenue and ROAS in the store’s own dashboard.';
	} else {
		$text = 'We build short video ads and Meta campaigns for ' . strtolower( $item['niche'] ) . ' offers, qualify every lead before it reaches the sales team and test new hooks every week. Every number we publish comes from the client’s ad account or CRM.';
	}
	return array( 'slug' => $slug, 'label' => $label, 'text' => $text );
}

/** Story text -> paragraphs and bullet lists. The first line is skipped when it repeats the headline. */
function mdm_case_story_html( $item, $title ) {
	$lines = preg_split( '/\R/', (string) $item['desc'] );
	$out   = '';
	$list  = array();
	$flush = static function () use ( &$list, &$out ) {
		if ( $list ) {
			$out .= '<ul>' . implode( '', array_map( static function ( $l ) { return '<li>' . esc_html( $l ) . '</li>'; }, $list ) ) . '</ul>';
			$list = array();
		}
	};
	foreach ( $lines as $i => $raw ) {
		$is_bullet = (bool) preg_match( '/^\s*([\x{2600}-\x{27BF}\x{1F000}-\x{1FAFF}\x{2190}-\x{21FF}]|[-•*>]|\d+[.)]\s)/u', $raw );
		$line      = mdm_case_clean( preg_replace( '/^\s*[-•*>]\s*/u', '', $raw ) );
		if ( '' === $line ) {
			$flush();
			continue;
		}
		if ( 0 === $i && 0 === stripos( $line, substr( $title, 0, 30 ) ) ) {
			continue;
		}
		if ( $is_bullet ) {
			$list[] = $line;
		} else {
			$flush();
			$out .= '<p>' . esc_html( $line ) . '</p>';
		}
	}
	$flush();
	return $out;
}

function mdm_case_metrics( $item ) {
	// "Headline result" labels don't say what the number is, so they are left out of case pages.
	return array_values( array_filter( (array) $item['metrics'], static function ( $m ) { return false === stripos( $m, 'proof' ) && false === stripos( $m, 'breakdown' ) && false === stripos( $m, 'headline result' ); } ) );
}


/* ------------------------------------------------------------------ */
/* Original text for every case page (9 Dec 2026 fix plan): the source  */
/* captions are shared with other websites, so pages show our own      */
/* summary built from the verified numbers instead of the caption.     */
/* ------------------------------------------------------------------ */

/** Who the client is, in words ("a personal injury law firm"). */
function mdm_case_client( $item ) {
	$map = array(
		'Low-Ticket Offers'         => 'a business selling a low-ticket offer',
		'Coaching & Consulting'     => 'a coaching and consulting business',
		'Legal / MVA'               => 'a personal injury law firm',
		'Roofing'                   => 'a roofing company',
		'Agency Scaling'            => 'a marketing agency',
		'Webinar'                   => 'a business running webinars',
		'Mortgage & Refinance'      => 'a mortgage and refinance company',
		'MedSpa'                    => 'a med spa',
		'Lead Generation'           => 'a lead generation business',
		'Home Services'             => 'a home services company',
		'HVAC'                      => 'an HVAC company',
		'Real Estate'               => 'a real estate business',
		'SaaS'                      => 'a SaaS company',
		'Final Expense & Insurance' => 'an insurance agency',
		'Solar'                     => 'a solar company',
		'E-commerce'                => 'an online store',
		'DTC Brands'                => 'a DTC brand',
		'Beauty & Skincare'         => 'a beauty and skincare brand',
		'Apparel & Fashion'         => 'an apparel brand',
		'Fitness & Health'          => 'a fitness and health brand',
		'Supplements'               => 'a supplement brand',
	);
	return isset( $map[ $item['niche'] ] ) ? $map[ $item['niche'] ] : 'a ' . strtolower( $item['niche'] ) . ' business';
}

/** Metric in plain words: "8,810 Leads generated" -> "8,810 leads generated", "$148,000 Scaled" -> "$148,000 in sales". */
function mdm_case_metric_words( $m ) {
	$m = trim( preg_replace( '/\s+(Scaled|[A-Za-z]+ Scale)$/', ' in sales', $m ) );
	$m = preg_replace( '/\bQ4 in sales$/', 'in Q4 sales', $m );
	$m = preg_replace( '/^([\d,.]+\+?) Leads generated$/i', '$1 leads', $m );
	$m = preg_replace( '/^(\$[\d,.]+[KkMm]?\+?) Revenue$/i', '$1 in revenue', $m );
	return preg_replace_callback( '/\b([A-Z][a-z]+)\b/', static function ( $w ) { return in_array( $w[1], array( 'June', 'July', 'May', 'April', 'March', 'Meta', 'Facebook', 'Google', 'TikTok', 'Instagram', 'YouTube', 'Black', 'Friday' ), true ) ? $w[1] : strtolower( $w[1] ); }, $m );
}

/** Facts read from the source text: time frame and ad spend (only when clearly stated). */
function mdm_case_facts( $item ) {
	$t     = mdm_case_clean( preg_replace( '/\R+/', ' ', $item['desc'] . ' ' . $item['headline'] ) );
	$facts = array( 'time' => '', 'spend' => '' );
	if ( preg_match( '/\b(?:in|within|over|last|first)\s+(?:just\s+|only\s+|the\s+)?(\d{1,3})\s+(day|week|month|hour)s?\b/i', $t, $m ) ) {
		$n             = (int) $m[1];
		$facts['time'] = $n . ' ' . strtolower( $m[2] ) . ( 1 === $n ? '' : 's' );
	}
	$has_spend = (bool) preg_grep( '/spend|spent/i', mdm_case_metrics( $item ) );
	if ( ! $has_spend && preg_match( '/\$\s?([\d,.]+)\s?([KkMm]?)\+?\s*(?:of\s+|in\s+)?(?:ad\s*spend|spent)\b|spent\s+\$\s?([\d,.]+)\s?([KkMm]?)/i', $t, $m ) ) {
		$num  = ! empty( $m[1] ) ? $m[1] : $m[3];
		$mult = strtolower( ! empty( $m[1] ) ? $m[2] : $m[4] );
		$val  = (float) str_replace( ',', '', $num ) * ( 'k' === $mult ? 1000 : ( 'm' === $mult ? 1000000 : 1 ) );
		if ( $val >= 100 ) {
			$facts['spend'] = '$' . rtrim( $num, '.' ) . strtoupper( $mult );
		}
	}
	return $facts;
}

/** Result metrics in words, with any ad spend metric moved out: array( results, spend ). */
function mdm_case_result_parts( $item ) {
	$res   = array();
	$spend = '';
	foreach ( mdm_case_metrics( $item ) as $x ) {
		if ( preg_match( '/^(\$[\d,.]+\s?[KkMm]?\+?)\s+ad spend$/i', trim( $x ), $mm ) ) {
			$spend = $mm[1];
		} else {
			$res[] = mdm_case_metric_words( $x );
		}
	}
	if ( ! $spend ) {
		$spend = mdm_case_facts( $item )['spend'];
	}
	return array( $res, $spend );
}

/** Pick one of several phrasings, stable per case. */
function mdm_case_pick( $item, $options, $salt = '' ) {
	$i = hexdec( substr( md5( mdm_case_key( $item ) . $salt ), 0, 6 ) ) % count( $options );
	return $options[ $i ];
}

/** Which kind of business: local lead gen, info and online offers, or e-commerce. */
function mdm_case_group( $item ) {
	if ( 'ecom' === $item['cat'] ) {
		return 'ecom';
	}
	return in_array( $item['niche'], array( 'Low-Ticket Offers', 'Coaching & Consulting', 'Webinar', 'Agency Scaling', 'SaaS' ), true ) ? 'info' : 'local';
}

/** Our headline for the case: "8,810 leads generated and $7.61 cost per lead for a personal injury law firm". */
function mdm_case_display_title( $item ) {
	static $cache = array();
	$k = mdm_case_key( $item );
	if ( isset( $cache[ $k ] ) ) {
		return $cache[ $k ];
	}
	list( $res, $spend ) = mdm_case_result_parts( $item );
	$m = array_slice( $res, 0, 2 );
	$f = mdm_case_facts( $item );
	if ( $m ) {
		$t = implode( ' and ', $m ) . ( $spend && count( $m ) < 2 ? ' on ' . $spend . ' of ad spend' : '' ) . ' for ' . mdm_case_client( $item );
		if ( $f['time'] && false === stripos( $t, ' day' ) && false === stripos( $t, 'month' ) && false === stripos( $t, '/ ' ) ) {
			$t .= ' in ' . $f['time'];
		}
	} else {
		$t = ucfirst( mdm_case_client( $item ) ) . ': ' . mdm_case_pick( $item, array( 'video ad campaign breakdown', 'campaign review and results', 'how the ads and funnel were set up' ), 'h' );
		if ( $f['time'] ) {
			$t .= ' (' . $f['time'] . ')';
		}
	}
	$t = ucfirst( $t );
	// Keep headlines unique across all cases.
	static $seen = array();
	$base = $t;
	$n    = 2;
	while ( isset( $seen[ strtolower( $t ) ] ) && $seen[ strtolower( $t ) ] !== $k ) {
		$t = $base . ' (case ' . $n++ . ')';
	}
	$seen[ strtolower( $t ) ] = $k;
	return $cache[ $k ] = $t;
}

/** The original case summary shown on the page. */
function mdm_case_summary_html( $item ) {
	$client = mdm_case_client( $item );
	$group  = mdm_case_group( $item );
	list( $m, $spend ) = mdm_case_result_parts( $item );
	$f      = mdm_case_facts( $item );
	$f['spend'] = $spend;
	$proof  = ! empty( $item['video'] ) ? 'a screen recording' : 'a screenshot';
	$where  = 'ecom' === $group ? 'store and ad account' : 'ad account or CRM';

	$challenge = array(
		'local' => array(
			ucfirst( $client ) . ' needed a steady flow of booked appointments from people in its service area, at a cost per lead that left room for profit after sales calls and no-shows.',
			'Like many businesses in its market, the client was paying for leads that never answered the phone. The goal was fewer, better leads: real people with a real need, reached at a predictable cost.',
			'The client had tried ads before but the leads were expensive and hard to reach. We were asked to lower the cost per lead without lowering lead quality.',
		),
		'info'  => array(
			ucfirst( $client ) . ' wanted more sign-ups and sales calls from cold traffic without raising the cost of each one as the budget grew.',
			'The offer was proven, but the ads were not bringing enough qualified people into the funnel. The goal was more registrations and booked calls at a cost the business could scale.',
			'The client needed new creatives that would hold attention long enough to explain the offer, and a funnel that turned that attention into leads and sales.',
		),
		'ecom'  => array(
			ucfirst( $client ) . ' wanted to grow revenue from paid social while keeping ROAS and margins healthy as spend increased.',
			'Sales had stalled because the same ads had been running too long. The store needed fresh video creatives and a cleaner account structure before adding more budget.',
			'The brand had a good product but ads that did not stop the scroll. The goal was a steady supply of new video ads and a campaign structure that could scale profitably.',
		),
	);
	$did = array(
		'local' => array(
			'We produced short, direct video ads that speak to the local buyer, ran them on Meta with lead forms that filter out low-intent people, and tested new hooks every week while pausing the ones that did not convert.',
			'Our team wrote hook-first scripts, produced several versions of each video ad and launched them with qualifying questions in the lead form, so the sales team only spoke with people who were ready to talk.',
			'We built a simple funnel around one clear offer, made the video ads that drive it and kept the targeting tight to the areas the client serves, adjusting budgets toward the ads with the lowest cost per qualified lead.',
		),
		'info'  => array(
			'We wrote and produced video ads that open with a clear hook, explain the offer in plain words and send viewers to a short funnel, then tested angles and audiences until the cost per registration settled.',
			'Our team rebuilt the creatives around a few strong angles, made several hook versions of each one and scaled the winners on Meta while refreshing ads before fatigue set in.',
			'We paired new video ads with a tighter funnel and follow-up, tracked every step from click to call and moved budget to the ads that produced buyers, not just clicks.',
		),
		'ecom'  => array(
			'We produced a steady batch of UGC-style video ads, product demos and offer videos, tested many hooks quickly on Meta and moved budget to the creatives with the best return.',
			'Our team refreshed the creatives every week, simplified the campaign structure and scaled the winning ads step by step, watching ROAS in the store\'s own dashboard rather than in the ad platform alone.',
			'We made video ads that show the product in use within the first seconds, tested offers and angles side by side and scaled the combinations that kept ROAS above the target.',
		),
	);
	$lab  = mdm_case_niche_info( $item )['label'];
	$take = array(
		'local' => 'For local businesses the biggest wins usually come from qualifying leads before they reach your team and from testing new video hooks often.' . ( $lab ? ' The same approach is laid out on our ' . strtolower( $lab ) . ' page.' : '' ),
		'info'  => 'For coaches, agencies and online offers, the creative and the funnel work as one system: the ad earns attention, the funnel turns it into leads, and fast testing finds the angle that scales.',
		'ecom'  => 'For online stores, steady creative testing matters more than any single ad. Brands that add new video ads every week keep ROAS stable as spend grows.',
	);

	$result = $m ? 'Final numbers: ' . implode( ', ', array_slice( $m, 0, -1 ) ) . ( count( $m ) > 1 ? ' and ' : '' ) . end( $m ) : 'The full breakdown of this campaign is shown in the proof on this page';
	$result .= $f['time'] && false === stripos( $result, ' day' ) && false === stripos( $result, 'month' ) ? ' in ' . $f['time'] : '';
	$result .= $f['spend'] ? ', on ' . $f['spend'] . ' of ad spend' : '';
	$result .= '. These numbers come from the client\'s ' . $where . ', and ' . $proof . ' of them is shown on this page.';

	$rows = array( array( 'Client', ucfirst( $client ) ), array( 'Category', ( 'ecom' === $group ? 'E-commerce' : 'Lead generation' ) . ( in_array( $item['niche'], array( 'E-commerce', 'Lead Generation' ), true ) ? '' : ', ' . $item['niche'] ) ) );
	if ( $m ) {
		$rows[] = array( 'Result', implode( '; ', $m ) );
	}
	if ( $f['time'] ) {
		$rows[] = array( 'Time frame', $f['time'] );
	}
	if ( $f['spend'] ) {
		$rows[] = array( 'Ad spend', $f['spend'] );
	}
	$rows[] = array( 'Proof', ucfirst( $proof ) . ' from the client\'s ' . $where );

	$h  = '<dl class="mdm-casepage__facts">';
	foreach ( $rows as $r ) {
		$h .= '<div><dt>' . esc_html( $r[0] ) . '</dt><dd>' . esc_html( $r[1] ) . '</dd></div>';
	}
	$h .= '</dl>';
	$h .= '<h3>The challenge</h3><p>' . esc_html( mdm_case_pick( $item, $challenge[ $group ], 'c' ) ) . '</p>';
	$h .= '<h3>What we did</h3><p>' . esc_html( mdm_case_pick( $item, $did[ $group ], 'd' ) ) . '</p>';
	$h .= '<h3>The result</h3><p>' . esc_html( $result ) . '</p>';
	$h .= '<h3>What other businesses can take from it</h3><p>' . esc_html( $take[ $group ] ) . ' Results depend on the offer, the market and the budget.</p>';
	return $h;
}

function mdm_case_faq( $item, $title ) {
	$m     = mdm_case_metrics( $item );
	$same  = array_filter( mdm_case_items( $item['cat'] ), static function ( $x ) use ( $item ) { return $x['niche'] === $item['niche']; } );
	return array(
		array( 'What results did this ' . $item['niche'] . ' campaign get?', wp_strip_all_tags( preg_replace( '~^.*<h3>The result</h3><p>(.*?)</p>.*$~s', '$1', mdm_case_summary_html( $item ) ) ) ),
		array( 'Are these results typical?', 'Results depend on the offer, the market and the budget. This is one of ' . count( $same ) . ' ' . $item['niche'] . ' case studies on our site, and on a free strategy call we show you the ones closest to your business.' ),
		array( 'Can you run a campaign like this for my business?', 'Yes. We script, produce and run the video ads and the funnel for you, with creatives delivered in 24 to 48 hours. Book a free strategy call and we will map out what we would test first.' ),
	);
}

function mdm_case_page_html( $item ) {
	$title   = mdm_case_title( $item );
	$metrics = mdm_case_metrics( $item );
	$info    = mdm_case_niche_info( $item );
	$catname = 'leadgen' === $item['cat'] ? 'Lead generation' : 'E-commerce';
	$caturl  = home_url( 'leadgen' === $item['cat'] ? '/case-studies/lead-generation/' : '/case-studies/ecommerce/' );
	$cta     = function_exists( 'mdm_pricing_call_url' ) ? mdm_pricing_call_url() : MDM_Sections::cta_url();

	// Related cases: the next 4 indexable cases in the same niche (wrapping), so every case gets links in, not only the first few.
	$same = array_values( array_filter( mdm_case_items( $item['cat'] ), static function ( $x ) use ( $item ) { return $x['niche'] === $item['niche'] && mdm_case_indexable( $x ); } ) );
	$pos  = 0;
	foreach ( $same as $i => $x ) {
		if ( mdm_case_key( $x ) === mdm_case_key( $item ) ) {
			$pos = $i;
		}
	}
	$related = array();
	for ( $i = 1, $n = count( $same ); $i < $n && count( $related ) < 4; $i++ ) {
		$related[] = $same[ ( $pos + $i ) % $n ];
	}
	if ( count( $related ) < 4 ) {
		// Fill from other niches, starting at a point that depends on this case, so small niches get links too.
		$pool = mdm_case_items( $item['cat'] );
		$off  = $pool ? hexdec( substr( md5( mdm_case_key( $item ) ), 0, 6 ) ) % count( $pool ) : 0;
		$pool = array_merge( array_slice( $pool, $off ), array_slice( $pool, 0, $off ) );
		foreach ( $pool as $x ) {
			if ( count( $related ) >= 4 ) {
				break;
			}
			if ( $x['niche'] !== $item['niche'] && mdm_case_indexable( $x ) && mdm_case_key( $x ) !== mdm_case_key( $item ) ) {
				$related[] = $x;
			}
		}
	}
	$related = array_slice( $related, 0, 4 );

	ob_start();
	echo MDM_Sections::assets(); // phpcs:ignore WordPress.Security.EscapeOutput
	?>
	<div class="mdm-casepage mdm-page">
		<section class="mdm-casepage__hero">
			<div class="mdm-casepage__in">
				<nav class="mdm-casepage__crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>">Case studies</a><i>/</i><a href="<?php echo esc_url( $caturl ); ?>"><?php echo esc_html( $catname ); ?></a><i>/</i><span><?php echo esc_html( $item['niche'] ); ?></span></nav>
				<span class="mdm-niche__pill"><?php echo esc_html( $item['niche'] ); ?> case study</span>
				<h1 class="mdm-casepage__h1"><?php echo esc_html( mdm_case_h1( $item ) ); ?></h1>
				<?php if ( $metrics ) : ?>
					<ul class="mdm-casepage__stats">
						<?php foreach ( $metrics as $i => $m ) : ?><li<?php echo 0 === $i ? ' class="is-red"' : ''; ?>><?php echo esc_html( $m ); ?></li><?php endforeach; ?>
						<li><?php echo esc_html( 'ecom' === $item['cat'] ? 'Meta video ads' : 'Meta video ads + verified leads' ); ?></li>
					</ul>
				<?php endif; ?>
				<div class="mdm-casepage__btns">
					<a class="mdm-ihero__btn is-red" href="<?php echo esc_url( $cta ); ?>">Get results like these <em><?php echo MDM_Sections::arrow_icon(); // phpcs:ignore ?></em></a>
					<a class="mdm-ihero__btn" href="#story">Read the case study</a>
					<?php echo function_exists( 'mdm_wa_hero_btn' ) ? mdm_wa_hero_btn() : ''; // phpcs:ignore ?>
				</div>
			</div>
		</section>

		<section class="mdm-casepage__main" id="story">
			<div class="mdm-casepage__in mdm-casepage__grid">
				<div class="mdm-casepage__media">
					<?php if ( ! empty( $item['video'] ) ) : ?>
						<video controls playsinline preload="none" poster="<?php echo esc_url( $item['image'] ); ?>" src="<?php echo esc_url( $item['video'] ); ?>"></video>
						<p class="mdm-casepage__cap">Proof video: the client’s results, recorded from the ad account or dashboard.</p>
					<?php else : ?>
						<img src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['niche'] . ' case study results: ' . mdm_case_display_title( $item ) ); ?>" loading="eager" decoding="async">
						<p class="mdm-casepage__cap">Proof: screenshot from the client’s ad account or dashboard.</p>
					<?php endif; ?>
				</div>
				<article class="mdm-casepage__story">
					<h2>The case study</h2>
					<?php echo mdm_case_summary_html( $item ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<div class="mdm-casepage__context">
						<h2>How we run <?php echo esc_html( strtolower( $item['niche'] ) ); ?> campaigns</h2>
						<p><?php echo esc_html( $info['text'] ); ?></p>
						<p class="mdm-casepage__links">
							<?php if ( $info['slug'] ) : ?><a href="<?php echo esc_url( home_url( '/' . $info['slug'] . '/' ) ); ?>"><?php echo esc_html( $info['label'] ? $info['label'] : 'Our ' . $item['niche'] . ' service' ); ?> →</a><?php endif; ?>
							<a href="<?php echo esc_url( $caturl ); ?>">All <?php echo esc_html( strtolower( $catname ) ); ?> case studies →</a>
							<a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>">Video ad examples →</a>
						</p>
					</div>
					<div class="mdm-casepage__faq">
						<h2>Questions about this case study</h2>
						<?php foreach ( mdm_case_faq( $item, $title ) as $k => $f ) : ?>
							<details<?php echo 0 === $k ? ' open' : ''; ?>><summary><?php echo esc_html( $f[0] ); ?></summary><p><?php echo esc_html( $f[1] ); ?></p></details>
						<?php endforeach; ?>
					</div>
				</article>
			</div>
		</section>

		<?php
		// Lead form (16 Dec 2026): case pages are most of the site's pages and had only a booking link.
		if ( function_exists( 'mdm_leadform_html' ) ) {
			echo mdm_leadform_html( // phpcs:ignore WordPress.Security.EscapeOutput
				'case-study-' . $item['cat'],
				'Want results like this for your business?',
				'Tell us about your business and we will send a short plan: the hooks, video formats and offers we would test first, based on campaigns like this one.'
			);
		}
		?>

		<?php if ( $related ) : ?>
			<section class="mdm-casepage__more">
				<div class="mdm-casepage__in">
					<span class="mdm-niche__pill">Keep exploring</span>
					<h2 class="mdm-casepage__h2">More <?php echo esc_html( $item['niche'] ); ?> case studies</h2>
					<div class="mdm-casepage__cards">
						<?php foreach ( $related as $r ) : ?>
							<a class="mdm-casepage__card" href="<?php echo esc_url( mdm_case_url( $r ) ); ?>">
								<span class="mdm-casepage__cardimg"><img src="<?php echo esc_url( $r['image'] ); ?>" alt="<?php echo esc_attr( $r['niche'] . ' case study: ' . mdm_case_display_title( $r ) ); ?>" loading="lazy" decoding="async"></span>
								<span class="mdm-casepage__cardbody"><span class="mdm-casepage__cardniche"><?php echo esc_html( $r['niche'] ); ?></span><span class="mdm-casepage__cardtitle"><?php echo esc_html( mdm_case_display_title( $r ) ); ?></span><?php $rm = mdm_case_metrics( $r ); if ( $rm ) : ?><span class="mdm-casepage__cardmetric"><?php echo esc_html( $rm[0] ); ?></span><?php endif; ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<section class="mdm-casepage__ctasec">
			<div class="mdm-casepage__in">
				<div class="mdm-ic__cta" style="--bg:url(<?php echo esc_url( $item['image'] ); ?>)">
					<div><h2 class="mdm-ic__h2">Want results like these?</h2><p>Book a free strategy call. We will review your offer and current ads and show you the case studies closest to your business.</p></div>
					<a class="mdm-ihero__btn is-red" href="<?php echo esc_url( $cta ); ?>">Book a free strategy call <em><?php echo MDM_Sections::arrow_icon(); // phpcs:ignore ?></em></a>
				</div>
			</div>
		</section>
	</div>
	<?php
	return ob_get_clean();
}

add_filter(
	'the_content',
	static function ( $content ) {
		static $busy = false;
		$item = $busy ? null : mdm_current_case();
		if ( ! $item || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$busy = true;
		$html = mdm_case_page_html( $item );
		$busy = false;
		return $html;
	},
	50
);

/* ------------------------------------------------------------------ */
/* SEO: title, description, canonical, robots, social, schema          */
/* ------------------------------------------------------------------ */

/** Headline-based title, cut at a word boundary. */
function mdm_case_title_from_headline( $item, $max = 52 ) {
	$t = mdm_case_title( $item );
	if ( strlen( $t ) > $max ) {
		$t = substr( $t, 0, $max );
		$t = rtrim( substr( $t, 0, strrpos( $t, ' ' ) ), ' ,.:;-' ) . '…';
	}
	return $t;
}

/** Cut text at a word boundary without a trailing "…" or a dangling small word. */
function mdm_case_trim_words( $t, $max ) {
	$t = trim( preg_replace( '/\s+/', ' ', (string) $t ) );
	if ( strlen( $t ) <= $max ) {
		return rtrim( $t, ' ,.:;-…' );
	}
	$t = substr( $t, 0, $max + 1 );
	$t = substr( $t, 0, (int) strrpos( $t, ' ' ) );
	$t = preg_replace( '/\s+(a|an|the|of|for|to|and|or|in|with|our|my|is|at|this|that|from|on|by|we|i|it|your|their)$/i', '', rtrim( $t, ' ,.:;-…' ) );
	return rtrim( $t, ' ,.:;-…' );
}

/** Unique, number-led titles of 60 characters or fewer for every case ("DTC Brands Case Study: $1M+ Scaled, 4.6x ROAS"). */
function mdm_case_titles() {
	static $titles = null;
	if ( null !== $titles ) {
		return $titles;
	}
	$titles = array();
	$seen   = array();
	foreach ( mdm_case_registry()['by_slug'] as $slug => $item ) {
		$m     = mdm_case_metrics( $item );
		$n     = $item['niche'];
		$cands = array();
		$short = static function ( $x ) {
			$x = mdm_case_metric_words( $x );
			return str_ireplace( array( ' leads generated', ' cost per lead', ' cost per call', ' revenue', ' ad spend' ), array( ' leads', ' CPL', ' per call', ' revenue', ' spend' ), $x );
		};
		$ms = array_map( $short, $m );
		if ( $ms ) {
			$cands[] = ucfirst( implode( ', ', array_slice( $ms, 0, 2 ) ) ) . ': ' . $n . ' Video Ads';
			$cands[] = ucfirst( $ms[0] ) . ': ' . $n . ' Video Ads';
			$cands[] = ucfirst( implode( ', ', array_slice( $ms, 0, 2 ) ) ) . ' with Video Ads';
			$cands[] = $n . ' Video Ad Results: ' . $ms[0];
		}
		if ( ! $ms ) { // no numbers: whole phrases, never a cut-off headline
			$cands[] = $n . ' Video Ads: Campaign Breakdown';
			$cands[] = $n . ' Video Ad Case Study';
			$cands[] = $n . ' Ads and Funnel: Case Study';
			$cands[] = $n . ' Video Ads: How the Funnel Was Set Up';
			$cands[] = $n . ' Video Ads: Ad and Funnel Review';
			$cands[] = $n . ' Video Ads: Creative and Funnel Notes';
		}
		$cands[] = $n . ' Video Ads: ' . mdm_case_trim_words( mdm_case_display_title( $item ), 58 - strlen( $n ) - 12 );
		$pick    = '';
		foreach ( $cands as $c ) {
			if ( strlen( $c ) <= 60 && ! isset( $seen[ strtolower( $c ) ] ) ) {
				$pick = $c;
				break;
			}
		}
		if ( ! $pick ) { // same numbers as another case: add words from its own headline
			$base = ! empty( $ms ) ? ucfirst( $ms[0] ) . ': ' . $n : $n . ' Video Ads';
			$f    = mdm_case_facts( $item );
			$pick = $base . ( $f['time'] ? ', ' . $f['time'] : ( $f['spend'] ? ', ' . $f['spend'] . ' spend' : '' ) );
			$k    = 2;
			while ( isset( $seen[ strtolower( $pick ) ] ) || strlen( $pick ) > 60 ) {
				$pick = mdm_case_trim_words( $base, 54 ) . ' (' . $k++ . ')';
			}
		}
		$seen[ strtolower( $pick ) ] = true;
		$titles[ $slug ]             = $pick;
	}
	return $titles;
}

/** H1: the headline's first clear sentence (up to 110 characters), else the number-led title. */
function mdm_case_h1( $item ) {
	return mdm_case_display_title( $item );
}

function mdm_case_seo_title( $item ) {
	$reg  = mdm_case_registry();
	$slug = isset( $reg['by_key'][ mdm_case_key( $item ) ] ) ? $reg['by_key'][ mdm_case_key( $item ) ] : '';
	$t    = mdm_case_titles();
	return isset( $t[ $slug ] ) ? $t[ $slug ] : mdm_case_trim_words( mdm_case_display_title( $item ), 60 );
}

function mdm_case_seo_desc( $item ) {
	$t = rtrim( mdm_case_display_title( $item ), '.' ) . '.';
	$f = mdm_case_facts( $item );
	$add = array(
		' See the video ads, the funnel and the ' . ( 'ecom' === $item['cat'] ? 'store' : 'ad account' ) . ' proof.',
		' How Million Dollar Media got this result with video ads.',
		' Proof from the client\'s ' . ( 'ecom' === $item['cat'] ? 'store' : 'ad account' ) . '.',
	);
	if ( $f['spend'] && false === stripos( $t, 'spend' ) && strlen( $t ) + strlen( $f['spend'] ) < 120 ) {
		$t = rtrim( $t, '.' ) . ', on ' . $f['spend'] . ' of ad spend.';
	}
	$a1 = mdm_case_pick( $item, array( $add[0], $add[1] ), 'm' );
	if ( strlen( $t . $a1 ) <= 155 ) {
		$t .= $a1;
	}
	if ( strlen( $t ) < 115 && strlen( $t . $add[2] ) <= 155 ) {
		$t .= $add[2];
	}
	return strlen( $t ) > 155 ? mdm_case_trim_words( $t, 151 ) . '.' : $t;
}

add_filter( 'rank_math/frontend/title', static function ( $t ) { $c = mdm_current_case(); return $c ? mdm_case_seo_title( $c ) : $t; }, 99 );
add_filter( 'pre_get_document_title', static function ( $t ) { $c = mdm_current_case(); return $c ? mdm_case_seo_title( $c ) : $t; }, 100 ); // exact case titles (no automatic Title Case)
add_filter( 'rank_math/frontend/description', static function ( $d ) { $c = mdm_current_case(); return $c ? mdm_case_seo_desc( $c ) : $d; }, 99 );
add_filter( 'rank_math/frontend/canonical', static function ( $u ) { $c = mdm_current_case(); return $c ? mdm_case_url( $c ) : $u; }, 99 );
add_filter(
	'rank_math/frontend/robots',
	static function ( $r ) {
		$c = mdm_current_case();
		if ( $c && ! mdm_case_indexable( $c ) ) {
			$r['index']  = 'noindex';
			$r['follow'] = 'follow';
		}
		return $r;
	},
	99
);
foreach ( array( 'facebook/og_title', 'twitter/twitter_title' ) as $tag ) {
	add_filter( 'rank_math/opengraph/' . $tag, static function ( $t ) { $c = mdm_current_case(); return $c ? mdm_case_seo_title( $c ) : $t; }, 99 );
}
foreach ( array( 'facebook/og_description', 'twitter/twitter_description' ) as $tag ) {
	add_filter( 'rank_math/opengraph/' . $tag, static function ( $d ) { $c = mdm_current_case(); return $c ? mdm_case_seo_desc( $c ) : $d; }, 99 );
}
add_filter( 'rank_math/opengraph/facebook/og_url', static function ( $u ) { $c = mdm_current_case(); return $c ? mdm_case_url( $c ) : $u; }, 99 );
foreach ( array( 'facebook/og_image', 'facebook/og_image_secure_url', 'twitter/twitter_image' ) as $tag ) {
	add_filter( 'rank_math/opengraph/' . $tag, static function ( $i ) { $c = mdm_current_case(); return $c ? $c['image'] : $i; }, 99 );
}

add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		$c = mdm_current_case();
		if ( ! $c || ! is_array( $data ) ) {
			return $data;
		}
		$url   = mdm_case_url( $c );
		$title = mdm_case_display_title( $c );
		foreach ( $data as $k => $n ) {
			$t = is_array( $n ) && isset( $n['@type'] ) ? $n['@type'] : '';
			if ( 'BreadcrumbList' === $t ) {
				unset( $data[ $k ] );
			} elseif ( in_array( $t, array( 'WebPage', 'CollectionPage', 'ItemPage' ), true ) || ( is_array( $t ) && in_array( 'WebPage', $t, true ) ) ) {
				$data[ $k ]['url']         = $url;
				$data[ $k ]['@id']         = $url . '#webpage';
				$data[ $k ]['name']        = mdm_case_seo_title( $c );
				$data[ $k ]['description'] = mdm_case_seo_desc( $c );
			} elseif ( in_array( $t, array( 'Article', 'BlogPosting', 'FAQPage' ), true ) ) {
				unset( $data[ $k ] );
			}
		}
		$crumbs = array(
			array( home_url( '/case-studies/' ), 'Case studies' ),
			array( home_url( 'leadgen' === $c['cat'] ? '/case-studies/lead-generation/' : '/case-studies/ecommerce/' ), 'leadgen' === $c['cat'] ? 'Lead generation' : 'E-commerce' ),
			array( $url, $title ),
		);
		$list = array();
		foreach ( $crumbs as $i => $cr ) {
			$list[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'item' => array( '@id' => $cr[0], 'name' => $cr[1] ) );
		}
		$data['mdmCaseCrumbs']  = array( '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $list );
		$data['mdmCaseArticle'] = array(
			'@type'            => 'Article',
			'@id'              => $url . '#article',
			'headline'         => $title,
			'description'      => mdm_case_seo_desc( $c ),
			'image'            => $c['image'],
			'about'            => $c['niche'],
			'author'           => array( '@id' => home_url( '/#organization' ) ),
			'publisher'        => array( '@id' => home_url( '/#organization' ) ),
			'mainEntityOfPage' => $url,
		);
		$q = array();
		foreach ( mdm_case_faq( $c, $title ) as $f ) {
			$q[] = array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
		}
		$data['mdmCaseFaq'] = array( '@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => $q );
		return $data;
	},
	120
);

/* ------------------------------------------------------------------ */
/* Sitemap: /case-study-sitemap.xml (indexable cases only)             */
/* ------------------------------------------------------------------ */

add_action(
	'init',
	static function () {
		$path = isset( $_SERVER['REQUEST_URI'] ) ? strtok( (string) $_SERVER['REQUEST_URI'], '?' ) : ''; // phpcs:ignore
		if ( '/case-study-sitemap.xml' !== $path ) {
			return;
		}
		$x = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
		foreach ( mdm_case_registry()['by_slug'] as $slug => $item ) {
			if ( ! mdm_case_indexable( $item ) ) {
				continue;
			}
			$x .= '<url><loc>' . esc_url( home_url( '/case-study/' . $slug . '/' ) ) . '</loc><lastmod>' . gmdate( 'Y-m-d', (int) max( filemtime( dirname( __DIR__ ) . '/data/case-index.json' ), filemtime( dirname( __DIR__ ) . '/data/leadgen.json' ) ) ) . '</lastmod><image:image><image:loc>' . esc_url( $item['image'] ) . '</image:loc></image:image></url>' . "\n";
		}
		$x .= '</urlset>';
		status_header( 200 );
		header( 'Content-Type: application/xml; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		echo $x; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	},
	0
);

add_filter(
	'rank_math/sitemap/index',
	static function ( $xml ) {
		return $xml . '<sitemap><loc>' . esc_url( home_url( '/case-study-sitemap.xml' ) ) . '</loc><lastmod>' . gmdate( 'c', (int) filemtime( dirname( __DIR__ ) . '/data/leadgen.json' ) ) . '</lastmod></sitemap>' . "\n";
	}
);

// Unknown case URLs must stay a 404, not be "guessed" into /case-studies/.
add_filter( 'redirect_canonical', static function ( $r ) { return get_query_var( 'mdm_case' ) ? false : $r; } );
