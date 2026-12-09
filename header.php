<?php
/** Site header */
$is_home  = is_front_page();
$is_tut   = is_page( 'tutorials' ) || is_page( 'lesson' ) || pt_is_guide();
$is_premium = is_page( 'advanced-courses' ) || pt_is_paid_course_page();
$pt_courses = pt_paid_courses();
$pt_menu_locations = get_nav_menu_locations();
$pt_header_menu_id = isset( $pt_menu_locations['pt_header_menu'] ) ? absint( $pt_menu_locations['pt_header_menu'] ) : 0;
$pt_header_menu_items = $pt_header_menu_id ? wp_get_nav_menu_items( $pt_header_menu_id ) : array();
$pt_has_header_menu = is_array( $pt_header_menu_items ) && ! empty( $pt_header_menu_items );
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
<div class="reading-progress" id="readingProgress" role="progressbar" aria-label="<?php esc_attr_e( 'Page reading progress', 'programming-tutorials' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><span></span></div>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to main content', 'programming-tutorials' ); ?></a>

<header class="site-header">
  <div class="container nav">
    <a href="<?php echo esc_url( pt_url( '' ) ); ?>" class="logo" data-home-layout="header-brand" aria-label="<?php esc_attr_e( 'Programming Tutorials home', 'programming-tutorials' ); ?>"><svg class="logo-mark" data-home-item="mark" viewBox="0 0 64 64" aria-hidden="true"><path class="mark-badge" d="M32 3 57 17.5v29L32 61 7 46.5v-29L32 3Z"/><path class="mark-morph-target" opacity="0" pointer-events="none" d="M32 4C47.46 4 60 16.54 60 32S47.46 60 32 60 4 47.46 4 32 16.54 4 32 4Z"/><path class="mark-inner" d="M32 9 52 20.5v23L32 55 12 43.5v-23L32 9Z"/><path class="mark-code" d="m24 22-9.5 10L24 42m16-20 9.5 10L40 42"/><path class="mark-slash" d="m35.5 20-7 24"/><circle class="mark-spark" cx="47" cy="14" r="1.6"/>    </svg><span data-home-item="name">Programming<br><b>Tutorials</b></span></a>
    <button class="nav-toggle" type="button" aria-label="Open menu" aria-controls="menu" aria-expanded="false"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
    <nav class="menu" id="menu" data-home-layout="header-nav"<?php echo $pt_has_header_menu ? ' data-native-menu="header"' : ''; ?>>
      <?php if ( $pt_has_header_menu ) : ?>
        <?php
        wp_nav_menu( array(
            'menu'           => $pt_header_menu_id,
            'theme_location' => 'pt_header_menu',
            'container'      => false,
            'menu_class'     => 'wp-nav-menu',
            'depth'          => 0,
            'fallback_cb'    => false,
        ) );
        ?>
      <?php else : ?>
      <a data-home-item="home" href="<?php echo esc_url( pt_url( '' ) ); ?>"<?php echo $is_home ? ' class="active"' : ''; ?>><i class="fa-solid fa-house"></i> Home</a>
      <div class="dropdown" data-home-item="courses">
        <a href="<?php echo esc_url( pt_url( '' ) ); ?>#languages" class="dd-toggle" aria-controls="course-menu" aria-expanded="false"><i class="fa-solid fa-book-open" aria-hidden="true"></i> Courses <i class="fa-solid fa-chevron-down small" aria-hidden="true"></i></a>
        <ul class="dd-menu" id="course-menu">
          <li><a href="<?php echo esc_url( pt_url( 'advanced-courses' ) ); ?>"<?php echo $is_premium ? ' class="active"' : ''; ?>><i class="fa-solid fa-crown" aria-hidden="true"></i> Advanced Courses</a></li>
          <?php foreach ( pt_guides() as $slug => $label ) : ?>
            <li><a href="<?php echo esc_url( pt_url( 'tutorials/' . $slug ) ); ?>"><i class="<?php echo esc_attr( isset( $pt_courses[ $slug ]['icon'] ) ? $pt_courses[ $slug ]['icon'] : 'fa-solid fa-code' ); ?>" aria-hidden="true"></i> <?php echo esc_html( $label ); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <a data-home-item="tutorials" href="<?php echo esc_url( pt_url( 'tutorials' ) ); ?>"<?php echo $is_tut ? ' class="active"' : ''; ?>><i class="fa-solid fa-play"></i> Tutorials</a>
      <a data-home-item="about" href="<?php echo esc_url( pt_url( '' ) ); ?>#why"><i class="fa-solid fa-circle-info"></i> About</a>
      <a data-home-item="team" href="<?php echo esc_url( pt_url( '' ) ); ?>#team"><i class="fa-solid fa-user-group"></i> Our Team</a>
      <?php foreach ( pt_get_home_custom_pages() as $pt_custom_page ) : ?>
        <a data-home-item="<?php echo esc_attr( 'custom-page-' . $pt_custom_page['id'] ); ?>" href="<?php echo esc_url( pt_get_home_custom_page_url( $pt_custom_page ) ); ?>"<?php echo ! empty( $pt_custom_page['page_id'] ) && is_page( $pt_custom_page['page_id'] ) ? ' class="active"' : ''; ?>><?php echo esc_html( $pt_custom_page['title'] ); ?></a>
      <?php endforeach; ?>
      <?php endif; ?>
    </nav>
    <?php if ( $is_home ) : ?>
    <form class="search" role="search" data-home-layout="header-search">
      <input data-home-item="query" type="search" id="searchInput" placeholder="Search tutorials..." aria-label="Search tutorials">
      <button data-home-item="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
    <?php endif; ?>
    <div class="auth" data-home-layout="header-auth">
      <?php if ( is_user_logged_in() ) : $u = wp_get_current_user(); ?>
        <span class="auth-user" data-home-item="user" title="<?php echo esc_attr( $u->user_email ); ?>"><?php echo esc_html( $u->display_name ); ?></span>
        <a data-home-item="logout" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="btn btn-ghost sm">Log out</a>
      <?php else : ?>
        <a data-home-item="login" href="<?php echo esc_url( pt_url( 'login' ) ); ?>" class="btn btn-ghost sm">Login</a>
        <a data-home-item="signup" href="<?php echo esc_url( pt_url( 'signup' ) ); ?>" class="btn btn-solid sm">Sign Up</a>
      <?php endif; ?>
    </div>
  </div>
</header>
