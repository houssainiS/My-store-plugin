<?php
/**
 * Contact page  ->  shortcode [houssaini_contact]
 * Loaded by houssaini-core.php
 *
 * - banner (your contact-banner image) + breadcrumb
 * - 4 info cards: call, email, visit the store, live support (WhatsApp)
 * - contact form (sends without reloading) + Google map
 * - FAQ accordion
 * - newsletter strip
 *
 * Phone, email, address, hours and WhatsApp come from hc_footer_settings() in footer.php,
 * so you edit them in ONE place. Everything else is in hc_contact_settings() below.
 *
 * Every message is emailed to you AND saved in the dashboard under "Messages",
 * so nothing is lost if your host cannot send email.
 * Newsletter emails are saved under Messages > Subscribers.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------
 * Settings (edit here)
 * ---------------------------------------------------------------- */

function hc_contact_settings() {
	$f = hc_footer_settings();
	return apply_filters( 'hc_contact_settings', array(
		'title1' => __( 'Contact', 'houssaini-core' ),
		'title2' => __( 'Us', 'houssaini-core' ),
		'intro'  => __( "We'd love to hear from you. Get in touch with our team.", 'houssaini-core' ),
		'map'    => 'Tunisia', // what Google Maps shows: "Tunisia" for the whole country, or your shop address
		'zoom'   => 6,         // 6 = whole country, 13 = a city, 16 = a street
		'to'     => ( is_email( $f['email'] ) && false === strpos( $f['email'], 'yourdomain' ) ) ? $f['email'] : get_option( 'admin_email' ), // who receives the messages
		'reply'  => __( 'We reply within 24h', 'houssaini-core' ),
		'topics' => array(
			__( 'Question about an order', 'houssaini-core' ),
			__( 'Product information', 'houssaini-core' ),
			__( 'Returns & refunds', 'houssaini-core' ),
			__( 'Payment', 'houssaini-core' ),
			__( 'Business / partnership', 'houssaini-core' ),
			__( 'Other', 'houssaini-core' ),
		),
		// make sure these answers match your real policies
		'faq'    => array(
			array(
				__( 'Do you offer free shipping?', 'houssaini-core' ),
				__( 'Yes. Delivery is free on orders over 150 DT anywhere in Tunisia. Below that amount, the delivery cost is shown in your cart before you pay.', 'houssaini-core' ),
			),
			array(
				__( 'What is your return policy?', 'houssaini-core' ),
				__( 'You can return a product within 14 days of delivery if it is unused and in its original packaging. Contact us and we will arrange the return with you.', 'houssaini-core' ),
			),
			array(
				__( 'How can I track my order?', 'houssaini-core' ),
				__( 'Log in to My Account and open Orders to see the status of each order. You can also call us with your order number.', 'houssaini-core' ),
			),
			array(
				__( 'Which payment methods do you accept?', 'houssaini-core' ),
				__( 'You can pay cash on delivery or by bank card. Card payments go through a secure, encrypted checkout.', 'houssaini-core' ),
			),
		),
		'newsletter' => true, // false hides the newsletter strip
	) );
}

/* ------------------------------------------------------------------
 * Icons
 * ---------------------------------------------------------------- */

function hc_contact_icon( $name ) {
	$i = array(
		'phone'   => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'mail'    => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3.5 7.5l8.5 6 8.5-6"/>',
		'pin'     => '<path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'headset' => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="13" width="4" height="6" rx="1.5"/><rect x="17" y="13" width="4" height="6" rx="1.5"/><path d="M19 19c0 1.5-2 2.5-5 2.5"/>',
		'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
		'list'    => '<path d="M9 6h11M9 12h11M9 18h11M4.5 6h.01M4.5 12h.01M4.5 18h.01"/>',
		'chat'    => '<path d="M21 12a8.5 8.5 0 0 1-12.6 7.4L3 21l1.6-5.4A8.5 8.5 0 1 1 21 12z"/>',
		'send'    => '<path d="M21 3L3 10.5l7 3 3 7z"/><path d="M10 13.5L21 3"/>',
		'chevron' => '<path d="M6 9l6 6 6-6"/>',
	);
	return isset( $i[ $name ] ) ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $i[ $name ] . '</svg>' : '';
}

/* ------------------------------------------------------------------
 * Hide Hello Elementor's page title on the page that uses the shortcode
 * ---------------------------------------------------------------- */

add_filter( 'hello_elementor_page_title', function ( $show ) {
	if ( is_singular() && has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), 'houssaini_contact' ) ) {
		return false;
	}
	return $show;
}, 20 );

/* ------------------------------------------------------------------
 * Where messages and subscribers are saved (dashboard > Messages)
 * ---------------------------------------------------------------- */

add_action( 'init', function () {
	register_post_type( 'hc_message', array(
		'labels'          => array(
			'name'          => __( 'Messages', 'houssaini-core' ),
			'singular_name' => __( 'Message', 'houssaini-core' ),
			'all_items'     => __( 'All Messages', 'houssaini-core' ),
			'edit_item'     => __( 'Message', 'houssaini-core' ),
			'search_items'  => __( 'Search Messages', 'houssaini-core' ),
			'not_found'     => __( 'No messages yet.', 'houssaini-core' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 58,
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

add_filter( 'manage_hc_message_posts_columns', function ( $c ) {
	return array(
		'cb'       => isset( $c['cb'] ) ? $c['cb'] : '',
		'title'    => __( 'From', 'houssaini-core' ),
		'hc_topic' => __( 'Topic', 'houssaini-core' ),
		'date'     => __( 'Date', 'houssaini-core' ),
	);
} );

add_action( 'manage_hc_message_posts_custom_column', function ( $col, $id ) {
	if ( 'hc_topic' === $col ) {
		echo esc_html( get_post_meta( $id, '_hc_topic', true ) );
	}
}, 10, 2 );

add_action( 'add_meta_boxes_hc_message', function () {
	add_meta_box( 'hc_msg_info', __( 'Reply', 'houssaini-core' ), function ( $post ) {
		$email = get_post_meta( $post->ID, '_hc_email', true );
		$topic = get_post_meta( $post->ID, '_hc_topic', true );
		if ( $topic ) {
			echo '<p><strong>' . esc_html__( 'Topic:', 'houssaini-core' ) . '</strong> ' . esc_html( $topic ) . '</p>';
		}
		if ( $email ) {
			echo '<p><a class="button button-primary" href="mailto:' . esc_attr( $email ) . '?subject=' . rawurlencode( 'Re: ' . $topic ) . '">' . esc_html__( 'Reply by email', 'houssaini-core' ) . '</a></p><p>' . esc_html( $email ) . '</p>';
		}
	}, 'hc_message', 'side', 'high' );
} );

add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=hc_message', __( 'Newsletter Subscribers', 'houssaini-core' ), __( 'Subscribers', 'houssaini-core' ), 'manage_options', 'hc-subscribers', 'hc_subscribers_page' );
} );

function hc_subscribers_page() {
	$subs = (array) get_option( 'hc_subscribers', array() );
	echo '<div class="wrap"><h1>' . esc_html__( 'Newsletter Subscribers', 'houssaini-core' ) . ' (' . count( $subs ) . ')</h1>';
	if ( ! $subs ) {
		echo '<p>' . esc_html__( 'No subscribers yet.', 'houssaini-core' ) . '</p></div>';
		return;
	}
	echo '<p>' . esc_html__( 'Copy this list into your email tool (Mailchimp, Brevo...):', 'houssaini-core' ) . '</p>';
	echo '<textarea readonly rows="5" style="width:100%;max-width:820px">' . esc_textarea( implode( ', ', array_keys( $subs ) ) ) . '</textarea>';
	echo '<table class="widefat striped" style="max-width:820px;margin-top:16px"><thead><tr><th>' . esc_html__( 'Email', 'houssaini-core' ) . '</th><th>' . esc_html__( 'Date', 'houssaini-core' ) . '</th></tr></thead><tbody>';
	foreach ( array_reverse( $subs, true ) as $mail => $time ) {
		echo '<tr><td>' . esc_html( $mail ) . '</td><td>' . esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $time ) ) . '</td></tr>';
	}
	echo '</tbody></table></div>';
}

/* ------------------------------------------------------------------
 * Form handling (works with and without JavaScript)
 * ---------------------------------------------------------------- */

function hc_contact_process() {
	if ( ! isset( $_POST['hc_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hc_nonce'] ) ), 'hc_contact' ) ) {
		return array( false, __( 'Your session expired. Please reload the page and try again.', 'houssaini-core' ) );
	}
	// spam trap: real visitors never fill this hidden field
	if ( ! empty( $_POST['website'] ) ) {
		return array( true, __( 'Thank you! Your message has been sent.', 'houssaini-core' ) );
	}
	$s       = hc_contact_settings();
	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$topic   = isset( $_POST['topic'] ) ? sanitize_text_field( wp_unslash( $_POST['topic'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $name || '' === $message ) {
		return array( false, __( 'Please fill in your name and your message.', 'houssaini-core' ) );
	}
	if ( ! is_email( $email ) ) {
		return array( false, __( 'Please enter a valid email address.', 'houssaini-core' ) );
	}
	if ( ! in_array( $topic, $s['topics'], true ) ) {
		$topic = __( 'Other', 'houssaini-core' );
	}
	$name    = mb_substr( $name, 0, 80 );
	$message = mb_substr( $message, 0, 5000 );

	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$lock = 'hc_cf_' . md5( $ip );
	if ( get_transient( $lock ) ) {
		return array( false, __( 'You just sent a message. Please wait a minute before sending another one.', 'houssaini-core' ) );
	}

	$id = wp_insert_post( array(
		'post_type'    => 'hc_message',
		'post_status'  => 'publish',
		'post_title'   => $name . ' <' . $email . '>',
		'post_content' => $message,
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_hc_email', $email );
		update_post_meta( $id, '_hc_topic', $topic );
	}

	$body  = __( 'New message from your website contact form', 'houssaini-core' ) . "\n\n";
	$body .= __( 'Name:', 'houssaini-core' ) . ' ' . $name . "\n";
	$body .= __( 'Email:', 'houssaini-core' ) . ' ' . $email . "\n";
	$body .= __( 'Topic:', 'houssaini-core' ) . ' ' . $topic . "\n\n";
	$body .= $message . "\n";
	wp_mail( $s['to'], '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . $topic, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );

	set_transient( $lock, 1, MINUTE_IN_SECONDS );
	return array( true, __( 'Thank you! Your message has been sent. We will get back to you soon.', 'houssaini-core' ) );
}

function hc_newsletter_process() {
	if ( ! isset( $_POST['hc_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hc_nonce'] ) ), 'hc_contact' ) ) {
		return array( false, __( 'Your session expired. Please reload the page and try again.', 'houssaini-core' ) );
	}
	if ( ! empty( $_POST['website'] ) ) {
		return array( true, __( 'Thanks for subscribing!', 'houssaini-core' ) );
	}
	$email = isset( $_POST['email'] ) ? strtolower( sanitize_email( wp_unslash( $_POST['email'] ) ) ) : '';
	if ( ! is_email( $email ) ) {
		return array( false, __( 'Please enter a valid email address.', 'houssaini-core' ) );
	}
	$subs = (array) get_option( 'hc_subscribers', array() );
	if ( isset( $subs[ $email ] ) ) {
		return array( true, __( 'You are already subscribed. Thank you!', 'houssaini-core' ) );
	}
	$subs[ $email ] = time();
	update_option( 'hc_subscribers', $subs, false );
	return array( true, __( 'Thanks for subscribing! Watch your inbox for our best deals.', 'houssaini-core' ) );
}

function hc_contact_handle() {
	$type = ( isset( $_POST['action'] ) && 'hc_newsletter' === $_POST['action'] ) ? 'newsletter' : 'contact'; // phpcs:ignore
	$res  = 'newsletter' === $type ? hc_newsletter_process() : hc_contact_process();

	if ( ! empty( $_POST['ajax'] ) ) { // phpcs:ignore
		if ( $res[0] ) {
			wp_send_json_success( array( 'msg' => $res[1] ) );
		}
		wp_send_json_error( array( 'msg' => $res[1] ) );
	}
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'hc_contact', 'hc_newsletter' ), $back );
	wp_safe_redirect( add_query_arg( 'hc_' . $type, $res[0] ? 'ok' : 'err', $back ) . '#hc-' . $type );
	exit;
}
add_action( 'admin_post_hc_contact', 'hc_contact_handle' );
add_action( 'admin_post_nopriv_hc_contact', 'hc_contact_handle' );
add_action( 'admin_post_hc_newsletter', 'hc_contact_handle' );
add_action( 'admin_post_nopriv_hc_newsletter', 'hc_contact_handle' );

/** Message shown after a form was sent without JavaScript */
function hc_contact_notice( $type ) {
	$v = isset( $_GET[ 'hc_' . $type ] ) ? sanitize_key( $_GET[ 'hc_' . $type ] ) : ''; // phpcs:ignore
	if ( 'ok' === $v ) {
		return array( 'ok', 'newsletter' === $type ? __( 'Thanks for subscribing!', 'houssaini-core' ) : __( 'Thank you! Your message has been sent. We will get back to you soon.', 'houssaini-core' ) );
	}
	if ( 'err' === $v ) {
		return array( 'err', __( 'Something went wrong. Please check the form and try again.', 'houssaini-core' ) );
	}
	return array( '', '' );
}

/* ------------------------------------------------------------------
 * Shortcode
 * ---------------------------------------------------------------- */

add_shortcode( 'houssaini_contact', function () {
	$s     = hc_contact_settings();
	$f     = hc_footer_settings();
	$post  = admin_url( 'admin-post.php' );
	$bg    = hc_img( 'contact_bg' );
	if ( ! $bg ) {
		$bg = hc_img( 'shop_bar' );
	}
	$phone = preg_replace( '/[^0-9+]/', '', $f['phone'] );
	$addr  = ( $f['address'] && false === stripos( $f['address'], 'your address' ) ) ? $f['address'] : $s['map'];
	$wa    = preg_replace( '/\D/', '', (string) $f['whatsapp'] );
	$faq_p = hc_find_page( array( 'faq', 'faqs', 'help' ) );
	$lang  = substr( get_locale(), 0, 2 );
	$map   = 'https://www.google.com/maps?q=' . rawurlencode( $s['map'] ) . '&z=' . (int) $s['zoom'] . '&output=embed&hl=' . rawurlencode( $lang );

	$cards = array();
	if ( $f['phone'] ) {
		$cards[] = array( 'phone', __( 'Call Us', 'houssaini-core' ), $f['phone'], $f['hours'], 'tel:' . $phone, true );
	}
	if ( $f['email'] ) {
		$cards[] = array( 'mail', __( 'Email Us', 'houssaini-core' ), $f['email'], $s['reply'], 'mailto:' . $f['email'], false );
	}
	$cards[] = array( 'pin', __( 'Visit Our Store', 'houssaini-core' ), $addr, __( 'Find us on Google Maps', 'houssaini-core' ), 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $s['map'] ), false );
	if ( $wa ) {
		$cards[] = array( 'headset', __( 'Live Support', 'houssaini-core' ), __( 'Chat with us on WhatsApp', 'houssaini-core' ), __( 'Fast reply', 'houssaini-core' ), 'https://wa.me/' . $wa, false );
	} else {
		$cards[] = array( 'headset', __( 'Live Support', 'houssaini-core' ), __( 'Send us a message', 'houssaini-core' ), $s['reply'], '#hc-contact', false );
	}

	$n_contact = hc_contact_notice( 'contact' );
	$n_news    = hc_contact_notice( 'newsletter' );

	ob_start();
	?>
	<style id="hc-contact-css">
	.hc-contact{ width:100vw; margin-inline:calc(50% - 50vw); font-family:var(--hc-body,'Inter',sans-serif); color:#111114; }
	.hc-contact *, .hc-contact *::before, .hc-contact *::after{ box-sizing:border-box; }
	.hc-c-in{ max-width:1680px; margin:0 auto; padding-inline:clamp(16px,2.4vw,42px); }
	.hc-contact em{ font-style:normal; color:#e4161c; }

	/* ---- banner ---- */
	.hc-cbanner{ position:relative; display:flex; align-items:center; min-height:clamp(250px,21vw,380px); background:#0b0b0d var(--hc-cbg) right center/cover no-repeat; color:#fff; overflow:hidden; isolation:isolate; }
	.hc-cbanner::before{ content:""; position:absolute; inset:0; z-index:-1; background:linear-gradient(90deg,rgba(11,11,13,.88) 0%,rgba(11,11,13,.6) 34%,rgba(11,11,13,0) 66%); }
	html[dir="rtl"] .hc-cbanner::before{ background:linear-gradient(270deg,rgba(11,11,13,.88) 0%,rgba(11,11,13,.6) 34%,rgba(11,11,13,0) 66%); }
	.hc-cbanner.no-img::after{ content:""; position:absolute; z-index:-1; inset-inline-end:-8%; top:-60%; width:60%; aspect-ratio:1; background:radial-gradient(circle,rgba(228,22,28,.38),rgba(228,22,28,0) 62%); }
	.hc-cbanner .hc-c-in{ width:100%; padding-block:clamp(32px,4vw,64px); }
	.hc-cb-crumb{ display:flex; align-items:center; gap:12px; margin-bottom:16px; font:600 14px var(--hc-body); color:#fff; }
	.hc-cb-crumb a{ color:#e4161c !important; text-decoration:none !important; transition:color .2s; }
	.hc-cb-crumb a:hover{ color:#fff !important; }
	.hc-cb-crumb i{ width:7px; height:7px; border-top:1.5px solid rgba(255,255,255,.6); border-inline-end:1.5px solid rgba(255,255,255,.6); transform:rotate(45deg); }
	html[dir="rtl"] .hc-cb-crumb i{ transform:rotate(-135deg); }
	.hc-cbanner h1{ margin:0 0 14px; color:#fff; font:900 clamp(40px,5vw,82px)/1 var(--hc-head); letter-spacing:-.01em; }
	.hc-cbanner p{ margin:0; max-width:46ch; color:rgba(255,255,255,.88); font:500 clamp(15px,1.25vw,19px)/1.5 var(--hc-body); }
	.hc-cb-line{ display:block; width:50px; height:3px; margin-top:22px; border-radius:2px; background:#e4161c; }

	/* ---- info cards ---- */
	.hc-cinfo{ padding-top:clamp(18px,2vw,28px); }
	.hc-cinfo-grid{ display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:18px; }
	.hc-ccard{ display:flex; align-items:center; gap:18px; padding:clamp(18px,1.8vw,26px); background:#fff; border:1px solid #ececf0; border-radius:18px; box-shadow:0 2px 10px rgba(0,0,0,.03); color:#111114 !important; text-decoration:none !important; transition:transform .3s cubic-bezier(.2,.7,.2,1), box-shadow .3s, border-color .3s; }
	.hc-ccard:hover{ transform:translateY(-5px); box-shadow:0 18px 36px rgba(0,0,0,.09); border-color:#e0e0e6; }
	.hc-ccard-ico{ flex:0 0 58px; width:58px; height:58px; border-radius:50%; background:#e4161c; color:#fff; display:grid; place-items:center; box-shadow:0 10px 22px rgba(228,22,28,.3); transition:transform .3s; }
	.hc-ccard-ico svg{ width:26px; height:26px; display:block; }
	.hc-ccard:hover .hc-ccard-ico{ transform:scale(1.08) rotate(-6deg); }
	.hc-ccard-txt{ display:flex; flex-direction:column; gap:3px; min-width:0; }
	.hc-ccard-txt strong{ font:800 17px/1.25 var(--hc-body); color:#111114; }
	.hc-ccard-txt b{ font:700 15.5px/1.35 var(--hc-body); color:#111114; overflow-wrap:anywhere; }
	.hc-ccard-txt small{ font:400 13px/1.35 var(--hc-body); color:#6f6f78; }

	/* ---- form + map ---- */
	.hc-cmain{ padding-top:clamp(24px,3vw,40px); scroll-margin-top:calc(var(--hc-hh,66px) + 20px); }
	.hc-cmain-card{ position:relative; display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); gap:clamp(24px,3vw,48px); padding:clamp(20px,2.6vw,36px); background:#fff; border:1px solid #ececf0; border-radius:22px; box-shadow:0 10px 34px rgba(0,0,0,.05); overflow:hidden; isolation:isolate; }
	.hc-cmain-card::before{ content:""; position:absolute; inset-block:0; inset-inline-start:0; width:55%; z-index:-1; pointer-events:none; background:linear-gradient(115deg,transparent 0 58%,rgba(228,22,28,.06) 58% 63%,transparent 63% 67%,rgba(17,17,20,.035) 67% 76%,transparent 76%); }
	html[dir="rtl"] .hc-cmain-card::before{ transform:scaleX(-1); }
	.hc-ceyebrow{ display:flex; align-items:center; gap:12px; margin-bottom:10px; color:#e4161c; font:700 12.5px var(--hc-body); letter-spacing:.08em; text-transform:uppercase; }
	.hc-ceyebrow::before{ content:""; width:34px; height:3px; border-radius:2px; background:#e4161c; }
	.hc-ch2{ margin:0 0 12px; color:#111114; font:900 clamp(30px,3vw,48px)/1.05 var(--hc-head); letter-spacing:-.01em; }
	.hc-clead{ margin:0 0 26px; color:#44444c; font-size:16px; line-height:1.6; }

	.hc-cform{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; }
	.hc-field{ position:relative; margin:0; }
	.hc-field.wide{ grid-column:1 / -1; }
	.hc-field > svg{ position:absolute; inset-inline-start:18px; top:50%; width:19px; height:19px; transform:translateY(-50%); color:#55555e; pointer-events:none; transition:color .2s; z-index:1; }
	.hc-field.area > svg{ top:19px; transform:none; }
	.hc-field:focus-within > svg{ color:#e4161c; }
	.hc-contact .hc-field input, .hc-contact .hc-field select, .hc-contact .hc-field textarea{ display:block; width:100%; height:56px; margin:0; padding:0 16px; padding-inline-start:50px; border:1.5px solid #e6e6ea; border-radius:14px; background-color:#fff; color:#111114; font:500 15px var(--hc-body); box-shadow:none; outline:0; transition:border-color .2s, box-shadow .2s; }
	.hc-contact .hc-field textarea{ height:auto; min-height:150px; padding-top:16px; line-height:1.6; resize:vertical; }
	.hc-contact .hc-field select{ -webkit-appearance:none; appearance:none; cursor:pointer; padding-inline-end:44px; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M6 9l6 6 6-6' fill='none' stroke='%23111114' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 18px center; background-size:16px; }
	html[dir="rtl"] .hc-contact .hc-field select{ background-position:left 18px center; }
	.hc-contact .hc-field select:invalid{ color:#6f6f78; }
	.hc-contact .hc-field input::placeholder, .hc-contact .hc-field textarea::placeholder{ color:#6f6f78; opacity:1; }
	.hc-contact .hc-field input:focus, .hc-contact .hc-field select:focus, .hc-contact .hc-field textarea:focus{ border-color:#e4161c; box-shadow:0 0 0 4px rgba(228,22,28,.1); }
	.hc-hp{ position:absolute !important; inset-inline-start:-9999px; width:1px; height:1px; overflow:hidden; }
	.hc-cf-foot{ grid-column:1 / -1; display:flex; align-items:center; flex-wrap:wrap; gap:14px 18px; margin-top:6px; }
	.hc-contact .hc-cf-btn{ display:inline-flex; align-items:center; gap:12px; height:56px; padding:0 30px; border:0; border-radius:999px; background:#e4161c; color:#fff; font:700 16px var(--hc-body); cursor:pointer; box-shadow:0 12px 26px rgba(228,22,28,.3); transition:.25s; }
	.hc-contact .hc-cf-btn:hover{ background:#111114; color:#fff; transform:translateY(-2px); box-shadow:0 14px 30px rgba(0,0,0,.2); }
	.hc-contact .hc-cf-btn:focus, .hc-contact .hc-cf-btn:active{ background:#e4161c; color:#fff; }
	.hc-cf-btn svg{ width:19px; height:19px; display:block; transition:transform .25s; }
	.hc-cf-btn:hover .hc-flip{ transform:translateX(4px); }
	html[dir="rtl"] .hc-cf-btn:hover .hc-flip{ transform:scaleX(-1) translateX(4px); }
	.hc-ajax-form.busy [type=submit]{ opacity:.6; pointer-events:none; }
	.hc-cf-msg{ padding:12px 16px; border-radius:12px; font:600 14.5px/1.45 var(--hc-body); }
	.hc-cf-msg:empty{ display:none; }
	.hc-cf-msg.ok{ background:#e7f6ee; color:#0a8f4d; }
	.hc-cf-msg.err{ background:#fdeced; color:#e4161c; }
	.hc-cmap{ position:relative; min-height:440px; border-radius:18px; overflow:hidden; background:#e9e9ec; border:1px solid #ececf0; }
	.hc-cmap iframe{ position:absolute; inset:0; width:100%; height:100%; border:0; display:block; }

	/* ---- FAQ ---- */
	.hc-cfaq{ padding-top:clamp(24px,3vw,40px); }
	.hc-cfaq-card{ display:grid; grid-template-columns:minmax(0,.85fr) minmax(0,1.6fr); gap:clamp(24px,3.4vw,56px); align-items:center; padding:clamp(22px,3vw,44px); background:#f6f6f8; border-radius:22px; }
	.hc-cfaq-side .hc-btn{ margin-top:4px; padding:15px 26px; font-size:15px; }
	.hc-cfaq-list{ display:grid; gap:12px; padding-inline-start:clamp(24px,3.4vw,56px); border-inline-start:1px solid #e0e0e6; }
	.hc-faq{ background:#fff; border:1px solid #ececf0; border-radius:14px; transition:box-shadow .25s, border-color .25s; }
	.hc-faq[open]{ border-color:#f3c5c7; box-shadow:0 10px 26px rgba(0,0,0,.06); }
	.hc-faq summary{ display:flex; align-items:center; justify-content:space-between; gap:16px; padding:18px 22px; list-style:none; cursor:pointer; font:700 16px/1.35 var(--hc-body); color:#111114; transition:color .2s; }
	.hc-faq summary::-webkit-details-marker{ display:none; }
	.hc-faq summary::marker{ content:""; }
	.hc-faq summary:hover, .hc-faq[open] summary{ color:#e4161c; }
	.hc-faq summary svg{ flex:0 0 18px; width:18px; height:18px; transition:transform .3s; }
	.hc-faq[open] summary svg{ transform:rotate(180deg); }
	.hc-faq-a{ padding:0 22px 20px; color:#55555e; font-size:15px; line-height:1.7; }

	/* ---- newsletter ---- */
	.hc-cnews{ padding-top:clamp(24px,3vw,40px); scroll-margin-top:calc(var(--hc-hh,66px) + 20px); }
	.hc-cnews-card{ position:relative; display:grid; grid-template-columns:auto minmax(0,1fr) minmax(280px,460px); align-items:center; gap:clamp(18px,2.6vw,40px); padding:clamp(24px,3vw,40px) clamp(22px,3.4vw,56px); background:#0b0b0d; border-radius:22px; overflow:hidden; isolation:isolate; color:#fff; }
	.hc-cnews-card::before{ content:""; position:absolute; inset:0; z-index:-1; pointer-events:none; background:radial-gradient(circle at 9% 50%,rgba(228,22,28,.3),rgba(228,22,28,0) 30%), linear-gradient(118deg,transparent 52%,rgba(228,22,28,.75) 52.3%,transparent 53%), linear-gradient(118deg,transparent 55.5%,rgba(228,22,28,.22) 56%,transparent 59%), radial-gradient(ellipse at 96% 120%,rgba(228,22,28,.22),rgba(228,22,28,0) 50%); }
	html[dir="rtl"] .hc-cnews-card::before{ transform:scaleX(-1); }
	.hc-cnews-ico{ position:relative; width:96px; height:96px; display:grid; place-items:center; color:#fff; filter:drop-shadow(0 0 18px rgba(228,22,28,.6)); }
	.hc-cnews-ico::before, .hc-cnews-ico::after{ content:""; position:absolute; clip-path:polygon(25% 4%,75% 4%,100% 50%,75% 96%,25% 96%,0 50%); }
	.hc-cnews-ico::before{ inset:0; background:#e4161c; }
	.hc-cnews-ico::after{ inset:3px; background:#141417; }
	.hc-cnews-ico svg{ position:relative; z-index:1; width:40px; height:40px; }
	.hc-cnews-txt h3{ margin:0 0 6px; color:#fff; font:800 clamp(20px,1.8vw,26px)/1.2 var(--hc-body); }
	.hc-cnews-txt p{ margin:0; color:rgba(255,255,255,.78); font-size:15px; line-height:1.5; }
	.hc-cnews-row{ display:flex; align-items:center; gap:8px; padding:5px; padding-inline-start:22px; background:#fff; border-radius:999px; }
	.hc-contact .hc-cnews-row input{ flex:1; min-width:0; height:48px; margin:0; padding:0; border:0; border-radius:0; background:transparent; color:#111114; font:500 15px var(--hc-body); outline:0; box-shadow:none; }
	.hc-contact .hc-cnews-row input::placeholder{ color:#6f6f78; }
	.hc-contact .hc-cnews-row button{ flex:0 0 auto; display:inline-flex; align-items:center; gap:10px; height:48px; padding:0 24px; border:0; border-radius:999px; background:#e4161c; color:#fff; font:700 15px var(--hc-body); cursor:pointer; transition:.25s; }
	.hc-contact .hc-cnews-row button:hover{ background:#111114; color:#fff; }
	.hc-contact .hc-cnews-row button:focus, .hc-contact .hc-cnews-row button:active{ background:#e4161c; color:#fff; }
	.hc-cnews-row button svg{ width:18px; height:18px; display:block; }
	.hc-cnews-form .hc-cf-msg{ margin-top:10px; padding:0; background:none; }
	.hc-cnews-form .hc-cf-msg.ok{ color:#5be49b; }
	.hc-cnews-form .hc-cf-msg.err{ color:#ff8a8d; }

	/* ---- responsive ---- */
	@media (max-width:1250px){ .hc-cinfo-grid{ grid-template-columns:repeat(2,minmax(0,1fr)); } }
	@media (max-width:1000px){
		.hc-cmain-card{ grid-template-columns:1fr; }
		.hc-cmain-card::before{ width:100%; }
		.hc-cmap{ min-height:340px; }
		.hc-cfaq-card{ grid-template-columns:1fr; }
		.hc-cfaq-list{ padding-inline-start:0; border-inline-start:0; }
		.hc-cnews-card{ grid-template-columns:auto minmax(0,1fr); }
		.hc-cnews-form{ grid-column:1 / -1; }
	}
	@media (max-width:640px){
		.hc-cbanner{ background-position:72% center; }
		.hc-cbanner::before, html[dir="rtl"] .hc-cbanner::before{ background:linear-gradient(90deg,rgba(11,11,13,.9),rgba(11,11,13,.55)); }
		.hc-cinfo-grid{ grid-template-columns:1fr; gap:12px; }
		.hc-ccard{ padding:16px; gap:14px; }
		.hc-ccard-ico{ flex-basis:50px; width:50px; height:50px; }
		.hc-cform{ grid-template-columns:1fr; }
		.hc-contact .hc-cf-btn{ width:100%; justify-content:center; }
		.hc-faq summary{ padding:16px 18px; font-size:15px; }
		.hc-faq-a{ padding:0 18px 18px; }
		.hc-cnews-card{ grid-template-columns:1fr; justify-items:center; text-align:center; }
		.hc-cnews-ico{ width:78px; height:78px; }
		.hc-cnews-form{ width:100%; }
		.hc-contact .hc-cnews-row button{ padding:0 18px; }
	}
	</style>

	<div class="hc-contact">

		<section class="hc-cbanner<?php echo $bg ? '' : ' no-img'; ?>"<?php echo $bg ? ' style="--hc-cbg:url(' . esc_url( $bg ) . ')"' : ''; ?>>
			<div class="hc-c-in">
				<nav class="hc-cb-crumb" aria-label="breadcrumb">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'houssaini-core' ); ?></a><i></i><span><?php echo esc_html( get_the_title() ); ?></span>
				</nav>
				<h1><?php echo esc_html( $s['title1'] ); ?> <em><?php echo esc_html( $s['title2'] ); ?></em></h1>
				<p><?php echo esc_html( $s['intro'] ); ?></p>
				<span class="hc-cb-line"></span>
			</div>
		</section>

		<section class="hc-cinfo">
			<div class="hc-c-in">
				<div class="hc-cinfo-grid">
					<?php foreach ( $cards as $c ) :
						$ext = 0 === strpos( $c[4], 'http' );
						?>
						<a class="hc-ccard" href="<?php echo esc_url( $c[4] ); ?>"<?php echo $ext ? ' target="_blank" rel="noopener"' : ''; ?>>
							<span class="hc-ccard-ico"><?php echo hc_contact_icon( $c[0] ); // phpcs:ignore ?></span>
							<span class="hc-ccard-txt">
								<strong><?php echo esc_html( $c[1] ); ?></strong>
								<b<?php echo $c[5] ? ' dir="ltr"' : ''; ?>><?php echo esc_html( $c[2] ); ?></b>
								<?php if ( $c[3] ) : ?><small><?php echo esc_html( $c[3] ); ?></small><?php endif; ?>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="hc-cmain" id="hc-contact">
			<div class="hc-c-in">
				<div class="hc-cmain-card">
					<div class="hc-cform-side">
						<span class="hc-ceyebrow"><?php esc_html_e( 'Send us a message', 'houssaini-core' ); ?></span>
						<h2 class="hc-ch2"><?php esc_html_e( 'Get in', 'houssaini-core' ); ?> <em><?php esc_html_e( 'Touch', 'houssaini-core' ); ?></em></h2>
						<p class="hc-clead"><?php esc_html_e( "Fill out the form below and we'll get back to you as soon as possible.", 'houssaini-core' ); ?></p>

						<form class="hc-cform hc-ajax-form" method="post" action="<?php echo esc_url( $post ); ?>">
							<input type="hidden" name="action" value="hc_contact">
							<?php wp_nonce_field( 'hc_contact', 'hc_nonce', false ); ?>
							<label class="hc-hp" aria-hidden="true">Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>

							<label class="hc-field">
								<?php echo hc_contact_icon( 'user' ); // phpcs:ignore ?>
								<input type="text" name="name" required maxlength="80" autocomplete="name" placeholder="<?php esc_attr_e( 'Your Name *', 'houssaini-core' ); ?>" aria-label="<?php esc_attr_e( 'Your Name', 'houssaini-core' ); ?>">
							</label>
							<label class="hc-field">
								<?php echo hc_contact_icon( 'mail' ); // phpcs:ignore ?>
								<input type="email" name="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'Your Email *', 'houssaini-core' ); ?>" aria-label="<?php esc_attr_e( 'Your Email', 'houssaini-core' ); ?>">
							</label>
							<label class="hc-field wide">
								<?php echo hc_contact_icon( 'list' ); // phpcs:ignore ?>
								<select name="topic" required aria-label="<?php esc_attr_e( 'Topic', 'houssaini-core' ); ?>">
									<option value="" disabled selected><?php esc_html_e( 'Select a Topic', 'houssaini-core' ); ?></option>
									<?php foreach ( $s['topics'] as $t ) : ?>
										<option value="<?php echo esc_attr( $t ); ?>"><?php echo esc_html( $t ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label class="hc-field wide area">
								<?php echo hc_contact_icon( 'chat' ); // phpcs:ignore ?>
								<textarea name="message" required maxlength="5000" rows="5" placeholder="<?php esc_attr_e( 'Your Message *', 'houssaini-core' ); ?>" aria-label="<?php esc_attr_e( 'Your Message', 'houssaini-core' ); ?>"></textarea>
							</label>
							<div class="hc-cf-foot">
								<button type="submit" class="hc-cf-btn"><?php echo hc_contact_icon( 'send' ); // phpcs:ignore ?><?php esc_html_e( 'Send Message', 'houssaini-core' ); ?><?php echo hc_icon( 'arrow' ); // phpcs:ignore ?></button>
								<div class="hc-cf-msg <?php echo esc_attr( $n_contact[0] ); ?>" data-msg role="status" aria-live="polite"><?php echo esc_html( $n_contact[1] ); ?></div>
							</div>
						</form>
					</div>

					<div class="hc-cmap">
						<iframe src="<?php echo esc_url( $map ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php esc_attr_e( 'Our location on Google Maps', 'houssaini-core' ); ?>" allowfullscreen></iframe>
					</div>
				</div>
			</div>
		</section>

		<?php if ( $s['faq'] ) : ?>
		<section class="hc-cfaq">
			<div class="hc-c-in">
				<div class="hc-cfaq-card">
					<div class="hc-cfaq-side">
						<span class="hc-ceyebrow"><?php esc_html_e( 'Frequent questions', 'houssaini-core' ); ?></span>
						<h2 class="hc-ch2"><?php esc_html_e( 'Our', 'houssaini-core' ); ?> <em><?php esc_html_e( 'FAQ', 'houssaini-core' ); ?></em></h2>
						<p class="hc-clead"><?php esc_html_e( 'Find answers to the most common questions about our products and services.', 'houssaini-core' ); ?></p>
						<?php if ( $faq_p ) : ?>
							<a class="hc-btn" href="<?php echo esc_url( $faq_p ); ?>"><?php esc_html_e( 'View All FAQs', 'houssaini-core' ); ?><?php echo hc_icon( 'arrow' ); // phpcs:ignore ?></a>
						<?php else : ?>
							<a class="hc-btn" href="#hc-contact"><?php esc_html_e( 'Ask a Question', 'houssaini-core' ); ?><?php echo hc_icon( 'arrow' ); // phpcs:ignore ?></a>
						<?php endif; ?>
					</div>
					<div class="hc-cfaq-list">
						<?php foreach ( $s['faq'] as $i => $q ) : ?>
							<details class="hc-faq" name="hc-faq"<?php echo 0 === $i ? ' open' : ''; ?>>
								<summary><?php echo esc_html( $q[0] ); ?><?php echo hc_contact_icon( 'chevron' ); // phpcs:ignore ?></summary>
								<div class="hc-faq-a"><?php echo wp_kses_post( wpautop( $q[1] ) ); ?></div>
							</details>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( $s['newsletter'] ) : ?>
		<section class="hc-cnews" id="hc-newsletter">
			<div class="hc-c-in">
				<div class="hc-cnews-card">
					<span class="hc-cnews-ico"><?php echo hc_contact_icon( 'mail' ); // phpcs:ignore ?></span>
					<div class="hc-cnews-txt">
						<h3><?php esc_html_e( 'Subscribe to Our Newsletter', 'houssaini-core' ); ?></h3>
						<p><?php esc_html_e( 'Get the latest updates, offers and exclusive deals.', 'houssaini-core' ); ?></p>
					</div>
					<form class="hc-cnews-form hc-ajax-form" method="post" action="<?php echo esc_url( $post ); ?>">
						<input type="hidden" name="action" value="hc_newsletter">
						<?php wp_nonce_field( 'hc_contact', 'hc_nonce', false ); ?>
						<label class="hc-hp" aria-hidden="true">Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
						<div class="hc-cnews-row">
							<input type="email" name="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'Enter your email address...', 'houssaini-core' ); ?>" aria-label="<?php esc_attr_e( 'Email address', 'houssaini-core' ); ?>">
							<button type="submit"><?php esc_html_e( 'Subscribe', 'houssaini-core' ); ?><?php echo hc_icon( 'arrow' ); // phpcs:ignore ?></button>
						</div>
						<div class="hc-cf-msg <?php echo esc_attr( $n_news[0] ); ?>" data-msg role="status" aria-live="polite"><?php echo esc_html( $n_news[1] ); ?></div>
					</form>
				</div>
			</div>
		</section>
		<?php endif; ?>

	</div>

	<script id="hc-contact-js">
	(function(){
		var d=document, ERR=<?php echo wp_json_encode( __( 'Something went wrong. Please try again.', 'houssaini-core' ) ); ?>;

		/* keep the banner flush under the header, whatever padding the theme adds */
		var b=d.querySelector('.hc-cbanner'), tb=d.querySelector('.hc-topbar'), hm=d.querySelector('.hc-main');
		function fit(){
			if(!b||!tb||!hm) return;
			b.style.marginTop='';
			var headBottom=tb.getBoundingClientRect().bottom+window.scrollY+hm.offsetHeight;
			var gap=b.getBoundingClientRect().top+window.scrollY-headBottom;
			if(Math.abs(gap)>0.5){ b.style.marginTop=(-gap)+'px'; }
		}
		fit(); window.addEventListener('load',fit); window.addEventListener('resize',fit);

		/* send the forms without reloading the page */
		d.querySelectorAll('.hc-ajax-form').forEach(function(f){
			f.addEventListener('submit',function(e){
				if(!window.fetch||!window.FormData) return;
				e.preventDefault();
				if(f.classList.contains('busy')) return;
				var msg=f.querySelector('[data-msg]');
				f.classList.add('busy'); msg.className='hc-cf-msg'; msg.textContent='';
				var fd=new FormData(f); fd.append('ajax','1');
				fetch(f.action,{method:'POST',body:fd,credentials:'same-origin'})
					.then(function(r){ return r.json(); })
					.then(function(r){
						var ok=!!(r&&r.success);
						msg.textContent=(r&&r.data&&r.data.msg)||ERR;
						msg.className='hc-cf-msg '+(ok?'ok':'err');
						if(ok) f.reset();
					})
					.catch(function(){ msg.textContent=ERR; msg.className='hc-cf-msg err'; })
					.then(function(){ f.classList.remove('busy'); });
			});
		});
	})();
	</script>
	<?php
	return ob_get_clean();
} );