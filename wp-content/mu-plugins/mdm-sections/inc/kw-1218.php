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
