<?php
/**
 * New service pages (18 Dec 2026), chosen from Search Console demand with no matching page:
 *   /vsl-production/      "vsl", "vsl price", "vsl cost" and "sales video production" land on the
 *                         /what-is-a-vsl/ guide or the LA page; this is the commercial page for them.
 *   /tiktok-video-ads/    TikTok ad creative (9:16). Creative only, not ad management.
 *   /youtube-video-ads/   YouTube ad creative (16:9 and Shorts); "youtube ads agency" queries seen.
 * Only published prices and facts are used. Keyword volumes are not verified (no tool credits).
 *
 * @package MDM_Sections
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		$steps = function_exists( 'mdm_new30_steps' ) ? mdm_new30_steps() : array();
		$cases = array( 'cat' => 'all', 'title' => 'Results from our video ads', 'subtitle' => 'Real ad accounts, dashboards and screen recordings.' );

		$pages['vsl-production'] = array(
			'pill'     => 'Video sales letters, written and edited',
			'h1'       => array( 'VSL Production', 'video sales letters that sell your offer' ),
			'lead'     => 'Million Dollar Media writes, produces and edits VSLs: short VSL-style ads for paid social and YouTube, and full video sales letters for landing pages. Short VSL ads start at $34.97 and are usually delivered in 24 to 48 hours.',
			'cta'      => 'Get a VSL made',
			'answer'   => array( 'What is VSL production?', 'VSL production is the work of turning an offer into a video sales letter, a sales video: the script, the voice-over or on-camera talent, the visuals, captions and the final edit. Million Dollar Media produces short VSL-style ads from $34.97, 10 for $299 and 30 for $797, and quotes full 3 to 20 minute VSLs on a free call.' ),
			'facts'    => array(
				'Short VSL-style ad (45 to 60 seconds): $34.97, or $44.97 as an AI VSL',
				'Packs: 10 short VSL ads for $299, 30 for $797',
				'Full VSL (3 to 20 minutes) for a landing page: quoted on a free call',
				'Delivery: most short VSL ads in 24 to 48 hours, with revision rounds',
			),
			'prices_h' => 'Our published VSL and ad video prices',
			'stats'    => array( array( '$34.97', 'per short VSL ad' ), array( '24 to 48h', 'typical delivery' ), array( '9:16, 1:1, 16:9', 'sizes delivered' ), array( '247', 'published case studies' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Video ad',
			'vh2'      => 'Video ads we produced',
			'vsub'     => 'Ad videos from our portfolio, including VSL-style ads.',
			'cards_h'  => 'VSLs we produce',
			'cards'    => array(
				array( 'Short VSL ads', 'A 45 to 60 second sales letter for Meta, TikTok and YouTube feeds.', '/video-ad-production/', 'Video ad production' ),
				array( 'Full landing page VSLs', 'A 3 to 20 minute video that sells the offer on the page.', '/what-is-a-vsl/', 'What is a VSL?' ),
				array( 'AI VSLs', 'AI avatar or AI visuals with a scripted voice-over.', '/ai-video-ads/', 'AI video ads' ),
				array( 'UGC-style VSLs', 'A creator tells the story to camera, VSL structure underneath.', '/ugc-ad-agency/', 'UGC ad agency' ),
			),
			'body'     => array(
				array( 'What you get with VSL production', '<ul><li><b>Script:</b> hook, problem, mechanism, proof, offer and call to action, written from your offer and checked by you before production.</li><li><b>Voice and talent:</b> voice-over, a creator on camera or an AI avatar, matched to your audience.</li><li><b>Edit:</b> B-roll, captions, music and motion graphics, with your proof (reviews, results, screenshots) shown on screen.</li><li><b>Versions:</b> several hook versions and the sizes each platform needs: 9:16, 1:1 or 4:5, and 16:9.</li><li><b>Revisions:</b> revision rounds are included.</li></ul>' ),
				array( 'Short VSL ads vs. full VSLs', '<table><thead><tr><th></th><th>Short VSL ad</th><th>Full VSL</th></tr></thead><tbody><tr><td>Length</td><td>45 to 60 seconds</td><td>3 to 20 minutes</td></tr><tr><td>Where it runs</td><td>Ad feeds: Meta, TikTok, YouTube</td><td>Landing or sales page</td></tr><tr><td>Job</td><td>Stop the scroll and get the click</td><td>Answer objections and make the sale</td></tr><tr><td>Price</td><td>$34.97 each, 10 for $299, 30 for $797</td><td>Quoted on a free call</td></tr></tbody></table><p>Many offers use both: short VSL ads send buyers to a page where the full VSL closes them.</p>' ),
				array( 'What to send us for a VSL', '<ol><li>Your offer, price and guarantee.</li><li>Who it is for and the problem it solves.</li><li>Your proof: reviews, results, before and after, press.</li><li>Any footage, product photos or a logo you have.</li><li>Where the VSL will run and the action you want viewers to take.</li></ol><p>New to VSLs? Read our guide, <a href="/what-is-a-vsl/">What is a VSL?</a>, for the structure, a script template and real examples.</p>' ),
			),
			'cases'    => $cases,
			'compare'  => array(
				'h2'    => 'VSL production: agency vs. doing it yourself',
				'intro' => 'Both can work. The difference is time and how many versions you can test.',
				'head'  => array( 'Million Dollar Media', 'Doing it yourself' ),
				'rows'  => array(
					array( 'Script', 'Written from your offer, you approve it', 'You write and rewrite it' ),
					array( 'Speed', 'Most short VSL ads in 24 to 48 hours', 'Depends on your time' ),
					array( 'Versions', 'Several hooks and every size', 'Usually one version' ),
					array( 'Cost', 'From $34.97 per short VSL ad', 'Your time plus tools' ),
				),
			),
			'steps'    => $steps,
			'industries' => false,
			'related'  => array( array( '/what-is-a-vsl/', 'What is a VSL?' ), array( '/video-ad-production/', 'Video ad production' ), array( '/youtube-video-ads/', 'YouTube video ads' ), array( '/tiktok-video-ads/', 'TikTok video ads' ), array( '/how-much-do-video-ads-cost/', 'How much do video ads cost?' ) ),
			'faq'      => array(
				array( 'How much does a VSL cost?', 'Our short VSL-style ads (45 to 60 seconds) cost $34.97 each, $44.97 as an AI VSL, $299 for 10 and $797 for 30, with no retainer. Full VSLs of 3 to 20 minutes for a landing page are quoted on a free call, because length, talent and footage change the work.' ),
				array( 'Is VSL production the same as sales video production?', 'Yes. A video sales letter is a sales video: it presents one offer, shows proof and asks for one action. Our sales video production covers short sales video ads from $34.97 and full 3 to 20 minute sales videos quoted on a free call, with the script, voice, edit and captions included.' ),
				array( 'How long does VSL production take?', 'Most short VSL ads are delivered in 24 to 48 hours after the script is approved. Full VSLs take longer and the timeline is agreed on the call. Revision rounds are included.' ),
				array( 'Do you write the VSL script?', 'Yes. We write the script from your offer, audience and proof, and you approve it before production. If you already have a script, we can produce it as written or suggest changes to the hook and the call to action.' ),
				array( 'How long should a VSL be?', 'A VSL ad in a social or YouTube feed usually runs 45 to 60 seconds. A VSL on a landing page often runs 3 to 20 minutes, longer for higher priced offers that need more proof and more objections answered.' ),
				array( 'Do I need to be on camera?', 'No. A VSL can use voice-over with B-roll and on-screen text, a creator on camera, or an AI avatar. If you are the face of the brand, filming yourself on a phone is enough, and we edit the footage.' ),
			),
			'src'      => 'vsl-production',
			'form'     => array( 'Get a VSL made', 'Tell us your offer and where the VSL will run, and we will send a short plan and script outline.' ),
		);

		$pages['tiktok-video-ads'] = array(
			'pill'     => 'TikTok ad creative',
			'h1'       => array( 'TikTok Video Ads', 'native 9:16 ad videos made for the For You feed' ),
			'lead'     => 'We produce TikTok video ads that look like TikTok: vertical 9:16, UGC-style, captioned and hook-first. Ad videos start at $34.97 and are usually delivered in 24 to 48 hours, with several hooks to test.',
			'cta'      => 'Get TikTok video ads',
			'answer'   => array( 'Who makes TikTok video ads?', 'Million Dollar Media produces TikTok video ads: vertical 9:16 UGC-style and edited ad videos with captions, music and several hook versions. Ad videos cost $34.97 each, $299 for 10 and $797 for 30, and are usually delivered in 24 to 48 hours. You can run them yourself or ask about our team running them.' ),
			'facts'    => array(
				'Format: vertical 9:16, with captions and on-screen text kept clear of the app buttons',
				'Styles: UGC-style creator videos, product demos, testimonials, AI video ads',
				'Price: $34.97 per ad video, 10 for $299, 30 for $797; AI video $44.97',
				'Media: run the ads yourself, through your media buyer, or ask about our team running them',
			),
			'prices_h' => 'Our published ad video prices',
			'stats'    => array( array( '9:16', 'vertical full screen' ), array( '24 to 48h', 'typical delivery' ), array( '$34.97', 'per ad video' ), array( '247', 'published case studies' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Video ad',
			'vh2'      => 'Video ads we produced',
			'vsub'     => 'Vertical ad videos from our portfolio.',
			'cards_h'  => 'TikTok ad creatives we make',
			'cards'    => array(
				array( 'UGC-style ads', 'A creator talks to camera like a normal TikTok post.', '/ugc-ad-agency/', 'UGC ad agency' ),
				array( 'Product demos', 'The product in use, close up, in the first seconds.', '/ecommerce-video-ads/', 'E-commerce video ads' ),
				array( 'Testimonial ads', 'Real customer and creator reviews cut into ads.', '/testimonial-video-ads/', 'Testimonial video ads' ),
				array( 'Short VSL ads', 'A 45 to 60 second sales story for one offer.', '/vsl-production/', 'VSL production' ),
			),
			'body'     => array(
				array( 'What makes a TikTok ad work', '<ol><li><b>Hook in the first seconds:</b> a question, a bold line or the product doing something visible.</li><li><b>Looks native:</b> filmed on a phone, a real person, natural light. Polished TV-style edits are easy to scroll past.</li><li><b>Captions on:</b> many people watch with the sound off, so the message has to read.</li><li><b>Safe zones:</b> keep text and faces away from the caption and button areas at the bottom and right.</li><li><b>Many versions:</b> test several hooks on the same body, then scale the winner.</li></ol>' ),
				array( 'TikTok video ads vs. Reels and Shorts ads', '<p>The same 9:16 video can run on TikTok, Instagram Reels and YouTube Shorts, which is why we deliver vertical ads with each platform in mind. The edit changes a little: TikTok rewards a faster, rawer opening and trend-aware sound, while Reels and Shorts placements accept a slightly more polished look. See <a href="/social-media-video-production/">social media video production</a> for organic videos and <a href="/youtube-video-ads/">YouTube video ads</a> for 16:9.</p>' ),
				array( 'What to send us', '<ul><li>Your product or offer, price and the page the ad sends people to.</li><li>Who buys and why: the problem and the main objection.</li><li>Any footage, reviews and product photos you have.</li><li>If creators need to film, product shipping is planned in the brief.</li></ul>' ),
			),
			'cases'    => $cases,
			'compare'  => array(
				'h2'    => 'UGC-style TikTok ads vs. polished brand ads',
				'intro' => 'Most brands test both. The results in your account decide.',
				'head'  => array( 'UGC-style ads', 'Polished brand ads' ),
				'rows'  => array(
					array( 'Look', 'Phone-filmed, a real person', 'Studio light, brand styling' ),
					array( 'Feels like', 'A normal TikTok post', 'An ad' ),
					array( 'Speed to make', 'Fast, many versions', 'Slower, fewer versions' ),
					array( 'Best for', 'Testing hooks and angles', 'Brand launches and retargeting' ),
				),
			),
			'steps'    => $steps,
			'industries' => false,
			'related'  => array( array( '/ugc-ad-agency/', 'UGC ad agency' ), array( '/social-media-video-production/', 'Social media video production' ), array( '/ugc-ads-examples/', 'UGC ads examples' ), array( '/youtube-video-ads/', 'YouTube video ads' ), array( '/vsl-production/', 'VSL production' ), array( '/video-ad-specs/', 'Video ad specs' ) ),
			'faq'      => array(
				array( 'How much do TikTok video ads cost to make?', 'Our ad videos cost $34.97 each, $44.97 for an AI video, $299 for 10 and $797 for 30, with no retainer. That covers the edit, captions, music and hook versions. Ad spend is separate and set in your TikTok Ads Manager.' ),
				array( 'Do you run TikTok ads for us?', 'You can take the TikTok ad videos only and run them in your own Ads Manager or through your media buyer, with files delivered ready to upload. If you want our team to run the media buying and testing as well, ask on the free call. New versions can be ordered whenever the current ones get tired.' ),
				array( 'What size should a TikTok ad be?', 'Vertical 9:16 full screen. Keep text, faces and the product away from the bottom and right edges, where the caption and buttons sit. We deliver 9:16 by default and can add 1:1 or 4:5 and 16:9 versions for other platforms.' ),
				array( 'How long should a TikTok ad be?', 'Many TikTok ads run 15 to 60 seconds. The first seconds matter most, so we build the hook first and keep the body as short as the message allows. Test lengths in your account, since the right length depends on the offer.' ),
				array( 'How fast can I get TikTok ads?', 'Most ad videos are delivered in 24 to 48 hours. If creators need to film with your product, shipping time is added and planned in the brief.' ),
			),
			'src'      => 'tiktok-video-ads',
			'form'     => array( 'Get TikTok video ads', 'Tell us your product and offer and we will send a short plan with hook ideas for your first TikTok ads.' ),
		);

		$pages['youtube-video-ads'] = array(
			'pill'     => 'YouTube ad creative',
			'h1'       => array( 'YouTube Video Ads', 'in-stream and Shorts ads that earn the next five seconds' ),
			'lead'     => 'We produce YouTube video ads: 16:9 in-stream ads built to hold viewers past the skip button, and vertical Shorts ads. Ad videos start at $34.97, are usually delivered in 24 to 48 hours, and come with several hook versions.',
			'cta'      => 'Get YouTube video ads',
			'answer'   => array( 'Who makes YouTube video ads?', 'Million Dollar Media produces YouTube video ads: 16:9 in-stream ads, vertical Shorts ads and short VSL-style ads, with captions, music, motion graphics and several hooks. Ad videos cost $34.97 each, $299 for 10 and $797 for 30, usually delivered in 24 to 48 hours. You can run them yourself or ask about our team running them.' ),
			'facts'    => array(
				'Formats: 16:9 in-stream ads and 9:16 YouTube Shorts ads',
				'Styles: VSL-style ads, UGC-style ads, product demos, animated ads',
				'Price: $34.97 per ad video, 10 for $299, 30 for $797; AI video $44.97',
				'Media: run the ads in Google Ads yourself, through your media buyer, or ask about our team running them',
			),
			'prices_h' => 'Our published ad video prices',
			'stats'    => array( array( '16:9 and 9:16', 'in-stream and Shorts' ), array( '24 to 48h', 'typical delivery' ), array( '$34.97', 'per ad video' ), array( '247', 'published case studies' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Video ad',
			'vh2'      => 'Video ads we produced',
			'vsub'     => 'Ad videos from our portfolio that can run on YouTube.',
			'cards_h'  => 'YouTube ad creatives we make',
			'cards'    => array(
				array( 'Skippable in-stream ads', 'A hook that earns the time before the skip button.', '', '' ),
				array( 'VSL-style ads', 'A short sales story for one offer, 45 to 60 seconds.', '/vsl-production/', 'VSL production' ),
				array( 'Shorts ads', 'Vertical 9:16 ads for the Shorts feed.', '/tiktok-video-ads/', 'TikTok video ads' ),
				array( 'Animated ads', 'Motion graphics for software, services and explainers.', '/animated-video-production/', 'Animated video production' ),
			),
			'body'     => array(
				array( 'How to make a YouTube ad people do not skip', '<ol><li><b>Say who it is for, right away:</b> name the viewer or the problem in the first line.</li><li><b>Show, then tell:</b> the product or the result on screen before the explanation.</li><li><b>Brand early:</b> show the brand in the first seconds, so even a skip leaves a memory.</li><li><b>One clear action:</b> the button, a short URL or a search term, repeated at the end.</li><li><b>Test hooks:</b> keep the body and swap the opening; the hook decides most of the result.</li></ol>' ),
				array( 'YouTube ad formats we produce for', '<table><thead><tr><th>Format</th><th>Shape</th><th>What we deliver</th></tr></thead><tbody><tr><td>Skippable in-stream</td><td>16:9</td><td>Hook-first ad, usually 30 to 60 seconds, VSL-style ads longer</td></tr><tr><td>Non-skippable and bumper</td><td>16:9</td><td>Short cuts of the main ad for one message</td></tr><tr><td>Shorts ads</td><td>9:16</td><td>Vertical version with captions and safe zones</td></tr></tbody></table><p>Check the exact length limits for each format in Google Ads before you plan; we cut to them.</p>' ),
				array( 'YouTube ads vs. TikTok and Meta ads', '<p>On YouTube many viewers came to watch something, so the ad has a few seconds to earn the rest of the view, and longer ads can work when they hold attention. Sound is often on. On TikTok and Meta feeds the ad has to stop a scroll, usually with the sound off. We plan both from one shoot or edit: 16:9 for YouTube in-stream, 9:16 for Shorts, Reels and TikTok, 1:1 or 4:5 for feeds. For connected TV see <a href="/ctv-ads/">CTV ads</a>.</p>' ),
			),
			'cases'    => $cases,
			'compare'  => array(
				'h2'    => 'In-stream ads vs. Shorts ads',
				'intro' => 'Both run on YouTube. They are watched in different ways.',
				'head'  => array( 'In-stream ads', 'Shorts ads' ),
				'rows'  => array(
					array( 'Shape', '16:9 landscape', '9:16 vertical' ),
					array( 'Where', 'Before or during videos', 'Between Shorts in the feed' ),
					array( 'Sound', 'Often on', 'Mixed, captions needed' ),
					array( 'Creative', 'Hook before the skip, longer story', 'Fast, native, UGC-style' ),
				),
			),
			'steps'    => $steps,
			'industries' => false,
			'related'  => array( array( '/vsl-production/', 'VSL production' ), array( '/video-ad-production/', 'Video ad production' ), array( '/ctv-ads/', 'CTV ads' ), array( '/tiktok-video-ads/', 'TikTok video ads' ), array( '/animated-video-production/', 'Animated video production' ), array( '/video-ad-specs/', 'Video ad specs' ) ),
			'faq'      => array(
				array( 'How much do YouTube video ads cost to make?', 'Our ad videos cost $34.97 each, $44.97 for an AI video, $299 for 10 and $797 for 30, with no retainer. Longer VSLs are quoted on a free call. Ad spend is separate and set in Google Ads.' ),
				array( 'Do you run YouTube ads for us?', 'You can take the YouTube ad videos only and run the campaign in Google Ads yourself or through your media buyer, with files delivered ready to upload to your channel. If you want our team to run the media buying and testing as well, ask on the free call.' ),
				array( 'How long should a YouTube ad be?', 'Skippable in-stream ads often run 30 to 60 seconds, and VSL-style ads can run longer when they hold attention. Non-skippable and bumper ads are shorter. The first seconds decide whether people keep watching, so we build the hook first.' ),
				array( 'Can my YouTube ad also run on TikTok and Instagram?', 'Yes, with a different cut. We deliver 16:9 for YouTube in-stream and 9:16 for Shorts, Reels and TikTok, with captions and text placed for each platform, so one idea covers all of them.' ),
				array( 'How fast can I get YouTube ads?', 'Most ad videos are delivered in 24 to 48 hours, with revision rounds included. Longer VSL-style ads and campaigns with many versions are scheduled on the call.' ),
			),
			'src'      => 'youtube-video-ads',
			'form'     => array( 'Get YouTube video ads', 'Tell us your offer and audience and we will send a short plan with hook ideas for your first YouTube ads.' ),
		);

		return $pages;
	},
	17
);
