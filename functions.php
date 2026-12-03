<?php
/**
 * Programming Tutorials theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// Bump this when theme assets change so browsers fetch the latest CSS and JS.
define( 'PT_VERSION', '1.0.11' );

/* ---------------------------------------------------------------
 * Helpers
 * ------------------------------------------------------------- */

/** Language guides: slug => label. */
function pt_guides() {
	return array(
		'html'       => 'HTML',
		'css'        => 'CSS',
		'javascript' => 'JavaScript',
		'python'     => 'Python',
		'php'        => 'PHP',
		'mysql'      => 'MySQL',
	);
}

/** Pretty URL for a theme page, e.g. pt_url('tutorials/css'). '' = home. */
function pt_url( $path = '' ) {
	static $cache = array();
	$path = trim( $path, '/' );
	if ( '' === $path ) { return home_url( '/' ); }
	if ( ! isset( $cache[ $path ] ) ) {
		$page = get_page_by_path( $path );
		$cache[ $path ] = $page ? get_permalink( $page ) : home_url( '/' . $path . '/' );
	}
	return $cache[ $path ];
}

/** Render an optimized theme image. */
function pt_picture( $name, $alt = '', $width = '', $height = '', $loading = 'lazy' ) {
	$base = 'assets/img/' . $name;
	$jpg  = get_theme_file_uri( $base . '.jpg' );
	$size = '';
	if ( $width ) { $size .= ' width="' . esc_attr( $width ) . '"'; }
	if ( $height ) { $size .= ' height="' . esc_attr( $height ) . '"'; }
	return '<img class="member-image" src="' . esc_url( $jpg ) . '" alt="' . esc_attr( $alt ) . '"' . $size . ' loading="' . esc_attr( $loading ) . '" decoding="async">';
}

/** True on /tutorials/{language}/ pages. */
function pt_is_guide() {
	if ( ! is_page() ) { return false; }
	$post = get_queried_object();
	if ( ! $post || ! $post->post_parent ) { return false; }
	$parent = get_post( $post->post_parent );
	return $parent && 'tutorials' === $parent->post_name
		&& file_exists( get_theme_file_path( 'template-parts/guides/' . $post->post_name . '.php' ) );
}

/* ---------------------------------------------------------------
 * Theme setup + assets
 * ------------------------------------------------------------- */

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
	load_theme_textdomain( 'programming-tutorials', get_template_directory() . '/languages' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'pt-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap', array(), null );
	wp_enqueue_style( 'pt-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1' );
	wp_enqueue_style( 'pt-main', get_theme_file_uri( 'assets/css/main.css' ), array( 'pt-fonts', 'pt-fontawesome' ), PT_VERSION );

	// main.js is an ES module that imports its sibling files.
	wp_enqueue_script( 'pt-main', get_theme_file_uri( 'assets/js/main.js' ), array(), PT_VERSION, true );

	// Data the scripts need (loaded before the module runs).
	wp_add_inline_script(
		'pt-main',
		'window.PT = ' . wp_json_encode( array(
			'home'      => pt_url( '' ),
			'tutorials' => pt_url( 'tutorials' ),
			'lesson'    => pt_url( 'lesson' ),
			'guides'    => array_combine( array_keys( pt_guides() ), array_map( function ( $g ) { return pt_url( 'tutorials/' . $g ); }, array_keys( pt_guides() ) ) ),
			'ajax'      => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'pt_auth' ),
		) ) . ';',
		'before'
	);
} );

// Print the script as type="module".
add_filter( 'script_loader_tag', function ( $tag, $handle, $src ) {
	if ( 'pt-main' !== $handle ) { return $tag; }
	$inline_before = '';
	if ( preg_match( '#(<script[^>]*id=[\'"]pt-main-js-before[\'"][^>]*>.*?</script>)#s', $tag, $m ) ) {
		$inline_before = $m[1];
	}
	return $inline_before . '<script type="module" src="' . esc_url( $src ) . '" id="pt-main-js"></script>' . "\n";
}, 10, 3 );

// Preconnect hints for the font host.
add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/* ---------------------------------------------------------------
 * Language guide pages: /tutorials/{html|css|…}/
 * ------------------------------------------------------------- */

add_filter( 'template_include', function ( $template ) {
	if ( pt_is_guide() ) {
		$guide = locate_template( 'guide.php' );
		if ( $guide ) { return $guide; }
	}
	return $template;
} );

// The login/sign-up screens replace the WordPress login for visitors.
add_filter( 'login_url', function ( $login_url, $redirect ) {
	$url = pt_url( 'login' );
	return $redirect ? add_query_arg( 'redirect_to', rawurlencode( $redirect ), $url ) : $url;
}, 10, 2 );

add_filter( 'register_url', function () { return pt_url( 'signup' ); } );

// Subscribers don't need the admin toolbar.
add_filter( 'show_admin_bar', function ( $show ) {
	return current_user_can( 'edit_posts' ) ? $show : false;
} );

/* ---------------------------------------------------------------
 * Create the pages on activation
 * ------------------------------------------------------------- */

function pt_setup_pages() {
	$make = function ( $title, $slug, $parent = 0 ) {
		$existing = get_page_by_path( $parent ? get_post_field( 'post_name', $parent ) . '/' . $slug : $slug );
		if ( $existing ) { return $existing->ID; }
		return wp_insert_post( array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_parent'  => $parent,
			'post_content' => '',
		) );
	};

	$home      = $make( 'Home', 'home' );
	$tutorials = $make( 'Tutorials', 'tutorials' );
	$make( 'Lesson', 'lesson' );
	$make( 'Login', 'login' );
	$make( 'Sign Up', 'signup' );
	foreach ( pt_guides() as $slug => $label ) {
		$make( $label . ' Tutorial', $slug, $tutorials );
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );

	// Pretty permalinks are required for /tutorials/html/ style URLs.
	if ( ! get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}
	flush_rewrite_rules();
	update_option( 'pt_pages_ready', PT_VERSION );
}
add_action( 'after_switch_theme', 'pt_setup_pages' );
add_action( 'admin_init', function () {
	if ( current_user_can( 'manage_options' ) && get_option( 'pt_pages_ready' ) !== PT_VERSION ) { pt_setup_pages(); }
} );

/* ---------------------------------------------------------------
 * Login + registration (AJAX, uses real WordPress accounts)
 * ------------------------------------------------------------- */

function pt_auth_check() {
	if ( ! check_ajax_referer( 'pt_auth', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Your session expired. Reload the page and try again.' ), 403 );
	}
}

function pt_safe_redirect() {
	$to = isset( $_POST['redirect_to'] ) ? wp_unslash( $_POST['redirect_to'] ) : '';
	return $to ? wp_validate_redirect( $to, home_url( '/' ) ) : home_url( '/' );
}

add_action( 'wp_ajax_nopriv_pt_login', 'pt_ajax_login' );
add_action( 'wp_ajax_pt_login', 'pt_ajax_login' );
function pt_ajax_login() {
	pt_auth_check();
	$email    = isset( $_POST['email'] ) ? sanitize_text_field( wp_unslash( $_POST['email'] ) ) : '';
	$password = isset( $_POST['password'] ) ? (string) wp_unslash( $_POST['password'] ) : '';

	$user = wp_signon( array(
		'user_login'    => $email,
		'user_password' => $password,
		'remember'      => ! empty( $_POST['remember'] ),
	), is_ssl() );

	if ( is_wp_error( $user ) ) {
		// Same message for unknown user and wrong password.
		wp_send_json_error( array( 'message' => 'Incorrect email or password.' ), 401 );
	}
	wp_send_json_success( array( 'message' => 'Welcome back! Redirecting…', 'redirect' => pt_safe_redirect() ) );
}

add_action( 'wp_ajax_nopriv_pt_register', 'pt_ajax_register' );
add_action( 'wp_ajax_pt_register', 'pt_ajax_register' );
function pt_ajax_register() {
	pt_auth_check();

	if ( ! get_option( 'users_can_register' ) ) {
		wp_send_json_error( array( 'message' => 'Registration is currently closed.' ), 403 );
	}

	$name     = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$password = isset( $_POST['password'] ) ? (string) wp_unslash( $_POST['password'] ) : '';

	if ( '' === $name ) {
		wp_send_json_error( array( 'message' => 'Enter your full name.' ), 422 );
	}
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Enter a valid email address.' ), 422 );
	}
	if ( strlen( $password ) < 8 ) {
		wp_send_json_error( array( 'message' => 'Use a password with at least 8 characters.' ), 422 );
	}
	if ( email_exists( $email ) || username_exists( $email ) ) {
		wp_send_json_error( array( 'message' => 'An account with this email already exists. Try logging in.' ), 409 );
	}

	$parts   = preg_split( '/\s+/', $name, 2 );
	$user_id = wp_insert_user( array(
		'user_login'   => $email,
		'user_email'   => $email,
		'user_pass'    => $password,
		'display_name' => $name,
		'nickname'     => $name,
		'first_name'   => $parts[0],
		'last_name'    => isset( $parts[1] ) ? $parts[1] : '',
		'role'         => get_option( 'default_role', 'subscriber' ),
	) );

	if ( is_wp_error( $user_id ) ) {
		wp_send_json_error( array( 'message' => 'We could not create your account. Please try again.' ), 500 );
	}

	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true, is_ssl() );
	wp_send_json_success( array( 'message' => 'Account created. Opening your tutorials…', 'redirect' => home_url( '/' ) ) );
}
