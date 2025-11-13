<?php /* Template Name: Gallery */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<section class="gallery-section  clipper-title-content-section">
    <div class="Precision-Consistency-heading">

        <?php $img_option = get_field('gallery_title_left_image');
            if (!empty($img_option)) : ?>
        <div class="Precision-Consistency-icon-img">
            <img src="<?php the_field("gallery_title_left_image"); ?>" alt="">
        </div>
        <?php endif; ?>

        <h2><?php the_title();?></h2>

        <?php $img_option = get_field("gallery_title_right_image");
            if (!empty($img_option)) : ?>
        <div class="Precision-Consistency-icon-img">
            <img src="<?php the_field("gallery_title_right_image"); ?>" alt="">
        </div>
        <?php endif; ?>
    </div>
    <div class="container">
        <div class="row archieve-section-title">
            <div class="col-md-12">
                <div class="Precision-Consistency-title">
                    <?php the_field("gallery_detail_text"); ?>
                </div>
                <?php the_content();?>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row archieve-section-post">
            <?php if (have_rows('gallery_repeater')) : ?>
            <?php while (have_rows('gallery_repeater')) : the_row(); ?>
            <div class="col-sm-6 archieve-section-repeater gallery-repeater">
                <div class="archieve-section-image gallery-repeater-image">
                    <?php $alt_text = get_sub_field('gallery_repeater_image');
                        if (!empty($alt_text)) : ?>
                    <img src="<?php echo esc_url($alt_text['url']); ?>"
                        title="<?php echo esc_attr($alt_text['title']); ?>"
                        alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>

</section>


<?php endwhile;
endif; ?>
<?php get_footer() ?>