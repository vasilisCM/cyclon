<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Thinktank
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-site-verification" content="7FRscCzuTUFxryi6Fud8MB_quFWccedqsh__dqYpv50" />
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <link rel="icon" type="image/x-icon" href="/wp-content/uploads/2025/06/favicon-cyclon.svg">

    <?php wp_head(); ?>

    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag("consent", "default", {
            ad_storage: "denied",
            ad_user_data: "denied",
            ad_personalization: "denied",
            analytics_storage: "denied",
            functionality_storage: "denied",
            personalization_storage: "denied",
            security_storage: "granted",
            wait_for_update: 2000,
        });
        gtag("set", "ads_data_redaction", true);
        gtag("set", "url_passthrough", true);
    </script>

    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-P5QXF2B3');
    </script>
    <!-- End Google Tag Manager -->

</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P5QXF2B3"
            height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->


    <div id="page" class="site">

        <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'cyclon'); ?></a>

        <header id="masthead" class="site-header cyclon__Header">
            <div class="container">
                <div class="row relative">

                    <div class="col-lg-2 col-md-2 col-sm-3 col-6">
                        <a href="<?php echo home_url('/'); ?>" class="logoLink">
                            <img src="/wp-content/uploads/2025/06/logo.svg" class="img-responsive cyclon__logo" />
                        </a>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-6 col-6 headerRight">
                        <div class="header-language-search">
                            <div class="header-search">
                                <form role="search" method="get" class="search-form" action="<?php echo home_url('/'); ?>">
                                    <label>
                                        <span>Search for:</span>
                                        <input type="search" class="search-field" placeholder="<?php echo __('Search…', 'cyclon'); ?>" value="" name="s" title="Search for:" />
                                    </label>
                                    <input type="submit" class="search-submit" value="Search" />
                                </form>
                            </div>
                            <div class="header-language-switcher">
                                <?php do_action('wpml_add_language_selector'); ?>
                            </div>
                        </div>
                        <?php get_template_part('template-parts/header/primary-nav-tpl'); ?>
                    </div>

                </div>
            </div>
        </header>

        <!-- Mega Menu  -->
        <?php include 'template-parts/header/mega-menu.php'; ?>
        <!-- <div class="mega-menu__overlay"></div> -->

        <!-- Legacy Categories Tray  -->
        <?php include 'template-parts/header/legacy-categories-tray.php'; ?>



        <!-- #masthead -->
        <?php if (is_front_page()): ?>
            <?php
            // Get the front page ID
            $front_page_id = get_option('page_on_front') ? get_option('page_on_front') : get_queried_object_id();
            // Get the featured image URL
            $featured_image_url = get_the_post_thumbnail_url($front_page_id, 'full');
            // Fallback to default image if no featured image is set
            $background_image = $featured_image_url ? $featured_image_url : '/wp-content/uploads/2025/12/home-hero.jpg';

            // Get ACF carousel repeater
            $carousel_items = get_field('home_hero_carousel', $front_page_id);

            // Build slides array - first slide is current hardcoded content
            $slides = array();

            // Fetch first slide fields from ACF group field 'home_hero'
            $home_hero_fields = get_field('home_hero', $front_page_id);

            $first_slide_image = $home_hero_fields['image'];
            $first_slide_heading = $home_hero_fields['heading'];
            $first_slide_subheading = $home_hero_fields['subheading'];
            $first_slide_label = $home_hero_fields['label'];
            $first_slide_link = $home_hero_fields['link'];
            $first_slide_image_mobile = $home_hero_fields['image_mobile'];


            $slides[] = array(
                'image' => $first_slide_image,
                'heading' => $first_slide_heading,
                'subheading' => $first_slide_subheading,
                'label' => $first_slide_label,
                'link' => $first_slide_link,
                'image_mobile' => $first_slide_image_mobile
            );

            // Add ACF repeater slides if they exist
            if ($carousel_items && is_array($carousel_items)) {
                foreach ($carousel_items as $item) {
                    if (!empty($item['image'])) {
                        $slides[] = array(
                            'image' => $item['image'],
                            'heading' => $item['heading'] ?? '',
                            'subheading' => $item['subheading'] ?? '',
                            'label' => $item['label'] ?? '',
                            'link' => $item['link'] ?? '/',
                            'image_mobile' => $item['image_mobile'] ?? ''
                        );
                    }
                }
            }

            $is_carousel = count($slides) > 1;
            ?>

            <?php if ($is_carousel): ?>
                <section class="taxHeader hero-home carousel-hero">
                    <div class="carousel-hero__container">
                        <?php foreach ($slides as $index => $slide): ?>
                            <div class="carousel-hero__slide" style="background-image: url(<?php echo esc_url($slide['image']); ?>);">
                                <div class="hidden-desktop hero-home__img-mobile-container">
                                    <img src="<?php echo esc_url($slide['image_mobile']); ?>" alt="">
                                </div>
                                <div class="container">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                            <div class="taxHeader__Content">
                                                <div class="taxHeader__Content__Inner">
                                                    <div class="hero-home__text-container">
                                                        <?php if (!empty($slide['heading'])): ?>
                                                            <h1 class="hero-home__heading"><?php echo $slide['heading']; ?></h1>
                                                        <?php endif; ?>
                                                        <?php if (!empty($slide['subheading'])): ?>
                                                            <div class="hero-home__subheading accent"><?php echo $slide['subheading']; ?></div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($slide['label']) && !empty($slide['link'])): ?>
                                                            <a class="mButton mButton--trans uppercase hero-home__button" href="<?php echo esc_url($slide['link']); ?>"><?php echo esc_html($slide['label']); ?></a>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="taxHeader__Buttons d-none d-sm-flex d-md-flex d-lg-flex d-xl-flex">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="carousel__bottom">
                        <button class="carousel-hero__button carousel-hero__button--previous" aria-label="Previous slide"></button>
                        <div class="carousel-hero__dots"></div>
                        <button class="carousel-hero__button carousel-hero__button--next" aria-label="Next slide"></button>
                    </div>
                </section>
            <?php else: ?>
                <section class="taxHeader hero-home" style="background-image: url(<?php echo esc_url($first_slide_image); ?>);">
                    <div class="hidden-desktop hero-home__img-mobile-container">
                        <img src="<?php echo esc_url($first_slide_image_mobile); ?>" alt="">
                    </div>
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <div class="taxHeader__Content">
                                    <div class="taxHeader__Content__Inner">
                                        <div class="hero-home__text-container">
                                            <h1 class="hero-home__heading">
                                                <?php echo $first_slide_heading; ?> </h1>
                                            <div class="hero-home__subheading accent">
                                                <?php echo $first_slide_subheading; ?>
                                            </div>
                                            <?php if (!empty($first_slide_label) && !empty($first_slide_link)): ?>
                                                <a class="mButton mButton--trans uppercase hero-home__button" href="<?php echo esc_url($first_slide_link); ?>"><?php echo esc_html($first_slide_label); ?></a>
                                            <?php endif; ?>
                                        </div>
                                        <div class="taxHeader__Buttons d-none d-sm-flex d-md-flex d-lg-flex d-xl-flex">

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
        <?php
        elseif (is_tax()): ?>
            <div class="taxHeader taxHeader2 product-cat"
                style="background-image: url(/wp-content/uploads/2022/06/product-tax-header-img.jpg);">
                <?php
                $term = get_queried_object();
                $tax_right_image = get_field('right_image', $term);
                $tax_landing_page_id = null;
                if (is_tax('cyclon_new_product_cat')) {
                    $term_for_landing = $term;
                    if (!empty($term->parent)) {
                        $parent_term = get_term((int) $term->parent, 'cyclon_new_product_cat');
                        if ($parent_term && !is_wp_error($parent_term)) {
                            $term_for_landing = $parent_term;
                        }
                    }
                    $landing_page = get_field('landing_page', $term_for_landing);
                    if ($landing_page) {
                        $tax_landing_page_id = url_to_postid($landing_page);
                    }
                }
                ?>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                            <div class="taxHeader__Content" style="justify-content: flex-start;">
                                <div class="taxHeader__Content__Inner">
                                    <h1><?php echo $term->name; ?></h1>

                                    <?php if ($tax_landing_page_id && get_field('product_category_landing__hero_text', $tax_landing_page_id)): ?>
                                        <div class="text-ml accent hero-new-category-landing__subheading">
                                            <?php echo get_field('product_category_landing__hero_text', $tax_landing_page_id); ?>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                            <div class="headerImage_Wrapper" style="max-width: 100%;">
                                <?php if (is_tax('cyclon_new_product_cat') && $tax_landing_page_id): ?>
                                    <?php
                                    $header_image = get_field('product_category_landing__right_image', $tax_landing_page_id);
                                    if ($header_image):
                                    ?>
                                        <img src="<?php echo $header_image; ?>" class="img-fluid" />
                                    <?php endif; ?>
                                <?php else: ?>
                                    <img src="<?php echo $tax_right_image; ?>" class="img-fluid" />
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif (is_category()):
            $termID = get_queried_object_id();
            $termObj = get_term_by('term_id', $termID, 'category');

        ?>
            <div class="taxHeader"
                style="background:url('https://cyclon-lpc.com/wp-content/uploads/2022/04/Group-17277.png') center no-repeat;">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="taxHeader__Content">
                                <div class="taxHeader__Content__Inner">
                                    <div class="taxHeader_Header_Wrapper__Inner">
                                        <h1>
                                            <?php echo $termObj->name; ?>
                                        </h1>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif (is_page_template('page-templates/booking.php')): ?>

            <div class="taxHeader taxHeader2 booking-hero"
                style="background: #042a5d; background-image:url(<?php echo get_field('header_image'); ?>)">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
                            <div class="taxHeader__Content" style="justify-content: flex-start;">
                                <div class="taxHeader__Content__Inner">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <h1><?php echo get_field('hero_heading__booking'); ?></h1>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif (is_page() && !is_page('quality') && !is_page('tribo-act') && !is_page('technology') && !is_page_template('page-templates/cyclon-plain.php') && !is_page_template('page-templates/cyclon-thank-you.php') && !is_page_template('page-templates/booking.php')):
            $term = get_queried_object();
            $headerImage = get_field('header_image');
        ?>
            <?php
            // Use fallback image if no header image is set
            $headerImageUrl = $headerImage ?: get_site_url() . '/wp-content/uploads/2025/12/cat-landing-hero-bg.jpg';
            ?>
            <div class="taxHeader" style="background:url('<?php echo esc_url($headerImageUrl); ?>') center no-repeat;">
                <?php if (is_page('brand') || is_page('contact')): ?>
                    <h1 class="brandHero__heading white-text">
                        <?php echo get_field('hero_text'); ?>
                    </h1>
                <?php endif; ?>
                <div class="container" <?php if (is_page('contact')): ?> style="display:none;" <?php endif; ?>>
                    <?php if (is_page_template('page-templates/cyclon-new-category-landing-tpl.php')): ?>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <div class="taxHeader__Content">
                                    <div class="taxHeader__Content__Inner">
                                        <?php if (get_field('header_image_title')): ?>
                                            <div class="taxHeader_Header_Wrapper__Inner">
                                                <?php if (!is_page('brand') && !is_page('contact')): ?>
                                                    <h1>
                                                        <?php echo get_field('header_image_title'); ?>

                                                    </h1>


                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="taxHeader_Header_Wrapper__Inner">
                                                <?php if (!is_page('brand')  && !is_page('contact')): ?>
                                                    <div>
                                                        <h1 class="hero-new-category-landing__heading">
                                                            <?php echo get_the_title(); ?>

                                                        </h1>
                                                        <?php if (get_field('product_category_landing__hero_text')): ?>
                                                            <div class="text-ml accent hero-new-category-landing__subheading">
                                                                <?php echo get_field('product_category_landing__hero_text'); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="taxHeader__Buttons d-none d-sm-flex d-md-flex d-lg-flex d-xl-flex">
                                            <?php if (get_field('header_button_1_image', $term)): ?>
                                                <a href="<?php echo get_field('header_button_1_link', $term); ?>">
                                                    <img src="<?php echo get_field('header_button_1_image'); ?>"
                                                        class="img-responsive" />
                                                </a>
                                            <?php endif; ?>

                                            <?php if (get_field('header_button_2_image', $term)): ?>
                                                <a href="<?php echo get_field('header_button_2_link', $term); ?>">
                                                    <img src="<?php echo get_field('header_button_2_image'); ?>"
                                                        class="img-responsive" />
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <div class="taxHeader__Content">
                                    <div class="taxHeader__Content__Inner">

                                        <img src="<?php echo get_field('product_category_landing__right_image'); ?>" class="" />

                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <div class="taxHeader__Content">
                                    <div class="taxHeader__Content__Inner">
                                        <?php if (get_field('header_image_title')): ?>
                                            <div class="taxHeader_Header_Wrapper__Inner">
                                                <?php if (!is_page('brand') && !is_page('contact')): ?>
                                                    <h1>
                                                        <?php echo get_field('header_image_title'); ?>

                                                    </h1>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="taxHeader_Header_Wrapper__Inner">
                                                <?php if (!is_page('brand')  && !is_page('contact')): ?>
                                                    <h1>
                                                        <?php echo get_the_title(); ?>

                                                    </h1>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="taxHeader__Buttons d-none d-sm-flex d-md-flex d-lg-flex d-xl-flex">
                                            <?php if (get_field('header_button_1_image', $term)): ?>
                                                <a href="<?php echo get_field('header_button_1_link', $term); ?>">
                                                    <img src="<?php echo get_field('header_button_1_image'); ?>"
                                                        class="img-responsive" />
                                                </a>
                                            <?php endif; ?>

                                            <?php if (get_field('header_button_2_image', $term)): ?>
                                                <a href="<?php echo get_field('header_button_2_link', $term); ?>">
                                                    <img src="<?php echo get_field('header_button_2_image'); ?>"
                                                        class="img-responsive" />
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php if (!is_page('brand') && !is_page('contact')): ?>
                <div class="mobileTaxHeaderTitle">
                    <?php $id = get_queried_object_id(); ?>
                    <?php echo get_the_title(); ?>
                </div>
            <?php endif; ?>
            <div class="taxHeader__Buttons d-flex d-sm-none d-md-none d-lg-none d-xl-none align-items-center justify-content-center"
                style="margin-top: -31px;">
                <?php if (get_field('header_button_1_image', $term)): ?>
                    <a href="<?php echo get_field('header_button_1_link', $term); ?>">
                        <img src="<?php echo get_field('header_button_1_image'); ?>"
                            class="img-responsive d-none" />
                    </a>
                <?php endif; ?>

                <?php if (get_field('header_button_2_image', $term)): ?>
                    <a href="<?php echo get_field('header_button_2_link', $term); ?>">
                        <img src="/wp-content/uploads/2022/06/Group-17233.png"
                            class="img-responsive" />
                    </a>
                <?php endif; ?>
            </div>
        <?php
        elseif (is_page('quality') || is_page('tribo-act') || is_page('technology') || is_page_template('page-templates/cyclon-plain.php')): ?>
            <div class="taxHeader taxHeader2"
                style="background: #042a5d; background-image:url(<?php echo get_field('header_image'); ?>)">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
                            <div class="headerImage_Wrapper triboAct__HeaderImage">
                                <img src="<?php echo get_field('circle_image'); ?>" class="img-responsive" />
                            </div>
                        </div>
                        <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
                            <div class="taxHeader__Content" style="justify-content: flex-start;">
                                <div class="taxHeader__Content__Inner">
                                    <?php if (get_field('header_image_title')): ?>
                                        <h1>
                                            <?php echo get_field('header_image_title'); ?>
                                        </h1>
                                    <?php else: ?>
                                        <h1>
                                            <?php echo get_the_title(); ?>
                                        </h1>
                                        <?php if (!is_page_template('page-templates/cyclon-plain.php')): ?>
                                            <div>
                                                <?php the_content(); ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <div class="taxHeader__Buttons">
                                        <?php if (get_field('header_button_1_image', $term)): ?>
                                            <a href="<?php echo get_field('header_button_1_link', $term); ?>">
                                                <img src="<?php echo get_field('header_button_1_image'); ?>"
                                                    class="img-responsive" />
                                            </a>
                                        <?php endif; ?>

                                        <?php if (get_field('header_button_2_image', $term)): ?>
                                            <a href="<?php echo get_field('header_button_2_link', $term); ?>">
                                                <img src="<?php echo get_field('header_button_2_image'); ?>"
                                                    class="img-responsive" />
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php endif; ?>