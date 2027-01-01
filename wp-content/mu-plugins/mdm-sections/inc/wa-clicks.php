<?php
/**
 * WhatsApp click counter (21 Dec 2026).
 *
 * Counts clicks on any wa.me / api.whatsapp.com link on the site. Stores only the time, the page,
 * the device type and where the visitor came from (search, social, direct). No names, phone
 * numbers or IP addresses are stored. Also sends a GA4 "whatsapp_click" event when GA4 is loaded.
 *
 * Read the counts (admins only): GET /wp-json/mdm/v1/wa-clicks
 *
 * @package MDM_Sections
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'mdm/v1',
			'/wa-click',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => 'mdm_wa_click_log',
			)
		);
		register_rest_route(
			'mdm/v1',
			'/wa-clicks',
			array(
				'methods'             => 'GET',
				'permission_callback' => static function () { return current_user_can( 'manage_options' ); },
				'callback'            => 'mdm_wa_click_report',
			)
		);
	}
);

function mdm_wa_click_log( WP_REST_Request $req ) {
	// Simple flood guard: at most 30 counted clicks per visitor per hour (the IP is hashed and never stored).
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
	$key = 'mdm_wa_' . substr( md5( $ip . wp_salt() ), 0, 16 );
	$n   = (int) get_transient( $key );
	if ( $n >= 30 ) {
		return array( 'ok' => true );
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	$page = (string) $req->get_param( 'page' );
	$page = substr( '/' . ltrim( (string) wp_parse_url( $page, PHP_URL_PATH ), '/' ), 0, 200 );
	$ref  = (string) $req->get_param( 'ref' );
	$host = strtolower( (string) wp_parse_url( $ref, PHP_URL_HOST ) );
	$src  = 'direct';
	if ( $host ) {
		$map = array( 'google' => 'google', 'bing' => 'bing', 'yahoo' => 'yahoo', 'duckduckgo' => 'duckduckgo', 'chatgpt' => 'chatgpt', 'openai' => 'chatgpt', 'perplexity' => 'perplexity', 'facebook' => 'facebook', 'instagram' => 'instagram', 'linkedin' => 'linkedin', 'youtube' => 'youtube', 'tiktok' => 'tiktok', 't.co' => 'x', 'twitter' => 'x', 'milliondollarmedia' => 'internal' );
		$src = 'other';
		foreach ( $map as $needle => $label ) {
			if ( false !== strpos( $host, $needle ) ) {
				$src = $label;
				break;
			}
		}
	}
	$ua  = isset( $_SERVER['HTTP_USER_AGENT'] ) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
	if ( preg_match( '/bot|crawl|spider|headless|lighthouse/i', $ua ) ) {
		return array( 'ok' => true );
	}
	$dev = preg_match( '/Mobi|Android|iPhone|iPad/i', $ua ) ? 'mobile' : 'desktop';
	$btn = substr( sanitize_key( (string) $req->get_param( 'btn' ) ), 0, 30 );

	$log   = get_option( 'mdm_wa_clicks', array() );
	$log   = is_array( $log ) ? $log : array();
	$log[] = array( 't' => gmdate( 'Y-m-d H:i' ), 'p' => $page, 's' => $src, 'd' => $dev, 'b' => $btn );
	if ( count( $log ) > 5000 ) {
		$log = array_slice( $log, -5000 );
	}
	update_option( 'mdm_wa_clicks', $log, false );
	return array( 'ok' => true );
}

function mdm_wa_click_report( WP_REST_Request $req ) {
	$log  = get_option( 'mdm_wa_clicks', array() );
	$log  = is_array( $log ) ? $log : array();
	$days = max( 1, min( 365, (int) ( $req->get_param( 'days' ) ?: 30 ) ) );
	$from = gmdate( 'Y-m-d', time() - $days * DAY_IN_SECONDS );
	$rows = array_values( array_filter( $log, static function ( $r ) use ( $from ) { return substr( $r['t'], 0, 10 ) >= $from && 'test' !== ( $r['b'] ?? '' ); } ) );
	$by   = static function ( $k ) use ( $rows ) {
		$o = array();
		foreach ( $rows as $r ) {
			$v       = 'day' === $k ? substr( $r['t'], 0, 10 ) : ( $r[ $k ] ?? '' );
			$o[ $v ] = ( $o[ $v ] ?? 0 ) + 1;
		}
		arsort( $o );
		return $o;
	};
	$day = $by( 'day' );
	krsort( $day );
	return array(
		'days'      => $days,
		'total'     => count( $rows ),
		'by_day'    => $day,
		'by_page'   => $by( 'p' ),
		'by_source' => $by( 's' ),
		'by_device' => $by( 'd' ),
		'by_button' => $by( 'b' ),
		'latest'    => array_slice( array_reverse( $rows ), 0, 50 ),
	);
}

add_action(
	'wp_footer',
	static function () {
		$url = esc_url_raw( rest_url( 'mdm/v1/wa-click' ) );
		?>
<script>
(function(){var U=<?php echo wp_json_encode( $url ); ?>;
document.addEventListener('click',function(e){var a=e.target&&e.target.closest?e.target.closest('a[href*="wa.me"],a[href*="api.whatsapp.com"],a[href*="whatsapp:"]'):null;if(!a)return;
var b=a.classList.contains('mdm-wa-btn')?'hero':a.closest('.mdm-ft__rows')?'footer-row':a.closest('.mdm-ft__short')?'footer-top':a.closest('.mdm-sidecta')?'blog-sidebar':a.closest('[class*="float"],[class*="fab"],[class*="sticky"]')?'floating':'page';
var d={page:location.pathname,ref:document.referrer||'',btn:b};
try{if(window.gtag)gtag('event','whatsapp_click',{page_path:location.pathname,button:b});}catch(x){}
try{var s=JSON.stringify(d);if(navigator.sendBeacon){navigator.sendBeacon(U,new Blob([s],{type:'application/json'}));}else{fetch(U,{method:'POST',headers:{'Content-Type':'application/json'},body:s,keepalive:true});}}catch(x){}
},true);
document.addEventListener('click',function(e){var a=e.target&&e.target.closest?e.target.closest('a[href]'):null;if(!a||!window.gtag)return;var h=String(a.getAttribute('href')||'').trim().toLowerCase(),n='';
if(h.indexOf('mailto:')===0)n='email_click';else if(h.indexOf('tel:')===0)n='phone_click';else if(/\/book-your-call\/|\/bookcall\/|calendar\.app\.google|calendar\.google\.com/.test(h))n='book_call_click';
if(!n)return;try{gtag('event',n,{page_path:location.pathname});}catch(x){}},true);})();
</script>
		<?php
	},
	99
);

/**
 * Green "Chat on WhatsApp" hero button with a prefilled message naming the page.
 *
 * @param string $topic What the visitor is looking at, e.g. "Video Production in Austin".
 */
function mdm_wa_hero_btn( $topic = '' ) {
	if ( ! class_exists( 'MDM_Sections' ) ) {
		return '';
	}
	$topic = trim( wp_strip_all_tags( (string) $topic ) );
	$msg   = $topic ? 'Hello Million Dollar Media! I saw your ' . $topic . ' page on milliondollarmedia.us and want to know more.' : '';
	$url   = MDM_Sections::whatsapp_url( $msg );
	$icon  = '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" fill="currentColor"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-.9 1.2-.3.2-.6.1a8.2 8.2 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6a1.1 1.1 0 0 0-.8.4 3.4 3.4 0 0 0-1 2.5 5.9 5.9 0 0 0 1.2 3.1 13.5 13.5 0 0 0 5.2 4.6c1.9.8 2.7.9 3.6.7a3.1 3.1 0 0 0 2-1.4 2.5 2.5 0 0 0 .2-1.4c-.1-.2-.3-.3-.6-.4zM12 21.8a9.8 9.8 0 0 1-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4a9.8 9.8 0 1 1 8.3 4.6zm8.4-18.3A11.8 11.8 0 0 0 1.9 17.7L.2 24l6.4-1.7a11.8 11.8 0 0 0 5.6 1.4A11.8 11.8 0 0 0 20.4 3.5z"/></svg>';
	return '<a class="mdm-ihero__btn mdm-wa-btn" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . $icon . '<span>Chat on WhatsApp</span></a>';
}
