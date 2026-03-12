<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'modern-store' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="container header-inner">
			<div class="site-branding">
				<div class="site-logo">
					<?php
					if ( has_custom_logo() ) {
						the_custom_logo();
					} else {
						?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
						<?php
					}
					?>
				</div>
			</div><!-- .site-branding -->

			<nav id="site-navigation" class="main-navigation">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'menu_id'        => 'primary-menu',
						'fallback_cb'    => false, // Don't show pages fallback if menu isn't set
					)
				);
				?>
			</nav><!-- #site-navigation -->

			<div class="header-actions">
				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="header-icon-link" title="<?php esc_attr_e('My Account', 'modern-store'); ?>">
						Account
					</a>
					<a class="header-cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>" title="<?php esc_attr_e( 'View your shopping cart', 'modern-store' ); ?>">
						Cart
						<span class="cart-count">(<?php echo wp_kses_data( WC()->cart->get_cart_contents_count() ); ?>)</span>
					</a>
				<?php endif; ?>
			</div><!-- .header-actions -->
		</div><!-- .container -->
	</header><!-- #masthead -->
