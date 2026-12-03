<?php
/**
 * 404 (page not found) template.
 *
 * @package Demo_Store
 */

get_header();
?>

<main id="primary" class="site-content">
	<div class="container">
		<div class="content-area no-sidebar">
			<article class="post-card">
				<h1><?php esc_html_e( 'Page not found', 'demo-store' ); ?></h1>
				<p><?php esc_html_e( 'Sorry, the page you are looking for does not exist or has been moved. Try searching, or go back to the home page.', 'demo-store' ); ?></p>
				<?php get_search_form(); ?>
				<p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'demo-store' ); ?></a></p>
			</article>
		</div>
	</div>
</main>

<?php
get_footer();
