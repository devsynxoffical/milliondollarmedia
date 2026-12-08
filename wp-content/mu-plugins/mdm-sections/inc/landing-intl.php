<?php
/**
 * International pages (owner request, 8 Dec 2026: grow globally, USA stays the primary market).
 *
 *   /international/                         hub
 *   /video-ad-agency/{country}/             UK, Australia, Canada, Germany, UAE
 *   /video-ad-agency/{country}/{city}/      two major cities per country
 *
 * Facts only: published USD prices, the remote way we produce, and case studies we have
 * published for clients in these countries (UK skincare, German med spa, Canadian car
 * dealership, a Canadian med spa result from our program). No local offices are claimed.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Country and city data, keyed by page slug. */
function mdm_intl_places() {
	static $p = null;
	if ( null !== $p ) {
		return $p;
	}
	$cs = '/case-study/';
	$p  = array(
		'uk'        => array( 'type' => 'country', 'name' => 'the UK', 'short' => 'UK', 'iso' => 'GB', 'path' => '/video-ad-agency/uk/', 'cities' => array( 'london', 'manchester' ) ),
		'australia' => array( 'type' => 'country', 'name' => 'Australia', 'short' => 'Australia', 'iso' => 'AU', 'path' => '/video-ad-agency/australia/', 'cities' => array( 'sydney', 'melbourne' ) ),
		'canada'    => array( 'type' => 'country', 'name' => 'Canada', 'short' => 'Canada', 'iso' => 'CA', 'path' => '/video-ad-agency/canada/', 'cities' => array( 'toronto', 'vancouver' ) ),
		'germany'   => array( 'type' => 'country', 'name' => 'Germany', 'short' => 'Germany', 'iso' => 'DE', 'path' => '/video-ad-agency/germany/', 'cities' => array( 'berlin', 'munich' ) ),
		'uae'       => array( 'type' => 'country', 'name' => 'the UAE', 'short' => 'UAE', 'iso' => 'AE', 'path' => '/video-ad-agency/uae/', 'cities' => array( 'dubai', 'abu-dhabi' ) ),
		'london'     => array( 'type' => 'city', 'name' => 'London', 'country' => 'uk', 'path' => '/video-ad-agency/uk/london/' ),
		'manchester' => array( 'type' => 'city', 'name' => 'Manchester', 'country' => 'uk', 'path' => '/video-ad-agency/uk/manchester/' ),
		'sydney'     => array( 'type' => 'city', 'name' => 'Sydney', 'country' => 'australia', 'path' => '/video-ad-agency/australia/sydney/' ),
		'melbourne'  => array( 'type' => 'city', 'name' => 'Melbourne', 'country' => 'australia', 'path' => '/video-ad-agency/australia/melbourne/' ),
		'toronto'    => array( 'type' => 'city', 'name' => 'Toronto', 'country' => 'canada', 'path' => '/video-ad-agency/canada/toronto/' ),
		'vancouver'  => array( 'type' => 'city', 'name' => 'Vancouver', 'country' => 'canada', 'path' => '/video-ad-agency/canada/vancouver/' ),
		'berlin'     => array( 'type' => 'city', 'name' => 'Berlin', 'country' => 'germany', 'path' => '/video-ad-agency/germany/berlin/' ),
		'munich'     => array( 'type' => 'city', 'name' => 'Munich', 'country' => 'germany', 'path' => '/video-ad-agency/germany/munich/' ),
		'dubai'      => array( 'type' => 'city', 'name' => 'Dubai', 'country' => 'uae', 'path' => '/video-ad-agency/uae/dubai/' ),
		'abu-dhabi'  => array( 'type' => 'city', 'name' => 'Abu Dhabi', 'country' => 'uae', 'path' => '/video-ad-agency/uae/abu-dhabi/' ),
	);
	// Real results we have published for clients in these markets.
	$p['uk']['proof']        = '<li>A UK skincare brand reached 118K in sales in its first month with us at a 4.7x ROAS (<a href="' . $cs . '118k-in-our-first-month-scaling-this-uk-skincare-brand/">case study</a>).</li>';
	$p['germany']['proof']   = '<li>A German med spa got 46 verified leads in one day from cold traffic, on £224 of ad spend, using lead forms with phone verification (<a href="' . $cs . 'german-medspa-client-wins-again-verified-leads-at-just-4-95-cpl/">case study</a>).</li>';
	$p['canada']['proof']    = '<li>A Canada-based car dealership got 89 qualified leads in 7 days (<a href="' . $cs . 'how-did-we-deliver-89-qualified-leads-for-this-canada-based-car/">case study</a>).</li><li>An agency owner in our program showed 2,064 registrations at $0.50 per lead for his Canadian med spa client on a live call (<a href="' . $cs . 'sneak-peek-from-our-1-5hr-dwy-session-with-an-agency-owner/">case study</a>).</li>';
	$p['australia']['proof'] = '';
	$p['uae']['proof']       = '';
	return $p;
}

/** Shared proof list: market results first, then our best-known published results. */
function mdm_intl_results( $country ) {
	$cs     = '/case-study/';
	$places = mdm_intl_places();
	$local  = ! empty( $places[ $country ]['proof'] ) ? $places[ $country ]['proof'] : '';
	return '<ul>' . $local . '<li>An e-commerce store reached $2.3M in sales at an 11.6x ROAS (<a href="' . $cs . 'finally-we-built-another-million-dollar-brand-this-2022-ending-with-2/">case study</a>).</li><li>A skincare brand made $115,416 from $26,271 of ad spend in 20 days (<a href="' . $cs . '26271-spent-115416-generated-4-39-roas-this-skincare-brand-crushed-it/">case study</a>).</li></ul><p>Results depend on the offer, the market and the budget. See all <a href="/case-studies/">247 case studies</a>.</p>';
}

/** Build one landing config from the unique parts of a page. */
function mdm_intl_page( $slug, $u ) {
	$places = mdm_intl_places();
	$pl     = $places[ $slug ];
	$cid    = 'country' === $pl['type'] ? $slug : $pl['country'];
	$cn     = $places[ $cid ];
	$steps  = function_exists( 'mdm_new30_steps' ) ? mdm_new30_steps() : array();
	$where  = $pl['name'];

	$related = array();
	if ( 'country' === $pl['type'] ) {
		foreach ( $pl['cities'] as $c ) {
			$related[] = array( $places[ $c ]['path'], 'Video ads in ' . $places[ $c ]['name'] );
		}
	} else {
		$related[] = array( $cn['path'], 'Video ad agency ' . ( 'the UK' === $cn['name'] ? 'UK' : $cn['short'] ) );
		foreach ( $cn['cities'] as $c ) {
			if ( $c !== $slug ) {
				$related[] = array( $places[ $c ]['path'], 'Video ads in ' . $places[ $c ]['name'] );
			}
		}
	}
	$related[] = array( '/international/', 'All countries we serve' );
	$related[] = array( '/ugc-ad-agency/', 'UGC ad agency' );
	$related[] = array( '/video-ad-cost-calculator/', 'Video ad cost calculator' );

	return array(
		'pill'       => $u['pill'],
		'h1'         => $u['h1'],
		'lead'       => $u['lead'],
		'cta'        => 'Get a free video ad plan',
		'answer'     => $u['answer'],
		'facts'      => array_merge(
			$u['facts'],
			array(
				'Prices: published in US dollars, $34.97 per ad video, 10 for $299, 30 for $797, no retainer',
				'Delivery: most videos in 24 to 48 hours, produced remotely and sent online',
				'Proof: <a href="/case-studies/">247 published case studies</a> from real ad accounts',
			)
		),
		'prices_h'   => 'Published prices (USD, no retainer)',
		'stats'      => array( array( '247', 'published case studies' ), array( '24 to 48h', 'typical delivery' ), array( '$34.97', 'per video, in USD' ), array( $u['stat'][0], $u['stat'][1] ) ),
		'tabs'       => array( 'All' ),
		'vlabel'     => 'Video ad',
		'vh2'        => 'Video ads we produced',
		'vsub'       => 'Examples from our portfolio across industries.',
		'cards_h'    => 'Video ads we make for ' . ( 'country' === $pl['type'] ? 'brands in ' . $where : $where . ' businesses' ),
		'cards'      => array(
			array( 'UGC-style video ads', 'Creator-style videos that look native to Reels, TikTok and Shorts.', '/ugc-ad-agency/', 'UGC ad agency' ),
			array( 'AI video ads', 'AI avatars and voice-over when you need many versions fast.', '/ai-video-ads/', 'AI video ads' ),
			array( 'E-commerce video ads', 'Product demos, reviews and offer videos for online stores.', '/ecommerce-video-ads/', 'Ecommerce video ads' ),
			array( 'Lead generation ads', 'Short ads and lead forms for clinics, trades and services.', '/med-spa-video-ads/', 'Med spa video ads' ),
			array( 'Editing of your footage', 'Send phone or camera clips, get finished ads in every size.', '/video-editing-services/', 'Video editing services' ),
			array( 'VSLs and webinar ads', 'Sales videos for coaches, consultants and high-ticket offers.', '/what-is-a-vsl/', 'What is a VSL?' ),
		),
		'body'       => array_merge( $u['body'], array( array( 'Results from our video ads', mdm_intl_results( $cid ) ) ) ),
		'cases'      => array( 'cat' => 'all', 'title' => 'Results from our video ads', 'subtitle' => 'Real ad accounts, dashboards and screen recordings.' ),
		'steps'      => $steps,
		'industries' => true,
		'related'    => $related,
		'faq'        => $u['faq'],
		'src'        => 'intl-' . $slug,
		'form'       => array( 'Get a free video ad plan', 'Tell us about your business, your market in ' . $where . ' and where you advertise, and we will send a short plan: the videos and hooks we would test first.' ),
	);
}

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		$usd = 'Our prices are published in US dollars and are the same in every country: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, with image ads from $14.97 and no retainer. Your bank converts the amount when you pay by card.';
		$remote = 'We produce remotely. Scripts, creators, AI video and editing are handled online, and finished files arrive in a shared folder, so there is no studio visit and no travel cost in your price.';

		// ---------- Hub ----------
		$pages['international'] = array(
			'pill'     => 'Worldwide, USA first',
			'h1'       => array( 'International Video Ad Agency', 'for brands in the UK, Australia, Canada, Germany and the UAE' ),
			'lead'     => 'Million Dollar Media makes UGC-style video ads, AI video ads and short-form ads for brands in the United States and abroad. We produce remotely, deliver most videos in 24 to 48 hours and publish our prices in US dollars, the same in every country.',
			'cta'      => 'Get a free video ad plan',
			'answer'   => array( 'Do you work with businesses outside the United States?', 'Yes. Million Dollar Media is a US video ad agency that also works with brands in the UK, Australia, Canada, Germany and the UAE. We script, produce and edit video ads remotely, deliver most videos in 24 to 48 hours and charge the same published US dollar prices everywhere, from $34.97 per video.' ),
			'facts'    => array(
				'Countries: United States (primary), <a href="/video-ad-agency/uk/">UK</a>, <a href="/video-ad-agency/australia/">Australia</a>, <a href="/video-ad-agency/canada/">Canada</a>, <a href="/video-ad-agency/germany/">Germany</a>, <a href="/video-ad-agency/uae/">UAE</a>',
				'Prices: published in US dollars, $34.97 per ad video, 10 for $299, 30 for $797, no retainer',
				'Delivery: most videos in 24 to 48 hours, produced remotely',
				'International proof: UK skincare brand, German med spa and Canadian car dealership case studies',
			),
			'prices_h' => 'Published prices (USD, no retainer)',
			'stats'    => array( array( '247', 'published case studies' ), array( '24 to 48h', 'typical delivery' ), array( '$34.97', 'per video, in USD' ), array( '6', 'countries we serve' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Video ad',
			'vh2'      => 'Video ads we produced',
			'vsub'     => 'Examples from our portfolio across industries.',
			'cards_h'  => 'Countries we serve',
			'cards'    => array(
				array( 'United Kingdom', 'Video ads for UK brands, with pages for London and Manchester.', '/video-ad-agency/uk/', 'Video ad agency UK' ),
				array( 'Australia', 'Video ads for Australian brands, with pages for Sydney and Melbourne.', '/video-ad-agency/australia/', 'Video ad agency Australia' ),
				array( 'Canada', 'Video ads for Canadian brands, with pages for Toronto and Vancouver.', '/video-ad-agency/canada/', 'Video ad agency Canada' ),
				array( 'Germany', 'Video ads for German brands, with pages for Berlin and Munich.', '/video-ad-agency/germany/', 'Video ad agency Germany' ),
				array( 'United Arab Emirates', 'Video ads for UAE brands, with pages for Dubai and Abu Dhabi.', '/video-ad-agency/uae/', 'Video ad agency UAE' ),
				array( 'United States', 'Our home market and most of our 247 case studies.', '/video-ad-agency/', 'Video ad agency' ),
			),
			'body'     => array(
				array( 'How we work with brands abroad', '<p>' . $remote . ' You fill in one short brief, we write hook-first scripts and send them for approval, then we produce the videos with UGC creators, AI avatars and voice-over, or footage your own team films with our <a href="/shot-list-template/">shot list</a>. Calls are booked in your own time zone, because the booking calendar shows times where you are.</p>' ),
				array( 'Pricing for international clients', '<p>' . $usd . ' Larger programs and ads management are quoted on a free call. Use the <a href="/video-ad-cost-calculator/">video ad cost calculator</a> to estimate a monthly budget.</p>' ),
				array( 'What changes from country to country', '<p>The videos follow the same rules that work everywhere: a hook in the first seconds, captions for silent viewing and one clear offer. What changes is the detail: spelling and phrasing, the local shopping calendar, which platforms people use most and the advertising rules in each market. Each country page below covers those points for that market.</p>' ),
				array( 'Results from our video ads', mdm_intl_results( '' ) . '<p>International results: <a href="/case-study/118k-in-our-first-month-scaling-this-uk-skincare-brand/">UK skincare brand</a>, <a href="/case-study/german-medspa-client-wins-again-verified-leads-at-just-4-95-cpl/">German med spa</a> and <a href="/case-study/how-did-we-deliver-89-qualified-leads-for-this-canada-based-car/">Canadian car dealership</a>.</p>' ),
			),
			'cases'    => array( 'cat' => 'all', 'title' => 'Results from our video ads', 'subtitle' => 'Real ad accounts, dashboards and screen recordings.' ),
			'steps'    => function_exists( 'mdm_new30_steps' ) ? mdm_new30_steps() : array(),
			'industries' => true,
			'related'  => array( array( '/video-ad-agency/', 'Video ad agency' ), array( '/ugc-ad-agency/', 'UGC ad agency' ), array( '/how-much-do-video-ads-cost/', 'How much video ads cost' ), array( '/video-ad-cost-calculator/', 'Video ad cost calculator' ) ),
			'faq'      => array(
				array( 'Which countries does Million Dollar Media work in?', 'Our main market is the United States, and we also work with brands in the UK, Australia, Canada, Germany and the United Arab Emirates. Because we produce remotely, the process is the same in every country: a short brief, scripts for approval, production and editing, then finished files in a shared folder.' ),
				array( 'Do you charge in local currency?', 'No. Our prices are published in US dollars and are the same in every country: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, with no retainer. When you pay by card, your bank converts the amount into your own currency at its rate.' ),
				array( 'Do you have offices outside the United States?', 'No. We do not have offices in these countries, and we do not need one to make your ads. Scripts, creators, AI video and editing are all handled online, and the team works with you by email, chat and video call booked in your time zone.' ),
				array( 'Can you run the ads in my country as well?', 'Yes. Besides making the videos, we can run Facebook, Instagram, TikTok and YouTube ads targeted to your country, region or city, so the team making the videos can see which ones bring leads and sales and make more like them.' ),
				array( 'How fast can you deliver to an international client?', 'Most videos are delivered 24 to 48 hours after the brief is approved, the same as for US clients. Time zones mainly affect when you receive files and messages, and we plan delivery so new videos arrive at the start of your working day where possible.' ),
			),
			'src'      => 'intl-hub',
			'form'     => array( 'Get a free video ad plan', 'Tell us about your business and the countries you sell in, and we will send a short plan: the videos and hooks we would test first.' ),
		);

		// ---------- United Kingdom ----------
		$pages['uk'] = mdm_intl_page(
			'uk',
			array(
				'pill'   => 'United Kingdom',
				'h1'     => array( 'Video Ad Agency UK', 'UGC and short-form video ads for UK brands' ),
				'lead'   => 'Million Dollar Media makes UGC-style video ads, AI video ads and short-form ads for brands across the UK, from London to Manchester, Birmingham, Leeds, Glasgow and Edinburgh. We script, produce and edit remotely and deliver most videos in 24 to 48 hours.',
				'answer' => array( 'Is there a video ad agency that works with UK brands at a fixed price?', 'Yes. Million Dollar Media works with UK brands and publishes its prices: $34.97 per ad video, 10 videos for $299 and 30 for $797, with no retainer. We make UGC-style, AI and short-form video ads remotely and deliver most videos in 24 to 48 hours. One UK skincare brand reached 118K in sales in its first month with us at a 4.7x ROAS.' ),
				'facts'  => array( 'Market: brands across England, Scotland, Wales and Northern Ireland', 'UK result: a skincare brand at 4.7x ROAS in its first month (<a href="/case-study/118k-in-our-first-month-scaling-this-uk-skincare-brand/">case study</a>)' ),
				'stat'   => array( '4.7x', 'ROAS for a UK skincare brand' ),
				'body'   => array(
					array( 'Video ads for UK brands', '<p>UK shoppers are quick to spot an ad that feels American. We write scripts in the tone of the market, keep offers clear about delivery and returns, and avoid hype that UK audiences distrust. The format that works best is the same one we use everywhere: a person talking to camera, a real product or result, captions for silent viewing and one clear call to action, cut into several hook versions for testing.</p><p>We work with brands across England, Scotland, Wales and Northern Ireland. See our city pages for <a href="/video-ad-agency/uk/london/">London</a> and <a href="/video-ad-agency/uk/manchester/">Manchester</a>.</p>' ),
					array( 'UK advertising rules we plan for', '<p>Ads in the UK fall under the CAP Code, enforced by the Advertising Standards Authority (ASA). In practice that means claims must be backed by evidence, prices must be clear, and creator content paid for by a brand must be labeled as an ad. Health, beauty and finance ads need extra care with claims. We write scripts with this in mind, and you approve every claim before a video is made.</p>' ),
					array( 'The UK shopping calendar', '<p>Plan new creatives before the big UK moments: Black Friday and Cyber Monday, Christmas and Boxing Day, January sales, Valentine\'s Day, Mother\'s Day in March and the summer holidays. We batch videos for these dates so they are approved and live before costs rise.</p>' ),
					array( 'Pricing for UK brands', '<p>' . $usd . ' See <a href="/how-much-do-video-ads-cost/">how much video ads cost</a> for the full breakdown.</p>' ),
				),
				'faq'    => array(
					array( 'Do you work with UK businesses?', 'Yes. We make video ads for brands across England, Scotland, Wales and Northern Ireland. Everything is handled remotely: a short brief, scripts for your approval, production with creators, AI video or your own footage, and finished files in a shared folder.' ),
					array( 'How much does a video ad cost for a UK brand?', 'Our prices are published in US dollars and are the same as for US clients: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, with no retainer. Your bank converts the amount into pounds when you pay by card.' ),
					array( 'Do your scripts follow UK advertising rules?', 'We write scripts with the CAP Code in mind: claims you can back up, clear prices and paid creator content labeled as an ad. You approve every script before production, so you can check claims with your own compliance team for regulated products.' ),
					array( 'Have you worked with UK brands before?', 'Yes. One UK skincare brand reached 118K in sales in its first month with us at a 4.7x ROAS, and the proof is published in our case study. Our other 246 case studies cover e-commerce and lead generation brands, mostly in the United States.' ),
					array( 'Can you run our ads in the UK too?', 'Yes. We can run Facebook, Instagram, TikTok and YouTube ads targeted to the whole UK or to specific regions and cities, and use the results to decide which videos to make next.' ),
				),
			)
		);

		$pages['london'] = mdm_intl_page(
			'london',
			array(
				'pill'   => 'London, UK',
				'h1'     => array( 'Video Ads for London Businesses', 'UGC, AI and short-form video ads' ),
				'lead'   => 'Million Dollar Media makes video ads for London brands and service businesses: UGC-style ads, AI video ads, product demos and short-form social videos, produced remotely and delivered in 24 to 48 hours for most videos.',
				'answer' => array( 'How can a London business get video ads made quickly?', 'A London business can get video ads made remotely, without a studio shoot. Million Dollar Media writes the scripts, produces the videos with UGC creators, AI video or your own footage, and delivers most videos in 24 to 48 hours, from $34.97 per video with no retainer.' ),
				'facts'  => array( 'Area: Greater London, from the City and Canary Wharf to every borough', 'Best fit: e-commerce brands, clinics and aesthetics, coaches and service businesses' ),
				'stat'   => array( 'GMT', 'calls booked in London time' ),
				'body'   => array(
					array( 'Why London businesses use creator-style video ads', '<p>London is one of the most crowded ad markets in Europe, and cost per click rises with it. Polished brand films are easy to scroll past; videos that look like a customer talking to camera hold attention for longer and cost less to test. We make several hook versions of each video so you can find the one that works for London buyers before you spend more.</p>' ),
					array( 'Targeting London without wasting budget', '<p>For local services such as clinics, salons and trades, we can run ads only in the boroughs and postcodes you serve, so a clinic in Chelsea is not paying for clicks from Croydon. For e-commerce brands based in London we usually test the whole UK first, then scale the regions that buy.</p>' ),
					array( 'How we work with London clients', '<p>' . $remote . ' Calls are booked in London time. If your team wants to appear in the ads, we send a <a href="/shot-list-template/">shot list</a> so you can film on a phone at your premises and our editors turn the clips into finished ads.</p>' ),
				),
				'faq'    => array(
					array( 'Do you have an office in London?', 'No. We do not have a London office. We work with London businesses remotely: scripts, creators, AI video and editing are handled online, and calls are booked in London time. That keeps studio and travel costs out of your price.' ),
					array( 'How much do video ads cost for a London business?', 'The same as everywhere: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, priced in US dollars with no retainer. Your bank converts the amount into pounds when you pay.' ),
					array( 'Can the ads show only in my part of London?', 'Yes. Meta and TikTok ads can be limited to the boroughs or postcodes you serve, which matters for clinics, salons and trades that cannot take customers from across the city.' ),
					array( 'Can my own team appear in the videos?', 'Yes. We send a shot list so your team can film on a phone at your shop, clinic or office. Our editors then add hooks, captions, music and motion graphics and deliver the videos in every size.' ),
					array( 'How fast is delivery to London?', 'Most videos are delivered 24 to 48 hours after the brief is approved. Files arrive in a shared folder, so there is no shipping and no difference from a local agency in how you receive them.' ),
				),
			)
		);

		$pages['manchester'] = mdm_intl_page(
			'manchester',
			array(
				'pill'   => 'Manchester, UK',
				'h1'     => array( 'Video Ads for Manchester Businesses', 'UGC and short-form video ads for brands in the North West' ),
				'lead'   => 'Million Dollar Media makes video ads for Manchester and North West brands: UGC-style ads, AI video ads, product demos and short-form social videos, produced remotely and delivered in 24 to 48 hours for most videos.',
				'answer' => array( 'Where can a Manchester brand get video ads without a big production budget?', 'Manchester brands can work with Million Dollar Media remotely. We write the scripts, produce UGC-style and AI video ads and edit your own footage, from $34.97 per video with no retainer, and deliver most videos in 24 to 48 hours.' ),
				'facts'  => array( 'Area: Greater Manchester and the North West, including Salford, Stockport, Bolton and Liverpool', 'Best fit: e-commerce and fashion brands, clinics, gyms and local services' ),
				'stat'   => array( 'GMT', 'calls booked in UK time' ),
				'body'   => array(
					array( 'Video ads for Manchester e-commerce brands', '<p>Manchester is home to some of the UK\'s best-known online retailers, so local shoppers see a lot of fast, creator-led ads. To stand out, a video has to earn attention in the first seconds: a strong hook, the product in use, captions and one clear offer. We make several hook versions of each ad so you can test them against each other and keep the winners.</p>' ),
					array( 'Local services across Greater Manchester', '<p>For clinics, gyms, salons and trades we keep the targeting tight to the towns you serve, from Salford and Stockport to Bolton and Wigan, so the budget reaches people who can become customers. Short testimonial videos from real customers work especially well for local services. See <a href="/testimonial-video-ads/">testimonial video ads</a>.</p>' ),
					array( 'How we work with Manchester clients', '<p>' . $remote . ' Calls are booked in UK time, and your team can appear in the ads by filming on a phone with our <a href="/shot-list-template/">shot list</a>.</p>' ),
				),
				'faq'    => array(
					array( 'Do you work with businesses in Manchester?', 'Yes. We make video ads for brands and local businesses across Greater Manchester and the North West. The work is remote: brief, scripts for approval, production and editing, with finished files sent to a shared folder.' ),
					array( 'How much do video ads cost in Manchester?', 'Our published prices are the same everywhere: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, in US dollars with no retainer.' ),
					array( 'Can you make ads for fashion and e-commerce brands?', 'Yes. Product demos, try-on style videos, reviews and offer ads for online stores are a large part of our work. See our ecommerce video ads page and the e-commerce case studies for results.' ),
					array( 'Can ads be limited to Greater Manchester?', 'Yes. For local services, ads can be limited to the towns or postcodes you serve. For online brands we usually start UK-wide and then focus on the regions that buy.' ),
					array( 'Do you film on location in Manchester?', 'No. We produce remotely with UGC creators, AI video or footage your team films with our shot list. That keeps the price at $34.97 per video and delivery at 24 to 48 hours for most videos.' ),
				),
			)
		);

		// ---------- Australia ----------
		$pages['australia'] = mdm_intl_page(
			'australia',
			array(
				'pill'   => 'Australia',
				'h1'     => array( 'Video Ad Agency Australia', 'UGC and short-form video ads for Australian brands' ),
				'lead'   => 'Million Dollar Media makes UGC-style video ads, AI video ads and short-form ads for Australian brands, from Sydney and Melbourne to Brisbane, Perth and Adelaide. We produce remotely and deliver most videos in 24 to 48 hours.',
				'answer' => array( 'Can an Australian brand use an overseas video ad agency?', 'Yes. Million Dollar Media works with Australian brands remotely: we write the scripts, produce UGC-style and AI video ads and edit your footage, and deliver most videos in 24 to 48 hours. Prices are published in US dollars, from $34.97 per video with no retainer.' ),
				'facts'  => array( 'Market: brands in New South Wales, Victoria, Queensland, Western Australia, South Australia and beyond', 'Time zones: files are ready when your working day starts in AEST or AWST' ),
				'stat'   => array( 'AEST', 'calls booked in your time zone' ),
				'body'   => array(
					array( 'Video ads for Australian brands', '<p>Australian audiences respond to plain talk and humor more than hard selling. We write scripts that sound natural to Australians, show the product or result early, and keep the call to action simple. Each video comes in several hook versions so your ad account can find the winner quickly.</p><p>See our city pages for <a href="/video-ad-agency/australia/sydney/">Sydney</a> and <a href="/video-ad-agency/australia/melbourne/">Melbourne</a>.</p>' ),
					array( 'Australian advertising rules we plan for', '<p>Ads in Australia must follow the Australian Consumer Law, which the ACCC enforces, and the industry codes of Ad Standards. Health products and cosmetic treatments have extra rules from the TGA and AHPRA, for example on testimonials. We write scripts with these limits in mind, and you approve every claim before production.</p>' ),
					array( 'The Australian shopping calendar', '<p>Key moments for new creatives: end of financial year sales in June, Click Frenzy, Black Friday and Cyber Monday, Christmas and Boxing Day, and Mother\'s Day and Father\'s Day, which fall on different dates than in the US. Seasons are reversed too, so summer products sell in December.</p>' ),
					array( 'Pricing for Australian brands', '<p>' . $usd . '</p>' ),
				),
				'faq'    => array(
					array( 'Do you work with Australian businesses?', 'Yes. We make video ads for brands across Australia, from Sydney and Melbourne to Brisbane, Perth and Adelaide. The work is remote, so the process is the same as for our US clients.' ),
					array( 'How do time zones work with an overseas agency?', 'Our team works while Australia sleeps, which means videos briefed during your day are often ready the next morning. Calls are booked in your own time zone, because the booking calendar shows times where you are.' ),
					array( 'How much do video ads cost for Australian brands?', 'Prices are published in US dollars: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, with no retainer. Your bank converts the amount into Australian dollars when you pay by card.' ),
					array( 'Can you make ads for health and beauty products in Australia?', 'Yes, with care. Therapeutic goods and cosmetic treatments have strict advertising rules in Australia, including limits on testimonials. You approve every script, and for regulated products we recommend a final check by your compliance adviser.' ),
					array( 'Can you run the ads in Australia too?', 'Yes. We can run Facebook, Instagram, TikTok and YouTube ads targeted to all of Australia or to specific states and cities, then use the results to plan the next videos.' ),
				),
			)
		);

		$pages['sydney'] = mdm_intl_page(
			'sydney',
			array(
				'pill'   => 'Sydney, NSW',
				'h1'     => array( 'Video Ads for Sydney Businesses', 'UGC, AI and short-form video ads' ),
				'lead'   => 'Million Dollar Media makes video ads for Sydney brands and service businesses: UGC-style ads, AI video ads, product demos and short-form social videos, produced remotely and delivered in 24 to 48 hours for most videos.',
				'answer' => array( 'How can a Sydney business get video ads made without a studio shoot?', 'Sydney businesses can have video ads made remotely. Million Dollar Media writes the scripts, produces the videos with UGC creators, AI video or footage your team films on a phone, and delivers most videos in 24 to 48 hours, from $34.97 per video with no retainer.' ),
				'facts'  => array( 'Area: Greater Sydney, from the CBD and Eastern Suburbs to Parramatta, the North Shore and the Northern Beaches', 'Best fit: e-commerce brands, clinics and aesthetics, real estate and local services' ),
				'stat'   => array( 'AEST', 'calls booked in Sydney time' ),
				'body'   => array(
					array( 'Why Sydney businesses use creator-style video ads', '<p>Sydney is Australia\'s biggest and most expensive ad market. Creator-style videos, a real person talking to camera with captions and one clear offer, tend to hold attention longer and cost less to test than polished brand films. We make several hook versions of each video so you find what works for Sydney buyers before you scale.</p>' ),
					array( 'Targeting the parts of Sydney you serve', '<p>Greater Sydney is spread out, so a clinic in Bondi and a trade business in Parramatta need very different targeting. We can run ads only in the suburbs and postcodes you serve. For real estate, short listing and agent videos work well; see <a href="/real-estate-video-marketing/">real estate video marketing</a>.</p>' ),
					array( 'How we work with Sydney clients', '<p>' . $remote . ' Because our team works while Sydney sleeps, videos briefed during your day are often ready the next morning.</p>' ),
				),
				'faq'    => array(
					array( 'Do you have a Sydney office?', 'No. We work with Sydney businesses remotely. Scripts, creators, AI video and editing are handled online, calls are booked in Sydney time, and finished files arrive in a shared folder.' ),
					array( 'How much do video ads cost for a Sydney business?', 'Our published prices are $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, in US dollars with no retainer. Your bank converts the amount when you pay by card.' ),
					array( 'Can ads be limited to my suburbs?', 'Yes. Ads can be limited to the suburbs or postcodes you serve, which matters for clinics, salons, trades and real estate agents who only work in part of Sydney.' ),
					array( 'Do you make real estate videos for Sydney agents?', 'Yes. We turn your listing footage and photos into short listing videos, just-sold videos and agent introduction videos, and we can run the ads that bring buyer and seller leads.' ),
					array( 'How fast is delivery?', 'Most videos are delivered 24 to 48 hours after the brief is approved. With the time difference, many Sydney clients receive videos at the start of their next working day.' ),
				),
			)
		);

		$pages['melbourne'] = mdm_intl_page(
			'melbourne',
			array(
				'pill'   => 'Melbourne, VIC',
				'h1'     => array( 'Video Ads for Melbourne Businesses', 'UGC and short-form video ads for Victorian brands' ),
				'lead'   => 'Million Dollar Media makes video ads for Melbourne and Victorian brands: UGC-style ads, AI video ads, product demos and short-form social videos, produced remotely and delivered in 24 to 48 hours for most videos.',
				'answer' => array( 'Where can a Melbourne brand get UGC-style video ads?', 'Melbourne brands can work with Million Dollar Media remotely. We write hook-first scripts, produce UGC-style and AI video ads and edit your own footage, from $34.97 per video with no retainer, with most videos delivered in 24 to 48 hours.' ),
				'facts'  => array( 'Area: Greater Melbourne and regional Victoria, including Geelong and Ballarat', 'Best fit: fashion, food and e-commerce brands, clinics and local services' ),
				'stat'   => array( 'AEST', 'calls booked in Melbourne time' ),
				'body'   => array(
					array( 'Video ads for Melbourne fashion, food and e-commerce brands', '<p>Melbourne has a strong scene of independent fashion, coffee, food and lifestyle brands selling online. These brands win with videos that show the product in real use: try-ons, unboxings, behind-the-scenes and honest reviews. We produce those formats with creators or your own footage and cut each one into several hooks for testing.</p>' ),
					array( 'Local services across Victoria', '<p>For clinics, gyms, salons and trades, we keep targeting to the suburbs and towns you serve, from the inner city to the outer suburbs and regional centers such as Geelong. Short testimonial videos from real customers work well for local services; see <a href="/testimonial-video-ads/">testimonial video ads</a>.</p>' ),
					array( 'How we work with Melbourne clients', '<p>' . $remote . ' Calls are booked in Melbourne time, and videos briefed during your day are often ready the next morning.</p>' ),
				),
				'faq'    => array(
					array( 'Do you work with Melbourne businesses?', 'Yes. We make video ads for brands and local businesses across Melbourne and Victoria, working remotely from brief to finished files.' ),
					array( 'How much do video ads cost in Melbourne?', 'The same published prices as everywhere: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, in US dollars with no retainer.' ),
					array( 'Can you make ads for fashion and food brands?', 'Yes. Try-on, unboxing, review and recipe-style videos for online stores are a large part of our work. See our ecommerce video ads page and e-commerce case studies.' ),
					array( 'Do you film on location in Melbourne?', 'No. We produce remotely with UGC creators, AI video or footage your team films with our shot list. That keeps prices published and delivery fast.' ),
					array( 'Can you run the ads in Victoria only?', 'Yes. Ads can be limited to Victoria, to Melbourne or to specific suburbs and postcodes, depending on where your customers are.' ),
				),
			)
		);

		// ---------- Canada ----------
		$pages['canada'] = mdm_intl_page(
			'canada',
			array(
				'pill'   => 'Canada',
				'h1'     => array( 'Video Ad Agency Canada', 'UGC and short-form video ads for Canadian brands' ),
				'lead'   => 'Million Dollar Media makes UGC-style video ads, AI video ads and short-form ads for Canadian brands, from Toronto and Vancouver to Calgary, Ottawa and Montreal. We produce remotely, work in North American time zones and deliver most videos in 24 to 48 hours.',
				'answer' => array( 'Is there a video ad agency with results for Canadian businesses?', 'Yes. Million Dollar Media makes video ads for Canadian brands and has published Canadian results, including 89 qualified leads in 7 days for a Canada-based car dealership. We produce remotely, deliver most videos in 24 to 48 hours and publish our prices in US dollars, from $34.97 per video.' ),
				'facts'  => array( 'Market: brands in every province, including Ontario, British Columbia, Alberta and Quebec', 'Canadian results: 89 leads in 7 days for a car dealership (<a href="/case-study/how-did-we-deliver-89-qualified-leads-for-this-canada-based-car/">case study</a>)' ),
				'stat'   => array( '89', 'leads in 7 days, Canadian dealership' ),
				'body'   => array(
					array( 'Video ads for Canadian brands', '<p>Canadian buyers see a lot of US advertising, so ads that speak to them directly, with Canadian pricing, shipping and spelling where it matters, stand out. We keep the format that works everywhere: a hook in the first seconds, a real person or product, captions and one clear offer, in several versions for testing.</p><p>See our city pages for <a href="/video-ad-agency/canada/toronto/">Toronto</a> and <a href="/video-ad-agency/canada/vancouver/">Vancouver</a>.</p>' ),
					array( 'Canadian advertising rules we plan for', '<p>Ads in Canada must not be misleading under the Competition Act, and the industry follows the Canadian Code of Advertising Standards. In Quebec, the Charter of the French Language requires French in commercial advertising, so Quebec campaigns need French versions. Health products have extra rules from Health Canada. You approve every script before production.</p>' ),
					array( 'The Canadian shopping calendar', '<p>Plan new creatives for Black Friday and Cyber Monday, Boxing Day, which is one of the biggest sales days in Canada, back to school, Canadian Thanksgiving in October and the spring home and garden season.</p>' ),
					array( 'Pricing for Canadian brands', '<p>' . $usd . '</p>' ),
				),
				'faq'    => array(
					array( 'Do you work with Canadian businesses?', 'Yes. We make video ads for Canadian brands and local businesses, and we have published Canadian results, including a car dealership that got 89 qualified leads in 7 days. Everything is handled remotely in North American time zones.' ),
					array( 'How much do video ads cost for Canadian brands?', 'Prices are published in US dollars: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, with no retainer. Your bank converts the amount into Canadian dollars when you pay by card.' ),
					array( 'Can you make French ads for Quebec?', 'Tell us on the call if you need French versions. Quebec law requires French in commercial advertising, so we plan Quebec campaigns with French scripts, captions or voice-over and confirm what we can deliver for your project before we start.' ),
					array( 'Have you worked with Canadian clients before?', 'Yes. Our published case studies include a Canada-based car dealership with 89 qualified leads in 7 days and, from our agency program, a Canadian med spa client with 2,064 registrations at $0.50 per lead.' ),
					array( 'Can you run the ads in Canada too?', 'Yes. We can run Facebook, Instagram, TikTok and YouTube ads targeted to all of Canada or to specific provinces and cities.' ),
				),
			)
		);

		$pages['toronto'] = mdm_intl_page(
			'toronto',
			array(
				'pill'   => 'Toronto, ON',
				'h1'     => array( 'Video Ads for Toronto Businesses', 'UGC, AI and short-form video ads for the GTA' ),
				'lead'   => 'Million Dollar Media makes video ads for Toronto and GTA businesses: UGC-style ads, AI video ads, product demos and short-form social videos, produced remotely in Eastern Time and delivered in 24 to 48 hours for most videos.',
				'answer' => array( 'How can a Toronto business get video ads made fast?', 'Toronto businesses can have video ads made remotely by Million Dollar Media. We write the scripts, produce the videos with UGC creators, AI video or your own footage, and deliver most videos in 24 to 48 hours, from $34.97 per video with no retainer.' ),
				'facts'  => array( 'Area: the Greater Toronto Area, including Mississauga, Brampton, Vaughan, Markham and Oakville', 'Time zone: Eastern Time, the same as New York' ),
				'stat'   => array( 'ET', 'same time zone as our US East Coast clients' ),
				'body'   => array(
					array( 'Why Toronto businesses use creator-style video ads', '<p>The GTA is Canada\'s largest and most diverse market, with buyers who see a constant stream of ads. Videos that feel native to the feed, a real person, a real product, captions and one offer, hold attention better than polished brand films. We make several hook versions of each video so you can test which message works for which audience.</p>' ),
					array( 'Targeting the GTA', '<p>For local services we keep the ads to the cities and postal codes you serve, from downtown Toronto to Mississauga, Brampton and Markham. Car dealerships, clinics and home services do well with short offer videos and lead forms; one Canada-based dealership got 89 qualified leads in 7 days with our system (<a href="/case-study/how-did-we-deliver-89-qualified-leads-for-this-canada-based-car/">case study</a>).</p>' ),
					array( 'How we work with Toronto clients', '<p>' . $remote . ' Toronto is on Eastern Time, the same as our US East Coast clients, so calls and reviews fit easily into your working day.</p>' ),
				),
				'faq'    => array(
					array( 'Do you have a Toronto office?', 'No. We work with Toronto and GTA businesses remotely. Calls are booked in Eastern Time, scripts and videos are reviewed online, and finished files arrive in a shared folder.' ),
					array( 'How much do video ads cost in Toronto?', 'Our published prices are $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, in US dollars with no retainer.' ),
					array( 'Can ads be limited to the GTA?', 'Yes. Ads can be limited to Toronto, to specific GTA cities or to postal codes, which suits clinics, dealerships and home services that only serve part of the region.' ),
					array( 'Do you have results in Canada?', 'Yes. A Canada-based car dealership got 89 qualified leads in 7 days, and the case study is published on our site along with our other 246 case studies.' ),
					array( 'How fast is delivery to Toronto?', 'Most videos are delivered 24 to 48 hours after the brief is approved, the same as for our US clients in the same time zone.' ),
				),
			)
		);

		$pages['vancouver'] = mdm_intl_page(
			'vancouver',
			array(
				'pill'   => 'Vancouver, BC',
				'h1'     => array( 'Video Ads for Vancouver Businesses', 'UGC and short-form video ads for British Columbia brands' ),
				'lead'   => 'Million Dollar Media makes video ads for Vancouver and BC brands: UGC-style ads, AI video ads, product demos and short-form social videos, produced remotely in Pacific Time and delivered in 24 to 48 hours for most videos.',
				'answer' => array( 'Where can a Vancouver brand get UGC-style video ads?', 'Vancouver brands can work with Million Dollar Media remotely. We write hook-first scripts, produce UGC-style and AI video ads and edit your own footage, from $34.97 per video with no retainer, with most videos delivered in 24 to 48 hours.' ),
				'facts'  => array( 'Area: Metro Vancouver, including Burnaby, Surrey, Richmond and North Vancouver, plus the rest of BC', 'Time zone: Pacific Time, the same as Los Angeles' ),
				'stat'   => array( 'PT', 'same time zone as Los Angeles' ),
				'body'   => array(
					array( 'Video ads for Vancouver lifestyle and e-commerce brands', '<p>Vancouver is known for outdoor, wellness, apparel and health brands that sell online across North America. Those brands win with videos that show the product in real use, honest reviews and creator content that fits the lifestyle. We produce those formats and cut each video into several hooks so your ad account can find the winner.</p>' ),
					array( 'Local services across Metro Vancouver', '<p>For clinics, real estate and home services, we limit ads to the cities and postal codes you serve, from Burnaby and Richmond to Surrey and the North Shore. Short testimonial and offer videos with a lead form work well for local services; see <a href="/med-spa-video-ads/">med spa video ads</a> for a clinic example.</p>' ),
					array( 'How we work with Vancouver clients', '<p>' . $remote . ' Vancouver is on Pacific Time, the same as our Los Angeles clients, so calls fit easily into your day.</p>' ),
				),
				'faq'    => array(
					array( 'Do you work with businesses in Vancouver?', 'Yes. We make video ads for brands and local businesses across Metro Vancouver and British Columbia, working remotely in Pacific Time.' ),
					array( 'How much do video ads cost in Vancouver?', 'The same published prices as everywhere: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, in US dollars with no retainer.' ),
					array( 'Can you make ads for wellness and outdoor brands?', 'Yes. Product demos, reviews, routine videos and creator-style ads for health, wellness, apparel and outdoor products are a large part of our e-commerce work.' ),
					array( 'Do you film on location in Vancouver?', 'No. We produce remotely with UGC creators, AI video or footage your team films with our shot list, which keeps prices published and delivery fast.' ),
					array( 'Can you also sell into the US from Vancouver?', 'Yes. Many BC brands sell across North America. We can make one set of videos and run them to both Canadian and US audiences, then adjust offers and shipping messages per market.' ),
				),
			)
		);

		// ---------- Germany ----------
		$pages['germany'] = mdm_intl_page(
			'germany',
			array(
				'pill'   => 'Germany',
				'h1'     => array( 'Video Ad Agency Germany', 'UGC and short-form video ads for German brands' ),
				'lead'   => 'Million Dollar Media makes UGC-style video ads, AI video ads and short-form ads for brands in Germany, from Berlin and Munich to Hamburg, Frankfurt and Cologne. We produce remotely and deliver most videos in 24 to 48 hours.',
				'answer' => array( 'Does Million Dollar Media work with companies in Germany?', 'Yes. Million Dollar Media makes video ads for brands in Germany and has published German results, including a med spa that got 46 verified leads in one day from cold traffic. We produce remotely, deliver most videos in 24 to 48 hours and publish our prices in US dollars, from $34.97 per video.' ),
				'facts'  => array( 'Market: brands across Germany, and German-speaking campaigns for Austria and Switzerland on request', 'German result: a med spa with 46 verified leads in one day (<a href="/case-study/german-medspa-client-wins-again-verified-leads-at-just-4-95-cpl/">case study</a>)' ),
				'stat'   => array( '46', 'verified leads in one day, German med spa' ),
				'body'   => array(
					array( 'Video ads for German brands', '<p>German buyers want facts before they buy: what the product does, what it costs and what others say about it. Hype works poorly. We write scripts that lead with a clear benefit and proof, show the product or result early and end with one simple call to action. Each video comes in several hook versions for testing.</p><p>Tell us on the call whether you need German-language versions, English versions or both, and we confirm what we can deliver for your project before we start. See our city pages for <a href="/video-ad-agency/germany/berlin/">Berlin</a> and <a href="/video-ad-agency/germany/munich/">Munich</a>.</p>' ),
					array( 'German advertising rules we plan for', '<p>Advertising in Germany falls under the Act against Unfair Competition (UWG): claims must not mislead, and paid creator content must be clearly marked as advertising. Health and treatment ads have extra limits under the Heilmittelwerbegesetz (HWG), and lead forms must follow the GDPR. We write scripts with these limits in mind, and you approve every claim before production.</p>' ),
					array( 'Lead generation in Germany', '<p>Our German med spa client used lead forms with phone verification, so only people with a real, verified number could submit. The result was 46 verified leads in one day from cold traffic on £224 of ad spend. The same approach works for clinics, coaches and service businesses that are tired of fake leads.</p>' ),
					array( 'Pricing for German brands', '<p>' . $usd . '</p>' ),
				),
				'faq'    => array(
					array( 'Do you work with businesses in Germany?', 'Yes. We make video ads for brands across Germany, working remotely from brief to finished files. Our published German case study is a med spa that got 46 verified leads in one day from cold traffic.' ),
					array( 'Can you make video ads in German?', 'Tell us on the call if you need German-language versions. We plan German scripts, captions or voice-over for the campaign and confirm what we can deliver for your project before production starts.' ),
					array( 'How much do video ads cost for German brands?', 'Prices are published in US dollars: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, with no retainer. Your bank converts the amount into euros when you pay by card.' ),
					array( 'Do your ads follow German advertising rules?', 'We write scripts with the UWG, the labeling rules for paid creator content and, for health offers, the HWG in mind. You approve every script, and for regulated offers we recommend a final check by your own legal adviser.' ),
					array( 'Can you run the ads in Germany too?', 'Yes. We can run Facebook, Instagram, TikTok and YouTube ads targeted to Germany or to specific states and cities, with lead forms set up to collect only the data you need.' ),
				),
			)
		);

		$pages['berlin'] = mdm_intl_page(
			'berlin',
			array(
				'pill'   => 'Berlin, Germany',
				'h1'     => array( 'Video Ads for Berlin Businesses', 'UGC, AI and short-form video ads for startups and brands' ),
				'lead'   => 'Million Dollar Media makes video ads for Berlin startups, brands and service businesses: UGC-style ads, AI video ads, product demos and short-form social videos, produced remotely and delivered in 24 to 48 hours for most videos.',
				'answer' => array( 'How can a Berlin startup get video ads without hiring a production team?', 'Berlin startups can work with Million Dollar Media remotely. We write hook-first scripts, produce UGC-style and AI video ads and edit your own footage, from $34.97 per video with no retainer, and deliver most videos in 24 to 48 hours.' ),
				'facts'  => array( 'Area: Berlin and Brandenburg, including Potsdam', 'Best fit: startups and SaaS, e-commerce brands, clinics and local services' ),
				'stat'   => array( 'CET', 'calls booked in Berlin time' ),
				'body'   => array(
					array( 'Video ads for Berlin startups and SaaS', '<p>Berlin is Germany\'s startup capital, and many young companies need a steady flow of new ad creatives without hiring an in-house team. We make product demos, explainer-style ads and founder-to-camera videos that show what the product does in the first seconds. See <a href="/saas/">SaaS video ads</a> for the formats that bring sign-ups and demos.</p>' ),
					array( 'Many versions, fast', '<p>Startups learn by testing. We cut each video into several hooks and lengths so you can test messages against each other, and AI video lets us make new versions quickly when you change pricing, features or audience. See <a href="/ai-video-ads/">AI video ads</a>.</p>' ),
					array( 'How we work with Berlin clients', '<p>' . $remote . ' Calls are booked in Berlin time. Tell us whether you need German, English or both, since many Berlin startups sell in English across Europe.</p>' ),
				),
				'faq'    => array(
					array( 'Do you have an office in Berlin?', 'No. We work with Berlin businesses remotely. Scripts, creators, AI video and editing are handled online, calls are booked in Berlin time and finished files arrive in a shared folder.' ),
					array( 'How much do video ads cost in Berlin?', 'Our published prices are $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, in US dollars with no retainer.' ),
					array( 'Can you make ads for SaaS and apps?', 'Yes. Product demos, screen recordings with voice-over, founder videos and explainer-style ads are common for our SaaS clients, and we make several hooks for each one.' ),
					array( 'Can the ads be in English for a European audience?', 'Yes. Many Berlin startups advertise in English across Europe. We can make English versions, German versions or both, depending on your market; tell us on the call.' ),
					array( 'How fast is delivery?', 'Most videos are delivered 24 to 48 hours after the brief is approved, with revision rounds included.' ),
				),
			)
		);

		$pages['munich'] = mdm_intl_page(
			'munich',
			array(
				'pill'   => 'Munich, Bavaria',
				'h1'     => array( 'Video Ads for Munich Businesses', 'UGC and short-form video ads for Bavarian brands' ),
				'lead'   => 'Million Dollar Media makes video ads for Munich and Bavarian brands: UGC-style ads, AI video ads, product demos and short-form social videos, produced remotely and delivered in 24 to 48 hours for most videos.',
				'answer' => array( 'Where can a Munich company get video ads at a published price?', 'Munich companies can work with Million Dollar Media remotely. Our prices are published: $34.97 per ad video, 10 for $299 and 30 for $797, with no retainer. We write the scripts, produce UGC-style and AI video ads and deliver most videos in 24 to 48 hours.' ),
				'facts'  => array( 'Area: Munich and Bavaria, including Augsburg, Nuremberg and Ingolstadt', 'Best fit: premium e-commerce brands, clinics and aesthetics, B2B and local services' ),
				'stat'   => array( 'CET', 'calls booked in Munich time' ),
				'body'   => array(
					array( 'Video ads for premium Munich brands', '<p>Munich buyers expect quality, and ads for premium products need to show it without looking like a cheap promo. We combine creator-style videos with clean product footage and motion graphics, keep claims factual and let the product carry the ad. Each video comes in several hook versions for testing.</p>' ),
					array( 'Clinics and aesthetics in Munich', '<p>Clinics and aesthetic practices need leads from people who actually book. Our German med spa client used lead forms with phone verification and got 46 verified leads in one day (<a href="/case-study/german-medspa-client-wins-again-verified-leads-at-just-4-95-cpl/">case study</a>). Treatment ads in Germany must respect the HWG, so we keep scripts factual and you approve every claim.</p>' ),
					array( 'How we work with Munich clients', '<p>' . $remote . ' Calls are booked in Munich time, and we confirm German or English versions on the call.</p>' ),
				),
				'faq'    => array(
					array( 'Do you work with businesses in Munich?', 'Yes. We make video ads for brands, clinics and service businesses across Munich and Bavaria, working remotely from brief to finished files.' ),
					array( 'How much do video ads cost in Munich?', 'The same published prices as everywhere: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, in US dollars with no retainer.' ),
					array( 'Can you make ads for clinics in Bavaria?', 'Yes. We make treatment explainers and offer videos with verified lead forms, written with the German rules for health advertising in mind. Our German med spa case study shows 46 verified leads in one day.' ),
					array( 'Do you film on location in Munich?', 'No. We produce remotely with UGC creators, AI video or footage your team films with our shot list, which keeps prices published and delivery fast.' ),
					array( 'Can ads be limited to Bavaria?', 'Yes. Ads can be limited to Bavaria, to Munich or to specific postal codes, depending on where your customers are.' ),
				),
			)
		);

		// ---------- United Arab Emirates ----------
		$pages['uae'] = mdm_intl_page(
			'uae',
			array(
				'pill'   => 'United Arab Emirates',
				'h1'     => array( 'Video Ad Agency UAE', 'UGC and short-form video ads for brands in the Emirates' ),
				'lead'   => 'Million Dollar Media makes UGC-style video ads, AI video ads and short-form ads for brands in the UAE, from Dubai and Abu Dhabi to Sharjah and Ajman. We produce remotely and deliver most videos in 24 to 48 hours.',
				'answer' => array( 'Can a UAE business hire a video ad agency remotely?', 'Yes. Million Dollar Media makes video ads for UAE brands remotely: we write the scripts, produce UGC-style and AI video ads and edit your own footage, and deliver most videos in 24 to 48 hours. Prices are published in US dollars, from $34.97 per video with no retainer.' ),
				'facts'  => array( 'Market: brands in Dubai, Abu Dhabi, Sharjah, Ajman and the other emirates', 'Platforms: Instagram, TikTok, Snapchat and YouTube, all popular in the UAE' ),
				'stat'   => array( 'GST', 'calls booked in UAE time' ),
				'body'   => array(
					array( 'Video ads for brands in the UAE', '<p>The UAE is one of the most mobile-first markets in the world, with very high use of Instagram, TikTok and Snapchat. Short vertical videos with a strong hook, clear pricing and a direct call to action, often to WhatsApp, fit how people here shop. We make each video in several hook versions so you can test what works for each audience.</p><p>See our city pages for <a href="/video-ad-agency/uae/dubai/">Dubai</a> and <a href="/video-ad-agency/uae/abu-dhabi/">Abu Dhabi</a>.</p>' ),
					array( 'A diverse audience', '<p>Most UAE residents come from abroad, so one ad rarely fits everyone. We plan versions for different audiences, in English by default; tell us on the call if you need Arabic or other language versions and we confirm what we can deliver before we start.</p>' ),
					array( 'UAE advertising rules we plan for', '<p>The UAE Media Council regulates advertising, and people who publish paid ads on social media need an advertiser permit. Medical and health ads need approval from the health authority of the emirate, such as the DHA in Dubai or the DoH in Abu Dhabi. Content must also respect local values. We write scripts with these rules in mind, and you approve every script before production.</p>' ),
					array( 'Pricing for UAE brands', '<p>' . $usd . '</p>' ),
				),
				'faq'    => array(
					array( 'Do you work with businesses in the UAE?', 'Yes. We make video ads for brands across the UAE, from Dubai and Abu Dhabi to Sharjah and Ajman. The work is remote: brief, scripts for approval, production and editing, with finished files in a shared folder.' ),
					array( 'How much do video ads cost for UAE brands?', 'Prices are published in US dollars: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, with no retainer. Your bank converts the amount into dirhams when you pay by card.' ),
					array( 'Can you make Arabic video ads?', 'Tell us on the call if you need Arabic versions. Our default is English, and we confirm Arabic scripts, captions or voice-over for your project before production starts.' ),
					array( 'Do your ads follow UAE advertising rules?', 'We write scripts with the UAE Media Council rules and local values in mind. Medical and health ads need approval from the emirate\'s health authority, and creators who post paid ads need an advertiser permit, so we plan for both before the ads go live.' ),
					array( 'Can you run ads on Snapchat in the UAE?', 'Yes. Snapchat is widely used in the UAE alongside Instagram, TikTok and YouTube, and our vertical videos work on all four. We can run the ads and send leads to a form or to WhatsApp.' ),
				),
			)
		);

		$pages['dubai'] = mdm_intl_page(
			'dubai',
			array(
				'pill'   => 'Dubai, UAE',
				'h1'     => array( 'Video Ads for Dubai Businesses', 'UGC, AI and short-form video ads' ),
				'lead'   => 'Million Dollar Media makes video ads for Dubai brands and service businesses: UGC-style ads, AI video ads, product demos and short-form social videos, produced remotely and delivered in 24 to 48 hours for most videos.',
				'answer' => array( 'How can a Dubai business get video ads made quickly?', 'Dubai businesses can have video ads made remotely by Million Dollar Media. We write the scripts, produce the videos with UGC creators, AI video or footage your team films on a phone, and deliver most videos in 24 to 48 hours, from $34.97 per video with no retainer.' ),
				'facts'  => array( 'Area: all of Dubai, from Downtown and Business Bay to Dubai Marina, JLT, Deira and the free zones', 'Best fit: real estate, clinics and aesthetics, e-commerce, restaurants and local services' ),
				'stat'   => array( 'GST', 'calls booked in Dubai time' ),
				'body'   => array(
					array( 'Video ads for Dubai real estate', '<p>Real estate is one of Dubai\'s biggest ad categories, and buyers often come from abroad. Short listing tours, off-plan project videos and agent-to-camera videos with a WhatsApp call to action bring inquiries from serious buyers. We turn your footage, renders and photos into ads in several versions; see <a href="/real-estate-video-marketing/">real estate video marketing</a>.</p>' ),
					array( 'Clinics, beauty and e-commerce in Dubai', '<p>Dubai\'s clinics, salons and beauty brands compete hard on Instagram and TikTok. Treatment explainers, before-and-after style results where allowed, and offer videos with verified lead forms work well. Medical ads in Dubai need DHA approval, so we write scripts with that in mind. See <a href="/med-spa-video-ads/">med spa video ads</a>.</p>' ),
					array( 'The Dubai shopping calendar', '<p>Plan creatives for Ramadan and Eid, the Dubai Shopping Festival, Dubai Summer Surprises, White Friday and the end of year season, when tourism and spending peak.</p>' ),
					array( 'How we work with Dubai clients', '<p>' . $remote . ' Calls are booked in Dubai time.</p>' ),
				),
				'faq'    => array(
					array( 'Do you have an office in Dubai?', 'No. We work with Dubai businesses remotely. Scripts, creators, AI video and editing are handled online, calls are booked in Dubai time and finished files arrive in a shared folder.' ),
					array( 'How much do video ads cost in Dubai?', 'Our published prices are $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, in US dollars with no retainer.' ),
					array( 'Do you make real estate videos for Dubai agents and developers?', 'Yes. We turn listing footage, renders and photos into short listing tours, off-plan project videos and agent videos, and we can run the ads that bring buyer inquiries to a form or to WhatsApp.' ),
					array( 'Can ads send leads to WhatsApp?', 'Yes. Click-to-WhatsApp ads are common in Dubai, and our videos can end with a WhatsApp call to action so inquiries arrive straight in your chat.' ),
					array( 'How fast is delivery to Dubai?', 'Most videos are delivered 24 to 48 hours after the brief is approved, with revision rounds included.' ),
				),
			)
		);

		$pages['abu-dhabi'] = mdm_intl_page(
			'abu-dhabi',
			array(
				'pill'   => 'Abu Dhabi, UAE',
				'h1'     => array( 'Video Ads for Abu Dhabi Businesses', 'UGC and short-form video ads for the capital' ),
				'lead'   => 'Million Dollar Media makes video ads for Abu Dhabi brands and service businesses: UGC-style ads, AI video ads, product demos and short-form social videos, produced remotely and delivered in 24 to 48 hours for most videos.',
				'answer' => array( 'Where can an Abu Dhabi business get video ads at a published price?', 'Abu Dhabi businesses can work with Million Dollar Media remotely. Our prices are published: $34.97 per ad video, 10 for $299 and 30 for $797, with no retainer. We write the scripts, produce UGC-style and AI video ads and deliver most videos in 24 to 48 hours.' ),
				'facts'  => array( 'Area: Abu Dhabi city, Al Reem, Saadiyat, Yas Island, Khalifa City and Al Ain', 'Best fit: clinics and healthcare, real estate, education, e-commerce and local services' ),
				'stat'   => array( 'GST', 'calls booked in UAE time' ),
				'body'   => array(
					array( 'Video ads for Abu Dhabi businesses', '<p>Abu Dhabi has a large base of families and long-term residents, so trust matters more than hype. Videos that show real staff, real customers and clear prices work well for clinics, schools, real estate and services. We make each video in several hook versions so you can find what works for each audience.</p>' ),
					array( 'Healthcare and clinic ads in Abu Dhabi', '<p>Healthcare is a major sector in the capital. Clinic ads need to be factual, and medical advertising in Abu Dhabi needs approval from the Department of Health. We keep scripts within those limits and you approve every claim. See <a href="/med-spa-video-ads/">med spa video ads</a> for the formats that bring bookings.</p>' ),
					array( 'How we work with Abu Dhabi clients', '<p>' . $remote . ' Calls are booked in UAE time. Tell us on the call if you need Arabic versions, and we confirm what we can deliver before production starts.</p>' ),
				),
				'faq'    => array(
					array( 'Do you work with businesses in Abu Dhabi?', 'Yes. We make video ads for brands, clinics and service businesses across Abu Dhabi and Al Ain, working remotely from brief to finished files.' ),
					array( 'How much do video ads cost in Abu Dhabi?', 'The same published prices as everywhere: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, in US dollars with no retainer.' ),
					array( 'Can you make ads for clinics in Abu Dhabi?', 'Yes. We make treatment explainers and offer videos with lead forms, written with the Department of Health rules for medical advertising in mind. You approve every script before production.' ),
					array( 'Do you film on location in Abu Dhabi?', 'No. We produce remotely with UGC creators, AI video or footage your team films with our shot list, which keeps prices published and delivery fast.' ),
					array( 'Can ads target Abu Dhabi only?', 'Yes. Ads can be limited to Abu Dhabi, to Al Ain or to specific areas, depending on where your customers are.' ),
				),
			)
		);

		return $pages;
	}
);

/** Titles and descriptions. */
add_filter(
	'mdm_seo_meta_map',
	static function ( $map ) {
		$m = array(
			'/international/'                     => array( 'International Video Ad Agency: UK, Australia, Canada, Germany, UAE', 'Video ads for brands in the UK, Australia, Canada, Germany and the UAE. UGC and AI video ads from $34.97 (USD), most delivered in 24 to 48 hours.' ),
			'/video-ad-agency/uk/'                => array( 'Video Ad Agency UK: UGC and Short-Form Video Ads', 'UGC-style, AI and short-form video ads for UK brands from $34.97 per video, no retainer. A UK skincare brand hit 4.7x ROAS in month one.' ),
			'/video-ad-agency/uk/london/'         => array( 'Video Ads for London Businesses | Million Dollar Media', 'Video ads for London brands and local services: UGC, AI and short-form ads from $34.97, most delivered in 24 to 48 hours. Calls in London time.' ),
			'/video-ad-agency/uk/manchester/'     => array( 'Video Ads for Manchester Businesses | Million Dollar Media', 'UGC and short-form video ads for Manchester and North West brands from $34.97 per video, no retainer, most delivered in 24 to 48 hours.' ),
			'/video-ad-agency/australia/'         => array( 'Video Ad Agency Australia: UGC and Short-Form Video Ads', 'UGC-style, AI and short-form video ads for Australian brands from $34.97 (USD) per video, no retainer. Most videos ready in 24 to 48 hours.' ),
			'/video-ad-agency/australia/sydney/'  => array( 'Video Ads for Sydney Businesses | Million Dollar Media', 'Video ads for Sydney brands, clinics and real estate: UGC, AI and short-form ads from $34.97, most delivered in 24 to 48 hours.' ),
			'/video-ad-agency/australia/melbourne/' => array( 'Video Ads for Melbourne Businesses | Million Dollar Media', 'UGC and short-form video ads for Melbourne fashion, food and e-commerce brands from $34.97 per video, no retainer.' ),
			'/video-ad-agency/canada/'            => array( 'Video Ad Agency Canada: UGC and Short-Form Video Ads', 'Video ads for Canadian brands from $34.97 per video, no retainer. A Canadian car dealership got 89 qualified leads in 7 days.' ),
			'/video-ad-agency/canada/toronto/'    => array( 'Video Ads for Toronto and GTA Businesses | Million Dollar Media', 'UGC, AI and short-form video ads for Toronto and GTA businesses from $34.97, most delivered in 24 to 48 hours. Eastern Time.' ),
			'/video-ad-agency/canada/vancouver/'  => array( 'Video Ads for Vancouver Businesses | Million Dollar Media', 'UGC and short-form video ads for Vancouver and BC brands from $34.97 per video, no retainer. Pacific Time.' ),
			'/video-ad-agency/germany/'           => array( 'Video Ad Agency Germany: UGC and Short-Form Video Ads', 'Video ads for brands in Germany from $34.97 per video, no retainer. A German med spa got 46 verified leads in one day.' ),
			'/video-ad-agency/germany/berlin/'    => array( 'Video Ads for Berlin Startups and Brands | Million Dollar Media', 'UGC, AI and short-form video ads for Berlin startups and brands from $34.97, most delivered in 24 to 48 hours.' ),
			'/video-ad-agency/germany/munich/'    => array( 'Video Ads for Munich Businesses | Million Dollar Media', 'UGC and short-form video ads for Munich and Bavarian brands and clinics from $34.97 per video, no retainer.' ),
			'/video-ad-agency/uae/'               => array( 'Video Ad Agency UAE: UGC and Short-Form Video Ads', 'UGC-style, AI and short-form video ads for brands in the UAE from $34.97 (USD) per video, no retainer, most ready in 24 to 48 hours.' ),
			'/video-ad-agency/uae/dubai/'         => array( 'Video Ads for Dubai Businesses | Million Dollar Media', 'Video ads for Dubai real estate, clinics and brands: UGC, AI and short-form ads from $34.97, most delivered in 24 to 48 hours.' ),
			'/video-ad-agency/uae/abu-dhabi/'     => array( 'Video Ads for Abu Dhabi Businesses | Million Dollar Media', 'UGC and short-form video ads for Abu Dhabi clinics, real estate and brands from $34.97 per video, no retainer.' ),
		);
		return array_merge( $map, $m );
	}
);

/** Service schema with the country or city served. */
add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( ! is_page() || ! is_array( $data ) ) {
			return $data;
		}
		$slug   = get_post_field( 'post_name', get_queried_object_id() );
		$places = mdm_intl_places();
		if ( 'international' === $slug ) {
			$area = array();
			foreach ( $places as $p ) {
				if ( 'country' === $p['type'] ) {
					$area[] = array( '@type' => 'Country', 'name' => $p['iso'] );
				}
			}
			array_unshift( $area, array( '@type' => 'Country', 'name' => 'US' ) );
		} elseif ( isset( $places[ $slug ] ) ) {
			$p    = $places[ $slug ];
			$area = 'country' === $p['type'] ? array( '@type' => 'Country', 'name' => $p['iso'] ) : array( '@type' => 'City', 'name' => $p['name'], 'containedInPlace' => array( '@type' => 'Country', 'name' => $places[ $p['country'] ]['iso'] ) );
			if ( untrailingslashit( wp_parse_url( get_permalink(), PHP_URL_PATH ) ) !== untrailingslashit( $p['path'] ) ) {
				return $data;
			}
		} else {
			return $data;
		}
		$data['mdmIntlService'] = array(
			'@type'       => 'Service',
			'@id'         => get_permalink() . '#service',
			'name'        => 'Video ad production',
			'serviceType' => 'Video ad agency',
			'provider'    => array( '@id' => home_url( '/#organization' ) ),
			'areaServed'  => $area,
			'url'         => get_permalink(),
		);
		return $data;
	},
	111
);
