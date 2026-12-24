<?php
/**
 * [mdm_pricing] - The old "Special Launch Pricing" plans (Image / Video / GIF)
 * in the new style. Same WooCommerce products and checkout links, with a
 * working quantity selector.
 *
 * Change plans from code: add_filter( 'mdm_pricing_plans', function ( $plans ) { ... } );
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'mdm_pricing', 'mdm_shortcode_pricing' );

function mdm_default_pricing_plans() {
	return array(
		array(
			'name'     => 'Image',
			'unit'     => 'per image',
			'price'    => '14.97',
			'product'  => 343,
			'badge'    => '',
			'features' => array( 'Attention-grabbing visual elements', 'Custom designs that reflect your brand', 'Dedicated graphic designer', 'High-quality visuals for impact', 'Fast turnaround (24–48 hrs per image)' ),
			'options'  => array(
				array( 'AI Image', '19.97', 4977, 'per AI image', array( 'AI-generated visuals built from your offer', 'Custom designs that reflect your brand', 'Dedicated graphic designer', 'High-quality visuals for impact', 'Fast turnaround (24–48 hrs per image)' ) ),
				array( '30 Images', '197', 426, 'for 30 images ($6.57 each)', null ),
			),
		),
		array(
			'name'     => 'Video',
			'unit'     => 'per video',
			'price'    => '34.97',
			'product'  => 427,
			'badge'    => 'Most popular',
			'features' => array( '45–60 second videos', 'Royalty-free stock audio & video', 'Stock footage & custom B-roll', 'Lower-third titles and transitions', 'Dedicated video editor', 'Fast turnaround (24–48 hrs per video)' ),
			'options'  => array(
				array( 'AI Video', '44.97', 4978, 'per AI video', array( '45–60 second AI videos', 'AI avatar or AI voice-over', 'Stock footage & custom B-roll', 'Lower-third titles and transitions', 'Dedicated video editor', 'Fast turnaround (24–48 hrs per video)' ) ),
				array( '30 Videos', '797', 431, 'for 30 videos ($26.57 each)', null ),
			),
		),
		array(
			'name'     => 'GIF',
			'unit'     => 'per GIF',
			'price'    => '24.97',
			'product'  => 432,
			'badge'    => '',
			'features' => array( 'Loop-perfect animations', 'Strategic messaging in seconds', 'Branded motion graphics', 'Perfect for retargeting & warm audiences', 'Fast turnaround (24–48 hrs per GIF)', 'Dedicated account manager' ),
			'options'  => array(
				array( 'AI GIF', '29.97', 4979, 'per AI GIF', array( 'AI-animated, loop-perfect GIFs', 'Strategic messaging in seconds', 'Branded motion graphics', 'Perfect for retargeting & warm audiences', 'Fast turnaround (24–48 hrs per GIF)', 'Dedicated account manager' ) ),
				array( '30 GIFs', '447', 436, 'for 30 GIFs ($14.90 each)', null ),
			),
		),
		array(
			'name'     => '10 Videos',
			'unit'     => 'for 10 videos ($29.90 each)',
			'price'    => '299',
			'product'  => 4956,
			'badge'    => 'Best value',
			'features' => array( '10 done-for-you ad videos', '45–60 second videos', 'Hook & angle testing built in', 'Stock footage & custom B-roll', 'Dedicated video editor', 'Fast turnaround (24–48 hrs per video)' ),
			'options'  => array(
				array( '10 AI Videos', '349', 4980, 'for 10 AI videos ($34.90 each)', array( '10 done-for-you AI video ads', 'AI avatar or AI voice-over', 'Hook & angle testing built in', 'Stock footage & custom B-roll', 'Dedicated video editor', 'Fast turnaround (24–48 hrs per video)' ) ),
			),
		),
	);
}

function mdm_shortcode_pricing( $atts ) {
	$atts = shortcode_atts(
		array(
			'eyebrow'   => '🔥 Special launch pricing',
			'title'     => 'Pay per creative. Scale when it',
			'highlight' => 'works.',
			'subtitle'  => 'No retainers, no lock-ins. Order exactly what you need and get it back in 24–48 hours.',
			'checkout'  => home_url( '/checkout/' ),
			'quote_title' => 'Need 10+ creatives or a full done-for-you package?',
			'quote_text'  => 'Get custom pricing for monthly volume, bundles and ads management. Book a free 15-minute call and we will build a plan around your budget.',
			'quote_cta'   => 'Get custom pricing',
			'points'    => 'Delivered in 24–48 hours|Half the cost of agencies|Fully done-for-you|Instant AI-led support|12+ years of experience|$100M+ in client results',
		),
		$atts,
		'mdm_pricing'
	);
	$plans  = apply_filters( 'mdm_pricing_plans', mdm_default_pricing_plans() );
	$points = MDM_Sections::split_list( $atts['points'] );
	$icons  = array( '⏱', '💸', '🤝', '🤖', '🏆', '📈' );

	ob_start();
	echo MDM_Sections::assets(); // phpcs:ignore WordPress.Security.EscapeOutput
	?>
	<section class="mdm-pricing" data-mdm-reveal data-mdm-pricing id="pricing">
		<div class="mdm-pricing__head">
			<span class="mdm-eyebrow mdm-eyebrow--plain mdm-rise" style="--d:0s"><?php echo esc_html( $atts['eyebrow'] ); ?></span>
			<h2 class="mdm-display mdm-pricing__title">
				<?php echo MDM_Sections::split_words( $atts['title'] ); // phpcs:ignore ?>
				<span class="mdm-pill"><span class="mdm-pill__bg"></span><span class="mdm-pill__text"><?php echo esc_html( $atts['highlight'] ); ?></span></span>
			</h2>
			<p class="mdm-lead mdm-rise" style="--d:.5s"><?php echo esc_html( $atts['subtitle'] ); ?></p>
		</div>

		<div class="mdm-pricing__grid">
			<?php foreach ( $plans as $i => $p ) :
				$base = add_query_arg( array( 'add-to-cart' => (int) $p['product'] ), $atts['checkout'] );
				?>
				<article class="mdm-plan<?php echo $p['badge'] ? ' mdm-plan--hot' : ''; ?>" style="--i:<?php echo (int) $i; ?>" data-price="<?php echo esc_attr( $p['price'] ); ?>">
					<?php if ( $p['badge'] ) : ?><span class="mdm-plan__badge"><?php echo esc_html( $p['badge'] ); ?></span><?php endif; ?>
					<p class="mdm-plan__name"><?php echo esc_html( $p['name'] ); ?></p>
					<?php if ( ! empty( $p['options'] ) ) :
						$opts = array_merge( array( array( $p['name'], $p['price'], $p['product'], $p['unit'], $p['features'] ) ), $p['options'] );
						?>
						<label class="mdm-plan__opt"><span class="screen-reader-text"><?php echo esc_html( 'Choose a ' . $p['name'] . ' package' ); ?></span>
							<select data-plan-opt>
								<?php foreach ( $opts as $o ) : ?>
									<option value="<?php echo (int) $o[2]; ?>" data-price="<?php echo esc_attr( $o[1] ); ?>" data-unit="<?php echo esc_attr( $o[3] ); ?>" data-base="<?php echo esc_url( add_query_arg( array( 'add-to-cart' => (int) $o[2] ), $atts['checkout'] ) ); ?>" data-features="<?php echo esc_attr( wp_json_encode( $o[4] ? $o[4] : $p['features'] ) ); ?>"><?php echo esc_html( $o[0] . ' · $' . $o[1] ); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
					<?php endif; ?>
					<p class="mdm-plan__price"><sup>$</sup><span data-plan-total><?php echo esc_html( $p['price'] ); ?></span></p>
					<p class="mdm-plan__unit"><?php echo esc_html( $p['unit'] ); ?></p>
					<ul class="mdm-plan__list">
						<?php foreach ( $p['features'] as $f ) : ?><li><?php echo esc_html( $f ); ?></li><?php endforeach; ?>
					</ul>
					<div class="mdm-plan__buy">
						<div class="mdm-qty" role="group" aria-label="<?php echo esc_attr( 'Quantity, ' . $p['name'] ); ?>">
							<button type="button" data-qty="-1" aria-label="Fewer">−</button>
							<output data-qty-val>1</output>
							<button type="button" data-qty="1" aria-label="More">+</button>
						</div>
						<a class="mdm-plan__cta" data-base="<?php echo esc_url( $base ); ?>" href="<?php echo esc_url( add_query_arg( 'quantity', 1, $base ) ); ?>">
							Buy now <?php echo MDM_Sections::arrow_icon(); // phpcs:ignore ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="mdm-quote mdm-rise" style="--d:.2s">
			<div class="mdm-quote__text">
				<span class="mdm-quote__tag">Bigger orders = lower price</span>
				<h3><?php echo esc_html( $atts['quote_title'] ); ?></h3>
				<p><?php echo esc_html( $atts['quote_text'] ); ?></p>
			</div>
			<div class="mdm-quote__actions">
				<?php echo MDM_Sections::button( $atts['quote_cta'], function_exists( 'mdm_pricing_call_url' ) ? mdm_pricing_call_url() : MDM_Sections::cta_url(), 'mdm-btn--red' ); // phpcs:ignore ?>
				<a class="mdm-quote__wa" href="<?php echo esc_url( MDM_Sections::whatsapp_url( 'Hello Million Dollar Media! I found you on milliondollarmedia.us and want custom pricing for ad creatives.' ) ); ?>" target="_blank" rel="noopener">or message us on WhatsApp →</a>
			</div>
		</div>

		<?php if ( $points ) : ?>
			<div class="mdm-marquee mdm-marquee--wide" aria-label="Why us">
				<div class="mdm-marquee__inner">
					<?php for ( $dup = 0; $dup < 2; $dup++ ) : foreach ( $points as $k => $p ) : ?>
						<span class="mdm-feature"<?php echo $dup ? ' aria-hidden="true"' : ''; ?>><i><?php echo esc_html( $icons[ $k % count( $icons ) ] ); ?></i><?php echo esc_html( $p ); ?></span>
					<?php endforeach; endfor; ?>
				</div>
			</div>
		<?php endif; ?>
	</section>
	<?php
	return ob_get_clean();
}
