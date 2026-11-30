<?php
defined( 'ABSPATH' ) || exit;

/** Section link: in-page on the homepage, back to the homepage elsewhere. */
function edish_anchor( $id ) {
	return is_front_page() ? "#$id" : home_url( "/#$id" );
}

function edish_blog_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/blog/' );
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
} );

/* First activation: create Home and Blog pages, unless a homepage is already configured. */
add_action( 'after_switch_theme', 'edish_create_pages' );
add_action( 'admin_init', 'edish_create_pages' ); // Some hosts skip the hook above.
function edish_create_pages() {
	if ( get_option( 'edish_setup_done' ) ) {
		return;
	}
	update_option( 'edish_setup_done', 1 );
	if ( get_option( 'page_on_front' ) || get_option( 'page_for_posts' ) ) {
		return;
	}
	$page = function ( $title, $slug ) {
		$found = get_page_by_path( $slug );
		if ( $found && 'publish' === $found->post_status ) {
			return $found->ID;
		}
		return wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_name'   => $slug,
		) );
	};
	$home = $page( 'Home', 'home' );
	$blog = $page( 'Blog', 'blog' );
	if ( $home && $blog ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
		update_option( 'page_for_posts', $blog );
		flush_rewrite_rules( false );
	}
}

add_action( 'wp', function () {
	if ( is_front_page() ) {
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
		remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	}
} );

add_action( 'wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'edish', get_theme_file_uri( 'assets/css/site.css' ), array(), $v );
	if ( is_front_page() ) {
		// WordPress's unlayered styles would override the homepage's layered ones.
		foreach ( array( 'global-styles', 'wp-block-library', 'classic-theme-styles' ) as $handle ) {
			wp_dequeue_style( $handle );
		}
		wp_enqueue_script( 'edish-forms', get_theme_file_uri( 'assets/js/forms.js' ), array(), $v, true );
		wp_add_inline_script( 'edish-forms', 'window.edishForms=' . wp_json_encode( array( 'url' => rest_url( 'edish/v1/submit' ) ) ) . ';', 'before' );
	}
}, 100 );

add_filter( 'pre_get_document_title', function ( $title ) {
	return is_front_page() ? 'Edish | We build global capabilities in India' : $title;
} );

add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_home() && ! is_front_page() ) {
		$parts['title'] = 'Blogs';
	}
	return $parts;
} );

add_action( 'wp_head', function () {
	$text = '';
	if ( is_front_page() ) {
		$text = 'We build global capabilities in India across engineering and specialist business functions, from a handful of experts to a full capability centre.';
	} elseif ( is_singular() && ! post_password_required() ) {
		$text = wp_strip_all_tags( get_the_excerpt() );
	}
	if ( $text ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $text ) );
	}
}, 5 );

add_action( 'send_headers', function () {
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
	header( "Content-Security-Policy: frame-ancestors 'self' https://wordpress.com https://*.wordpress.com" );
} );

add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( str_starts_with( $route, '/wp/v2/users' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
	}
	return $endpoints;
} );

add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

add_filter( 'excerpt_length', fn() => 28 );
add_filter( 'excerpt_more', fn() => '…' );
