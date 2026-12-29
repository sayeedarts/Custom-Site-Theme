
<?php
/**
 * Template Name: Technology - Robotics
 */

defined('ABSPATH') || exit;

$theme_uri = get_stylesheet_directory_uri();
$assets = $theme_uri . '/assets';
$img = $assets . '/img';
$css = $assets . '/css';
$js = $assets . '/js';
$version = wp_get_theme()->get('Version');

$pages = [
    'home'        => home_url('/'),
    'experience'  => home_url('/experience/'),
    'technology'  => home_url('/technology/'),
    'ai_styling'  => home_url('/ai-styling/'),
    'final_looks' => home_url('/final-looks/'),
    'contact'     => home_url('/contact/'),
    'ai'          => home_url('/technology-ai/'),
    '3d'          => home_url('/technology-3d-screening/'),
    'robotics'    => home_url('/technology-robotics/'),
    'ml'          => home_url('/technology-ml/'),
    'quantum'     => home_url('/technology-quantum-physics/'),
    'recycling'   => home_url('/technology-sustainable-recycling/')
];
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo esc_html(wp_get_document_title()); ?></title>

    <meta name="description" content="Robotics & Automated Craft at Green Wardrobe: robotic measurement, automated laser cutting and precision stitching from digital body geometry.">

    <link rel="canonical" href="<?php echo esc_url(get_permalink()); ?>">

    <meta property="og:title" content="Robotics &amp; Automated Craft — Green Wardrobe">
    <meta property="og:description" content="Robotic measurement and automated cutting and stitching bring precision to every bespoke garment.">
    <meta property="og:image" content="<?php echo esc_url($img . '/auto-cutting.png'); ?>">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#032F22">

    <link rel="icon" type="image/png" href="<?php echo esc_url($img . '/logo.png'); ?>">

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,400;1,500;1,600&family=Raleway:wght@200;300;400;500;600&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- THEME CSS -->
    <link rel="stylesheet" href="<?php echo esc_url($css . '/style.css'); ?>?ver=<?php echo esc_attr($version); ?>">

    <noscript>
        <link rel="stylesheet" href="<?php echo esc_url($css . '/noscript.css'); ?>">
    </noscript>

    <!-- BOOT JS -->
    <script src="<?php echo esc_url($js . '/boot.js'); ?>"></script>

    <!-- BREADCRUMB SCHEMA -->
    <script type="application/ld+json">
    <?php
    echo wp_json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => $pages['home']
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Technology',
                'item' => $pages['technology']
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => 'Robotics',
                'item' => get_permalink()
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    ?>
    </script>

    <?php wp_head(); ?>
</head>

<body <?php body_class('technology-robotics-page'); ?> data-page="technology-robotics">

<?php wp_body_open(); ?>

<a href="#main" class="skip-link">Skip to main content</a>

<!-- PAGE PROGRESS -->
<div class="page-progress" aria-hidden="true">
    <div class="page-progress__bar"></div>
</div>

<!-- HEADER -->
<header class="site-header">
    <div class="site-header__inner container-fluid">

        <a href="<?php echo esc_url($pages['home']); ?>" class="site-header__brand" aria-label="Green Wardrobe Home">
            <img
                class="site-header__logo"
                src="<?php echo esc_url($img . '/logo.png'); ?>"
                alt="Green Wardrobe"
                width="76"
                height="76"
                loading="eager"
            >
        </a>

        <button
            type="button"
            class="hamburger"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
            aria-controls="site-menu"
        >
            <span class="hamburger__line"></span>
            <span class="hamburger__line"></span>
            <span class="hamburger__line"></span>
        </button>

    </div>
</header>

<!-- NAVIGATION -->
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

    <!-- HERO -->
    <section class="page-hero">

        <div class="page-container">

            <div class="hero__bg" aria-hidden="true">

                <div class="hero__glow"></div>

                <div class="hero__blocks js-hero-blocks">
                    <div class="hero__blocks-track js-hero-blocks-track"></div>
                </div>

                <div class="hero__spotlight js-hero-spotlight"></div>

                <div class="hero__dust js-hero-dust"></div>

            </div>

            <div class="row align-items-center g-5">

                <div class="col-lg-12">

                    <nav aria-label="Breadcrumb">
                        <ol class="breadcrumb">

                            <li>
                                <a href="<?php echo esc_url($pages['home']); ?>">Home</a>
                            </li>

                            <li class="breadcrumb__sep" aria-hidden="true">/</li>

                            <li>
                                <a href="<?php echo esc_url($pages['technology']); ?>">Technology</a>
                            </li>

                            <li class="breadcrumb__sep" aria-hidden="true">/</li>

                            <li aria-current="page">Robotics</li>

                        </ol>
                    </nav>

                    <p class="page-hero__eyebrow">STEPS 02 &amp; 07 · AUTOMATED MACHINES</p>

                    <h1 class="page-hero__title">ROBOTICS</h1>

                    <p class="page-hero__lead">
                        Robotic measurement and automated cutting and stitching bring precision to every garment, bridging digital body profiles and finished bespoke tailoring.
                    </p>

                    <div class="page-hero__actions">

                        <a href="#robotics-stages" class="btn-cta btn-cta--solid">
                            <span>Inspect Cut &amp; Stitch Stages</span>
                            <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                        </a>

                        <a href="<?php echo esc_url($pages['experience']); ?>" class="page-hero__link">
                            <span>View 8-Step Experience</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- STAGE 1: AUTOMATED CUTTING -->
    <section class="page-section page-section--deep" id="robotics-stages">

        <div class="page-container">

            <div class="split">

                <div class="split__media" data-reveal="clip">

                    <img
                        src="<?php echo esc_url($img . '/auto-cutting.png'); ?>"
                        alt="Automated precision fabric cutting"
                        data-parallax="0.08"
                    >

                </div>

                <div data-reveal="up">

                    <div class="sec-head mb-4">

                        <p class="sec-head__eyebrow">STEP 07A · CUT</p>

                        <h2 class="sec-head__title" data-reveal="lines">
                            AUTOMATED FABRIC CUTTING.
                        </h2>

                    </div>

                    <ul class="check-list">

                        <li>
                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                            <span>Translates structured measurement data from Steps 01–02 into individual pattern contours.</span>
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                            <span>Precision cutting reduces fabric off-cut waste compared to manual block grading.</span>
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </section>

    <!-- STAGE 2: AUTOMATED STITCHING -->
    <section class="page-section">

        <div class="page-container">

            <div class="split split--reverse">

                <div class="split__media" data-reveal="clip">

                    <img
                        src="<?php echo esc_url($img . '/auto-stitching.png'); ?>"
                        alt="Robotics-assisted embroidery and stitching"
                        data-parallax="0.08"
                    >

                </div>

                <div data-reveal="up">

                    <div class="sec-head mb-4">

                        <p class="sec-head__eyebrow">STEP 07B · STITCH</p>

                        <h2 class="sec-head__title" data-reveal="lines">
                            PRECISE STITCHING THROUGH ML.
                        </h2>

                    </div>

                    <ul class="check-list">

                        <li>
                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                            <span>Robotics-assisted stitching and embroidery align seam paths with pattern geometry.</span>
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                            <span>Combines automated repeatability with tailored construction standards for Western and Traditional garments.</span>
                        </li>

                    </ul>

                </div>

            </div>

            <div class="supply-note mt-5" data-reveal="up">

                <strong>Technical Confirmation Notice:</strong>
                [SUPPLY — Confirmed robotics hardware vendor, machine model numbers, cutting head type and measured production tolerances must be supplied and verified before publication.]

            </div>

        </div>

    </section>

    <!-- RELATED TECHNOLOGIES & CTA -->
    <section class="page-section page-section--deep">

        <div class="page-container">

            <div class="related mb-5" data-reveal="up">

                <a href="<?php echo esc_url($pages['3d']); ?>" class="related__card">

                    <i class="fa-solid fa-cube related__card-icon" aria-hidden="true"></i>

                    <span class="related__card-title">3D Screening</span>

                    <p class="related__card-desc">
                        Digital body capture and anatomical measurement extraction.
                    </p>

                    <span class="related__card-arrow">
                        Explore 3D
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </span>

                </a>

                <a href="<?php echo esc_url($pages['ml']); ?>" class="related__card">

                    <i class="fa-solid fa-diagram-project related__card-icon" aria-hidden="true"></i>

                    <span class="related__card-title">Machine Learning</span>

                    <p class="related__card-desc">
                        Pattern analysis supporting fabric, fit and assembly alignment.
                    </p>

                    <span class="related__card-arrow">
                        Explore ML
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </span>

                </a>

                <a href="<?php echo esc_url($pages['final_looks']); ?>" class="related__card">

                    <i class="fa-solid fa-vest related__card-icon" aria-hidden="true"></i>

                    <span class="related__card-title">Final Looks</span>

                    <p class="related__card-desc">
                        See illustrative results across Western formal and Traditional Indian ensembles.
                    </p>

                    <span class="related__card-arrow">
                        View Looks
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </span>

                </a>

            </div>

            <!-- CTA -->
            <div class="cta-band" data-reveal="scale">

                <div class="cta-band__inner">

                    <h2 class="cta-band__title">
                        PRECISION CRAFT FROM DIGITAL PROFILE TO FINAL STITCH.
                    </h2>

                    <p class="cta-band__text">
                        Experience the full 8-step tailoring journey designed around your measurements.
                    </p>

                    <a href="<?php echo esc_url($pages['contact']); ?>" class="btn-cta btn-cta--solid">

                        <span>Book Your GW Experience</span>

                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>

                    </a>

                </div>

            </div>

        </div>

    </section>

</main>

<!-- FOOTER -->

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

<!-- SCROLL TO TOP -->
<button type="button" class="scroll-top js-scroll-top" aria-label="Back to top">

    <svg class="scroll-top__ring" viewBox="0 0 48 48" aria-hidden="true">
        <circle class="scroll-top__track" cx="24" cy="24" r="22"/>
        <circle class="scroll-top__progress" cx="24" cy="24" r="22"/>
    </svg>

    <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>

</button>

<!-- PAGE CURTAIN -->
<div class="page-curtain" aria-hidden="true">

    <img
        src="<?php echo esc_url($img . '/logo.png'); ?>"
        alt="Green Wardrobe"
        class="page-curtain__logo"
    >

</div>

<!-- EXTERNAL JS LIBRARIES -->
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

<script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<script defer src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>

<!-- THEME JAVASCRIPT -->
<?php
$scripts = [
    'utils.js',
    'smooth-scroll.js',
    'page-transition.js',
    'menu.js',
    'hero.js',
    'hero-blocks.js',
    'page.js',
    'page-tech-detail.js',
    'scroll-top.js',
    'restore.js',
    'main.js'
];

foreach ($scripts as $script) :
?>

<script
    defer
    src="<?php echo esc_url($js . '/' . $script); ?>?ver=<?php echo esc_attr($version); ?>"
></script>

<?php endforeach; ?>

<?php wp_footer(); ?>

</body>
</html>
