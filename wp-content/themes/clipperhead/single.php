<?php get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div class="archive-page-section clipper-title-content-section">
    <div class="Precision-Consistency-heading">
        <?php $alt_text = get_field('barber_detail_title');
                if (!empty($alt_text)) : ?>

        <div class="Precision-Consistency-icon-img">
            <img src="<?php the_field("barber_detail_title_left_image"); ?>" alt="">
        </div>
        <h2><?php the_field("barber_detail_title"); ?></h2>
        <div class="Precision-Consistency-icon-img">
            <img src="<?php the_field("barber_detail_title_right_image"); ?>" alt="">
        </div>
        <?php endif; ?>
    </div>
    <div class="container">
        <div class="row Precision-Consistency-section">
            <div class="col-md-12">
                <div class="Precision-Consistency-title">
                    <?php the_field("barber_detail_text"); ?>
                </div>
                <?php the_content(); ?>

                <div class="featured-barber-button single-page-button">
                    <?php
                            $link = get_field('barber_detail_button');
                            if ($link) :
                                $link_url = $link['url'];
                                $link_title = $link['title'];
                                $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                    <div class="buttons">
                        <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                            <img src="<?php the_field("barber_detail_button_image"); ?>" alt="">
                            <span> <?php echo esc_html($link_title); ?></span>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>



<?php endwhile;
endif; ?>
<?php get_footer() ?>