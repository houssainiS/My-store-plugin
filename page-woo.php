<?php
/**
 * Page template for the Cart and My Account pages.
 * Used through the template_include filter in account-cart.php.
 *
 * It prints the banner, then the real WooCommerce cart / account screens.
 * (The classic cart is used on purpose: it is what the design below is made for.)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

hc_wc_page_banner();
?>
<main id="main" class="hc-wc-page <?php echo is_cart() ? 'hc-page-cart' : 'hc-page-account'; ?>">
	<div class="hc-shop-in">
		<?php
		if ( is_cart() ) {
			echo do_shortcode( '[woocommerce_cart]' ); // phpcs:ignore
		} else {
			echo do_shortcode( '[woocommerce_my_account]' ); // phpcs:ignore
		}
		?>
	</div>
</main>
<?php
get_footer();