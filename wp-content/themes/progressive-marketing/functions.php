<?php
/**
 * Progressive Marketing Concepts theme.
 *
 * @package ProgressiveMarketing
 */

defined( 'ABSPATH' ) || exit;

define( 'PMC_VERSION', '3.2.0' );
define( 'PMC_DIR', get_template_directory() );
define( 'PMC_URI', get_template_directory_uri() );

require PMC_DIR . '/inc/content.php';
require PMC_DIR . '/inc/industries.php';
require PMC_DIR . '/inc/landing.php';
require PMC_DIR . '/inc/helpers.php';
require PMC_DIR . '/inc/customizer.php';
require PMC_DIR . '/inc/contact-form.php';
require PMC_DIR . '/inc/highlevel.php';
require PMC_DIR . '/inc/seo.php';
require PMC_DIR . '/inc/activation.php';

/**
 * Theme supports and menus.
 */
function pmc_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 48, 'width' => 227, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'pmc' ),
			'footer'  => __( 'Footer menu', 'pmc' ),
		)
	);
}
add_action( 'after_setup_theme', 'pmc_setup' );

/**
 * Cache-busting version for a theme file: a short hash of its contents, so
 * browsers and SiteGround's cache fetch the new file after every deploy.
 *
 * @param string $file Path relative to the theme folder.
 */
function pmc_asset_version( $file ) {
	$path = PMC_DIR . '/' . $file;
	return is_readable( $path ) ? substr( md5_file( $path ), 0, 10 ) : PMC_VERSION;
}

/**
 * Styles and scripts.
 */
function pmc_assets() {
	wp_enqueue_style( 'pmc-fonts', 'https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400..600&family=Plus+Jakarta+Sans:wght@400..700&display=swap', array(), null );
	wp_enqueue_style( 'pmc-style', get_stylesheet_uri(), array( 'pmc-fonts' ), pmc_asset_version( 'style.css' ) );
	wp_enqueue_script( 'pmc-main', PMC_URI . '/assets/js/main.js', array(), pmc_asset_version( 'assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'pmc_assets' );

/**
 * Preconnect to Google Fonts.
 */
function pmc_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'pmc_resource_hints', 10, 2 );

/**
 * Fallback primary menu, used until a menu is assigned in Appearance → Menus.
 */
function pmc_fallback_menu() {
	$items = array(
		''              => 'Home',
		'services/'     => 'Services',
		'industries/'   => 'Industries',
		'case-studies/' => 'Results',
		'about-us/'     => 'About',
		'contact-us/'   => 'Contact',
	);
	echo '<ul class="menu">';
	foreach ( $items as $path => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/' . $path ) ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Redirect URLs from the old site that no longer exist.
 */
function pmc_legacy_redirects() {
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	$map  = array(
		'home-page' => '/',
		'home'      => '/',
		'driveby'   => '/services/driveby-review-guard/',
		'industries/medical-clinics'    => '/industries/medical-wellness/',
		'industries/auto-dealerships'   => '/industries/automotive/',
		'industries/hotels'             => '/industries/hospitality/',
		'industries/veterinary-clinics' => '/industries/veterinary-pet/',
		'trial'     => '/contact-us/#trial',
	);
	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( home_url( $map[ $path ] ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'pmc_legacy_redirects' );

/**
 * Mark JS as available before first paint (enables reveal animations without a flash).
 */
function pmc_js_flag() {
	echo "<script>document.documentElement.className+=' js';</script>\n";
}
add_action( 'wp_head', 'pmc_js_flag', 0 );

/**
 * Favicon and app icons. Skipped when a Site Icon is set in
 * Appearance → Customize → Site Identity, which takes priority.
 */
function pmc_favicons() {
	if ( has_site_icon() ) {
		return;
	}
	$base = PMC_URI . '/assets/img/';
	printf( '<link rel="icon" href="%s" sizes="any">' . "\n", esc_url( $base . 'favicon.ico' ) );
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( $base . 'favicon.svg' ) );
	printf( '<link rel="icon" href="%s" sizes="192x192" type="image/png">' . "\n", esc_url( $base . 'icon-192.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $base . 'apple-touch-icon.png' ) );
}
add_action( 'wp_head', 'pmc_favicons', 2 );
add_action( 'admin_head', 'pmc_favicons', 2 );
add_action( 'login_head', 'pmc_favicons', 2 );

/**
 * Serve the theme favicon at /favicon.ico instead of WordPress's default.
 */
function pmc_favicon_ico() {
	if ( ! has_site_icon() ) {
		wp_safe_redirect( PMC_URI . '/assets/img/favicon.ico', 301 );
		exit;
	}
}
add_action( 'do_faviconico', 'pmc_favicon_ico', 5 );
