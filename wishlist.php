<?php
/**
 * Wishlist page  ->  shortcode [houssaini_wishlist]
 * Loaded by houssaini-core.php
 *
 * The heart buttons save products in the visitor's browser (see featured.php).
 * This page reads that list and shows the products with the same cards as the shop:
 * - banner + breadcrumb
 * - toolbar: number of items, "Add all to cart", "Clear all"
 * - product grid (click the red heart to remove a product)
 * - empty state with "You might like" products
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* hide Hello Elementor's page title on the page that uses the shortcode */
add_filter( 'hello_elementor_page_title', function ( $show ) {
	if ( is_singular() && has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), 'houssaini_wishlist' ) ) {
		return false;
	}
	return $show;
}, 20 );

/* returns the product cards for the ids saved in the browser */
add_action( 'wc_ajax_hc_wishlist', function () {
	$raw = isset( $_POST['ids'] ) ? sanitize_text_field( wp_unslash( $_POST['ids'] ) ) : ''; // phpcs:ignore
	$ids = array_slice( array_unique( array_filter( array_map( 'absint', explode( ',', $raw ) ) ) ), 0, 60 );
	$html  = '';
	$found = array();
	foreach ( $ids as $id ) {
		$p = wc_get_product( $id );
		if ( ! $p || 'publish' !== $p->get_status() || ! $p->is_visible() ) {
			continue;
		}
		$found[] = (string) $id;
		$html   .= '<li class="product hc-wl-item" data-id="' . (int) $id . '">' . hc_render_product_card( $p ) . '</li>';
	}
	wp_send_json_success( array( 'html' => $html, 'ids' => $found ) );
} );

add_shortcode( 'houssaini_wishlist', function () {
	if ( ! function_exists( 'WC' ) ) {
		return '';
	}
	$shop = wc_get_page_permalink( 'shop' );
	$bg   = hc_img( 'shop_bar' );
	if ( ! $bg ) {
		$bg = hc_img( 'hero_bg' );
	}
	$suggest = function_exists( 'hc_get_featured_products' ) ? hc_get_featured_products( 4 ) : array();

	ob_start();
	?>
	<style id="hc-wl-css">
	.hc-wl{ width:100vw; margin-inline:calc(50% - 50vw); font-family:var(--hc-body,'Inter',sans-serif); color:#111114; }
	.hc-wl *, .hc-wl *::before, .hc-wl *::after{ box-sizing:border-box; }
	.hc-wl .hc-c-in{ max-width:1680px; margin:0 auto; padding-inline:clamp(16px,2.4vw,42px); }
	.hc-wl em{ font-style:normal; color:#e4161c; }

	/* ---- banner ---- */
	.hc-wlb{ position:relative; display:flex; align-items:center; min-height:clamp(220px,17vw,320px); background:#0b0b0d var(--hc-wlbg) center/cover no-repeat; color:#fff; overflow:hidden; isolation:isolate; }
	.hc-wlb::before{ content:""; position:absolute; inset:0; z-index:-1; background:linear-gradient(90deg,rgba(11,11,13,.85) 0%,rgba(11,11,13,.5) 38%,rgba(11,11,13,0) 68%); }
	html[dir="rtl"] .hc-wlb::before{ background:linear-gradient(270deg,rgba(11,11,13,.85) 0%,rgba(11,11,13,.5) 38%,rgba(11,11,13,0) 68%); }
	.hc-wlb .hc-c-in{ width:100%; padding-block:clamp(30px,4vw,60px); }
	.hc-wlb-crumb{ display:flex; align-items:center; gap:12px; margin-bottom:16px; font:600 14px var(--hc-body); color:#fff; }
	.hc-wlb-crumb a{ color:#e4161c !important; text-decoration:none !important; transition:color .2s; }
	.hc-wlb-crumb a:hover{ color:#fff !important; }
	.hc-wlb-crumb i{ width:7px; height:7px; border-top:1.5px solid rgba(255,255,255,.6); border-inline-end:1.5px solid rgba(255,255,255,.6); transform:rotate(45deg); }
	html[dir="rtl"] .hc-wlb-crumb i{ transform:rotate(-135deg); }
	.hc-wlb h1{ margin:0 0 14px; color:#fff; font:900 clamp(38px,4.6vw,76px)/1 var(--hc-head); letter-spacing:-.01em; }
	.hc-wlb p{ margin:0; max-width:46ch; color:rgba(255,255,255,.88); font:500 clamp(15px,1.25vw,19px)/1.5 var(--hc-body); }
	.hc-wlb-line{ display:block; width:50px; height:3px; margin-top:22px; border-radius:2px; background:#e4161c; }

	/* ---- toolbar ---- */
	.hc-wl-main{ padding-top:clamp(22px,2.6vw,36px); }
	.hc-wl-bar{ display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px 16px; margin-bottom:20px; padding:10px 10px 10px 18px; padding-inline:18px 10px; background:#fff; border:1px solid #ececf0; border-radius:16px; box-shadow:0 2px 10px rgba(0,0,0,.03); }
	.hc-wl-count{ display:flex; align-items:center; gap:12px; font:600 15px var(--hc-body); color:#33333a; }
	.hc-wl-count i{ width:40px; height:40px; border-radius:50%; background:#fdeced; color:#e4161c; display:grid; place-items:center; font-size:19px; }
	.hc-wl-count i svg{ width:1em; height:1em; display:block; }
	.hc-wl-count i svg path{ fill:currentColor; }
	.hc-wl-count b{ color:#111114; font-weight:800; }
	.hc-wl-hint{ color:#8b8b93; font-weight:400; font-size:13.5px; }
	.hc-wl-actions{ display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
	.hc-wl .hc-wl-btn{ display:inline-flex; align-items:center; gap:10px; height:46px; padding:0 22px; border-radius:999px; border:0; background:#e4161c; color:#fff; font:700 14.5px var(--hc-body); cursor:pointer; box-shadow:0 10px 22px rgba(228,22,28,.26); transition:.25s; }
	.hc-wl .hc-wl-btn:hover{ background:#111114; color:#fff; transform:translateY(-1px); box-shadow:0 12px 26px rgba(0,0,0,.18); }
	.hc-wl .hc-wl-btn:focus, .hc-wl .hc-wl-btn:active{ background:#e4161c; color:#fff; }
	.hc-wl .hc-wl-btn svg{ width:18px; height:18px; display:block; }
	.hc-wl .hc-wl-btn.ghost, .hc-wl .hc-wl-btn.ghost:focus, .hc-wl .hc-wl-btn.ghost:active{ background:#fff; color:#55555e; border:1.5px solid #e0e0e6; box-shadow:none; }
	.hc-wl .hc-wl-btn.ghost:hover{ background:#fdeced; color:#e4161c; border-color:#f3c5c7; }
	.hc-wl .hc-wl-btn:disabled{ opacity:.5; pointer-events:none; }
	.hc-wl-msg{ width:100%; margin:-6px 0 18px; padding:12px 16px; border-radius:12px; background:#e7f6ee; color:#0a8f4d; font:600 14.5px var(--hc-body); }
	.hc-wl-msg.err{ background:#fdeced; color:#e4161c; }
	.hc-wl-msg:empty{ display:none; }

	/* ---- grid ---- */
	.hc-wl ul.hc-wl-grid{ list-style:none; margin:0; padding:0; display:grid; grid-template-columns:repeat(auto-fill,minmax(250px,1fr)); gap:18px; }
	.hc-wl-grid > li{ margin:0; padding:0; list-style:none; transition:opacity .3s, transform .3s; }
	.hc-wl-grid > li.out{ opacity:0; transform:scale(.92); }
	.hc-wl-grid .hc-pcard{ height:100%; }
	.hc-wl-sk{ border-radius:18px; border:1px solid #ececf0; background:#fff; padding:12px; }
	.hc-wl-sk span{ display:block; border-radius:12px; background:linear-gradient(90deg,#f1f1f4 25%,#f8f8fa 50%,#f1f1f4 75%); background-size:200% 100%; animation:hcWlSk 1.2s linear infinite; }
	.hc-wl-sk span:nth-child(1){ aspect-ratio:1/1; }
	.hc-wl-sk span:nth-child(2){ height:14px; width:40%; margin-top:16px; }
	.hc-wl-sk span:nth-child(3){ height:18px; width:85%; margin-top:10px; }
	.hc-wl-sk span:nth-child(4){ height:22px; width:35%; margin-top:18px; }
	@keyframes hcWlSk{ to{ background-position:-200% 0; } }

	/* product card (same as the shop) */
	.hc-pcard{ display:flex; flex-direction:column; background:#fff; border:1px solid #ececf0; border-radius:18px; padding:12px; transition:transform .3s cubic-bezier(.2,.7,.2,1), box-shadow .3s, border-color .3s; }
	.hc-pcard:hover{ transform:translateY(-6px); box-shadow:0 22px 44px rgba(0,0,0,.1); border-color:#e0e0e6; }
	.hc-pmedia{ position:relative; border-radius:13px; background:#f6f6f8; aspect-ratio:1/1; overflow:hidden; }
	.hc-pimg{ position:absolute; inset:0; display:grid; place-items:center; padding:9%; }
	.hc-pimg img{ max-width:100%; max-height:100%; width:auto; height:auto; object-fit:contain; transition:transform .5s cubic-bezier(.2,.7,.2,1), opacity .4s; mix-blend-mode:multiply; }
	.hc-pimg .hc-img-hover{ position:absolute; inset:9%; width:82%; height:82%; opacity:0; }
	.hc-pimg.has-hover:hover .hc-img-main{ opacity:0; }
	.hc-pimg.has-hover:hover .hc-img-hover{ opacity:1; }
	.hc-pcard:hover .hc-pimg img{ transform:scale(1.07); }
	.hc-tag{ position:absolute; top:12px; inset-inline-start:12px; z-index:2; padding:6px 12px; border-radius:8px; font:700 13px/1 var(--hc-body); color:#fff; background:#e4161c; }
	.hc-tag-new{ background:#111114; }
	.hc-tag-out{ background:#8b8b93; }
	.hc-heart{ position:absolute; top:10px; inset-inline-end:10px; z-index:2; width:36px; height:36px; border-radius:50%; border:0; background:#fff; color:#111114; display:grid; place-items:center; cursor:pointer; padding:0; font-size:18px; box-shadow:0 2px 8px rgba(0,0,0,.08); transition:.2s; }
	.hc-heart svg{ width:1em; height:1em; display:block; }
	.hc-heart:hover{ color:#e4161c; transform:scale(1.1); }
	.hc-heart.on{ background:#e4161c; color:#fff; }
	.hc-heart.on svg path{ fill:currentColor; }
	.hc-pinfo{ display:flex; flex-direction:column; gap:6px; padding:14px 6px 6px; flex:1; }
	.hc-pcat{ font:500 12px var(--hc-body); color:#8b8b93; text-transform:uppercase; letter-spacing:.05em; }
	.hc-ptitle{ margin:0; font:700 16px/1.35 var(--hc-body); display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; min-height:2.7em; }
	.hc-ptitle a{ color:inherit !important; text-decoration:none !important; }
	.hc-ptitle a:hover{ color:#e4161c !important; }
	.hc-pbuy{ margin-top:auto; padding-top:8px; display:flex; align-items:center; justify-content:space-between; gap:10px; }
	.hc-pprice{ font:700 18px var(--hc-body); display:flex; flex-wrap:wrap; align-items:baseline; gap:2px 8px; }
	.hc-pprice .amount{ font-weight:800; }
	.hc-pprice del{ order:2; color:#9a9aa3; font-weight:500; font-size:14px; }
	.hc-pprice ins{ order:1; text-decoration:none; color:#e4161c; }
	.hc-pprice > .amount, .hc-pprice > .woocommerce-Price-amount{ color:#e4161c; }
	.hc-pprice del .amount{ color:#9a9aa3; }
	.hc-pprice .screen-reader-text{ position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0 0 0 0); }
	.hc-add{ flex:0 0 42px; width:42px; height:42px; border-radius:50%; background:#e4161c; color:#fff !important; display:grid; place-items:center; font-size:20px; text-decoration:none !important; position:relative; transition:.25s; box-shadow:0 8px 18px rgba(228,22,28,.28); }
	.hc-add svg{ width:1em; height:1em; grid-area:1/1; }
	.hc-add:hover{ background:#111114; transform:scale(1.08); }
	.hc-add .hc-check{ opacity:0; transform:scale(.4); transition:.25s; }
	.hc-add.added .hc-check{ opacity:1; transform:none; }
	.hc-add.added svg:not(.hc-check){ opacity:0; }
	.hc-add.loading{ opacity:.6; pointer-events:none; }
	.hc-pcard .added_to_cart{ display:none !important; }

	/* ---- empty state ---- */
	.hc-wl-empty{ display:flex; flex-direction:column; align-items:center; text-align:center; gap:14px; padding:clamp(40px,6vw,80px) 20px; background:#f6f6f8; border-radius:22px; }
	.hc-wl-eico{ position:relative; width:110px; height:110px; border-radius:50%; background:#fff; color:#e4161c; display:grid; place-items:center; font-size:46px; box-shadow:0 14px 34px rgba(228,22,28,.15); margin-bottom:8px; }
	.hc-wl-eico::after{ content:""; position:absolute; inset:-10px; border-radius:50%; border:2px dashed #f3c5c7; animation:hcWlSpin 18s linear infinite; }
	.hc-wl-eico svg{ width:1em; height:1em; display:block; }
	@keyframes hcWlSpin{ to{ transform:rotate(360deg); } }
	.hc-wl-empty h2{ margin:0; font:900 clamp(26px,2.4vw,36px)/1.1 var(--hc-head); color:#111114; }
	.hc-wl-empty p{ margin:0 0 10px; max-width:44ch; color:#55555e; font-size:16px; line-height:1.6; }
	.hc-wl-suggest{ margin-top:clamp(30px,3.6vw,50px); }
	.hc-wl-shead{ display:flex; align-items:flex-end; justify-content:space-between; gap:16px; margin-bottom:22px; }
	.hc-wl-eyebrow{ display:flex; align-items:center; gap:12px; margin-bottom:8px; color:#e4161c; font:700 12.5px var(--hc-body); letter-spacing:.08em; text-transform:uppercase; }
	.hc-wl-eyebrow::before{ content:""; width:34px; height:3px; border-radius:2px; background:#e4161c; }
	.hc-wl-shead h2{ margin:0; font:800 clamp(24px,2.2vw,32px)/1.1 var(--hc-body); color:#111114; }
	.hc-wl-shead a{ display:inline-flex; align-items:center; gap:8px; color:#e4161c !important; font:600 15px var(--hc-body); text-decoration:none !important; white-space:nowrap; }
	.hc-wl-shead a svg{ width:16px; height:16px; }
	.hc-wl [hidden]{ display:none !important; }

	@media (max-width:900px){
		.hc-wl ul.hc-wl-grid{ grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
	}
	@media (max-width:640px){
		.hc-wl-bar{ padding:12px; }
		.hc-wl-hint{ display:none; }
		.hc-wl-actions{ width:100%; }
		.hc-wl .hc-wl-btn{ flex:1; justify-content:center; padding:0 14px; }
		.hc-pcard{ padding:8px; border-radius:14px; }
		.hc-pinfo{ padding:10px 4px 4px; }
		.hc-ptitle{ font-size:14px; }
		.hc-pprice{ font-size:15px; }
		.hc-add{ flex-basis:36px; width:36px; height:36px; font-size:17px; }
		.hc-wl-shead{ flex-direction:column; align-items:flex-start; gap:10px; }
	}
	@media (prefers-reduced-motion:reduce){ .hc-wl-eico::after, .hc-wl-sk span{ animation:none; } }
	</style>

	<div class="hc-wl">
		<section class="hc-wlb"<?php echo $bg ? ' style="--hc-wlbg:url(' . esc_url( $bg ) . ')"' : ''; ?>>
			<div class="hc-c-in">
				<nav class="hc-wlb-crumb" aria-label="breadcrumb">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'houssaini-core' ); ?></a><i></i><span><?php echo esc_html( get_the_title() ); ?></span>
				</nav>
				<h1><?php esc_html_e( 'My', 'houssaini-core' ); ?> <em><?php esc_html_e( 'Wishlist', 'houssaini-core' ); ?></em></h1>
				<p><?php esc_html_e( 'The products you love, saved in one place.', 'houssaini-core' ); ?></p>
				<span class="hc-wlb-line"></span>
			</div>
		</section>

		<section class="hc-wl-main">
			<div class="hc-c-in">
				<div class="hc-wl-bar" hidden>
					<span class="hc-wl-count"><i><?php echo hc_icon( 'heart' ); // phpcs:ignore ?></i><span><b class="hc-wl-n">0</b> <span class="hc-wl-label"></span></span><span class="hc-wl-hint"><?php esc_html_e( '· Click the red heart to remove an item', 'houssaini-core' ); ?></span></span>
					<span class="hc-wl-actions">
						<button type="button" class="hc-wl-btn ghost hc-wl-clear"><?php esc_html_e( 'Clear all', 'houssaini-core' ); ?></button>
						<button type="button" class="hc-wl-btn hc-wl-all"><?php echo hc_icon( 'cart' ); // phpcs:ignore ?><?php esc_html_e( 'Add all to cart', 'houssaini-core' ); ?></button>
					</span>
				</div>
				<div class="hc-wl-msg" role="status" aria-live="polite"></div>

				<ul class="hc-wl-grid">
					<?php for ( $i = 0; $i < 4; $i++ ) : ?>
						<li class="hc-wl-sk" aria-hidden="true"><span></span><span></span><span></span><span></span></li>
					<?php endfor; ?>
				</ul>

				<div class="hc-wl-empty" hidden>
					<span class="hc-wl-eico"><?php echo hc_icon( 'heart' ); // phpcs:ignore ?></span>
					<h2><?php esc_html_e( 'Your wishlist is empty', 'houssaini-core' ); ?></h2>
					<p><?php esc_html_e( 'Tap the heart on any product to save it here, so you can find it again later.', 'houssaini-core' ); ?></p>
					<a class="hc-btn" href="<?php echo esc_url( $shop ); ?>"><?php esc_html_e( 'Start Shopping', 'houssaini-core' ); ?><?php echo hc_icon( 'arrow' ); // phpcs:ignore ?></a>
				</div>

				<?php if ( $suggest ) : ?>
					<div class="hc-wl-suggest" hidden>
						<div class="hc-wl-shead">
							<div>
								<span class="hc-wl-eyebrow"><?php esc_html_e( 'Top picks', 'houssaini-core' ); ?></span>
								<h2><?php esc_html_e( 'You Might Like', 'houssaini-core' ); ?></h2>
							</div>
							<a href="<?php echo esc_url( $shop ); ?>"><?php esc_html_e( 'View All Products', 'houssaini-core' ); ?> <?php echo hc_icon( 'arrow' ); // phpcs:ignore ?></a>
						</div>
						<ul class="hc-wl-grid hc-wl-sgrid">
							<?php foreach ( $suggest as $p ) : ?>
								<li class="product"><?php echo hc_render_product_card( $p ); // phpcs:ignore ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</div>

	<script id="hc-wl-js">
	(function(){
		var d=document, KEY='hcWish';
		var URL=<?php echo wp_json_encode( class_exists( 'WC_AJAX' ) ? WC_AJAX::get_endpoint( 'hc_wishlist' ) : '' ); ?>;
		var T=<?php echo wp_json_encode( array(
			'one'     => __( 'item saved', 'houssaini-core' ),
			'many'    => __( 'items saved', 'houssaini-core' ),
			'confirm' => __( 'Remove all products from your wishlist?', 'houssaini-core' ),
			'adding'  => __( 'Adding...', 'houssaini-core' ),
			/* translators: %d: number of products */
			'added'   => __( '%d products added to your cart.', 'houssaini-core' ),
			'none'    => __( 'These products need options to be chosen first. Open them to add them to your cart.', 'houssaini-core' ),
			'err'     => __( 'Something went wrong. Please try again.', 'houssaini-core' ),
		) ); ?>;
		var grid=d.querySelector('.hc-wl-main .hc-wl-grid:not(.hc-wl-sgrid)'), bar=d.querySelector('.hc-wl-bar'), empty=d.querySelector('.hc-wl-empty'), sug=d.querySelector('.hc-wl-suggest'), msg=d.querySelector('.hc-wl-msg'), allBtn=d.querySelector('.hc-wl-all');
		if(!grid) return;

		function get(){ try{ return JSON.parse(localStorage.getItem(KEY))||[]; }catch(e){ return []; } }
		function save(a){ try{ localStorage.setItem(KEY,JSON.stringify(a)); }catch(e){} }
		function paint(){
			var w=get();
			d.querySelectorAll('.hc-wish-count').forEach(function(b){ b.textContent=w.length; });
			d.querySelectorAll('.hc-heart').forEach(function(h){ var on=w.indexOf(h.getAttribute('data-id'))>-1; h.classList.toggle('on',on); h.setAttribute('aria-pressed',on?'true':'false'); });
		}
		function refresh(){
			var n=grid.querySelectorAll('.hc-wl-item').length;
			bar.hidden=!n; empty.hidden=!!n; if(sug) sug.hidden=!!n;
			d.querySelector('.hc-wl-n').textContent=n;
			d.querySelector('.hc-wl-label').textContent=n===1?T.one:T.many;
			allBtn.disabled=!grid.querySelector('a.ajax_add_to_cart');
		}
		function load(){
			var w=get().slice().reverse(); /* newest first */
			if(!w.length||!URL){ grid.innerHTML=''; refresh(); return; }
			var fd=new FormData(); fd.append('ids',w.join(','));
			fetch(URL,{method:'POST',body:fd,credentials:'same-origin'})
				.then(function(r){ return r.json(); })
				.then(function(r){
					if(!r||!r.success) throw 0;
					grid.innerHTML=r.data.html;
					/* forget products that were deleted from the shop */
					var keep=get().filter(function(id){ return r.data.ids.indexOf(String(id))>-1; });
					save(keep); paint(); refresh();
				})
				.catch(function(){ grid.innerHTML=''; refresh(); });
		}

		/* heart clicked: the wishlist script updates the list first, then we follow */
		d.addEventListener('click',function(e){
			var h=e.target.closest('.hc-wl .hc-heart'); if(!h) return;
			setTimeout(function(){
				if(h.closest('.hc-wl-sgrid')){ if(get().length) load(); return; }
				var li=h.closest('.hc-wl-item');
				if(li&&get().indexOf(li.getAttribute('data-id'))<0){
					li.classList.add('out');
					setTimeout(function(){ li.remove(); refresh(); },300);
				}
			},0);
		});

		d.querySelector('.hc-wl-clear').addEventListener('click',function(){
			if(!window.confirm(T.confirm)) return;
			save([]); paint(); msg.textContent='';
			grid.querySelectorAll('.hc-wl-item').forEach(function(li){ li.classList.add('out'); });
			setTimeout(function(){ grid.innerHTML=''; refresh(); },300);
		});

		/* add every product that can go straight to the cart */
		allBtn.addEventListener('click',function(){
			var p=window.wc_add_to_cart_params, links=[].slice.call(grid.querySelectorAll('a.ajax_add_to_cart:not(.added)'));
			msg.className='hc-wl-msg'; msg.textContent='';
			if(!links.length){ msg.className='hc-wl-msg err'; msg.textContent=T.none; return; }
			if(!p||!p.wc_ajax_url){ links[0].click(); return; }
			var url=String(p.wc_ajax_url).replace('%%endpoint%%','add_to_cart'), done=0, last=null, label=allBtn.innerHTML;
			allBtn.disabled=true; allBtn.textContent=T.adding;
			links.reduce(function(chain,a){
				return chain.then(function(){
					a.classList.add('loading');
					var fd=new FormData(); fd.append('product_id',a.getAttribute('data-product_id')); fd.append('quantity',1);
					return fetch(url,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){ return r.json(); }).then(function(r){
						a.classList.remove('loading');
						if(r&&!r.error&&r.fragments){ done++; last=r; a.classList.add('added'); }
					}).catch(function(){ a.classList.remove('loading'); });
				});
			},Promise.resolve()).then(function(){
				allBtn.innerHTML=label; refresh();
				if(done){
					msg.textContent=T.added.replace('%d',done);
					if(window.jQuery) window.jQuery(d.body).trigger('added_to_cart',[last.fragments,last.cart_hash,window.jQuery()]);
				}else{ msg.className='hc-wl-msg err'; msg.textContent=T.err; }
			});
		});

		/* keep the banner flush under the header */
		var b=d.querySelector('.hc-wlb'), tb=d.querySelector('.hc-topbar'), hm=d.querySelector('.hc-main');
		function fit(){
			if(!b||!tb||!hm) return;
			b.style.marginTop='';
			var gap=b.getBoundingClientRect().top+window.scrollY-(tb.getBoundingClientRect().bottom+window.scrollY+hm.offsetHeight);
			if(Math.abs(gap)>0.5){ b.style.marginTop=(-gap)+'px'; }
		}
		fit(); window.addEventListener('load',fit); window.addEventListener('resize',fit);

		load();
	})();
	</script>
	<?php
	return ob_get_clean();
} );