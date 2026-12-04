<?php
/**
 * Header.
 *
 * @package ProgressiveMarketing
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#ffffff">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="scroll-progress" aria-hidden="true"></div>

<?php if ( pmc_is_staging() && current_user_can( 'edit_pages' ) ) : ?>
	<div class="staging-bar">Staging site: hidden from search engines.</div>
<?php endif; ?>

<?php $pmc_lctx = pmc_landing_context(); ?>
<?php if ( $pmc_lctx ) : ?>
	<?php
	$pmc_llp  = pmc_landing_pages()[ $pmc_lctx[0] ];
	$pmc_lrep = $pmc_llp['rep'] ? pmc_reps()[ $pmc_llp['rep'] ] : null;
	$pmc_lph  = $pmc_lrep ? $pmc_lrep['phone'] : pmc_opt( 'phone' );
	?>
	<div class="topbar"><div class="container topbar-inner"><p><?php echo esc_html( ! empty( $pmc_llp['banner'] ) ? $pmc_llp['banner'] : 'Rank in the top 3 on Google Maps, guaranteed in 90 days.' ); ?></p></div></div>
	<header class="site-header site-header-landing" data-header>
		<div class="container header-inner">
			<a class="brand" href="<?php echo esc_url( home_url( '/' . $pmc_lctx[0] . '/' ) ); ?>" aria-label="Progressive Marketing Concepts"><img class="brand-img" src="<?php echo esc_url( pmc_img( 'logo.png' ) ); ?>" width="227" height="48" alt="Progressive Marketing Concepts"></a>
			<div class="landing-actions">
				<?php if ( $pmc_lph ) : ?>
					<a class="nav-phone landing-phone" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $pmc_lph ) ); ?>"><?php echo pmc_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( $pmc_lph ); ?></a>
				<?php endif; ?>
				<?php if ( ! $pmc_lctx[1] ) : ?>
					<a class="btn btn-primary nav-cta" href="<?php echo esc_url( pmc_start_url( $pmc_lctx[0] ) ); ?>" data-track="header-cta"><?php echo esc_html( ! empty( $pmc_llp['cta'] ) ? $pmc_llp['cta'] : 'Executive Evaluation' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</header>
<?php else : ?>
<?php if ( pmc_opt( 'topbar_text' ) ) : ?>
<div class="topbar">
	<div class="container topbar-inner">
		<p><?php echo esc_html( pmc_opt( 'topbar_text' ) ); ?> <a href="<?php echo esc_url( pmc_trial_url() ); ?>">Start free <?php echo pmc_icon( 'arrow' ); // phpcs:ignore ?></a></p>
	</div>
</div>
<?php endif; ?>

<header class="site-header" data-header>
	<div class="container header-inner">
		<?php pmc_logo(); ?>
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
			<span class="nav-toggle-bars" aria-hidden="true"></span>
			<span class="screen-reader-text">Menu</span>
		</button>
		<nav class="site-nav" id="site-nav" aria-label="Primary">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 2,
					'fallback_cb'    => 'pmc_fallback_menu',
				)
			);
			?>
			<?php echo wp_kses_post( pmc_phone_link( 'nav-phone' ) ); ?>
			<a class="btn btn-primary nav-cta" href="<?php echo esc_url( pmc_trial_url() ); ?>">See your future</a>
		</nav>
	</div>
</header>

<?php endif; ?>

<main id="main" class="site-main">
