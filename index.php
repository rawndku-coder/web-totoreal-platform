<?php get_header(); ?>
<main class="container wp-page-content">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
  <article <?php post_class(); ?>>
    <h1><?php the_title(); ?></h1>
    <div><?php the_content(); ?></div>
  </article>
<?php endwhile; else : ?>
  <h1><?php esc_html_e( 'Nothing found', 'programming-tutorials' ); ?></h1>
<?php endif; ?>
</main>
<?php get_footer();
