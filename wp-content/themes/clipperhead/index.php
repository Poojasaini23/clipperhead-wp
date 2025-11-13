<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


        <section id="Contact">
            <?php $fea = get_field("section_1_option_button");
            if ($fea == "Show") { ?>

                <div class="container">
                    <div class="row index-section-1">
                        <div class="col-md-6 index-section-1-left">
                            <div class="index-section-1-background-image">
                                <img src="<?php the_field("section_1_left_background_image"); ?>" alt="" class="index-section-1-image">
                                <div class="index-section-1-left-description">
                                    <div class="index-section-1-left-icon">
                                        <img src="<?php the_field("section_1_left_icon_image"); ?>" alt="">
                                    </div>
                                    <?php the_field("section_1_left_content"); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 index-section-1-right">
                            <div class="index-section-1-background-image">
                                <img src="<?php the_field("section_1_right_background_image"); ?>" alt="" class="index-section-1-image">
                                <div class="index-section-1-left-description">
                                    <div class="index-section-1-left-icon">
                                        <img src="<?php the_field("section_1_right_icon_image"); ?>" alt="">
                                    </div>
                                    <div class="row index-section-1-right-repeater">
                                        <?php if (have_rows('section_1_right_repeater')) : ?>
                                            <?php while (have_rows('section_1_right_repeater')) : the_row(); ?>
                                                <div class="col-6 index-section-1-right-repeater-content">
                                                    <div class="featured-barber-button">
                                                        <?php
                                                        $link = get_sub_field('section_1_right_repeater_button');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                                            <div class="buttons">
                                                                <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                                    <img src="<?php the_sub_field("section_1_right_repeater_button_image"); ?>" alt="">
                                                                    <span> <?php echo esc_html($link_title); ?></span>
                                                                </a>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php }
            if ($fea == "Hide") { ?> <?php } ?>
        </section>


        <div class="Precision-Consistency">
            <?php $fea = get_field("precision_consistency_option_button");
            if ($fea == "Show") { ?>
                <div class="Precision-Consistency-heading">
                    <?php $alt_text = get_field('precision_consistency_heading');
                    if (!empty($alt_text)) : ?>

                        <div class="Precision-Consistency-icon-img">
                            <img src="<?php the_field("precision_consistency_left_image"); ?>" alt="">
                        </div>
                        <h2><?php the_field("precision_consistency_heading"); ?></h2>
                        <div class="Precision-Consistency-icon-img">
                            <img src="<?php the_field("precision_consistency_right_image"); ?>" alt="">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="container">
                    <div class="row Precision-Consistency-section">
                        <div class="col-md-12">
                            <div class="Precision-Consistency-title">
                                <?php the_field("precision_consistency_title"); ?>
                            </div>
                            <?php the_field("precision_consistency_content"); ?>
                        </div>
                    </div>
                </div>
            <?php }
            if ($fea == "Hide") { ?> <?php } ?>
        </div>


        <div class="featured-barber-section">
            <?php $fea = get_field("featured_barber_option_button");
            if ($fea == "Show") { ?>
                <div class="featured-barber-section" style="background-image: url('<?php the_field("featured_barber_background_image"); ?>');">
                    <img src="<?php the_field("featured_barber_background_image"); ?>" alt="" style="visibility: hidden; width: 100%;">
                    <div class="featured-barber-description">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-5 col-sm-8 ml-auto featured-barber-content">
                                    <h2><?php the_field("featured_barber_title"); ?></h2>
                                    <div class="featired-barber-cont">
                                        <div class="featured-barber-text">
                                            <?php the_field("featured_barber_text"); ?>
                                        </div>
                                        <div class="featured-barber-button">
                                            <?php
                                            $link = get_field('featured_barber_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                                <div class="buttons">
                                                    <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                        <img src="<?php the_field("featured_barber_button_image"); ?>" alt="">
                                                        <span> <?php echo esc_html($link_title); ?></span>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php }
            if ($fea == "Hide") { ?> <?php } ?>
        </div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>