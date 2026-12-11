<?php
/**
 * US location pages (11 Dec 2026). The USA is the primary market.
 *
 *   /video-production/                     US hub (page 5004, was a draft parent)
 *   /video-production/{state}/             Texas, Florida, California, New Jersey
 *   /video-production/{city}-{st}/         16 major US cities (Los Angeles already exists)
 *
 * Facts only: published prices, remote production (the only real address is in Los Angeles),
 * and case studies we have published for clients in these states. City texts live in
 * data/us-cities.json; no invented numbers about cities or clients.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** City data from data/us-cities.json, keyed by slug. */
function mdm_us_cities() {
	static $c = null;
	if ( null !== $c ) {
		return $c;
	}
	$c    = array();
	$file = dirname( __DIR__ ) . '/data/us-cities.json';
	if ( is_readable( $file ) ) {
		$rows = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore
		foreach ( (array) $rows as $r ) {
			if ( ! empty( $r['slug'] ) ) {
				$c[ $r['slug'] ] = $r;
			}
		}
	}
	return $c;
}

/** Published case studies, keyed, and which ones belong to each state (the captions place them there). */
function mdm_us_proof_lib() {
	$cs = '/case-study/';
	return array(
		'tx-mortgage' => 'A Texas mortgage company got 142 qualified leads at $4.31 per lead in 11 days, on $612 of ad spend (<a href="' . $cs . 'everyone-says-facebook-ads-dont-work-for-mortgage-but-heres-what-just/">case study</a>).',
		'tx-solar'    => 'A Texas solar company got 300 phone-verified leads at $14.71 per lead (<a href="' . $cs . 'solar-businesses-are-getting-robbed-80-90-100-cpms-and-still-getting/">case study</a>).',
		'tx-realty'   => 'A Texas real estate business got 247 leads at $16.48 per lead (<a href="' . $cs . 'what-if-i-told-you-a-real-estate-business-in-texas-went-from-testing/">case study</a>).',
		'fl-hvac'     => 'A Florida HVAC company collected $65,872 in net cash from 125 booked appointments, a 12.7x return on ad spend (<a href="' . $cs . 'florida-hvac-client-case-study-65872-net-cash-collected-with-roas-12/">case study</a>).',
		'ny-medspa'   => 'A med spa with 3 clinics in New York turned $10,387 of ad spend into $74,100 in revenue, with 453 appointments booked (<a href="' . $cs . 'medspa-owners-with-multiple-locations-tired-of-paying-for-leads-that/">case study</a>).',
		'ny-remodel'  => 'A garage door and kitchen remodeling company in New York got 361 pre-qualified inquiries at $5.10 each, on $1,840 of ad spend (<a href="' . $cs . 'lets-be-honest-youve-probably-worked-with-dozens-of-agencies-before/">case study</a>).',
		'nyla-medspa' => 'A med spa advertising in New York City and Los Angeles got 1,011 patient leads on $4,703 of ad spend in 28 days (<a href="' . $cs . 'if-you-live-in-new-york-city-or-los-angeles-youve-probably-already/">case study</a>).',
		'nj-hvac'     => 'A New Jersey HVAC company collected $36,444 from 140 booked appointments, a 19.6x return on ad spend (<a href="' . $cs . 'new-jersey-hvac-client-case-study-36444-cash-collected-with-roas-19-63/">case study</a>).',
		'ecom'        => 'An e-commerce store reached $2.3M in sales at an 11.6x ROAS (<a href="' . $cs . 'finally-we-built-another-million-dollar-brand-this-2022-ending-with-2/">case study</a>).',
	);
}

/** Proof block for a state: that state's results first, then other US results, 5 at most. */
function mdm_us_proof( $st, $state_name ) {
	$lib   = mdm_us_proof_lib();
	$map   = array(
		'TX' => array( 'tx-mortgage', 'tx-solar', 'tx-realty' ),
		'FL' => array( 'fl-hvac' ),
		'NY' => array( 'ny-medspa', 'ny-remodel', 'nyla-medspa' ),
		'CA' => array( 'nyla-medspa' ),
		'NJ' => array( 'nj-hvac' ),
	);
	$local = isset( $map[ $st ] ) ? $map[ $st ] : array();
	$keys  = array_slice( array_unique( array_merge( $local, array( 'fl-hvac', 'tx-mortgage', 'ny-medspa', 'nj-hvac', 'ecom' ) ) ), 0, 5 );
	$items = array();
	foreach ( $keys as $k ) {
		$items[] = $lib[ $k ];
	}
	$intro = $local
		? '<p>These are published results for clients in ' . esc_html( $state_name ) . ', followed by results from other US clients. Every number comes from the client\'s ad account or CRM, and the proof is on each case study page.</p>'
		: '<p>These are published results from our US clients. Every number comes from the client\'s ad account or CRM, and the proof is on each case study page.</p>';
	return $intro . '<ul><li>' . implode( '</li><li>', $items ) . '</li></ul><p>Results depend on the offer, the market and the budget. See all <a href="/case-studies/">published case studies</a>.</p>';
}

/** Real client ads for a list of industries, one video each, no repeats. */
function mdm_us_ads( $industries ) {
	if ( ! function_exists( 'mdm_ugc_data' ) ) {
		return array();
	}
	$d    = mdm_ugc_data();
	$all  = isset( $d['ugc'] ) ? (array) $d['ugc'] : array();
	$used = array();
	$out  = array();
	foreach ( $industries as $ind ) {
		foreach ( $all as $v ) {
			if ( $v['industry'] === $ind && ! isset( $used[ $v['id'] ] ) ) {
				$used[ $v['id'] ] = true;
				$out[]            = $v;
				break;
			}
		}
	}
	return $out;
}

/** State pages: cities, proof and the state's own notes. */
function mdm_us_states() {
	return array(
		'texas'      => array(
			'name'   => 'Texas',
			'st'     => 'TX',
			'cities' => array( 'houston-tx', 'dallas-tx', 'austin-tx', 'san-antonio-tx' ),
			'other'  => 'Fort Worth, El Paso, Plano, Arlington, Corpus Christi, Lubbock, The Woodlands and the Rio Grande Valley',
			'pill'   => 'Texas',
			'lead'   => 'Million Dollar Media makes video ads and marketing videos for Texas businesses, from Houston and Dallas to Austin and San Antonio. We script, produce and edit remotely, deliver most videos in 24 to 48 hours and can run the ads to buyers in the parts of Texas you serve.',
			'answer' => 'Yes. Million Dollar Media produces video ads for businesses across Texas, working remotely from brief to finished files. Prices are published: $34.97 per video, 10 for $299 and 30 for $797, with most videos delivered in 24 to 48 hours. We have published results for Texas clients in mortgage, solar and real estate.',
			'body'   => '<p>Texas is several very different markets in one state. Houston is driven by energy, the port and one of the country\'s largest medical districts. Dallas and Fort Worth are home to corporate headquarters, finance and a deep bench of franchise and home service brands. Austin has a startup and software scene, and San Antonio mixes healthcare, the military and tourism. A video ad that works in one metro often needs a different hook in the next.</p><p>What the Texas markets share is a large number of service businesses that compete on trust: home services, solar, mortgage and real estate, clinics and med spas. For these, short videos with a real person, a clear offer and a local feel tend to beat polished brand films. We make several versions of each video so the ad account can find the angle that works in your city.</p>',
			'tz'     => 'Most of Texas runs on Central Time, with El Paso and the far west on Mountain Time. We schedule ads by the time zone of each area you target.',
		),
		'florida'    => array(
			'name'   => 'Florida',
			'st'     => 'FL',
			'cities' => array( 'miami-fl', 'tampa-fl', 'orlando-fl' ),
			'other'  => 'Jacksonville, Fort Lauderdale, West Palm Beach, St. Petersburg, Naples, Sarasota, Fort Myers and Tallahassee',
			'pill'   => 'Florida',
			'lead'   => 'Million Dollar Media makes video ads and marketing videos for Florida businesses in Miami, Tampa, Orlando and across the state. We produce remotely, deliver most videos in 24 to 48 hours and can target the ads to the counties and cities you serve.',
			'answer' => 'Yes. We produce video ads for Florida businesses remotely, with published prices from $34.97 per video and delivery in 24 to 48 hours for most videos. One of our Florida HVAC clients collected $65,872 in net cash from 125 booked appointments, and the proof is on the case study page.',
			'body'   => '<p>Florida\'s economy leans on tourism, real estate, healthcare and a very large group of home service companies that work in heat and humidity all year. Miami adds international trade, finance and a bilingual audience. Tampa and Orlando add fast-growing suburbs, hospitality and theme park tourism. That mix means many Florida businesses sell to both year-round residents and seasonal visitors, and their ads need to speak to each group.</p><p>For home services such as HVAC, short videos that show a real technician, a real home and a clear offer work well, and the timing matters: cooling demand stays high most of the year. For med spas, real estate and hospitality, we often make English and Spanish versions of the same script.</p>',
			'tz'     => 'Most of Florida runs on Eastern Time, with the western Panhandle on Central Time. We schedule ads by the time zone of each area you target.',
		),
		'california' => array(
			'name'   => 'California',
			'st'     => 'CA',
			'cities' => array( 'los-angeles-ca', 'san-diego-ca', 'san-francisco-ca' ),
			'other'  => 'San Jose, Oakland, Sacramento, Irvine, Long Beach, Fresno, Santa Monica and the Inland Empire',
			'pill'   => 'California',
			'lead'   => 'Million Dollar Media is a video production and video ad company with an address in Los Angeles. We make video ads, UGC-style videos and commercials for California businesses in Los Angeles, San Diego, the Bay Area and beyond, and deliver most videos in 24 to 48 hours.',
			'answer' => 'Yes. Million Dollar Media has a Los Angeles address and makes video ads for businesses across California. Production is mostly remote, so prices stay published: $34.97 per video, 10 for $299 and 30 for $797, with most videos delivered in 24 to 48 hours.',
			'body'   => '<p>California audiences see more ads than almost anywhere, and they scroll past anything that looks like a TV spot. In Los Angeles that means entertainment-level competition for attention. In the Bay Area it means software and consumer tech brands testing creative at speed. In San Diego it means biotech, defense, tourism and a large group of local service businesses. Across the state, e-commerce and DTC brands are a big share of the ads people see.</p><p>The videos that win here look native to Reels, TikTok and Shorts: a person talking to camera, a real product or a real job, captions for silent viewing and one clear offer. We produce those in several hook versions so the ad account can find the one that works for each audience.</p>',
			'tz'     => 'California runs on Pacific Time. We schedule ads around Pacific Time and can split budgets between Southern and Northern California.',
		),
		'new-jersey' => array(
			'name'   => 'New Jersey',
			'st'     => 'NJ',
			'cities' => array(),
			'other'  => 'Newark, Jersey City, Hoboken, Paterson, Edison, Trenton, Princeton, New Brunswick, Toms River and Cherry Hill',
			'pill'   => 'New Jersey',
			'lead'   => 'Million Dollar Media makes video ads and marketing videos for New Jersey businesses, from Jersey City and Newark to Princeton and the Shore. We produce remotely, deliver most videos in 24 to 48 hours and can run the ads only in the towns you serve.',
			'answer' => 'Yes. We make video ads for New Jersey businesses remotely, with published prices from $34.97 per video and most videos delivered in 24 to 48 hours. One of our New Jersey HVAC clients collected $36,444 from 140 booked appointments, and the proof is on the case study page.',
			'body'   => '<p>New Jersey sits between two of the biggest ad markets in the country, New York City and Philadelphia, so local businesses pay big-city prices for attention while serving a mostly suburban audience. Home services, healthcare and pharma, logistics along the Turnpike corridor, and professional services all advertise heavily here.</p><p>For a New Jersey service business, the win is usually tight targeting plus a video that feels local: a real technician, a real home, a clear offer and the towns you serve named on screen. Because the New York and Philadelphia media markets overlap the state, we set targeting by town and zip code rather than by media market.</p>',
			'tz'     => 'New Jersey runs on Eastern Time. We schedule ads for the hours your phones are answered.',
		),
	);
}

/** Build a city page config. */
function mdm_us_city_page( $c ) {
	$steps  = function_exists( 'mdm_new30_steps' ) ? mdm_new30_steps() : array();
	$cities = mdm_us_cities();
	$states = mdm_us_states();
	$state  = '';
	foreach ( $states as $sk => $s ) {
		if ( in_array( $c['slug'], $s['cities'], true ) ) {
			$state = $sk;
		}
	}

	// Industries with real ads from our portfolio.
	$ind_html = '';
	$want     = array();
	foreach ( $c['industries'] as $i ) {
		$ind_html .= '<h3>' . esc_html( $i['name'] ) . '</h3><p>' . esc_html( $i['text'] ) . '</p>';
		$want[]    = $i['ugc'];
	}
	$ads  = mdm_us_ads( $want );
	$grid = function_exists( 'mdm_fix_project_grid' ) ? mdm_fix_project_grid( $ads, 'ad example' ) : '';
	if ( $grid ) {
		$ind_html .= '<h3>Real ads we made for these industries</h3><p>These are ads from our portfolio for clients in the same industries. Under each one is the hook it opens with and the type of hook.</p>' . $grid;
	}

	$areas  = '<p>' . $c['targeting'] . '</p><p><b>Areas we target in the ' . esc_html( $c['name'] ) . ' metro:</b> ' . esc_html( implode( ', ', $c['areas'] ) ) . '.</p>';
	$price  = '<p>' . esc_html( $c['name'] ) . ' businesses pay the same published prices as everyone else: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 videos for $797, with no retainer. Image ads start at $14.97. Larger productions and ads management are quoted on a free call. See <a href="/how-much-do-video-ads-cost/">how much video ads cost</a> or try the <a href="/video-ad-cost-calculator/">video ad cost calculator</a>.</p>';
	$remote = '<p>We work remotely with ' . esc_html( $c['name'] ) . ' businesses. You fill in one short questionnaire about your offer, service area and customers. We write hook-first scripts for your approval, then produce the videos with vetted UGC creators, AI avatars and voice-over, or footage your team films with the shot list we send. Most videos arrive in 24 to 48 hours in every size each platform needs. If you want us to run the ads, we launch them in your area, test the versions and keep the winners.</p>';

	$related = array();
	if ( $state ) {
		$related[] = array( '/video-production/' . $state . '/', 'Video production in ' . $states[ $state ]['name'] );
		foreach ( $states[ $state ]['cities'] as $o ) {
			if ( $o !== $c['slug'] ) {
				$label     = isset( $cities[ $o ] ) ? $cities[ $o ]['name'] : 'Los Angeles';
				$related[] = array( '/video-production/' . $o . '/', 'Video production in ' . $label );
			}
		}
	}
	$near = array(
		'new-york-ny' => array( array( '/video-production/new-jersey/', 'Video production in New Jersey' ) ),
		'chicago-il'  => array( array( '/video-production/denver-co/', 'Video production in Denver' ), array( '/video-production/new-york-ny/', 'Video production in New York City' ) ),
		'atlanta-ga'  => array( array( '/video-production/orlando-fl/', 'Video production in Orlando' ), array( '/video-production/tampa-fl/', 'Video production in Tampa' ) ),
		'phoenix-az'  => array( array( '/video-production/las-vegas-nv/', 'Video production in Las Vegas' ), array( '/video-production/san-diego-ca/', 'Video production in San Diego' ) ),
		'denver-co'   => array( array( '/video-production/phoenix-az/', 'Video production in Phoenix' ), array( '/video-production/dallas-tx/', 'Video production in Dallas' ) ),
		'seattle-wa'  => array( array( '/video-production/san-francisco-ca/', 'Video production in San Francisco' ), array( '/video-production/denver-co/', 'Video production in Denver' ) ),
		'las-vegas-nv' => array( array( '/video-production/phoenix-az/', 'Video production in Phoenix' ), array( '/video-production/los-angeles-ca/', 'Video production in Los Angeles' ) ),
	);
	if ( isset( $near[ $c['slug'] ] ) ) {
		$related = array_merge( $related, $near[ $c['slug'] ] );
	}
	$related[] = array( '/video-production/', 'All US cities we serve' );
	$related[] = array( '/commercial-video-production/', 'Commercial video production' );
	$related[] = array( '/ugc-ad-agency/', 'UGC ad agency' );

	$faq = array();
	foreach ( $c['faq'] as $f ) {
		$faq[] = array( $f[0], $f[1] );
	}

	return array(
		'pill'       => $c['pill'],
		'h1'         => array( 'Video Production in ' . $c['name'], $c['h1sub'] ),
		'lead'       => $c['lead'],
		'cta'        => 'Get a free ' . $c['name'] . ' video plan',
		'answer'     => array( $c['answer_q'], $c['answer'] ),
		'facts'      => array(
			'Service area: ' . esc_html( $c['name'] ) . ', ' . esc_html( $c['state'] ) . ', and the surrounding metro (' . esc_html( implode( ', ', array_slice( $c['areas'], 0, 4 ) ) ) . ')',
			'How we work: remote production, no studio visit or travel cost; ads scheduled on ' . esc_html( $c['tz'] ),
			'Prices: $34.97 per ad video, 10 for $299, 30 for $797, no retainer',
			'Delivery: most videos in 24 to 48 hours',
			'Proof: <a href="/case-studies/">published case studies</a> from real ad accounts',
		),
		'prices_h'   => 'Published prices (no retainer)',
		'stats'      => array( array( '247', 'published case studies' ), array( '24 to 48h', 'typical delivery' ), array( '$34.97', 'per video, no retainer' ), array( $c['stat4'][0], $c['stat4'][1] ) ),
		'tabs'       => array( 'All' ),
		'vlabel'     => 'Video ad',
		'vh2'        => 'Video ads we produced',
		'vsub'       => 'Examples from our portfolio across industries.',
		'cards_h'    => 'Video production for ' . $c['name'] . ' businesses',
		'cards'      => array(
			array( 'UGC-style video ads', 'Creator-style videos that look native to Reels, TikTok and Shorts.', '/ugc-ad-agency/', 'UGC ad agency' ),
			array( 'Commercials and cutdowns', 'Ad commercials in vertical, square and horizontal versions.', '/commercial-video-production/', 'Commercial video production' ),
			array( 'AI video ads', 'AI avatars and voice-over when you need many versions fast.', '/ai-video-ads/', 'AI video ads' ),
			array( 'E-commerce video ads', 'Product demos, reviews and offer videos for online stores.', '/ecommerce-video-ads/', 'Ecommerce video ads' ),
			array( 'Editing of your footage', 'Send phone or camera clips, get finished ads in every size.', '/video-editing-services/', 'Video editing services' ),
			array( 'VSLs', 'Sales videos for coaches, consultants and high-ticket offers.', '/what-is-a-vsl/', 'What is a VSL?' ),
		),
		'body'       => array(
			array( 'The ' . $c['name'] . ' market and the video ads that fit it', $c['market'] ),
			array( 'Video ads for ' . $c['name'] . '\'s main industries', $ind_html ),
			array( 'Running your ads across ' . $c['name'], $areas ),
			array( 'Results from our video ads', mdm_us_proof( $c['st'], $c['state'] ) ),
			array( 'How we work with ' . $c['name'] . ' businesses', $remote ),
			array( 'Video production pricing in ' . $c['name'], $price ),
		),
		'cases'      => array( 'cat' => 'leadgen', 'title' => 'Case studies for local businesses', 'subtitle' => 'Real ad accounts, dashboards and screen recordings.' ),
		'steps'      => $steps,
		'industries' => true,
		'related'    => $related,
		'faq'        => $faq,
		'src'        => 'us-' . $c['slug'],
		'form'       => array( 'Get a free ' . $c['name'] . ' video plan', 'Tell us about your business and the parts of ' . $c['name'] . ' you serve, and we will send a short plan: the videos and hooks we would test first.' ),
	);
}

/** Build a state page config. */
function mdm_us_state_page( $key, $s ) {
	$steps  = function_exists( 'mdm_new30_steps' ) ? mdm_new30_steps() : array();
	$cities = mdm_us_cities();
	$links  = array();
	$cards  = array();
	foreach ( $s['cities'] as $o ) {
		$name    = isset( $cities[ $o ] ) ? $cities[ $o ]['name'] : 'Los Angeles';
		$links[] = '<a href="/video-production/' . $o . '/">' . esc_html( $name ) . '</a>';
		$desc    = isset( $cities[ $o ] ) ? $cities[ $o ]['h1sub'] : 'video ads and marketing videos for LA businesses';
		$cards[] = array( 'Video production in ' . $name, ucfirst( $desc ) . '.', '/video-production/' . $o . '/', $name . ' page' );
	}
	$city_html = $links
		? '<p>We have a dedicated page for each of these ' . esc_html( $s['name'] ) . ' cities, with the local industries, the areas we target and the ads that fit each market: ' . implode( ', ', $links ) . '.</p><p>We also make video ads for businesses in ' . esc_html( $s['other'] ) . ', and anywhere else in ' . esc_html( $s['name'] ) . '.</p>'
		: '<p>We make video ads for businesses across ' . esc_html( $s['name'] ) . ', including ' . esc_html( $s['other'] ) . '. Ads can be limited to the towns and zip codes you serve.</p>';
	if ( ! $cards ) {
		$cards = array(
			array( 'HVAC and home service video ads', 'Short ads with a real technician, a real home and a clear offer.', '/hvac-video-marketing-services/', 'HVAC video marketing' ),
			array( 'Med spa and clinic ads', 'Treatment explainers and offer videos that book consultations.', '/med-spa-video-ads/', 'Med spa video ads' ),
			array( 'Commercials and cutdowns', 'Ad commercials in vertical, square and horizontal versions.', '/commercial-video-production/', 'Commercial video production' ),
		);
	}
	$cards[] = array( 'UGC-style video ads', 'Creator-style videos that look native to Reels, TikTok and Shorts.', '/ugc-ad-agency/', 'UGC ad agency' );
	$cards[] = array( 'E-commerce video ads', 'Product demos, reviews and offer videos for online stores.', '/ecommerce-video-ads/', 'Ecommerce video ads' );
	$cards[] = array( 'Editing of your footage', 'Send phone or camera clips, get finished ads in every size.', '/video-editing-services/', 'Video editing services' );
	$cards   = array_slice( $cards, 0, 6 );

	$related = array();
	foreach ( $s['cities'] as $o ) {
		$related[] = array( '/video-production/' . $o . '/', 'Video production in ' . ( isset( $cities[ $o ] ) ? $cities[ $o ]['name'] : 'Los Angeles' ) );
	}
	if ( 'NJ' === $s['st'] ) {
		$related[] = array( '/video-production/new-york-ny/', 'Video production in New York City' );
	}
	$related[] = array( '/video-production/', 'All US cities we serve' );
	$related[] = array( '/commercial-video-production/', 'Commercial video production' );

	$n = $s['name'];
	return array(
		'pill'       => $s['pill'],
		'h1'         => array( 'Video Production in ' . $n, 'video ads and marketing videos for ' . $n . ' businesses' ),
		'lead'       => $s['lead'],
		'cta'        => 'Get a free video ad plan',
		'answer'     => array( 'Do you make video ads for businesses in ' . $n . '?', $s['answer'] ),
		'facts'      => array(
			'Service area: all of ' . esc_html( $n ) . ( $links ? ', with city pages for ' . implode( ', ', $links ) : '' ),
			'How we work: ' . ( 'CA' === $s['st'] ? 'Los Angeles address, mostly remote production' : 'remote production, no studio visit or travel cost' ),
			'Prices: $34.97 per ad video, 10 for $299, 30 for $797, no retainer',
			'Delivery: most videos in 24 to 48 hours',
		),
		'prices_h'   => 'Published prices (no retainer)',
		'stats'      => array( array( '247', 'published case studies' ), array( '24 to 48h', 'typical delivery' ), array( '$34.97', 'per video, no retainer' ), array( $s['st'], $n . ' businesses' ) ),
		'tabs'       => array( 'All' ),
		'vlabel'     => 'Video ad',
		'vh2'        => 'Video ads we produced',
		'vsub'       => 'Examples from our portfolio across industries.',
		'cards_h'    => $links ? 'Cities we serve in ' . $n : 'Video ads for ' . $n . ' businesses',
		'cards'      => $cards,
		'body'       => array(
			array( 'Video ads for the ' . $n . ' market', $s['body'] ),
			array( 'Cities and areas we serve in ' . $n, $city_html . '<p>' . esc_html( $s['tz'] ) . '</p>' ),
			array( 'Results from our video ads', mdm_us_proof( $s['st'], $n ) ),
			array( 'Pricing for ' . $n . ' businesses', '<p>Our prices are published and the same in every state: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 videos for $797, with no retainer. Image ads start at $14.97. See <a href="/how-much-do-video-ads-cost/">how much video ads cost</a> for the full breakdown.</p>' ),
		),
		'cases'      => array( 'cat' => 'leadgen', 'title' => 'Case studies for local businesses', 'subtitle' => 'Real ad accounts, dashboards and screen recordings.' ),
		'steps'      => $steps,
		'industries' => true,
		'related'    => $related,
		'faq'        => array(
			array( 'Do you have an office in ' . $n . '?', 'CA' === $s['st'] ? 'Yes. Million Dollar Media has a Los Angeles address and works with businesses across California, mostly remotely.' : 'No. We work remotely with ' . $n . ' businesses. Our US address is in Los Angeles, and production, calls and delivery all happen online.' ),
			array( 'How much does video production cost in ' . $n . '?', 'With us, ad videos cost $34.97 each, AI videos $44.97, 10 videos $299 and 30 videos $797, with no retainer. Larger productions are quoted on a free call.' ),
			array( 'Can you run ads only in my part of ' . $n . '?', 'Yes. Ads can be limited to the cities, towns or zip codes you serve, so the budget reaches people who can become customers. ' . $s['tz'] ),
			array( 'How fast can you deliver?', 'Most videos are delivered in 24 to 48 hours after the script is approved, with revision rounds included.' ),
			array( 'Do you film on location in ' . $n . '?', 'Usually not. We produce with UGC creators, AI video or footage your team films with our shot list. That keeps prices published and delivery fast.' ),
		),
		'src'        => 'us-' . $key,
		'form'       => array( 'Get a free video ad plan', 'Tell us about your business and the parts of ' . $n . ' you serve, and we will send a short plan: the videos and hooks we would test first.' ),
	);
}

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		$cities = mdm_us_cities();
		$states = mdm_us_states();
		foreach ( $cities as $slug => $c ) {
			$pages[ $slug ] = mdm_us_city_page( $c );
		}
		foreach ( $states as $k => $s ) {
			$pages[ $k ] = mdm_us_state_page( $k, $s );
		}

		// ---------- US hub ----------
		$by_state = array();
		foreach ( $cities as $slug => $c ) {
			$by_state[ $c['state'] ][] = '<a href="/video-production/' . $slug . '/">' . esc_html( $c['name'] ) . '</a>';
		}
		$by_state['California'][] = '<a href="/video-production/los-angeles-ca/">Los Angeles</a>';
		ksort( $by_state );
		$list = '<ul>';
		foreach ( $by_state as $st => $l ) {
			$sk    = sanitize_title( $st );
			$label = isset( $states[ $sk ] ) ? '<a href="/video-production/' . $sk . '/"><b>' . esc_html( $st ) . '</b></a>' : '<b>' . esc_html( $st ) . '</b>';
			$list .= '<li>' . $label . ': ' . implode( ', ', $l ) . '</li>';
		}
		$list .= '<li><a href="/video-production/new-jersey/"><b>New Jersey</b></a>: statewide, from Jersey City and Newark to Princeton</li></ul>';

		$pages['video-production'] = array(
			'pill'       => 'United States',
			'h1'         => array( 'Video Production Services Across the US', 'video ads and marketing videos for businesses in every state' ),
			'lead'       => 'Million Dollar Media is a US video production and video ad company. We script, produce and edit video ads, UGC-style videos, commercials and VSLs for businesses in every state, deliver most videos in 24 to 48 hours and publish our prices: $34.97 per video, with no retainer.',
			'cta'        => 'Get a free video ad plan',
			'answer'     => array( 'Do you offer video production near me?', 'Million Dollar Media makes video ads for businesses anywhere in the United States. We produce remotely with UGC creators, AI video or footage your team films with our shot list, so there is no studio visit or travel cost. Prices are published from $34.97 per video, and most videos are delivered in 24 to 48 hours.' ),
			'facts'      => array(
				'Coverage: all 50 states, with city pages for ' . ( count( $cities ) + 1 ) . ' major cities',
				'Address: Los Angeles, California; production is remote everywhere else',
				'Prices: $34.97 per ad video, 10 for $299, 30 for $797, no retainer',
				'Delivery: most videos in 24 to 48 hours',
				'Outside the US: <a href="/international/">UK, Australia, Canada, Germany and the UAE</a>',
			),
			'prices_h'   => 'Published prices (no retainer)',
			'stats'      => array( array( '247', 'published case studies' ), array( '24 to 48h', 'typical delivery' ), array( '$34.97', 'per video, no retainer' ), array( (string) ( count( $cities ) + 1 ), 'US city pages' ) ),
			'tabs'       => array( 'All' ),
			'vlabel'     => 'Video ad',
			'vh2'        => 'Video ads we produced',
			'vsub'       => 'Examples from our portfolio across industries.',
			'cards_h'    => 'States we have pages for',
			'cards'      => array(
				array( 'Texas', 'Houston, Dallas, Austin and San Antonio.', '/video-production/texas/', 'Video production in Texas' ),
				array( 'Florida', 'Miami, Tampa and Orlando.', '/video-production/florida/', 'Video production in Florida' ),
				array( 'California', 'Los Angeles, San Diego and San Francisco.', '/video-production/california/', 'Video production in California' ),
				array( 'New Jersey', 'Statewide, from Jersey City to Princeton.', '/video-production/new-jersey/', 'Video production in New Jersey' ),
				array( 'New York', 'New York City and the five boroughs.', '/video-production/new-york-ny/', 'Video production in New York City' ),
				array( 'Outside the US', 'UK, Australia, Canada, Germany and the UAE.', '/international/', 'International video ads' ),
			),
			'body'       => array(
				array( 'US cities we serve', '<p>Each city page covers the local market, the industries that advertise there, the areas we target and our published results for clients in that state.</p>' . $list . '<p>Not on the list? We work with businesses in every state. The process and the prices are the same.</p>' ),
				array( 'How remote video production works', '<p>You fill in one short questionnaire about your offer, service area and customers. We write hook-first scripts for your approval, then produce the videos with vetted UGC creators, AI avatars and voice-over, or footage your team films with the shot list we send. Editing, captions, music and every aspect ratio are included, and most videos arrive in 24 to 48 hours. If you want us to run the ads, we target them to the cities, towns or zip codes you serve.</p>' ),
				array( 'Results from our US clients', mdm_us_proof( 'US', 'the United States' ) ),
				array( 'Video production pricing', '<p>Our prices are published and the same in every city: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 videos for $797, with no retainer. Image ads start at $14.97 and GIF ads at $24.97. See <a href="/how-much-do-video-ads-cost/">how much video ads cost</a> or the <a href="/video-ad-cost-calculator/">video ad cost calculator</a>.</p>' ),
			),
			'cases'      => array( 'cat' => 'leadgen', 'title' => 'Case studies for local businesses', 'subtitle' => 'Real ad accounts, dashboards and screen recordings.' ),
			'steps'      => function_exists( 'mdm_new30_steps' ) ? mdm_new30_steps() : array(),
			'industries' => true,
			'related'    => array( array( '/commercial-video-production/', 'Commercial video production' ), array( '/video-ad-agency/', 'Video ad agency' ), array( '/ugc-ad-agency/', 'UGC ad agency' ), array( '/international/', 'International video ads' ) ),
			'faq'        => array(
				array( 'Do you work with businesses in my city?', 'Yes. We make video ads for businesses in every US state. The city pages above cover the largest markets, but the process and prices are the same everywhere.' ),
				array( 'Where is Million Dollar Media located?', 'Our US address is in Los Angeles, California. We produce remotely for businesses in every other city, so there is no travel cost in your price.' ),
				array( 'How much does video production cost?', 'With us, ad videos cost $34.97 each, AI videos $44.97, 10 videos $299 and 30 videos $797, with no retainer. Larger productions are quoted on a free call.' ),
				array( 'Can you run ads only in my city or service area?', 'Yes. We can limit ads to the cities, towns or zip codes you serve and schedule them by your local time zone.' ),
				array( 'Do you film on location?', 'Usually not. We produce with UGC creators, AI video or footage your team films with our shot list. In Los Angeles, on-location work can be quoted on a call.' ),
			),
			'src'        => 'us-hub',
			'form'       => array( 'Get a free video ad plan', 'Tell us about your business and the area you serve, and we will send a short plan: the videos and hooks we would test first.' ),
		);

		// Los Angeles links to the new California pages and the hub.
		if ( isset( $pages['los-angeles-ca'] ) && empty( $pages['los-angeles-ca']['related'] ) ) {
			$pages['los-angeles-ca']['related'] = array(
				array( '/video-production/california/', 'Video production in California' ),
				array( '/video-production/san-diego-ca/', 'Video production in San Diego' ),
				array( '/video-production/san-francisco-ca/', 'Video production in San Francisco' ),
				array( '/video-production/', 'All US cities we serve' ),
			);
		}
		return $pages;
	},
	20
);

/** Titles and descriptions. */
add_filter(
	'mdm_seo_meta_map',
	static function ( $map ) {
		$m = array(
			'/video-production/'            => array( 'Video Production Services Across the US | Video Ads', 'Video ads and marketing videos for businesses in every US state. City pages for 17 major cities, $34.97 per video, most delivered in 24 to 48 hours.' ),
			'/video-production/texas/'      => array( 'Video Production Company in Texas | Video Ads', 'Video ads for Texas businesses in Houston, Dallas, Austin and San Antonio. From $34.97 per video, most delivered in 24 to 48 hours.' ),
			'/video-production/florida/'    => array( 'Video Production Company in Florida | Video Ads', 'Video ads for Florida businesses in Miami, Tampa and Orlando. A Florida HVAC client collected $65,872 from 125 booked appointments.' ),
			'/video-production/california/' => array( 'Video Production Company in California | Video Ads', 'Video ads for California businesses in Los Angeles, San Diego and San Francisco. LA address, $34.97 per video, 24 to 48h delivery.' ),
			'/video-production/new-jersey/' => array( 'Video Production Company in New Jersey | Video Ads', 'Video ads for New Jersey businesses. A New Jersey HVAC client collected $36,444 from 140 booked appointments. From $34.97 per video.' ),
		);
		foreach ( mdm_us_cities() as $slug => $c ) {
			$m[ '/video-production/' . $slug . '/' ] = array( $c['title'], $c['desc'] );
		}
		return array_merge( $map, $m );
	}
);

/** Service schema with the state or city served. */
add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( ! is_page() || ! is_array( $data ) ) {
			return $data;
		}
		$path = untrailingslashit( (string) wp_parse_url( get_permalink(), PHP_URL_PATH ) );
		if ( 0 !== strpos( $path . '/', '/video-production/' ) ) {
			return $data;
		}
		$slug   = get_post_field( 'post_name', get_queried_object_id() );
		$cities = mdm_us_cities();
		$states = mdm_us_states();
		$us     = array( '@type' => 'Country', 'name' => 'US' );
		if ( 'video-production' === $slug ) {
			$area = $us;
		} elseif ( isset( $cities[ $slug ] ) ) {
			$area = array( '@type' => 'City', 'name' => $cities[ $slug ]['name'], 'containedInPlace' => array( '@type' => 'State', 'name' => $cities[ $slug ]['state'], 'containedInPlace' => $us ) );
		} elseif ( isset( $states[ $slug ] ) ) {
			$area = array( '@type' => 'State', 'name' => $states[ $slug ]['name'], 'containedInPlace' => $us );
		} else {
			return $data;
		}
		$data['mdmUsService'] = array(
			'@type'       => 'Service',
			'@id'         => get_permalink() . '#service',
			'name'        => 'Video production and video ads',
			'serviceType' => 'Video production',
			'provider'    => array( '@id' => home_url( '/#organization' ) ),
			'areaServed'  => $area,
			'url'         => get_permalink(),
		);
		return $data;
	},
	112
);
