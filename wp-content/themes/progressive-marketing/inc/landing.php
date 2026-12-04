<?php
/**
 * Rep and campaign landing pages (moved from the HighLevel subdomains).
 *
 *   /{slug}/         Growth360 landing page (focused layout, no main menu)
 *   /{slug}/start/   Checkout: the HighLevel order form embedded on-site
 *
 * HighLevel still processes payments and creates the contact: the checkout
 * page embeds the HighLevel order form. Its address is a Customizer setting
 * (Appearance → Customize → Landing pages & checkout), so it can move to a
 * domain that stays connected to HighLevel when DNS changes.
 *
 * When a subdomain (e.g. vet.progressivemarketing.pro) points at this site,
 * visitors are forwarded to the matching page here.
 *
 * @package ProgressiveMarketing
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sales reps shown on landing pages.
 */
function pmc_reps() {
	return array(
		'dan' => array(
			'name'     => 'Dan Mikals',
			'phone'    => '(817) 703-3689',
			'email'    => 'dan@progressivemarketing.pro',
			'photo'    => 'dan-mikals.jpg',
			'location' => 'Dallas, TX',
		),
		'tom' => array(
			'name'     => 'Tom Middaugh',
			'phone'    => '(817) 846-9915',
			'email'    => 'autoresourcegroup@verizon.net',
			'photo'    => 'tom-middaugh.jpg',
			'location' => 'Dallas, TX',
		),
	);
}

/**
 * Landing pages. 'checkout' is the HighLevel page embedded on /{slug}/start/.
 */
function pmc_landing_pages() {
	return array(
		'danm'    => array(
			'title'    => 'Growth360 Automotive · Dan Mikals',
			'edition'  => 'automotive',
			'rep'      => 'dan',
			'checkout' => 'https://go.progressivemarketing.pro/trial-form',
		),
		'tomm'    => array(
			'title'    => 'Growth360 Automotive · Tom Middaugh',
			'edition'  => 'automotive',
			'rep'      => 'tom',
			'checkout' => 'https://go.progressivemarketing.pro/trial-form',
		),
		'auto'    => array(
			'title'    => 'Growth360 Automotive',
			'edition'  => 'automotive',
			'rep'      => '',
			'video'    => false,
			'checkout' => 'https://go.progressivemarketing.pro/order-form',
		),
		'vet'     => array(
			'title'    => 'Growth360 for Veterinary Clinics',
			'edition'  => 'veterinary',
			'rep'      => 'dan',
			'checkout' => 'https://go.progressivemarketing.pro/trial-form',
		),
		'review-guard' => array(
			'title'    => 'PMC Review Guard',
			'template' => 'review-guard',
			'edition'  => '',
			'rep'      => '',
			'index'    => true,
			'banner'   => 'PMC Review Guard is included with qualifying PMC Driveby client services.',
			'cta'      => 'Apply for free trial',
			'checkout' => 'https://go.progressivemarketing.pro/trial-form',
		),
		'free-trial' => array(
			'title'    => 'Free 7-Day PMC Driveby Trial',
			'edition'  => '',
			'rep'      => '',
			'single'   => true,
			'checkout' => 'https://go.progressivemarketing.pro/trial-form',
		),
		'medical' => array(
			'title'    => 'Growth360 for Medical Clinics',
			'edition'  => 'medical',
			'rep'      => 'dan',
			'checkout' => 'https://go.progressivemarketing.pro/trial-form',
		),
	);
}

/**
 * HighLevel checkout URL for a landing page (Customizer value or default).
 *
 * @param string $slug Landing slug.
 */
function pmc_checkout_url( $slug ) {
	$pages = pmc_landing_pages();
	$set   = get_theme_mod( 'pmc_checkout_' . $slug, '' );
	$url   = $set ? $set : ( isset( $pages[ $slug ] ) ? $pages[ $slug ]['checkout'] : '' );
	if ( ! $url ) {
		return '';
	}
	// Tag the source so HighLevel attributes each sign-up to the page (and rep) it came from.
	return add_query_arg(
		array(
			'utm_source'   => 'progressivemarketing.pro',
			'utm_medium'   => 'landing-page',
			'utm_campaign' => $slug,
		),
		$url
	);
}

/**
 * On-site start page for a landing page.
 *
 * @param string $slug Landing slug.
 */
function pmc_start_url( $slug ) {
	$pages = pmc_landing_pages();
	if ( ! empty( $pages[ $slug ]['single'] ) ) {
		return home_url( '/' . $slug . '/' );
	}
	return home_url( '/' . $slug . '/start/' );
}

/**
 * Current landing context: array( slug, is_checkout ) or null.
 */
function pmc_landing_context() {
	static $ctx = false;
	if ( false !== $ctx ) {
		return $ctx;
	}
	$ctx = null;
	if ( ! is_page() ) {
		return $ctx;
	}
	$id     = get_queried_object_id();
	$slug   = get_post_field( 'post_name', $id );
	$parent = wp_get_post_parent_id( $id );
	$pages  = pmc_landing_pages();
	if ( ! $parent && isset( $pages[ $slug ] ) ) {
		$ctx = array( $slug, ! empty( $pages[ $slug ]['single'] ) );
	} elseif ( $parent && 'start' === $slug && ! wp_get_post_parent_id( $parent ) ) {
		$pslug = get_post_field( 'post_name', $parent );
		if ( isset( $pages[ $pslug ] ) ) {
			$ctx = array( $pslug, true );
		}
	}
	return $ctx;
}

/**
 * Landing pages are campaign pages: keep them out of search results and the sitemap.
 *
 * @param array $robots Robots directives.
 */
function pmc_landing_robots( $robots ) {
	$ctx = pmc_landing_context();
	if ( $ctx && ! ( ! $ctx[1] && ! empty( pmc_landing_pages()[ $ctx[0] ]['index'] ) ) ) {
		$robots['noindex'] = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'pmc_landing_robots', 20 );

/**
 * Exclude landing and checkout pages from the XML sitemap.
 *
 * @param array  $args      Query args.
 * @param string $post_type Post type.
 */
function pmc_landing_sitemap( $args, $post_type ) {
	if ( 'page' !== $post_type ) {
		return $args;
	}
	$ids = array();
	foreach ( array_keys( pmc_landing_pages() ) as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			if ( empty( pmc_landing_pages()[ $slug ]['index'] ) ) {
				$ids[] = $p->ID;
			}
			$s     = get_page_by_path( $slug . '/start' );
			if ( $s ) {
				$ids[] = $s->ID;
			}
		}
	}
	$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), $ids );
	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'pmc_landing_sitemap', 10, 2 );

/**
 * Forward old HighLevel subdomains (once they point at this site) to their pages:
 *   vet.progressivemarketing.pro/            → /vet/
 *   vet.progressivemarketing.pro/trial-form  → /vet/start/
 */
function pmc_landing_host_redirect() {
	if ( empty( $_SERVER['HTTP_HOST'] ) ) {
		return;
	}
	$host = strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) );
	$home = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	if ( $host === $home ) {
		return;
	}
	$sub = strtok( $host, '.' );
	if ( ! isset( pmc_landing_pages()[ $sub ] ) ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ), '/' ); // phpcs:ignore
	$dest = in_array( $path, array( 'trial-form', 'order-form', 'start' ), true ) ? pmc_start_url( $sub ) : home_url( '/' . $sub . '/' );
	wp_redirect( $dest, 301 ); // phpcs:ignore -- cross-host by design.
	exit;
}
add_action( 'init', 'pmc_landing_host_redirect', 1 );

/**
 * Customizer: checkout URL per landing page.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function pmc_landing_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'pmc_landing',
		array(
			'title'       => __( 'Landing pages & checkout', 'pmc' ),
			'priority'    => 31,
			'description' => 'The HighLevel order form shown on each landing page’s /start/ page. Use a HighLevel funnel URL on go.progressivemarketing.pro (the domain that stays connected to HighLevel). Each sign-up is tagged utm_campaign=<page> so HighLevel shows which page it came from.',
		)
	);
	foreach ( pmc_landing_pages() as $slug => $lp ) {
		$wp_customize->add_setting( 'pmc_checkout_' . $slug, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control(
			'pmc_checkout_' . $slug,
			array(
				'label'       => '/' . $slug . '/ checkout URL',
				'description' => 'Blank = ' . $lp['checkout'],
				'section'     => 'pmc_landing',
				'type'        => 'url',
			)
		);
	}
}
add_action( 'customize_register', 'pmc_landing_customizer' );

/**
 * Show the "~75% reported removal rate" on the Review Guard page only once PMC
 * has confirmed the figure (Customizer → Landing pages & checkout).
 */
function pmc_rg_show_stat() {
	return (bool) get_theme_mod( 'pmc_rg_show_stat', false );
}

/**
 * Review Guard page: SEO title.
 *
 * @param string $title Title.
 */
function pmc_rg_document_title( $title ) {
	$ctx = pmc_landing_context();
	if ( $ctx && 'review-guard' === $ctx[0] && ! $ctx[1] ) {
		return 'PMC Review Guard | Google Review Monitoring & Reputation Protection';
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'pmc_rg_document_title' );

/**
 * Review Guard customizer toggle for the removal-rate statistic.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function pmc_rg_customizer( $wp_customize ) {
	$wp_customize->add_setting( 'pmc_rg_show_stat', array( 'default' => false, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
	$wp_customize->add_control(
		'pmc_rg_show_stat',
		array(
			'label'       => 'Review Guard: show the ~75% reported removal rate',
			'description' => 'Turn on only after PMC confirms what the rate measures (all 1- and 2-star reviews, or only reviews submitted for appeal) and the measurement period.',
			'section'     => 'pmc_landing',
			'type'        => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'pmc_rg_customizer', 20 );
