<?php if ( is_active_sidebar( 'pt-page-sidebar' ) ) : ?>
<aside class="site-sidebar" aria-label="<?php esc_attr_e( 'Page sidebar', 'programming-tutorials' ); ?>">
	<?php dynamic_sidebar( 'pt-page-sidebar' ); ?>
</aside>
<?php endif; ?>
