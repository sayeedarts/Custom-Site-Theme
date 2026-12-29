<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package SiteTheme
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>


    <!-- preloader start -->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!-- preloader start -->

    <!-- Backtotop start -->
    <div class="backtotop-wrap cursor-pointer">
        <svg class="backtotop-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>
    <!-- Backtotop end -->

    <!-- Offcanvas area start -->
    <div class="fix">
        <div class="offcanvas__area">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <?php if (has_custom_logo()) : ?>
								<?php the_custom_logo(); ?>
							<?php else : ?>
								<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/site-logo.svg'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" loading="lazy">
							<?php endif; ?>
                        </div>
                        <div class="offcanvas__close">
                            <button class="offcanvas-close-icon animation--flip">
                                <span class="offcanvas-m-lines">
                                    <span class="offcanvas-m-line line--1"></span><span
                                        class="offcanvas-m-line line--2"></span><span
                                        class="offcanvas-m-line line--3"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="mobile-menu fix mean-container">
						<div class="mean-bar">
							<?php
								wp_nav_menu(array(
									'theme_location' => 'menu-1',
									'menu_class'     => 'main-menu-list mean-nav',
									'container'      => false,
								));
							?>
						</div>
					</div>
                    
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas__overlay"></div>
    <div class="offcanvas__overlay-white"></div>
    <!-- Offcanvas area start -->




	<header>
        <div id="rr-header-sticky" class="rr-header__area rr-header rr-header-2">
            <div class="container-fluid gx-0">
                <div class="rr-header__wrapper p-relative z-index-1">

                 


                    <div class="rr-header__main">
                        <div class="rr-header__logo">
							<div class="logo">
								<?php if (has_custom_logo()) : ?>
									<?php the_custom_logo(); ?>
								<?php else : ?>
									<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/site-logo.svg'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" loading="lazy">
								<?php endif; ?>
							</div>
                        </div>

                        <div class="rr-header__menu__wrapper d-none d-lg-block">
                            <div class="main-menu">

							
								<?php
									wp_nav_menu(array(
										'theme_location' => 'menu-1',
										'menu_class'     => 'main-menu-list',
										'container'      => false,
									));
								?>
						
                                <!-- <nav id="mobile-menu" style="display: block;">
                                    <ul>
                                        <li class="active"><a href="javascript:void(0)">Home</a></li>
                                        <li class=""><a href="javascript:void(0)">Pages</a></li>
                                        <li class=""><a href="javascript:void(0)">Projects</a></li>
                                        <li class=""><a href="javascript:void(0)">Blog</a></li>
                                        <li><a href="contact.html">Contact</a></li>
                                    </ul>
                                </nav> -->
                            </div>
                        </div>

                        <div class="rr-header__menu-toggle">
                            <div class="rr-header__action d-flex align-items-center">
                               
                                <div class="header__hamburger">
                                    <p>Menu</p>
                                    <div class="sidebar__toggle">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>



<div id="smooth-wrapper">
	<div id="smooth-content">


	


	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'sitetheme'); ?></a>

