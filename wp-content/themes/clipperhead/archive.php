<?php get_header(); ?>

<div class="archive-banner">
    <?php $option = get_field('option_button', "option"); ?>
    <?php if ($option == "Image") { ?>
    <?php $banner = get_field('header_banner_image', "option");
    if ($banner == "" || $banner == null || $banner == false) {
        $banner = get_field('default_banner', "option");
    } ?>
    <div class="header-banner">
        <img class="img3" src="<?php echo $banner; ?>" alt="" style="width: 100%;">
        <div class="header-top-button">
            <?php
            $link = get_field('header_button', "option");
            if ($link) :
                $link_url = $link['url'];
                $link_title = $link['title'];
                $link_target = $link['target'] ? $link['target'] : '_self';
            ?>
            <div class="buttons">
                <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                    <img src="<?php the_field("button_image", "option"); ?>" alt="">
                    <span> <?php echo esc_html($link_title); ?></span>
                </a>
            </div>
            <?php endif; ?>
        </div>
        <div class="header-banner-content">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 header-banner-logo">
                        <?php $alt_text = get_field('header_logo', "option");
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
            poster="<?php the_field("header_banner_video", "option"); ?>">
            <source src="<?php the_field("header_banner_video", "option"); ?>" type="video/mp4">
        </video>
        <div class="header-top-button">
            <?php
            $link = get_field('header_button', "option");
            if ($link) :
                $link_url = $link['url'];
                $link_title = $link['title'];
                $link_target = $link['target'] ? $link['target'] : '_self';
            ?>
            <div class="buttons">
                <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                    <?php echo esc_html($link_title); ?><span>></span>
                </a>
            </div>
            <?php endif; ?>
        </div>
        <div class="header-banner-content">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 header-banner-logo">
                        <?php $alt_text = get_field('header_logo', "option");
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
</div>

<main role="main">
    <!-- section -->
    <section class="archieve-section  clipper-title-content-section">
        <div class="Precision-Consistency-heading">
            <?php $alt_text = get_field('barbers_title', "option");
            if (!empty($alt_text)) : ?>

            <div class="Precision-Consistency-icon-img">
                <img src="<?php the_field("barbers_title_left_image", "option"); ?>" alt="">
            </div>
            <h2><?php the_field("barbers_title", "option"); ?></h2>
            <div class="Precision-Consistency-icon-img">
                <img src="<?php the_field("barbers_title_right_image", "option"); ?>" alt="">
            </div>
            <?php endif; ?>
        </div>
        <div class="container">
            <div class="row archieve-section-title">
                <div class="col-md-12">
                    <div class="Precision-Consistency-title">
                        <?php the_field("barbers_content", "option"); ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row archieve-section-post">

                <?php if (have_posts()): while (have_posts()) : the_post(); ?>
                <div class="col-sm-6 archieve-section-repeater">
                    <div class="archieve-section-description">
                        <a href="<?php the_permalink($id); ?>">
                            <div class="archieve-section-image">
                                <?php the_post_thumbnail("thumbnail"); ?>
                            </div>
                            <div class="archieve-section-content">
                                <h2><?php the_title(); ?></h2>
                                <hr>
                                <span>Learn More</span>
                            </div>
                        </a>
                    </div>
                </div>

                <?php endwhile; ?>
                <?php else: ?>
                <div class="col-md-12">
                    <!-- article -->
                    <article>
                        <h2><?php _e('Sorry, nothing to display.', 'html5blank'); ?></h2>
                    </article>
                    <!-- /article -->
                </div>
                <?php endif; ?>

                <div class="col-md-12">
                    <?php get_template_part('pagination'); ?>
                </div>
            </div>
        </div>

    </section>
    <!-- /section -->
</main>

<?php get_footer(); ?>