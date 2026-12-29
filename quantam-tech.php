
<?php
/**
 * Template Name: Technology - Quantum Physics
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

    <meta name="description" content="Scientific overview of Quantum Physics principles — quantisation, superposition, entanglement and quantum information — with Green Wardrobe implementation status.">

    <link rel="canonical" href="<?php echo esc_url(get_permalink()); ?>">

    <meta property="og:title" content="Quantum Physics — Green Wardrobe">
    <meta property="og:description" content="Exploring the fundamental principles of quantum physics and emerging computational science.">
    <meta property="og:image" content="<?php echo esc_url($img . '/scanner-booth.png'); ?>">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#032F22">

    <link rel="icon" type="image/png" href="<?php echo esc_url($img . '/logo.png'); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,400;1,500;1,600&family=Raleway:wght@200;300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo esc_url($css . '/style.css'); ?>?ver=<?php echo esc_attr($version); ?>">

    <noscript>
        <link rel="stylesheet" href="<?php echo esc_url($css . '/noscript.css'); ?>">
    </noscript>

    <script src="<?php echo esc_url($js . '/boot.js'); ?>"></script>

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
                'name' => 'Quantum Physics',
                'item' => get_permalink()
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    ?>
    </script>

    <?php wp_head(); ?>
</head>

<body <?php body_class('technology-quantum-physics-page'); ?> data-page="technology-quantum-physics">
<?php wp_body_open(); ?>

<a href="#main" class="skip-link">Skip to main content</a>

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

        <button type="button" class="hamburger" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="site-menu">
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
                            <li><a href="<?php echo esc_url($pages['home']); ?>">Home</a></li>
                            <li class="breadcrumb__sep" aria-hidden="true">/</li>
                            <li><a href="<?php echo esc_url($pages['technology']); ?>">Technology</a></li>
                            <li class="breadcrumb__sep" aria-hidden="true">/</li>
                            <li aria-current="page">Quantum Physics</li>
                        </ol>
                    </nav>

                    <p class="page-hero__eyebrow">ADVANCED SCIENTIFIC EXPLORATION</p>

                    <h1 class="page-hero__title">QUANTUM PHYSICS</h1>

                    <p class="page-hero__subhead">EXPLORING THE SCIENCE THAT DEFINES THE QUANTUM WORLD.</p>

                    <p class="page-hero__lead">
                        Quantum physics studies the fundamental behaviour of matter and energy at atomic and subatomic scales. Its principles form the scientific foundation of quantum information science and emerging quantum computing technologies.
                    </p>

                    <div class="supply-note mb-4">
                        <strong>Content Status:</strong> Scientific overview. Green Wardrobe-specific quantum implementation requires technical confirmation.
                    </div>

                    <div class="page-hero__actions">

                        <a href="#quantum-principles" class="btn-cta btn-cta--solid">
                            <span>Explore Quantum Principles</span>
                            <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                        </a>

                        <a href="<?php echo esc_url($pages['technology']); ?>" class="page-hero__link">
                            <span>Back to Technology Hub</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>

                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- SECTION 02: INTRODUCTION -->
    <section class="page-section page-section--deep">
        <div class="page-container">

            <div class="row g-5 align-items-center">

                <div class="col-lg-6" data-reveal="up">
                    <div class="sec-head mb-0">
                        <p class="sec-head__eyebrow">BEYOND CLASSICAL PHYSICS</p>
                        <h2 class="sec-head__title" data-reveal="lines">UNDERSTANDING THE QUANTUM WORLD.</h2>
                    </div>
                </div>

                <div class="col-lg-6" data-reveal="up">

                    <p class="page-hero__lead">
                        Classical physics describes many familiar physical phenomena at everyday scales. However, at atomic and subatomic scales, matter and energy exhibit behaviours that require a different mathematical and conceptual framework.
                    </p>

                    <p class="page-hero__lead">
                        Quantum physics provides this framework. It introduces principles such as quantisation, superposition, uncertainty and entanglement, which help explain the behaviour of microscopic systems.
                    </p>

                    <p class="page-hero__lead mb-0">
                        These principles have also contributed to the development of modern technologies, including semiconductors, lasers and quantum information systems.
                    </p>

                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 03: QUANTUM PRINCIPLES -->
    <section class="page-section" id="quantum-principles">
        <div class="page-container">

            <div class="sec-head" data-reveal="up">
                <p class="sec-head__eyebrow">THE SCIENCE OF QUANTUM MECHANICS</p>
                <h2 class="sec-head__title" data-reveal="lines">FOUR PRINCIPLES THAT DEFINE THE QUANTUM WORLD.</h2>
            </div>

            <div class="row g-4" data-reveal="up" data-stagger="0.08">

                <div class="col-md-6">
                    <article class="card-feature">
                        <div class="card-feature__icon" aria-hidden="true"><i class="fa-solid fa-atom"></i></div>
                        <h3 class="card-feature__title">01. Quantisation</h3>
                        <p class="card-feature__text">Certain physical properties, such as energy in specific quantum systems, can take discrete values rather than varying continuously.</p>
                    </article>
                </div>

                <div class="col-md-6">
                    <article class="card-feature">
                        <div class="card-feature__icon" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></div>
                        <h3 class="card-feature__title">02. Superposition</h3>
                        <p class="card-feature__text">A quantum system can exist in a mathematical combination of multiple possible states until a measurement is made.</p>
                    </article>
                </div>

                <div class="col-md-6">
                    <article class="card-feature">
                        <div class="card-feature__icon" aria-hidden="true"><i class="fa-solid fa-link"></i></div>
                        <h3 class="card-feature__title">03. Quantum Entanglement</h3>
                        <p class="card-feature__text">Two or more quantum systems can share correlated states that cannot be fully described independently, even when separated spatially.</p>
                    </article>
                </div>

                <div class="col-md-6">
                    <article class="card-feature">
                        <div class="card-feature__icon" aria-hidden="true"><i class="fa-solid fa-wave-square"></i></div>
                        <h3 class="card-feature__title">04. Uncertainty Principle</h3>
                        <p class="card-feature__text">Certain pairs of physical properties, such as position and momentum, cannot simultaneously have arbitrarily precise values.</p>
                    </article>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION 04 & 05: QUANTUM INFORMATION -->
    <section class="page-section page-section--deep">
        <div class="page-container">

            <div class="sec-head" data-reveal="up">
                <p class="sec-head__eyebrow">FROM PHYSICS TO COMPUTATION</p>
                <h2 class="sec-head__title" data-reveal="lines">THE SCIENCE BEHIND QUANTUM INFORMATION.</h2>
                <p class="sec-head__lead">Quantum information science studies how information can be represented, manipulated and processed using quantum mechanical systems.</p>
            </div>

            <div class="pipeline mb-5" data-reveal="up" data-stagger="0.06">

                <div class="pipeline-step is-active">
                    <span class="pipeline-step__num">01</span>
                    <h3 class="pipeline-step__title">Qubits</h3>
                    <p class="pipeline-step__text">The fundamental units of quantum information, represented through quantum states.</p>
                </div>

                <div class="pipeline-step">
                    <span class="pipeline-step__num">02</span>
                    <h3 class="pipeline-step__title">Quantum Gates</h3>
                    <p class="pipeline-step__text">Operations that manipulate quantum states.</p>
                </div>

                <div class="pipeline-step">
                    <span class="pipeline-step__num">03</span>
                    <h3 class="pipeline-step__title">Quantum Circuits</h3>
                    <p class="pipeline-step__text">Arrangements of quantum operations designed to perform computational tasks.</p>
                </div>

                <div class="pipeline-step">
                    <span class="pipeline-step__num">04</span>
                    <h3 class="pipeline-step__title">Quantum Measurement</h3>
                    <p class="pipeline-step__text">The process of extracting classical information from a quantum system.</p>
                </div>

            </div>

            <div class="row g-5 mt-3">

                <div class="col-lg-6" data-reveal="up">
                    <div class="sec-head mb-3">
                        <p class="sec-head__eyebrow">EMERGING COMPUTATIONAL PARADIGMS</p>
                        <h2 class="sec-head__title" data-reveal="lines">A DIFFERENT APPROACH TO COMPUTATION.</h2>
                    </div>

                    <p class="page-hero__lead">
                        Quantum computing uses quantum mechanical principles to process information. Unlike conventional binary computing, which operates on classical bits, quantum computers use quantum bits or qubits.
                    </p>

                    <p class="page-hero__lead mb-0">
                        Certain quantum algorithms may offer advantages for specific classes of computational problems. However, quantum computers are not universally faster or better than classical computers. Their advantages depend on the problem, algorithm and hardware implementation.
                    </p>
                </div>

                <div class="col-lg-6" data-reveal="up">
                    <div class="sec-head mb-3">
                        <p class="sec-head__eyebrow">POTENTIAL TECHNOLOGICAL APPLICATIONS</p>
                        <h2 class="sec-head__title" data-reveal="lines">RESEARCH DOMAINS.</h2>
                    </div>

                    <ul class="check-list">
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Quantum simulation.</span></li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Quantum optimisation.</span></li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Quantum cryptography.</span></li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Quantum chemistry.</span></li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Quantum information processing.</span></li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION 07: FUTURE RESEARCH -->
    <section class="page-section">
        <div class="page-container">

            <div class="sec-head" data-reveal="up">
                <p class="sec-head__eyebrow">QUANTUM PHYSICS &amp; FUTURE RESEARCH</p>
                <h2 class="sec-head__title" data-reveal="lines">EXPLORING THE BOUNDARIES OF COMPUTATIONAL SCIENCE.</h2>
                <p class="sec-head__lead">
                    Quantum physics continues to influence research across materials science, information theory, computation and fundamental physics. Understanding these principles provides a foundation for exploring emerging computational technologies and their possible future applications.
                </p>
            </div>

            <div class="supply-note mb-5" data-reveal="up">
                <strong>Green Wardrobe relevance:</strong> [SUPPLY — A specific, technically validated explanation of how quantum physics or quantum computing relates to the Green Wardrobe platform must be provided before presenting it as an implemented capability.]
            </div>

            <!-- RELATED TECHNOLOGIES -->
            <div class="related mb-5" data-reveal="up">

                <a href="<?php echo esc_url($pages['ai']); ?>" class="related__card">
                    <i class="fa-solid fa-wand-magic-sparkles related__card-icon" aria-hidden="true"></i>
                    <span class="related__card-title">Artificial Intelligence</span>
                    <p class="related__card-desc">Visual interpretation and intelligent styling decision support.</p>
                    <span class="related__card-arrow">Explore AI <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>

                <a href="<?php echo esc_url($pages['ml']); ?>" class="related__card">
                    <i class="fa-solid fa-diagram-project related__card-icon" aria-hidden="true"></i>
                    <span class="related__card-title">Machine Learning</span>
                    <p class="related__card-desc">Data-driven pattern analysis and predictive modelling.</p>
                    <span class="related__card-arrow">Explore ML <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>

                <a href="<?php echo esc_url($pages['technology']); ?>" class="related__card">
                    <i class="fa-solid fa-network-wired related__card-icon" aria-hidden="true"></i>
                    <span class="related__card-title">Technology Ecosystem</span>
                    <p class="related__card-desc">Return to the complete Green Wardrobe technology overview.</p>
                    <span class="related__card-arrow">Explore Hub <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>

            </div>

            <!-- CTA -->
            <div class="cta-band" data-reveal="scale">
                <div class="cta-band__inner">
                    <h2 class="cta-band__title">SCIENCE EXPANDS THE POSSIBILITIES OF TECHNOLOGY.</h2>
                    <p class="cta-band__text">Explore the fundamental principles and emerging computational concepts shaping the future of science and engineering.</p>

                    <a href="<?php echo esc_url($pages['technology']); ?>" class="btn-cta btn-cta--solid">
                        <span>Explore the Technology Ecosystem</span>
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
    <img src="<?php echo esc_url($img . '/logo.png'); ?>" alt="Green Wardrobe" class="page-curtain__logo">
</div>

<!-- EXTERNAL JS LIBRARIES -->
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>

<!-- THEME JS FILES -->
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
    <script defer src="<?php echo esc_url($js . '/' . $script); ?>?ver=<?php echo esc_attr($version); ?>"></script>
<?php endforeach; ?>

<?php wp_footer(); ?>

</body>
</html>
