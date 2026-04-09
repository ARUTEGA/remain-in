<?php
$cases = get_posts([
    'post_type' => 'case',
    'orderby' => 'date',
    'order' => 'DESC',
    'posts_per_page' => 5
]);

?>

<section class="case-latest">
    <div class="title js-visible">
        <h3 class="u-gradientIn">CASE</h3>
        <span class="u-fadeInMaskLeft">実績</span>
    </div>

    <div class="swiper-container swiper-case  u-fadeInMask js-visible">
        <div class="swiper-wrapper">
            <?php foreach ($cases as $post) { ?>

                <div class="swiper-slide">
                    <div class="item-case">
                        <a href="<?= get_the_permalink($post->ID) ?>">
                            <img class="image-item" loading="lazy" src="<?= get_the_post_thumbnail_url($post->ID) ?>"
                                 alt="<?= get_the_title($post->ID) ?>">
                        </a>

                        <p class="text-item-title">
                            <a href="<?= get_the_permalink($post->ID) ?>">
                                <?= get_the_title($post->ID) ?>

                            </a>
                        </p>
                        <div class="wrap-info">
                            <span><?= get_field('case_customer', get_the_ID()) ?></span>
                        </div>

                    </div>
                </div>
            <?php } ?>

        </div>
    </div>
    <div class="footer-slide">
        <div class="wrap-button">
            <button class="swiper-button swiper-button-prev">
                <svg width="32" height="33" viewBox="0 0 32 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                            d="M31.4778 16.2452C31.4778 24.9486 24.5357 31.9904 15.9889 31.9904C7.44208 31.9904 0.5 24.9486 0.5 16.2452C0.5 7.54184 7.44208 0.5 15.9889 0.5C24.5357 0.5 31.4778 7.54184 31.4778 16.2452Z"
                            stroke="#D46648"/>
                    <path
                            d="M15.9892 31.9809C24.5437 31.9809 31.4785 24.935 31.4785 16.2434C31.4785 7.5518 24.5437 0.505859 15.9892 0.505859C7.43477 0.505859 0.5 7.5518 0.5 16.2434C0.5 24.935 7.43477 31.9809 15.9892 31.9809Z"
                            stroke="#D46648"/>
                    <path d="M23.8886 16.3457H9.47461" stroke="#D46648" stroke-linecap="round"/>
                    <path d="M12.5635 13.207L9.47461 16.3454" stroke="#D46648" stroke-linecap="round"/>
                </svg>
            </button>
            <button class="swiper-button swiper-button-next">
                <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                            d="M16.956 31.9809C25.5105 31.9809 32.4453 24.935 32.4453 16.2434C32.4453 7.5518 25.5105 0.505859 16.956 0.505859C8.40156 0.505859 1.4668 7.5518 1.4668 16.2434C1.4668 24.935 8.40156 31.9809 16.956 31.9809Z"
                            stroke="#D46648"/>
                    <path d="M10.4434 16.3457H24.8573" stroke="#D46648" stroke-linecap="round"/>
                    <path d="M21.7676 13.207L24.8564 16.3454" stroke="#D46648" stroke-linecap="round"/>
                </svg>

            </button>
        </div>
        <div class="wrap-view-more  u-fadeInMask js-visible">
            <a href="<?= home_url()?>/cases" class="btn-view-more ">
                <span>VIEW MORE</span>
                <span class="view-more">
                     <img class="icon js-clone" src="<?= THEME_URI ?>/images/icons/icon-inner-button.svg"
                          alt="icon"/>
                </span>
            </a>
        </div>
    </div>
</section>
<?php
wp_reset_query();
?>