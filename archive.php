<?php
/**
 * Archive template (categories, tags, dates, authors).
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
					<h1 class="page-title"><?php the_archive_title(); ?></h1>
					<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
				</header>

				<?php if ( have_posts() ) : ?>
					<?php while ( have_posts() ) : the_post(); ?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="entry-meta"><?php echo esc_html( get_the_date() ); ?></div>
							<div class="entry-summary"><?php the_excerpt(); ?></div>
						</article>
					<?php endwhile; ?>
					<?php the_posts_pagination(); ?>
				<?php else : ?>
					<p><?php esc_html_e( 'No posts found in this archive.', 'demo-store' ); ?></p>
				<?php endif; ?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</div>
</main>

<?php
get_footer();
