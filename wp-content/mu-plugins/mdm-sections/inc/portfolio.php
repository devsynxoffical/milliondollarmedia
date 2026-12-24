<?php
/**
 * /portfolio/: crawlable text about the video ad examples (the page was ~96 words of tab labels),
 * built from the portfolio's own categories and counts plus facts already published on the site.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Questions shown on /portfolio/ and used for its FAQPage schema. */
function mdm_portfolio_faq() {
	return array(
		array( 'What makes a good video ad?', 'A hook in the first seconds that names the viewer and their problem, one clear offer, captions for people watching with the sound off, real footage or real customers instead of stock clips, and a single call to action. That is the pattern behind the examples on this page.' ),
		array( 'How much does a video ad cost?', 'Our video ads start at $34.97 per video with no retainer, and 10 videos cost $299. Images start at $14.97 and GIFs at $24.97. Full done-for-you programs with ad management are quoted on a free strategy call.' ),
		array( 'How fast can you make a video ad?', 'Most videos are delivered in 24 to 48 hours, with revision rounds included before anything goes live.' ),
		array( 'Can you make video ads for my industry?', 'Yes. The categories above are the industries we produce for most often, and our case studies show the results those ads produced. If your industry is not listed, we start from what already converts in a similar market.' ),
		array( 'Where can I see video ad examples that worked?', 'Every example on this page is a real client ad. Our case studies show what ads like these produced, with the ad spend and the result from the ad account, dashboard or CRM: 124 lead generation campaigns and 123 e-commerce brands.' ),
		array( 'What are good examples of digital marketing video ads?', 'The formats that work most often in paid social are UGC-style testimonials, founder or expert videos, short hook-led ads for Reels, TikTok and YouTube Shorts, and longer video sales letters for cold traffic. This page has real examples of each, filtered by industry.' ),
	);
}

function mdm_portfolio_text_html() {
	$tabs  = function_exists( 'mdm_portfolio_tab_videos' ) ? mdm_portfolio_tab_videos() : array();
	$links = array(
		'Roofing'      => '/roofing-video-marketing-services/',
		'HVAC'         => '/hvac-video-marketing-services/',
		'Solar'        => '/solar/',
		'MVA'          => '/mva/',
		'SAAS'         => '/saas/',
		'Agency Owner' => '/agency-owners/',
		'Electrician'  => '/home-service-business/',
		'Coaching'     => '/strategic-video-marketing-for-coaches/',
		'eCom Brands'  => '/case-studies/ecommerce/',
		'VSL'          => '/what-is-a-vsl/',
	);
	$all   = array();
	$rows  = '';
	foreach ( $tabs as $name => $urls ) {
		if ( 'All' === $name || ! $urls ) {
			continue;
		}
		$all   = array_merge( $all, $urls );
		$label = esc_html( $name ) . ' <span>' . (int) count( $urls ) . ' video' . ( 1 === count( $urls ) ? '' : 's' ) . '</span>';
		$rows .= isset( $links[ $name ] ) ? '<li><a href="' . esc_url( home_url( $links[ $name ] ) ) . '">' . $label . '</a></li>' : '<li>' . $label . '</li>';
	}
	$total = count( array_unique( $all ) );
	$faq   = mdm_portfolio_faq();
	ob_start();
	?>
	<section class="mdm-pftext">
		<div class="mdm-pftext__in">
			<div class="mdm-pftext__intro">
				<span class="mdm-niche__pill">About these examples</span>
				<h2 class="mdm-pftext__h2">Real video ads we made for clients</h2>
				<p><b>In short:</b> these video ad examples are <?php echo (int) $total; ?> real ads we made for clients in <?php echo (int) max( 0, count( $tabs ) - 1 ); ?> industries, from roofing and HVAC to SaaS and personal injury law. Each one follows the same pattern: a hook in the first seconds, one offer, captions for sound-off viewing and a single call to action. Filter by industry and play any ad.</p>
				<p>Every video on this page is a real ad we scripted, edited or produced for a client: <?php echo (int) $total; ?> examples across <?php echo (int) max( 0, count( $tabs ) - 1 ); ?> industries, including UGC-style testimonials, founder and expert videos, VSLs and short-form ads for Facebook, Instagram, TikTok and YouTube Shorts.</p>
				<p>Use the tabs to filter by industry, or tap any video to play it. To see what these ads achieved, open the <a href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>">case studies</a>, where each result comes with the ad account, dashboard or CRM proof. Looking for talking-head creator ads? Browse our <a href="<?php echo esc_url( home_url( '/ugc-ads-examples/' ) ); ?>">UGC ad examples</a> with the hook each one opens with, or see how our <a href="<?php echo esc_url( home_url( '/video-ad-agency/' ) ); ?>">video ad agency</a> works and our <a href="<?php echo esc_url( home_url( '/ecommerce-video-ads/' ) ); ?>">e-commerce video ads</a> for DTC brands.</p>
				<h3>Types of video ad examples on this page</h3>
				<ul>
					<li><b>UGC-style testimonials:</b> a customer or creator talking to the camera about the result they got.</li>
					<li><b>Founder and expert videos:</b> the business owner or a specialist explaining the offer in their own words.</li>
					<li><b>Short-form hook ads:</b> 15 to 60 second ads for Facebook, Instagram Reels, TikTok and YouTube Shorts.</li>
					<li><b>Video sales letters:</b> longer ads that explain the offer step by step for cold traffic. See <a href="<?php echo esc_url( home_url( '/what-is-a-vsl/' ) ); ?>">what a VSL is</a>.</li>
				</ul>
			</div>
			<div class="mdm-pftext__cats">
				<h3>Video ad examples by industry</h3>
				<ul><?php echo $rows; // phpcs:ignore WordPress.Security.EscapeOutput ?></ul>
			</div>
		</div>
		<div class="mdm-pftext__in mdm-pftext__faq">
			<h2 class="mdm-pftext__h2">Video ad questions</h2>
			<?php foreach ( $faq as $k => $f ) : ?>
				<details<?php echo 0 === $k ? ' open' : ''; ?>><summary><?php echo esc_html( $f[0] ); ?></summary><p><?php echo esc_html( $f[1] ); ?></p></details>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

add_filter(
	'the_content',
	static function ( $content ) {
		if ( is_admin() || ! is_page( 'portfolio' ) || ! in_the_loop() || ! is_main_query() || false !== strpos( $content, 'mdm-pftext' ) ) {
			return $content;
		}
		$html = mdm_portfolio_text_html();
		$pos  = strpos( $content, '<div class="elementor-element elementor-element-c014af3' );
		return false === $pos ? $content . $html : substr( $content, 0, $pos ) . $html . substr( $content, $pos );
	},
	29
);

// FAQPage data for the same questions.
add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( ! is_page( 'portfolio' ) || ! is_array( $data ) ) {
			return $data;
		}
		$q = mdm_portfolio_faq();
		$data['mdmPfFaq'] = array(
			'@type'      => 'FAQPage',
			'@id'        => home_url( '/portfolio/#faq' ),
			'mainEntity' => array_map( static function ( $f ) { return array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) ); }, $q ),
		);
		return $data;
	},
	110
);
