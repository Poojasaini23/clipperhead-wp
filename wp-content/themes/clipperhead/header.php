<!doctype html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <title><?php wp_title(''); ?><?php if (wp_title('', false)) {
                                        echo ' :';
                                    } ?> <?php bloginfo('name'); ?></title>

    <link href="//www.google-analytics.com" rel="dns-prefetch">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_ico', 'option'); ?>">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_png', 'option'); ?>">

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="theme-color" content="#887F5F">
    <meta name="format-detection" content="telephone=no">

    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/wow.min.js"></script>
    <script>
    new WOW().init({
        mobile: false
    });
    </script>
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/animate.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick-theme.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/style.css?v=1.7" />

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
        integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

    <link
        href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i&display=swap"
        rel="stylesheet">

    <?php wp_head(); ?>

    <style>
    <?php echo get_field('css_text_area', 'option');
    ?>
    </style>
</head>

<body <?php body_class(); ?>>
    <a id="back-to-top" class="" href="#"><i class="fa fa-angle-up"></i></a>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light">
            <a class="navbar-brand d-lg-block d-none" href="<?php echo get_home_url(); ?>">
                <img src="<?php the_field("header_image_logo", "options"); ?>" alt="" />
            </a>
            <a class="navbar-brand d-lg-none d-block" href="<?php echo get_home_url(); ?>">
                <img src="<?php the_field("header_mobile_logo", "options"); ?>" alt="" />
            </a>
            <input type="checkbox" id="toggle" style="display:none;">
            <label class="toggle-btn toggle-btn__cross" for="toggle">

                <div class="cross-btn-image">
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                </div>
            </label>
            <div class="navbar-collapse collapse" id="navbarMobile">
                <div class="navbar_content">
                    <div class="mobile-logo" href="<?php echo get_home_url(); ?>">
                        <img src="<?php the_field("header_mobile_logo", "options"); ?>" alt="" />
                    </div>
                    <?php
                    $defaults = array(
                        'menu' => 'header menu',
                        'menu_class' => 'nav navbar-nav'
                    );
                    wp_nav_menu($defaults);
                    ?>

                    <div class="socia-site-icons row mx-0">
                        <?php $Case = get_field('social_media_repeater', "options");
                        if (is_array($Case)) {
                            foreach ($Case as $Case_list) {
                        ?>
                        <div class="social-icon-app">
                            <a target="_blank" href="<?php echo $Case_list['social_media_repeater_link']; ?>">
                                <?php echo $Case_list['social_media_repeater_icons']; ?>
                            </a>
                        </div>
                        <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <div class="clipperhead-content">

        <?php $option = get_field('option_button'); ?>
        <?php if ($option == "Image") { ?>
        <?php $banner = get_field('header_banner_image');
            if ($banner == "" || $banner == null || $banner == false) {
                $banner = get_field('default_banner', "option");
            } ?>
        <div class="header-banner">
            <img class="img3" src="<?php echo $banner; ?>" alt="" style="width: 100%;">
            <div class="header-top-button">
                <?php
                    $link = get_field('header_button');
                    if ($link) :
                        $link_url = $link['url'];
                        $link_title = $link['title'];
                        $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                <div class="buttons">
                    <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                        <img src="<?php the_field("button_image"); ?>" alt="">
                        <span> <?php echo esc_html($link_title); ?></span>
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <div class="header-banner-content">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 header-banner-logo">
                            <?php $alt_text = get_field('header_logo');
                                if (!empty($alt_text)) : ?>
                            <img src="<?php echo esc_url($alt_text['url']); ?>"
                                title="<?php echo esc_attr($alt_text['title']); ?>"
                                alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>

        <?php if ($option == "Video") { ?>
        <div class="header-banners-video header-banner"
            style="background-image: url(<?php the_field("default_banner", "option"); ?>)">
            <video autoplay muted loop playsinline preload="auto" id="myVideo"
                poster="<?php the_field("header_banner_video"); ?>">
                <source src="<?php the_field("header_banner_video"); ?>" type="video/mp4">
            </video>
            <div class="header-top-button">
                <?php
                    $link = get_field('header_button');
                    if ($link) :
                        $link_url = $link['url'];
                        $link_title = $link['title'];
                        $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                <div class="buttons">
                    <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                        <img src="<?php the_field("button_image"); ?>" alt="">
                        <span> <?php echo esc_html($link_title); ?></span>
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <div class="header-banner-content">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 header-banner-logo">
                            <?php $alt_text = get_field('header_logo');
                                if (!empty($alt_text)) : ?>
                            <img src="<?php echo esc_url($alt_text['url']); ?>"
                                title="<?php echo esc_attr($alt_text['title']); ?>"
                                alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>