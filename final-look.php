<?php
/**
 * Template Name: Final Looks — Green Wardrobe
 * Description: Green Wardrobe final looks gallery page.
 */

defined('ABSPATH') || exit;

$theme_uri = get_stylesheet_directory_uri();
$assets    = $theme_uri . '/assets';
$img       = $assets . '/img';
$css       = $assets . '/css';
$js        = $assets . '/js';
$version   = wp_get_theme()->get('Version');

$pages = [
    'home'                => home_url('/'),
    'experience'          => home_url('/experience/'),
    'technology'          => home_url('/technology/'),
    'ai-styling'           => home_url('/ai-styling/'),
    'final-looks'          => home_url('/final-looks/'),
    'contact'              => home_url('/contact/'),
    'technology-3d'        => home_url('/technology-3d-screening/'),
    'technology-ai'        => home_url('/technology-ai/'),
    'technology-ml'        => home_url('/technology-ml/'),
    'technology-robotics'  => home_url('/technology-robotics/'),
    'technology-quantum'   => home_url('/technology-quantum-physics/'),
    'technology-recycling' => home_url('/technology-sustainable-recycling/'),
];

$current_url = get_permalink();

$breadcrumb_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => $pages['home'],
        ],
        [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => 'Final Looks',
            'item' => $current_url,
        ],
    ],
];
?>
<!doctype html>

<html <?php language_attributes(); ?> class="no-js">

  <head>

    <meta charset="<?php bloginfo('charset'); ?>" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title><?php echo esc_html(wp_get_document_title()); ?></title>

    <meta

      name="description"

      content="Explore illustrative bespoke Western formal and Traditional Indian looks combining robotics tailoring, AI styling and machine learning precision."

    />

    <link rel="canonical" href="<?php echo esc_url($pages['final-looks']); ?>" />

    <meta property="og:title" content="Final Looks — Green Wardrobe" />

    <meta

      property="og:description"

      content="Every occasion, your signature style — ultimate result of Robotics + AI + Machine Learning in bespoke tailoring."

    />

    <meta property="og:image" content="<?php echo esc_url($img . '/final-western.png'); ?>" />

    <meta property="og:type" content="website" />

    <meta name="twitter:card" content="summary_large_image" />

    <meta name="theme-color" content="#032F22" />

    <link rel="icon" type="image/png" href="<?php echo esc_url($img . '/logo.png'); ?>" />



    <link rel="preconnect" href="https://fonts.googleapis.com" />

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <link

      href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,400;1,500;1,600&family=Raleway:wght@200;300;400;500;600&display=swap"

      rel="stylesheet"

    />

    <link

      rel="stylesheet"

      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"

      crossorigin="anonymous"

      referrerpolicy="no-referrer"

    />

    <link

      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"

      rel="stylesheet"

      crossorigin="anonymous"

    />

    <link rel="stylesheet" href="<?php echo esc_url($css . '/style.css'); ?>?ver=<?php echo esc_attr($version); ?>" />

    <noscript>

      <link rel="stylesheet" href="<?php echo esc_url($css . '/noscript.css'); ?>" />

    </noscript>

    <script src="<?php echo esc_url($js . '/boot.js'); ?>"></script>

    <script type="application/ld+json">
        <?php
        echo wp_json_encode(
            $breadcrumb_schema,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );
        ?>
    </script>

      <?php wp_head(); ?>
</head>

  <body <?php body_class(); ?> data-page="final-looks">

    <?php wp_body_open(); ?>

    <a href="#main" class="skip-link">Skip to main content</a>



    <div class="page-progress" aria-hidden="true">

      <div class="page-progress__bar"></div>

    </div>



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

          />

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

                  <li aria-current="page">Final Looks</li>

                </ol>

              </nav>



              <p class="page-hero__eyebrow">FINAL RESULTS · ROBOTICS + AI + ML</p>

              <h1 class="page-hero__title">EVERY OCCASION. YOUR SIGNATURE STYLE.</h1>

              <p class="page-hero__lead">

                From Western formal tailoring to Traditional Indian ceremonial ensembles, every look brings together digital geometry, fabric selection and automated craftsmanship.

              </p>



              <div class="page-hero__actions">

                <a href="<?php echo esc_url($pages['contact']); ?>" class="btn-cta btn-cta--solid">

                  <span>Book Your GW Experience</span>

                  <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>

                </a>

                <a href="#looks-gallery" class="page-hero__link">

                  <span>Browse Concept Gallery</span>

                  <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>

                </a>

              </div>

            </div>



          </div>

        </div>

      </section>



      <!-- FILTERABLE LOOKS GALLERY -->

      <section class="page-section page-section--deep" id="looks-gallery">

        <div class="page-container">

          <div class="sec-head" data-reveal="up">

            <h2 class="sec-head__title" data-reveal="lines">ULTIMATE RESULT OF ROBOTICS + AI + MACHINE LEARNING.</h2>

            <p class="sec-head__lead">Select any presentation card to inspect details in the lightbox view.</p>

          </div>



         

        <?php
        $looks = array(
          array( 'look-13.webp', 'Bespoke Blazer Silhouette', '' ),
          array( 'look-14.webp', 'Precision Groomed Presentation', '' ),
          array( 'look-1.webp',  'Western Formal Finished Look', '' ),
          array( 'look-2.webp',  'Traditional Indian Bespoke Look', '' ),
          array( 'look-5.webp',  'Handcrafted Wool Texture', '' ),
          array( 'look-4.webp',  'Traditional Indian Look', '' ),
          array( 'look-7.webp',  'Traditional Indian Look', '' ),
          array( 'look-9.webp',  'Bespoke Styling Presentation', '' ),
          array( 'look-12.webp', 'Digital Scanner Precision', '' ),
          array( 'look-6.webp',  '3D Body Calibration', '' ),
        );
        ?>
        <div class="looks-grid">
          <?php foreach ( $looks as $look ) : ?>
            <article class="look-card">
            
                <div class="look-card__media">
                  <img src="<?php echo esc_url( $img . '/looks/' . $look[0] ); ?>" alt="<?php echo esc_attr( $look[1] ); ?>" class="look-card__img" loading="lazy" />
                </div>
            </article>
          <?php endforeach; ?>
        </div>

        </div>

      </section>



      <!-- FAQ -->

      <section class="page-section">

        <div class="page-container">

          <div class="sec-head" data-reveal="up">

            <p class="sec-head__eyebrow">FREQUENTLY ASKED</p>

            <h2 class="sec-head__title" data-reveal="lines">TAILORING &amp; PRESENTATION NOTES.</h2>

          </div>



          <div class="faq">

            <div class="faq__item">

              <button type="button" class="faq__btn" aria-expanded="false" aria-controls="faq-looks-1">

                <span>Are both Western formal and Traditional Indian ensembles supported?</span>

                <i class="fa-solid fa-plus" aria-hidden="true"></i>

              </button>

              <div class="faq__panel" id="faq-looks-1">

                <div class="faq__panel-inner">

                  <p class="faq__panel-content">

                    Yes. The Green Wardrobe styling and tailoring journey covers Western formal suits, blazers and trousers alongside Traditional Indian sherwani and ceremonial attire.

                  </p>

                </div>

              </div>

            </div>



            <div class="faq__item">

              <button type="button" class="faq__btn" aria-expanded="false" aria-controls="faq-looks-2">

                <span>Are the gallery photographs illustrative concept looks?</span>

                <i class="fa-solid fa-plus" aria-hidden="true"></i>

              </button>

              <div class="faq__panel" id="faq-looks-2">

                <div class="faq__panel-inner">

                  <p class="faq__panel-content">

                    Yes — the imagery shown on the site presents illustrative concept looks demonstrating how 3D scanning, AI styling and precision tailoring fit together.

                  </p>

                </div>

              </div>

            </div>



            <div class="faq__item">

              <button type="button" class="faq__btn" aria-expanded="false" aria-controls="faq-looks-3">

                <span>How does ReWardrobe apply when refreshing an existing wardrobe?</span>

                <i class="fa-solid fa-plus" aria-hidden="true"></i>

              </button>

              <div class="faq__panel" id="faq-looks-3">

                <div class="faq__panel-inner">

                  <p class="faq__panel-content">

                    Eligible pre-loved clothes can be returned through Sustainable Recycling — Return. Reward. Renew. — for up to 25% off eligible new purchases (terms apply).

                  </p>

                </div>

              </div>

            </div>

          </div>

        </div>

      </section>



      <!-- CTA BAND -->

      <section class="page-section page-section--deep">

        <div class="page-container">

          <div class="cta-band" data-reveal="scale">

            <div class="cta-band__inner">

              <h2 class="cta-band__title">DESIGNED AROUND YOU. NOT THE RACK.</h2>

              <p class="cta-band__text">Reserve your private consultation to create your signature Green Wardrobe look.</p>

              <a href="<?php echo esc_url($pages['contact']); ?>" class="btn-cta btn-cta--solid">

                <span>Book Your GW Experience</span>

                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>

              </a>

            </div>

          </div>

        </div>

      </section>

    </main>



    <!-- LIGHTBOX MODAL -->

    <div class="lightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-label="Final Look Preview">

      <div class="lightbox__dialog">

        <button type="button" class="lightbox__close" aria-label="Close look preview">

          <i class="fa-solid fa-xmark" aria-hidden="true"></i>

        </button>

        <div class="lightbox__img-wrap">

          <img src="<?php echo esc_url($img . '/final-western.png'); ?>" alt="" class="lightbox__img" />

        </div>

        <div class="lightbox__info">

          <div class="lightbox__controls">

            <button type="button" class="lightbox__prev" aria-label="Previous look">

              <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>

            </button>

            <button type="button" class="lightbox__next" aria-label="Next look">

              <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>

            </button>

          </div>

        </div>

      </div>

    </div>



    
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



    <button type="button" class="scroll-top js-scroll-top" aria-label="Back to top">

      <svg class="scroll-top__ring" viewBox="0 0 48 48" aria-hidden="true">

        <circle class="scroll-top__track" cx="24" cy="24" r="22" />

        <circle class="scroll-top__progress" cx="24" cy="24" r="22" />

      </svg>

      <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>

    </button>



    <div class="page-curtain" aria-hidden="true">

      <img src="<?php echo esc_url($img . '/logo.png'); ?>" alt="Green Wardrobe" class="page-curtain__logo" />

    </div>



    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <script defer src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>

    <script defer src="<?php echo esc_url($js . '/utils.js'); ?>"></script>

    <script defer src="<?php echo esc_url($js . '/smooth-scroll.js'); ?>"></script>

    <script defer src="<?php echo esc_url($js . '/page-transition.js'); ?>"></script>

    <script defer src="<?php echo esc_url($js . '/menu.js'); ?>"></script>

    <script defer src="<?php echo esc_url($js . '/hero.js'); ?>"></script>

    <script defer src="<?php echo esc_url($js . '/hero-blocks.js'); ?>"></script>

    <script defer src="<?php echo esc_url($js . '/page.js'); ?>"></script>

    <script defer src="<?php echo esc_url($js . '/page-final-looks.js'); ?>"></script>

    <script defer src="<?php echo esc_url($js . '/scroll-top.js'); ?>"></script>

    <script defer src="<?php echo esc_url($js . '/restore.js'); ?>"></script>

    <script defer src="<?php echo esc_url($js . '/main.js'); ?>"></script>

      <?php wp_footer(); ?>
</body>

</html>
