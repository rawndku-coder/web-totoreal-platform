<?php
/** Site header */
$is_home  = is_front_page();
$is_tut   = is_page( 'tutorials' ) || is_page( 'lesson' ) || pt_is_guide();
$is_premium = is_page( 'advanced-courses' ) || pt_is_paid_course_page();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#06130F">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
  <div class="container nav">
    <a href="<?php echo esc_url( pt_url( '' ) ); ?>" class="logo" aria-label="<?php esc_attr_e( 'Programming Tutorials home', 'programming-tutorials' ); ?>"><svg class="logo-mark" viewBox="0 0 64 64" aria-hidden="true"><path class="mark-badge" d="M32 3 57 17.5v29L32 61 7 46.5v-29L32 3Z"/><path class="mark-morph-target" opacity="0" pointer-events="none" d="M32 4C47.46 4 60 16.54 60 32S47.46 60 32 60 4 47.46 4 32 16.54 4 32 4Z"/><path class="mark-inner" d="M32 9 52 20.5v23L32 55 12 43.5v-23L32 9Z"/><path class="mark-code" d="m24 22-9.5 10L24 42m16-20 9.5 10L40 42"/><path class="mark-slash" d="m35.5 20-7 24"/><circle class="mark-spark" cx="47" cy="14" r="1.6"/></svg><span>Programming<br><b>Tutorials</b></span></a>
    <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false"><i class="fa-solid fa-bars"></i></button>
    <nav class="menu" id="menu">
      <a href="<?php echo esc_url( pt_url( '' ) ); ?>"<?php echo $is_home ? ' class="active"' : ''; ?>><i class="fa-solid fa-house"></i> Home</a>
      <div class="dropdown">
        <a href="<?php echo esc_url( pt_url( '' ) ); ?>#languages" class="dd-toggle" aria-expanded="false"><i class="fa-solid fa-book-open"></i> Courses <i class="fa-solid fa-chevron-down small"></i></a>
        <ul class="dd-menu">
          <li><a href="<?php echo esc_url( pt_url( 'advanced-courses' ) ); ?>"<?php echo $is_premium ? ' class="active"' : ''; ?>><i class="fa-solid fa-crown" aria-hidden="true"></i> Advanced Courses</a></li>
          <?php foreach ( pt_guides() as $slug => $label ) : ?>
            <li><a href="<?php echo esc_url( pt_url( 'tutorials/' . $slug ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <a href="<?php echo esc_url( pt_url( 'tutorials' ) ); ?>"<?php echo $is_tut ? ' class="active"' : ''; ?>><i class="fa-solid fa-play"></i> Tutorials</a>
      <a href="<?php echo esc_url( pt_url( '' ) ); ?>#why"><i class="fa-solid fa-circle-info"></i> About</a>
      <a href="<?php echo esc_url( pt_url( '' ) ); ?>#team"><i class="fa-solid fa-user-group"></i> Our Team</a>
    </nav>
    <?php if ( $is_home ) : ?>
    <form class="search" role="search">
      <input type="search" id="searchInput" placeholder="Search tutorials..." aria-label="Search tutorials">
      <button aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
    <?php endif; ?>
    <div class="auth">
      <?php if ( is_user_logged_in() ) : $u = wp_get_current_user(); ?>
        <span class="auth-user" title="<?php echo esc_attr( $u->user_email ); ?>"><?php echo esc_html( $u->display_name ); ?></span>
        <a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="btn btn-ghost sm">Log out</a>
      <?php else : ?>
        <a href="<?php echo esc_url( pt_url( 'login' ) ); ?>" class="btn btn-ghost sm">Login</a>
        <a href="<?php echo esc_url( pt_url( 'signup' ) ); ?>" class="btn btn-solid sm">Sign Up</a>
      <?php endif; ?>
    </div>
  </div>
</header>
