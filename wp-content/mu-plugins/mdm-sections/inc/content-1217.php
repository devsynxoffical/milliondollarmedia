<?php
/**
 * Content upgrades (17 Dec 2026, owner: "Start content upgrades").
 *
 * The three pages closest to page 1 in Search Console (17 Nov to 14 Dec) get sections for what
 * searchers ask that the page did not answer yet:
 * - /what-is-a-vsl/ ("vsl" pos 12.5, "vsl price" 14.5, "vsl cost" 17.6, "vsl meaning" 38, "vsl examples" 28.7):
 *   a filled-in sample script and a short note on other meanings of "VSL".
 * - /ctv-ads/ ("ctv ad production" 9.8, "connected tv ads" 10.8, "connected tv ad specs" 13, "ctv ad specs" 24,
 *   "ctv advertising cost" 52): CTV ad specs, the two costs of a CTV campaign, two FAQs.
 * - /video-ad-production/ ("video ad production" 14, "ad production" 9.8, "video production for ads" 25.7):
 *   what every ad includes, what to send in a brief, and how it differs from commercial production.
 *
 * Facts used are the ones published elsewhere on the site (prices, sizes, captions, delivery time, revision
 * rounds). The sample VSL script is labeled as an example written for the guide, not a client script.
 *
 * @package MDM_Sections
 */

defined( 'ABSPATH' ) || exit;

/** Insert $box before the first H2 whose text matches $re, or append it. */
function mdm_c1217_insert_before( $html, $re, $box ) {
	if ( preg_match( $re, $html, $m, PREG_OFFSET_CAPTURE ) ) {
		return substr( $html, 0, $m[0][1] ) . $box . substr( $html, $m[0][1] );
	}
	return $html . $box;
}

/* /what-is-a-vsl/ */
add_filter(
	'the_content',
	static function ( $html ) {
		if ( ! is_singular( 'post' ) || 'what-is-a-vsl' !== get_post_field( 'post_name', get_the_ID() ) || false !== strpos( $html, 'mdm-c1217-vsl' ) ) {
			return $html;
		}
		$script = '<div class="mdm-c1217-vsl"><h3 id="vsl-script-example">VSL script example: the template filled in</h3>'
			. '<p>Here is the template above written out for a 60 second VSL-style ad. The offer is a made-up example for this guide (a local cleaning company selling a first deep clean), not a client script, so you can see how each part sounds when it is spoken.</p>'
			. '<table><thead><tr><th>Time</th><th>Part</th><th>What is said</th></tr></thead><tbody>'
			. '<tr><td>0 to 5 s</td><td>Hook</td><td>"Busy parents in Austin: here is how to get your whole house deep cleaned this Saturday without lifting a finger."</td></tr>'
			. '<tr><td>5 to 15 s</td><td>Problem</td><td>"Most families spend their only free day of the week scrubbing bathrooms, and the house is a mess again by Wednesday."</td></tr>'
			. '<tr><td>15 to 30 s</td><td>Mechanism</td><td>"The problem is not that you are messy. It is that a weekly tidy never reaches the deep dirt. A first deep clean resets the house, so the weekly tidy finally keeps up."</td></tr>'
			. '<tr><td>30 to 45 s</td><td>Proof</td><td>On screen: before and after photos of a kitchen and two customer reviews. "This is one kitchen before and after a single visit."</td></tr>'
			. '<tr><td>45 to 55 s</td><td>Offer</td><td>"You get a two person team, every room, inside the oven and fridge, done in one visit."</td></tr>'
			. '<tr><td>55 to 60 s</td><td>Call to action</td><td>"Tap the button below, pick your time slot, and it takes 30 seconds."</td></tr>'
			. '</tbody></table>'
			. '<p>A long VSL for a landing page follows the same order, with more time on the problem, several proof stories and an answer to each main objection before the offer. Watch how real ones do it in our <a href="#vsl-examples">VSL examples</a> and <a href="/ugc-ads-examples/">UGC ads examples</a>. Want one written and edited for your offer? See our <a href="/vsl-production/">VSL production service</a>.</p></div>';
		$html   = mdm_c1217_insert_before( $html, '/<h2[^>]*>\s*VSL price/i', $script );
		$other  = '<h2 id="vsl-other-meanings">Other meanings of VSL</h2>'
			. '<p>In marketing and sales, VSL almost always means video sales letter. The same letters are used for other things, for example Vienna Symphonic Library, a sample library for music production, and VSL#3, a probiotic brand. If you searched for one of those, this guide is not what you need. If you sell an offer online, the rest of this page is.</p>';
		return mdm_c1217_insert_before( $html, '/<h2[^>]*>\s*Frequently asked questions/i', $other );
	},
	26
);

/* /video-ad-production/ */
add_filter(
	'the_content',
	static function ( $html ) {
		if ( ! is_singular( 'post' ) || 'video-ad-production' !== get_post_field( 'post_name', get_the_ID() ) || false !== strpos( $html, 'mdm-c1217-vap' ) ) {
			return $html;
		}
		$box = '<div class="mdm-c1217-vap">'
			. '<h2 id="what-you-get">What you get with every video ad we produce</h2>'
			. '<ul><li><b>A hook-first script:</b> the first seconds are written to stop the scroll, then the problem, the product or result, proof and one call to action.</li>'
			. '<li><b>Editing:</b> captions for people watching on mute, music and sound, and motion graphics.</li>'
			. '<li><b>Every size:</b> 9:16 for Reels, Stories, TikTok and Shorts, 1:1 or 4:5 for the feed, and 16:9 for YouTube and <a href="/ctv-ads/">CTV ads</a>.</li>'
			. '<li><b>Hook versions:</b> several openings of the same ad, so your ad account can find the winner.</li>'
			. '<li><b>Revision rounds</b> before anything goes live.</li>'
			. '<li><b>Fast delivery:</b> most videos arrive 24 to 48 hours after the brief is approved, at published prices from $34.97 per video or $299 for 10.</li></ul>'
			. '<h2 id="production-brief">What to send us: a video ad production brief</h2>'
			. '<p>A good brief is the fastest way to a good ad. You do not need a long document; answers to these points are enough:</p>'
			. '<ol><li><b>The offer:</b> what you sell, the price and any deal or guarantee.</li>'
			. '<li><b>The buyer:</b> who they are and the problem that makes them buy.</li>'
			. '<li><b>Proof:</b> reviews, results, before and after photos or screenshots you are allowed to show.</li>'
			. '<li><b>Footage and brand assets:</b> product clips, photos, logo, fonts and colors, if you have them.</li>'
			. '<li><b>Platforms:</b> where the ads will run, so we deliver the right sizes and lengths.</li>'
			. '<li><b>Ads you like:</b> links to two or three ads, yours or anyone\'s, and what you like about them.</li>'
			. '<li><b>Deadline</b> and how many versions you want to test.</li></ol>'
			. '<h2 id="ad-vs-commercial-production">Video ad production vs. commercial video production</h2>'
			. '<p>Video ad production, as covered on this page, is about short performance ads for social feeds and YouTube: many versions, measured by cost per lead or sale, and replaced as soon as a better hook wins. Commercial production also covers spots made for TV and streaming, where one longer, polished cut runs for weeks. If that is what you need, see <a href="/commercial-video-production/">commercial video production</a> and <a href="/ctv-ads/">CTV ads</a>; the two often share one shoot.</p>'
			. '</div>';
		return mdm_c1217_insert_before( $html, '/<h2[^>]*>\s*Frequently asked questions/i', $box );
	},
	27
);

/* /ctv-ads/ */
add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		if ( empty( $pages['ctv-ads'] ) ) {
			return $pages;
		}
		$c     = &$pages['ctv-ads'];
		$specs = array(
			'CTV ad specs: what to deliver',
			'<p>Every CTV platform publishes its own spec sheet, and that sheet is the final word. Most of them ask for the same basics, and we export to them by default:</p>'
			. '<table><thead><tr><th>Spec</th><th>What platforms usually ask for</th></tr></thead><tbody>'
			. '<tr><td>Aspect ratio</td><td>16:9, full screen, landscape</td></tr>'
			. '<tr><td>Resolution</td><td>1920 x 1080 (1080p) is the common minimum</td></tr>'
			. '<tr><td>Length</td><td>15 or 30 seconds; some platforms also take other lengths</td></tr>'
			. '<tr><td>File</td><td>A high quality MP4 or MOV file, usually H.264</td></tr>'
			. '<tr><td>Frame rate</td><td>One constant frame rate, the same as the source footage</td></tr>'
			. '<tr><td>Audio</td><td>Stereo, mixed to the loudness target on the spec sheet. US broadcast uses -24 LKFS (ATSC A/85) and many streaming platforms ask for a similar level</td></tr>'
			. '<tr><td>Text and logos</td><td>Inside the title safe area, so nothing is cut off at the edges of the TV</td></tr>'
			. '<tr><td>Call to action</td><td>Most CTV ads cannot be clicked: use a short URL, a search term or a QR code shown long enough to scan</td></tr>'
			. '</tbody></table>'
			. '<p>Send us your platform\'s spec sheet with the brief and we match it exactly, so the files pass review the first time.</p>',
		);
		$cost  = array(
			'How much do CTV ads cost?',
			'<p>A CTV campaign has two separate costs:</p>'
			. '<ul><li><b>The media:</b> the airtime on streaming apps, bought through a CTV platform or media buyer, usually priced per thousand impressions. The price depends on the platform, the audience you target, the apps and the time of year, and each platform sets its own minimum budget. We do not sell media, so we do not publish media rates.</li>'
			. '<li><b>The creative:</b> the ad videos. Our social ad videos start at $34.97, and CTV versions of a campaign, with 15 and 30 second cuts and exports to your platform\'s specs, are quoted on a free call.</li></ul>'
			. '<p>For a first test, plan at least two or three versions of the ad with different openings, so the media budget tells you which message works, not only whether CTV works.</p>',
		);
		$body = isset( $c['body'] ) ? (array) $c['body'] : array();
		$have = array_map( static function ( $b ) { return $b[0]; }, $body );
		if ( ! in_array( $specs[0], $have, true ) ) {
			$pos = 2;
			foreach ( $body as $i => $b ) {
				if ( 0 === strpos( $b[0], 'How to make a CTV ad' ) ) {
					$pos = $i + 1;
				}
			}
			array_splice( $body, min( $pos, count( $body ) ), 0, array( $specs, $cost ) );
		}
		$c['body'] = $body;
		$faq = isset( $c['faq'] ) ? (array) $c['faq'] : array();
		$q   = array_map( static function ( $f ) { return $f[0]; }, $faq );
		if ( ! in_array( 'What are the specs for a CTV ad?', $q, true ) ) {
			$faq[] = array( 'What are the specs for a CTV ad?', 'Most CTV platforms ask for a 16:9 video at 1920 x 1080 or higher, 15 or 30 seconds long, as a high quality MP4 or MOV file with stereo audio mixed to their loudness target, and text kept inside the title safe area. Each platform publishes its own spec sheet, and we export to it.' );
		}
		if ( ! in_array( 'Can people click a CTV ad?', $q, true ) ) {
			$faq[] = array( 'Can people click a CTV ad?', 'Usually not, because the ad plays on a TV. That is why a CTV ad ends with an action people can take from the couch: a short URL, a search term or a QR code they can scan with their phone, shown long enough to read.' );
		}
		$c['faq'] = $faq;
		unset( $c );
		return $pages;
	},
	70
);
