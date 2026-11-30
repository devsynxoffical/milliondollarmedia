<?php
/**
 * In-depth copy for the industry pages Google crawled but did not index (29 Nov 2026):
 * a direct answer, how the videos are made, video ideas, what it costs and links to the guides.
 * Only published prices and results already on each page are used.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'mdm_seo_niches',
	static function ( $n ) {
		$price = '<p>Our prices are published with no retainer: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 videos for $797. Image ads start at $14.97 and GIF ads at $24.97. Ads management is quoted on a free call. See <a href="/how-much-do-video-ads-cost/">how much video ads cost</a>.</p>';
		$more  = array(
			'hvac-video-marketing-services'         => array(
				array( 'What is HVAC video marketing?', '<p>HVAC video marketing means using short videos of your technicians, your installs and your customers to win jobs: as Facebook and Instagram ads, on your website, in your Google Business Profile and in follow-up texts. Homeowners let a stranger into their house, so a face and a real job on video answer the trust question before the first call.</p>' ),
				array( 'HVAC video ideas that book calls', '<ul><li>"Is your AC older than 12 years?" replacement hook with financing.</li><li>Seasonal tune-up reminder before summer and winter.</li><li>Before and after of a real install.</li><li>A technician explaining one common problem in 30 seconds.</li><li>Customer review filmed on the driveway.</li><li>Owner introduction: who you are and which areas you serve.</li></ul>' ),
				array( 'How we produce HVAC videos', '<p>Your team films short clips on a phone using the shot list we send, or we use creators, AI avatars and voice-over with B-roll. Our editors add captions, hooks and your offer and deliver most videos in 24 to 48 hours, cut for Reels, Stories, the feed and YouTube.</p>' ),
				array( 'What HVAC video ads cost', $price . '<p>For the ad side, read our guide to <a href="/hvac-facebook-ads/">HVAC Facebook ads</a> with real funnel numbers.</p>' ),
			),
			'plumbing-video-production'             => array(
				array( 'What is plumbing video production?', '<p>It is making short videos that sell your plumbing services: a company introduction, one video per core service such as drains, water heaters and leaks, customer testimonials and offer ads. The same videos work on Facebook and Instagram ads, your website, your Google Business Profile and in texts to new leads.</p>' ),
				array( 'Plumbing video ideas', '<ul><li>"What to do in the first 5 minutes of a leak" tip video with your number on screen.</li><li>Water heater replacement before and after.</li><li>A camera inspection clip that shows what is inside the drain.</li><li>Truck and team introduction for your service area.</li><li>Review videos from happy customers.</li></ul>' ),
				array( 'How we produce plumbing videos without a film crew', '<p>You record short clips on a phone with our shot list, or we build the video with creators, AI avatars or voice-over and B-roll. We write the hook, edit, caption and deliver most videos in 24 to 48 hours.</p>' ),
				array( 'What plumbing videos cost', $price ),
			),
			'home-service-business'                 => array(
				array( 'What is home service video marketing?', '<p>It is using short, real videos of your crew, your work and your customers to win local jobs, mostly as Facebook and Instagram ads aimed at homeowners in your service area. The video builds trust, the ad finds the homeowner and a short form qualifies the lead before it reaches your phone.</p>' ),
				array( 'Video ideas that work for home service trades', '<ul><li>Before and after of a finished job.</li><li>A one-minute explainer of a common problem and the fix.</li><li>Seasonal offers such as tune-ups, inspections and cleanups.</li><li>Financing offers for large jobs.</li><li>Customer review videos.</li></ul><p>See trade-specific pages for <a href="/hvac-video-marketing-services/">HVAC</a> and <a href="/plumbing-video-production/">plumbing</a>.</p>' ),
				array( 'What home service video ads cost', $price ),
			),
			'saas'                                  => array(
				array( 'What is SaaS video production?', '<p>SaaS video production is making the videos that sell software: product demos, explainers, founder-led videos, customer testimonials and UGC-style ads. The best ones show the product solving one painful job in the first few seconds, then end with a trial, demo or purchase.</p>' ),
				array( 'SaaS video ad formats we make', '<ul><li><b>Demo ads:</b> a screen recording of the one feature that removes the pain, with captions.</li><li><b>Explainers:</b> under 60 seconds, motion graphics on top of the product.</li><li><b>Founder-led ads:</b> the founder on camera explaining why the product exists.</li><li><b>UGC-style testimonials:</b> a user showing their result. See <a href="/ugc-ads-examples/">UGC ads examples</a>.</li><li><b>Onboarding and landing page videos:</b> short videos that raise trial to paid conversion.</li></ul>' ),
				array( 'What SaaS videos cost', $price ),
			),
			'strategic-video-marketing-for-coaches' => array(
				array( 'What is video marketing for coaches?', '<p>It is using video to sell coaching and consulting: short ads that bring the right people in, a VSL or webinar that explains the offer and builds trust, and follow-up videos that move leads to a booked call. Coaches sell trust, and video is the fastest way to show expertise at scale.</p>' ),
				array( 'Videos every coaching funnel needs', '<ul><li>Short ads with a strong hook about the result your clients want.</li><li>A <a href="/what-is-a-vsl/">video sales letter (VSL)</a> or webinar on the landing page.</li><li>Client testimonial videos.</li><li>A booking confirmation video that reduces no-shows.</li></ul>' ),
				array( 'What coaching videos cost', $price . '<p>Full VSL production with scripting is quoted on a free call.</p>' ),
			),
			'agency-owners'                         => array(
				array( 'What is white label video ad production?', '<p>It is video ad production done under your agency brand: we script, edit and deliver the ads, you present them to your clients as your own work. There are no Million Dollar Media logos in the files and we never contact your clients unless you ask.</p>' ),
				array( 'How agencies use us', '<ul><li>More creative volume per client without hiring editors.</li><li>Fresh hooks every week so client accounts do not stall.</li><li>New formats such as UGC-style ads, AI videos and VSLs.</li><li>Faster onboarding for new clients: first ads in 24 to 48 hours.</li></ul>' ),
				array( 'White label pricing', $price ),
			),
			'solar'                                 => array(
				array( 'What are solar video ads?', '<p>Solar video ads are short videos that show homeowners what going solar means for them: monthly savings, financing, a real install in their area and a customer explaining the result. A qualifying form then checks home ownership and bill size before your setters call.</p>' ),
				array( 'Solar video ideas', '<ul><li>Savings explainer: the bill before and after.</li><li>$0-down financing offer.</li><li>Time-lapse of a local install.</li><li>Homeowner testimonial on their own driveway.</li><li>Myth-busting video on the most common objection.</li></ul>' ),
				array( 'What solar video ads cost', $price ),
			),
		);
		$cs   = '/case-study/';
		$more['real-estate-video-marketing'] = array(
			array( 'How does real estate video marketing work?', '<ol><li><b>Pick one goal:</b> seller leads, buyer leads, refinance leads or more listing appointments.</li><li><b>Plan the videos:</b> a listing tour, an agent introduction, a just-sold video or an offer such as a free home valuation.</li><li><b>Film or send footage:</b> your phone clips with our shot list, your listing media, or creators and voice-over.</li><li><b>Edit and deliver:</b> captions, hooks and versions for Reels, the feed and YouTube, most in 24 to 48 hours.</li><li><b>Run and follow up:</b> ads to your area, a short form, and a call back within minutes.</li></ol>' ),
			array( 'How much does real estate video marketing cost?', '<p>Our real estate videos cost $34.97 each, AI videos $44.97, 10 videos $299 and 30 videos $797, with no retainer. Ad spend is a separate budget you set. Use the <a href="/video-ad-cost-calculator/">video ad cost calculator</a> to plan a month, or read <a href="/how-much-do-video-ads-cost/">how much video ads cost</a>.</p>' ),
			array( 'Real estate results, one sentence each', '<ul><li>A real estate business got 157 motivated home seller leads at $28 each on $4,397 of ad spend in 7 days (<a href="' . $cs . '4397-spent-157-motivated-home-seller-leads-28-per-lead-in-just-7-days/">case study</a>).</li><li>A Texas real estate business got 247 leads at $16.48 per lead (<a href="' . $cs . 'what-if-i-told-you-a-real-estate-business-in-texas-went-from-testing/">case study</a>).</li><li>A mortgage client got 208 OTP-verified leads that led to 37 closings and over $65K in commission (<a href="' . $cs . '208-mortgage-leads-otp-verified-37-closings-65k-in-commission-this/">case study</a>).</li></ul><p>Results depend on the market, the offer and how fast leads are called.</p>' ),
			array( 'Real estate video marketing vs. hiring a videographer', '<p>A videographer films the property and delivers the video. A video marketing partner also writes the hook, cuts versions for each platform and runs the ads that bring leads. Many agents use both: a videographer for the listing shoot and us for the ads made from that footage. See our <a href="/video-production/los-angeles-ca/">Los Angeles video production</a> page and <a href="/ugc-ad-agency/">UGC ad agency</a> for other formats.</p>' ),
		);
		$n['real-estate-video-marketing']['faq_full'] = array(
			array( 'Why use video in real estate marketing?', 'Video shows the property, the neighborhood and the agent in one minute, which builds trust faster than photos or text. One listing video can run on social media, listing portals, email and ads, and sellers often choose the agent who markets their home with video.' ),
			array( 'What are the best real estate video ideas?', 'Listing walkthroughs with the price and location, just-sold videos with the result, neighborhood guides, monthly market updates, an agent introduction video and client testimonial videos. For ads, a free home valuation offer is a common way to bring seller leads.' ),
			array( 'Is real estate videography worth it?', 'For most agents, yes, because one video can be reused across many channels and helps win listings and sell faster. The value comes from more listing appointments and leads, not from views alone, so plan how each video will be used before it is filmed.' ),
			array( 'How do real estate video ads generate leads?', 'They show one property or one offer to people in a chosen area and send viewers to a short form, such as a home valuation request. In one of our campaigns this brought 157 motivated home seller leads at $28 each in 7 days. Fast follow-up turns those leads into appointments.' ),
			array( 'How long should a real estate video be?', 'Social videos and ads work best at 30 to 90 seconds, with the hook in the first 3 seconds and captions for viewers on mute. Full listing tours can run 2 to 4 minutes on your website, YouTube or listing portals.' ),
			array( 'How much does real estate video marketing cost?', 'With Million Dollar Media, real estate videos cost $34.97 each, AI videos $44.97, 10 videos $299 and 30 videos $797, with no retainer. Your ad spend is a separate budget. Running the campaigns for you is quoted on a free call.' ),
			array( 'Do you work with mortgage and refinance companies?', 'Yes. Mortgage and refinance campaigns use the same system of video ads, a qualifying form and verified leads. One of our published mortgage campaigns produced 208 OTP-verified leads that led to 37 closings and over $65K in commission.' ),
		);
		foreach ( $more as $slug => $secs ) {
			if ( isset( $n[ $slug ] ) ) {
				$n[ $slug ]['sections'] = array_merge( isset( $n[ $slug ]['sections'] ) ? $n[ $slug ]['sections'] : array(), $secs );
			}
		}
		return $n;
	}
);
