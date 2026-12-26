<?php
/**
 * SEO fix plan, 9 Dec 2026 (DEVSYNX):
 *  - /commercial-video-production/: real client projects with their opening hooks, longer FAQ answers.
 *  - /video-ad-production/ ("ad production", position 9.8): real ad production examples.
 * Projects and hooks come from data/ugc.json (videos we produced for clients).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Real client ads: picks by industry, in a fixed order. */
function mdm_fix_projects( $want ) {
	if ( ! function_exists( 'mdm_ugc_data' ) ) {
		return array();
	}
	$d   = mdm_ugc_data();
	$out = array();
	foreach ( $want as $w ) {
		foreach ( (array) ( isset( $d['ugc'] ) ? $d['ugc'] : array() ) as $v ) {
			if ( $v['industry'] === $w[0] && 0 === strpos( (string) $v['hook'], $w[1] ) ) {
				$out[] = $v;
				break;
			}
		}
	}
	return $out;
}

function mdm_fix_project_grid( $items, $label ) {
	if ( ! $items || ! function_exists( 'mdm_ugc_tile' ) ) {
		return '';
	}
	$h = '<div class="mdm-fixproj">';
	foreach ( $items as $v ) {
		$name = 'SAAS' === $v['industry'] ? 'SaaS' : $v['industry'];
		$h   .= '<figure>' . mdm_ugc_tile( $v['id'], $name . ' ' . $label, $v['hook'] ) . '<figcaption><b>' . esc_html( $name ) . '</b>' . ( $v['hook'] ? '<span>Opens with: "' . esc_html( $v['hook'] ) . '"</span>' : '' ) . '<em>' . esc_html( $v['type'] ) . '</em></figcaption></figure>';
	}
	return $h . '</div>';
}

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		if ( empty( $pages['commercial-video-production'] ) ) {
			return $pages;
		}
		$c     = &$pages['commercial-video-production'];
		$items = mdm_fix_projects(
			array(
				array( 'Chiro', 'Struggling with a herniated disc' ),
				array( 'Electrician', "Don't hire my dad" ),
				array( 'Events', 'What if your night in Cayman' ),
				array( 'HVAC', 'Some people didn' ),
				array( 'Roofing', 'Every roofing company in the Bay Area' ),
				array( 'SAAS', 'A few bad reviews' ),
				array( 'Window & Doors', "What if replacing your window didn't" ),
				array( 'Finance', 'This is not a scam' ),
			)
		);
		$list = '<ul><li><b>Chiropractic clinic:</b> a pain-question commercial that names one condition in the first second, so only people with that problem keep watching.</li><li><b>Electrician:</b> a pattern-interrupt opener ("Don\'t hire my dad") that turns a family business story into a reason to call.</li><li><b>Events company:</b> a "what if" commercial selling a night out in the Cayman Islands.</li><li><b>HVAC company:</b> an objection-first spot that leads with doubts about a $0 down offer, then answers them with proof.</li><li><b>Roofing company:</b> a local call-out commercial for homeowners in the San Francisco Bay Area.</li><li><b>SaaS company:</b> a pain call-out about bad online reviews, then the product as the fix.</li><li><b>Windows and doors company:</b> a "what if" commercial about replacing windows without the usual hassle.</li><li><b>Business finance company:</b> an objection-first spot ("This is not a scam") for UK business owners waiting on funding.</li></ul>';
		$proj = array( 'Commercial video projects we produced', '<p>These are real commercials we scripted and produced for clients. Each one is a performance commercial: it opens with a hook built for one audience, shows proof and ends with one call to action. Tap a video to watch it.</p>' . mdm_fix_project_grid( $items, 'commercial' ) . $list . '<p>More finished commercials are in our <a href="/portfolio/">portfolio</a> and our <a href="/ugc-ads-examples/">UGC ads examples</a>, with the results they produced in our <a href="/case-studies/">case studies</a>. If you need ads rather than a single commercial, see our <a href="/video-ad-production/">video ad production</a> process, and for TV screens our <a href="/ctv-ads/">CTV ads</a>.</p>' );
		array_unshift( $c['body'], $proj );

		$longer = array(
			'What is commercial video production?' => 'Commercial video production is the planning, scripting, filming or generating, and editing of a video that promotes a business. Most commercials today run as ads on Facebook, Instagram, TikTok, YouTube and streaming apps, or on a website. We produce performance commercials, built in several versions so the ad account can find the one that brings the most leads and sales.',
			'How long does commercial video production take?' => 'With us, most commercials are delivered 24 to 48 hours after the brief is approved, and revision rounds are included before anything goes live. A traditional production with a crew, casting and locations usually takes several weeks, which is why brands that refresh ads every week use a faster, remote process.',
			'Which platforms are the commercials made for?' => 'We make commercials for Facebook, Instagram, TikTok and YouTube, plus streaming apps that play 16:9 video and website or landing page versions. Every commercial is delivered in vertical 9:16, square or 4:5 and horizontal 16:9, so the same idea can run in every placement without new filming.',
			'Can you also run the ads?' => 'Yes. You can take the commercials only and run them yourself, or let us run the media buying and testing as well. When we run the ads, the team that made the commercials sees which versions bring leads and sales, and the next batch of commercials is built on the winners.',
			'Do I need to be on camera?' => 'No. We can use vetted UGC creators, AI avatars or voice-over with B-roll and product footage. If you want to appear yourself, we write the script and a simple shot list, you film on a phone, and our editors turn the clips into finished commercials with captions, music and motion graphics.',
		);
		foreach ( $c['faq'] as &$f ) {
			if ( isset( $longer[ $f[0] ] ) ) {
				$f[1] = $longer[ $f[0] ];
			}
		}
		unset( $f, $c );
		return $pages;
	},
	30
);

/* /video-ad-production/: real ad production examples before the timeline. */
add_filter(
	'the_content',
	static function ( $html ) {
		if ( ! is_singular( 'post' ) || 'video-ad-production' !== get_post_field( 'post_name', get_the_ID() ) || false !== strpos( $html, 'mdm-fixproj' ) ) {
			return $html;
		}
		$items = mdm_fix_projects(
			array(
				array( 'MVA', "If you've been in a car accident" ),
				array( 'Solar', 'What if you could install' ),
				array( 'Recruitment', 'But getting no response' ),
				array( 'Supplements', 'Taller' ),
				array( 'Chiro', "Sitting all day at a desk" ),
				array( 'Finance', 'UK business owners' ),
				array( 'Roofing', 'Your roofer wants' ),
				array( 'SAAS', '87% of' ),
			)
		);
		if ( ! $items ) {
			return $html;
		}
		$box = '<div class="mdm-fixwrap"><h2 id="ad-production-examples">Ad production examples from our clients</h2><p>These are real ads from our ad production work for clients in eight industries. Under each one is the hook it opens with and the type of hook, so you can see how the first seconds change from one audience to the next.</p>' . mdm_fix_project_grid( $items, 'ad example' ) . '<p>See more in our <a href="/ugc-ads-examples/">UGC ads examples</a> and <a href="/portfolio/">portfolio</a>.</p></div>';
		if ( preg_match( '/<h2[^>]*>\s*How long does video ad production take/i', $html, $m, PREG_OFFSET_CAPTURE ) ) {
			return substr( $html, 0, $m[0][1] ) . $box . substr( $html, $m[0][1] );
		}
		return $html . $box;
	},
	26
);

/* Front page: links to the commercial, ad production and VSL guides (the home page has no services block). */
add_filter(
	'the_content',
	static function ( $html ) {
		if ( ! is_front_page() || ! in_the_loop() || false !== strpos( $html, 'mdm-services__guides' ) ) {
			return $html;
		}
		$links = array(
			'/commercial-video-production/' => 'Commercial video production',
			'/video-ad-production/'         => 'Ad production: process and prices',
			'/what-is-a-vsl/'               => 'What is a VSL? Price and examples',
			'/ugc-ads-examples/'            => 'UGC ads examples',
			'/how-much-do-video-ads-cost/'  => 'How much video ads cost',
		);
		$nav = '<div class="mdm-homeguides"><nav class="mdm-services__guides" aria-label="Popular services and guides"><span>Popular:</span>';
		foreach ( $links as $u => $t ) {
			$nav .= '<a href="' . esc_url( home_url( $u ) ) . '">' . esc_html( $t ) . '</a>';
		}
		$nav .= '</nav></div>';
		$pos = strrpos( $html, '<div class="mdm-newhome">' );
		if ( false === $pos ) {
			return $html . $nav;
		}
		return substr( $html, 0, $pos ) . $nav . substr( $html, $pos );
	},
	10000
);

/* Front page: second link row to service pages Google has not indexed yet (26 Dec). */
add_filter(
	'the_content',
	static function ( $html ) {
		if ( ! is_front_page() || ! in_the_loop() || false !== strpos( $html, 'aria-label="More video services"' ) ) {
			return $html;
		}
		$links = array(
			'/video-production/'              => 'Video production company',
			'/content-creation-agency/'       => 'Content creation agency',
			'/social-media-video-production/' => 'Social media video production',
			'/testimonial-video-ads/'         => 'Testimonial video ads',
			'/animated-video-production/'     => 'Animated video production',
			'/sizzle-reel/'                   => 'Sizzle reel editing',
			'/creative-strategist/'           => 'Creative strategist',
			'/plumbing-video-production/'     => 'Plumbing video production',
		);
		$nav = '<style>.mdm-homeguides{flex-wrap:wrap}.mdm-homeguides>.mdm-services__guides{flex:1 1 100%;max-width:100%}</style><nav class="mdm-services__guides" aria-label="More video services"><span>More services:</span>';
		foreach ( $links as $u => $t ) {
			$nav .= '<a href="' . esc_url( home_url( $u ) ) . '">' . esc_html( $t ) . '</a>';
		}
		$nav .= '</nav>';
		$a = strpos( $html, 'aria-label="Popular services and guides"' );
		$e = false === $a ? false : strpos( $html, '</nav>', $a );
		if ( false === $e ) {
			return $html . $nav;
		}
		$e += 6;
		return substr( $html, 0, $e ) . $nav . substr( $html, $e );
	},
	10001
);
