<?php
/**
 * Checkout / start page for a landing page: embeds the HighLevel order form.
 *
 * @package ProgressiveMarketing
 * @var array $args { slug }
 */

defined( 'ABSPATH' ) || exit;
$slug = $args['slug'];
$lp   = pmc_landing_pages()[ $slug ];
$ed   = $lp['edition'] ? pmc_growth360_editions()[ $lp['edition'] ] : null;
$biz  = $ed ? $ed['business'] : 'business';
$rep  = $lp['rep'] ? pmc_reps()[ $lp['rep'] ] : null;
$url  = pmc_checkout_url( $slug );
?>
<section class="page-hero page-hero-sm checkout-hero">
	<div class="container">
		<p class="eyebrow"><?php echo esc_html( $ed ? 'Growth360™ · ' . $ed['edition'] : 'Free 7-day PMC Driveby trial' ); ?></p>
		<h1>Let’s get you <em>set up.</em></h1>
		<p class="lead">A few details about your <?php echo esc_html( $biz ); ?> and we’ll start your evaluation and 7-day PMC Driveby trial. No credit card is charged for the trial.</p>
	</div>
</section>

<section class="section section-tight">
	<div class="container checkout-layout">
		<div class="checkout-frame">
			<?php if ( $url ) : ?>
				<iframe src="<?php echo esc_url( $url ); ?>" title="Secure checkout" loading="eager" allow="payment" referrerpolicy="strict-origin-when-cross-origin"></iframe>
				<p class="checkout-fallback">Form not loading? <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">Open the secure form in a new tab</a>.</p>
			<?php else : ?>
				<p>The sign-up form isn’t connected yet. Please call us and we’ll get you started.</p>
			<?php endif; ?>
		</div>
		<aside class="checkout-side">
			<ul class="checklist checklist-compact">
				<li><?php echo pmc_icon( 'check' ); // phpcs:ignore ?><div><strong>Seven-day evaluation</strong> of your local visibility, reputation, and competition.</div></li>
				<?php if ( $ed ) : ?>
				<li><?php echo pmc_icon( 'check' ); // phpcs:ignore ?><div><strong>Your Executive Brief™</strong> delivered to your inbox.</div></li>
				<?php else : ?>
				<li><?php echo pmc_icon( 'check' ); // phpcs:ignore ?><div><strong>A baseline</strong> of your website, Google Business Profile, competitors, keywords, and map visibility.</div></li>
				<?php endif; ?>
				<li><?php echo pmc_icon( 'check' ); // phpcs:ignore ?><div><strong>No consultation, no Zoom,</strong> no sales presentation.</div></li>
				<li><?php echo pmc_icon( 'shield' ); // phpcs:ignore ?><div><strong>Secure checkout</strong> processed by our payment partner.</div></li>
			</ul>
			<p class="form-help">Your business address must be public on Google for Driveby to work. If your business doesn’t appear in the search box, contact your representative.</p>
			<?php if ( $rep ) : ?>
				<div class="contact-card rep">
					<img src="<?php echo esc_url( pmc_img( $rep['photo'] ) ); ?>" width="120" height="160" alt="<?php echo esc_attr( $rep['name'] ); ?>" loading="lazy">
					<div>
						<p class="eyebrow">Your representative</p>
						<p class="rep-name"><?php echo esc_html( $rep['name'] ); ?></p>
						<p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $rep['phone'] ) ); ?>"><?php echo esc_html( $rep['phone'] ); ?></a></p>
					</div>
				</div>
			<?php endif; ?>
		</aside>
	</div>
</section>
