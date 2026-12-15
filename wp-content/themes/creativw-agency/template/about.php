<?php
/**
 * Template Name: About page
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package creativw_agency
 */

get_header();
?>

<?php 
// Check value exists.
if( have_rows('page_editer') ):

    // Loop through rows.
    while ( have_rows('page_editer') ) : the_row();

    // Case: Paragraph layout.
    if( get_row_layout() == 'inner_banner' ):
        $banner_label = get_sub_field('banner_label');
        $banner_title = get_sub_field('banner_title');
        $banner_desc = get_sub_field('banner_desc');
        $banner_link = get_sub_field('banner_link');
        $url = get_the_post_thumbnail_url();
?> <section class="container inner-banner blog-banner" style="background: url(<?php echo $url; ?>) center center/cover no-repeat;">
        <div class="row">
            <div class="inner-banner-content">
                <span class="section-subtitle"><?php echo $banner_label; ?></span>
                <h1><?php echo $banner_title; ?></h1>
                <p><?php echo $banner_desc; ?></p>
                <div class="breadcrumb">
                    <?php foreach ($banner_link as $btn) {
                      ?> <a href="<?php echo $btn['banner_btn']['url']; ?>" title="<?php echo $btn['banner_btn']['title']; ?>"><?php echo $btn['banner_btn']['title']; ?></a> <?php
                    } ?>
                </div>
            </div>
        </div>
</section> <?php

    // Case: Download layout.
    elseif( get_row_layout() == 'profile_section' ): 
        $profile_bg = get_sub_field('profile_bg');
        $profile_label = get_sub_field('profile_label');
        $profile_title = get_sub_field('profile_title');
        $profile_desc = get_sub_field('profile_desc');
        $profile_number = get_sub_field('profile_number');
        $profile_date = get_sub_field('profile_date');
        $profile_card = get_sub_field('profile_card');
        $profile_link = get_sub_field('profile_link');
?> <section class="container about-profile-section">
    <div class="row">
        <div class="about-profile-wrapper">
            <div class="about-profile-image">
                <div class="about-profile-main">
                    <img src="<?php echo $profile_bg; ?>" alt="About Profile">
                </div>
                <div class="experience-card">
                    <h3><?php echo $profile_number; ?>+</h3>
                    <span><?php echo $profile_date; ?></span>
                </div>
            </div>
            <div class="about-profile-content">
                <span class="section-subtitle"><?php echo $profile_label; ?></span>
                <h2><?php echo $profile_title; ?></h2>
                <p><?php echo $profile_desc; ?></p>
                <div class="about-profile-info">
                    <?php foreach ($profile_card as $card) {
                        ?> <div class="about-info-item">
                        <h4><?php echo $card['card_tx']; ?></h4>
                        <span><?php echo $card['card_label']; ?></span>
                    </div> <?php
                    } ?>
                </div>
                <div class="about-profile-btn">
                    <a href="<?php echo $profile_link['url']; ?>" title="<?php echo $profile_link['title']; ?>" class="theme-btn"><?php echo $profile_link['title']; ?></a>
                </div>
            </div>
        </div>
    </div>
</section> <?php

    elseif( get_row_layout() == 'skill_section' ): 
        $skill_lable = get_sub_field('skill_lable');
        $skill_title = get_sub_field('skill_title');
        $skill_desc = get_sub_field('skill_desc');
        $skill_item = get_sub_field('skill_item');
        $skill_bg = get_sub_field('skill_bg');
?> <section class="container about-skills-section">
    <div class="row">
        <div class="about-skills-wrapper">

            <div class="about-skills-content">
                <span class="section-subtitle"><?php echo $skill_lable; ?></span>
                <h2><?php echo $skill_title; ?></h2>
                <p><?php echo $skill_desc; ?></p>
                <?php foreach ($skill_item as $skill) {
                    ?> <div class="skill-item">
                    <div class="skill-title">
                        <span><?php echo $skill['item_title']; ?></span>
                        <span><?php echo $skill['item_number']; ?>%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-fill" style="width:<?php echo $skill['item_no']; ?>%;"></div>
                    </div>
                </div> <?php
                } ?>
            </div>
            <div class="about-skills-image">
                <div class="skills-image-box">
                    <img src="<?php echo $skill_bg; ?>" alt="">
                </div>
            </div>

        </div>
    </div>
</section> <?php

    elseif( get_row_layout() == 'counter_section' ): 
        $counter_label = get_sub_field('counter_label');
        $counter_title = get_sub_field('counter_title');
        $counter_desc = get_sub_field('counter_desc');
        $counter_box = get_sub_field('counter_box');
?> <section class="container about-counter-section" id="about-counter">
    <div class="row">
        <div class="section-heading">
            <span class="section-subtitle"><?php echo $counter_label; ?></span>
            <h2><?php echo $counter_title; ?></h2>
            <p><?php echo $counter_desc; ?></p>
        </div>
        <div class="about-counter-grid">
            <?php foreach ($counter_box as $key => $box) {
               ?> <div class="about-counter-item">
                <div class="about-counter-icon">
                    <i class="<?php echo $box['icon']; ?>"></i>
                </div>
                <h3><span class="counter" data-number="<?php echo $box['counter']; ?>">0</span>+</h3>
                <p><?php echo $box['counter_tx']; ?></p>
            </div> <?php
            } ?>
        </div>
    </div>
</section> <?php

    elseif( get_row_layout() == 'choice_section' ): 
        $choice_label = get_sub_field('choice_label');
        $choice_title = get_sub_field('choice_title');
        $choice_desc = get_sub_field('choice_desc');
        $choice_bg = get_sub_field('choice_bg');
        $choice_card = get_sub_field('choice_card');
        $choice_link = get_sub_field('choice_link');
?> <section class="container about-choose-section">
    <div class="row">
        <div class="section-heading">
            <span class="section-subtitle"><?php echo $choice_label; ?></span>
            <h2><?php echo $choice_title; ?></h2>
            <p><?php echo $choice_desc; ?></p>
        </div>
        <div class="about-choose-wrapper">
            <div class="about-choose-image">
                <img src="<?php echo $choice_bg; ?>" alt="">
                <div class="choose-badge">
                    <i class="fa-solid fa-medal"></i>
                    <span>100% Quality Work</span>
                </div>
            </div>
            <div class="about-choose-content">
                <div class="choose-list">
                    <?php foreach ($choice_card as $key => $choice) {
                        ?> <div class="choose-item">
                        <div class="choose-icon">
                            <i class="<?php echo $choice['c_icon']; ?>"></i>
                        </div>
                        <div class="choose-text">
                            <h4><?php echo $choice['choice_text']; ?></h4>
                            <p><?php echo $choice['choice_date']; ?></p>
                        </div>
                    </div> <?php
                    } ?>
                </div>
                <a href="<?php echo $choice_link['url']; ?>" title="<?php echo $choice_link['title']; ?>" class="theme-btn"><?php echo $choice_link['title']; ?></a>
            </div>
        </div>
    </div>
</section> <?php


    elseif( get_row_layout() == 'journey_section' ): 
        $journey_label = get_sub_field('journey_label');
        $journey_title = get_sub_field('journey_title');
        $journey_desc = get_sub_field('journey_desc');
        $timeline = get_sub_field('timeline');
?> <section class="container about-timeline-section">
    <div class="row">
        <div class="section-heading">
            <span class="section-subtitle"><?php echo $journey_label; ?></span>
            <h2><?php echo $journey_title; ?></h2>
            <p><?php echo $journey_desc; ?></p>
        </div>
        <div class="about-timeline">
            <?php foreach ($timeline as $key => $time) {
               ?> <div class="timeline-item">
                <div class="timeline-year">
                    <span><?php echo $time['years']; ?></span>
                </div>
                <div class="timeline-content">
                    <h3><?php echo $time['time_title']; ?></h3>
                    <p><?php echo $time['time_desc']; ?></p>
                </div>
            </div> <?php
            } ?>
        </div>
    </div>
</section> <?php



    elseif( get_row_layout() == 'clients_section' ): 
        $clients_label = get_sub_field('clients_label');
        $clients_title = get_sub_field('clients_title');
        $clients_desc = get_sub_field('clients_desc');
        $clients_card = get_sub_field('clients_card');
?> <section class="container about-testimonial-section">
    <div class="row">
        <div class="section-heading">
            <span class="section-subtitle"><?php echo $clients_label; ?></span>
            <h2><?php echo $clients_title; ?></h2>
            <p><?php echo $clients_desc; ?></p>
        </div>
        <div class="about-testimonial-slider owl-carousel">
            <?php foreach ($clients_card as $key => $client) {
                $star = $client['star'];
                ?> <div class="testimonial-item">
                <div class="testimonial-rating">
                    <?php foreach ($star as $rateing) {
                        ?> <i class="<?php echo $rateing['star_icon']; ?>"></i> <?php
                    } ?>
                </div>
                <p><?php echo $client['card_desc']; ?></p>

                <div class="testimonial-author">
                    <img src="<?php echo $client['clients_bg']; ?>" alt="">
                    <div class="author-info">
                        <h4><?php echo $client['clients_name']; ?></h4>
                        <span><?php echo $client['clients_post']; ?></span>
                    </div>
                </div>
            </div> <?php
            } ?>
        </div>
    </div>
</section> <?php


elseif( get_row_layout() == 'product_section' ): 
        $product_label = get_sub_field('product_label');
        $product_title = get_sub_field('product_title');
        $product_desc = get_sub_field('product_desc');
        $product_box = get_sub_field('product_box');
?> <section class="container about-expertise-section">
    <div class="row">
        <div class="section-heading">
            <span class="section-subtitle"><?php echo $product_label; ?></span>
            <h2><?php echo $product_title; ?></h2>
            <p><?php echo $product_desc; ?></p>
        </div>
        <div class="about-expertise-grid">
            <?php foreach ($product_box as  $product) {
                ?> <div class="expertise-item">
                <div class="expertise-icon">
                    <i class="<?php echo $product['product_icon']; ?>"></i>
                </div>
                <h3><?php echo $product['product_head']; ?></h3>
                <p><?php echo $product['product_content']; ?></p>
            </div> <?php
            } ?>
        </div>
    </div>
</section> <?php


elseif( get_row_layout() == 'cta_section' ): 
        $cta_label = get_sub_field('cta_label');
        $cta_title = get_sub_field('cta_title');
        $cta_desc = get_sub_field('cta_desc');
        $cta_link = get_sub_field('cta_link');
        $cta_bg = get_sub_field('cta_bg');
?> <section class="container about-cta-section">
    <div class="row">
        <div class="about-cta-wrapper">
            <div class="about-cta-content">
                <span class="section-subtitle"><?php echo $cta_label; ?></span>
                <h2><?php echo $cta_title; ?></h2>
                <p><?php echo $cta_desc; ?></p>
                <div class="about-cta-btn">
                    <?php foreach ($cta_link as $key => $cta_link) {
                        $cta_btn = $cta_link['cta_btn'];
                        ?> <a href="<?php echo $cta_btn['url']; ?>" title="<?php echo $cta_btn['title']; ?>" class="theme-btn"><?php echo $cta_btn['title']; ?></a> <?php
                    } ?>
                </div>
            </div>
            <div class="about-cta-image">
                <img src="<?php echo $cta_bg; ?>" alt="">
            </div>
        </div>
    </div>
</section> <?php        

    endif;

    // End loop.
    endwhile;

// No value.
else :
    // Do something...
endif; ?>



<?php
get_footer();
