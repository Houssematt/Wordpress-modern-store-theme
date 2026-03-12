<?php
/**
 * The template for displaying the front page.
 *
 * This template maps to the Homepage layout defined in the design blueprint.
 *
 * @package Modern_Store
 */

get_header();
?>

	<main id="primary" class="site-main">

		<!-- Hero Section -->
		<section class="hero-section" style="background-color: var(--secondary); padding: 100px 0; text-align: center;">
			<div class="container">
				<h1 style="font-size: 3.5rem; margin-bottom: 20px;">Elevate Your Lifestyle</h1>
				<p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 40px; max-width: 600px; margin-inline: auto;">
					Discover our curated collection of high-quality products designed for modern living.
				</p>
				<a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn btn-primary">Shop the Collection</a>
			</div>
		</section>

		<!-- Featured Categories Dummy Block -->
		<section class="section categories-section">
			<div class="container">
				<h2 class="section-title" style="text-align: center;">Shop by Category</h2>
				<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-top: 40px;">
					<!-- Category 1 -->
					<div style="background: var(--bg-color); border: 1px solid #ebebeb; padding: 40px 20px; text-align: center; border-radius: var(--border-radius);">
						<h3>Men</h3>
						<a href="#" class="btn btn-outline">Explore</a>
					</div>
					<!-- Category 2 -->
					<div style="background: var(--bg-color); border: 1px solid #ebebeb; padding: 40px 20px; text-align: center; border-radius: var(--border-radius);">
						<h3>Women</h3>
						<a href="#" class="btn btn-outline">Explore</a>
					</div>
					<!-- Category 3 -->
					<div style="background: var(--bg-color); border: 1px solid #ebebeb; padding: 40px 20px; text-align: center; border-radius: var(--border-radius);">
						<h3>Accessories</h3>
						<a href="#" class="btn btn-outline">Explore</a>
					</div>
				</div>
			</div>
		</section>

		<!-- WooCommerce Featured Products Shortcode -->
		<section class="section featured-products">
			<div class="container">
				<h2 class="section-title" style="text-align: center; margin-bottom: 40px;">New Arrivals</h2>
				<?php 
				if ( class_exists( 'WooCommerce' ) ) {
					echo do_shortcode( '[products limit="4" columns="4" visibility="visible" orderby="date" order="DESC"]' ); 
				} else {
					echo '<p style="text-align:center;">WooCommerce is required to display products.</p>';
				}
				?>
			</div>
		</section>

		<!-- Brand Story Section -->
		<section class="section brand-story" style="background-color: var(--primary); color: #fff;">
			<div class="container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
				<div class="story-image" style="background: #333; aspect-ratio: 4/3; border-radius: var(--border-radius); display: flex; align-items:center; justify-content:center; color:#666;">
					[Brand Image Placeholder]
				</div>
				<div class="story-content">
					<h2 style="color: var(--accent);">Our Philosophy</h2>
					<p style="margin-bottom: 20px; color: #ccc;">We believe in sustainable practices and uncompromising quality. Every piece is crafted with attention to detail and a commitment to excellence.</p>
					<a href="#" class="btn btn-accent">Read Our Story</a>
				</div>
			</div>
		</section>

		<!-- Newsletter Section -->
		<section class="section newsletter-section" style="background-color: var(--secondary); text-align: center;">
			<div class="container" style="max-width: 600px;">
				<h2 style="margin-bottom: 10px;">Join Our Club & Get 10% Off</h2>
				<p style="color: var(--text-light); margin-bottom: 30px;">Subscribe to our newsletter for exclusive offers and updates.</p>
				<form action="#" style="display: flex; gap: 10px; justify-content: center;">
					<input type="email" placeholder="Enter your email address" style="padding: 12px; border: 1px solid #ccc; border-radius: var(--border-radius); flex-grow: 1; max-width: 300px; font-family: var(--font-body);">
					<button type="submit" class="btn btn-primary">Subscribe</button>
				</form>
			</div>
		</section>

	</main><!-- #main -->

<?php
get_footer();
