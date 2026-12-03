<?php
/**
 * The template for displaying a single post.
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

						<div class="entry-meta">
							<?php
							printf(
								/* translators: 1: post date, 2: author, 3: category list. */
								esc_html__( 'Posted on %1$s by %2$s in %3$s', 'demo-store' ),
								esc_html( get_the_date() ),
								esc_html( get_the_author() ),
								wp_kses_post( get_the_category_list( ', ' ) )
							);
							?>
						</div>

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

						<footer class="entry-footer">
							<?php
							$tags = get_the_tag_list( '', ', ' );
							if ( $tags ) {
								printf(
									/* translators: %s: tag list. */
									esc_html__( 'Tagged: %s', 'demo-store' ),
									wp_kses_post( $tags )
								);
							}
							?>
						</footer>
					</article>

					<?php
					the_post_navigation(
						array(
							'prev_text' => '&larr; %title',
							'next_text' => '%title &rarr;',
						)
					);

					// Comments (threaded, if open).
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
