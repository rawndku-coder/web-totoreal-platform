<?php
get_header();
$pt_has_sidebar = is_active_sidebar( 'pt-page-sidebar' );
?>
<main class="container wp-page-layout<?php echo $pt_has_sidebar ? ' has-sidebar' : ''; ?>">
  <div class="wp-page-content">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
	  <article <?php post_class(); ?>>
		<h1><?php the_title(); ?></h1>
		<div><?php the_content(); ?></div>
	  </article>
	<?php endwhile; else : ?>
	  <h1><?php esc_html_e( 'Nothing found', 'programming-tutorials' ); ?></h1>
	<?php endif; ?>
  </div>
  <?php if ( $pt_has_sidebar ) { get_sidebar(); } ?>
</main>
<?php get_footer();
