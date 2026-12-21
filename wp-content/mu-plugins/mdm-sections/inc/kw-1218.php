<?php
/**
 * Keyword group work (18 Dec 2026), from Search Console 15 Sep to 15 Dec:
 *   CTV:      ctv ad production 9.8, connected tv ads 10.8, connected tv advertising company 15.6,
 *             ctv advertising agency 20.7, connected tv advertising services 22 -> /ctv-ads/
 *   Video ad production: ad production 9.8, video ad production 14, video ads production 18.2,
 *             ad video production 23.2, advertising video production 37.3 (split over 3 pages)
 *             -> /video-ad-production/ is the one page for these.
 *   VSL:      vsl 12.4, vsl price 14.4, vsl cost 16.9 -> guide keeps "what is a vsl", price box
 *             sends buyers to /vsl-production/.
 *
 * @package MDM_Sections
 */

defined( 'ABSPATH' ) || exit;

/* Titles and descriptions. */
add_filter(
	'mdm_seo_meta_map',
	static function ( $map ) {
		$map['/ctv-ads/']             = array( 'CTV Ads: Connected TV Ad Production Agency', 'CTV ad production agency: 15 and 30 second connected TV ad videos in 16:9, made to your platform specs. We make the creative; you buy media where you like.' );
		$map['/video-ad-production/'] = array( 'Video Ad Production: Process, Cost and Prices', 'Video ad production, step by step: script, shoot, edit and delivery in 24 to 48 hours. Advertising video production from $34.97 per ad, $299 for 10.' );
		return $map;
	},
	30
);

/* CTV: agency wording, a section on choosing a CTV agency and one FAQ. */
add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		if ( empty( $pages['ctv-ads'] ) ) {
			return $pages;
		}
		$c       = &$pages['ctv-ads'];
		$c['h1'] = array( 'CTV Ads', 'connected TV ad production for the big screen' );
		$c['answer'] = array( 'What are CTV ads?', 'CTV ads, or connected TV ads, are video ads shown on streaming apps watched on a television, through smart TVs and streaming devices. They play full screen, usually for 15 or 30 seconds, and are often not skippable. Million Dollar Media is a CTV ad production agency: we make CTV-ready ad videos in 16:9, and the media is bought through your CTV platform.' );
		$sec  = array(
			'Choosing a CTV advertising agency: creative or media?',
			'<p>"CTV advertising agency" can mean two different jobs, and many campaigns need both:</p>'
			. '<table><thead><tr><th></th><th>CTV creative agency (us)</th><th>CTV media agency or platform</th></tr></thead><tbody>'
			. '<tr><td>What they do</td><td>Script, produce and edit the ad videos</td><td>Buy the airtime and target the audience</td></tr>'
			. '<tr><td>What you get</td><td>15 and 30 second 16:9 files, exported to the platform specs</td><td>Impressions on streaming apps, reporting</td></tr>'
			. '<tr><td>How it is priced</td><td>Per video; CTV versions quoted on a free call</td><td>By media budget, usually per thousand impressions</td></tr>'
			. '</tbody></table>'
			. '<p>Questions to ask any CTV agency: who writes the script, how many versions you get to test, whether the files are made to your platform\'s spec sheet, and who owns the final files. If you already have a media buyer or a self-serve CTV platform, a production agency like ours fills the creative side.</p>',
		);
		$body = isset( $c['body'] ) ? (array) $c['body'] : array();
		$have = array_map( static function ( $b ) { return $b[0]; }, $body );
		if ( ! in_array( $sec[0], $have, true ) ) {
			$body[] = $sec;
		}
		$c['body'] = $body;
		$faq = isset( $c['faq'] ) ? (array) $c['faq'] : array();
		$q   = array_map( static function ( $f ) { return $f[0]; }, $faq );
		if ( ! in_array( 'Are you a CTV advertising agency?', $q, true ) ) {
			array_unshift( $faq, array( 'Are you a CTV advertising agency?', 'We are a CTV ad production agency. We write, produce and edit connected TV ad videos and export them to your platform\'s specs. We do not buy CTV media; that is done through your CTV platform or media buyer, and we work alongside them.' ) );
		}
		$c['faq'] = $faq;
		unset( $c );
		return $pages;
	},
	75
);

/* Video ad production: service box after the definition, naming the synonyms people search. */
add_filter(
	'the_content',
	static function ( $html ) {
		if ( ! is_singular( 'post' ) || 'video-ad-production' !== get_post_field( 'post_name', get_the_ID() ) || false !== strpos( $html, 'mdm-k1218-vap' ) ) {
			return $html;
		}
		$box = '<div class="mdm-post-callout mdm-k1218-vap"><p><b>Need video ads produced?</b> Million Dollar Media does video ad production (also called ad production or advertising video production) for Facebook, Instagram, TikTok, YouTube and CTV: hook-first scripts, UGC creators, AI avatars or your own footage, edited with captions in every size.</p>'
			. '<ul><li>$34.97 per ad video, $44.97 for an AI video</li><li>10 videos for $299, 30 for $797</li><li>Most videos delivered in 24 to 48 hours, revision rounds included</li></ul>'
			. '<p><a href="/book-your-call/">Book a free call</a> or see <a href="/portfolio/">ads we produced</a>.</p></div>';
		return mdm_c1217_insert_before( $html, '/<h2[^>]*>\s*The video ad production process/i', $box );
	},
	28
);

/* VSL guide: price box after the definition for "vsl price" and "vsl cost" searchers. */
add_filter(
	'the_content',
	static function ( $html ) {
		if ( ! is_singular( 'post' ) || 'what-is-a-vsl' !== get_post_field( 'post_name', get_the_ID() ) || false !== strpos( $html, 'mdm-k1218-vsl' ) ) {
			return $html;
		}
		$box = '<div class="mdm-post-callout mdm-k1218-vsl"><p><b>VSL price at a glance:</b></p>'
			. '<ul><li>Short VSL-style ad (45 to 60 seconds): $34.97, or $44.97 as an AI VSL</li><li>10 short VSL ads: $299; 30: $797</li><li>Full VSL (3 to 20 minutes) for a landing page: quoted on a free call</li></ul>'
			. '<p>Script, voice, edit and captions are included, and most short VSL ads are delivered in 24 to 48 hours. See our <a href="/vsl-production/">VSL production service</a>.</p></div>';
		return mdm_c1217_insert_before( $html, '/<h2[^>]*>\s*VSL vs\. a text sales page/i', $box );
	},
	27
);

/*
 * /commercial-video-production/: "commercial video production" (2,400/mo, Semrush 25 Nov) shows the page
 * 515 times in 28 days at position 41.6. Adds the "company" wording the results use, a section on
 * choosing a commercial video production company, a section for local service businesses built from
 * the real projects listed on the page, and two FAQs.
 */
add_filter(
	'mdm_seo_meta_map',
	static function ( $map ) {
		$map['/commercial-video-production/'] = array( 'Commercial Video Production Company: Prices and Examples', 'Commercial video production company for brands and local businesses: ad commercials, product and UGC spots, from $34.97 per video in 24 to 48 hours.' );
		return $map;
	},
	30
);

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		if ( empty( $pages['commercial-video-production'] ) ) {
			return $pages;
		}
		$c      = &$pages['commercial-video-production'];
		$choose = array(
			'How to choose a commercial video production company',
			'<ol><li><b>Start with where the commercial will run.</b> A broadcast TV spot, a streaming ad and a set of social ads need different lengths, sizes and budgets. Pick a company that makes the kind you need most.</li>'
			. '<li><b>Ask to see commercials, not showreels.</b> Look for real client commercials in your format, and ask what each one was made to achieve.</li>'
			. '<li><b>Check how results are measured.</b> For ads, the useful numbers are cost per lead, cost per sale and return on ad spend, not views.</li>'
			. '<li><b>Ask how many versions you get.</b> Several hooks of the same commercial let your ad account find the winner. One polished cut gives you nothing to test.</li>'
			. '<li><b>Get the price and timeline in writing.</b> What is included, how many revision rounds, which sizes, and who owns the final files.</li></ol>'
			. '<p>Questions worth asking on the first call: Who writes the script? Who is on camera? What do you need from us? How fast is the first draft? Our answers are on this page: scripts are written for you, talent can be creators, AI avatars or your team, the brief is one questionnaire, and most commercials arrive in 24 to 48 hours.</p>',
		);
		$local  = array(
			'Commercials for local service businesses',
			'<p>Many of the commercials above were made for local businesses: a chiropractic clinic, an electrician, an HVAC company, a roofing company and a window and door company. A local commercial works differently from a national brand spot:</p>'
			. '<ul><li><b>Name the area and the problem early,</b> so the right homeowners keep watching.</li><li><b>Show the real team, trucks or clinic</b> when you have that footage; trust is the main thing being sold.</li><li><b>One offer and one action:</b> book an inspection, call, or fill in a short form.</li><li><b>Run it where your customers are:</b> social feeds and YouTube targeted to your service area, and streaming apps through <a href="/ctv-ads/">CTV ads</a>.</li></ul>'
			. '<p>See <a href="/case-studies/lead-generation/">lead generation case studies</a> for published results from local lead generation campaigns.</p>',
		);
		$body = isset( $c['body'] ) ? (array) $c['body'] : array();
		$have = array_map( static function ( $b ) { return $b[0]; }, $body );
		foreach ( array( $choose, $local ) as $sec ) {
			if ( ! in_array( $sec[0], $have, true ) ) {
				$body[] = $sec;
			}
		}
		$c['body'] = $body;
		$faq = isset( $c['faq'] ) ? (array) $c['faq'] : array();
		$q   = array_map( static function ( $f ) { return $f[0]; }, $faq );
		$add = array(
			array( 'What does a commercial video production company do?', 'A commercial video production company plans, scripts, films or generates, and edits videos that promote a business, then delivers them in the sizes each placement needs. We do all of that for ad commercials, product commercials, UGC-style spots and VSLs, from $34.97 per video.' ),
			array( 'How much does a 30 second commercial cost?', 'It depends on the crew, talent and where it airs. Our ad commercials cost $34.97 each, $299 for 10 and $797 for 30, which covers 15 to 60 second spots for social and YouTube. TV and streaming versions with 15 and 30 second cuts are quoted on a free call.' ),
		);
		foreach ( $add as $f ) {
			if ( ! in_array( $f[0], $q, true ) ) {
				array_splice( $faq, 1, 0, array( $f ) );
			}
		}
		$c['faq'] = $faq;
		unset( $c );
		return $pages;
	},
	76
);

/*
 * /video-editing-services/: "video editing services" (2,400/mo, Semrush 2 Dec); 16 impressions at position 53.
 * Adds the price-led title, a pricing table, a section for agencies outsourcing editing (white label is a
 * published offer on /agency-owners/), the kinds of footage we edit, and three FAQs.
 */
add_filter(
	'mdm_seo_meta_map',
	static function ( $map ) {
		$map['/video-editing-services/'] = array( 'Video Editing Services From $34.97: Ads and Social Videos', 'Video editing services for ads and social media: hooks, captions, motion graphics, every size. $34.97 per video, 10 for $299, in 24 to 48 hours.' );
		return $map;
	},
	30
);

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		if ( empty( $pages['video-editing-services'] ) ) {
			return $pages;
		}
		$c     = &$pages['video-editing-services'];
		$price = array(
			'Video editing prices',
			'<p>We price per finished video, not per hour or per minute of footage, so you know the cost before we start:</p>'
			. '<table><thead><tr><th>What you get</th><th>Price</th></tr></thead><tbody>'
			. '<tr><td>One edited ad video (45 to 60 seconds)</td><td>$34.97</td></tr>'
			. '<tr><td>One AI video</td><td>$44.97</td></tr>'
			. '<tr><td>10 edited videos</td><td>$299</td></tr>'
			. '<tr><td>30 edited videos</td><td>$797</td></tr>'
			. '<tr><td>GIF ad / image ad</td><td>$24.97 / $14.97</td></tr>'
			. '<tr><td>Longer edits (VSLs, sizzle reels, long-form)</td><td>Quoted on a free call</td></tr>'
			. '</tbody></table>'
			. '<p>Every price includes the hook, cuts, captions, music and sound, motion graphics, revision rounds and exports in 9:16, 1:1 or 4:5, and 16:9. No retainer.</p>',
		);
		$kinds = array(
			'What footage we edit',
			'<ul><li><b>UGC and creator footage:</b> raw clips from creators or influencers turned into ads. See <a href="/ugc-ad-agency/">UGC ad agency</a>.</li>'
			. '<li><b>Phone footage from your team:</b> walk-throughs, job sites, clinics, products in use.</li>'
			. '<li><b>Customer testimonials:</b> cut into short proof ads. See <a href="/testimonial-video-ads/">testimonial ads</a>.</li>'
			. '<li><b>Product and brand footage:</b> existing shoots re-cut into new ads and sizes.</li>'
			. '<li><b>Sales and event footage:</b> VSLs and sizzle reels. See <a href="/vsl-production/">VSL production</a> and <a href="/sizzle-reel/">sizzle reel</a>.</li></ul>',
		);
		$agency = array(
			'Outsourced video editing for agencies',
			'<p>Agencies use our editors as their editing team: you send the footage and brief, we deliver finished ads under your brand, and you present them to your client. It is white label, so the client sees your agency, not us. Prices are the same published per-video prices, which makes the cost easy to build into your own quote. See <a href="/agency-owners/">white label video ads for agencies</a>.</p>',
		);
		$body = isset( $c['body'] ) ? (array) $c['body'] : array();
		$have = array_map( static function ( $b ) { return $b[0]; }, $body );
		foreach ( array( $price, $kinds, $agency ) as $sec ) {
			if ( ! in_array( $sec[0], $have, true ) ) {
				$body[] = $sec;
			}
		}
		$c['body'] = $body;
		$faq = isset( $c['faq'] ) ? (array) $c['faq'] : array();
		$q   = array_map( static function ( $f ) { return $f[0]; }, $faq );
		$add = array(
			array( 'How much does video editing cost per minute?', 'We do not charge per minute. Each finished ad or social video of 45 to 60 seconds costs $34.97, 10 cost $299 and 30 cost $797, whatever the amount of raw footage. Longer edits such as VSLs and sizzle reels are quoted on a free call.' ),
			array( 'Can agencies outsource video editing to you?', 'Yes. Our editing is white label: agencies send footage and a brief, and we deliver finished ads they can present under their own brand, at the same published per-video prices.' ),
			array( 'Do you offer professional video editing for small businesses?', 'Yes. Many of our clients are local businesses and small brands. You can order a single edited video for $34.97 with no retainer, send footage filmed on a phone, and get the finished video in 24 to 48 hours for most edits.' ),
		);
		foreach ( $add as $f ) {
			if ( ! in_array( $f[0], $q, true ) ) {
				$faq[] = $f;
			}
		}
		$c['faq'] = $faq;
		unset( $c );
		return $pages;
	},
	76
);

/*
 * /video-marketing-agency/: "video marketing agency" (2,950/mo, Semrush 25 Nov). Indexed, but no query
 * impressions in 3 months; Google shows the home page for "local video marketing agency" (48) and the
 * LA page for "video marketing agency los angeles" (38.4). Adds "services" and "small business" wording,
 * a services hub section linking every service page, and more links in from the service pages.
 */
add_filter(
	'mdm_seo_meta_map',
	static function ( $map ) {
		$map['/video-marketing-agency/'] = array( 'Video Marketing Agency and Services: Strategy to Ads', 'Video marketing agency for brands and local businesses: strategy, video production and paid video ads in one team. 247 published case studies, from $34.97.' );
		return $map;
	},
	30
);

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		if ( ! empty( $pages['video-marketing-agency'] ) ) {
			$c   = &$pages['video-marketing-agency'];
			$hub = array(
				'Video marketing services we offer',
				'<p>Each service can be ordered on its own or as part of one plan:</p><ul>'
				. '<li><a href="/video-ad-production/">Video ad production</a>: hook-first ads for Facebook, Instagram, TikTok and YouTube.</li>'
				. '<li><a href="/ugc-ad-agency/">UGC ads</a> and <a href="/testimonial-video-ads/">testimonial ads</a>: creators and customers on camera.</li>'
				. '<li><a href="/vsl-production/">VSL production</a>: short VSL ads and full video sales letters.</li>'
				. '<li><a href="/tiktok-video-ads/">TikTok video ads</a> and <a href="/youtube-video-ads/">YouTube video ads</a>: made for each platform.</li>'
				. '<li><a href="/ctv-ads/">CTV ads</a> and <a href="/commercial-video-production/">commercial video production</a>: spots for TV screens and streaming.</li>'
				. '<li><a href="/social-media-video-production/">Social media video production</a> and <a href="/content-creation-agency/">content creation</a>: videos for organic posting.</li>'
				. '<li><a href="/video-editing-services/">Video editing services</a>: your footage, edited into ads and social videos.</li>'
				. '<li><a href="/ai-video-ads/">AI video ads</a> and <a href="/animated-video-production/">animated videos</a>: no camera needed.</li></ul>',
			);
			$local = array(
				'Video marketing for small and local businesses',
				'<p>A local business does not need a big brand budget to use video. Video ads can be targeted to a service area, so a roofer, HVAC company, med spa or real estate agent only pays to reach people nearby. A simple plan that works for many local businesses:</p>'
				. '<ol><li>Three to five short ads, each with a different hook, made from phone footage of the team and real jobs.</li><li>One clear offer, such as a free inspection, a first visit price or a home valuation.</li><li>A short form or a call button, so leads come in while the ad is fresh.</li><li>New hooks every few weeks, keeping the winners running.</li></ol>'
				. '<p>Ad videos start at $34.97 with no retainer. See results in our <a href="/case-studies/lead-generation/">lead generation case studies</a> and industry pages for <a href="/real-estate-video-marketing/">real estate video marketing</a>, <a href="/roofing-video-ads/">roofing</a> and <a href="/med-spa-video-ads/">med spas</a>.</p>',
			);
			$body = isset( $c['body'] ) ? (array) $c['body'] : array();
			$have = array_map( static function ( $b ) { return $b[0]; }, $body );
			if ( ! in_array( $hub[0], $have, true ) ) {
				array_unshift( $body, $hub );
			}
			if ( ! in_array( $local[0], $have, true ) ) {
				$body[] = $local;
			}
			$c['body'] = $body;
			$faq = isset( $c['faq'] ) ? (array) $c['faq'] : array();
			$q   = array_map( static function ( $f ) { return $f[0]; }, $faq );
			$add = array(
				array( 'What video marketing services do you offer?', 'Strategy, video production and paid video ads. Production covers video ads, UGC and testimonial ads, VSLs, TikTok and YouTube ads, CTV and commercial spots, social media videos, editing of your footage, AI and animated videos. Ad videos start at $34.97, 10 for $299 and 30 for $797.' ),
				array( 'Do you work with small and local businesses?', 'Yes. Many of our published case studies are local service businesses such as HVAC and roofing companies. You can start with a few ad videos at $34.97 each, with no retainer, and target the ads to your service area.' ),
			);
			foreach ( $add as $f ) {
				if ( ! in_array( $f[0], $q, true ) ) {
					$faq[] = $f;
				}
			}
			$c['faq'] = $faq;
			unset( $c );
		}
		$link = array( '/video-marketing-agency/', 'Video marketing agency' );
		foreach ( array( 'vsl-production', 'tiktok-video-ads', 'youtube-video-ads', 'video-editing-services', 'commercial-video-production', 'los-angeles-ca' ) as $slug ) {
			if ( empty( $pages[ $slug ] ) ) {
				continue;
			}
			$rel = isset( $pages[ $slug ]['related'] ) ? (array) $pages[ $slug ]['related'] : array();
			$has = false;
			foreach ( $rel as $r ) {
				if ( '/video-marketing-agency/' === $r[0] ) {
					$has = true;
				}
			}
			if ( ! $has ) {
				$rel[] = $link;
			}
			$pages[ $slug ]['related'] = $rel;
		}
		return $pages;
	},
	77
);

/*
 * /content-creation-agency/: "content creation agency" (2,900/mo, KD 17, Semrush 2 Dec). URL Inspection:
 * discovered, not indexed. Adds a price-led title, a worked example of a monthly video plan (labeled as an
 * example), a by-platform table linking the platform pages, two FAQs and more links in.
 */
add_filter(
	'mdm_seo_meta_map',
	static function ( $map ) {
		$map['/content-creation-agency/'] = array( 'Content Creation Agency: Video Content From $34.97', 'Content creation agency for video: UGC-style, short-form social and ad videos from $34.97, 10 for $299, 30 for $797. Delivered in 24 to 48 hours.' );
		return $map;
	},
	30
);

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		if ( ! empty( $pages['content-creation-agency'] ) ) {
			$c    = &$pages['content-creation-agency'];
			$plan = array(
				'What a monthly content plan looks like',
				'<p>Here is an example of how a brand might use our published packs. It is an illustration, not a client plan; we build yours on the free call.</p>'
				. '<table><thead><tr><th></th><th>10 videos ($299)</th><th>30 videos ($797)</th></tr></thead><tbody>'
				. '<tr><td>Ad videos with different hooks</td><td>5</td><td>15</td></tr>'
				. '<tr><td>Short-form posts for Reels, TikTok and Shorts</td><td>3</td><td>9</td></tr>'
				. '<tr><td>Testimonial or product demo videos</td><td>2</td><td>6</td></tr>'
				. '<tr><td>Posting rhythm it supports</td><td>About 2 or 3 new videos a week</td><td>About 1 new video a day</td></tr>'
				. '</tbody></table>'
				. '<p>Each video comes in the sizes you need, with captions and music. Ads that win can be cut into new hook versions the next month, so the plan gets sharper over time.</p>',
			);
			$plat = array(
				'Content creation by platform',
				'<table><thead><tr><th>Platform</th><th>Format we deliver</th><th>More</th></tr></thead><tbody>'
				. '<tr><td>TikTok</td><td>9:16, native and UGC-style</td><td><a href="/tiktok-video-ads/">TikTok video ads</a></td></tr>'
				. '<tr><td>Instagram and Facebook</td><td>9:16 Reels and Stories, 1:1 or 4:5 feed</td><td><a href="/social-media-video-production/">Social media video production</a></td></tr>'
				. '<tr><td>YouTube</td><td>16:9 in-stream, 9:16 Shorts</td><td><a href="/youtube-video-ads/">YouTube video ads</a></td></tr>'
				. '<tr><td>Landing pages</td><td>VSLs and testimonial videos</td><td><a href="/vsl-production/">VSL production</a></td></tr>'
				. '<tr><td>TV and streaming</td><td>16:9, 15 and 30 seconds</td><td><a href="/ctv-ads/">CTV ads</a></td></tr>'
				. '</tbody></table>',
			);
			$body = isset( $c['body'] ) ? (array) $c['body'] : array();
			$have = array_map( static function ( $b ) { return $b[0]; }, $body );
			foreach ( array( $plan, $plat ) as $sec ) {
				if ( ! in_array( $sec[0], $have, true ) ) {
					$body[] = $sec;
				}
			}
			$c['body'] = $body;
			$faq = isset( $c['faq'] ) ? (array) $c['faq'] : array();
			$q   = array_map( static function ( $f ) { return $f[0]; }, $faq );
			$add = array(
				array( 'Do you create content for organic posting or only for ads?', 'Both. We make ad videos for paid campaigns and short-form videos for organic posting on Reels, TikTok and Shorts. Many brands order one pack and use the same footage for both, with a different edit for each.' ),
				array( 'Do you offer content creation services for small businesses?', 'Yes. There is no retainer, so a small business can start with one video at $34.97 or a pack of 10 for $299. Footage filmed on a phone is enough, and most videos are delivered in 24 to 48 hours.' ),
			);
			foreach ( $add as $f ) {
				if ( ! in_array( $f[0], $q, true ) ) {
					$faq[] = $f;
				}
			}
			$c['faq'] = $faq;
			unset( $c );
		}
		$link = array( '/content-creation-agency/', 'Content creation agency' );
		foreach ( array( 'tiktok-video-ads', 'youtube-video-ads', 'video-editing-services', 'testimonial-video-ads', 'vsl-production', 'commercial-video-production' ) as $slug ) {
			if ( empty( $pages[ $slug ] ) ) {
				continue;
			}
			$rel = isset( $pages[ $slug ]['related'] ) ? (array) $pages[ $slug ]['related'] : array();
			$has = false;
			foreach ( $rel as $r ) {
				if ( '/content-creation-agency/' === $r[0] ) {
					$has = true;
				}
			}
			if ( ! $has ) {
				$rel[] = $link;
			}
			$pages[ $slug ]['related'] = $rel;
		}
		return $pages;
	},
	78
);

/*
 * /sizzle-reel/: "sizzle reel" (2,900/mo, KD 27, Semrush 2 Dec). No impressions yet. The search is
 * mostly informational, so this adds a question-led title, a timed template (labeled as an example),
 * a pre-edit checklist, a comparison with trailers and highlight reels, and two FAQs. Price stays
 * "quoted on a free call": there is no published sizzle reel price.
 */
add_filter(
	'mdm_seo_meta_map',
	static function ( $map ) {
		$map['/sizzle-reel/'] = array( 'What Is a Sizzle Reel? Meaning, Template and Editing', 'What a sizzle reel is, a 90 second sizzle reel template, how long it should be and what to send an editor. Sizzle reel editing from your existing footage.' );
		return $map;
	},
	30
);

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		if ( empty( $pages['sizzle-reel'] ) ) {
			return $pages;
		}
		$c    = &$pages['sizzle-reel'];
		$tmpl = array(
			'Sizzle reel template: a 90 second structure',
			'<p>An example structure for a brand or show sizzle reel. Change the timings to fit your footage; the order is what matters.</p>'
			. '<table><thead><tr><th>Time</th><th>Part</th><th>What goes in it</th></tr></thead><tbody>'
			. '<tr><td>0 to 10 s</td><td>Cold open</td><td>The single strongest moment: a reaction, a big line or a striking shot. No logo yet.</td></tr>'
			. '<tr><td>10 to 20 s</td><td>Title</td><td>Name and one line that says what it is and who it is for.</td></tr>'
			. '<tr><td>20 to 50 s</td><td>The core</td><td>Three or four short moments that show the idea, the people or the product at their best.</td></tr>'
			. '<tr><td>50 to 70 s</td><td>Proof</td><td>Audience reactions, numbers you can share, press or testimonials.</td></tr>'
			. '<tr><td>70 to 85 s</td><td>Build</td><td>Faster cuts on the music to the peak.</td></tr>'
			. '<tr><td>85 to 90 s</td><td>Close</td><td>Logo, contact and the next step you want the viewer to take.</td></tr>'
			. '</tbody></table>',
		);
		$check = array(
			'What to send before a sizzle reel is edited',
			'<ul><li><b>Your best footage,</b> marked with the moments you love, so nothing important is missed.</li>'
			. '<li><b>Who will watch it</b> (a network, investors, sponsors, buyers) and the decision you want from them.</li>'
			. '<li><b>Rights:</b> permission for every clip, logo and person shown, and any music you own.</li>'
			. '<li><b>Proof:</b> numbers, press and quotes you are allowed to use.</li>'
			. '<li><b>Brand assets:</b> logo, fonts and colors.</li>'
			. '<li><b>Length and sizes:</b> the main cut, plus any vertical <a href="/social-media-video-production/">social cutdowns</a>.</li></ul>'
			. '<p>Have raw footage but no time? Our <a href="/video-editing-services/">video editing services</a> cover ads and social edits from the same clips.</p>',
		);
		$vs = array(
			'Sizzle reel vs. trailer vs. highlight reel',
			'<div class="mdm-ugc__tablewrap"><table><thead><tr><th></th><th>Sizzle reel</th><th>Trailer</th><th>Highlight reel</th></tr></thead><tbody>'
			. '<tr><td>Goal</td><td>Sell an idea, brand or show to a decision maker</td><td>Get an audience to watch a finished film or show</td><td>Show the best moments of an event or season</td></tr>'
			. '<tr><td>Viewer</td><td>Networks, investors, sponsors, buyers</td><td>The public</td><td>Attendees, fans, future sponsors</td></tr>'
			. '<tr><td>Typical length</td><td>1 to 3 minutes</td><td>1 to 2.5 minutes</td><td>1 to 5 minutes</td></tr>'
			. '</tbody></table></div>',
		);
		$body = isset( $c['body'] ) ? (array) $c['body'] : array();
		$have = array_map( static function ( $b ) { return $b[0]; }, $body );
		foreach ( array( $tmpl, $check, $vs ) as $sec ) {
			if ( ! in_array( $sec[0], $have, true ) ) {
				$body[] = $sec;
			}
		}
		$c['body'] = $body;
		$faq = isset( $c['faq'] ) ? (array) $c['faq'] : array();
		$q   = array_map( static function ( $f ) { return $f[0]; }, $faq );
		$add = array(
			array( 'What is a sizzle reel in TV?', 'In TV, a sizzle reel is a short video, often around 2 minutes, used to pitch a show idea to a network or streamer before the show is made. It shows the host, the format and the tone with real footage, so buyers can picture the series.' ),
			array( 'What makes a good sizzle reel?', 'A strong first ten seconds, one clear idea, real moments instead of explanations, proof such as reactions or numbers, music that builds, and a clear ending with a name and a contact. Keep it short: cut anything the viewer would skip.' ),
		);
		foreach ( $add as $f ) {
			if ( ! in_array( $f[0], $q, true ) ) {
				array_unshift( $faq, $f );
			}
		}
		$c['faq'] = $faq;
		unset( $c );
		return $pages;
	},
	79
);

/*
 * /ad-creative-agency/: "creative agencies" (2,900/mo, KD 20, Semrush 2 Dec). No impressions yet.
 * Adds the price to the title, a "types of creative agencies" table for the broad search, the published
 * ad creative price list, how creative testing works, and two FAQs (performance creative, white label).
 */
add_filter(
	'mdm_seo_meta_map',
	static function ( $map ) {
		$map['/ad-creative-agency/'] = array( 'Creative Agencies for Ads: Ad Creatives From $14.97', 'Types of creative agencies and how an ad creative agency works: video, UGC, AI, image and GIF ads from $14.97, with hook testing, in 24 to 48 hours.' );
		return $map;
	},
	30
);

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		if ( empty( $pages['ad-creative-agency'] ) ) {
			return $pages;
		}
		$c     = &$pages['ad-creative-agency'];
		$types = array(
			'Types of creative agencies',
			'<div class="mdm-ugc__tablewrap"><table><thead><tr><th>Type</th><th>What they make</th><th>Best for</th></tr></thead><tbody>'
			. '<tr><td>Performance creative agency (us)</td><td>Ad videos, UGC, AI, image and GIF ads in many versions</td><td>Brands running paid social and YouTube ads</td></tr>'
			. '<tr><td>Brand or design agency</td><td>Logos, brand identity, campaigns, websites</td><td>New brands and rebrands</td></tr>'
			. '<tr><td>Video production company</td><td>Filmed commercials and brand films</td><td>One polished piece with a crew</td></tr>'
			. '<tr><td>Content or social agency</td><td>Posts and videos for organic channels</td><td>Steady social posting</td></tr>'
			. '<tr><td>Full-service ad agency</td><td>Strategy, creative and media buying</td><td>Larger budgets that want one partner</td></tr>'
			. '</tbody></table></div>'
			. '<p>Many brands combine two: a brand agency for the look, and a performance creative agency for the ads that run every week. See also <a href="/content-creation-agency/">content creation agency</a> and <a href="/commercial-video-production/">commercial video production</a>.</p>',
		);
		$price = array(
			'Ad creative prices',
			'<table><thead><tr><th>Creative</th><th>Price</th></tr></thead><tbody>'
			. '<tr><td>Image ad</td><td>$14.97</td></tr><tr><td>GIF ad</td><td>$24.97</td></tr>'
			. '<tr><td>Ad video (45 to 60 seconds)</td><td>$34.97</td></tr><tr><td>AI video</td><td>$44.97</td></tr>'
			. '<tr><td>10 videos / 10 AI videos</td><td>$299 / $349</td></tr><tr><td>30 videos</td><td>$797</td></tr>'
			. '</tbody></table><p>No retainer. Hooks, captions, music and every size are included.</p>',
		);
		$test  = array(
			'How ad creative testing works',
			'<ol><li><b>Angles first:</b> two or three reasons to buy, such as price, a result, or a problem solved.</li>'
			. '<li><b>Hooks second:</b> several openings for each angle on the same body, because the first seconds decide most of the result.</li>'
			. '<li><b>Formats third:</b> the winning message as UGC, AI, testimonial, image and GIF versions.</li>'
			. '<li><b>Keep and replace:</b> winners keep running; tired or weak ads are replaced with new hooks.</li></ol>'
			. '<p>That is why we deliver versions, not one ad. See our <a href="/video-ad-hooks/">video ad hooks</a> guide and <a href="/ugc-ads-examples/">UGC ads examples</a>.</p>',
		);
		$body = isset( $c['body'] ) ? (array) $c['body'] : array();
		$have = array_map( static function ( $b ) { return $b[0]; }, $body );
		if ( ! in_array( $types[0], $have, true ) ) {
			array_unshift( $body, $types );
		}
		foreach ( array( $price, $test ) as $sec ) {
			if ( ! in_array( $sec[0], $have, true ) ) {
				$body[] = $sec;
			}
		}
		$c['body'] = $body;
		$faq = isset( $c['faq'] ) ? (array) $c['faq'] : array();
		$q   = array_map( static function ( $f ) { return $f[0]; }, $faq );
		$add = array(
			array( 'What is performance creative?', 'Performance creative is ad content made to be measured by results, such as cost per lead, cost per sale or return on ad spend, rather than by looks alone. It is made in many versions so the ad account can find the winners, then refreshed often.' ),
			array( 'Do you work as a white label creative agency?', 'Yes. Agencies can order ad creatives from us and deliver them to their clients under their own brand, at the same published prices. See our page for agency owners.' ),
		);
		foreach ( $add as $f ) {
			if ( ! in_array( $f[0], $q, true ) ) {
				$faq[] = $f;
			}
		}
		$c['faq'] = $faq;
		$rel = isset( $c['related'] ) ? (array) $c['related'] : array();
		$rel[] = array( '/agency-owners/', 'White label video ads for agencies' );
		$c['related'] = $rel;
		unset( $c );
		return $pages;
	},
	80
);
