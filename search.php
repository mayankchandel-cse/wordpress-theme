<?php
/**
 * Search results template.
 *
 * @package Demo_Store
 */

get_header();
?>

<main id="primary" class="site-content">
	<div class="container">
		<div class="content-area">
			<div class="main-column">
				<header class="page-header">
					<h1 class="page-title">
						<?php
						printf(
							/* translators: %s: search query. */
							esc_html__( 'Search results for: %s', 'demo-store' ),
							'<span>' . esc_html( get_search_query() ) . '</span>'
						);
						?>
					</h1>
				</header>

				<?php if ( have_posts() ) : ?>
					<?php while ( have_posts() ) : the_post(); ?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="entry-summary"><?php the_excerpt(); ?></div>
						</article>
					<?php endwhile; ?>
					<?php the_posts_pagination(); ?>
				<?php else : ?>
					<article class="post-card">
						<h2><?php esc_html_e( 'Nothing found', 'demo-store' ); ?></h2>
						<p><?php esc_html_e( 'Sorry, nothing matched your search. Try different keywords.', 'demo-store' ); ?></p>
						<?php get_search_form(); ?>
					</article>
				<?php endif; ?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</div>
</main>

<?php
get_footer();
