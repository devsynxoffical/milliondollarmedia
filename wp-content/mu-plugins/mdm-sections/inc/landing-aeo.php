<?php
/**
 * AEO / GEO upgrade for the [mdm_landing] pages (29 Nov 2026):
 * a "Quick answer" box under the hero (question, In short answer, key facts, published price table, Updated date),
 * more in-depth sections and more FAQs. Every number is a published price or a result from a published case study.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		$ecom = function_exists( 'mdm_landing_ecom_counts' ) ? mdm_landing_ecom_counts() : array( 'total' => 123 );
		$ne   = (int) $ecom['total'];
		$add  = static function ( &$pages, $slug, $cfg ) {
			if ( ! isset( $pages[ $slug ] ) ) {
				return;
			}
			$p = $pages[ $slug ];
			$p['answer'] = $cfg['answer'];
			$p['facts']  = $cfg['facts'];
			if ( ! empty( $cfg['body'] ) ) {
				$p['body'] = array_merge( isset( $p['body'] ) ? $p['body'] : array(), $cfg['body'] );
			}
			if ( ! empty( $cfg['body2'] ) ) {
				$p['body'] = array_merge( $p['body'], $cfg['body2'] );
			}
			if ( ! empty( $cfg['faq'] ) ) {
				$p['faq'] = array_merge( $p['faq'], $cfg['faq'] );
			}
			$pages[ $slug ] = $p;
		};

		$add(
			$pages,
			'video-ad-agency',
			array(
				'answer' => array( 'What is a video ad agency?', 'A video ad agency scripts, produces and edits video ads for Facebook, Instagram, TikTok and YouTube and tests them to find the versions that bring leads and sales. Million Dollar Media makes UGC-style ads, VSLs, AI video ads, product demos, image ads and GIF ads from $34.97 per video, with most videos delivered in 24 to 48 hours and no retainer.' ),
				'facts'  => array(
					'What we make: UGC-style ads, VSLs, AI video ads, product demos, image ads and GIF ads',
					'Price: from $34.97 per video, 10 videos for $299, no retainer',
					'Delivery: most videos in 24 to 48 hours after the brief is approved',
					'Platforms: Facebook, Instagram, TikTok and YouTube, in 9:16, 1:1 and 16:9',
					'Proof: <a href="/case-studies/">247 published case studies</a> (124 lead generation, ' . $ne . ' e-commerce)',
					'Options: creative only, or creative plus media buying and testing',
				),
				'body'   => array(
					array( 'How we judge a video ad', '<p>Views and likes do not pay the bills, so every ad we make is judged on the numbers that lead to revenue:</p><ul><li><b>Hook rate.</b> How many people keep watching after the first 3 seconds. A weak hook means the rest of the ad is never seen.</li><li><b>Hold rate.</b> How many watch most of the video. It shows whether the middle of the ad keeps the promise of the hook.</li><li><b>Click-through rate.</b> How many viewers act on the offer.</li><li><b>Cost per lead or cost per purchase.</b> The number that decides which version gets more budget.</li></ul><p>When a version wins, we make new hooks for the same idea so the account always has fresh ads before the winner tires. See how each ad is made in our <a href="/video-ad-production/">video ad production</a> guide.</p>' ),
					array( 'Video ad results by industry', '<p>A few results from campaigns built on our video ads, each with proof in the linked case study pages:</p><ul><li><b>E-commerce:</b> $2.3M in sales at an 11.6x ROAS for an online store, and $374,103 in revenue on $132,832 of ad spend in 16 days for a DTC brand.</li><li><b>Skincare:</b> $115,416 from $26,271 of ad spend in 20 days, a 4.39 ROAS.</li><li><b>Supplements:</b> $62,182 in 7 days at a 4.50 ROAS.</li><li><b>HVAC:</b> 326 leads in 26 days at $5.57 per lead, and $36,444 collected at a 19.63x return on $1,956 of ad spend for a New Jersey HVAC company.</li><li><b>Med spa:</b> 1,011 verified patient leads on $4,703 of ad spend in 28 days.</li></ul><p>Results depend on the offer, market and budget, so treat them as examples, not a forecast. See all of them in our <a href="/case-studies/">case studies</a>.</p>' ),
					array( 'Who a video ad agency is a good fit for', '<ul><li>Brands already running ads that need more creatives than their team can make.</li><li>Businesses whose ads have stopped working because the same videos ran for too long.</li><li>Founders who do not want to be on camera but need video ads that look personal.</li><li>Agencies that need white-label ad creatives for their own clients.</li></ul><p>If you need a single brand film for your website and nothing else, a traditional production company may be a better fit. If you need a steady flow of ads that you can test, that is what we do. See <a href="/how-much-do-video-ads-cost/">how much video ads cost</a> before you book a call.</p>' ),
				),
				'faq'    => array(
					array( 'What is the difference between a video ad agency and a video production company?', 'A video production company makes a finished video. A video ad agency makes several ad versions, writes the hooks for each platform and tests them to find the one that brings the most leads or sales.' ),
					array( 'Do I need to be on camera for video ads?', 'No. We use UGC creators, AI avatars, voice-over with B-roll, or footage you film yourself with the shot list we write.' ),
				),
			)
		);

		$add(
			$pages,
			'ecommerce-video-ads',
			array(
				'answer' => array( 'What are ecommerce video ads and what do they cost?', 'Ecommerce video ads are short videos that sell a product in the feed: a hook, the product in use, proof such as reviews, and one offer. Million Dollar Media makes them for Shopify, DTC and dropshipping brands from $34.97 per video or $299 for 10, delivered in 24 to 48 hours, backed by ' . $ne . ' published e-commerce case studies.' ),
				'facts'  => array(
					'Formats: UGC-style reviews, product demos, problem and solution ads, offer and sale ads, image and GIF ads',
					'Price: $34.97 per video, $44.97 per AI video, 10 videos for $299, 30 videos for $797',
					'Delivery: most videos in 24 to 48 hours',
					'Best result in our case studies: $2.3M in sales at an 11.6x ROAS',
					'Proof: <a href="/case-studies/ecommerce/">' . $ne . ' published e-commerce case studies</a>',
					'Platforms: Meta (Facebook and Instagram), TikTok and YouTube Shorts',
				),
				'body'   => array(
					array( 'Ecommerce video ad formats that sell', '<h3>UGC-style reviews</h3><p>A creator or customer holds the product, says what problem it solved and shows it working. These ads look like a normal post, which is why they often get cheaper clicks than polished brand videos. See our <a href="/ugc-ads-examples/">UGC ads examples</a>.</p><h3>Product demos</h3><p>The product is on screen in the first second and working by the third. Captions carry the message for people watching on mute. Our <a href="/product-video-ads/">product video ads guide</a> covers the structure.</p><h3>Problem and solution ads</h3><p>Open with the frustration your buyer knows, then show the product removing it. They work well for skincare, fitness, home and pet products.</p><h3>Offer and sale ads</h3><p>Short ads built around a bundle, launch or seasonal sale, used mostly for warm audiences and retargeting.</p>' ),
					array( 'Ecommerce results by category', '<p>Numbers from our published e-commerce case studies:</p><ul><li><b>DTC brand:</b> $374,103 in revenue on $132,832 of ad spend in 16 days, with 6,687 units sold.</li><li><b>Dropshipping store:</b> $185,936 in 21 days at a 56% profit margin.</li><li><b>Skincare brand:</b> $115,416 from $26,271 of ad spend, a 4.39 ROAS.</li><li><b>Fitness brand:</b> $69,513 in 6.5 hours of heavy spending.</li><li><b>Supplement brand:</b> $62,182 in 7 days at a 4.50 ROAS.</li><li><b>Apparel brand:</b> $12,496 in sales from $2,210 of ad spend.</li></ul><p>Every case study shows a dashboard screenshot or screen recording. Browse them by category on our <a href="/case-studies/ecommerce/">e-commerce case studies</a> page.</p>' ),
					array( 'How we test ecommerce video ads', '<ol><li><b>Hooks first.</b> Same video body, three to five different openings. The opening decides whether anyone sees the rest.</li><li><b>Then formats.</b> The best hook as a UGC review, a demo and a problem and solution ad.</li><li><b>Judge on purchases.</b> Cost per purchase and ROAS pick the winner, not views or likes.</li><li><b>Refresh the winner.</b> New versions of the winning idea every week so results hold as the audience sees the ad more often.</li></ol>' ),
					array( 'Ecommerce video ad specs', '<ul><li><b>Aspect ratio:</b> 9:16 for Reels, Stories and TikTok; 1:1 or 4:5 for the feed; 16:9 for YouTube.</li><li><b>Length:</b> our standard ad videos are 45 to 60 seconds, and we cut shorter versions of the same video for testing.</li><li><b>Captions:</b> always, because most people watch on mute.</li><li><b>Safe zones:</b> text and the product kept clear of the platform buttons and captions area.</li></ul>' ),
				),
				'faq'    => array(
					array( 'How many ecommerce video ads should I test at once?', 'Start with three to ten versions of the same offer with different hooks, give each enough spend to judge cost per purchase, then make new versions of the winner.' ),
					array( 'Do UGC ads work better than product demos?', 'It depends on the product. UGC-style reviews often win for products that need trust, and demos often win for products whose benefit is easy to see. That is why we test both.' ),
				),
			)
		);

		$add(
			$pages,
			'commercial-video-production',
			array(
				'answer' => array( 'What is commercial video production and how much does it cost?', 'Commercial video production is planning, scripting, filming or generating, and editing a video that promotes a business, usually as an ad on social platforms, YouTube, streaming apps or a website. With Million Dollar Media a commercial ad video of 45 to 60 seconds costs $34.97, an AI video $44.97 and 10 videos $299, with most videos delivered in 24 to 48 hours.' ),
				'facts'  => array(
					'Commercial types: ad commercials, product demos, UGC-style spots, VSLs, social cutdowns, image and GIF ads',
					'Price: from $34.97 per video, no retainer',
					'Turnaround: most videos in 24 to 48 hours after the brief is approved',
					'Versions: several hooks and cuts per commercial, in 9:16, 1:1 and 16:9',
					'Locations: remote production for brands across the United States, with a <a href="/video-production/los-angeles-ca/">Los Angeles address</a>',
					'Proof: <a href="/case-studies/">247 published case studies</a>',
				),
				'body'   => array(
					array( 'Types of commercial videos we produce', '<p>Commercial video production here means videos made to sell, including spots for TV and streaming. For short performance ads made in many versions for social feeds, see our page on <a href="/video-ad-production/">advertising video production</a>. These are the commercial formats we make most often:</p><ul><li><b>Ad commercials (15 to 60 seconds):</b> the core format for Facebook, Instagram, TikTok and YouTube.</li><li><b>Product commercials:</b> the product in use, close-ups and one clear offer.</li><li><b>Testimonial and UGC-style commercials:</b> a customer or creator speaking straight to camera.</li><li><b>Explainer commercials:</b> how a service works, in under a minute, with motion graphics.</li><li><b>VSLs:</b> longer sales videos for landing pages and high-ticket offers. See <a href="/what-is-a-vsl/">what a VSL is</a>.</li><li><b>Cutdowns:</b> 6, 15 and 30 second edits of the main commercial for retargeting and pre-roll.</li></ul>' ),
					array( 'TV commercial video production vs. digital commercials', '<p>Our focus is commercials for digital placements: social feeds, YouTube and streaming apps that run 16:9 video. These are measured by leads and sales and refreshed often. A broadcast TV spot shot on set with a full crew is a different job, usually planned over weeks, and a traditional production house is the better fit for it.</p><p>Many brands use both: one hero TV or brand film, plus a steady flow of performance commercials that test new hooks every week. We can turn the footage from a TV shoot into social cutdowns and ad versions. Read the full comparison: <a href="/tv-commercial-vs-social-video-ads/">TV commercial vs. social video ads</a>.</p>' ),
					array( 'Commercial video production process and timeline', '<ol><li><b>Day 1, brief:</b> one questionnaire about the offer, the audience and the placements.</li><li><b>Day 1 to 2, scripts:</b> hook-first scripts and a shot list for each version.</li><li><b>Production:</b> creators, AI avatars, voice-over with B-roll, or footage your team films with our shot list.</li><li><b>Edit:</b> captions, motion graphics, music and sound design, in every aspect ratio.</li><li><b>Delivery:</b> most videos 24 to 48 hours after the brief is approved, with revision rounds included.</li><li><b>Testing:</b> run the versions as ads, keep the winners and replace the rest.</li></ol><p>Each step is explained in our guide to <a href="/video-ad-production/">video ad production</a>.</p>' ),
					array( 'What decides the cost of a commercial', '<ul><li><b>Who is on camera:</b> a UGC creator, an AI avatar, your own team or voice-over only.</li><li><b>Length and number of versions:</b> one 60 second commercial or ten hook versions of it.</li><li><b>Editing depth:</b> captions and cuts, or full motion graphics and sound design.</li><li><b>Media budget:</b> the money spent to show the commercial is separate from production and usually the larger part.</li></ul><p>Our prices are published, so you can see the production cost before a call. Read the full guide on <a href="/how-much-do-video-ads-cost/">how much video ads cost</a>.</p>' ),
				),
				'faq'    => array(
					array( 'Do you produce TV commercials?', 'We focus on commercials for digital placements such as social feeds, YouTube and streaming apps. For broadcast TV shoots with a full crew, a traditional production house is the better fit, and we can turn that footage into social ad versions.' ),
					array( 'Do you offer commercial video production in Los Angeles?', 'Yes. We have a Los Angeles address and work with LA businesses as well as brands across the United States. See our <a href="/video-production/los-angeles-ca/">Los Angeles video production</a> page.' ),
				),
			)
		);

		$add(
			$pages,
			'video-marketing-agency',
			array(
				'answer' => array( 'What does a video marketing agency do?', 'A video marketing agency plans which videos a business needs, produces them and gets them in front of buyers through ads, social media, landing pages and email, then measures the leads and sales they bring. Million Dollar Media does strategy, production and paid video ads for lead generation and ecommerce brands, with videos from $34.97 each and 247 published case studies.' ),
				'facts'  => array(
					'Services: video strategy, video production, paid video ads, landing pages and VSLs',
					'Industries: 15 in our portfolio, including e-commerce, home services, real estate, coaching and SaaS',
					'Price: from $34.97 per video, 10 videos for $299, no retainer',
					'Delivery: most videos in 24 to 48 hours',
					'Proof: <a href="/case-studies/">247 published case studies</a>',
				),
				'body'   => array(
					array( 'What we plan in the first 30 days', '<ol><li><b>Offer and audience review:</b> who buys, why they buy and what they doubt before buying.</li><li><b>Angle list:</b> the problems, results and objections each video will speak to.</li><li><b>First batch of videos:</b> several hooks for the two or three strongest angles.</li><li><b>Launch and test:</b> ads on the platforms where your buyers spend time.</li><li><b>Review:</b> keep the winners, cut the losers and plan the next batch from the data.</li></ol>' ),
					array( 'Video marketing channels we use', '<ul><li><b>Paid social:</b> Facebook, Instagram and TikTok ads, where most of our case study results come from.</li><li><b>YouTube:</b> in-stream and Shorts versions of the same videos.</li><li><b>Landing pages:</b> a <a href="/what-is-a-vsl/">VSL</a> or short explainer above the form.</li><li><b>Email and retargeting:</b> testimonial and offer videos for people who already know you.</li></ul>' ),
				),
				'faq'    => array(
					array( 'What should I ask a video marketing agency before hiring?', 'Ask for published results in your industry, how many creatives they test each month, who runs the ads, how fast they deliver and what each video costs.' ),
				),
			)
		);

		$add(
			$pages,
			'los-angeles-ca',
			array(
				'answer' => array( 'Who makes video ads and marketing videos for Los Angeles businesses?', 'Million Dollar Media is a video production and video marketing company with a Los Angeles address. We script, produce and edit video ads, UGC-style videos, real estate videos and VSLs for LA businesses from $34.97 per video, deliver most videos in 24 to 48 hours and can run the ads only in the neighborhoods and zip codes you serve.' ),
				'facts'  => array(
					'Location: Los Angeles address, working with businesses across LA and the United States',
					'Videos: video ads, UGC-style videos, real estate videos, med spa and clinic ads, commercials and VSLs',
					'Price: from $34.97 per video, 10 videos for $299, no retainer',
					'Delivery: most videos in 24 to 48 hours',
					'Local proof: 1,011 verified med spa patient leads on $4,703 of ad spend in 28 days for a client advertising in New York City and Los Angeles',
				),
				'body'   => array(
					array( 'Business video production in Los Angeles', '<p>Business video production covers every video a Los Angeles company uses to win customers: ads, website and landing page videos, customer testimonials, product demos and short social videos. We focus on the ones that bring calls, bookings and sales, and we make each one in several versions for testing.</p><h3>Video production for LA industries</h3><ul><li><b>Real estate:</b> listing tours, just-sold videos and agent introductions. See <a href="/real-estate-video-marketing/">real estate video marketing</a>.</li><li><b>Med spas and clinics:</b> treatment explainers and offer videos that book consultations.</li><li><b>Home services:</b> short ads for HVAC, plumbing and other services. See <a href="/hvac-video-marketing-los-angeles/">HVAC video marketing in Los Angeles</a>.</li><li><b>E-commerce and DTC:</b> UGC-style reviews and product demos. See <a href="/ecommerce-video-ads/">ecommerce video ads</a>.</li><li><b>Coaches and consultants:</b> VSLs and webinar ads.</li></ul>' ),
				),
				'body2'  => array(
					array( 'How to choose a video production company in Los Angeles', '<ol><li><b>Start with the goal.</b> A brand film, a listing video and a set of ads that must bring leads need different partners. Ask each company which results they measure.</li><li><b>Check relevant work.</b> Look for examples in your industry and format, not only a highlight reel.</li><li><b>Ask for itemized quotes.</b> Pre-production, shoot days, crew, talent, editing, music licensing and revision rounds should be listed, so quotes can be compared.</li><li><b>Know the LA shoot costs.</b> Filming on location usually needs a FilmLA permit, union (SAG-AFTRA) talent costs more than non-union talent, and travel time across the city adds to crew hours.</li><li><b>Agree on usage rights.</b> Make sure you own the final files and can run them as ads on every platform.</li><li><b>Talk to past clients.</b> Ask how the company handled feedback, deadlines and changes.</li></ol><p>If your goal is ads that bring calls and sales, our prices are published above and most videos are delivered in 24 to 48 hours. Many of our videos need no shoot day at all.</p>' ),
				),
				'faq'    => array(
					array( 'Do you film on location in Los Angeles?', 'Most of our videos are produced remotely with creators, AI avatars or footage your team films with our shot list. Tell us on the call if you need footage of your location and we will plan the best way to get it.' ),
				),
			)
		);

		return $pages;
	},
	20
);
