<?php
/**
 * [mdm_footer] - Footer: short social links + logo on top, giant wordmark with a
 * bouncing dot, serif tagline, "based in" note with a live ticking clock,
 * then link columns, a "Stay in the loop" signup and big social rows that fill on hover.
 *
 * Put it in an Elementor Footer template (Shortcode widget):
 * [mdm_footer accent="#ED1C24" city="New York" timezone="America/New_York"]
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'mdm_footer', 'mdm_shortcode_footer' );

function mdm_shortcode_footer( $atts ) {
	$atts = shortcode_atts(
		array(
			'accent'       => '#ED1C24',
			'line1'        => 'Million Dollar',
			'line2'        => 'Media',
			'tagline_1'    => 'The Ad Creative',
			'tagline_2'    => 'Agency',
			'based'        => 'We create ads for clients worldwide and work remotely.',
			'timezone'     => 'America/New_York',
			'tz_label'     => 'Timezone (EST)',
			'col1_links'   => 'Home:/|About Us:/our-story/|Services:/#reel|Case Studies:/case-studies/|Pricing:/#pricing|FAQ:/#faq|Contact:/contact/',
			'col2_links'   => 'Portfolio:/portfolio/|Video Ad Agency:/video-ad-agency/|Video Marketing Agency:/video-marketing-agency/|Commercial Video Production:/commercial-video-production/|Video Ad Production:/video-ad-production/|UGC Ad Agency:/ugc-ad-agency/|CTV Ads:/ctv-ads/|VSL Production:/vsl-production/|E-commerce Video Ads:/ecommerce-video-ads/|Blogs:/blogs/|UGC Ad Examples:/ugc-ads-examples/|What Is a VSL?:/what-is-a-vsl/|Book a Free Call:/book-your-call/',
			'col3_links'   => 'Video Production Los Angeles:/video-production/los-angeles-ca/|International (UK, AU, CA, DE, UAE):/international/|Roofing Video Marketing:/roofing-video-marketing-services/|HVAC Advertising:/hvac-video-marketing-services/|Plumbing Videos:/plumbing-video-production/|Home Services:/home-service-business/|MVA & Law Firms:/mva/|Real Estate:/real-estate-video-marketing/|Solar Ads:/solar/|SaaS Video:/saas/|Coaches:/strategic-video-marketing-for-coaches/|Agencies (White Label):/agency-owners/',
			'loop_title'   => 'Stay in the loop',
			'loop_text'    => 'Winning hooks, ad breakdowns and case studies, straight to your inbox.',
			'loop_note'    => 'We respect your inbox. No spam, just valuable updates.',
			'loop_action'  => MDM_Sections::cta_url(),
			'email'        => 'vaishali@milliondollarmedia.us',
			'address'      => '30 N Gould St # 58138, Sheridan, WY 82801, USA',
			'logo'         => function_exists( 'mdm_site_logo_url' ) ? mdm_site_logo_url() : '',
		),
		$atts,
		'mdm_footer'
	);

	$socials = array(
		array( 'WA', 'WhatsApp', MDM_Sections::whatsapp_url() ),
	);
	foreach ( mdm_socials() as $s ) {
		if ( 'WhatsApp' === $s[0] ) {
			continue;
		}
		$short     = array( 'Instagram' => 'IG', 'Facebook' => 'FB', 'YouTube' => 'YT', 'LinkedIn' => 'LI', 'X' => 'X', 'TikTok' => 'TT', 'Facebook Group' => 'GROUP' );
		$socials[] = array( isset( $short[ $s[0] ] ) ? $short[ $s[0] ] : $s[0], $s[0], $s[1] );
	}
	$socials[] = array( 'EMAIL', 'Email', 'mailto:' . $atts['email'] );

	// Split the first word so its first "i" can carry the bouncing dot.
	$line1 = esc_html( $atts['line1'] );
	$pos   = stripos( $atts['line1'], 'i' );
	if ( false !== $pos ) {
		$line1 = esc_html( substr( $atts['line1'], 0, $pos ) )
			. '<span class="mdm-ft__i">ı<b class="mdm-ft__dot"></b></span>'
			. esc_html( substr( $atts['line1'], $pos + 1 ) );
	}

	$chev = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4l8 8-8 8" fill="none" stroke="currentColor" stroke-width="3" stroke-dasharray="4 2.2"/></svg>';

	ob_start();
	echo MDM_Sections::assets(); // phpcs:ignore WordPress.Security.EscapeOutput
	?>
	<footer class="mdm-footer" data-mdm-footer data-mdm-reveal style="--accent:<?php echo esc_attr( $atts['accent'] ); ?>">
		<div class="mdm-ft__top">
			<nav class="mdm-ft__short" aria-label="Social">
				<?php foreach ( $socials as $s ) : ?>
					<a href="<?php echo esc_url( $s[2] ); ?>" <?php echo 0 === strpos( $s[2], 'http' ) ? 'target="_blank" rel="noopener"' : ''; ?> aria-label="<?php echo esc_attr( $s[1] ); ?>"><span data-text="<?php echo esc_attr( $s[0] ); ?>"><?php echo esc_html( $s[0] ); ?></span></a>
				<?php endforeach; ?>
			</nav>
			<a class="mdm-ft__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( $atts['logo'] ) : ?>
					<img src="<?php echo esc_url( $atts['logo'] ); ?>" alt="Million Dollar Media">
				<?php else : ?>
					Million Dollar Media
				<?php endif; ?>
			</a>
			<a class="mdm-ft__totop" href="#top" data-mdm-top aria-label="Back to top"><i></i><i></i></a>
		</div>

		<div class="mdm-ft__hero">
			<div class="mdm-ft__brand">
				<h2 class="mdm-ft__word" aria-label="<?php echo esc_attr( $atts['line1'] . ' ' . $atts['line2'] ); ?>">
					<span class="mdm-ft__line" aria-hidden="true"><span class="mdm-ft__in"><?php echo $line1; // phpcs:ignore -- escaped above ?></span></span>
					<span class="mdm-ft__line mdm-ft__line--2" aria-hidden="true">
						<span class="mdm-ft__in"><?php echo esc_html( $atts['line2'] ); ?><sup>®</sup></span>
						<span class="mdm-ft__tag"><span><?php echo esc_html( $atts['tagline_1'] ); ?></span><span><?php echo esc_html( $atts['tagline_2'] ); ?></span></span>
					</span>
				</h2>
			</div>
			<div class="mdm-ft__based mdm-rise" style="--d:.5s">
				<p class="mdm-ft__note"><i></i><?php echo esc_html( $atts['based'] ); ?></p>
				<p class="mdm-ft__mail"><a href="<?php echo esc_url( 'mailto:' . $atts['email'] ); ?>"><?php echo esc_html( $atts['email'] ); ?></a></p>
				<p class="mdm-ft__mail mdm-ft__tel"><a href="tel:+13312843670">+1 (331) 284-3670</a></p>
				<p class="mdm-ft__addr"><?php echo esc_html( $atts['address'] ); ?></p>
				<?php echo function_exists( 'mdm_parent_org_line' ) ? '<p class="mdm-ft__addr mdm-ft__parent">' . mdm_parent_org_line() . '</p>' : ''; // phpcs:ignore ?>
				<p class="mdm-ft__clock" data-tz="<?php echo esc_attr( $atts['timezone'] ); ?>">--:--:--</p>
				<p class="mdm-ft__tz"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M3 12h18M12 3c3 3.5 3 14.5 0 18M12 3c-3 3.5-3 14.5 0 18" fill="none" stroke="currentColor" stroke-width="1.6"/></svg><?php echo esc_html( $atts['tz_label'] ); ?></p>
				<?php echo function_exists( 'mdm_pref_source_button' ) ? '<p class="mdm-ft__gpref">' . mdm_pref_source_button() . '</p>' : ''; // phpcs:ignore ?>
			</div>
		</div>

		<div class="mdm-ft__grid">
			<?php
			// Footer menus (21 Dec 2026): main links stay visible; Services, Industries and Locations are buttons that open on hover or tap.
			// Every link stays in the HTML, so crawlers still find all service, industry and location pages.
			$areas = array();
			if ( function_exists( 'mdm_us_cities' ) ) {
				$cl = array( array( 'Los Angeles, CA', '/video-production/los-angeles-ca/' ) );
				foreach ( mdm_us_cities() as $c ) {
					$cl[] = array( $c['name'] . ', ' . $c['st'], '/video-production/' . $c['slug'] . '/' );
				}
				usort( $cl, static function ( $a, $b ) { return strcmp( $a[0], $b[0] ); } );
				$areas = $cl;
			}
			if ( function_exists( 'mdm_us_states' ) ) {
				foreach ( mdm_us_states() as $sk => $st ) {
					$areas[] = array( $st['name'], '/video-production/' . $sk . '/' );
				}
			}
			$areas[] = array( 'All US locations', '/video-production/' );
			$areas[] = array( 'International (UK, AU, CA, DE, UAE)', '/international/' );
			$main   = array_values( array_filter( mdm_parse_links( $atts['col1_links'] ), static function ( $l ) { return 'Services' !== $l[0]; } ) );
			$groups = array(
				array( 'services', 'Services', mdm_parse_links( $atts['col2_links'] ), 'What we make' ),
				array( 'industries', 'Industries', array_values( array_filter( mdm_parse_links( $atts['col3_links'] ), static function ( $l ) { return 0 !== strpos( $l[1], '/video-production/los-angeles' ) && '/international/' !== $l[1]; } ) ), 'Industries we work with' ),
				array( 'locations', 'Locations', $areas, 'Where we work' ),
			);
			?>
			<div class="mdm-ft__links mdm-ft__links--menu">
				<ul class="mdm-ft__main">
					<?php foreach ( $main as $l ) : ?>
						<li><a href="<?php echo esc_url( $l[1] ); ?>"><?php echo esc_html( $l[0] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
				<div class="mdm-ft__groups">
					<?php foreach ( $groups as $g ) : ?>
						<div class="mdm-ft__grp" data-mdm-grp>
							<button type="button" class="mdm-ft__grpbtn" aria-expanded="false" aria-controls="mdm-ft-<?php echo esc_attr( $g[0] ); ?>"><span><?php echo esc_html( $g[1] ); ?></span><span class="mdm-ft__cnt"><?php echo (int) count( $g[2] ); ?></span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.4"/></svg></button>
							<div class="mdm-ft__panel mdm-ft__panel--<?php echo esc_attr( $g[0] ); ?>" id="mdm-ft-<?php echo esc_attr( $g[0] ); ?>">
								<p class="mdm-ft__panelh"><?php echo esc_html( $g[3] ); ?></p>
								<ul>
									<?php foreach ( $g[2] as $l ) : ?>
										<li><a href="<?php echo esc_url( home_url( $l[1] ) ); ?>"><span><?php echo esc_html( $l[0] ); ?></span><i aria-hidden="true">&rarr;</i></a></li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<script>
			(function(){var gs=document.querySelectorAll('[data-mdm-grp]');gs.forEach(function(g){var b=g.querySelector('button');b.addEventListener('click',function(){var o=!g.classList.contains('is-open');gs.forEach(function(x){x.classList.remove('is-open');x.querySelector('button').setAttribute('aria-expanded','false');});if(o){g.classList.add('is-open');b.setAttribute('aria-expanded','true');}});g.addEventListener('mouseenter',function(){b.setAttribute('aria-expanded','true');});g.addEventListener('mouseleave',function(){if(!g.classList.contains('is-open'))b.setAttribute('aria-expanded','false');});});document.addEventListener('keydown',function(e){if(e.key==='Escape')gs.forEach(function(x){x.classList.remove('is-open');x.querySelector('button').setAttribute('aria-expanded','false');});});document.addEventListener('click',function(e){gs.forEach(function(x){if(!x.contains(e.target)){x.classList.remove('is-open');x.querySelector('button').setAttribute('aria-expanded','false');}});});})();
			</script>

			<div class="mdm-ft__loop">
				<h3><?php echo esc_html( $atts['loop_title'] ); ?></h3>
				<p class="mdm-ft__looptext"><?php echo esc_html( $atts['loop_text'] ); ?></p>
				<p class="mdm-ft__loopnote"><?php echo esc_html( $atts['loop_note'] ); ?></p>
				<form class="mdm-ft__form" action="<?php echo esc_url( $atts['loop_action'] ); ?>" method="get" toolname="start_strategy_call_booking" tooldescription="Open the Million Dollar Media free strategy call booking page with the visitor's email filled in.">
					<label class="screen-reader-text" for="mdm-ft-email">Your email</label>
					<input id="mdm-ft-email" type="email" name="email" placeholder="Your email" required autocomplete="email">
					<button type="submit" aria-label="Subscribe"><?php echo $chev; // phpcs:ignore ?></button>
				</form>
			</div>

			<div class="mdm-ft__rows">
				<?php foreach ( $socials as $s ) : ?>
					<a href="<?php echo esc_url( $s[2] ); ?>" <?php echo 0 === strpos( $s[2], 'http' ) ? 'target="_blank" rel="noopener"' : ''; ?>>
						<span><?php echo esc_html( $s[1] ); ?></span><?php echo $chev; // phpcs:ignore ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="mdm-ft__bottom">
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Million Dollar Media</span>
			<span>All rights reserved.</span>
		</div>
	</footer>
	<?php
	return ob_get_clean();
}
