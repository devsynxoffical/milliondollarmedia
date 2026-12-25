<?php
/**
 * Tier A pages from the 2 Dec 2026 keyword plan (Semrush, US):
 *   /content-creation-agency/          content creation agency (2,900, KD 17)
 *   /video-editing-services/           video editing services (2,400, KD 28)
 *   /sizzle-reel/                      sizzle reel (2,900, KD 27)
 *   /ad-creative-agency/               creative agencies (2,900, KD 20)
 *   /animated-video-production/        animated video production (1,300, KD 23)
 *   /social-media-video-production/    social media video production (1,300, KD 27)
 *   /testimonial-video-ads/            testimonial ads (1,300, KD 21)
 *   /ctv-ads/                          ctv ads (1,300, KD 35)
 * Only published prices and results from published case studies are used.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		$cs    = '/case-study/';
		$steps = function_exists( 'mdm_new30_steps' ) ? mdm_new30_steps() : array();
		$res   = '<ul><li>An e-commerce store reached $2.3M in sales at an 11.6x ROAS (<a href="' . $cs . 'finally-we-built-another-million-dollar-brand-this-2022-ending-with-2/">case study</a>).</li><li>A skincare brand made $115,416 from $26,271 of ad spend in 20 days (<a href="' . $cs . '26271-spent-115416-generated-4-39-roas-this-skincare-brand-crushed-it/">case study</a>).</li><li>An HVAC company got 326 leads in 26 days at $5.57 per lead (<a href="' . $cs . '326-hvac-leads-in-just-26-days-its-11am-est-on-a-sunday-and-weve/">case study</a>).</li></ul><p>Results depend on the offer, the market and the budget. See all <a href="/case-studies/">247 case studies</a>.</p>';
		$cases = array( 'cat' => 'all', 'title' => 'Results from our video ads', 'subtitle' => 'Real ad accounts, dashboards and screen recordings.' );

		$pages['content-creation-agency'] = array(
			'pill'     => 'Content creation, video first',
			'h1'       => array( 'Content Creation Agency', 'for brands that need new content every week' ),
			'lead'     => 'Million Dollar Media is a content creation agency focused on video: UGC-style videos, short-form social videos, ad creatives, product demos and VSLs, scripted, produced and edited in-house and delivered in 24 to 48 hours from $34.97 per video.',
			'cta'      => 'Get a free content plan',
			'answer'   => array( 'What does a content creation agency do?', 'A content creation agency plans, produces and edits the content a brand publishes: videos, images and graphics for social media, ads and websites. Million Dollar Media is a content creation agency that works video first, with UGC-style videos, short-form social videos and ad creatives from $34.97 per video, delivered in 24 to 48 hours.' ),
			'facts'    => array(
				'Content we make: UGC-style videos, short-form social videos, ad videos, product demos, VSLs, image and GIF ads',
				'Price: $34.97 per video, 10 videos for $299, 30 videos for $797, images from $14.97, no retainer',
				'Delivery: most videos in 24 to 48 hours',
				'Proof: <a href="/case-studies/">247 published case studies</a> and a <a href="/portfolio/">portfolio</a> across 15 industries',
			),
			'stats'    => array( array( '247', 'published case studies' ), array( '24 to 48h', 'typical delivery' ), array( '$34.97', 'per video, no retainer' ), array( '15', 'industries in our portfolio' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Video',
			'vh2'      => 'Content we produced',
			'vsub'     => 'Ads and social videos from our portfolio.',
			'cards_h'  => 'What our content creation services include',
			'cards'    => array(
				array( 'Short-form social videos', 'Reels, TikToks and Shorts in 9:16 with captions and a hook in the first seconds.', '/social-media-video-production/', 'Social media video production' ),
				array( 'UGC-style videos', 'Creator and customer style videos that look native to the feed.', '/ugc-ad-agency/', 'UGC ad agency' ),
				array( 'Ad creatives', 'Video, AI video, image and GIF ads with several hooks for testing.', '/ad-creative-agency/', 'Ad creative agency' ),
				array( 'Editing of your footage', 'Send raw clips and get finished videos for every platform.', '/video-editing-services/', 'Video editing services' ),
				array( 'Testimonial videos', 'Customer stories cut into ads and website videos.', '/testimonial-video-ads/', 'Testimonial ads' ),
				array( 'VSLs and long videos', 'Sales videos for landing pages and webinars.', '/what-is-a-vsl/', 'What is a VSL?' ),
			),
			'body'     => array(
				array( 'What are content creation services?', '<p>Content creation services cover every step from idea to finished file: planning topics and hooks, writing scripts, filming or generating footage, editing, captions and exporting the right sizes for each platform. With us those services are built around video, because video is what most brands need more of and struggle to make every week.</p>' ),
				array( 'What does content production include?', '<p>Content production is the making part: getting the footage and turning it into finished content. Our content production uses four sources, often mixed in one video: UGC creators who film on a phone, AI avatars and AI voice-over, footage your own team films with our shot list, and stock or product B-roll. Our editors then add captions, motion graphics, music and sound. See our <a href="/shot-list-template/">shot list template</a> if your team films.</p>' ),
				array( 'Who is a content creation agency for?', '<ul><li>Brands that run ads and need fresh creative every week.</li><li>Founders and small teams with no in-house editor.</li><li>Marketing agencies that need white label content for clients. See our <a href="/agency-owners/">page for agency owners</a>.</li><li>Businesses with footage on their phones and no time to edit it.</li></ul>' ),
				array( 'Results from content we produced', $res ),
			),
			'cases'    => $cases,
			'compare'  => array(
				'h2'    => 'Content creation agency vs. an in-house content team',
				'intro' => 'An in-house team gives you full control. An agency gives you a full team and many formats without hiring.',
				'head'  => array( 'Content creation agency (Million Dollar Media)', 'In-house content team' ),
				'rows'  => array(
					array( 'People', 'Scriptwriters, editors, designers and creators', 'Whoever you hire' ),
					array( 'Cost', 'From $34.97 per video, no retainer', 'Salaries, tools and equipment' ),
					array( 'Speed', 'Most videos in 24 to 48 hours', 'Depends on the team\'s workload' ),
					array( 'Formats', 'UGC, AI video, short-form, ads, VSLs, images, GIFs', 'Depends on the skills you hire' ),
				),
			),
			'steps'    => $steps,
			'industries' => true,
			'related'  => array( array( '/social-media-video-production/', 'Social media video production' ), array( '/video-editing-services/', 'Video editing services' ), array( '/ad-creative-agency/', 'Ad creative agency' ), array( '/ugc-ad-agency/', 'UGC ad agency' ), array( '/video-marketing-agency/', 'Video marketing agency' ) ),
			'faq'      => array(
				array( 'How much does a content creation agency cost?', 'Agencies price in different ways: monthly retainers, packages or per piece. Our prices are published and per piece: $34.97 per video, $44.97 per AI video, 10 videos for $299 and 30 for $797, with image ads from $14.97 and no retainer. Larger monthly programs are quoted on a free call.' ),
				array( 'What content does Million Dollar Media create?', 'We are video first: UGC-style videos, short-form social videos, ad videos, product demos, testimonial videos and VSLs, plus image and GIF ads. We do not offer blog writing or general graphic design, so the content we make is built for social feeds, ads and landing pages.' ),
				array( 'How fast can you deliver content?', 'Most videos are delivered 24 to 48 hours after the brief is approved, with revision rounds included. For brands that need content every week, we plan batches so new videos arrive on a steady schedule instead of all at once.' ),
				array( 'Do I need to film anything?', 'No. We can use UGC creators, AI avatars or voice-over with B-roll. If you want your team or your product on camera, we send a shot list so your team can film on a phone, and our editors turn the clips into finished videos.' ),
				array( 'Can a content creation agency also run our ads?', 'Many do, and we do. You can take the content only, or let us run the Facebook, Instagram, TikTok and YouTube ads as well, so the team making the content can see which videos bring leads and sales and make more like them.' ),
			),
			'src'      => 'content-creation-agency',
			'form'     => array( 'Get a free content plan', 'Tell us about your brand and channels and we will send a short plan: the content formats and hooks we would make first.' ),
		);

		$pages['video-editing-services'] = array(
			'pill'     => 'Editing for ads and social',
			'h1'       => array( 'Video Editing Services', 'for ads, social media and sales videos' ),
			'lead'     => 'Send your raw footage, or let our creators film it, and our editors turn it into finished ads and social videos with hooks, captions, motion graphics and sound, delivered in 24 to 48 hours for most videos.',
			'cta'      => 'Get videos edited',
			'answer'   => array( 'What are video editing services?', 'Video editing services turn raw footage into finished videos: cutting, captions, motion graphics, music, sound and color, exported in the right size for each platform. Million Dollar Media offers video editing services for ads and social media, with a published price of $34.97 for a 45 to 60 second ad and most edits delivered in 24 to 48 hours.' ),
			'facts'    => array(
				'What we edit: ads, short-form social videos, UGC footage, testimonials, product demos, VSLs',
				'Included: hook, cuts, captions, motion graphics, music and sound, 9:16, 1:1 and 16:9 exports',
				'Price: $34.97 per 45 to 60 second ad video, 10 for $299; longer edits quoted on a free call',
				'Delivery: most edits in 24 to 48 hours, with revision rounds',
			),
			'stats'    => array( array( '24 to 48h', 'typical delivery' ), array( '$34.97', 'per ad video' ), array( '3', 'sizes per video' ), array( '247', 'published case studies' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Edited video',
			'vh2'      => 'Videos our editors finished',
			'vsub'     => 'Ads and social videos from our portfolio.',
			'cards_h'  => 'What our video editing includes',
			'cards'    => array(
				array( 'Hook and structure', 'We cut the opening for the first 3 seconds and order the rest around one offer.', '/video-ad-hooks/', 'Video ad hooks' ),
				array( 'Captions and text', 'Captions for viewers on mute and on-screen hooks.', '', '' ),
				array( 'Motion graphics', 'Animated text, icons, product callouts and transitions.', '/animated-video-production/', 'Animated video production' ),
				array( 'Sound and music', 'Music, sound effects and cleaned-up voice.', '', '' ),
				array( 'Every size', '9:16 for Reels and TikTok, 1:1 or 4:5 for feeds, 16:9 for YouTube and TV.', '/social-media-video-production/', 'Social media video production' ),
				array( 'Versions for testing', 'Several hooks or lengths from the same footage.', '', '' ),
			),
			'body'     => array(
				array( 'Who are our video editing services for?', '<p>Brands and agencies with footage and no time or editor to turn it into ads, creators who need edits for brand deals, and teams running paid ads that need new versions every week. If you need a one-off wedding or film edit, a general editor is a better fit; we edit for marketing.</p>' ),
				array( 'How does editing for ads differ from regular video editing?', '<p>Regular editing aims for a polished story. Ad editing aims for a result: a hook in the first seconds, captions because most people watch on mute, one clear offer and a call to action, and several versions so the ad account can find the winner. See how the whole process works in <a href="/video-ad-production/">video ad production</a>.</p>' ),
				array( 'How to send footage', '<ol><li>Upload your clips to a shared folder, raw and uncut.</li><li>Tell us the offer, the platform and the length you need.</li><li>Add your logo, brand colors and any must-say lines.</li><li>Get the first edit, request changes, then receive the final files in every size.</li></ol><p>If your team films, use our <a href="/shot-list-template/">shot list template</a> so the footage covers what an ad needs.</p>' ),
				array( 'Results from ads our editors made', $res ),
			),
			'cases'    => $cases,
			'compare'  => array(
				'h2'    => 'Video editing service vs. a freelance editor',
				'intro' => 'Both can edit well. The difference is speed, backup and whether the editor knows what makes an ad work.',
				'head'  => array( 'Million Dollar Media', 'Freelance editor' ),
				'rows'  => array(
					array( 'Price', 'Published: $34.97 per ad video', 'Per hour or per video, set by each person' ),
					array( 'Hooks and versions', 'Included', 'Usually extra' ),
					array( 'Speed', '24 to 48 hours for most edits', 'Depends on one schedule' ),
					array( 'Ad know-how', 'Edits judged by leads and sales in 247 case studies', 'Varies' ),
				),
			),
			'steps'    => $steps,
			'industries' => false,
			'related'  => array( array( '/content-creation-agency/', 'Content creation agency' ), array( '/sizzle-reel/', 'Sizzle reel editing' ), array( '/animated-video-production/', 'Animated video production' ), array( '/video-ad-agency-vs-freelancer/', 'Agency vs freelancer' ), array( '/video-ad-cost-calculator/', 'Video ad cost calculator' ) ),
			'faq'      => array(
				array( 'How much do video editing services cost?', 'Our published price for a finished 45 to 60 second ad video is $34.97, or $299 for 10 and $797 for 30, with no retainer. Longer edits such as VSLs, sizzle reels or long YouTube videos depend on length and footage, so they are quoted on a free call.' ),
				array( 'How fast is your video editing turnaround?', 'Most edits are delivered 24 to 48 hours after we have the footage and the brief, with revision rounds included. Larger batches are planned so new videos arrive on a steady schedule, and urgent single edits can be flagged in the brief so they go first.' ),
				array( 'What file types can I send?', 'Most common video files from phones and cameras work, such as MP4 and MOV. Send the original files rather than compressed copies from messaging apps, because the quality of the source decides the quality of the final video. A shared folder link is the easiest way to send large files.' ),
				array( 'Do you add captions and music?', 'Yes. Captions are included in every ad edit because most people watch with the sound off, and we add music and sound that fit the platform. Tell us if you have brand music or must use your own licensed tracks.' ),
				array( 'Can you edit footage from our creators or influencers?', 'Yes. We often edit UGC creator footage into ads, cutting several hooks and lengths from one shoot. Make sure your agreement with the creator allows the footage to be used in paid ads, for how long and on which platforms, before the edited videos go live.' ),
			),
			'src'      => 'video-editing-services',
			'form'     => array( 'Get videos edited', 'Tell us what footage you have and where the videos will run, and we will send a short plan and timeline.' ),
		);

		$pages['sizzle-reel'] = array(
			'pill'     => 'Sizzle reel editing',
			'h1'       => array( 'Sizzle Reel', 'what it is, how to make one, and editing from your footage' ),
			'lead'     => 'A sizzle reel is the short, fast video you send when you want a yes: from a buyer, a network, an investor or a booker. We edit sizzle reels from your existing footage, with music, titles and motion graphics.',
			'cta'      => 'Get a sizzle reel quote',
			'answer'   => array( 'What is a sizzle reel?', 'A sizzle reel is a short, fast-paced video, usually 1 to 3 minutes, that shows the best moments of a brand, product, show, event or person to excite viewers and win a yes. Million Dollar Media edits sizzle reels from your existing footage, adding music, titles and motion graphics, and quotes each one on a free call.' ),
			'facts'    => array(
				'Typical length: 1 to 3 minutes, with a 15 to 60 second cut for social media',
				'Built from: your existing footage, photos, press clips and testimonials',
				'Included: story order, music, titles, motion graphics and color',
				'Price: quoted on a free call, because length and footage vary',
			),
			'prices_h' => 'Our published ad video prices (sizzle reels are quoted separately)',
			'stats'    => array( array( '1 to 3 min', 'typical sizzle reel length' ), array( '24 to 48h', 'typical delivery for short cuts' ), array( '3', 'sizes per video' ), array( '247', 'published case studies' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Video',
			'vh2'      => 'Videos we edited',
			'vsub'     => 'Examples of our editing from the portfolio.',
			'cards_h'  => 'Types of sizzle reels',
			'cards'    => array(
				array( 'Brand sizzle reel', 'The best of your brand in 1 to 2 minutes for pitches and your website.', '', '' ),
				array( 'Product launch reel', 'Product shots, reactions and results for a launch or a trade show.', '/product-video-ads/', 'Product video ads' ),
				array( 'Show or podcast reel', 'The strongest moments to pitch a show to a network, sponsor or guest.', '', '' ),
				array( 'Event recap reel', 'Highlights from an event to sell next year\'s tickets or sponsorships.', '', '' ),
				array( 'Speaker or talent reel', 'Stage clips and testimonials to win bookings.', '', '' ),
				array( 'Social cutdown', 'A 15 to 60 second vertical version for Reels, TikTok and Shorts.', '/social-media-video-production/', 'Social media video production' ),
			),
			'body'     => array(
				array( 'How do you make a sizzle reel?', '<ol><li><b>Pick one goal and one viewer.</b> A network buyer, an investor and a customer need different reels.</li><li><b>Collect the best footage.</b> Strongest moments, reactions, results, press and testimonials.</li><li><b>Open with your best 5 seconds.</b> The first shot decides whether people keep watching.</li><li><b>Build to a peak.</b> Order clips by energy and cut to the beat of the music.</li><li><b>End with one ask.</b> A logo, a line and what you want the viewer to do next.</li></ol>' ),
				array( 'How long should a sizzle reel be?', '<p>Most sizzle reels run 1 to 3 minutes. Pitch reels for TV and investors often stay near 2 minutes; social versions should be 15 to 60 seconds in 9:16. Shorter is almost always better: cut anything that is not one of your best moments.</p>' ),
				array( 'Sizzle reel vs. demo reel vs. ad', '<p>A sizzle reel sells an idea or brand with energy. A demo reel shows one person\'s work, such as an editor\'s or actor\'s. An ad sells one offer to a cold audience and is judged by clicks and sales. If you need ads, see our <a href="/video-ad-agency/">video ad agency</a> page.</p>' ),
				array( 'What do sizzle reels cost?', '<p>Sizzle reels are quoted on a free call because the length and the amount of footage vary. For reference, our published price for a 45 to 60 second ad video is $34.97, and longer edits are priced from there. Read our <a href="/video-editing-services/">video editing services</a> page for how editing works.</p>' ),
			),
			'cases'    => $cases,
			'steps'    => $steps,
			'industries' => false,
			'related'  => array( array( '/video-editing-services/', 'Video editing services' ), array( '/animated-video-production/', 'Animated video production' ), array( '/content-creation-agency/', 'Content creation agency' ), array( '/shot-list-template/', 'Shot list template' ) ),
			'faq'      => array(
				array( 'What is a sizzle reel used for?', 'Sizzle reels are used to pitch a TV show or podcast to a network, sell a brand to investors or retailers, win speaking bookings, sell event sponsorships and open a website or trade show booth. In each case the goal is the same: make the viewer want to see more and say yes.' ),
				array( 'How long does it take to edit a sizzle reel?', 'It depends on the length and how much footage there is to review. Short social cutdowns are often ready in 24 to 48 hours like our ad videos, while a full 2 to 3 minute reel with a lot of footage takes longer. We give you a timeline with the quote.' ),
				array( 'What footage do I need for a sizzle reel?', 'Your strongest moments: clips of the product, the show, the event or the person in action, audience reactions, results, press mentions and short testimonials. Phone footage can work if it is steady and well lit. We tell you which clips to use after we review them.' ),
				array( 'Can you make a sizzle reel without new filming?', 'Yes. Most sizzle reels are built from footage that already exists. If there are gaps, we can fill them with titles, motion graphics, photos or stock B-roll, or send your team a shot list to film the missing pieces on a phone.' ),
				array( 'What music can be used in a sizzle reel?', 'Only music you have the rights to use for that purpose. We use licensed music suited to where the reel will be shown, and if you have brand music or tracks you already licensed, we can cut the reel to those instead.' ),
			),
			'src'      => 'sizzle-reel',
			'form'     => array( 'Get a sizzle reel quote', 'Tell us who the reel is for and what footage you have, and we will send a quote and timeline.' ),
		);

		$pages['ad-creative-agency'] = array(
			'pill'     => 'Ad creatives that perform',
			'h1'       => array( 'Ad Creative Agency', 'how creative agencies make ads that sell' ),
			'lead'     => 'Million Dollar Media is an ad creative agency: we make video, UGC, AI, image and GIF ad creatives for Facebook, Instagram, TikTok and YouTube, built to be tested, from $14.97 per image and $34.97 per video.',
			'cta'      => 'Get ad creatives',
			'answer'   => array( 'What do creative agencies do?', 'Creative agencies plan and produce the creative side of advertising: ideas, scripts, videos, images and copy. An ad creative agency focuses on creatives for paid ads and tests many versions to find the ones that bring leads and sales. Million Dollar Media makes video, UGC, AI, image and GIF ad creatives from $14.97, delivered in 24 to 48 hours.' ),
			'facts'    => array(
				'Creatives: video ads, UGC-style ads, AI video ads, image ads, GIF ads',
				'Price: image $14.97, GIF $24.97, video $34.97, AI video $44.97, 10 videos $299',
				'Delivery: most creatives in 24 to 48 hours',
				'Proof: <a href="/case-studies/">247 published case studies</a> with ad account screenshots',
			),
			'stats'    => array( array( '$14.97', 'per image ad' ), array( '$34.97', 'per video ad' ), array( '24 to 48h', 'typical delivery' ), array( '247', 'published case studies' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Ad creative',
			'vh2'      => 'Ad creatives we made',
			'vsub'     => 'Video ads from our portfolio across industries.',
			'cards_h'  => 'Ad creatives we make',
			'cards'    => array(
				array( 'Video ads', '45 to 60 second ads with hooks, captions and one offer.', '/video-ad-agency/', 'Video ad agency' ),
				array( 'UGC-style ads', 'Creator and customer style ads that look native to the feed.', '/ugc-ad-agency/', 'UGC ad agency' ),
				array( 'AI video ads', 'AI avatars and AI voice-over for fast hook tests.', '/ai-video-ads/', 'AI video ads' ),
				array( 'Testimonial ads', 'Real customer stories cut into ads.', '/testimonial-video-ads/', 'Testimonial ads' ),
				array( 'Image ads', 'Static creatives for offers and retargeting.', '', '' ),
				array( 'GIF ads', 'Looping motion ads for warm audiences.', '', '' ),
			),
			'body'     => array(
				array( 'Performance creative agencies vs. brand creative agencies', '<p>Brand creative agencies build campaigns that shape how people see a brand, often over months. Performance creative agencies make ads judged by numbers: cost per lead, cost per purchase and ROAS. They make many versions, test them and replace the ones that lose. We are a performance ad creative agency.</p>' ),
				array( 'How to choose among creative agencies', '<ol><li>Ask for results with ad spend, not only a showreel.</li><li>Ask how many hooks and versions they make per idea.</li><li>Check the delivery time on a normal week.</li><li>Compare price per finished creative.</li><li>Check they make the formats you need: video, UGC, images, GIFs.</li></ol><p>See also <a href="/video-ad-agency-vs-freelancer/">video ad agency vs freelancer</a>.</p>' ),
				array( 'Results from our ad creatives', $res ),
			),
			'cases'    => $cases,
			'compare'  => array(
				'h2'    => 'Ad creative agency vs. a full-service ad agency',
				'intro' => 'A full-service agency runs everything. An ad creative agency focuses on the part that most often decides results: the creative.',
				'head'  => array( 'Ad creative agency (Million Dollar Media)', 'Full-service ad agency' ),
				'rows'  => array(
					array( 'Focus', 'Creatives that are tested and refreshed', 'Strategy, media buying and creative' ),
					array( 'Pricing', 'Per creative, published', 'Usually a monthly retainer' ),
					array( 'Creative volume', 'Several hooks per idea every week', 'Varies' ),
					array( 'Ads management', 'Available if you want it', 'Included' ),
				),
			),
			'steps'    => $steps,
			'industries' => true,
			'related'  => array( array( '/content-creation-agency/', 'Content creation agency' ), array( '/creative-strategy/', 'Creative strategy' ), array( '/creative-strategist/', 'What a creative strategist does' ), array( '/testimonial-video-ads/', 'Testimonial ads' ), array( '/video-ad-hooks/', 'Video ad hooks' ) ),
			'faq'      => array(
				array( 'How much do creative agencies charge?', 'Many creative agencies charge a monthly retainer or quote per project. Our prices are published and per creative: image ads $14.97, GIF ads $24.97, video ads $34.97, AI video ads $44.97, and 10 videos for $299, with no retainer. Ads management is quoted on a free call.' ),
				array( 'What is an ad creative agency?', 'It is an agency that makes the creatives for paid ads: the videos, images and copy people see in the feed. A good one writes hooks, makes several versions of each idea and uses the ad results to decide what to make next.' ),
				array( 'How many ad creatives do I need?', 'Most accounts start with 3 to 10 versions of one offer with different hooks, then keep adding new versions of the winner every week or two. Ten videos cost $299 with us, which gives enough versions for a first test.' ),
				array( 'Do creative agencies run the ads?', 'Some only make creatives and some also run the ads. We do both: you can take the creatives only, or let us run the campaigns on Facebook, Instagram, TikTok and YouTube so the creative team sees the results directly and can make more of what works.' ),
				array( 'How fast can I get new ad creatives?', 'Most creatives are delivered 24 to 48 hours after the brief is approved, with revision rounds included. That speed lets you replace tired ads before results drop, and it means a new idea can be tested within days instead of waiting weeks for a production slot.' ),
			),
			'src'      => 'ad-creative-agency',
			'form'     => array( 'Get ad creatives', 'Tell us about your offer and platforms and we will send a short plan: the creatives and hooks we would test first.' ),
		);

		$pages['animated-video-production'] = array(
			'pill'     => 'Motion graphics and animated ads',
			'h1'       => array( 'Animated Video Production', 'motion graphics ads and animated explainers' ),
			'lead'     => 'We produce animated videos for marketing: motion graphics ads, animated explainers, kinetic text videos, product callouts and GIF ads, built for social feeds and ads and delivered in 24 to 48 hours for most short videos.',
			'cta'      => 'Get an animated video plan',
			'answer'   => array( 'What is animated video production?', 'Animated video production is making videos from animated graphics instead of filmed footage: moving text, icons, shapes, illustrations and product callouts. Million Dollar Media makes animated video ads and explainers with motion graphics for social media and ads, with short ad videos from $34.97 and GIF ads from $24.97.' ),
			'facts'    => array(
				'Formats: motion graphics ads, animated explainers, kinetic text videos, animated product callouts, GIF ads',
				'Price: ad videos $34.97, GIF ads $24.97, AI GIFs $29.97; longer explainers quoted on a free call',
				'Delivery: most short videos in 24 to 48 hours',
				'Sizes: 9:16, 1:1 and 16:9 for every placement',
			),
			'stats'    => array( array( '$24.97', 'per GIF ad' ), array( '$34.97', 'per ad video' ), array( '24 to 48h', 'typical delivery' ), array( '3', 'sizes per video' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Video',
			'vh2'      => 'Videos we produced',
			'vsub'     => 'Examples from our portfolio, many with motion graphics.',
			'cards_h'  => 'Animated videos we make',
			'cards'    => array(
				array( 'Motion graphics ads', 'Animated text, icons and shapes that carry the message with the sound off.', '', '' ),
				array( 'Animated explainers', 'How a product or service works, in under a minute.', '/ai-video-ads/', 'AI video ads' ),
				array( 'Kinetic text videos', 'Bold animated words for hooks, quotes and offers.', '/video-ad-hooks/', 'Video ad hooks' ),
				array( 'Product callouts', 'Animated labels and arrows on top of real product footage.', '/product-video-ads/', 'Product video ads' ),
				array( 'GIF ads', 'Short looping animations for retargeting.', '', '' ),
			),
			'body'     => array(
				array( 'What are motion graphics services?', '<p>Motion graphics services animate graphic elements such as text, logos, icons, charts and shapes, often on top of filmed footage. In ads they do three jobs: stop the scroll, explain the offer to people watching on mute and make the call to action clear. Every ad video we make includes motion graphics where they help.</p>' ),
				array( 'What do 2D animation services include?', '<p>2D animation services make flat, two-dimensional animation: illustrated scenes, icons, characters and infographics. Our 2D work is focused on marketing: animated explainers, infographic style ads and animated product benefits. If you need full character animation or 3D, tell us on the call and we will say honestly whether it fits.</p>' ),
				array( 'Animated video vs. live-action video', '<ul><li><b>Animation works best</b> for explaining software, processes, data and anything hard to film.</li><li><b>Live action works best</b> for trust: real people, real products and testimonials.</li><li><b>Mixed works well in ads:</b> real footage with animated captions, callouts and offers.</li></ul>' ),
				array( 'Results from our video ads', $res ),
			),
			'cases'    => $cases,
			'compare'  => array(
				'h2'    => 'Animated ads vs. filmed ads',
				'intro' => 'Most of our ads mix both. This is when each one leads.',
				'head'  => array( 'Animated', 'Filmed' ),
				'rows'  => array(
					array( 'Best for', 'Explaining, data, software, offers', 'Trust, people, testimonials' ),
					array( 'Filming needed', 'None', 'Phone or camera footage' ),
					array( 'Speed to new versions', 'Fast, text and visuals change easily', 'Needs new footage for new scenes' ),
					array( 'Price with us', 'From $24.97 for a GIF ad', 'From $34.97 per video' ),
				),
			),
			'steps'    => $steps,
			'industries' => false,
			'related'  => array( array( '/video-editing-services/', 'Video editing services' ), array( '/ai-video-ads/', 'AI video ads' ), array( '/ctv-ads/', 'CTV ads' ), array( '/sizzle-reel/', 'Sizzle reel' ), array( '/saas/', 'SaaS video ads' ) ),
			'faq'      => array(
				array( 'How much does animated video production cost?', 'With us, short animated ad videos follow our published prices: $34.97 per ad video, $24.97 per GIF ad and $29.97 per AI GIF, with no retainer. Longer animated explainers depend on length and the amount of custom illustration, so they are quoted on a free call.' ),
				array( 'How long does an animated video take?', 'Short motion graphics ads and GIF ads are usually delivered in 24 to 48 hours after the brief is approved. Longer explainers with custom illustration take longer, and we give a timeline with the quote. The script and storyboard are approved first, so the animation itself moves quickly.' ),
				array( 'Do you offer 3D animation?', 'Our animation work is 2D motion graphics and animated explainers for marketing. We do not list 3D animation as a service, so if your project needs 3D, ask on the call and we will tell you honestly whether we can help.' ),
				array( 'What do you need from me for an animated video?', 'Your offer, your logo and brand colors, the key message and any facts or numbers to show. For product callouts, send real product photos or footage. We write the script and storyboard and you approve it before we animate, so changes happen on paper, where they are fast and cheap, instead of in the finished video.' ),
				array( 'Are animated videos good for ads?', 'Yes for explaining, offers and software, because they work with the sound off and can be changed quickly to test new hooks. For trust, filmed customers often win, so many of our ads mix real footage with animated text and callouts.' ),
			),
			'src'      => 'animated-video-production',
			'form'     => array( 'Get an animated video plan', 'Tell us what you need to explain and where it will run, and we will send a short plan.' ),
		);

		$pages['social-media-video-production'] = array(
			'pill'     => 'Reels, TikTok and Shorts',
			'h1'       => array( 'Social Media Video Production', 'short-form videos that stop the scroll' ),
			'lead'     => 'We produce short-form social media videos for Reels, TikTok, YouTube Shorts and feeds: hook-first scripts, creator or AI presenters, captions and editing in every size, from $34.97 per video and delivered in 24 to 48 hours.',
			'cta'      => 'Get social videos',
			'answer'   => array( 'What is social media video production?', 'Social media video production is planning, filming or generating, and editing videos made for social platforms such as Instagram Reels, TikTok and YouTube Shorts. Million Dollar Media produces short-form social videos and ads with hooks, captions and the right size for each feed, from $34.97 per video, delivered in 24 to 48 hours.' ),
			'facts'    => array(
				'Platforms: Instagram Reels and Stories, TikTok, YouTube Shorts, Facebook feed',
				'Sizes: 9:16 vertical, 1:1 or 4:5 feed, 16:9 YouTube',
				'Price: $34.97 per video, 10 for $299, 30 for $797, no retainer',
				'Delivery: most videos in 24 to 48 hours',
			),
			'stats'    => array( array( '9:16', 'vertical first' ), array( '$34.97', 'per video, no retainer' ), array( '24 to 48h', 'typical delivery' ), array( '247', 'published case studies' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Social video',
			'vh2'      => 'Short-form videos we produced',
			'vsub'     => 'Vertical ads and social videos from our portfolio.',
			'cards_h'  => 'Social media videos we make',
			'cards'    => array(
				array( 'Reels and TikToks', 'Vertical videos with a hook in the first seconds and captions.', '', '' ),
				array( 'UGC-style videos', 'Creators talking straight to camera.', '/ugc-ad-agency/', 'UGC ad agency' ),
				array( 'Product demos', 'The product working on screen in the first seconds.', '/product-video-ads/', 'Product video ads' ),
				array( 'Testimonial clips', 'Short customer stories for trust.', '/testimonial-video-ads/', 'Testimonial ads' ),
				array( 'Offer and promo videos', 'Launches, sales and seasonal promotions.', '', '' ),
				array( 'Cutdowns', '6, 15 and 30 second versions of longer videos.', '/video-editing-services/', 'Video editing services' ),
			),
			'body'     => array(
				array( 'What is short form video?', '<p>Short form video means vertical videos under about 60 seconds made for feeds like Reels, TikTok and Shorts. People decide in a second or two whether to keep watching, most watch with the sound off, and the next video is one swipe away. That is why short form video needs a strong hook, captions and one clear message.</p>' ),
				array( 'Organic social videos vs. social video ads', '<p>Organic videos build an audience over time; ads reach a chosen audience now and are judged by leads and sales. The production is similar, but ads need a direct offer and several hook versions for testing. We make both, and most clients use their best organic videos as ads. See our <a href="/video-ad-hooks/">hook examples</a>.</p>' ),
				array( 'Social media video specs we deliver', '<ul><li><b>9:16 vertical:</b> Reels, Stories, TikTok, Shorts.</li><li><b>1:1 or 4:5:</b> Instagram and Facebook feeds.</li><li><b>16:9:</b> YouTube and websites.</li><li><b>Captions</b> on every video and text kept clear of the platform buttons.</li></ul>' ),
				array( 'Results from our social video ads', $res ),
			),
			'cases'    => $cases,
			'compare'  => array(
				'h2'    => 'Social media video production vs. traditional video production',
				'intro' => 'Traditional production makes one polished film. Social production makes many short videos built for the feed.',
				'head'  => array( 'Social media video production', 'Traditional video production' ),
				'rows'  => array(
					array( 'Format', 'Vertical, under 60 seconds', 'Horizontal, often longer' ),
					array( 'Style', 'Native to the feed, people on camera', 'Polished, cinematic' ),
					array( 'Volume', 'Many videos and versions', 'One or a few videos' ),
					array( 'Price with us', 'From $34.97 per video', 'Quoted per production' ),
				),
			),
			'steps'    => $steps,
			'industries' => true,
			'related'  => array( array( '/content-creation-agency/', 'Content creation agency' ), array( '/video-editing-services/', 'Video editing services' ), array( '/ugc-ad-agency/', 'UGC ad agency' ), array( '/commercial-video-production/', 'Commercial video production' ), array( '/video-ad-hooks/', 'Video ad hooks' ), array( '/video-ad-specs/', 'Video ad specs' ) ),
			'faq'      => array(
				array( 'How much does social media video production cost?', 'Our social videos cost $34.97 each, $299 for 10 and $797 for 30, with AI videos at $44.97 and no retainer. That price includes the script, editing, captions and the sizes you need. Ad spend, if you run the videos as ads, is a separate budget.' ),
				array( 'How long should a social media video be?', 'Most short-form videos work best between 15 and 60 seconds. Our standard ad videos run 45 to 60 seconds, and we cut shorter versions of the same video to test. The hook in the first seconds matters more than the total length.' ),
				array( 'How many social videos should I post?', 'Consistency matters more than any single number. Many brands aim for several short videos a week across Reels, TikTok and Shorts. Packs of 10 or 30 videos make it easier to keep a steady schedule without filming every week, and they let you test which topics and hooks your audience responds to.' ),
				array( 'Can one video work on every platform?', 'Usually yes with small changes. We deliver each video in 9:16, 1:1 or 4:5, and 16:9, keep text clear of each app\'s buttons and adjust the length if needed, so the same idea can run on Instagram, TikTok, YouTube and Facebook.' ),
				array( 'Do I need to be on camera?', 'No. We can use UGC creators, AI avatars or voice-over with B-roll. Founders who appear on camera often build trust faster, so we can also write a script and shot list for you to film on a phone, then edit your clips into finished videos with captions.' ),
			),
			'src'      => 'social-media-video-production',
			'form'     => array( 'Get social videos', 'Tell us your platforms and goals and we will send a short plan: the video types and hooks we would make first.' ),
		);

		$pages['testimonial-video-ads'] = array(
			'pill'     => 'Customer proof as ads',
			'h1'       => array( 'Testimonial Ads', 'video testimonial ads that build trust and sell' ),
			'lead'     => 'Testimonial ads put real customer proof in front of new buyers. We script, edit and test video testimonial ads from your customers\' footage or creator testimonials, from $34.97 per video and delivered in 24 to 48 hours.',
			'cta'      => 'Get testimonial ads',
			'answer'   => array( 'What are testimonial ads?', 'Testimonial ads are ads where a real customer or user tells others about their result with a product or service, usually in a short video. They work because people trust other customers more than brands. Million Dollar Media edits testimonial ads from your customers\' footage or creator testimonials, from $34.97 per video.' ),
			'facts'    => array(
				'Types: customer video testimonials, UGC creator testimonials, founder plus customer, text quote ads',
				'Price: $34.97 per video, 10 for $299, image quote ads from $14.97',
				'Delivery: most videos in 24 to 48 hours',
				'Rule: testimonials must reflect real experiences; we never script fake customers',
			),
			'stats'    => array( array( '$34.97', 'per testimonial ad' ), array( '24 to 48h', 'typical delivery' ), array( '38', 'UGC ads in our examples' ), array( '247', 'published case studies' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Testimonial ad',
			'vh2'      => 'Ads we produced',
			'vsub'     => 'Testimonial and UGC-style ads from our portfolio.',
			'cards_h'  => 'Testimonial ads we make',
			'cards'    => array(
				array( 'Customer video testimonials', 'Your real customers on camera, cut into 30 to 60 second ads.', '', '' ),
				array( 'Creator testimonials', 'UGC creators who used the product share their honest take.', '/ugc-ad-agency/', 'UGC ad agency' ),
				array( 'Before and after stories', 'The problem, what changed and the result, in the customer\'s words.', '', '' ),
				array( 'Quote and review ads', 'Image and GIF ads built from written reviews.', '/ad-creative-agency/', 'Ad creative agency' ),
			),
			'body'     => array(
				array( 'Why do testimonial ads work?', '<p>They answer the buyer\'s biggest doubt, "will this work for someone like me?", with someone like them. A good testimonial names the problem, the moment it changed and a specific result. Objection-style openings also work: one of our HVAC ads opens with "Some people didn\'t believe $0 down", which admits the doubt before the viewer thinks it. See more in <a href="/video-ad-hooks/">video ad hooks</a>.</p>' ),
				array( 'How to get video testimonials from customers', '<ol><li>Ask right after a good result, when the customer is happiest.</li><li>Send 3 to 5 simple questions: what was the problem, why you chose us, what changed.</li><li>Ask them to film vertically on a phone, near a window, in a quiet room.</li><li>Get written permission to use the video in ads.</li><li>Send the raw clip to us; we cut the hook, captions and versions.</li></ol>' ),
				array( 'Rules for testimonial ads', '<p>In the United States the FTC\'s Endorsement Guides require testimonials to reflect real, honest experiences, and material connections such as free products or payment should be disclosed. Platforms also restrict some claims, especially in health and finance. We edit real testimonials and do not script fake customers.</p>' ),
				array( 'Results from our ads', $res ),
			),
			'cases'    => $cases,
			'compare'  => array(
				'h2'    => 'Customer testimonials vs. creator testimonials',
				'intro' => 'Both can work. Many accounts test both on the same offer.',
				'head'  => array( 'Real customer testimonial', 'UGC creator testimonial' ),
				'rows'  => array(
					array( 'Trust', 'Highest, a real buyer', 'High if the creator really used it' ),
					array( 'Quality of footage', 'Varies', 'Usually good, creators film often' ),
					array( 'Speed to get', 'Depends on customers', 'Faster, creators are briefed' ),
					array( 'Disclosure', 'Note any incentive given', 'Disclose the paid relationship' ),
				),
			),
			'steps'    => $steps,
			'industries' => true,
			'related'  => array( array( '/ugc-ad-agency/', 'UGC ad agency' ), array( '/ugc-ads-examples/', 'UGC ads examples' ), array( '/ad-creative-agency/', 'Ad creative agency' ), array( '/social-media-video-production/', 'Social media video production' ), array( '/med-spa-video-ads/', 'Med spa video ads' ) ),
			'faq'      => array(
				array( 'How much do testimonial ads cost?', 'Our testimonial video ads cost $34.97 each, $299 for 10 and $797 for 30, with image quote ads from $14.97 and no retainer. The price includes editing, captions, hooks and sizes for each platform. If creators need to film, product shipping is planned in the brief.' ),
				array( 'How long should a testimonial ad be?', 'Most testimonial ads work at 30 to 60 seconds: a hook in the first seconds, the problem, the result and a call to action. Longer customer stories can run on landing pages, and we cut short versions of them for ads.' ),
				array( 'Can I use customer reviews in ads?', 'Yes, if the reviews are real and you have the customer\'s permission for video or photos. Written reviews can become quote ads. Keep the wording honest, do not edit a review to change its meaning, and disclose any incentive the customer received.' ),
				array( 'What makes a good video testimonial?', 'A specific problem, a specific result and the customer\'s own words. Natural light, a steady phone and a quiet room are enough. One honest sentence about what changed often beats a long list of compliments, and a short story with a before and after is easier to cut into an ad.' ),
				array( 'Are creator testimonials allowed?', 'Yes, if the creator really used the product and the paid relationship is disclosed where required. Creator testimonials are faster to get than customer videos, so many brands use both and let the ad results decide. We do not script claims a creator cannot honestly make about the product.' ),
			),
			'src'      => 'testimonial-video-ads',
			'form'     => array( 'Get testimonial ads', 'Tell us what customer proof you have and we will send a short plan for your first testimonial ads.' ),
		);

		$pages['ctv-ads'] = array(
			'pill'     => 'Connected TV creative',
			'h1'       => array( 'CTV Ads', 'connected TV ad videos made for the big screen' ),
			'lead'     => 'CTV ads run on streaming apps watched on a television. We produce CTV-ready ad videos in 16:9, built from our ad production and your footage, so the same idea can run on social, YouTube and connected TV.',
			'cta'      => 'Get CTV ad videos',
			'answer'   => array( 'What are CTV ads?', 'CTV ads, or connected TV ads, are video ads shown on streaming apps watched on a television, through smart TVs and streaming devices. They play full screen, usually for 15 or 30 seconds, and are often not skippable. Million Dollar Media produces CTV-ready ad videos in 16:9; the media is bought through your CTV platform.' ),
			'facts'    => array(
				'What we make: 15 and 30 second 16:9 ad videos for streaming placements',
				'Built from: your footage, our UGC and B-roll production, or footage from a TV shoot',
				'Price: our ad videos start at $34.97; CTV versions of a campaign are quoted on a free call',
				'Media: bought through your CTV platform or media buyer; we produce the creative',
			),
			'prices_h' => 'Our published ad video prices',
			'stats'    => array( array( '16:9', 'full screen format' ), array( '15 or 30s', 'common CTV lengths' ), array( '24 to 48h', 'typical delivery for ad videos' ), array( '247', 'published case studies' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Video ad',
			'vh2'      => 'Video ads we produced',
			'vsub'     => 'Ad videos from our portfolio that can be cut for TV.',
			'cards_h'  => 'CTV ad creatives we make',
			'cards'    => array(
				array( '30 second spots', 'The full story: hook, product, proof and offer.', '/commercial-video-production/', 'Commercial video production' ),
				array( '15 second spots', 'One message and the brand, for frequency.', '', '' ),
				array( 'Social to TV versions', 'Your winning social ad reframed and cut for 16:9.', '/social-media-video-production/', 'Social media video production' ),
				array( 'Motion graphics end cards', 'Clear brand, offer and website on the last frames.', '/animated-video-production/', 'Animated video production' ),
			),
			'body'     => array(
				array( 'How CTV ads differ from social video ads', '<ul><li><b>Screen:</b> a TV across the room, not a phone in the hand. Text must be larger and fewer words.</li><li><b>Sound:</b> usually on, so voice-over and music carry the message.</li><li><b>Action:</b> viewers cannot click, so the call to action is a website, a search or a QR code.</li><li><b>Format:</b> 16:9 full screen, commonly 15 or 30 seconds.</li></ul><p>Read <a href="/tv-commercial-vs-social-video-ads/">TV commercial vs. social video ads</a> for the bigger picture.</p>' ),
				array( 'How to make a CTV ad that works', '<ol><li>Open with the brand or the problem in the first 3 seconds.</li><li>Show one product or one offer, not a list.</li><li>Use a voice-over; sound is on.</li><li>Keep on-screen text short and large.</li><li>End with one easy action: a short URL or a QR code shown long enough to scan.</li></ol>' ),
				array( 'Who are CTV ads for?', '<p>Brands that already have video ads working on social or YouTube and want to reach the same buyers on the TV screen, local businesses targeting their service area through streaming, and e-commerce brands in busy seasons. Check your platform\'s exact file specs before delivery; we export to them.</p>' ),
			),
			'cases'    => $cases,
			'compare'  => array(
				'h2'    => 'CTV ads vs. traditional TV commercials',
				'intro' => 'Both run on a television. CTV is bought and targeted like digital ads.',
				'head'  => array( 'CTV ads', 'Traditional TV commercials' ),
				'rows'  => array(
					array( 'Buying', 'Digital, through a CTV platform', 'By channel, show and time slot' ),
					array( 'Targeting', 'By location, audience and device', 'By program audience' ),
					array( 'Budget', 'Can start smaller', 'Usually larger blocks' ),
					array( 'Creative', '15 or 30 seconds, 16:9', '15 or 30 seconds, 16:9' ),
				),
			),
			'steps'    => $steps,
			'industries' => false,
			'related'  => array( array( '/commercial-video-production/', 'Commercial video production' ), array( '/tv-commercial-vs-social-video-ads/', 'TV commercial vs social video ads' ), array( '/animated-video-production/', 'Animated video production' ), array( '/video-production/los-angeles-ca/', 'Video production in Los Angeles' ) ),
			'faq'      => array(
				array( 'How much do CTV ads cost?', 'CTV ads have two costs: the media, which you buy through a CTV platform and set by budget, and the creative. Our ad videos start at $34.97, and CTV versions of a campaign, with 15 and 30 second cuts and platform exports, are quoted on a free call.' ),
				array( 'Do you buy CTV media?', 'No. We produce the CTV ad creative, and the media is bought through your CTV platform or media buyer. We export the videos to the specs your platform asks for, so they can go live without changes. If you do not have a CTV platform yet, ask your current media buyer which one they use.' ),
				array( 'What length should a CTV ad be?', 'The most common lengths are 15 and 30 seconds. Thirty seconds gives room for the problem, the product and the offer; fifteen seconds works for one message and brand reminders. Check your platform, since some accept other lengths, and plan both cuts from the start so one shoot or edit covers them.' ),
				array( 'Can I use my social media ads on CTV?', 'Often the idea can be reused, but the edit needs changes: a 16:9 frame, larger text, voice-over because the sound is on, and a call to action people can act on from the couch, such as a short URL or QR code.' ),
				array( 'Are CTV ads skippable?', 'Many CTV placements are not skippable, which is why viewers see the full message. That makes the first seconds about holding attention and the last seconds about a clear next step, rather than about stopping a scroll. Some placements on streaming apps can be skipped, so a strong opening still matters.' ),
			),
			'src'      => 'ctv-ads',
			'form'     => array( 'Get CTV ad videos', 'Tell us your CTV platform and goals and we will send a short plan for the spots.' ),
		);

		return $pages;
	},
	16
);
