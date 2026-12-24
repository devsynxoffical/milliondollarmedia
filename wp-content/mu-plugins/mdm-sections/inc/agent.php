<?php
/**
 * Agent readiness (4 Dec 2026):
 * - Markdown for agents: any page is served as Markdown when the request sends "Accept: text/markdown"
 *   or adds ?format=markdown (noindex, never cached as HTML);
 * - RFC 8288 Link headers pointing at llms.txt, llms-full.txt and the Markdown version of the page;
 * - WebMCP tools for in-browser agents (navigator.modelContext.registerTool), read-only;
 * - a real contact page (/contact/) built only from contact details already published on the site;
 * - Content-Signal line in robots.txt;
 * - email and contactPoint on the business schema node.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mdm_wants_markdown() {
	if ( isset( $_GET['format'] ) && 'markdown' === $_GET['format'] ) { // phpcs:ignore
		return true;
	}
	$accept = isset( $_SERVER['HTTP_ACCEPT'] ) ? strtolower( (string) $_SERVER['HTTP_ACCEPT'] ) : ''; // phpcs:ignore
	return false !== strpos( $accept, 'text/markdown' ) || false !== strpos( $accept, 'text/x-markdown' );
}

function mdm_markdown_url( $url ) {
	return add_query_arg( 'format', 'markdown', strtok( $url, '?' ) );
}

function mdm_current_url() {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? strtok( (string) wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) : '/'; // phpcs:ignore
	return home_url( $path );
}

/** HTML page -> Markdown: headings, lists, links and paragraphs from the main content. */
function mdm_html_to_markdown( $html, $url ) {
	$title = preg_match( '#<title>(.*?)</title>#s', $html, $t ) ? html_entity_decode( trim( $t[1] ), ENT_QUOTES, 'UTF-8' ) : 'Million Dollar Media';
	$desc  = preg_match( '#<meta name="description" content="([^"]*)"#', $html, $d ) ? html_entity_decode( $d[1], ENT_QUOTES, 'UTF-8' ) : '';
	$body  = preg_match( '#<body[^>]*>(.*)</body>#s', $html, $b ) ? $b[1] : $html;
	$body  = preg_replace( '#<(script|style|noscript|svg|form|iframe|header|footer|nav|button|select|template)\b[^>]*>.*?</\1>#is', ' ', $body );
	// Links -> [text](url), only when the link has visible text.
	$body = preg_replace_callback(
		'#<a\b[^>]*href="([^"]+)"[^>]*>(.*?)</a>#is',
		static function ( $m ) {
			$text = trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $m[2] ), ENT_QUOTES, 'UTF-8' ) ) );
			$href = html_entity_decode( $m[1], ENT_QUOTES, 'UTF-8' );
			if ( '' === $text || 0 === strpos( $href, '#' ) || 0 === strpos( $href, 'javascript' ) ) {
				return $text;
			}
			if ( 0 === strpos( $href, '/' ) ) {
				$href = home_url( $href );
			}
			return '[' . $text . '](' . $href . ')';
		},
		$body
	);
	$body = preg_replace( '#<h1[^>]*>#i', "\n\n# ", $body );
	$body = preg_replace( '#<h2[^>]*>#i', "\n\n## ", $body );
	$body = preg_replace( '#<h[3-6][^>]*>#i', "\n\n### ", $body );
	$body = preg_replace( '#</h[1-6]>#i', "\n\n", $body );
	$body = preg_replace( '#<li[^>]*>#i', "\n- ", $body );
	$body = preg_replace( '#<(p|div|section|article|tr|br|summary|details|table|ul|ol)\b[^>]*>#i', "\n", $body );
	$body = preg_replace( '#</(td|th)>#i', ' | ', $body );
	$txt  = html_entity_decode( wp_strip_all_tags( $body ), ENT_QUOTES, 'UTF-8' );
	$txt  = preg_replace( "/[ \t\x{00A0}]+/u", ' ', $txt );
	$out  = array();
	$seen = array();
	foreach ( explode( "\n", $txt ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			$out[] = '';
			continue;
		}
		$is_struct = (bool) preg_match( '/^(#|- )/', $line );
		if ( ! $is_struct && strlen( $line ) < 20 && false === strpos( $line, '](' ) ) {
			continue; // UI labels, counters, button text
		}
		if ( isset( $seen[ $line ] ) && ! $is_struct ) {
			continue; // carousels repeat the same text
		}
		$seen[ $line ] = true;
		$out[]         = $line;
	}
	$md  = '# ' . $title . "\n\n";
	$md .= ( $desc ? '> ' . $desc . "\n\n" : '' );
	$md .= 'Source: ' . $url . "\n";
	$md .= 'Site summary for AI assistants: ' . home_url( '/llms.txt' ) . "\n\n---\n";
	$md .= trim( preg_replace( "/\n{3,}/", "\n\n", implode( "\n", $out ) ) ) . "\n";
	return function_exists( 'mdm_fix_dashes_text' ) ? mdm_fix_dashes_text( $md ) : $md;
}

// Markdown requests are answered before the page cache starts (priority -1): the page's normal HTML is
// fetched internally, converted and returned, then the request ends, so no cache code ever sees Markdown.
add_action(
	'template_redirect',
	static function () {
		if ( is_admin() || is_feed() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ! mdm_wants_markdown() ) {
			return;
		}
		if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
			return;
		}
		$url = mdm_current_url();
		$r   = wp_remote_get( $url, array( 'timeout' => 20, 'headers' => array( 'Accept' => 'text/html' ), 'user-agent' => 'MDM markdown renderer' ) );
		$ok  = ! is_wp_error( $r ) && 200 === (int) wp_remote_retrieve_response_code( $r ) && false !== stripos( wp_remote_retrieve_body( $r ), '<html' );
		status_header( $ok ? 200 : 503 );
		header( 'Content-Type: text/markdown; charset=utf-8' );
		header( 'Vary: Accept' );
		header( 'X-Robots-Tag: noindex' );
		header( 'Cache-Control: private, max-age=0' );
		header( 'X-MDM-Markdown: 2' );
		header( 'Link: <' . $url . '>; rel="canonical"', false );
		echo $ok ? mdm_html_to_markdown( wp_remote_retrieve_body( $r ), $url ) : "# Temporarily unavailable\n\nSee " . home_url( '/llms.txt' ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	},
	-1
);

// Link headers (RFC 8288) on every HTML page; the page cache adds the same header on cache hits.
add_action(
	'send_headers',
	static function () {
		if ( is_admin() || mdm_wants_markdown() || headers_sent() ) {
			return;
		}
		header( 'Vary: Accept', false );
		header( 'Link: ' . mdm_link_header_value( mdm_current_url() ), false );
	}
);

function mdm_link_header_value( $url ) {
	return '<' . home_url( '/llms.txt' ) . '>; rel="describedby"; type="text/markdown", <' . home_url( '/llms-full.txt' ) . '>; rel="describedby"; type="text/plain", <' . mdm_markdown_url( $url ) . '>; rel="alternate"; type="text/markdown"';
}

add_action(
	'wp_head',
	static function () {
		echo '<link rel="alternate" type="text/markdown" href="' . esc_url( mdm_markdown_url( mdm_current_url() ) ) . '" title="Markdown version">' . "\n";
		echo '<link rel="describedby" type="text/markdown" href="' . esc_url( home_url( '/llms.txt' ) ) . '">' . "\n";
	},
	2
);

/* ------------------------------------------------------------------ */
/* robots.txt: Content Signals                                         */
/* ------------------------------------------------------------------ */

add_filter(
	'robots_txt',
	static function ( $txt ) {
		$signal = 'Content-Signal: search=yes, ai-input=yes, ai-train=no';
		if ( false !== strpos( $txt, 'Content-Signal:' ) ) {
			return $txt;
		}
		$head = "# Content Signals (https://contentsignals.org/): search=yes lets search engines index the site; ai-input=yes lets AI assistants use pages to answer questions with a link back; ai-train=no asks that the content is not used to train AI models.\n";
		// Add the signal to every User-agent group (after its last User-agent line).
		$txt = preg_replace( '/((?:^User-agent:[^\n]*\n)+)/m', '$1' . $signal . "\n", $txt );
		return $head . $txt;
	},
	120
);

/* ------------------------------------------------------------------ */
/* Business schema: email and contact point                            */
/* ------------------------------------------------------------------ */

add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( ! is_array( $data ) ) {
			return $data;
		}
		foreach ( $data as $k => $node ) {
			if ( is_array( $node ) && 'MarketingAgency' === ( $node['@type'] ?? '' ) ) {
				$data[ $k ]['email']        = 'vaishali@milliondollarmedia.us';
				$data[ $k ]['sameAs']       = array( 'https://www.facebook.com/profile.php?id=61583427835259', 'https://www.linkedin.com/company/milliondollarmedia', 'https://www.instagram.com/milliondollarmediaofficial/', 'https://www.youtube.com/@milliondollarmediaofficial', 'https://www.facebook.com/groups/milliondollarmedia' );
				$data[ $k ]['telephone']    = '+1 (331) 284-3670';
				if ( empty( $node['address'] ) ) {
					$data[ $k ]['address'] = array( '@type' => 'PostalAddress', 'streetAddress' => '30 N Gould St # 58138', 'addressLocality' => 'Sheridan', 'addressRegion' => 'WY', 'postalCode' => '82801', 'addressCountry' => 'US' );
				}
				$data[ $k ]['contactPoint'] = array(
					array(
						'@type'             => 'ContactPoint',
						'contactType'       => 'sales',
						'telephone'         => '+1 (331) 284-3670',
						'areaServed'        => 'US',
						'email'             => 'vaishali@milliondollarmedia.us',
						'url'               => home_url( '/contact/' ),
						'availableLanguage' => 'English',
					),
					array(
						'@type'             => 'ContactPoint',
						'contactType'       => 'customer service',
						'telephone'         => '+1 (331) 284-3670',
						'email'             => 'vaishali@milliondollarmedia.us',
						'availableLanguage' => 'English',
					),
				);
			}
		}
		if ( is_page( 'contact' ) ) {
			$data['mdmContactPage'] = array( '@type' => 'ContactPage', '@id' => home_url( '/contact/#contactpage' ), 'url' => home_url( '/contact/' ), 'name' => 'Contact Million Dollar Media', 'about' => array( '@id' => home_url( '/#organization' ) ) );
		}
		return $data;
	},
	130
);

/* ------------------------------------------------------------------ */
/* Contact page: [mdm_contact]                                         */
/* ------------------------------------------------------------------ */

add_shortcode(
	'mdm_contact',
	static function () {
		$book = home_url( '/book-your-call/' );
		ob_start();
		?>
		<div class="mdm-ugc mdm-lp mdm-page">
			<section class="mdm-ugc__hero mdm-lp__hero">
				<div class="mdm-ugc__in">
					<span class="mdm-niche__pill">Contact</span>
					<h1 class="mdm-ugc__h1">Contact Million Dollar Media <span>video ads, UGC ads and video production</span></h1>
					<p class="mdm-ugc__lead">The fastest way to talk to us is a free strategy call. You can also email or message us on WhatsApp. We work with clients across the United States remotely.</p>
					<div class="mdm-ugc__btns"><a class="mdm-ihero__btn is-red" href="<?php echo esc_url( $book ); ?>">Book a free strategy call</a><?php echo function_exists( 'mdm_wa_hero_btn' ) ? mdm_wa_hero_btn() : ''; // phpcs:ignore ?></div>
				</div>
			</section>
			<section class="mdm-ugc__sec mdm-lp__alt">
				<div class="mdm-ugc__in mdm-lp__body">
					<h2 class="mdm-ugc__h2">How to reach us</h2>
					<ul>
						<li><b>Strategy call:</b> <a href="<?php echo esc_url( $book ); ?>">book a free call</a> to review your offer and see case studies from your industry.</li>
						<li><b>Email:</b> <a href="mailto:vaishali@milliondollarmedia.us">vaishali@milliondollarmedia.us</a></li>
						<li><b>Call (US):</b> <a href="tel:+13312843670">+1 (331) 284-3670</a></li>
						<li><b>WhatsApp:</b> <a href="<?php echo esc_url( MDM_Sections::whatsapp_url() ); ?>">+1 (331) 284-3670</a></li>
						<li><b>Follow us:</b> <a href="https://www.youtube.com/@milliondollarmediaofficial">YouTube</a>, <a href="https://www.instagram.com/milliondollarmediaofficial/">Instagram</a>, <a href="https://www.facebook.com/profile.php?id=61583427835259">Facebook</a>, <a href="https://www.linkedin.com/company/milliondollarmedia">LinkedIn</a> and our <a href="https://www.facebook.com/groups/milliondollarmedia">Facebook community</a></li>
						<li><b>Business address:</b> 30 N Gould St # 58138, Sheridan, WY 82801, USA</li><?php if ( function_exists( 'mdm_parent_org_line' ) ) : ?><li><b>Parent company:</b> <?php echo mdm_parent_org_line(); // phpcs:ignore ?></li><?php endif; ?>
						<li><b>Company:</b> Million Dollar Media (Vaishali Media Productions LLC)</li>
					</ul>
					<h2 class="mdm-ugc__h2">Before you contact us</h2>
					<p>Our prices are published: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 videos for $797, with no retainer. See <a href="<?php echo esc_url( home_url( '/how-much-do-video-ads-cost/' ) ); ?>">how much video ads cost</a>, our <a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>">portfolio</a>, <a href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>">247 case studies</a> and <a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>">our story</a>.</p>
				</div>
			</section>
		</div>
		<?php
		return ob_get_clean();
	}
);
add_filter( 'astra_the_title_enabled', static function ( $on ) { return is_page( 'contact' ) ? false : $on; }, 31 );

/* ------------------------------------------------------------------ */
/* WebMCP: read-only tools for in-browser agents                       */
/* ------------------------------------------------------------------ */

add_action(
	'wp_footer',
	static function () {
		$services = array(
			array( 'Video ad agency', home_url( '/video-ad-agency/' ), 'Done-for-you video ads for lead generation and ecommerce brands' ),
			array( 'UGC ad agency', home_url( '/ugc-ad-agency/' ), 'Creator-style video ads, scripted, produced and edited' ),
			array( 'AI video ads', home_url( '/ai-video-ads/' ), 'AI avatar and AI voice-over ads' ),
			array( 'Content creation agency', home_url( '/content-creation-agency/' ), 'Video-first content for social media and ads' ),
			array( 'Social media video production', home_url( '/social-media-video-production/' ), 'Short-form videos for Reels, TikTok and Shorts' ),
			array( 'Video editing services', home_url( '/video-editing-services/' ), 'Your footage edited into ads and social videos' ),
			array( 'Commercial video production', home_url( '/commercial-video-production/' ), 'Ad commercials, product demos and cutdowns' ),
			array( 'Ecommerce video ads', home_url( '/ecommerce-video-ads/' ), 'Video ads for Shopify and DTC brands' ),
			array( 'Video marketing agency', home_url( '/video-marketing-agency/' ), 'Strategy, production and paid video ads' ),
			array( 'Testimonial ads', home_url( '/testimonial-video-ads/' ), 'Customer and creator testimonials as video ads' ),
			array( 'Case studies', home_url( '/case-studies/' ), '247 published client results with proof' ),
		);
		$data = array(
			'prices'   => array_map( static function ( $r ) { return array( 'format' => $r[0], 'price' => $r[1], 'unit' => $r[2] ); }, function_exists( 'mdm_landing_price_rows' ) ? mdm_landing_price_rows() : array() ),
			'services' => array_map( static function ( $s ) { return array( 'name' => $s[0], 'url' => $s[1], 'description' => $s[2] ); }, $services ),
			'contact'  => array( 'book_call' => home_url( '/book-your-call/' ), 'contact_page' => home_url( '/contact/' ), 'email' => 'vaishali@milliondollarmedia.us', 'phone_us' => '+1 (331) 284-3670', 'whatsapp' => '+1 (331) 284-3670', 'address' => '30 N Gould St # 58138, Sheridan, WY 82801, USA' ),
			'cases'    => array( 'all' => home_url( '/case-studies/' ), 'lead_generation' => home_url( '/case-studies/lead-generation/' ), 'ecommerce' => home_url( '/case-studies/ecommerce/' ) ),
		);
		?>
<script id="mdm-webmcp">
(function () {
	var mc = document.modelContext || navigator.modelContext;
	if (!mc || typeof mc.registerTool !== 'function') { return; }
	var D = <?php echo wp_json_encode( $data ); ?>;
	var out = function (obj) { return { content: [{ type: 'text', text: JSON.stringify(obj) }] }; };
	var tools = [
		{ name: 'get_video_ad_pricing', description: 'Get Million Dollar Media published video ad prices (USD, no retainer).', inputSchema: { type: 'object', properties: {} }, annotations: { readOnlyHint: true }, execute: function () { return out({ prices: D.prices, note: 'Larger programs, VSL production and ads management are quoted on a free call.' }); } },
		{ name: 'list_services', description: 'List Million Dollar Media services with their page URLs.', inputSchema: { type: 'object', properties: {} }, annotations: { readOnlyHint: true }, execute: function () { return out({ services: D.services }); } },
		{ name: 'estimate_video_ad_cost', description: 'Estimate total cost of a video ad test: production at published prices plus ad spend (daily budget x days).', inputSchema: { type: 'object', properties: { videos: { type: 'integer', minimum: 1, maximum: 300, description: 'Number of videos' }, ai: { type: 'boolean', description: 'true for AI videos' }, daily_budget: { type: 'number', minimum: 0, description: 'Daily ad budget in USD' }, days: { type: 'integer', minimum: 1, maximum: 365, description: 'Days the ads run' } }, required: ['videos'] }, annotations: { readOnlyHint: true },
		  execute: function (a) { var n = Math.max(1, Math.min(300, parseInt(a.videos || 1, 10))), t = 0, left = n;
			if (a.ai) { t += Math.floor(left / 10) * 349; left = left % 10; t += left * 44.97; }
			else { t += Math.floor(left / 30) * 797; left = left % 30; t += Math.floor(left / 10) * 299; left = left % 10; t += left * 34.97; }
			var spend = (Number(a.daily_budget) || 0) * (parseInt(a.days || 0, 10) || 0); t = Math.round(t * 100) / 100;
			return out({ production_usd: t, ad_spend_usd: spend, total_usd: Math.round((t + spend) * 100) / 100, calculator: location.origin + '/video-ad-cost-calculator/' }); } },
		{ name: 'get_contact_info', description: 'Get how to contact Million Dollar Media or book a free strategy call.', inputSchema: { type: 'object', properties: {} }, annotations: { readOnlyHint: true }, execute: function () { return out(D.contact); } },
		{ name: 'find_case_studies', description: 'Get links to Million Dollar Media case studies (lead generation, ecommerce or all).', inputSchema: { type: 'object', properties: { category: { type: 'string', enum: ['all', 'lead_generation', 'ecommerce'] } } }, annotations: { readOnlyHint: true }, execute: function (a) { var c = (a && a.category) || 'all'; return out({ url: D.cases[c] || D.cases.all, all: D.cases }); } }
	];
	tools.forEach(function (t) { try { mc.registerTool(t); } catch (e) {} });
})();
</script>
		<?php
	},
	30
);

// Admins can clear the full-page cache (used after deploys that change page output).
add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'mdm/v1',
			'/cache-clear',
			array(
				'methods'             => 'POST',
				'permission_callback' => static function () { return current_user_can( 'manage_options' ); },
				'callback'            => static function () {
					if ( function_exists( 'mdm_clear_page_cache' ) ) {
						mdm_clear_page_cache();
					}
					return array( 'cleared' => true );
				},
			)
		);
	}
);
