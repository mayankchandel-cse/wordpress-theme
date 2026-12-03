<?php
/**
 * The sidebar template — renders the "Sidebar" widget area.
 *
 * @package Demo_Store
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside class="widget-area">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside><!-- .widget-area -->
