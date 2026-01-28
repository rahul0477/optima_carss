<?php
/**
 * Template Name: Home Template
 */

get_header(); ?>

<main id="primary" class="site-main home-page">

<section class="home-main-layout">

    <div class="home-layout-grid">

        <!-- LEFT 70% -->
        <div class="        ">
            <div class="swiper main-section-slider">
                <div class="swiper-wrapper">

                    <?php
                    $main_query = new WP_Query([
                        'post_type'      => 'main_section',
                        'posts_per_page' => 6,
                    ]);

                    if ( $main_query->have_posts() ) :
                        while ( $main_query->have_posts() ) : $main_query->the_post(); ?>
                            <div class="swiper-slide">
                                <?php the_post_thumbnail('large'); ?>
                            </div>
                        <?php endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>

                </div>

                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>

        <!-- RIGHT 30% -->
        <div class="layout-right">
            <img src="http://optima.test/wp-content/uploads/2026/01/ales-krivec-x4Jc4HKEHKg-unsplash-scaled.jpg" alt="">
        </div>

    </div>

</section>
<section class="home-bottom-strip">
    <div class="strip-inner">
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
    </div>
</section>

</main>

<?php get_footer(); ?>
