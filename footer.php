<?php
/**
 * The footer template.
 *
 * @package Demo_Store
 */
?>

	<footer class="site-footer">
		<div class="container">
			<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
				<div class="footer-widgets">
					<div class="footer-column"><?php dynamic_sidebar( 'footer-1' ); ?></div>
					<div class="footer-column"><?php dynamic_sidebar( 'footer-2' ); ?></div>
					<div class="footer-column"><?php dynamic_sidebar( 'footer-3' ); ?></div>
				</div>
			<?php endif; ?>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer Menu', 'demo-store' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'menu_id'        => 'footer-menu',
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php endif; ?>

			<div class="site-info">
				<p>
					<?php
					printf(
						/* translators: %s: site name. */
						esc_html__( '&copy; %1$s %2$s. All rights reserved.', 'demo-store' ),
						esc_html( gmdate( 'Y' ) ),
						esc_html( get_bloginfo( 'name' ) )
					);
					?>
					<br>
					<?php
					printf(
						/* translators: %s: theme name. */
						esc_html__( 'Powered by WordPress &middot; %s theme by Mayank Chandel', 'demo-store' ),
						'Demo Store'
					);
					?>
				</p>
			</div><!-- .site-info -->
		</div>
	</footer><!-- .site-footer -->

<?php wp_footer(); ?>
</body>
</html>
