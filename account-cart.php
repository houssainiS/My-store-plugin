<?php
/**
 * Cart page and My Account page design
 * Loaded by houssaini-core.php (uses page-woo.php as the page template)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function hc_is_cart_or_account() {
	return function_exists( 'is_cart' ) && ( is_cart() || is_account_page() );
}

/* use our own page template for these two pages */
add_filter( 'template_include', function ( $template ) {
	if ( hc_is_cart_or_account() ) {
		return plugin_dir_path( __FILE__ ) . 'page-woo.php';
	}
	return $template;
}, 99 );

add_action( 'wp', function () {
	if ( ! hc_is_cart_or_account() ) {
		return;
	}
	if ( is_cart() ) {
		remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
		add_action( 'woocommerce_after_cart_totals', 'hc_cart_trust' );
	}
	if ( is_account_page() ) {
		add_action( 'woocommerce_before_account_navigation', 'hc_account_user_card' );
		add_action( 'woocommerce_account_dashboard', 'hc_account_tiles' );
	}
} );

/* ------------------------------------------------------------------
 * Pieces
 * ---------------------------------------------------------------- */

function hc_wc_page_banner() {
	$bg = hc_img( 'shop_bar' );
	if ( ! $bg ) {
		$bg = hc_img( 'hero_bg' );
	}
	?>
	<section class="hc-sbanner"<?php echo $bg ? ' style="--hc-sbg:url(' . esc_url( $bg ) . ')"' : ''; ?>>
		<div class="hc-sbanner-in">
			<?php woocommerce_breadcrumb(); ?>
			<h1><?php echo esc_html( get_the_title() ); ?></h1>
		</div>
	</section>
	<?php
}

/** Small reassurance list under the cart totals */
function hc_cart_trust() {
	$items = array(
		array( 'shield', __( 'Secure Payment', 'houssaini-core' ),  __( '100% secure checkout', 'houssaini-core' ) ),
		array( 'truck',  __( 'Free Delivery', 'houssaini-core' ),   __( 'On orders over 150 DT', 'houssaini-core' ) ),
		array( 'return', __( 'Easy Returns', 'houssaini-core' ),    __( 'Up to 14 days', 'houssaini-core' ) ),
	);
	echo '<ul class="hc-ct-trust">';
	foreach ( $items as $i ) {
		echo '<li><span class="hc-ct-ico">' . hc_trust_icon( $i[0] ) . '</span><span><strong>' . esc_html( $i[1] ) . '</strong><small>' . esc_html( $i[2] ) . '</small></span></li>'; // phpcs:ignore
	}
	echo '</ul>';
}

/** Name + email card above the account menu */
function hc_account_user_card() {
	$u = wp_get_current_user();
	if ( ! $u || ! $u->exists() ) {
		return;
	}
	$name    = $u->display_name ? $u->display_name : $u->user_login;
	$initial = function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $name, 0, 1 ) ) : strtoupper( substr( $name, 0, 1 ) );
	echo '<div class="hc-acc-user"><span class="hc-av">' . esc_html( $initial ) . '</span><span><strong>' . esc_html( $name ) . '</strong><small>' . esc_html( $u->user_email ) . '</small></span></div>';
}

/** Quick-link tiles under the dashboard greeting */
function hc_account_tiles() {
	$count = (int) wc_get_customer_order_count( get_current_user_id() );
	$base  = wc_get_page_permalink( 'myaccount' );
	$tiles = array(
		array( 'orders',       __( 'My Orders', 'houssaini-core' ),       sprintf( _n( '%d order', '%d orders', $count, 'houssaini-core' ), $count ), wc_get_endpoint_url( 'orders', '', $base ) ),
		array( 'edit-address', __( 'Addresses', 'houssaini-core' ),       __( 'Shipping and billing', 'houssaini-core' ), wc_get_endpoint_url( 'edit-address', '', $base ) ),
		array( 'edit-account', __( 'Account Details', 'houssaini-core' ), __( 'Name, email and password', 'houssaini-core' ), wc_get_endpoint_url( 'edit-account', '', $base ) ),
	);
	echo '<div class="hc-tiles">';
	foreach ( $tiles as $t ) {
		echo '<a class="hc-tile hc-tile--' . esc_attr( $t[0] ) . '" href="' . esc_url( $t[3] ) . '"><span class="hc-tile-ico"></span><strong>' . esc_html( $t[1] ) . '</strong><small>' . esc_html( $t[2] ) . '</small></a>';
	}
	echo '</div>';
}

/* ------------------------------------------------------------------
 * CSS
 * ---------------------------------------------------------------- */

add_action( 'wp_head', function () {
	if ( ! hc_is_cart_or_account() ) {
		return;
	}
	?>
<style id="hc-wcpage-css">
.hc-wc-page{ font-family:var(--hc-body,'Inter',sans-serif); color:#111114; padding:clamp(24px,3vw,44px) 0 clamp(50px,6vw,90px); }
.hc-wc-page .hc-shop-in{ max-width:1680px; margin:0 auto; padding-inline:clamp(16px,2.4vw,42px); }
.hc-wc-page a{ transition:color .2s; }

/* ---- banner + breadcrumb (same as the shop) ---- */
.hc-sbanner{ position:relative; width:100vw; margin-inline:calc(50% - 50vw); background:#0b0b0d var(--hc-sbg) center/cover no-repeat; color:#fff; overflow:hidden; isolation:isolate; }
.hc-sbanner::before{ content:""; position:absolute; inset:0; z-index:-1; background:linear-gradient(90deg,rgba(11,11,13,.6) 0%,rgba(11,11,13,0) 62%); }
html[dir="rtl"] .hc-sbanner::before{ background:linear-gradient(270deg,rgba(11,11,13,.6) 0%,rgba(11,11,13,0) 62%); }
.hc-sbanner-in{ max-width:1680px; margin:0 auto; padding:clamp(34px,4vw,64px) clamp(16px,2.4vw,42px); }
.hc-sbanner h1{ margin:10px 0 0; color:#fff; font:900 clamp(32px,4.2vw,64px)/1 var(--hc-head,'Saira',sans-serif); text-transform:uppercase; letter-spacing:-.005em; }
.hc-crumb{ display:flex; flex-wrap:wrap; align-items:center; gap:8px; font-size:13.5px; color:rgba(255,255,255,.78); }
.hc-crumb a{ color:rgba(255,255,255,.85) !important; font-weight:500; text-decoration:none; }
.hc-crumb a:hover{ color:#fff !important; }
.hc-crumb a:first-child{ font-size:0; display:inline-flex; align-items:center; }
.hc-crumb a:first-child::before{ content:""; width:17px; height:17px; background:currentColor; -webkit-mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3z'/%3E%3C/svg%3E") center/contain no-repeat; mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3z'/%3E%3C/svg%3E") center/contain no-repeat; }
.hc-crumb i{ width:6px; height:6px; border-top:1.5px solid #e4161c; border-inline-end:1.5px solid #e4161c; transform:rotate(45deg); display:inline-block; margin:0 4px; }
html[dir="rtl"] .hc-crumb i{ transform:rotate(-135deg); }

/* ---- notices ---- */
.hc-wc-page .woocommerce-info, .hc-wc-page .woocommerce-message, .hc-wc-page .woocommerce-error{ border:0; border-top:3px solid #e4161c; background:#f6f6f8; border-radius:12px; padding:16px 20px; margin:0 0 22px; list-style:none; color:#111114; display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; }
.hc-wc-page .woocommerce-info::before, .hc-wc-page .woocommerce-message::before, .hc-wc-page .woocommerce-error::before{ display:none; }
.hc-wc-page .woocommerce-error{ display:block; background:#fdeced; }
.hc-wc-page .woocommerce-error li{ margin:4px 0; }
.hc-wc-page .woocommerce-info a, .hc-wc-page .woocommerce-message a:not(.button){ color:#e4161c; font-weight:600; }

/* ---- buttons ---- */
.hc-wc-page .woocommerce a.button, .hc-wc-page .woocommerce button.button, .hc-wc-page .woocommerce input.button, .hc-wc-page .woocommerce a.button.alt, .hc-wc-page .woocommerce button.button.alt, .hc-wc-page .woocommerce-Button{
	display:inline-flex !important; align-items:center; justify-content:center; gap:8px; height:50px; padding:0 28px !important; border:0 !important; border-radius:999px !important; background:#e4161c !important; color:#fff !important; font:700 15px var(--hc-body,'Inter',sans-serif) !important; line-height:1 !important; text-decoration:none !important; cursor:pointer; box-shadow:0 10px 22px rgba(228,22,28,.28); transition:.25s; }
.hc-wc-page .woocommerce a.button:hover, .hc-wc-page .woocommerce button.button:hover, .hc-wc-page .woocommerce input.button:hover, .hc-wc-page .woocommerce a.button.alt:hover, .hc-wc-page .woocommerce button.button.alt:hover, .hc-wc-page .woocommerce-Button:hover,
.hc-wc-page .woocommerce a.button:focus, .hc-wc-page .woocommerce button.button:focus, .hc-wc-page .woocommerce-Button:focus{ background:#111114 !important; color:#fff !important; transform:translateY(-1px); }
.hc-wc-page .woocommerce button.button[disabled], .hc-wc-page .woocommerce button.button:disabled{ opacity:.45 !important; pointer-events:none; }
.hc-wc-page .woocommerce button[name="update_cart"]{ background:#fff !important; color:#111114 !important; border:1.5px solid #e0e0e6 !important; box-shadow:none; }
.hc-wc-page .woocommerce button[name="update_cart"]:hover{ background:#111114 !important; color:#fff !important; border-color:#111114 !important; }
.hc-wc-page .woocommerce button[name="apply_coupon"]{ background:#111114 !important; box-shadow:none; }
.hc-wc-page .woocommerce button[name="apply_coupon"]:hover{ background:#e4161c !important; }

/* ---- form fields ---- */
.hc-wc-page .woocommerce form .form-row{ margin:0 0 16px; padding:0; float:none; width:auto; }
.hc-wc-page .woocommerce form .form-row label, .hc-wc-page .woocommerce form label{ display:block; margin:0 0 6px; font:600 14px var(--hc-body); color:#111114; line-height:1.4; }
.hc-wc-page .woocommerce form .form-row .required{ color:#e4161c; text-decoration:none; }
.hc-wc-page .woocommerce input.input-text, .hc-wc-page .woocommerce input[type=text], .hc-wc-page .woocommerce input[type=email], .hc-wc-page .woocommerce input[type=password], .hc-wc-page .woocommerce input[type=tel], .hc-wc-page .woocommerce textarea, .hc-wc-page .woocommerce select{ width:100%; height:50px; border:1.5px solid #e0e0e6; border-radius:12px; padding:0 14px; font:500 15px var(--hc-body); background-color:#fff; color:#111114; box-sizing:border-box; box-shadow:none; }
.hc-wc-page .woocommerce textarea{ height:auto; min-height:120px; padding:12px 14px; }
.hc-wc-page .woocommerce input:focus, .hc-wc-page .woocommerce textarea:focus, .hc-wc-page .woocommerce select:focus{ outline:0; border-color:#e4161c; box-shadow:0 0 0 3px rgba(228,22,28,.12); }
.hc-wc-page .woocommerce form .form-row input[type=checkbox], .hc-wc-page .woocommerce form .form-row input[type=radio]{ width:18px; height:18px; accent-color:#e4161c; margin:0; }
.hc-wc-page .woocommerce .password-input{ position:relative; display:block; }
.hc-wc-page .woocommerce .password-input input{ padding-inline-end:48px; }
.hc-wc-page .woocommerce .show-password-input, .hc-wc-page .woocommerce .show-password-input:hover, .hc-wc-page .woocommerce .show-password-input:focus, .hc-wc-page .woocommerce .show-password-input:active{ position:absolute; top:50%; transform:translateY(-50%); inset-inline-end:10px; width:34px; height:34px; border:0 !important; border-radius:50%; background:transparent !important; box-shadow:none; padding:0; cursor:pointer; }
.hc-wc-page .woocommerce form .woocommerce-form-login__rememberme{ display:flex; align-items:center; gap:10px; font-weight:500; margin:6px 0 14px; }
.hc-wc-page .woocommerce .woocommerce-form-login__submit, .hc-wc-page .woocommerce .woocommerce-form-register__submit{ width:100%; height:54px; }
.hc-wc-page .woocommerce .lost_password{ margin:16px 0 0; text-align:center; }
.hc-wc-page .woocommerce .lost_password a{ color:#e4161c; font-weight:600; }

/* ================= CART ================= */
.hc-page-cart .woocommerce{ display:grid; grid-template-columns:minmax(0,1fr) 390px; gap:0 clamp(20px,2.6vw,36px); align-items:start; }
.hc-page-cart .woocommerce > .woocommerce-notices-wrapper{ grid-column:1 / -1; }
.hc-page-cart .woocommerce > form.woocommerce-cart-form{ grid-column:1; grid-row:2; }
.hc-page-cart .cart-collaterals{ display:contents; }
.hc-page-cart .cart_totals{ float:none !important; width:100% !important; grid-column:2; grid-row:2; position:sticky; top:calc(var(--hc-hh,66px) + 22px); background:#fff; border:1px solid #ececf0; border-radius:20px; padding:26px; box-shadow:0 10px 34px rgba(0,0,0,.06); box-sizing:border-box; }

/* items as cards */
.hc-page-cart table.shop_table.cart{ display:block; width:100%; border:0 !important; background:none; margin:0; border-collapse:separate; }
.hc-page-cart table.cart thead{ display:none; }
.hc-page-cart table.cart tbody{ display:grid; gap:14px; }
.hc-page-cart table.cart tr.cart_item{ display:grid !important; grid-template-columns:104px minmax(0,1fr) auto; grid-template-areas:"thumb name remove" "thumb price remove" "thumb qty subtotal"; gap:6px 18px; padding:18px; background:#fff; border:1px solid #ececf0; border-radius:18px; box-shadow:0 2px 10px rgba(0,0,0,.03); }
.hc-page-cart table.cart tr.cart_item td{ display:block !important; border:0 !important; padding:0 !important; background:none !important; text-align:start !important; width:auto !important; }
.hc-page-cart table.cart tr.cart_item td::before{ display:none !important; }
.hc-page-cart table.cart td.product-thumbnail{ grid-area:thumb; }
.hc-page-cart table.cart td.product-thumbnail img{ display:block; width:104px !important; height:104px !important; max-width:none; object-fit:contain; padding:8px; box-sizing:border-box; background:#f6f6f8; border-radius:14px; mix-blend-mode:multiply; }
.hc-page-cart table.cart td.product-name{ grid-area:name; align-self:start; }
.hc-page-cart table.cart td.product-name a{ color:#111114; font:700 16.5px/1.35 var(--hc-body); text-decoration:none; }
.hc-page-cart table.cart td.product-name a:hover{ color:#e4161c; }
.hc-page-cart table.cart td.product-name dl.variation{ margin:6px 0 0; font-size:13px; color:#8b8b93; }
.hc-page-cart table.cart td.product-name dl.variation dt, .hc-page-cart table.cart td.product-name dl.variation dd{ display:inline; margin:0; }
.hc-page-cart table.cart td.product-name dl.variation dd p{ display:inline; margin:0; }
.hc-page-cart table.cart td.product-price{ grid-area:price; align-self:start; color:#6f6f78; font-size:14.5px; }
.hc-page-cart table.cart td.product-quantity{ grid-area:qty; align-self:center; }
.hc-page-cart table.cart td.product-subtotal{ grid-area:subtotal; align-self:center; justify-self:end; font:800 19px var(--hc-body); color:#e4161c; }
.hc-page-cart table.cart td.product-remove{ grid-area:remove; align-self:start; }
.hc-page-cart .woocommerce a.remove{ display:grid !important; place-items:center; width:36px; height:36px; border-radius:50% !important; background:#f3f3f5; color:#6f6f78 !important; font-size:22px; font-weight:400; line-height:1; text-decoration:none; transition:.2s; }
.hc-page-cart .woocommerce a.remove:hover{ background:#e4161c; color:#fff !important; }
.hc-page-cart .quantity{ display:inline-flex; align-items:center; border:1.5px solid #e0e0e6; border-radius:999px; background:#fff; overflow:hidden; margin:0; }
.hc-page-cart .quantity input.qty{ width:46px !important; height:44px; border:0 !important; text-align:center; font:700 15px var(--hc-body); background:transparent; -moz-appearance:textfield; padding:0 !important; box-shadow:none !important; border-radius:0 !important; }
.hc-page-cart .quantity input.qty::-webkit-outer-spin-button, .hc-page-cart .quantity input.qty::-webkit-inner-spin-button{ -webkit-appearance:none; margin:0; }
.hc-qb{ width:42px; height:44px; border:0; background:transparent; font:500 21px var(--hc-body); color:#6f6f78; cursor:pointer; padding:0; }

/* coupon + update row */
.hc-page-cart table.cart tbody tr:not(.cart_item){ display:block; }
.hc-page-cart table.cart td.actions{ display:flex !important; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; padding:16px !important; border:1px solid #ececf0 !important; border-radius:18px; background:#f6f6f8 !important; }
.hc-page-cart .coupon{ display:flex; gap:10px; flex:1 1 320px; float:none !important; }
.hc-page-cart .coupon label{ display:none !important; }
.hc-page-cart .coupon input#coupon_code{ flex:1; width:auto !important; min-width:0; }

/* totals */
.hc-page-cart .cart_totals h2{ display:flex; align-items:center; gap:10px; margin:0 0 14px; font:800 22px/1.2 var(--hc-body); color:#111114; }
.hc-page-cart .cart_totals h2::before{ content:""; width:4px; height:22px; border-radius:2px; background:#e4161c; }
.hc-page-cart .cart_totals table.shop_table{ display:table; width:100%; border:0 !important; margin:0 0 18px; border-collapse:collapse; background:none; }
.hc-page-cart .cart_totals table tr{ display:table-row !important; }
.hc-page-cart .cart_totals table th, .hc-page-cart .cart_totals table td{ display:table-cell !important; border:0 !important; border-bottom:1px solid #ececf0 !important; padding:14px 0 !important; background:none !important; vertical-align:top; }
.hc-page-cart .cart_totals table th{ width:34%; text-align:start !important; font-weight:600; color:#55555e; }
.hc-page-cart .cart_totals table td{ text-align:end !important; font-weight:600; }
.hc-page-cart .cart_totals table td::before{ display:none !important; }
.hc-page-cart .cart_totals table tr.order-total th, .hc-page-cart .cart_totals table tr.order-total td{ border-bottom:0 !important; font-size:19px; font-weight:800; color:#111114; }
.hc-page-cart .cart_totals table tr.order-total .amount{ color:#e4161c; }
.hc-page-cart .cart_totals #shipping_method{ list-style:none; margin:0; padding:0; text-align:end; }
.hc-page-cart .cart_totals #shipping_method li{ margin:0 0 8px; }
.hc-page-cart .cart_totals #shipping_method input{ margin-inline-start:8px; accent-color:#e4161c; }
.hc-page-cart .cart_totals #shipping_method label{ display:inline; font-weight:600; }
.hc-page-cart .woocommerce-shipping-destination, .hc-page-cart .woocommerce-shipping-contents{ font-size:13px; color:#8b8b93; font-weight:400; }
.hc-page-cart a.shipping-calculator-button{ color:#e4161c; font-weight:600; font-size:14px; }
.hc-page-cart .shipping-calculator-form{ text-align:start; margin-top:12px; }
.hc-page-cart .shipping-calculator-form .form-row{ margin-bottom:10px; }
.hc-page-cart .wc-proceed-to-checkout{ padding:0; margin:0; }
.hc-page-cart .wc-proceed-to-checkout a.checkout-button{ width:100%; height:58px !important; font-size:17px !important; margin:0; box-sizing:border-box; }
.hc-ct-trust{ list-style:none; margin:20px 0 0; padding:18px 0 0; border-top:1px solid #ececf0; display:grid; gap:14px; }
.hc-ct-trust li{ display:flex; align-items:center; gap:12px; }
.hc-ct-ico{ flex:0 0 32px; width:32px; height:32px; display:block; }
.hc-ct-ico svg{ width:100%; height:100%; display:block; }
.hc-ct-trust strong{ display:block; font:700 14px/1.3 var(--hc-body); }
.hc-ct-trust small{ display:block; font:400 12.5px/1.3 var(--hc-body); color:#6f6f78; }

/* empty cart */
.hc-page-cart .cart-empty{ grid-column:1 / -1; text-align:center; background:#f6f6f8 !important; border:0 !important; border-radius:22px !important; padding:70px 20px 26px !important; margin:0 !important; display:block !important; font:700 22px var(--hc-body); color:#111114 !important; }
.hc-page-cart .cart-empty::before{ content:""; display:block !important; width:88px; height:88px; margin:0 auto 18px; border-radius:50%; background:#fff; -webkit-mask:none; position:static; }
.hc-page-cart .return-to-shop{ grid-column:1 / -1; text-align:center; background:#f6f6f8; border-radius:0 0 22px 22px; margin:-22px 0 0 !important; padding:0 20px 70px; }

/* ================= MY ACCOUNT ================= */
body.logged-in .hc-page-account .woocommerce{ display:grid; grid-template-columns:290px minmax(0,1fr); gap:0 clamp(20px,2.6vw,36px); align-items:start; }
body.logged-in .hc-page-account .woocommerce > .woocommerce-notices-wrapper{ grid-column:1 / -1; }
.hc-acc-user{ grid-column:1; grid-row:2; display:flex; align-items:center; gap:14px; padding:18px; margin-bottom:14px; background:#111114; color:#fff; border-radius:18px; }
.hc-av{ flex:0 0 52px; width:52px; height:52px; border-radius:50%; background:#e4161c; display:grid; place-items:center; font:800 22px var(--hc-body); }
.hc-acc-user strong{ display:block; font:700 16px/1.25 var(--hc-body); }
.hc-acc-user small{ display:block; margin-top:2px; font-size:12.5px; color:rgba(255,255,255,.65); word-break:break-all; }
.hc-page-account .woocommerce-MyAccount-navigation{ float:none !important; width:auto !important; grid-column:1; grid-row:3; background:#fff; border:1px solid #ececf0; border-radius:18px; padding:10px; box-shadow:0 2px 10px rgba(0,0,0,.03); }
.hc-page-account .woocommerce-MyAccount-navigation ul{ list-style:none; margin:0; padding:0; display:grid; gap:2px; }
.hc-page-account .woocommerce-MyAccount-navigation li{ margin:0; }
.hc-page-account .woocommerce-MyAccount-navigation li a{ display:flex; align-items:center; gap:12px; padding:13px 14px; border-radius:12px; color:#33333a; font:600 15px var(--hc-body); text-decoration:none; transition:.2s; }
.hc-page-account .woocommerce-MyAccount-navigation li a::before{ content:""; flex:0 0 22px; width:22px; height:22px; background:currentColor; -webkit-mask:var(--hc-ico) center/contain no-repeat; mask:var(--hc-ico) center/contain no-repeat; }
.hc-page-account .woocommerce-MyAccount-navigation li a:hover{ background:#f6f6f8; color:#111114; }
.hc-page-account .woocommerce-MyAccount-navigation li.is-active a{ background:#fdeced; color:#e4161c; font-weight:700; }
.hc-page-account .woocommerce-MyAccount-navigation li.woocommerce-MyAccount-navigation-link--customer-logout a:hover{ background:#fdeced; color:#e4161c; }
.hc-page-account .woocommerce-MyAccount-content{ float:none !important; width:auto !important; grid-column:2; grid-row:2 / span 2; background:#fff; border:1px solid #ececf0; border-radius:20px; padding:clamp(20px,2.6vw,34px); box-shadow:0 10px 34px rgba(0,0,0,.05); box-sizing:border-box; font-size:15.5px; line-height:1.75; color:#33333a; }
.hc-page-account .woocommerce-MyAccount-content > p:first-of-type{ margin-top:0; }
.hc-page-account .woocommerce-MyAccount-content a:not(.button):not(.hc-tile){ color:#e4161c; font-weight:600; }
.hc-page-account .woocommerce-MyAccount-content h2, .hc-page-account .woocommerce-MyAccount-content h3{ font:800 22px/1.25 var(--hc-body); color:#111114; margin:0 0 16px; }

/* icons (used by the menu and by the dashboard tiles) */
.woocommerce-MyAccount-navigation-link--dashboard, .hc-tile--dashboard{ --hc-ico:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='3.500' y='3.500' width='7' height='7' rx='1.500'/%3E%3Crect x='13.500' y='3.500' width='7' height='7' rx='1.500'/%3E%3Crect x='3.500' y='13.500' width='7' height='7' rx='1.500'/%3E%3Crect x='13.500' y='13.500' width='7' height='7' rx='1.500'/%3E%3C/svg%3E"); }
.woocommerce-MyAccount-navigation-link--orders, .hc-tile--orders{ --hc-ico:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 8h14l-1 12H6zM9 8V6a3 3 0 0 1 6 0v2'/%3E%3C/svg%3E"); }
.woocommerce-MyAccount-navigation-link--downloads, .hc-tile--downloads{ --hc-ico:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 4v11M7 11l5 5 5-5M5 20h14'/%3E%3C/svg%3E"); }
.woocommerce-MyAccount-navigation-link--edit-address, .hc-tile--edit-address{ --hc-ico:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11z'/%3E%3Ccircle cx='12' cy='10' r='2.500'/%3E%3C/svg%3E"); }
.woocommerce-MyAccount-navigation-link--edit-account, .hc-tile--edit-account{ --hc-ico:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='8' r='4'/%3E%3Cpath d='M4 21c0-4 4-6 8-6s8 2 8 6'/%3E%3C/svg%3E"); }
.woocommerce-MyAccount-navigation-link--payment-methods{ --hc-ico:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='3' y='5' width='18' height='14' rx='2'/%3E%3Cpath d='M3 10h18'/%3E%3C/svg%3E"); }
.woocommerce-MyAccount-navigation-link--customer-logout{ --hc-ico:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M10 4H5v16h5M15 8l4 4-4 4M19 12H9'/%3E%3C/svg%3E"); }
.woocommerce-MyAccount-navigation li:not([class*="--dashboard"]):not([class*="--orders"]):not([class*="--downloads"]):not([class*="--edit-address"]):not([class*="--edit-account"]):not([class*="--payment-methods"]):not([class*="--customer-logout"]){ --hc-ico:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M9 6l6 6-6 6'/%3E%3C/svg%3E"); }

/* dashboard tiles */
.hc-tiles{ display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; margin-top:26px; }
.hc-page-account .woocommerce-MyAccount-content a.hc-tile{ display:flex; flex-direction:column; gap:4px; padding:22px; background:#f6f6f8; border:1px solid transparent; border-radius:18px; color:#111114 !important; text-decoration:none; font-weight:400; transition:.25s; }
.hc-page-account .woocommerce-MyAccount-content a.hc-tile:hover{ background:#fff; border-color:#ececf0; box-shadow:0 16px 32px rgba(0,0,0,.08); transform:translateY(-4px); }
.hc-tile-ico{ width:48px; height:48px; border-radius:14px; background:#fdeced; margin-bottom:10px; position:relative; }
.hc-tile-ico::before{ content:""; position:absolute; inset:12px; background:#e4161c; -webkit-mask:var(--hc-ico) center/contain no-repeat; mask:var(--hc-ico) center/contain no-repeat; }
.hc-tile strong{ font:800 17px var(--hc-body); }
.hc-tile small{ font:400 13.5px var(--hc-body); color:#6f6f78; }

/* orders table */
.hc-page-account table.shop_table, .hc-page-account table.woocommerce-orders-table{ width:100%; border:1px solid #ececf0 !important; border-radius:16px; border-collapse:separate !important; border-spacing:0; overflow:hidden; margin:0 0 20px; }
.hc-page-account table.shop_table th, .hc-page-account table.shop_table td{ padding:15px 16px !important; border:0 !important; border-bottom:1px solid #ececf0 !important; text-align:start; font-size:14.5px; background:none; }
.hc-page-account table.shop_table thead th{ background:#f6f6f8; font:700 13px var(--hc-body); text-transform:uppercase; letter-spacing:.04em; color:#55555e; }
.hc-page-account table.shop_table tr:last-child td, .hc-page-account table.shop_table tr:last-child th{ border-bottom:0 !important; }
.hc-page-account table.woocommerce-orders-table .woocommerce-button, .hc-page-account table.woocommerce-orders-table a.button{ height:38px !important; padding:0 18px !important; font-size:13.5px !important; box-shadow:none !important; margin-inline-end:6px; }
.hc-page-account td.woocommerce-orders-table__cell-order-status{ font-weight:700; text-transform:capitalize; }
.hc-page-account td.woocommerce-orders-table__cell-order-status::before{ content:""; display:inline-block; width:9px; height:9px; border-radius:50%; background:#8b8b93; margin-inline-end:8px; }
.hc-page-account tr.woocommerce-orders-table__row--status-completed td.woocommerce-orders-table__cell-order-status{ color:#0a8f4d; }
.hc-page-account tr.woocommerce-orders-table__row--status-completed td.woocommerce-orders-table__cell-order-status::before{ background:#0a8f4d; }
.hc-page-account tr.woocommerce-orders-table__row--status-processing td.woocommerce-orders-table__cell-order-status{ color:#1a6fd1; }
.hc-page-account tr.woocommerce-orders-table__row--status-processing td.woocommerce-orders-table__cell-order-status::before{ background:#1a6fd1; }
.hc-page-account tr.woocommerce-orders-table__row--status-on-hold td.woocommerce-orders-table__cell-order-status, .hc-page-account tr.woocommerce-orders-table__row--status-pending td.woocommerce-orders-table__cell-order-status{ color:#d98200; }
.hc-page-account tr.woocommerce-orders-table__row--status-on-hold td.woocommerce-orders-table__cell-order-status::before, .hc-page-account tr.woocommerce-orders-table__row--status-pending td.woocommerce-orders-table__cell-order-status::before{ background:#d98200; }
.hc-page-account tr.woocommerce-orders-table__row--status-cancelled td.woocommerce-orders-table__cell-order-status, .hc-page-account tr.woocommerce-orders-table__row--status-failed td.woocommerce-orders-table__cell-order-status, .hc-page-account tr.woocommerce-orders-table__row--status-refunded td.woocommerce-orders-table__cell-order-status{ color:#e4161c; }
.hc-page-account tr.woocommerce-orders-table__row--status-cancelled td.woocommerce-orders-table__cell-order-status::before, .hc-page-account tr.woocommerce-orders-table__row--status-failed td.woocommerce-orders-table__cell-order-status::before, .hc-page-account tr.woocommerce-orders-table__row--status-refunded td.woocommerce-orders-table__cell-order-status::before{ background:#e4161c; }

/* addresses */
.hc-page-account .woocommerce-Addresses{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px; }
.hc-page-account .woocommerce-Addresses .woocommerce-Address{ float:none !important; width:auto !important; padding:22px; border:1px solid #ececf0; border-radius:16px; background:#fff; }
.hc-page-account .woocommerce-Address-title{ display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:10px; }
.hc-page-account .woocommerce-Address-title h2, .hc-page-account .woocommerce-Address-title h3{ margin:0; font-size:19px; }
.hc-page-account .woocommerce-Address address{ font-style:normal; line-height:1.7; color:#44444c; }

/* edit forms in two columns */
.hc-page-account .woocommerce-address-fields__field-wrapper, .hc-page-account form.woocommerce-EditAccountForm{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:0 18px; }
.hc-page-account .woocommerce-address-fields__field-wrapper .form-row-first, .hc-page-account .woocommerce-address-fields__field-wrapper .form-row-last, .hc-page-account form.woocommerce-EditAccountForm .form-row-first, .hc-page-account form.woocommerce-EditAccountForm .form-row-last{ grid-column:auto; }
.hc-page-account .woocommerce-address-fields__field-wrapper .form-row-wide, .hc-page-account form.woocommerce-EditAccountForm .form-row-wide, .hc-page-account form.woocommerce-EditAccountForm fieldset, .hc-page-account form.woocommerce-EditAccountForm > p:last-of-type, .hc-page-account form.woocommerce-EditAccountForm .clear, .hc-page-account form.woocommerce-EditAccountForm > p:not(.form-row){ grid-column:1 / -1; }
.hc-page-account form.woocommerce-EditAccountForm fieldset{ border:1px solid #ececf0; border-radius:16px; padding:20px; margin:8px 0 20px; }
.hc-page-account form.woocommerce-EditAccountForm legend{ font:800 17px var(--hc-body); padding:0 8px; }
.hc-page-account .woocommerce-address-fields .button, .hc-page-account form.woocommerce-EditAccountForm button.button{ margin-top:6px; }
.hc-page-account em, .hc-page-account .description{ font-size:13px; color:#8b8b93; }

/* ---- logged-out: login / register cards ---- */
body:not(.logged-in) .hc-page-account .woocommerce{ max-width:1020px; margin:0 auto; }
body:not(.logged-in) .hc-page-account #customer_login{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:24px; }
body:not(.logged-in) .hc-page-account #customer_login > div{ float:none !important; width:auto !important; }
body:not(.logged-in) .hc-page-account .woocommerce h2{ font:800 26px/1.2 var(--hc-body); margin:0 0 16px; color:#111114; }
body:not(.logged-in) .hc-page-account form.woocommerce-form-login, body:not(.logged-in) .hc-page-account form.woocommerce-form-register, body:not(.logged-in) .hc-page-account form.lost_reset_password{ background:#fff; border:1px solid #ececf0 !important; border-radius:20px !important; padding:clamp(22px,3vw,34px) !important; margin:0 !important; box-shadow:0 10px 34px rgba(0,0,0,.06); }
body:not(.logged-in) .hc-page-account .woocommerce > form.woocommerce-form-login, body:not(.logged-in) .hc-page-account .woocommerce > form.lost_reset_password{ max-width:480px; margin:0 auto !important; }
body:not(.logged-in) .hc-page-account .woocommerce > h2{ max-width:480px; margin-inline:auto; text-align:center; }
body:not(.logged-in) .hc-page-account .woocommerce-privacy-policy-text{ font-size:13px; color:#8b8b93; }

/* ================= RESPONSIVE ================= */
@media (max-width:1100px){
	.hc-page-cart .woocommerce{ grid-template-columns:1fr; }
	.hc-page-cart .woocommerce > form.woocommerce-cart-form, .hc-page-cart .cart_totals{ grid-column:1; }
	.hc-page-cart .woocommerce > form.woocommerce-cart-form{ grid-row:2; }
	.hc-page-cart .cart_totals{ grid-row:3; position:relative; top:auto; margin-top:22px; }
}
@media (max-width:900px){
	body.logged-in .hc-page-account .woocommerce{ grid-template-columns:1fr; }
	.hc-acc-user, .hc-page-account .woocommerce-MyAccount-navigation, .hc-page-account .woocommerce-MyAccount-content{ grid-column:1; }
	.hc-acc-user{ grid-row:2; }
	.hc-page-account .woocommerce-MyAccount-navigation{ grid-row:3; margin-bottom:18px; }
	.hc-page-account .woocommerce-MyAccount-content{ grid-row:4; }
	.hc-page-account .woocommerce-MyAccount-navigation ul{ display:flex; gap:6px; overflow-x:auto; }
	.hc-page-account .woocommerce-MyAccount-navigation li a{ white-space:nowrap; }
	.hc-tiles{ grid-template-columns:1fr; }
	body:not(.logged-in) .hc-page-account #customer_login{ grid-template-columns:1fr; }
}
@media (max-width:640px){
	.hc-page-cart table.cart tr.cart_item{ grid-template-columns:84px minmax(0,1fr) auto; gap:6px 14px; padding:14px; }
	.hc-page-cart table.cart td.product-thumbnail img{ width:84px !important; height:84px !important; }
	.hc-page-cart table.cart td.product-name a{ font-size:15px; }
	.hc-page-cart table.cart td.actions{ flex-direction:column; align-items:stretch; }
	.hc-page-cart .coupon{ flex-basis:auto; }
	.hc-page-cart .cart_totals{ padding:20px; }
	.hc-page-account .woocommerce-Addresses{ grid-template-columns:1fr; }
	.hc-page-account .woocommerce-address-fields__field-wrapper, .hc-page-account form.woocommerce-EditAccountForm{ grid-template-columns:1fr; }
	.hc-page-account table.woocommerce-orders-table{ display:block; border:0 !important; }
	.hc-page-account table.woocommerce-orders-table thead{ display:none; }
	.hc-page-account table.woocommerce-orders-table tbody{ display:grid; gap:12px; }
	.hc-page-account table.woocommerce-orders-table tr{ display:block; border:1px solid #ececf0; border-radius:16px; padding:6px 0; }
	.hc-page-account table.woocommerce-orders-table td{ display:flex !important; justify-content:space-between; gap:12px; border:0 !important; padding:10px 16px !important; }
	.hc-page-account table.woocommerce-orders-table td::before{ content:attr(data-title); font-weight:700; color:#55555e; }
	.hc-page-account td.woocommerce-orders-table__cell-order-status::before{ content:attr(data-title); width:auto; height:auto; border-radius:0; background:none !important; display:inline; margin:0; }
}
</style>
	<?php
}, 30 );

/* ------------------------------------------------------------------
 * JS: + / - buttons and automatic cart update
 * ---------------------------------------------------------------- */

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return;
	}
	?>
<script id="hc-cart-js">
(function(){
	var timer;
	function schedule(){
		clearTimeout(timer);
		timer=setTimeout(function(){
			var b=document.querySelector('.hc-page-cart button[name="update_cart"]');
			if(b){ b.disabled=false; b.removeAttribute('aria-disabled'); b.click(); }
		},600);
	}
	function init(){
		document.querySelectorAll('.hc-page-cart .quantity').forEach(function(q){
			var i=q.querySelector('input.qty');
			if(!i||q.getAttribute('data-hc')) return;
			q.setAttribute('data-hc','1');
			function mk(txt,dir){
				var bt=document.createElement('button'); bt.type='button'; bt.className='hc-qb'; bt.textContent=txt; bt.setAttribute('aria-label',dir>0?'+':'-');
				bt.addEventListener('click',function(){
					var step=parseFloat(i.step)||1, min=i.min===''?0:parseFloat(i.min), max=i.max===''?Infinity:parseFloat(i.max), v=(parseFloat(i.value)||0)+dir*step;
					i.value=Math.max(min,Math.min(max,v)); i.dispatchEvent(new Event('change',{bubbles:true}));
				});
				return bt;
			}
			q.insertBefore(mk('\u2212',-1),i); q.appendChild(mk('+',1));
			i.addEventListener('change',schedule);
		});
	}
	init();
	if(window.jQuery){ window.jQuery(document.body).on('updated_wc_div updated_cart_totals',init); }
})();
</script>
	<?php
}, 31 );