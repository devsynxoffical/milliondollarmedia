<?php
/**
 * /blogs/ page: designed blog index (dark hero with category filters, featured latest post,
 * card grid, CTA). Replaces the plain Elementor posts widget. Posts without a featured image
 * get a designed cover instead of an empty card.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mdm_blog_cover( $post_id, $class = '' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, 'large', array( 'class' => $class, 'loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title( $post_id ) ) );
	}
	$cats = get_the_category( $post_id );
	return '<span class="mdm-bcover ' . esc_attr( $class ) . '" aria-hidden="true"><i>' . esc_html( $cats ? $cats[0]->name : 'Blog' ) . '</i><b>' . esc_html( get_the_title( $post_id ) ) . '</b><em>Million Dollar Media</em></span>';
}

function mdm_blog_card_meta( $post_id ) {
	$cats = get_the_category( $post_id );
	$min  = function_exists( 'mdm_blog_read_minutes' ) ? mdm_blog_read_minutes( $post_id ) : 5;
	return '<div class="mdm-bcard__meta">' . ( $cats ? '<span class="mdm-bcard__cat">' . esc_html( $cats[0]->name ) . '</span>' : '' )
		. '<span>' . esc_html( get_the_date( 'M j, Y', $post_id ) ) . '</span><span>' . (int) $min . ' min read</span></div>';
}

function mdm_blog_excerpt( $post_id, $words = 24 ) {
	// Never call get_the_excerpt() here: it runs the_content filters again (this index is one of them).
	$ex = get_post_field( 'post_excerpt', $post_id );
	if ( ! $ex ) {
		$ex = strip_shortcodes( (string) get_post_field( 'post_content', $post_id ) );
	}
	$ex = preg_replace( '/<\/?(h[1-6]|p|li|br|div|tr|td)[^>]*>/i', ' ', $ex ); // keep words apart
	return wp_trim_words( wp_strip_all_tags( $ex ), $words, '…' );
}

/** Date of the newest post, shown as the hub's "Updated" date. */
function mdm_blog_hub_updated() {
	$p = get_posts( array( 'numberposts' => 1, 'post_status' => 'publish', 'orderby' => 'modified' ) );
	return $p ? get_the_modified_date( 'F j, Y', $p[0] ) : gmdate( 'F j, Y' );
}

function mdm_blog_hub_faq() {
	return array(
		array( 'What does the Million Dollar Media blog cover?', 'It covers how to plan, make and test video ads: hooks, scripts, UGC and AI videos, VSLs, video ad costs and production. Every guide uses our own published prices and results from our 247 client case studies, so the numbers can be checked on the case study pages.' ),
		array( 'Where do the numbers in these guides come from?', 'Prices come from our published pricing, such as $34.97 per ad video and $299 for 10 videos. Results come from published case studies with screenshots or screen recordings from the client ad account, store dashboard or CRM. We do not use invented benchmarks.' ),
		array( 'How often are new guides published?', 'A new guide is published on most days. Each one answers one question buyers ask about video ads, such as how long an ad should be or how to test hooks, and links to the service page and case studies on that topic.' ),
		array( 'Which guide should I read first?', 'If you are planning a budget, start with how much video ads cost and the video ad cost calculator. If your ads stopped working, read video ad hooks. If you need ads made for you, see the video ad agency and UGC ad agency pages.' ),
		array( 'Can Million Dollar Media make the ads described in these guides?', 'Yes. We script, produce and edit video ads, UGC-style ads, AI video ads and VSLs, delivered in 24 to 48 hours for most videos from $34.97 per video, and we can run the ads as well. Book a free strategy call to see case studies from your industry.' ),
	);
}

function mdm_blog_hub_topics() {
	$g = static function ( $items ) {
		return '<ul>' . implode( '', array_map( static function ( $i ) { return '<li><a href="' . esc_url( home_url( $i[0] ) ) . '">' . esc_html( $i[1] ) . '</a></li>'; }, $items ) ) . '</ul>';
	};
	ob_start();
	?>
	<section class="mdm-blog__topics mdm-lp__body">
		<h2 class="mdm-ic__h2">Guides by topic</h2>
		<h3>How much do video ads cost?</h3>
		<?php echo $g( array( array( '/how-much-do-video-ads-cost/', 'How much do video ads cost' ), array( '/video-ad-cost-calculator/', 'Video ad cost calculator' ), array( '/video-ad-agency-vs-freelancer/', 'Video ad agency vs freelancer' ) ) ); // phpcs:ignore ?>
		<h3>How are video ads made?</h3>
		<?php echo $g( array( array( '/video-ad-production/', 'Video ad production: process, timeline and cost' ), array( '/video-ad-hooks/', 'Video ad hooks: 20 examples' ), array( '/what-is-a-vsl/', 'What is a VSL' ), array( '/tv-commercial-vs-social-video-ads/', 'TV commercial vs social video ads' ), array( '/how-to-write-a-video-ad-script/', 'How to write a video ad script' ), array( '/how-long-should-a-video-ad-be/', 'How long should a video ad be' ), array( '/video-ad-specs/', 'Video ad specs for Instagram, TikTok and YouTube' ) ) ); // phpcs:ignore ?>
		<h3>Which video ad format should I use?</h3>
		<?php echo $g( array( array( '/ugc-ads-examples/', 'UGC ads examples' ), array( '/ugc-ad-agency/', 'UGC ad agency' ), array( '/ai-video-ads/', 'AI video ads' ), array( '/ai-video-marketing-strategies-and-tools/', 'AI video marketing strategies and tools' ), array( '/product-video-ads/', 'Product video ads' ), array( '/ugc-ads-vs-studio-ads/', 'UGC ads vs studio ads' ) ) ); // phpcs:ignore ?>
		<h3>Video production services</h3>
		<?php echo $g( array( array( '/content-creation-agency/', 'Content creation agency' ), array( '/social-media-video-production/', 'Social media video production' ), array( '/video-editing-services/', 'Video editing services' ), array( '/ad-creative-agency/', 'Ad creative agency' ), array( '/testimonial-video-ads/', 'Testimonial ads' ), array( '/animated-video-production/', 'Animated video production' ), array( '/ctv-ads/', 'CTV ads' ), array( '/sizzle-reel/', 'Sizzle reel' ) ) ); // phpcs:ignore ?>
		<h3>Creative strategy and planning</h3>
		<?php echo $g( array( array( '/creative-strategy/', 'Creative strategy' ), array( '/creative-strategist/', 'What a creative strategist does' ), array( '/shot-list-template/', 'Shot list template' ), array( '/how-to-test-video-ad-creatives/', 'How to test video ad creatives' ), array( '/ad-creative-fatigue/', 'Ad creative fatigue' ), array( '/video-ad-metrics/', 'Video ad metrics' ), array( '/holiday-video-ads/', 'Holiday video ads' ) ) ); // phpcs:ignore ?>
		<h3>Video ads by industry</h3>
		<?php echo $g( array( array( '/ecommerce-video-ads/', 'Ecommerce video ads' ), array( '/skincare-video-ads/', 'Skincare video ads' ), array( '/supplement-video-ads/', 'Supplement video ads' ), array( '/med-spa-video-ads/', 'Med spa video ads' ), array( '/real-estate-video-marketing/', 'Real estate video marketing' ), array( '/hvac-facebook-ads/', 'HVAC video ads' ) ) ); // phpcs:ignore ?>
		<h2 class="mdm-ic__h2">Questions about the blog</h2>
		<div class="mdm-ugc__faq"><?php foreach ( mdm_blog_hub_faq() as $k => $f ) : ?><details<?php echo 0 === $k ? ' open' : ''; ?>><summary><?php echo esc_html( $f[0] ); ?></summary><p><?php echo esc_html( $f[1] ); ?></p></details><?php endforeach; ?></div>
	</section>
	<?php
	return ob_get_clean();
}

add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( ! is_array( $data ) || ! is_page( 'blogs' ) ) {
			return $data;
		}
		$data['mdmBlogFaq'] = array(
			'@type'      => 'FAQPage',
			'@id'        => home_url( '/blogs/#faq' ),
			'mainEntity' => array_map( static function ( $f ) { return array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) ); }, mdm_blog_hub_faq() ),
		);
		return $data;
	},
	30
);

function mdm_blog_index_html() {
	$q = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 60,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	$posts = $q->posts;
	if ( ! $posts ) {
		return '';
	}
	$cats = array();
	foreach ( $posts as $p ) {
		foreach ( get_the_category( $p->ID ) as $c ) {
			$cats[ $c->slug ] = $c->name;
		}
	}
	$first = array_shift( $posts );
	ob_start();
	?>
	<div class="mdm-blog" data-mdm-blog>
		<section class="mdm-blog__hero">
			<div class="mdm-blog__in">
				<span class="mdm-niche__pill">The MDM blog</span>
				<h1 class="mdm-blog__h1">Video Marketing Blog: guides to video ads, UGC and VSLs</h1>
				<p class="mdm-blog__lead">The Million Dollar Media video marketing blog explains how to plan, make and test video ads: hooks, scripts, UGC and AI videos, VSLs, costs and real numbers from our 247 published case studies. Every guide uses our own prices and client results. Updated: <?php echo esc_html( mdm_blog_hub_updated() ); ?>.</p>
				<div class="mdm-blog__filters" role="group" aria-label="Filter articles by topic">
					<button type="button" class="is-on" data-blog-cat="all">All <small><?php echo (int) ( count( $posts ) + 1 ); ?></small></button>
					<?php foreach ( $cats as $slug => $name ) : ?>
						<button type="button" data-blog-cat="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $name ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="mdm-blog__body">
			<div class="mdm-blog__in">
				<?php $fc = wp_list_pluck( get_the_category( $first->ID ), 'slug' ); ?>
				<a class="mdm-bfeat" href="<?php echo esc_url( get_permalink( $first ) ); ?>" data-cats="<?php echo esc_attr( implode( ' ', $fc ) ); ?>">
					<span class="mdm-bfeat__img"><?php echo mdm_blog_cover( $first->ID ); // phpcs:ignore ?><span class="mdm-bfeat__badge">Latest article</span></span>
					<span class="mdm-bfeat__txt">
						<?php echo mdm_blog_card_meta( $first->ID ); // phpcs:ignore ?>
						<span class="mdm-bfeat__title"><?php echo esc_html( get_the_title( $first ) ); ?></span>
						<span class="mdm-bfeat__ex"><?php echo esc_html( mdm_blog_excerpt( $first->ID, 40 ) ); ?></span>
						<span class="mdm-bcard__more">Read article <i aria-hidden="true">→</i></span>
					</span>
				</a>

				<div class="mdm-bgrid">
					<?php foreach ( $posts as $p ) : $pc = wp_list_pluck( get_the_category( $p->ID ), 'slug' ); ?>
						<a class="mdm-bcard" href="<?php echo esc_url( get_permalink( $p ) ); ?>" data-cats="<?php echo esc_attr( implode( ' ', $pc ) ); ?>">
							<span class="mdm-bcard__img"><?php echo mdm_blog_cover( $p->ID ); // phpcs:ignore ?></span>
							<span class="mdm-bcard__body">
								<?php echo mdm_blog_card_meta( $p->ID ); // phpcs:ignore ?>
								<span class="mdm-bcard__title"><?php echo esc_html( get_the_title( $p ) ); ?></span>
								<span class="mdm-bcard__ex"><?php echo esc_html( mdm_blog_excerpt( $p->ID ) ); ?></span>
								<span class="mdm-bcard__more">Read article <i aria-hidden="true">→</i></span>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
				<p class="mdm-blog__empty" hidden>No articles in this topic yet.</p>

				<?php echo mdm_blog_hub_topics(); // phpcs:ignore ?>

				<div class="mdm-ic__cta mdm-blog__cta" style="--bg:url(<?php echo esc_url( content_url( '/uploads/2026/03/Modern-digital-marketing-workspace-with-a-professional.webp' ) ); ?>)">
					<div><h2 class="mdm-ic__h2">Want these strategies done for you?</h2><p>Book a free strategy call. We will review your offer and current ads and show you the case studies closest to your business.</p></div>
					<a class="mdm-ihero__btn is-red" href="<?php echo esc_url( MDM_Sections::cta_url() ); ?>">Book a free strategy call <em><?php echo MDM_Sections::arrow_icon(); // phpcs:ignore ?></em></a>
				</div>
			</div>
		</section>
		<script>
		(function () {
			var root = document.querySelector('[data-mdm-blog]');
			if (!root) return;
			var btns = root.querySelectorAll('[data-blog-cat]'), cards = root.querySelectorAll('[data-cats]'), empty = root.querySelector('.mdm-blog__empty');
			btns.forEach(function (b) {
				b.addEventListener('click', function () {
					var c = b.getAttribute('data-blog-cat'), shown = 0;
					btns.forEach(function (x) { x.classList.toggle('is-on', x === b); });
					cards.forEach(function (card) {
						var on = c === 'all' || (' ' + card.getAttribute('data-cats') + ' ').indexOf(' ' + c + ' ') > -1;
						card.hidden = !on; if (on) shown++;
					});
					empty.hidden = shown > 0;
				});
			});
		})();
		</script>
	</div>
	<?php
	return ob_get_clean();
}

add_filter(
	'the_content',
	static function ( $content ) {
		static $busy = false;
		if ( $busy || is_admin() || ! is_page( 'blogs' ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$busy = true;
		$html = mdm_blog_index_html();
		$busy = false;
		return $html ? $html : $content;
	},
	40
);
