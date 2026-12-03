<?php
/**
 * The main template file (blog home / post archive).
 *
 * On the front page it shows a hero and a demo services section above
 * the post loop. All sample text is generic demo content.
 *
 * @package Demo_Store
 */

get_header();
?>

<?php if ( is_front_page() ) : ?>
	<section class="hero">
		<div class="container">
			<h1><?php esc_html_e( 'Welcome to Demo Store', 'demo-store' ); ?></h1>
			<p><?php esc_html_e( 'Your friendly local shop for everyday essentials, repairs and helpful advice — demo content for this sample theme.', 'demo-store' ); ?></p>
			<a class="btn btn-primary" href="#services"><?php esc_html_e( 'Our Services', 'demo-store' ); ?></a>
			<a class="btn btn-outline" href="#latest-posts"><?php esc_html_e( 'Latest News', 'demo-store' ); ?></a>
		</div>
	</section>

	<section class="services" id="services">
		<div class="container">
			<h2><?php esc_html_e( 'What We Do', 'demo-store' ); ?></h2>
			<p style="text-align:center; color:#5f6b73;"><?php esc_html_e( 'Sample services shown for demonstration purposes only.', 'demo-store' ); ?></p>
			<div class="services-grid">
				<article class="service-card">
					<h3><?php esc_html_e( 'Everyday Essentials', 'demo-store' ); ?></h3>
					<p><?php esc_html_e( 'A wide range of quality everyday products, restocked weekly and fairly priced.', 'demo-store' ); ?></p>
					<p class="service-price"><?php esc_html_e( 'From $5', 'demo-store' ); ?></p>
				</article>
				<article class="service-card">
					<h3><?php esc_html_e( 'Repairs & Help', 'demo-store' ); ?></h3>
					<p><?php esc_html_e( 'Friendly help with small repairs and setup, with honest advice and no obligation.', 'demo-store' ); ?></p>
					<p class="service-price"><?php esc_html_e( 'Free quote', 'demo-store' ); ?></p>
				</article>
				<article class="service-card">
					<h3><?php esc_html_e( 'Local Delivery', 'demo-store' ); ?></h3>
					<p><?php esc_html_e( 'Same-day delivery within the local area on orders placed before noon.', 'demo-store' ); ?></p>
					<p class="service-price"><?php esc_html_e( 'From $2', 'demo-store' ); ?></p>
				</article>
			</div>
		</div>
	</section>
<?php endif; ?>

<main id="primary" class="site-content">
	<div class="container">
		<div class="content-area">
			<div class="main-column">
				<?php if ( ! is_front_page() ) : ?>
					<header class="page-header">
						<h1 class="page-title">
							<?php
							if ( is_home() ) {
								single_post_title();
							} else {
								esc_html_e( 'Latest Posts', 'demo-store' );
							}
							?>
						</h1>
					</header>
				<?php else : ?>
					<h2 id="latest-posts" style="margin-top:8px;"><?php esc_html_e( 'Latest News', 'demo-store' ); ?></h2>
				<?php endif; ?>

				<?php if ( have_posts() ) : ?>
					<?php while ( have_posts() ) : the_post(); ?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="post-thumbnail">
									<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'demo-store-featured' ); ?></a>
								</div>
							<?php endif; ?>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="entry-meta">
								<?php
								printf(
									/* translators: 1: post date, 2: author. */
									esc_html__( 'Posted on %1$s by %2$s', 'demo-store' ),
									esc_html( get_the_date() ),
									esc_html( get_the_author() )
								);
								?>
							</div>
							<div class="entry-summary">
								<?php the_excerpt(); ?>
							</div>
						</article>
					<?php endwhile; ?>

					<?php the_posts_pagination(); ?>

				<?php else : ?>
					<article class="post-card">
						<h2><?php esc_html_e( 'Nothing here yet', 'demo-store' ); ?></h2>
						<p><?php esc_html_e( 'No posts have been published yet. Add a post from the WordPress dashboard and it will appear here.', 'demo-store' ); ?></p>
						<?php get_search_form(); ?>
					</article>
				<?php endif; ?>
			</div><!-- .main-column -->

			<?php get_sidebar(); ?>
		</div><!-- .content-area -->
	</div>
</main><!-- #primary -->

<?php
get_footer();
