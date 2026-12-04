<?php
/**
 * PMC Review Guard landing page (/review-guard/).
 *
 * Copy follows the PMC Review Guard Landing Page Build Brief, including its
 * accuracy notes: no promised removals, "as little as 30 minutes" (not an SLA),
 * Google decides, no implied Google endorsement, and the removal-rate figure
 * hidden until PMC confirms it (Customizer toggle).
 *
 * @package ProgressiveMarketing
 * @var array $args { slug }
 */

defined( 'ABSPATH' ) || exit;
$start = pmc_start_url( 'review-guard' );
?>

<section class="page-hero rg-hero">
	<div class="container hero-split">
		<div data-reveal>
			<p class="eyebrow">Included with qualifying PMC Driveby client services</p>
			<h1><span class="rg-name">PMC Review Guard™</span> Your online reputation. <em>Actively protected.</em></h1>
			<p class="lead rg-lead-strong">A negative Google review can cost you more than a customer. It can cost you future business.</p>
			<p class="lead">PMC Review Guard provides 24/7/365 Google Business Profile review monitoring. When a 1- or 2-star review appears, Review Guard can initiate a policy-based response process in as little as 30 minutes, where appropriate, and follow up through Google’s review appeal process.</p>
			<div class="hero-actions">
				<a class="btn btn-primary btn-lg" href="<?php echo esc_url( $start ); ?>" data-track="rg-hero-cta">Apply for your free 7-day PMC Driveby trial <?php echo pmc_icon( 'arrow' ); // phpcs:ignore ?></a>
				<a class="btn btn-ghost btn-lg" href="#how" data-track="rg-how-link">See how Review Guard works</a>
			</div>
		</div>
		<figure class="rg-visual" data-reveal>
			<div class="rg-shield" aria-hidden="true">
				<svg viewBox="0 0 120 140" width="120" height="140"><path d="M60 6 12 24v40c0 34 22 58 48 70 26-12 48-36 48-70V24z" fill="currentColor"/><path d="m40 70 14 14 28-30" fill="none" stroke="#fff" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</div>
			<ol class="rg-feed" aria-label="Illustration of a Review Guard alert sequence">
				<li class="rg-feed-item is-alert">
					<span class="rg-stars" aria-label="1 out of 5 stars"><b>★</b>★★★★</span>
					<span><strong>New 1-star review detected</strong><small>Monitoring · 2:14 PM</small></span>
				</li>
				<li class="rg-feed-item">
					<span class="rg-dot"><?php echo pmc_icon( 'bolt' ); // phpcs:ignore ?></span>
					<span><strong>Response process started</strong><small>Policy check · 2:31 PM</small></span>
				</li>
				<li class="rg-feed-item">
					<span class="rg-dot"><?php echo pmc_icon( 'shield' ); // phpcs:ignore ?></span>
					<span><strong>Reported for policy review</strong><small>Follow-up scheduled · 2:58 PM</small></span>
				</li>
			</ol>
			<figcaption>Illustration only. Not an actual Google interface.</figcaption>
		</figure>
	</div>
</section>

<section class="section section-tight">
	<div class="container">
		<div class="rg-features">
			<article class="rg-feature" data-reveal>
				<span class="rg-badge">24/7<small>365</small></span>
				<h2>24/7/365 monitoring</h2>
				<p>Continuous monitoring of Google Business Profile reviews, around the clock.</p>
			</article>
			<article class="rg-feature" data-reveal style="--r:1">
				<span class="rg-badge">~30<small>min</small></span>
				<h2>Rapid response</h2>
				<p>When a 1- or 2-star review appears, the process can begin in as little as 30 minutes.</p>
			</article>
			<article class="rg-feature" data-reveal style="--r:2">
				<span class="rg-badge rg-badge-icon"><?php echo pmc_icon( 'shield' ); // phpcs:ignore ?></span>
				<h2>Policy-based appeals</h2>
				<p>Reviews that may violate Google’s content policies can be reported and appealed, with follow-up through Google.</p>
			</article>
		</div>
	</div>
</section>

<?php if ( pmc_rg_show_stat() ) : ?>
<section class="rg-band">
	<div class="container rg-stat" data-reveal>
		<p class="rg-stat-kicker">Current reported results</p>
		<p class="rg-stat-num">≈75%</p>
		<div>
			<p class="rg-stat-label">Approximately 75% reported removal rate</p>
			<p class="rg-stat-note">Based on PMC’s currently reported experience. Removal outcomes depend on Google’s review of the reported content. Not every negative review violates Google’s policies, and removal is not guaranteed.</p>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="section" id="how">
	<div class="container">
		<?php pmc_heading( 'How Review Guard works', 'Five steps, *around the clock.*' ); ?>
		<ol class="process process-5">
			<?php
			$steps = array(
				array( 'Monitor', 'Review Guard monitors Google Business Profile reviews 24 hours a day, 365 days a year.' ),
				array( 'Respond', 'When a 1- or 2-star review is detected, the response process can begin in as little as 30 minutes.' ),
				array( 'Appeal', 'Where there are grounds under Google’s content policies, the review is submitted through the appropriate reporting and appeal process.' ),
				array( 'Follow up', 'Review Guard follows up through the available Google process.' ),
				array( 'Resolve', 'Google determines whether the review violates its policies and whether it will be removed.' ),
			);
			foreach ( $steps as $i => $st ) :
				?>
				<li class="process-step" style="--r:<?php echo (int) $i; ?>">
					<span class="process-num"><?php echo (int) $i + 1; ?></span>
					<h3><?php echo esc_html( $st[0] ); ?></h3>
					<p><?php echo esc_html( $st[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
		<p class="rg-note">Not every negative review violates Google’s policies. Review Guard doesn’t remove reviews simply because they’re negative, and Google makes the final decision on every report.</p>
	</div>
</section>

<section class="section section-paper">
	<div class="container split split-center">
		<div data-reveal>
			<p class="eyebrow">Why Review Guard matters</p>
			<h2 class="sec-title">Your rating is <em>part of your reputation.</em></h2>
			<ul class="checklist">
				<li><?php echo pmc_icon( 'check' ); // phpcs:ignore ?><div>Helps businesses stay aware of new Google reviews.</div></li>
				<li><?php echo pmc_icon( 'check' ); // phpcs:ignore ?><div>Brings timely attention to potentially policy-violating 1- and 2-star reviews.</div></li>
				<li><?php echo pmc_icon( 'check' ); // phpcs:ignore ?><div>Supports a proactive online reputation-management process.</div></li>
				<li><?php echo pmc_icon( 'check' ); // phpcs:ignore ?><div>Complements local search optimization by addressing both visibility and reputation.</div></li>
			</ul>
		</div>
		<div class="rg-rating" data-reveal aria-hidden="true">
			<p class="rg-rating-name">Your Business</p>
			<p class="rg-rating-score">4.8 <span>★★★★★</span></p>
			<p class="rg-rating-sub">Reviews monitored 24/7/365</p>
			<div class="rg-rating-bars">
				<span style="--w:86%">5</span><span style="--w:9%">4</span><span style="--w:3%">3</span><span style="--w:1%">2</span><span style="--w:1%">1</span>
			</div>
			<p class="rg-rating-cap">Illustration</p>
		</div>
	</div>
</section>

<section class="rg-band">
	<div class="container rg-strategy" data-reveal>
		<div>
			<p class="rg-stat-kicker">Part of a bigger strategy</p>
			<h2>Get found. Get chosen. <em>Protect your reputation.</em></h2>
		</div>
		<div>
			<p>PMC Driveby helps businesses evaluate and improve local search visibility. PMC Review Guard adds ongoing monitoring and a policy-based response process for potentially violating Google reviews. Review Guard is included with qualifying PMC Driveby client services; it is not offered as a standalone paid service.</p>
			<a class="link-arrow rg-link-light" href="<?php echo esc_url( home_url( '/services/driveby-review-guard/' ) ); ?>">About PMC Driveby <?php echo pmc_icon( 'arrow' ); // phpcs:ignore ?></a>
		</div>
	</div>
</section>

<?php
get_template_part(
	'template-parts/cta',
	null,
	array(
		'title' => 'Find out where your business *stands.*',
		'text'  => 'Start with a free 7-day PMC Driveby trial. We’ll evaluate your website, Google Business Profile, competitors, target keywords, and geographic visibility to establish a baseline and identify opportunities.',
		'url'   => $start,
		'label' => 'Apply for your free PMC Driveby trial',
		'talk'  => false,
		'track' => 'rg-final-cta',
	)
);
?>

<section class="section-tight">
	<div class="container">
		<p class="rg-legal">Google and Google Business Profile are trademarks of Google LLC. Progressive Marketing Concepts is not affiliated with or endorsed by Google. Review removal decisions are made solely by Google.</p>
	</div>
</section>
