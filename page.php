<?php
/**
 * The template for displaying a single page.
 *
 * @package Demo_Store
 */

get_header();
?>

<main id="primary" class="site-content">
	<div class="container">
		<div class="content-area">
			<div class="main-column">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="post-thumbnail"><?php the_post_thumbnail( 'demo-store-featured' ); ?></div>
						<?php endif; ?>

						<h1><?php the_title(); ?></h1>

						<div class="entry-content">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'demo-store' ),
									'after'  => '</div>',
								)
							);
							?>
						</div>
					</article>

					<?php
					// Comments on pages, if open.
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				<?php endwhile; ?>
			</div><!-- .main-column -->

			<?php get_sidebar(); ?>
		</div><!-- .content-area -->
	</div>
</main><!-- #primary -->

<?php
get_footer();
