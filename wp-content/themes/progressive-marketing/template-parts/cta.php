<?php
/**
 * Closing call to action.
 *
 * @package ProgressiveMarketing
 * @var array $args { title, text }
 */

defined( 'ABSPATH' ) || exit;
$title = isset( $args['title'] ) ? $args['title'] : 'See your future *before you commit.*';
$text  = isset( $args['text'] ) ? $args['text'] : 'Start with a free 7-day PMC Driveby trial. We map where you stand today, then show you what changes. No sales presentation.';
$url   = isset( $args['url'] ) ? $args['url'] : pmc_trial_url();
$label = isset( $args['label'] ) ? $args['label'] : 'Start my free trial';
$phone = isset( $args['phone'] ) ? $args['phone'] : pmc_opt( 'phone' );
$talk  = isset( $args['talk'] ) ? $args['talk'] : true;
$track = isset( $args['track'] ) ? $args['track'] : 'cta-band';
$title = preg_replace( '/\*(.+?)\*/', '<em>$1</em>', esc_html( $title ) );
?>
<section class="cta-final">
	<div class="cta-glow" aria-hidden="true"></div>
	<div class="container cta-inner" data-reveal>
		<h2><?php echo $title; // phpcs:ignore -- escaped above. ?></h2>
		<p><?php echo esc_html( $text ); ?></p>
		<div class="cta-actions">
			<a class="btn btn-primary btn-lg" href="<?php echo esc_url( $url ); ?>" data-track="<?php echo esc_attr( $track ); ?>"><?php echo esc_html( $label ); ?> <?php echo pmc_icon( 'arrow' ); // phpcs:ignore ?></a>
			<?php if ( $talk ) : ?>
				<a class="btn btn-ghost btn-lg" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Talk to us</a>
			<?php endif; ?>
		</div>
		<?php if ( $phone ) : ?>
			<p class="cta-phone">Prefer to talk? <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
		<?php endif; ?>
	</div>
</section>
