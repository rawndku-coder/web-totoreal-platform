<?php /** Header for login / sign-up screens (no site header) */ ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'auth-page' ); ?>>
<?php wp_body_open(); ?>
<div class="reading-progress" id="readingProgress" role="progressbar" aria-label="<?php esc_attr_e( 'Page reading progress', 'programming-tutorials' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><span></span></div>
