<?php
/**
 * Template Name: Home Page
 * Template Post Type: page
 *
 * @package LastLanding
 */

if (!defined('ABSPATH')) {
	exit;
}
?>

<section class="hero">
	<div class="hero-grid"></div>
	<div class="ggt-container position-relative">
		<div class="row align-items-center g-5">
			<div class="col-lg-12 text-center">
				<span class="pill">WordPress plugin · v1.2 released</span>
				<h1 class="hero-title mt-3">
					Take <span class="brand-grad">Control of Your Seating:</span> Just Tap and Reserve
					</h1>
				<p class="lead text-muted mt-4">
					Build interactive layouts where customers book tables, rooms, courts or seats directly — with real-time availability and instant payments.
				</p>
				
			</div>

			<div class="col-lg-12">

			<div class="hero-devices">
				<div class="device-desktop">
					<div class="screen">
						<span></span>
					</div>
				</div>
				<!-- <div class="device-mobile" aria-label="Mobile preview">
					<div class="notch"></div>
					<div class="screen">
						<span></span>
					</div>
				</div> -->
				<div class="hero-person"></div>

				<div class="float-card float-1">
					<div class="card-slides-container">
						
						<div class="card-slide active" data-bg="#ff7a59" data-color="#ffffff">
							<div class="card-logo">
								<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/hero-hubspot-dark.png" alt="Hubspot">
							</div>
							<div class="card-wrap">
								<i class="bi bi-calendar-check"></i>
								<div>
									<div class="fw-semibold small">Table #12 booked</div>
									<div class="text-muted" style="font-size:.75rem">Sat 19:30 - 4 guests</div>
								</div>
							</div>
						</div>

						<div class="card-slide" data-bg="#4285F4" data-color="#ffffff">
							<div class="card-logo">
								<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/hero-calendar-dark.png" alt="Visual Stripe Booking plugin">
							</div>
							<div class="card-wrap">
								<i class="bi bi-calendar-check"></i>
								<div>
									<div class="fw-semibold small">Tables #3 and #8 booked</div>
									<div class="text-muted" style="font-size:.75rem">Mon 12:30 - 8 guests</div>
								</div>
							</div>
						</div>

					</div>
				</div>

				<div class="float-card float-2">
					<div class="card-slides-container">
						
						<div class="card-slide active" data-bg="#635bff" data-color="#ffffff">
							<div class="card-logo">
								<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/hero-stripe-dark.png" alt="Visual Stripe Booking plugin">
							</div>
							<div class="card-wrap">
								<i class="bi bi-credit-card-2-front"></i>
								<div>
									<div class="fw-semibold small">Deposit paid</div>
									<div class="text-muted" style="font-size:.75rem">$25.00 via Stripe</div>
								</div>
							</div>
						</div>

						<div class="card-slide" data-bg="#96588a" data-color="#ffffff">
							<div class="card-logo">
								<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/hero-woo-dark.png" alt="Visual WooCommerce Booking plugin">
							</div>
							<div class="card-wrap">
								<i class="bi bi-credit-card-2-front"></i>
								<div>
									<div class="fw-semibold small">Deposit paid</div>
									<div class="text-muted" style="font-size:.75rem">$40.00 via WooCommerce</div>
								</div>
							</div>
						</div>

					</div>
				</div>

			</div>
				<!-- <div class="hero-devices">
					<div class="device-desktop">
						<div class="screen">
							<span></span>
						</div>
					</div>
					<div class="device-mobile" aria-label="Mobile preview">
						<div class="notch"></div>
						<div class="screen">
							<span></span>
						</div>
					</div>
					<div class="hero-person"></div>

					<div class="float-card float-1">
						<div class="card-logo-slider">
							<div class="card-logo"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/woo-logo.png" alt="Visual WooCommerce Booking pluign"></div>
							<div class="card-logo"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/stripe-logo.png" alt="Visual Stripe Booking plugin"></div>
						</div>
						<div class="card-wrap">
							<i class="bi bi-calendar-check text-brand"></i>
							<div>
								<div class="fw-semibold small">Table 12 booked</div>
								<div class="text-muted" style="font-size:.75rem">Sat 19:30 - 4 guests</div>
							</div>
						</div>
					</div>
					<div class="float-card float-2">
						<div class="card-logo-slider">
							<div class="card-logo"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/woo-logo.png" alt="Visual WooCommerce Booking pluign"></div>
							<div class="card-logo"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/stripe-logo.png" alt="Visual Stripe Booking plugin"></div>
						</div>
						<div class="card-wrap">
							<i class="bi bi-credit-card-2-front text-success"></i>
							<div>
								<div class="fw-semibold small">Deposit paid</div>
								<div class="text-muted" style="font-size:.75rem">$25.00 via Stripe</div>
							</div>
						</div>
					</div>
				</div> -->











				<!-- <div class="row">
					<div class="d-flex flex-wrap gap-3 mt-4">
					<a href="#pricing" class="btn btn-brand btn-lg"><i class="bi bi-download me-2"></i>Get the plugin</a>
					<a href="#demos" class="btn btn-outline-dark btn-lg"><i class="bi bi-play-circle me-2"></i>See live demos</a>
				</div>
				<div class="d-flex align-items-center gap-4 mt-4 small text-muted flex-wrap">
					<span><i class="bi bi-check2-circle text-brand"></i> Drag &amp; drop Builder</span>
					<span><i class="bi bi-check2-circle text-brand"></i> Smart Engine</span>
					<span><i class="bi bi-check2-circle text-brand"></i> Stripe deposits or payments</span>
				</div> -->
				</div>
			</div>
		</div>
	</div>
	<div class="white-section"></div>
</section>


<?php $theme_uri = get_template_directory_uri(); ?>

<!-- ============================================================
     LOGOS STRIP
     ============================================================ -->
<section class="logos py-4" aria-label="Compatible integrations">
	<div class="container">
		<p class="text-center text-uppercase small text-muted mb-4" style="letter-spacing:.18em">Works seamlessly with your stack</p>
		<div class="logos-row">
			<div class="blogo"><img src="<?php echo esc_url( $theme_uri ); ?>/assets/woo-logo.png" alt="WooCommerce"></div>
			<div class="blogo"><img src="<?php echo esc_url( $theme_uri ); ?>/assets/wordpress-logo.png" alt="WordPress"></div>
			<div class="blogo"><img src="<?php echo esc_url( $theme_uri ); ?>/assets/elementor-logo.png" alt="Elementor"></div>
			<div class="blogo"><img src="<?php echo esc_url( $theme_uri ); ?>/assets/stripe-logo.png" alt="Stripe"></div>
			<div class="blogo"><img src="<?php echo esc_url( $theme_uri ); ?>/assets/gutenberg-logo.png" alt="Gutenberg"></div>
			<div class="blogo"><img src="<?php echo esc_url( $theme_uri ); ?>/assets/wpbakery-logo.png" alt="WPBakery"></div>
		</div>
	</div>
	<div class="white-section"></div>
</section>


<!-- ============================================================
     SECTION 1 · PROBLEM & SOLUTION
     ============================================================ -->
<section id="problem" class="section">
	<div class="ggt-container">
		<div class="ps-wrap">
			<div class="ps-pain">
				<span class="ps-label ps-label-pain"><i class="bi bi-x-circle"></i> The problem</span>
				<h2 class="ps-heading">Stop Losing&nbsp;Customers to Boring&nbsp;Booking&nbsp;Forms</h2>
				<p class="ps-copy">Standard date/time dropdowns frustrate your guests. People want to know <em>exactly</em> where they will sit, relax, or park — not pick from an abstract list and hope for the best.</p>
				<ul class="ps-list ps-list-pain">
					<li><i class="bi bi-dash-circle"></i> No visual context — guests can't picture their spot</li>
					<li><i class="bi bi-dash-circle"></i> High abandonment from confusing multi-step forms</li>
					<li><i class="bi bi-dash-circle"></i> No-shows because there's no skin in the game</li>
				</ul>
			</div>

			<div class="ps-divider" aria-hidden="true">
				<div class="ps-divider-line"></div>
				<div class="ps-divider-icon"><i class="bi bi-arrow-right-circle-fill"></i></div>
				<div class="ps-divider-line"></div>
			</div>

			<div class="ps-solution">
				<span class="ps-label ps-label-fix"><i class="bi bi-check-circle"></i> The solution</span>
				<h2 class="ps-heading">An Interactive Map That&nbsp;Sells&nbsp;Itself</h2>
				<p class="ps-copy">GoGetBooking turns your static floor plan or venue photo into a high-converting checkout map. Guests tap their exact spot, pay a deposit in one click, and you never chase a no-show again.</p>
				<ul class="ps-list ps-list-fix">
					<li><i class="bi bi-check-circle"></i> Visual spot selection — guests see exactly what they get</li>
					<li><i class="bi bi-check-circle"></i> Streamlined checkout with instant Stripe deposits</li>
					<li><i class="bi bi-check-circle"></i> Auto-release locked slots if payment fails</li>
				</ul>
			</div>
		</div>
	</div>
</section>


<!-- ============================================================
     SECTION 2 · INDUSTRIES & DEMOS
     ============================================================ -->
<section id="demos" class="section bg-soft">
	<div class="ggt-container">

		<div class="text-center mb-5">
			<span class="eyebrow">Live demos</span>
			<h2 class="section-title">One Plugin. <em class="brand-grad">50+ Ready Demos</em> for Any Industry</h2>
			<p class="lead text-muted mx-auto" style="max-width:680px">
				If it can be drawn on a map, GoGetBooking can sell it. Browse our ready-to-use layouts and find your match.
			</p>
		</div>

		<div class="industry-cards">
			<div class="ind-card">
				<div class="ind-card-icon">🏖️</div>
				<h4>Beach Clubs &amp; Pools</h4>
				<p>Sunbeds, loungers, and VIP cabanas booked directly from a beach photo.</p>
			</div>
			<div class="ind-card">
				<div class="ind-card-icon">🍕</div>
				<h4>Restaurants &amp; Bars</h4>
				<p>Interactive floor plans, exact table picking, and automated deposits.</p>
			</div>
			<div class="ind-card">
				<div class="ind-card-icon">🏨</div>
				<h4>Hotels &amp; Resorts</h4>
				<p>Room and villa selection on a property map with seasonal pricing.</p>
			</div>
			<div class="ind-card">
				<div class="ind-card-icon">⚽</div>
				<h4>Sports &amp; Arenas</h4>
				<p>Football fields, tennis courts, or generic seat maps with hourly scheduling.</p>
			</div>
			<div class="ind-card">
				<div class="ind-card-icon">🍿</div>
				<h4>Cinema &amp; Events</h4>
				<p>Numbered halls, per-seat ticket picker, and snack add-ons.</p>
			</div>
			<div class="ind-card">
				<div class="ind-card-icon">⚡</div>
				<h4>Modern Infrastructure</h4>
				<p>EV charging stations, coworking desks, parking spots, or salon chairs.</p>
			</div>
		</div>

		<div class="demo-search mt-5">
			<i class="bi bi-search" aria-hidden="true"></i>
			<input id="demoSearch" type="search" placeholder="Search 50+ demos: hotels, karting, nails, EV..." aria-label="Search demos" />
		</div>

		<div class="demo-toolbar" id="demoFilters" role="toolbar" aria-label="Filter demos by category"></div>
		<div class="demo-grid" id="demoGrid" role="list"></div>
		<div id="demoEmpty" class="demo-empty" hidden>No demos match your search. Try another keyword.</div>

	</div>
</section>


<!-- ============================================================
     SECTION 3 · KEY FEATURES
     ============================================================ -->
<section id="key-features" class="section">
	<div class="ggt-container">

		<div class="text-center mb-5">
			<span class="eyebrow">Features</span>
			<h2 class="section-title">Powerful Tools. <em class="brand-grad">Zero Code.</em></h2>
			<p class="lead text-muted mx-auto" style="max-width:640px">
				Everything you need to launch a visual booking experience — from canvas editor to checkout — in a single WordPress plugin.
			</p>
		</div>

		<div class="kf-list">

			<!-- Before / After — builder in action -->
			<article class="kf-item kf-before-after">
				<div class="kf-body kf-body-center">
					<span class="kf-tag"><i class="bi bi-bezier2"></i> Visual Drag-and-Drop Builder</span>
					<h3>Upload a photo. Place spots. Go live.</h3>
					<p>Upload any floor plan or venue photo, then place bookable elements with a pixel-perfect visual editor. Walls, labels, shapes — everything lives on one clean canvas. Supports square &amp; circle item shapes, custom canvas zoom, and instant shortcode export.</p>
					<ul class="kf-bullets kf-bullets-inline">
						<li><i class="bi bi-check2-circle"></i> Square &amp; circle bookable items</li>
						<li><i class="bi bi-check2-circle"></i> Custom canvas size &amp; zoom</li>
						<li><i class="bi bi-check2-circle"></i> Instant shortcode &amp; export</li>
					</ul>
				</div>
				<div class="kf-ba">
					<div class="kf-ba-panel">
						<span class="kf-ba-label">Before</span>
						<div class="kf-media">
							<img src="<?php echo esc_url( $theme_uri ); ?>/images/demos/interface-2.png" alt="Empty venue photo uploaded to builder" loading="lazy" />
						</div>
						<p class="kf-ba-caption">Upload your photo or floor plan</p>
					</div>
					<div class="kf-ba-divider" aria-hidden="true">
						<i class="bi bi-arrow-right"></i>
					</div>
					<div class="kf-ba-panel">
						<span class="kf-ba-label kf-ba-label-after">After</span>
						<div class="kf-media">
							<img src="<?php echo esc_url( $theme_uri ); ?>/images/demos/interface-1.png" alt="Completed interactive bookable layout" loading="lazy" />
						</div>
						<p class="kf-ba-caption">Publish a live, interactive map</p>
					</div>
				</div>
			</article>

			<!-- Image left · text right -->
			<article class="kf-item kf-left">
				<div class="kf-media">
					<img src="<?php echo esc_url( $theme_uri ); ?>/images/demos/interface-3.png" alt="Granular item settings panel in GoGetBooking" loading="lazy" />
				</div>
				<div class="kf-body">
					<span class="kf-tag"><i class="bi bi-sliders"></i> Granular Item Settings</span>
					<h3>Configure every spot without leaving the editor</h3>
					<p>Click any item on your map to open a dedicated settings panel. Configure capacity, exclusive booking modes, custom pricing, or attached add-on services — all in one place, in real time.</p>
					<ul class="kf-bullets">
						<li><i class="bi bi-check2-circle"></i> Max-person limits &amp; exclusive / capacity modes</li>
						<li><i class="bi bi-check2-circle"></i> Attach services, upsells &amp; add-ons per item</li>
						<li><i class="bi bi-check2-circle"></i> Rotate, duplicate &amp; replace icons inline</li>
					</ul>
				</div>
			</article>

			<!-- Image right · text left -->
			<article class="kf-item kf-right">
				<div class="kf-media">
					<img src="<?php echo esc_url( $theme_uri ); ?>/images/demos/interface-4.png" alt="Multi-zone beach club venue layout" loading="lazy" />
				</div>
				<div class="kf-body">
					<span class="kf-tag"><i class="bi bi-layers"></i> Multi-Zone Venue Modeling</span>
					<h3>Model complex layouts as one seamless map</h3>
					<p>Model complex layouts — like a restaurant terrace, a VIP lounge, and a pool deck — as a single interactive map that guests can seamlessly browse without reloading the page.</p>
					<ul class="kf-bullets">
						<li><i class="bi bi-check2-circle"></i> Unlimited floors, halls &amp; outdoor zones</li>
						<li><i class="bi bi-check2-circle"></i> Unique numbered IDs per item</li>
						<li><i class="bi bi-check2-circle"></i> Structural walls &amp; decorative labels</li>
					</ul>
				</div>
			</article>

			<!-- Image top · text bottom -->
			<article class="kf-item kf-stack">
				<div class="kf-media kf-media-wide">
					<img src="<?php echo esc_url( $theme_uri ); ?>/images/demos/visual-booker-layout-restaurant-preview.png" alt="Smart booking flow on a restaurant floor plan" loading="lazy" />
				</div>
				<div class="kf-body kf-body-center">
					<span class="kf-tag"><i class="bi bi-ui-checks"></i> Flexible Booking Flows</span>
					<h3>Smart, Classic &amp; Simple — pick your checkout UX</h3>
					<p>Choose between a guided Smart flow, a traditional step-by-step Classic checkout, or a minimal one-page Simple form — whichever converts best for your audience.</p>
					<ul class="kf-bullets kf-bullets-inline">
						<li><i class="bi bi-check2-circle"></i> Multi-item booking in one session</li>
						<li><i class="bi bi-check2-circle"></i> Real-time overlap &amp; buffer validation</li>
						<li><i class="bi bi-check2-circle"></i> Auto slot release on failed payments</li>
					</ul>
				</div>
			</article>

			<!-- Image left · text right -->
			<article class="kf-item kf-left">
				<div class="kf-media">
					<img src="<?php echo esc_url( $theme_uri ); ?>/images/demos/interface-responsive.png" alt="GoGetBooking on mobile device" loading="lazy" />
				</div>
				<div class="kf-body">
					<span class="kf-tag"><i class="bi bi-phone"></i> Mobile-First Responsive Scaling</span>
					<h3>Beautiful on every screen, every time</h3>
					<p>Maps scale beautifully on any smartphone. For ultra-narrow screens, the layout automatically switches to an optimised fallback dropdown so guests never struggle to tap their spot.</p>
					<ul class="kf-bullets">
						<li><i class="bi bi-check2-circle"></i> Auto-scaling interactive maps</li>
						<li><i class="bi bi-check2-circle"></i> Dropdown fallback for small screens</li>
						<li><i class="bi bi-check2-circle"></i> Mobile preview inside the builder</li>
					</ul>
				</div>
			</article>

			<!-- Image right · text left -->
			<article class="kf-item kf-right">
				<div class="kf-media">
					<img src="<?php echo esc_url( $theme_uri ); ?>/images/demos/interface-5.png" alt="Admin dashboard showing scheduling and payment settings" loading="lazy" />
				</div>
				<div class="kf-body">
					<span class="kf-tag"><i class="bi bi-gear-wide-connected"></i> Smart Scheduling Engine</span>
					<h3>Availability rules that actually make sense</h3>
					<p>Set rolling booking horizons, create split-shift schedules (two time windows per day), and define custom availability rules that reflect how your business really operates.</p>
					<ul class="kf-bullets">
						<li><i class="bi bi-check2-circle"></i> Rolling horizon &amp; split-shift scheduling</li>
						<li><i class="bi bi-check2-circle"></i> Per-item or global availability rules</li>
						<li><i class="bi bi-check2-circle"></i> Buffer time between consecutive bookings</li>
					</ul>
				</div>
			</article>

		</div>
	</div>
</section>


<!-- ============================================================
     NICHE USE-CASE — Beach Clubs (clone & replace for other niches)
     ============================================================ -->
<section id="niche-use-case" class="section bg-soft niche-section">
	<div class="ggt-container">
		<div class="text-center mb-5">
			<span class="eyebrow">Built for beach clubs</span>
			<h2 class="section-title">Sunbeds, Cabanas &amp; <em class="brand-grad">Beach Tables</em></h2>
			<p class="lead text-muted mx-auto" style="max-width:720px">
				Turn your shoreline into a bookable map. Guests pick their exact sunbed, VIP cabana, or terrace table — you control zones, pricing, and capacity.
			</p>
		</div>

		<div class="niche-grid">
			<div class="niche-card">
				<div class="niche-card-img">
					<img src="<?php echo esc_url( $theme_uri ); ?>/images/demos/interface-5.png" alt="Sunbed and lounger booking layout" loading="lazy" />
				</div>
				<div class="niche-card-body">
					<h4>Sunbed &amp; Lounger Booking</h4>
					<p>Place numbered sunbeds on your beach photo. Set capacity per pair, attach towel or drink packages, and sell by hour or full day.</p>
					<a href="https://visualbooker.gogetthemes.com/sunbed-booking-demo/" class="btn btn-brand w-100" target="_blank" rel="noopener">
						Try sunbed demo
					</a>
				</div>
			</div>

			<div class="niche-card">
				<div class="niche-card-img">
					<img src="<?php echo esc_url( $theme_uri ); ?>/images/demos/interface-4.png" alt="VIP cabana zone layout" loading="lazy" />
				</div>
				<div class="niche-card-body">
					<h4>VIP Cabanas &amp; Premium Zones</h4>
					<p>Mark cabanas, gazebos, and poolside premium rows. Exclusive booking mode guarantees one guest group per structure.</p>
					<a href="https://visualbooker.gogetthemes.com/sunbed-booking-demo/" class="btn btn-brand w-100" target="_blank" rel="noopener">
						Try cabana demo
					</a>
				</div>
			</div>

			<div class="niche-card">
				<div class="niche-card-img">
					<img src="<?php echo esc_url( $theme_uri ); ?>/images/demos/visual-booker-layout-sunbet-preview.png" alt="Beach club table reservation map" loading="lazy" />
				</div>
				<div class="niche-card-body">
					<h4>Beach Club Table Reservations</h4>
					<p>Offer terrace tables for sunset dining. Combine sunbed + table combos in a single multi-item booking flow.</p>
					<a href="https://visualbooker.gogetthemes.com/sunbed-booking-demo/" class="btn btn-brand w-100" target="_blank" rel="noopener">
						Try tables demo
					</a>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- ============================================================
     SECTION 4 · INTEGRATIONS & AUTOMATION ENGINE
     ============================================================ -->
<section id="integrations" class="section">
	<div class="ggt-container">

		<div class="text-center mb-5">
			<span class="eyebrow">Integrations</span>
			<h2 class="section-title">Works Seamlessly with <em class="brand-grad">Your Ecosystem</em></h2>
			<p class="lead text-muted mx-auto" style="max-width:640px">
				GoGetBooking slots into your existing WordPress stack with zero friction — payments, notifications, and embeds all included out of the box.
			</p>
		</div>

		<div class="intg-grid">

			<div class="intg-card intg-card-large">
				<div class="intg-icon intg-icon-purple"><i class="bi bi-credit-card-2-front"></i></div>
				<h4>Instant Payments</h4>
				<p>Built-in Stripe Checkout and native WooCommerce integration. Accept full payments or flexible deposits — no third-party payment plugin required.</p>
				<ul class="intg-chips">
					<li>Stripe Checkout</li>
					<li>WooCommerce</li>
					<li>Deposits</li>
				</ul>
			</div>

			<div class="intg-card">
				<div class="intg-icon intg-icon-orange"><i class="bi bi-piggy-bank"></i></div>
				<h4>Flexible Deposits</h4>
				<p>Collect anywhere from 10% to 100% upfront to eliminate no-shows. Set the remainder due on a chosen date or collected on-site.</p>
			</div>

			<div class="intg-card">
				<div class="intg-icon intg-icon-red"><i class="bi bi-shield-check"></i></div>
				<h4>Smart Slot Protection</h4>
				<p>Slots are locked the moment a checkout starts. If payment fails, the slot is automatically released after 10 minutes — no manual admin needed.</p>
			</div>

			<div class="intg-card">
				<div class="intg-icon intg-icon-green"><i class="bi bi-bell"></i></div>
				<h4>Instant Notifications</h4>
				<p>Keep your staff and guests in the loop. Send automatic confirmations, reminders, and cancellations via Email or Vonage SMS.</p>
			</div>

			<div class="intg-card intg-card-large">
				<div class="intg-icon intg-icon-blue"><i class="bi bi-code-square"></i></div>
				<h4>One-Click Embed</h4>
				<p>Works out-of-the-box with every major page builder. Paste a shortcode, drop a Gutenberg block, or drag into Elementor — your booking map is live in seconds.</p>
				<ul class="intg-chips">
					<li>Shortcode</li>
					<li>Gutenberg</li>
					<li>Elementor</li>
					<li>WPBakery</li>
				</ul>
			</div>

		</div>
	</div>
</section>


<!-- ============================================================
     SECTION 5 · PRICING
     ============================================================ -->
<section id="pricing" class="section bg-soft">
	<div class="ggt-container">

		<div class="text-center mb-2">
			<span class="eyebrow">Pricing</span>
			<h2 class="section-title">Transparent <em class="brand-grad">Lifetime</em> Licenses</h2>
		</div>
		<p class="text-center lead text-muted mb-5">One-time payment. Lifetime use. <strong>14-day money-back guarantee.</strong></p>

		<div class="row g-4 justify-content-center align-items-stretch">

			<div class="col-md-6 col-lg-4">
				<div class="price-card">
					<h5>Free</h5>
					<p class="text-muted small">Perfect for testing &amp; small projects</p>
					<div class="price">$0<span>/forever</span></div>
					<ul class="check-list mt-3">
						<li><i class="bi bi-check2"></i> 1 layout (1 shortcode)</li>
						<li><i class="bi bi-check2"></i> Basic visual builder</li>
						<li><i class="bi bi-check2"></i> Weekly schedule</li>
						<li><i class="bi bi-check2"></i> Email notifications</li>
						<li><i class="bi bi-check2"></i> Mobile-ready</li>
					</ul>
					<a href="#" class="btn btn-outline-dark w-100 mt-4">Download Free</a>
				</div>
			</div>

			<div class="col-md-6 col-lg-4">
				<div class="price-card popular">
					<span class="badge-soft popular-badge">Best Value</span>
					<h5>Regular</h5>
					<p class="text-muted small">Built for serious businesses</p>
					<div class="price">$59<span>/one-time</span></div>
					<ul class="check-list mt-3">
						<li><i class="bi bi-check2"></i> Unlimited layouts &amp; demos</li>
						<li><i class="bi bi-check2"></i> Full drag-and-drop builder</li>
						<li><i class="bi bi-check2"></i> Stripe &amp; WooCommerce payments</li>
						<li><i class="bi bi-check2"></i> Capacity &amp; exclusive modes</li>
						<li><i class="bi bi-check2"></i> Multi-item booking in 1 session</li>
						<li><i class="bi bi-check2"></i> Email + SMS notifications</li>
					</ul>
					<a href="#" class="btn btn-brand w-100 mt-4">Get Regular — $59</a>
					<p class="text-center small mt-2 text-muted">One-time payment · Lifetime use</p>
				</div>
			</div>

			<div class="col-md-6 col-lg-4">
				<div class="price-card">
					<h5>Extended</h5>
					<p class="text-muted small">For agencies &amp; freelancers</p>
					<div class="price">$249<span>/one-time</span></div>
					<ul class="check-list mt-3">
						<li><i class="bi bi-check2"></i> Everything in Regular</li>
						<li><i class="bi bi-check2"></i> Approved for client websites</li>
						<li><i class="bi bi-check2"></i> Unlimited client sites</li>
						<li><i class="bi bi-check2"></i> Priority support</li>
						<li><i class="bi bi-check2"></i> Free lifetime premium updates</li>
					</ul>
					<a href="#" class="btn btn-outline-dark w-100 mt-4">Get Extended — $249</a>
					<p class="text-center small mt-2 text-muted">Approved for client &amp; agency use</p>
				</div>
			</div>

		</div>
	</div>
</section>


<!-- ============================================================
     FAQ
     ============================================================ -->
<section id="faq" class="section">
	<div class="container" style="max-width:820px">
		<div class="text-center mb-5">
			<span class="eyebrow">FAQ</span>
			<h2 class="section-title">Questions, <em class="brand-grad">Answered</em></h2>
		</div>
		<div class="accordion" id="faqAcc">
			<div class="accordion-item">
				<h2 class="accordion-header">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q1" aria-expanded="false" aria-controls="q1">
						Does GoGetBooking work with any WordPress theme?
					</button>
				</h2>
				<div id="q1" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
					<div class="accordion-body text-muted">Yes. GoGetBooking ships as a shortcode and a native Gutenberg block. It inherits your theme's typography and colours automatically — no custom CSS required.</div>
				</div>
			</div>
			<div class="accordion-item">
				<h2 class="accordion-header">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2" aria-expanded="false" aria-controls="q2">
						Can I collect partial deposits instead of full payment?
					</button>
				</h2>
				<div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
					<div class="accordion-body text-muted">Absolutely. Set any deposit percentage from 10% to 100%. The remainder can be collected on-site, on a chosen date, or at any point before the booking.</div>
				</div>
			</div>
			<div class="accordion-item">
				<h2 class="accordion-header">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q3" aria-expanded="false" aria-controls="q3">
						Do you support multi-floor or multi-zone venues?
					</button>
				</h2>
				<div id="q3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
					<div class="accordion-body text-muted">Yes. Add unlimited floors, halls, terraces, or outdoor zones. Guests switch between them directly inside the booking widget without a page reload.</div>
				</div>
			</div>
			<div class="accordion-item">
				<h2 class="accordion-header">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q4" aria-expanded="false" aria-controls="q4">
						Is WooCommerce required for payments?
					</button>
				</h2>
				<div id="q4" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
					<div class="accordion-body text-muted">No. WooCommerce is optional — useful for advanced tax handling and order management. The standalone Stripe addon handles payments perfectly without it.</div>
				</div>
			</div>
			<div class="accordion-item">
				<h2 class="accordion-header">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q5" aria-expanded="false" aria-controls="q5">
						What kind of support is included?
					</button>
				</h2>
				<div id="q5" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
					<div class="accordion-body text-muted">All paid plans include standard email support. The Extended plan includes priority support and a guided onboarding session to get your first layout live fast.</div>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- ============================================================
     SECTION 6 · FINAL CTA
     ============================================================ -->
<section class="section" aria-label="Call to action">
	<div class="ggt-container">
		<div class="cta-band">
			<span class="eyebrow" style="color:var(--brand)">Start today — it's free</span>
			<h2 class="section-title mt-2 mb-3">Ready to Visualize <em class="brand-grad">Your Bookings?</em></h2>
			<p class="lead text-muted mb-5">Install GoGetBooking today and turn lookers into bookers.<br>No credit card required to get started.</p>
			<div class="d-flex justify-content-center gap-3 flex-wrap">
				<a href="#pricing" class="btn btn-brand btn-lg">
					<i class="bi bi-lightning-charge-fill me-2"></i>Start Visualizing Bookings Now
				</a>
				<a href="#demos" class="btn btn-outline-dark btn-lg">
					<i class="bi bi-play-circle me-2"></i>Browse live demos
				</a>
			</div>
			<p class="text-muted small mt-4">
				<i class="bi bi-shield-check text-brand me-1"></i>14-day money-back guarantee &nbsp;·&nbsp;
				<i class="bi bi-arrow-repeat text-brand me-1"></i>Lifetime updates &nbsp;·&nbsp;
				<i class="bi bi-wordpress text-brand me-1"></i>Works with any WordPress theme
			</p>
		</div>
	</div>
</section>
