<?php
/**
 * The header template.
 *
 * @package Demo_Store
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'demo-store' ); ?></a>

<header class="site-header">
	<div class="container">
		<div class="site-branding">
			<?php
			if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
				the_custom_logo();
			}
			?>
			<div>
				<?php if ( is_front_page() && is_home() ) : ?>
					<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
				<?php else : ?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php endif; ?>
				<?php
				$demo_store_description = get_bloginfo( 'description', 'display' );
				if ( $demo_store_description || is_customize_preview() ) :
					?>
					<p class="site-description"><?php echo esc_html( $demo_store_description ); ?></p>
				<?php endif; ?>
			</div>
		</div><!-- .site-branding -->

		<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'demo-store' ); ?>">
			<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e( 'Menu', 'demo-store' ); ?></button>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'fallback_cb'    => 'demo_store_fallback_menu',
				)
			);
			?>
		</nav><!-- #site-navigation -->
	</div>
</header><!-- .site-header -->

<?php
/**
 * Fallback menu (shown when no menu is assigned in Appearance > Menus):
 * a simple list of pages so navigation never renders empty.
 */
function demo_store_fallback_menu() {
	echo '<ul id="primary-menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'demo-store' ) . '</a></li>';
	wp_list_pages( array( 'title_li' => '' ) );
	echo '</ul>';
}
