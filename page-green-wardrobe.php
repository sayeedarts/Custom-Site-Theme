<?php
/**
 * Template Name: Green Wardrobe (Static Landing)
 * Description: Standalone Green Wardrobe landing page. Assets are loaded from functions.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gw_mail = 'mailto:greatsales@greenwardrobeai.com?subject=Green%20Wardrobe%20Experience%20Booking';

/* ---------- Data for repeated blocks ---------- */
$gw_begins_left = array(
	array( 'scanner-booth.png', 0.95, -3 ), array( 'fabric-selection.png', 1.10, 3 ),
	array( 'blazer-selection.jpg', 1.00, -2 ), array( 'auto-cutting.png', 1.15, 4 ),
	array( 'final-western.png', 0.90, -3 ), array( 'grooming.png', 1.05, 2 ),
	array( 'scan-hand.jpg', 1.00, -4 ),
);
$gw_begins_right = array(
	array( 'measurement.png', 1.05, 3 ), array( 'grooming.png', 0.95, -2 ),
	array( 'final-western.png', 1.12, 4 ), array( 'auto-stitching.png', 1.00, -3 ),
	array( 'fabric-selection.png', 1.15, 2 ), array( 'blazer-selection.jpg', 0.90, -4 ),
	array( 'scan-legs.jpg', 1.08, 3 ),
);

$gw_tech = array(
	array( '3D Screening', '3D Technology', 'body-scan.png', '3D Measurement visual', 'technology-3d' ),
	array( 'AI (Artificial Intelligence)', 'AI Technology',                  'ai.png',               'AI Blazer Selection',          'technology-ai' ),
	array( 'ML (Machine Learning)',        'ML Technology',                  'machine-learning.png', 'ML Fabric Selection',          'technology-ml' ),
	array( 'ROBOTICS',                     'Robotics Technology',            'robot-arm.png',        'Robotics Stitching',           'technology-robotics' ),
	array( 'QUANTUM PHYSICS',              'Quantum Physics Technology',     'atom.png',             'Quantum Physics Visual',       'technology-quantum' ),
	array( 'SUSTAINABLE RECYCLING',        'Sustainable Recycling Technology', 'recycle.png',        'Sustainable Recycling Cutting', 'technology-recycling' ),
);


$gw_tech_urls = array(
	'technology-3d'        => home_url( '/technology-3d-screening/' ),
	'technology-ai'        => home_url( '/technology-ai/' ),
	'technology-ml'        => home_url( '/technology-ml/' ),
	'technology-robotics'  => home_url( '/technology-robotics/' ),
	'technology-quantum'   => home_url( '/technology-quantum-physics/' ),
	'technology-recycling' => home_url( '/technology-sustainable-recycling/' ),
);

// img, alt, title, link
$gw_steps = array(
	array( 'scanner-booth.png', '3D + ML Screening', '3D + ML Screening', '#scanner' ),
	array( 'measurement.png', 'Robotics Measurement', 'Robotics Measurement', '#scanner' ),
	array( 'fabric-selection.png', 'ML Fabric Selection', 'ML Fabric Selection', '#imagine' ),
	array( 'blazer-selection.jpg', 'ML + AI Styling', 'ML + AI Styling', '#imagine' ),
	array( 'accessories-selection.png', 'ML + AI Accessory Selection', 'ML + AI Accessory Selection', '#imagine' ),
	array( 'grooming.png', 'Hair + Grooming — ML', 'Hair + Grooming — ML', '#imagine' ),
	array( 'auto-cutting.png', 'Automated Cutting, Precise Stitching through ML', 'Automated Cutting, Precise Stitching through ML', '#machines' ),
	array( 'final-western.png', 'Final Result', 'Final Result', '#final' ),
);

$gw_points = array(
	'height' => array( 'HEIGHT', '170' ), 'neck' => array( 'NECK', '38' ),
	'shoulder' => array( 'SHOULDER', '46' ), 'chest' => array( 'CHEST', '98' ),
	'sleeve' => array( 'SLEEVE', '62' ), 'waist' => array( 'WAIST', '86' ),
	'hip' => array( 'HIP', '98' ), 'inseam' => array( 'INSEAM', '78' ),
);

$gw_studio = array(
	array( 'outfit', '01', 'Outfit', 'blazer-selection.jpg' ),
	array( 'fabric', '02', 'Fabric & Colours', 'fabric-selection.png' ),
	array( 'accessories', '03', 'Accessories', 'accessories-selection.png' ),
	array( 'grooming', '04', 'Hair & Grooming', 'grooming.png' ),
);

// img, alt, tag
$gw_row1 = array(
	array( 'look-13.webp', 'Bespoke Blazer Silhouette', '' ),
	array( 'look-14.webp', 'Precision Groomed Presentation', '' ),
	array( 'look-1.webp', 'Western Formal Finished Look', '' ),
	array( 'look-2.webp', 'Traditional Indian Bespoke Look', '' ),	
	array( 'look-5.webp', 'Handcrafted Wool Texture', '' ),	
);
$gw_row2 = array(
	array( 'look-4.webp', 'Traditional Indian Look', '' ),
	array( 'look-7.webp', 'Traditional Indian Look', '' ),
	array( 'look-9.webp', 'Bespoke Styling Presentation', '' ),
	array( 'look-12.webp', 'Digital Scanner Precision', '' ),
	array( 'look-6.webp', '3D Body Calibration', '' ),
	
);

$theme_uri = get_stylesheet_directory_uri();
$assets = $theme_uri . '/assets';
$img = $assets . '/img';
$css = $assets . '/css';
$js = $assets . '/js';
$version = wp_get_theme()->get('Version');

$pages = [
    'home' => home_url('/'),
    'experience' => home_url('/experience/'),
    'technology' => home_url('/technology/'),
    'ai-styling' => home_url('/ai-styling/'),
    'final-looks' => home_url('/final-looks/'),
    'contact' => home_url('/contact/'),
    'technology-3d' => home_url('/technology-3d-screening/'),
    'technology-ai' => home_url('/technology-ai/'),
    'technology-ml' => home_url('/technology-ml/'),
    'technology-robotics' => home_url('/technology-robotics/'),
    'technology-quantum' => home_url('/technology-quantum-physics/'),
    'technology-recycling' => home_url('/technology-sustainable-recycling/'),
];

$current_url = get_permalink();

?>
<!doctype html>
<html <?php language_attributes(); ?> class="is-loading">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); /* CSS, boot.js, meta tags, title — all from functions.php */ ?>

	<style>
		
		.home-tech__grid {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			grid-template-rows: repeat(0, 40px);
			gap: 1.5rem;
			max-width: var(--container-w);
			margin: 0 auto;
		}
		.home-tech-tile {
		position: relative;
		border-radius: var(--radius-card);
		overflow: hidden;
		border: 1px solid var(--gw-line);
		cursor: pointer;
		background-color: var(--gw-green);
		transition: border-color 0.4s ease, opacity 0.4s ease;
		height: 250px;
		}

		.home-tech-tile--1 {
		grid-column: span 1;
		}

		.tech-tile--2 {
		grid-column: span 1;
		}

		.home-tech-tile--3 {
		grid-column: span 1;
		}

		.home-tech-tile--4 {
		grid-column: span 1;
		}

		.home-tech-tile--5 {
		grid-column: span 1;
		}

		.home-tech-tile--6 {
		grid-column: span 1;
		grid-row: span 1;
		}

		.home-tech-tile__bg {
		position: absolute;
		z-index: 2;
		left: 20px;
		top: 35%;
		transform: scale(1);
		max-width: 80px;
		filter: brightness(0) invert(1);
		transition: transform 0.8s var(--ease-out), filter 0.5s ease;
		}

		.home-tech-tile__scrim {
		position: absolute;
		inset: 0;
		background: linear-gradient(to top, rgba(2, 31, 23, 0.92) 0%, rgba(2, 31, 23, 0.3) 60%, transparent 100%);
		transition: background 0.5s ease;
		}

		.home-tech-tile__index {
		position: absolute;
		top: 1.5rem;
		left: 1.5rem;
		font-family: var(--font-display);
		font-size: 14px;
		font-weight: 500;
		color: var(--gw-gold);
		letter-spacing: 0.1em;
		z-index: 2;
		}

		.home-tech-tile__arrow {
		position: absolute;
		top: 1.5rem;
		right: 1.5rem;
		width: 36px;
		height: 36px;
		border-radius: 50%;
		border: 1px solid var(--gw-line);
		display: flex;
		align-items: center;
		justify-content: center;
		color: var(--gw-ivory);
		font-size: 12px;
		z-index: 2;
		transition: transform 0.4s var(--ease-ui), background-color 0.4s ease, border-color 0.4s ease;
		}

		.home-tech-tile__label {
		position: absolute;
		bottom: 1.5rem;
		left: 1.5rem;
		z-index: 2;
		font-family: var(--font-display);
		font-size: 1.5rem;
		font-weight: 400;
		letter-spacing: 0.05em;
		text-transform: uppercase;
		color: var(--gw-ivory);
		display: flex;
		flex-direction: column;
		}

		.home-tech-tile__label-line {
		display: block;
		width: 24px;
		height: 2px;
		background-color: var(--gw-gold);
		margin-top: 6px;
		transition: width 0.4s var(--ease-ui);
		}

		.tech-tile:hover {
		border-color: var(--gw-gold);
		}

		.home-tech-tile:hover .tech-tile__bg {
		transform: scale(1.08);
		}

		.home-tech-tile:hover .home-tech-tile__arrow {
		transform: rotate(-45deg);
		background-color: var(--gw-gold);
		color: var(--gw-green-deep);
		border-color: var(--gw-gold);
		}

		.home-tech-tile:hover .home-tech-tile__label-line {
		width: 48px;
		}

		@media (max-width: 991px) {
			.home-tech__grid {
				grid-template-columns: repeat(2, 1fr);
			}
		}

		@media (max-width: 767px) {
			.home-tech__grid {
				grid-template-columns: 1fr;
			}
		}

	</style> 
</head>
<body <?php body_class( 'gw-page' ); ?>>
<?php wp_body_open(); ?>

	<a href="#top" class="skip-link">Skip to main content</a>

	<!-- PRELOADER -->
	<aside class="preloader js-preloader" aria-label="Page loading" role="status">
		<div class="preloader__inner">
			<div class="preloader__announce sr-only js-preloader-announce" aria-live="polite">Loading experience</div>
			<div class="preloader__badge">
				<img src="<?php gw_e( 'img/logo.png' ); ?>" alt="Green Wardrobe Emblem" class="preloader__badge-svg" width="220" height="220" />
			</div>
			<p class="preloader__text">LOADING EXPERIENCE<span class="preloader__dots">...</span></p>
		</div>
		<div class="preloader__counter"><span class="preloader__count">0%</span></div>
		<div class="preloader__progress"><div class="preloader__bar"></div></div>
	</aside>

	<!-- SITE HEADER -->
	<header class="site-header">
		<div class="site-header__inner container-fluid">
			<a href="#top" class="site-header__brand" aria-label="Green Wardrobe Home">
				<img class="site-header__logo" src="<?php gw_e( 'img/logo.png' ); ?>" alt="Green Wardrobe" width="76" height="76" loading="eager" />
			</a>
			<button type="button" class="hamburger" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="site-menu">
				<span class="hamburger__line"></span>
				<span class="hamburger__line"></span>
				<span class="hamburger__line"></span>
			</button>
		</div>
	</header>

	<!-- SITE MENU OVERLAY -->
	<div class="site-menu" id="site-menu" role="dialog" aria-modal="true" aria-label="Main menu">

      <button type="button" class="site-menu__close js-menu-close" aria-label="Close menu">

        <span class="site-menu__close-label">Close</span>

        <span class="site-menu__close-icon"><i class="fa-solid fa-xmark" aria-hidden="true"></i></span>

      </button>



      <div class="site-menu__inner container-fluid">

        <div class="site-menu__col site-menu__col--nav">

          <nav aria-label="Main navigation links">

            <ul class="site-menu__list list-unstyled">

              <li class="site-menu__item">

                <a href="<?php echo esc_url($pages['experience']); ?>" class="site-menu__link" data-preview="exp">

                  <span class="site-menu__num">01</span>

                  <span class="site-menu__link-text">Experience</span>

                </a>

              </li>

              <li class="site-menu__item">

                <a href="<?php echo esc_url($pages['technology']); ?>" class="site-menu__link" data-preview="tech" aria-current="page">

                  <span class="site-menu__num">02</span>

                  <span class="site-menu__link-text">Technology</span>

                </a>

              </li>

              <li class="site-menu__item">

                <a href="<?php echo esc_url($pages['ai-styling']); ?>" class="site-menu__link" data-preview="ai">

                  <span class="site-menu__num">03</span>

                  <span class="site-menu__link-text">AI Styling</span>

                </a>

              </li>

              <li class="site-menu__item">

                <a href="<?php echo esc_url($pages['final-looks']); ?>" class="site-menu__link" data-preview="looks">

                  <span class="site-menu__num">04</span>

                  <span class="site-menu__link-text">Final Looks</span>

                </a>

              </li>

              <li class="site-menu__item">

                <a href="<?php echo esc_url($pages['contact']); ?>" class="site-menu__link" data-preview="contact">

                  <span class="site-menu__num">05</span>

                  <span class="site-menu__link-text">Contact</span>

                </a>

              </li>

            </ul>

          </nav>

        </div>



        <div class="site-menu__col site-menu__col--preview d-none d-md-block" aria-hidden="true">

          <div class="site-menu__preview">

            <img src="<?php echo esc_url($img . '/scanner-booth.png'); ?>" alt="" class="site-menu__preview-img is-active" data-preview-id="exp" decoding="async" />

            <img src="<?php echo esc_url($img . '/measurement.png'); ?>" alt="" class="site-menu__preview-img" data-preview-id="tech" decoding="async" />

            <img src="<?php echo esc_url($img . '/blazer-selection.jpg'); ?>" alt="" class="site-menu__preview-img" data-preview-id="ai" decoding="async" />

            <img src="<?php echo esc_url($img . '/final-western.png'); ?>" alt="" class="site-menu__preview-img" data-preview-id="looks" decoding="async" />

            <img src="<?php echo esc_url($img . '/final-indian.jpg'); ?>" alt="" class="site-menu__preview-img" data-preview-id="contact" decoding="async" />

          </div>

        </div>

      </div>



      <div class="site-menu__footer container-fluid">

        <a href="<?php echo esc_url($pages['contact']); ?>" class="btn-cta btn-cta--solid">

          <span>Book Your GW Experience</span>

          <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>

        </a>

        <span class="site-menu__brand-line">Designed Around You. Not the Rack.</span>

      </div>

    </div>

	<main id="main">

		<!-- SECTION 1 — HERO -->
		<section class="hero" id="top">
			<div class="hero__bg" aria-hidden="true">
				<div class="hero__glow"></div>
				<div class="hero__blocks js-hero-blocks"></div>
				<div class="hero__spotlight js-hero-spotlight"></div>
				<div class="hero__dust js-hero-dust"></div>
			</div>

			<div class="hero__content">
				<div class="hero__eyebrow">
					<span>AI STYLING</span><span class="hero__eyebrow-sep"></span>
					<span>BESPOKE TAILORING</span><span class="hero__eyebrow-sep"></span>
					<span>SUSTAINABLE FASHION</span>
				</div>
				<h1 class="hero__title">YOUR BODY. YOUR STYLE. <br /><span>YOUR PERFECT WARDROBE.</span></h1>
				<p class="hero__brand">Designed Around You. Not the Rack.</p>
				<div class="hero__cta-wrap">
					<a href="#imagine" class="btn-cta btn-cta--outlined">
						<span class="btn-cta__text-roll"><span class="btn-cta__label">Discover Your Look</span></span>
						<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
					</a>
				</div>
			</div>

			<div class="hero__media">
				<div class="hero__video-wrap">
					<video class="hero__video" muted loop playsinline preload="metadata" poster="<?php gw_e( 'img/hero-cover.webp' ); ?>">
						<source src="<?php gw_e( 'video/hero.mp4' ); ?>" type="video/mp4" />
					</video>
					<div class="hero__play-ring" aria-hidden="true"><i class="fa-solid fa-play"></i></div>
				</div>

				<div class="hero__tech" aria-label="Core technologies">
					<span class="hero__tech-pill">Great combinations of</span>
					<span class="hero__tech-pill">3D</span>
					<span class="hero__tech-pill">AI</span>
					<span class="hero__tech-pill">ML</span>
					<span class="hero__tech-pill">ROBOTICS</span>
					<span class="hero__tech-pill">QUANTUM PHYSICS</span>
					<span class="hero__tech-pill">SUSTAINABLE RECYCLING</span>
				</div>

				<div class="hero__scroll-cue" aria-hidden="true">
					<span>Scroll</span>
					<i class="fa-solid fa-arrow-down"></i>
				</div>
			</div>
		</section>

		<!-- SECTION 2 — FASHION BEGINS WITH YOU -->
		<section class="begins" id="begins" >
			<div class="begins__stream begins__stream--left" aria-hidden="true">
				<?php foreach ( $gw_begins_left as $t ) : ?>
				<figure class="begins__thumb" data-speed="<?php echo esc_attr( number_format( $t[1], 2 ) ); ?>" data-rot="<?php echo esc_attr( $t[2] ); ?>">
					<img src="<?php gw_e( 'img/' . $t[0] ); ?>" loading="lazy" alt="" />
				</figure>
				<?php endforeach; ?>
			</div>

			<div class="begins__stream begins__stream--right" aria-hidden="true">
				<?php foreach ( $gw_begins_right as $t ) : ?>
				<figure class="begins__thumb" data-speed="<?php echo esc_attr( number_format( $t[1], 2 ) ); ?>" data-rot="<?php echo esc_attr( $t[2] ); ?>">
					<img src="<?php gw_e( 'img/' . $t[0] ); ?>" loading="lazy" alt="" />
				</figure>
				<?php endforeach; ?>
			</div>

			<div class="begins__content">
				<p class="begins__eyebrow">FASHION BEGINS WITH YOU</p>
				<h2 class="begins__title js-fill-text">FASHION BEGINS WITH YOU.</h2>
				<p class="begins__lead js-fill-text">A complete styling and suit-making experience, designed around your body, your style and your moments.</p>
			</div>
		</section>

		<!-- SECTION 3 — TECHNOLOGIES -->
		<section class="technologies" id="technology">
			<div class="tech__header text-center">
				<p class="tech__eyebrow">TECHNOLOGIES</p>
				<h2 class="tech__title">OUR TECHNOLOGIES</h2>
			</div>

			<div class="home-tech__grid" role="region" aria-label="Technology modules">
				<?php foreach ( $gw_tech as $i => $t ) :
					$url = isset( $gw_tech_urls[ $t[4] ] ) ? $gw_tech_urls[ $t[4] ] : '#';
				?>
					<a href="<?php echo esc_url( $url ); ?>"
					class="home-tech-tile tech-tile--<?php echo (int) ( $i + 1 ); ?>"
					aria-label="<?php echo esc_attr( $t[1] ); ?>">
						<img src="<?php gw_e( 'img/icons/' . $t[2] ); ?>" alt="<?php echo esc_attr( $t[3] ); ?>" class="home-tech-tile__bg" loading="lazy" />
						<div class="home-tech-tile__scrim"></div>
						<span class="home-tech-tile__index"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<div class="home-tech-tile__arrow"><i class="fa-solid fa-arrow-right"></i></div>
						<div class="home-tech-tile__label">
							<span><?php echo esc_html( $t[0] ); ?></span>
							<span class="home-tech-tile__label-line"></span>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</section>

		<!-- SECTION 4 — THE GW EXPERIENCE -->
		<section class="experience" id="experience">
			<div class="experience__header text-center">
				<p class="experience__eyebrow">THE GW EXPERIENCE</p>
				<h2 class="experience__title">THE GW EXPERIENCE</h2>
				<p class="experience__sub">An 8 step journey that brings together technology, design and craftsmanship.</p>
			</div>

			<div class="experience__stage">
				<div class="experience__progress-wrap" aria-hidden="true">
					<div class="experience__line-bg"><div class="experience__line-fill"></div></div>
					<div class="experience__nodes">
						<?php foreach ( $gw_steps as $i => $s ) : ?>
						<button type="button" class="experience__node<?php echo 0 === $i ? ' is-active' : ''; ?>" data-step="<?php echo (int) $i; ?>" aria-label="Step <?php echo (int) ( $i + 1 ); ?>"></button>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="experience__track" role="region" aria-roledescription="carousel" aria-label="8-step experience journey">
					<?php foreach ( $gw_steps as $i => $s ) : ?>
					<article class="exp-card<?php echo 0 === $i ? ' is-current' : ''; ?>" data-step="<?php echo (int) $i; ?>">
						<div class="exp-card__inner">
							<div class="exp-card__img-wrap">
								<img src="<?php gw_e( 'img/' . $s[0] ); ?>" alt="<?php echo esc_attr( $s[1] ); ?>" loading="lazy" />
								<div class="exp-card__scrim"></div>
								<span class="exp-card__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							</div>
							<div class="exp-card__body">
								<h3 class="exp-card__title"><?php echo esc_html( $s[2] ); ?></h3>
								<a href="<?php echo esc_attr( $s[3] ); ?>" class="exp-card__link">
									<span>See in detail</span>
									<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
								</a>
							</div>
						</div>
					</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- SECTION 5 — DIGITAL SCANNER -->
		<section class="scanner" id="scanner">
			<div class="scanner__grid">
				<div class="scan__frame">
					<div class="scan__cutaway scan__cutaway--legs d-none d-lg-block" aria-hidden="true">
						<img src="<?php gw_e( 'img/scan-legs.jpg' ); ?>" alt="Inseam scan detail" loading="lazy" />
					</div>
					<div class="scan__cutaway scan__cutaway--hand d-none d-lg-block" aria-hidden="true">
						<img src="<?php gw_e( 'img/scan-hand.jpg' ); ?>" alt="Wrist & cuff scan detail" loading="lazy" />
					</div>

					<img src="<?php gw_e( 'img/scanner-booth.png' ); ?>" alt="3D Scanner Booth" class="scan__layer scan__layer-booth" />
					<img src="<?php gw_e( 'img/measurement.png' ); ?>" alt="3D Measurement Wireframe" class="scan__layer scan__layer-wireframe" />

					<div class="scan__line" aria-hidden="true"></div>
					<p class="scan__in-title" aria-hidden="true">MEASUREMENT</p>

					<div class="scan__hotspots" role="region" aria-label="Body measurement points">
						<?php foreach ( $gw_points as $key => $p ) : ?>
						<button type="button" class="scan__hotspot scan__hotspot--<?php echo esc_attr( $key ); ?>" data-point="<?php echo esc_attr( $key ); ?>" aria-label="<?php echo esc_attr( ucfirst( $key ) . ': ' . $p[1] . ' cm' ); ?>">
							<span class="scan__hotspot-pulse"></span>
							<span class="scan__tip" role="tooltip"><?php echo esc_html( $p[0] . ' ' . $p[1] . ' cm' ); ?></span>
						</button>
						<?php endforeach; ?>
					</div>
				</div>

				<aside class="scanner__aside">
					<p class="scanner__eyebrow">STEPS 01–02 · DIGITAL SCANNER</p>
					<h2 class="scanner__title">DIGITAL SCANNER</h2>
					<p class="scan__hint">Tap a point to see the measurement</p>

					<ul class="scan__list list-unstyled">
						<?php foreach ( $gw_points as $key => $p ) : ?>
						<li class="scan__row" data-point="<?php echo esc_attr( $key ); ?>" role="button" tabindex="0">
							<span class="scan__row-label"><?php echo esc_html( $p[0] ); ?></span>
							<span class="scan__row-val"><?php echo esc_html( $p[1] ); ?> cm</span>
						</li>
						<?php endforeach; ?>
					</ul>

					<p class="scan__caption">Sample measurements for illustration.</p>
				</aside>
			</div>
		</section>

		<!-- SECTION 6 — IMAGINE YOUR LOOK: STYLE STUDIO -->
		<section class="imagine" id="imagine">
			<div class="studio__container">
				<div class="studio__stage" aria-label="Style Studio Stage">
					<div class="studio__slides">
						<?php foreach ( $gw_studio as $i => $s ) :
							$alts = array(
								'outfit'      => 'Curated Blazer & Trouser Outfit',
								'fabric'      => 'Curated Fabric & Colour Swatches',
								'accessories' => 'Curated Accessories & Timepieces',
								'grooming'    => 'Hair & Grooming Styling',
							); ?>
						<div class="studio__slide<?php echo 0 === $i ? ' is-active' : ''; ?>" role="tabpanel" id="panel-<?php echo esc_attr( $s[0] ); ?>" aria-labelledby="tab-<?php echo esc_attr( $s[0] ); ?>" aria-hidden="<?php echo 0 === $i ? 'false' : 'true'; ?>">
							<img src="<?php gw_e( 'img/' . $s[3] ); ?>" alt="<?php echo esc_attr( $alts[ $s[0] ] ); ?>" />
						</div>
						<?php endforeach; ?>
						<div class="studio__slide studio__slide--final" role="tabpanel" id="panel-look" aria-labelledby="tab-look" aria-hidden="true">
							<img src="<?php gw_e( 'img/final-western.png' ); ?>" alt="Complete Finished Bespoke Look" />
						</div>
					</div>

					<div class="studio__badge">01 · OUTFIT</div>
					<div class="studio__num" aria-hidden="true">01</div>
					<div class="studio__counter">1 / 4</div>
					<div class="studio__caption" aria-live="polite">Curated Blazer &amp; Trouser Silhouettes</div>
				</div>

				<div class="studio__info">
					<div class="studio__header">
						<h2 class="imagine__title">IMAGINE YOUR LOOK.</h2>
						<p class="imagine__sub">SEE IT BEFORE YOU WEAR IT.</p>
						<p class="imagine__prompt-line">Tell us how you want to look.</p>

						<div class="brief__input" aria-label="Custom Style Prompt">
							<span class="brief__prompt-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
							<span class="brief__text"></span>
							<span class="brief__caret" aria-hidden="true"></span>
						</div>
					</div>

					<div class="studio__thumbs" role="tablist" aria-label="Style Studio Categories">
						<?php foreach ( $gw_studio as $i => $s ) : ?>
						<button type="button" class="studio__thumb<?php echo 0 === $i ? ' is-active is-seen' : ''; ?>" role="tab" id="tab-<?php echo esc_attr( $s[0] ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="panel-<?php echo esc_attr( $s[0] ); ?>">
							<div class="studio__thumb-media">
								<img src="<?php gw_e( 'img/' . $s[3] ); ?>" alt="" />
								<span class="studio__thumb-check"><i class="fa-solid fa-check"></i></span>
							</div>
							<div class="studio__thumb-meta">
								<span class="studio__thumb-num"><?php echo esc_html( $s[1] ); ?></span>
								<span class="studio__thumb-name"><?php echo esc_html( $s[2] ); ?></span>
							</div>
						</button>
						<?php endforeach; ?>

						<button type="button" class="studio__thumb studio__thumb--final" role="tab" id="tab-look" aria-selected="false" aria-controls="panel-look">
							<div class="studio__thumb-final-inner">
								<span class="studio__thumb-final-label">05 · YOUR LOOK</span>
								<span class="studio__thumb-final-sub">View Complete Presentation</span>
							</div>
							<i class="fa-solid fa-arrow-right"></i>
						</button>
					</div>

					<div class="studio__progress-wrap" aria-hidden="true">
						<div class="studio__progress-line"><div class="studio__progress-fill"></div></div>
						<span class="studio__progress-count">1 / 4 Explored</span>
					</div>

					<div class="studio__footer">
						<a href="<?php echo esc_attr( $gw_mail ); ?>" class="btn-cta btn-cta--solid">
							<span>Book Your GW Experience</span>
							<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
						</a>
						<p class="studio__micro">Concept preview — illustrative looks.</p>
					</div>
				</div>
			</div>
		</section>

		<!-- SECTION 7 — AUTOMATED MACHINES -->
<section class="machines" id="machines">
	<div class="machines__container">
		<div class="machines__header text-center">
			<p class="machines__eyebrow">STEP 07</p>
			<h2 class="machines__title">AUTOMATED MACHINES</h2>
		</div>

		<div class="machines__collage">
			<div class="machines__col machines__col--cut" role="img" aria-label="Precision laser fabric cutting">
				<img src="<?php gw_e( 'img/auto-cutting.png' ); ?>" alt="" class="machines__img" loading="lazy" />
				<div class="machines__col-scrim"></div>
				<div class="machines__col-label-wrap"><span class="machines__col-label">CUT</span></div>
			</div>

			<div class="machines__col machines__col--stitch" role="img" aria-label="Robotics-assisted embroidery and stitching">
				<img src="<?php gw_e( 'img/auto-stitching.webp' ); ?>" alt="" class="machines__img" loading="lazy" />
				<div class="machines__col-scrim"></div>
				<div class="machines__col-label-wrap"><span class="machines__col-label">STITCH</span></div>
			</div>

			<!-- TODO: swap in your third image + label + aria-label -->
			<div class="machines__col machines__col--wide" role="img" aria-label="Automated assembly line">
				<img src="<?php gw_e( 'img/stitch-bg.webp' ); ?>" alt="" class="machines__img" loading="lazy" />
				<div class="machines__col-scrim"></div>
				<div class="machines__col-label-wrap"><span class="machines__col-label">ASSEMBLE</span></div>
			</div>
		</div>

		<p class="machines__caption text-center">Automated cut and stitches</p>

	</div>
</section>

		<!-- SECTION 8 — FINAL RESULTS -->
		<section class="final" id="final">
			<div class="final__header text-center">
				<p class="final__eyebrow">FINAL RESULTS</p>
				<p class="final__lead">ULTIMATE RESULT OF</p>
				<h2 class="final__title">
					<span class="final__word">ROBOTICS</span>
					<span class="final__word">+ AI</span>
					<span class="final__word">+ MACHINE LEARNING</span>
				</h2>
			</div>

			<div class="final__rows" aria-label="Gallery of finished looks">
				<?php
				$gw_rows = array( 'left' => $gw_row1, 'right' => $gw_row2 );
				foreach ( $gw_rows as $dir => $row ) : ?>
				<div class="final__row final__row--<?php echo esc_attr( $dir ); ?>">
					<div class="final__track">
						<ul class="final__set list-unstyled">
							<?php foreach ( $row as $l ) : ?>
							<li class="final__look">
								<img src="<?php gw_e( 'img/looks/' . $l[0] ); ?>" alt="<?php echo esc_attr( $l[1] ); ?>" loading="lazy" />
								<?php if ( $l[2] ) : ?><span class="final__tag"><?php echo esc_html( $l[2] ); ?></span><?php endif; ?>
							</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
				<?php endforeach; ?>
			</div>

			<div class="final__cta-wrap text-center">
				<a href="<?php echo esc_attr( $gw_mail ); ?>" class="btn-cta btn-cta--solid">
					<span>Book Your GW Experience</span>
					<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
				</a>
			</div>
		</section>
	</main>

	<!-- SITE FOOTER -->
	
    <footer class="site-footer" id="footer">

      <div class="footer__inner container-fluid">

        <div class="footer__top">

          <nav class="footer__nav" aria-label="Footer Navigation">

            <a href="<?php echo esc_url($pages['experience']); ?>" class="footer__link">Experience</a>

            <a href="<?php echo esc_url($pages['technology']); ?>" class="footer__link">Technology</a>

            <a href="<?php echo esc_url($pages['ai-styling']); ?>" class="footer__link">AI Styling</a>

            <a href="<?php echo esc_url($pages['final-looks']); ?>" class="footer__link">Final Looks</a>

            <a href="<?php echo esc_url($pages['contact']); ?>" class="footer__link">Contact</a>

          </nav>



          <div class="footer__tech-row">

            <span class="footer__tech-label">Technologies:</span>

            <nav class="footer__tech-links" aria-label="Technology pages">

              <a href="<?php echo esc_url($pages['technology-3d']); ?>" class="footer__link footer__link--tech">3D Screening</a>

              <a href="<?php echo esc_url($pages['technology-ai']); ?>" class="footer__link footer__link--tech">AI</a>

              <a href="<?php echo esc_url($pages['technology-ml']); ?>" class="footer__link footer__link--tech">ML</a>

              <a href="<?php echo esc_url($pages['technology-robotics']); ?>" class="footer__link footer__link--tech">Robotics</a>

              <a href="<?php echo esc_url($pages['technology-quantum']); ?>" class="footer__link footer__link--tech">Quantum Physics</a>

              <a href="<?php echo esc_url($pages['technology-recycling']); ?>" class="footer__link footer__link--tech">Sustainable Recycling</a>

            </nav>

          </div>

        </div>



        <div class="footer__middle">

          <div class="footer__legal">

            <a href="#footer" class="footer__sublink">Privacy</a>

            <a href="#footer" class="footer__sublink">Terms</a>

            <a href="#footer" class="footer__sublink">Returns</a>

            <a href="#footer" class="footer__sublink">FAQs</a>

          </div>



          <div class="footer__brand-meta">

            <span class="footer__brand-line">Designed Around You. Not the Rack.</span>

            <span class="footer__copy">© 2026 Green Wardrobe.</span>

          </div>

        </div>



        <div class="footer__bottom" aria-hidden="true">

          <p class="footer__watermark">GREEN WARDROBE</p>

        </div>

      </div>

    </footer>

<?php wp_footer(); /* GSAP, ScrollTrigger, Lenis + all assets/js/*.js are printed here */ ?>
</body>
</html>