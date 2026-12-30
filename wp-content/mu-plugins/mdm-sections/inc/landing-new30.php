<?php
/**
 * New [mdm_landing] pages (30 Nov 2026):
 *   /med-spa-video-ads/              med spa video ads
 *   /skincare-video-ads/             skincare video ads
 *   /supplement-video-ads/           supplement video ads
 *   /ai-video-ads/                   ai video ads
 *   /ugc-ad-agency/                  ugc ad agency
 *   /video-ad-agency-vs-freelancer/  video ad agency vs freelancer
 *   /video-ad-cost-calculator/       video ad cost calculator
 * Only published prices and results from published case studies are used.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mdm_new30_steps() {
	return array(
		array( 'Brief', 'One short questionnaire about your offer, buyers, proof and the platforms you run ads on.' ),
		array( 'Hooks and scripts', 'Several hook-first scripts per angle, written from what already worked in your industry.' ),
		array( 'Production', 'UGC creators, AI avatars, voice-over with B-roll, or footage your team films with our shot list.' ),
		array( 'Edit and delivery', 'Captions, motion graphics and sound, delivered in 24 to 48 hours for most videos.' ),
		array( 'Test and scale', 'Run the versions, keep the winners, replace the rest and write new hooks every week.' ),
	);
}

function mdm_calc_html() {
	ob_start();
	?>
	<section class="mdm-ugc__sec" id="calculator">
		<div class="mdm-ugc__in mdm-lp__body">
			<span class="mdm-niche__pill">Calculator</span>
			<h2 class="mdm-ugc__h2">Video ad cost calculator</h2>
			<div class="mdm-calc">
				<div class="mdm-calc__in">
					<label>Type of video<select id="mdmc-type"><option value="std">Ad video ($34.97 each)</option><option value="ai">AI video ($44.97 each)</option></select></label>
					<label>Number of videos<input id="mdmc-n" type="number" min="1" max="300" value="10"></label>
					<label>Daily ad budget ($)<input id="mdmc-b" type="number" min="0" step="1" value="50"></label>
					<label>Days the ads run<input id="mdmc-d" type="number" min="1" max="365" value="30"></label>
					<label>Your target cost per lead or per sale ($, optional)<input id="mdmc-c" type="number" min="0" step="0.01" value=""></label>
				</div>
				<div class="mdm-calc__out" aria-live="polite">
					<p><span>Video production</span><b id="mdmc-prod">$0</b></p>
					<p class="mdm-calc__how" id="mdmc-how"></p>
					<p><span>Ad spend</span><b id="mdmc-spend">$0</b></p>
					<p class="is-total"><span>Total budget</span><b id="mdmc-total">$0</b></p>
					<p><span>Production cost per video</span><b id="mdmc-per">$0</b></p>
					<p id="mdmc-leadrow" hidden><span>Leads or sales at your target cost</span><b id="mdmc-leads">0</b></p>
				</div>
			</div>
			<noscript><p>The calculator needs JavaScript. The formula below works the same by hand.</p></noscript>
		</div>
	</section>
	<script>
	(function(){
		var $=function(i){return document.getElementById(i);};
		var money=function(v){return '$'+v.toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});};
		function prod(type,n){
			var parts=[],total=0,left=n;
			if(type==='ai'){var p10=Math.floor(left/10);if(p10){total+=p10*349;parts.push(p10+' x 10 AI videos ($349)');left-=p10*10;}if(left){total+=left*44.97;parts.push(left+' x AI video ($44.97)');}}
			else{var p30=Math.floor(left/30);if(p30){total+=p30*797;parts.push(p30+' x 30 videos ($797)');left-=p30*30;}var p10=Math.floor(left/10);if(p10){total+=p10*299;parts.push(p10+' x 10 videos ($299)');left-=p10*10;}if(left){total+=left*34.97;parts.push(left+' x ad video ($34.97)');}}
			return {total:Math.round(total*100)/100,how:parts.join(' + ')};
		}
		function run(){
			var n=Math.max(1,Math.min(300,parseInt($('mdmc-n').value||'1',10))),b=Math.max(0,parseFloat($('mdmc-b').value||'0')),d=Math.max(1,parseInt($('mdmc-d').value||'1',10)),c=parseFloat($('mdmc-c').value||'0');
			var p=prod($('mdmc-type').value,n),spend=Math.round(b*d*100)/100;
			$('mdmc-prod').textContent=money(p.total);$('mdmc-how').textContent=p.how;$('mdmc-spend').textContent=money(spend);
			$('mdmc-total').textContent=money(p.total+spend);$('mdmc-per').textContent=money(Math.round(p.total/n*100)/100);
			if(c>0){$('mdmc-leadrow').hidden=false;$('mdmc-leads').textContent=Math.floor(spend/c).toLocaleString('en-US');}else{$('mdmc-leadrow').hidden=true;}
		}
		['mdmc-type','mdmc-n','mdmc-b','mdmc-d','mdmc-c'].forEach(function(i){$(i).addEventListener('input',run);});run();
	})();
	</script>
	<?php
	return ob_get_clean();
}

add_filter(
	'mdm_landing_pages',
	static function ( $pages ) {
		$cs    = '/case-study/';
		$steps = mdm_new30_steps();

		$pages['med-spa-video-ads'] = array(
			'pill'     => 'For med spas and aesthetic clinics',
			'h1'       => array( 'Med Spa Video Ads', 'that book consultations and treatments' ),
			'lead'     => 'Million Dollar Media makes med spa video ads for Facebook and Instagram: treatment explainers, before and after style stories, provider introductions and offer videos, scripted and edited in 24 to 48 hours from $34.97 per video, with an optional lead form and campaign setup.',
			'cta'      => 'Get a free med spa ad plan',
			'answer'   => array( 'What are med spa video ads?', 'Med spa video ads are short videos that sell one treatment or offer to people near your clinic, such as Botox, fillers or RF microneedling. A good one names the concern, shows the treatment and the provider, and asks for one action, usually booking a consultation. We make them from $34.97 per video.' ),
			'facts'    => array(
				'Formats: treatment explainers, provider introductions, client story videos, offer and seasonal ads',
				'Price: from $34.97 per video, 10 videos for $299, no retainer',
				'Delivery: most videos in 24 to 48 hours',
				'Published med spa results: 7 med spa case studies, including $74,100 in revenue from $10,387 of ad spend across 3 New York clinics',
			),
			'stats'    => array( array( '1,011', 'verified patient leads in 28 days' ), array( '$74,100', 'revenue for a 3-clinic brand' ), array( '19.8x', 'ROAS on a Botox offer' ), array( '$34.97', 'per video, no retainer' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Video ad',
			'vh2'      => 'Video ads we produced',
			'vsub'     => 'Examples from our portfolio across health, beauty and local services.',
			'cards_h'  => 'Med spa results from our case studies',
			'proof'    => array(
				array( '$74,100', '$10,387 ad spend', '3 New York clinics: 453 appointments booked, 303 clients showed up, $42 per paying client.' ),
				array( '1,011 leads', '$4,703 ad spend', 'Verified patient leads in 28 days for a brand advertising in New York City and Los Angeles.' ),
				array( '19.8x ROAS', '$13.11 per lead', '45 leads, 26 bookings and $11,700 in revenue on a $450 Botox offer.' ),
				array( '46 leads', '£224 ad spend', 'In one day for a German med spa, at £4.95 per verified lead.' ),
			),
			'cards2_h' => 'Med spa video ads we make',
			'cards'    => array(
				array( 'Treatment explainers', 'What the treatment does, who it is for and what the visit looks like, in under a minute.', '', '' ),
				array( 'Provider introductions', 'The injector or clinic owner on camera, so viewers meet the person before they book.', '', '' ),
				array( 'Client story videos', 'UGC-style videos where a client talks about the experience in their own words.', '/ugc-ads-examples/', 'UGC ads examples' ),
				array( 'Offer and seasonal ads', 'New client offers, packages and seasonal promotions for warm audiences.', '', '' ),
			),
			'body'     => array(
				array( 'Who are med spa video ads for?', '<p>Med spas, aesthetic clinics and wellness clinics that want more booked consultations from Facebook and Instagram, and med spa marketing agencies that need more ad creatives for their clients. They work best for clinics with one clear entry offer and a team that calls new leads back the same day.</p>' ),
				array( 'What makes a med spa video ad book appointments?', '<ul><li><b>One treatment per ad.</b> "Botox for forehead lines" beats a list of every service.</li><li><b>A real person on camera.</b> Viewers want to see who will treat them.</li><li><b>A clear first step.</b> A consultation or a new client offer, not "contact us".</li><li><b>Fast follow-up.</b> Leads cool down in hours. The clinic with 3 New York locations booked 453 appointments because every lead was called and confirmed.</li></ul>' ),
				array( 'How do med spa video ads compare with buying shared leads?', '<p>Shared leads are sold to several clinics, so you compete for the same person. With your own video ads the leads come from your ad account and your form, so they are yours alone and you control the questions they answer. In our <a href="' . $cs . 'we-generated-45-qualified-medspa-leads-at-just-13-11-each-58-of-them/">Botox campaign</a> that meant 45 leads at $13.11 each and 26 bookings.</p>' ),
				array( 'Med spa results, one sentence each', '<ul><li>A med spa brand with 3 New York clinics turned $10,387 of ad spend into $74,100 in revenue and 247 closed clients (<a href="' . $cs . 'medspa-owners-with-multiple-locations-tired-of-paying-for-leads-that/">case study</a>).</li><li>A med spa advertising in New York City and Los Angeles got 1,011 verified patient leads on $4,703 of ad spend in 28 days (<a href="' . $cs . 'if-you-live-in-new-york-city-or-los-angeles-youve-probably-already/">case study</a>).</li><li>A Botox offer produced 45 leads at $13.11, 26 bookings and $11,700 in revenue, a 19.8x ROAS (<a href="' . $cs . 'we-generated-45-qualified-medspa-leads-at-just-13-11-each-58-of-them/">case study</a>).</li><li>A German med spa got 46 verified leads in one day on £224 of ad spend (<a href="' . $cs . 'german-medspa-client-wins-again-verified-leads-at-just-4-95-cpl/">case study</a>).</li></ul><p>Results depend on the offer, the market, the budget and follow-up speed.</p>' ),
			),
			'cases'    => array( 'cat' => 'leadgen', 'niche' => 'MedSpa', 'title' => 'Med spa case studies', 'subtitle' => 'Real ad accounts and screen recordings from med spa campaigns.' ),
			'compare'  => array(
				'h2'    => 'Med spa video ads vs. shared lead services',
				'intro' => 'Both bring new patient leads. The difference is who owns the leads and the creative.',
				'head'  => array( 'Your own video ads', 'Shared lead services' ),
				'rows'  => array(
					array( 'Who gets the lead', 'Only your clinic', 'Often several clinics' ),
					array( 'Creative', 'Your treatments, your providers, your offer', 'Generic ads' ),
					array( 'Lead questions', 'You choose them', 'Fixed by the provider' ),
					array( 'Cost', 'From $34.97 per video plus your ad spend', 'Per lead, set by the provider' ),
				),
			),
			'steps'    => $steps,
			'industries' => true,
			'related'  => array( array( '/video-production/los-angeles-ca/', 'Video production in Los Angeles' ), array( '/ugc-ad-agency/', 'UGC ad agency' ), array( '/ai-video-ads/', 'AI video ads' ), array( '/video-ad-cost-calculator/', 'Video ad cost calculator' ), array( '/case-studies/lead-generation/', 'Lead generation case studies' ), array( '/what-is-a-vsl/', 'What is a VSL' ), array( '/testimonial-video-ads/', 'Testimonial video ads' ) ),
			'faq'      => array(
				array( 'How much do med spa video ads cost?', 'Our med spa ad videos cost $34.97 each, AI videos $44.97, and a pack of 10 videos $299, with no retainer. Your ad spend on Facebook and Instagram is a separate budget that you set. Running the campaigns for you is quoted on a free call, because it depends on the number of clinics and offers.' ),
				array( 'Which treatments work best in video ads?', 'Treatments with a clear visible result and a simple first step tend to work well, such as Botox, fillers and RF microneedling. Our published med spa campaigns include a $450 Botox offer and an RF microneedling offer across 3 clinics. We test several hooks for each treatment and keep the one with the lowest cost per booking.' ),
				array( 'Do we need to film in the clinic?', 'Not always. Your provider can film short clips on a phone with the shot list we send, or we can use creators and voice-over with B-roll. Real footage of your clinic and your team usually builds the most trust, so we recommend at least one provider video when you can.' ),
				array( 'How fast can med spa ads go live?', 'Most videos are delivered in 24 to 48 hours after the brief is approved. If we also run the ads, the campaign can launch as soon as the ad account, the lead form and your follow-up process are ready, which is usually within a few days.' ),
				array( 'Can you make ads for a med spa marketing agency?', 'Yes. Agencies use us for white label video ads for their med spa clients, delivered without our branding. One of our published case studies is a med spa marketing agency owner who crossed $639,000 in revenue in 2 months. See our page for agency owners for how white label delivery works.' ),
			),
			'src'      => 'med-spa-video-ads',
			'form'     => array( 'Get a free med spa ad plan', 'Tell us about your clinic, treatments and area and we will send a short plan: the videos and hooks we would test first.' ),
		);

		$pages['skincare-video-ads'] = array(
			'pill'     => 'For skincare and beauty brands',
			'h1'       => array( 'Skincare Video Ads', 'for skincare and beauty brands on Meta and TikTok' ),
			'lead'     => 'Million Dollar Media makes skincare video ads that sell: UGC-style reviews, routine and texture videos, before and after style stories and offer ads, delivered in 24 to 48 hours from $34.97 per video, backed by published skincare case studies with revenue and ROAS.',
			'cta'      => 'Get skincare video ads',
			'answer'   => array( 'What are skincare video ads?', 'Skincare video ads are short videos that sell a skincare product by showing it on real skin: the texture, the routine and the result someone noticed. The best ones open with a skin concern, show the product early and end with one offer. We make them from $34.97 per video, with hooks built for testing.' ),
			'facts'    => array(
				'Formats: UGC-style reviews, routine and texture videos, problem and solution ads, offer and bundle ads',
				'Price: from $34.97 per video, 10 videos for $299, 30 videos for $797',
				'Delivery: most videos in 24 to 48 hours',
				'Published skincare results include $115,416 in revenue from $26,271 of ad spend in 20 days',
			),
			'stats'    => array( array( '$115,416', 'revenue from $26,271 ad spend' ), array( '$146,184', 'revenue in 27 days' ), array( '4.39', 'ROAS in 20 days' ), array( '$34.97', 'per video, no retainer' ) ),
			'tabs'     => array( 'eCom Brands' ),
			'vlabel'   => 'E-commerce video ad',
			'vh2'      => 'E-commerce video ads we made',
			'vsub'     => 'DTC and beauty brand ads from our portfolio.',
			'cards_h'  => 'Skincare results from our case studies',
			'proof'    => array(
				array( '$115,416', '4.39 ROAS', 'From $26,271 of ad spend in 20 days for a skincare brand.' ),
				array( '$146,184', '3.64 ROAS', 'In 27 days on $40,124 of ad spend, 957 units at a $152.75 average order.' ),
				array( '€118K', 'first month', 'For a UK skincare brand in the first month we scaled it.' ),
				array( '$312,800', '4.2x ROAS', 'Scaled for a skincare client, as shown in the case study.' ),
			),
			'cards2_h' => 'Skincare video ads we make',
			'cards'    => array(
				array( 'UGC-style reviews', 'A creator applies the product and says what changed for her skin.', '/ugc-ads-examples/', 'UGC ads examples' ),
				array( 'Routine and texture videos', 'Close-ups of the texture and where the product fits in a routine.', '', '' ),
				array( 'Problem and solution ads', 'Open on the concern, show the product working, end with the offer.', '/product-video-ads/', 'Product video ads' ),
				array( 'Offer and bundle ads', 'Launches, bundles and seasonal sales such as Black Friday.', '', '' ),
			),
			'body'     => array(
				array( 'Who are skincare video ads for?', '<p>Skincare and beauty brands selling online, from Shopify stores to brands also sold in retail, that run or want to run Facebook, Instagram or TikTok ads and need more creatives than their team can make. They fit brands with a clear hero product and proof such as reviews.</p>' ),
				array( 'What makes a skincare video ad sell?', '<ul><li><b>Real skin, real texture.</b> Close-ups build trust faster than polished studio shots.</li><li><b>One concern per ad.</b> Dryness, breakouts or fine lines, not all of them at once.</li><li><b>Honest claims.</b> Show what the product does and avoid medical promises.</li><li><b>Many hooks.</b> Keep the body of the ad and test several openings. See our <a href="/video-ad-hooks/">video ad hooks</a>.</li></ul>' ),
				array( 'Skincare results, one sentence each', '<ul><li>A skincare brand made $115,416 from $26,271 of ad spend in 20 days, a 4.39 ROAS (<a href="' . $cs . '26271-spent-115416-generated-4-39-roas-this-skincare-brand-crushed-it/">case study</a>).</li><li>A skincare client made $146,184.29 in 27 days on $40,123.73 of ad spend, with 957 units sold (<a href="' . $cs . 'q4-is-here-and-its-the-biggest-money-making-season-of-the-year/">case study</a>).</li><li>A UK skincare brand reached €118K in the first month we scaled it (<a href="' . $cs . '118k-in-our-first-month-scaling-this-uk-skincare-brand/">case study</a>).</li></ul><p>All numbers come from the brands\' dashboards or screen recordings. Results depend on the product, offer and budget.</p>' ),
			),
			'cases'    => array( 'cat' => 'ecom', 'niche' => 'Beauty & Skincare', 'title' => 'Skincare and beauty case studies', 'subtitle' => 'Revenue and ROAS from the brands\' own dashboards.' ),
			'compare'  => array(
				'h2'    => 'Skincare video ads vs. polished brand videos',
				'intro' => 'Brand videos build the look of the brand. Performance video ads are built to sell and to be tested.',
				'head'  => array( 'Performance video ads', 'Polished brand videos' ),
				'rows'  => array(
					array( 'Goal', 'Purchases and ROAS', 'Brand image' ),
					array( 'Style', 'Native to the feed, real skin', 'Studio look' ),
					array( 'Versions', 'Several hooks per idea', 'One final cut' ),
					array( 'Cost', 'From $34.97 per video', 'Quoted per production' ),
				),
			),
			'steps'    => $steps,
			'industries' => false,
			'related'  => array( array( '/ecommerce-video-ads/', 'Ecommerce video ads' ), array( '/supplement-video-ads/', 'Supplement video ads' ), array( '/product-video-ads/', 'Product video ads guide' ), array( '/ugc-ad-agency/', 'UGC ad agency' ), array( '/video-ad-cost-calculator/', 'Video ad cost calculator' ), array( '/portfolio/', 'Video ad examples' ), array( '/video-ad-production/', 'Video ad production' ), array( '/testimonial-video-ads/', 'Testimonial video ads' ), array( '/social-media-video-production/', 'Social media video production' ) ),
			'faq'      => array(
				array( 'How much do skincare video ads cost?', 'Our skincare ad videos cost $34.97 each, AI videos $44.97, 10 videos $299 and 30 videos $797, with no retainer. Your ad spend is a separate budget. Most brands start with 10 videos so they can test several hooks on the same product before scaling the winner.' ),
				array( 'Do skincare ads need real creators?', 'Real skin and real application usually sell skincare best, so most of our skincare ads use UGC creators or footage of real customers. AI videos work for explainers and offer ads, but we do not use them to fake results on skin. We will tell you which format fits each angle.' ),
				array( 'Which platforms work best for skincare video ads?', 'Most of our skincare case study results come from Facebook and Instagram (Meta). We deliver every video in 9:16 for Reels, Stories and TikTok and in 1:1 or 4:5 for the feed, so the same creative can run on TikTok and YouTube Shorts as well.' ),
				array( 'Can you make before and after skincare ads?', 'We can show a real customer\'s story and real footage, but we avoid claims the brand cannot support and edited results. Platforms also restrict some before and after formats, so we build the story around the routine and the customer\'s own words instead.' ),
				array( 'How many skincare ads should we test each month?', 'Brands that scale usually test new hooks every week. A practical start is 10 videos on one hero product: three to five hooks on the strongest angle, plus a few formats such as a review, a texture video and an offer ad. Keep the winners and make new versions of them.' ),
			),
			'src'      => 'skincare-video-ads',
			'form'     => array( 'Get skincare video ads', 'Tell us about your brand and hero product and we will send a short plan: the formats and hooks we would test first.' ),
		);

		$pages['supplement-video-ads'] = array(
			'pill'     => 'For supplement brands',
			'h1'       => array( 'Supplement Video Ads', 'for supplement brands that sell online' ),
			'lead'     => 'Million Dollar Media makes supplement video ads for Shopify and DTC brands: UGC-style reviews, ingredient explainers, daily routine videos and offer ads, delivered in 24 to 48 hours from $34.97 per video, backed by published supplement case studies.',
			'cta'      => 'Get supplement video ads',
			'answer'   => array( 'What are supplement video ads?', 'Supplement video ads are short videos that sell a supplement by showing who it is for, how it fits into a day and why buyers trust it. The best ones open with a goal the viewer has, show the product early, add proof such as reviews and end with one offer. We make them from $34.97 per video.' ),
			'facts'    => array(
				'Formats: UGC-style reviews, ingredient explainers, routine videos, offer and subscription ads',
				'Price: from $34.97 per video, 10 videos for $299, 30 videos for $797',
				'Delivery: most videos in 24 to 48 hours',
				'Published supplement results include $62,182 in 7 days at a 4.50 ROAS',
			),
			'stats'    => array( array( '$62,182', 'in 7 days' ), array( '4.50', 'ROAS on that campaign' ), array( '$52,000', 'at a 4.51x ROAS' ), array( '$34.97', 'per video, no retainer' ) ),
			'tabs'     => array( 'eCom Brands', 'Fitness' ),
			'vlabel'   => 'E-commerce video ad',
			'vh2'      => 'E-commerce video ads we made',
			'vsub'     => 'DTC, fitness and supplement brand ads from our portfolio.',
			'cards_h'  => 'Supplement results from our case studies',
			'proof'    => array(
				array( '$62,182', '4.50 ROAS', 'In 7 days for a high-ticket supplement brand.' ),
				array( '$52,000', '4.51x ROAS', 'By day 17 with a new supplement client.' ),
				array( '$71,788', '4.09x ROAS', 'Scaled for a supplement brand on Meta.' ),
				array( '$192,000', 'per month', 'At a 4.7x ROAS for a supplement brand.' ),
			),
			'cards2_h' => 'Supplement video ads we make',
			'cards'    => array(
				array( 'UGC-style reviews', 'A real-looking customer explains why they take it and what they noticed.', '/ugc-ads-examples/', 'UGC ads examples' ),
				array( 'Ingredient explainers', 'What is inside and why, in plain words, with on-screen text.', '', '' ),
				array( 'Routine videos', 'Where the product fits in a morning, workout or evening routine.', '', '' ),
				array( 'Offer and subscription ads', 'Bundles, first-order offers and subscribe-and-save messages.', '', '' ),
			),
			'body'     => array(
				array( 'Who are supplement video ads for?', '<p>Supplement and wellness brands selling online, including Shopify and DTC brands, that run Meta or TikTok ads and need a steady flow of new creatives. They fit brands that can back their messages with reviews and that want to test hooks and offers every week.</p>' ),
				array( 'What makes a supplement video ad sell?', '<ul><li><b>A goal, not an ingredient list.</b> Lead with what the buyer wants, such as energy or sleep, then explain the product.</li><li><b>Careful claims.</b> Supplement ads must avoid disease and cure claims, so we write to the claims your brand already makes.</li><li><b>Social proof.</b> Reviews and real customers do more than any feature list.</li><li><b>Offer testing.</b> Bundles and subscriptions change results as much as the creative.</li></ul>' ),
				array( 'Supplement results, one sentence each', '<ul><li>A high-ticket supplement brand made $62,182 in 7 days at a 4.50 ROAS (<a href="' . $cs . 'days-like-this-are-why-i-do-this-62182-in-7-days-4-50-roas-high/">case study</a>).</li><li>A new supplement client reached $52,000 at a 4.51x ROAS by day 17 (<a href="' . $cs . 'its-safe-to-say-we-figured-out-how-to-make-a-supplement-brand-print/">case study</a>).</li><li>A supplement brand scaled to $71,788 at a 4.09x ROAS (<a href="' . $cs . '99-of-meta-advertisers-are-burning-money-heres-the-fix/">case study</a>).</li></ul><p>Numbers come from the brands\' dashboards. Results depend on the product, offer and budget.</p>' ),
			),
			'cases'    => array( 'cat' => 'ecom', 'niche' => 'Supplements', 'title' => 'Supplement case studies', 'subtitle' => 'Revenue and ROAS from the brands\' own dashboards.' ),
			'compare'  => array(
				'h2'    => 'Supplement video ads vs. static image ads',
				'intro' => 'Both have a place. Video explains and builds trust; images are cheap to test for offers and retargeting.',
				'head'  => array( 'Video ads', 'Static image ads' ),
				'rows'  => array(
					array( 'Best for', 'Explaining the product and building trust', 'Offers, retargeting and quick tests' ),
					array( 'Price with us', 'From $34.97 per video', 'From $14.97 per image' ),
					array( 'Proof', 'A real person talking about results', 'A quote or a rating on screen' ),
					array( 'Testing', 'Hooks and formats', 'Headlines and offers' ),
				),
			),
			'steps'    => $steps,
			'industries' => false,
			'related'  => array( array( '/ecommerce-video-ads/', 'Ecommerce video ads' ), array( '/skincare-video-ads/', 'Skincare video ads' ), array( '/product-video-ads/', 'Product video ads guide' ), array( '/ai-video-ads/', 'AI video ads' ), array( '/video-ad-cost-calculator/', 'Video ad cost calculator' ), array( '/case-studies/ecommerce/', 'E-commerce case studies' ), array( '/portfolio/', 'Video ad examples' ), array( '/testimonial-video-ads/', 'Testimonial video ads' ) ),
			'faq'      => array(
				array( 'How much do supplement video ads cost?', 'Our supplement ad videos cost $34.97 each, AI videos $44.97, 10 videos $299 and 30 videos $797, with no retainer. Static image ads start at $14.97. Your ad spend is a separate budget that you set, and full ads management is quoted on a free call.' ),
				array( 'Can supplement ads make health claims?', 'Only the claims your brand can support and the platforms allow. Meta and TikTok restrict health claims, so we write around the benefits and claims you already use on your product pages, and we avoid disease, cure and guaranteed result language. Your team approves every script.' ),
				array( 'Which supplement video ad formats work best?', 'UGC-style reviews and routine videos often work well because they look native to the feed and show real use. Ingredient explainers help with products that need more education. We test several formats and hooks on the same offer and keep the one with the best cost per purchase.' ),
				array( 'What are the best platforms for supplement video ads?', 'Most supplement brands start on Facebook and Instagram, then test TikTok and YouTube Shorts with the same creative. All of these play vertical 9:16 video at 1080 x 1920, so one edit covers them. YouTube in-stream needs a 16:9 version. Each platform has its own health claim rules, so check them before launch.' ),
				array( 'Do you work with new supplement brands?', 'Yes. New brands usually start with 10 videos on one hero product to find a winning angle before scaling. One of our published case studies shows a new supplement client reaching $52,000 at a 4.51x ROAS by day 17, though results depend on the product and offer.' ),
				array( 'Do you also run the ads?', 'Yes. You can take the videos only, or let us run the Meta campaigns and testing as well. Most of our supplement case studies come from campaigns where we made the creatives and managed the ads, measuring revenue and ROAS in the store dashboard.' ),
			),
			'src'      => 'supplement-video-ads',
			'form'     => array( 'Get supplement video ads', 'Tell us about your brand and products and we will send a short plan: the formats and hooks we would test first.' ),
		);

		$pages['ai-video-ads'] = array(
			'pill'     => 'AI avatars and AI voice-over',
			'h1'       => array( 'AI Video Ads', 'made by editors, from $44.97 per video' ),
			'lead'     => 'Million Dollar Media makes AI video ads: ads with an AI avatar or AI voice-over, scripted and edited by our team, delivered in 24 to 48 hours. They cost $44.97 per video or $349 for 10, and they let you test many angles without a filming day.',
			'cta'      => 'Get AI video ads',
			'answer'   => array( 'What are AI video ads?', 'AI video ads are video ads where the presenter or the voice is generated by AI instead of filmed. Our editors write the script, choose the avatar or voice, add B-roll, captions and your offer, and deliver versions for each platform. They cost $44.97 per video or $349 for 10 with Million Dollar Media.' ),
			'facts'    => array(
				'Price: $44.97 per AI video, $349 for 10 AI videos ($34.90 each), no retainer',
				'Delivery: most videos in 24 to 48 hours',
				'Length: 45 to 60 seconds, with shorter cuts for testing',
				'Formats: AI avatar presenter, AI voice-over with B-roll, AI image and GIF ads',
			),
			'stats'    => array( array( '$44.97', 'per AI video' ), array( '$349', 'for 10 AI videos' ), array( '24 to 48h', 'typical delivery' ), array( '247', 'published case studies' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Video ad',
			'vh2'      => 'Video ads we produced',
			'vsub'     => 'A mix of filmed, UGC-style and edited ads from our portfolio.',
			'cards_h'  => 'AI video ads we make',
			'cards'    => array(
				array( 'AI avatar ads', 'A realistic AI presenter delivers your script straight to camera.', '', '' ),
				array( 'AI voice-over ads', 'B-roll and product footage with an AI voice and captions.', '/product-video-ads/', 'Product video ads' ),
				array( 'Explainer ads', 'How your product or service works, with motion graphics.', '', '' ),
				array( 'AI images and GIFs', 'AI image ads from $19.97 and AI GIFs from $29.97 for retargeting.', '', '' ),
			),
			'body'     => array(
				array( 'Who are AI video ads for?', '<p>Brands and agencies that need many ad versions quickly, founders who do not want to be on camera, and businesses testing new angles before paying for filmed or UGC videos. They suit explainers, offers and high-volume hook tests better than testimonials, where a real customer is the proof.</p>' ),
				array( 'When do AI video ads work, and when do they not?', '<ul><li><b>They work for</b> testing many hooks fast, explainers, offer ads, multilingual versions and accounts that need fresh creative every week.</li><li><b>They work less well for</b> testimonials and before and after stories, where viewers expect a real person, and for any claim that needs proof on camera.</li><li><b>Our rule:</b> we never use AI to fake a customer review or a result.</li></ul>' ),
				array( 'How much do AI video ads cost?', '<p>$44.97 per AI video or $349 for 10 ($34.90 each). Standard ad videos with stock footage and custom B-roll cost $34.97, so the AI option costs $10 more per video and saves a filming day. See the full breakdown in <a href="/how-much-do-video-ads-cost/">how much video ads cost</a> or try the <a href="/video-ad-cost-calculator/">video ad cost calculator</a>.</p>' ),
			),
			'cases'    => array( 'cat' => 'all', 'title' => 'Results from our video ads', 'subtitle' => 'Real ad accounts, dashboards and screen recordings.' ),
			'compare'  => array(
				'h2'    => 'AI video ads vs. UGC video ads',
				'intro' => 'Many accounts use both: AI for fast tests and explainers, UGC for trust and testimonials.',
				'head'  => array( 'AI video ads', 'UGC video ads' ),
				'rows'  => array(
					array( 'Presenter', 'AI avatar or AI voice', 'A real creator or customer' ),
					array( 'Price with us', '$44.97 per video, $349 for 10', '$34.97 per video, $299 for 10' ),
					array( 'Best for', 'Fast hook tests, explainers, offers', 'Trust, reviews and testimonials' ),
					array( 'Filming', 'None', 'Creator films on a phone' ),
				),
			),
			'steps'    => $steps,
			'industries' => true,
			'related'  => array( array( '/ugc-ad-agency/', 'UGC ad agency' ), array( '/video-ad-agency/', 'Video ad agency' ), array( '/video-ad-hooks/', 'Video ad hooks' ), array( '/video-ad-cost-calculator/', 'Video ad cost calculator' ), array( '/video-ad-agency-vs-freelancer/', 'Agency vs. freelancer' ), array( '/ai-video-marketing-strategies-and-tools/', 'AI video marketing strategies' ), array( '/case-studies/ecommerce/', 'E-commerce case studies' ), array( '/portfolio/', 'Video ad examples' ), array( '/what-is-a-vsl/', 'What is a VSL' ), array( '/animated-video-production/', 'Animated video production' ) ),
			'faq'      => array(
				array( 'How much do AI video ads cost?', 'With Million Dollar Media an AI video ad costs $44.97, or $349 for a pack of 10, which works out to $34.90 per video. There is no retainer. AI image ads start at $19.97 and AI GIF ads at $29.97. Your ad spend on the platforms is a separate budget.' ),
				array( 'Do AI video ads work?', 'They work well for testing many hooks quickly, for explainers and for offer ads, because new versions take minutes instead of a filming day. They work less well for testimonials, where viewers expect a real person. We recommend testing AI versions against UGC versions on the same offer.' ),
				array( 'Are AI avatars allowed on Facebook and TikTok?', 'Yes, AI-generated presenters can run as ads, but the platforms expect honest use. We never use AI to fake a customer review, a testimonial or a result, and we follow each platform\'s labeling settings for AI content when you run the ads.' ),
				array( 'How long does it take to make an AI video ad?', 'Most AI video ads are delivered in 24 to 48 hours after the brief is approved, with revision rounds included. Because there is no filming, new hook versions of a winning AI ad can usually be turned around faster than filmed or UGC videos.' ),
				array( 'Can you make AI ads in other languages?', 'Yes. AI voice-over and AI avatars make it practical to produce the same ad in several languages for testing in new markets. Tell us the markets in the brief and we will plan the versions and captions for each one.' ),
			),
			'src'      => 'ai-video-ads',
			'form'     => array( 'Get AI video ads', 'Tell us about your offer and we will send a short plan: the AI formats and hooks we would test first.' ),
		);

		$pages['ugc-ad-agency'] = array(
			'pill'     => 'UGC-style video ads, done for you',
			'h1'       => array( 'UGC Ad Agency', 'creator-style video ads that sell' ),
			'lead'     => 'Million Dollar Media is a UGC ad agency: we write the scripts, brief the creators, edit the videos into ads and deliver them in 24 to 48 hours from $34.97 per video, with hooks built for testing on Facebook, Instagram and TikTok.',
			'cta'      => 'Get UGC ads',
			'answer'   => array( 'What does a UGC ad agency do?', 'A UGC ad agency turns creator-style videos into ads that sell. It writes hook-first scripts, sources or briefs creators, edits the footage with captions and offers, and delivers several versions for testing. Million Dollar Media does all of this from $34.97 per video, with most videos delivered in 24 to 48 hours.' ),
			'facts'    => array(
				'What you get: script, creator footage or your own footage, editing, captions, several hooks',
				'Price: from $34.97 per video, 10 videos for $299, 30 videos for $797',
				'Delivery: most videos in 24 to 48 hours',
				'Examples: 38 real UGC-style client ads on our <a href="/ugc-ads-examples/">UGC ads examples</a> page',
			),
			'stats'    => array( array( '38', 'UGC ads in our examples library' ), array( '$34.97', 'per video, no retainer' ), array( '24 to 48h', 'typical delivery' ), array( '247', 'published case studies' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'UGC ad',
			'vh2'      => 'UGC-style ads we produced',
			'vsub'     => 'Creator and customer style ads from our portfolio.',
			'cards_h'  => 'UGC ads we make',
			'cards'    => array(
				array( 'Testimonial ads', 'A customer or creator talks about the result in their own words.', '/ugc-ads-examples/', 'UGC ads examples' ),
				array( 'Product demo UGC', 'A creator uses the product on camera in the first seconds.', '/product-video-ads/', 'Product video ads' ),
				array( 'Problem and solution UGC', 'Opens on a frustration and shows the fix.', '', '' ),
				array( 'Founder-led ads', 'The founder or owner speaks to camera, filmed like UGC.', '', '' ),
			),
			'body'     => array(
				array( 'Who is a UGC ad agency for?', '<p>E-commerce brands, local service businesses, SaaS companies and agencies that need a steady flow of creator-style ads and do not want to manage creators, scripts and editing themselves. It fits teams that already run ads and know that fresh creative is what keeps results up.</p>' ),
				array( 'UGC ad agency vs. hiring creators yourself', '<p>Hiring creators directly gives you raw footage. You still need scripts with strong hooks, editing, captions, ad formats and testing. An agency delivers finished ads in several versions. See the 8 hook types we use in <a href="/video-ad-hooks/">video ad hooks</a>, and compare costs in <a href="/video-ad-agency-vs-freelancer/">video ad agency vs. freelancer</a>.</p>' ),
				array( 'How much does a UGC ad agency cost?', '<p>With us, UGC-style ad videos cost $34.97 each, 10 videos $299 and 30 videos $797, with no retainer. Your ad spend is separate. Try the <a href="/video-ad-cost-calculator/">video ad cost calculator</a> to plan a full test budget.</p>' ),
			),
			'cases'    => array( 'cat' => 'all', 'title' => 'Results from our video ads', 'subtitle' => 'Real ad accounts, dashboards and screen recordings.' ),
			'compare'  => array(
				'h2'    => 'UGC ad agency vs. UGC creator platforms',
				'intro' => 'Creator platforms sell footage. An agency sells finished, tested ads.',
				'head'  => array( 'UGC ad agency (Million Dollar Media)', 'Creator platform' ),
				'rows'  => array(
					array( 'Scripts and hooks', 'Written for you', 'Usually you write the brief' ),
					array( 'Editing for ads', 'Included', 'Often extra or not offered' ),
					array( 'Versions for testing', 'Several hooks per idea', 'One video per creator' ),
					array( 'Price', 'From $34.97 per finished ad', 'Per creator video' ),
				),
			),
			'steps'    => $steps,
			'industries' => true,
			'related'  => array( array( '/ugc-ads-examples/', 'UGC ads examples' ), array( '/ai-video-ads/', 'AI video ads' ), array( '/video-ad-hooks/', 'Video ad hooks' ), array( '/skincare-video-ads/', 'Skincare video ads' ), array( '/video-ad-agency-vs-freelancer/', 'Agency vs. freelancer' ), array( '/case-studies/ecommerce/', 'E-commerce case studies' ), array( '/video-ad-production/', 'Video ad production' ), array( '/content-creation-agency/', 'Content creation agency' ), array( '/creative-strategist/', 'Creative strategist' ), array( '/how-to-write-a-video-ad-script/', 'How to write a video ad script' ) ),
			'faq'      => array(
				array( 'What is a UGC ad agency?', 'It is an agency that produces user-generated-content style ads for brands: videos that look like a customer or creator filmed them on a phone. A good one writes the hooks, manages creators, edits the footage into ads and delivers several versions so you can test which one brings the most sales or leads.' ),
				array( 'How much do UGC ads cost?', 'Our UGC-style ad videos cost $34.97 each, 10 for $299 and 30 for $797, with no retainer. That price is for a finished ad, including the script, editing and captions. Your ad spend to run the videos on Facebook, Instagram or TikTok is a separate budget that you set.' ),
				array( 'Do I need to send products to creators?', 'For physical products, the creator needs the product to show it on camera, so we plan shipping in the brief. For services and software, creators can film without a product. You can also send your own customer footage and we edit it into ads.' ),
				array( 'Are UGC ads better than AI video ads?', 'They do different jobs. UGC ads build trust because a real person speaks, which suits reviews and testimonials. AI video ads are faster for testing hooks and explainers. Many accounts run both, and we can make the same angle in each format so the numbers decide.' ),
				array( 'Can I see examples of your UGC ads?', 'Yes. Our UGC ads examples page shows 38 real UGC-style ads we made for clients in different industries, each with its hook, its format and why it works. Our portfolio has more video ads by industry, and the case studies show the results the ads brought, with proof from the ad accounts.' ),
			),
			'src'      => 'ugc-ad-agency',
			'form'     => array( 'Get UGC ads', 'Tell us about your offer and we will send a short plan: the UGC formats and hooks we would test first.' ),
		);

		$pages['video-ad-agency-vs-freelancer'] = array(
			'pill'     => 'Comparison',
			'h1'       => array( 'Video Ad Agency vs Freelancer', 'which is right for your ads?' ),
			'lead'     => 'A freelancer edits the videos you brief. A video ad agency writes the hooks, produces and edits several versions, and helps you test them. This page compares the two on cost, speed, quality control and results, using our published prices.',
			'cta'      => 'Get a free video ad plan',
			'answer'   => array( 'Should I hire a video ad agency or a freelancer?', 'Hire a freelancer if you already have scripts, footage and someone who runs testing, and you need editing at the lowest cost. Hire a video ad agency if you need hooks, production, editing and many versions every week without managing people. With Million Dollar Media, finished ads start at $34.97 per video.' ),
			'facts'    => array(
				'Agency price with us: $34.97 per video, $299 for 10, $797 for 30, no retainer',
				'Freelancer price: set by each freelancer, usually per hour or per video',
				'Agency delivery with us: most videos in 24 to 48 hours',
				'Freelancer delivery: depends on one person\'s schedule',
			),
			'stats'    => array( array( '$34.97', 'per finished video with us' ), array( '24 to 48h', 'typical delivery' ), array( '247', 'published case studies' ), array( '0', 'retainer' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Video ad',
			'vh2'      => 'Video ads we produced',
			'vsub'     => 'Examples from our portfolio.',
			'cards_h'  => 'What each option includes',
			'cards'    => array(
				array( 'Scripts and hooks', 'Agency: written for you. Freelancer: usually you supply them.', '/video-ad-hooks/', 'Video ad hooks' ),
				array( 'Production', 'Agency: creators, AI avatars or B-roll arranged. Freelancer: edits what you send.', '/video-ad-production/', 'Video ad production' ),
				array( 'Versions for testing', 'Agency: several hooks per idea. Freelancer: as many as you pay for.', '', '' ),
				array( 'Backup and speed', 'Agency: a team, so no single point of failure. Freelancer: one person.', '', '' ),
			),
			'body'     => array(
				array( 'When is a freelancer the better choice?', '<ul><li>You already write strong scripts and hooks.</li><li>You have the footage or creators lined up.</li><li>You only need editing, at a steady, low volume.</li><li>Someone on your team runs the ads and the testing.</li></ul>' ),
				array( 'When is a video ad agency the better choice?', '<ul><li>You need new ads every week and do not want to manage people.</li><li>You need hooks and angles, not only editing.</li><li>You want several formats: UGC, AI video, demos, image and GIF ads.</li><li>You want proof the team has done it before: we publish <a href="/case-studies/">247 case studies</a>.</li></ul>' ),
				array( 'What does each option cost?', '<p>Freelancer rates vary by person, so compare them per finished ad, including scripting and revisions. Our prices are published: $34.97 per ad video, $44.97 per AI video, 10 videos for $299 and 30 for $797, with scripts, editing and captions included. Use the <a href="/video-ad-cost-calculator/">video ad cost calculator</a> to compare a full month.</p>' ),
				array( 'How to choose any video ad provider', '<ol><li>Ask for published results with ad spend, not only a showreel.</li><li>Ask how many hooks they write per idea.</li><li>Check the delivery time on a normal week.</li><li>Compare price per finished ad, not per hour.</li><li>Ask who owns the files and the usage rights.</li></ol>' ),
			),
			'cases'    => array( 'cat' => 'all', 'title' => 'Results from our video ads', 'subtitle' => 'Real ad accounts, dashboards and screen recordings.' ),
			'compare'  => array(
				'h2'    => 'Video ad agency vs. freelancer at a glance',
				'intro' => 'Based on how we work and what clients tell us they had before. Freelancers differ, so check each one.',
				'head'  => array( 'Video ad agency (Million Dollar Media)', 'Freelance editor' ),
				'rows'  => array(
					array( 'Price', 'From $34.97 per finished video, published', 'Set per person, per hour or per video' ),
					array( 'Scripts and hooks', 'Included', 'Usually not included' ),
					array( 'Turnaround', '24 to 48 hours for most videos', 'Depends on one schedule' ),
					array( 'Formats', 'UGC, AI video, demos, VSLs, image and GIF ads', 'Depends on the person' ),
					array( 'Results you can check', '247 published case studies', 'Ask for examples' ),
				),
			),
			'steps'    => $steps,
			'industries' => false,
			'related'  => array( array( '/video-ad-agency/', 'Video ad agency' ), array( '/ugc-ad-agency/', 'UGC ad agency' ), array( '/how-much-do-video-ads-cost/', 'How much video ads cost' ), array( '/video-ad-cost-calculator/', 'Video ad cost calculator' ), array( '/video-ad-production/', 'Video ad production' ), array( '/creative-strategist/', 'Creative strategist' ), array( '/video-production/', 'Video production company' ) ),
			'faq'      => array(
				array( 'Is a video ad agency more expensive than a freelancer?', 'Not always. Compare the price per finished ad, including scripting, editing, captions and revisions. With us a finished ad video costs $34.97, or $29.90 each in a pack of 10. A freelancer may charge less for editing alone but more once scripts and versions are added.' ),
				array( 'Can I use a freelancer and an agency together?', 'Yes. Some brands keep a freelancer for quick edits and use an agency for new angles, hooks and production. The important part is that one person owns the testing plan, so both sides know which ads are winning and what to make next.' ),
				array( 'What should I ask a video ad freelancer?', 'Ask for ads they made that ran with real spend, how they write hooks, how many revisions are included, how fast they deliver in a normal week, who owns the files and what happens if they are unavailable. Compare the answers with an agency on the same points.' ),
				array( 'How fast does a video ad agency deliver?', 'With Million Dollar Media most videos are delivered 24 to 48 hours after the brief is approved, with revision rounds included. Because a team works on the account, delivery does not stop when one person is busy or away, and revision rounds are included before anything goes live.' ),
				array( 'Do agencies run the ads too?', 'Many do. With us you can take the creative only, or let us run the media buying and testing as well. A freelancer editor usually delivers files only, so someone on your side has to run and judge the ads.' ),
			),
			'src'      => 'video-ad-agency-vs-freelancer',
			'form'     => array( 'Get a free video ad plan', 'Tell us about your offer and we will send a short plan: the formats and hooks we would test first.' ),
		);

		$pages['video-ad-cost-calculator'] = array(
			'pill'     => 'Free tool',
			'h1'       => array( 'Video Ad Cost Calculator', 'plan your production and ad spend' ),
			'lead'     => 'Estimate what a video ad test costs: production for the number of videos you want plus the ad spend to run them. Production prices are our published prices; the ad budget and target cost per result are yours.',
			'cta'      => 'Use the calculator',
			'answer'   => array( 'How much does it cost to run video ads?', 'Total video ad cost is production plus ad spend. Production with us is $34.97 per video, $299 for 10 or $797 for 30. Ad spend is your daily budget times the number of days. For example, 10 videos ($299) plus $50 a day for 30 days ($1,500) is $1,799 in total.' ),
			'facts'    => array(
				'Formula: total cost = production cost + (daily budget x days)',
				'Production: packs of 30 ($797) and 10 ($299) first, then single videos at $34.97',
				'AI videos: packs of 10 ($349), then single AI videos at $44.97',
				'Results at your target cost: ad spend divided by your target cost per lead or sale',
			),
			'prices_h' => 'Prices the calculator uses',
			'tool'     => 'mdm_calc_html',
			'stats'    => array( array( '$34.97', 'per ad video' ), array( '$299', 'for 10 videos' ), array( '$797', 'for 30 videos' ), array( '$44.97', 'per AI video' ) ),
			'tabs'     => array( 'All' ),
			'vlabel'   => 'Video ad',
			'vh2'      => 'Video ads we produced',
			'vsub'     => 'Examples of what the budget buys.',
			'cards_h'  => 'How to lower your video ad cost',
			'cards'    => array(
				array( 'Buy in packs', 'Ten videos cost $29.90 each instead of $34.97; thirty cost $26.57 each.', '', '' ),
				array( 'Test hooks, not whole new ads', 'Change the first 3 seconds and keep the body. It is the cheapest test.', '/video-ad-hooks/', 'Video ad hooks' ),
				array( 'Cut losers fast', 'Move budget to the versions with the lowest cost per result.', '', '' ),
				array( 'Follow up fast', 'For lead ads, calling leads within minutes lowers the cost per booked job.', '', '' ),
			),
			'body'     => array(
				array( 'How to use the calculator', '<ol><li>Pick the type of video: an ad video at $34.97 or an AI video at $44.97.</li><li>Enter how many videos you want. Packs are applied for you: 10 for $299, 30 for $797, or 10 AI videos for $349.</li><li>Enter your daily ad budget and the number of days the ads will run.</li><li>Optional: enter your target cost per lead or per sale to see how many results that budget buys at that target.</li><li>Read the total: production plus ad spend. Change the inputs to compare plans, then send us the plan you like.</li></ol>' ),
				array( 'The formula', '<p><b>Total cost = production cost + ad spend.</b> Production cost uses the cheapest mix of our published packs: 30 videos for $797, 10 videos for $299, single videos at $34.97 (AI videos: 10 for $349, single at $44.97). Ad spend = daily budget x number of days. If you enter a target cost per lead or sale, the calculator shows ad spend divided by that number.</p>' ),
				array( 'Worked example', '<p>A brand wants to test 10 ad videos for one month at $50 a day.</p><ul><li>Production: 1 pack of 10 videos = $299</li><li>Ad spend: $50 x 30 days = $1,500</li><li>Total: $1,799</li><li>If the target cost per lead is $20: $1,500 / $20 = 75 leads at that target</li></ul><p>The $20 target is an example input, not a forecast. Your real cost per lead depends on your offer, market and follow-up.</p>' ),
				array( 'What real campaigns spent', '<p>For reference, from our published case studies: an HVAC campaign got <a href="/case-study/326-hvac-leads-in-just-26-days-its-11am-est-on-a-sunday-and-weve/">326 leads at $5.57 per lead</a>, a New Jersey HVAC company collected <a href="/case-study/new-jersey-hvac-client-case-study-36444-cash-collected-with-roas-19-63/">$36,444 on $1,956 of ad spend</a>, and a skincare brand made <a href="/case-study/26271-spent-115416-generated-4-39-roas-this-skincare-brand-crushed-it/">$115,416 from $26,271</a>. Read <a href="/how-much-do-video-ads-cost/">how much video ads cost</a> for the full guide.</p>' ),
			),
			'cases'    => array( 'cat' => 'all', 'title' => 'Results from our video ads', 'subtitle' => 'Real ad accounts, dashboards and screen recordings.' ),
			'steps'    => $steps,
			'industries' => false,
			'related'  => array( array( '/how-much-do-video-ads-cost/', 'How much video ads cost' ), array( '/video-ad-agency/', 'Video ad agency' ), array( '/ai-video-ads/', 'AI video ads' ), array( '/ugc-ad-agency/', 'UGC ad agency' ), array( '/video-ad-agency-vs-freelancer/', 'Agency vs. freelancer' ), array( '/case-studies/lead-generation/', 'Lead generation case studies' ), array( '/what-is-a-vsl/', 'What is a VSL' ), array( '/video-production/', 'Video production company' ), array( '/sizzle-reel/', 'Sizzle reel editing' ), array( '/animated-video-production/', 'Animated video production' ), array( '/how-long-should-a-video-ad-be/', 'How long should a video ad be' ) ),
			'faq'      => array(
				array( 'How is the video ad cost calculated?', 'The calculator adds production and ad spend. Production uses our published packs in the cheapest order: 30 videos for $797, then 10 for $299, then single videos at $34.97. AI videos use 10 for $349, then $44.97 each. Ad spend is your daily budget multiplied by the number of days.' ),
				array( 'How many video ads should I start with?', 'Most accounts start with 3 to 10 versions of the same offer with different hooks. Ten videos cost $299 with us, which is $29.90 each, and gives enough versions to find a winner. Then make new versions of the winner instead of starting from scratch.' ),
				array( 'How much ad spend do I need for a test?', 'Enough to judge each version on cost per lead or cost per sale, which depends on your offer price and market. The calculator lets you try different daily budgets and days. Our case studies show real budgets, from $606 for a 5-day HVAC test to much larger e-commerce campaigns.' ),
				array( 'Does the calculator predict my results?', 'No. It shows what your plan costs and, if you enter a target cost per lead or sale, how many results that target would give. Real results depend on the offer, the market, the creative and the follow-up, so treat the output as a budget plan, not a forecast.' ),
				array( 'How much does it cost to run video ads to promote a sale?', 'Add the videos to the ad spend for the length of the sale. For example, 3 ad videos ($104.91) plus $50 a day for a 7-day sale ($350) is $454.91 in total. Put your own numbers in the calculator to compare a shorter or longer sale.' ),
				array( 'Is there a minimum spend for video ads?', 'Each ad platform sets its own minimum daily budget, and it changes with the currency and the campaign objective, so check the budget field when you build the campaign. On the production side there is no minimum with us: one ad video is $34.97 and there is no retainer.' ),
				array( 'How do I work out the cost per 3-second video view?', 'Divide the ad spend by the number of 3-second video views your ads manager reports. For example, $100 spent for 10,000 three-second views is $0.01 per view. Views show attention, so judge the video on cost per lead or sale as well.' ),
				array( 'Can I use this as a video production cost estimator?', 'Yes. Pick the number and type of videos and the calculator estimates your production cost from our published prices, then adds the ad spend you plan to test with. It covers our ad videos and AI videos. Larger programs are quoted on a free call.' ),
				array( 'Are these the real prices?', 'Yes. The calculator uses the prices published on our site: $34.97 per ad video, $44.97 per AI video, $299 for 10 videos, $349 for 10 AI videos and $797 for 30 videos, with no retainer. Larger programs and ads management are quoted on a free call.' ),
			),
			'src'      => 'video-ad-cost-calculator',
			'form'     => array( 'Get a free video ad plan', 'Tell us your budget and offer and we will send a short plan: how many videos and which hooks we would test first.' ),
		);

		return $pages;
	},
	15
);

// The calculator is a free web tool: WebApplication schema next to the page's FAQ and breadcrumb data.
add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( ! is_array( $data ) || ! is_page( 'video-ad-cost-calculator' ) ) {
			return $data;
		}
		$data['mdmCalc'] = array(
			'@type'               => 'WebApplication',
			'name'                => 'Video ad cost calculator',
			'url'                 => home_url( '/video-ad-cost-calculator/' ),
			'applicationCategory' => 'BusinessApplication',
			'operatingSystem'     => 'Any (web browser)',
			'offers'              => array( '@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD' ),
			'publisher'           => array( '@id' => home_url( '/#organization' ) ),
		);
		return $data;
	},
	120
);
