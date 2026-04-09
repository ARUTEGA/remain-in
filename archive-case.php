<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Remain_In
 */

get_header();
?>
    <div id="cases" class="p-top">

        <section class="case">
            <?php if (have_posts()) : ?>

                <div class="title js-visible">
                    <h3 class="u-gradientIn">CASE</h3>
                    <span class="u-fadeInMaskLeft">実績</span>
                </div>

                <div class="case-list  u-fadeInMask js-visible">
                    <?php while (have_posts()) :the_post(); ?>
                        <a href="<?= get_the_permalink() ?>">
                            <div class="item-case">
                                <img class="image-item" loading="lazy" src="<?= get_the_post_thumbnail_url() ?>"
                                     alt="<?= get_the_title() ?>">
                                <p class="text-item-title">
                                    <?= get_the_title() ?>
                                </p>
                                <div class="wrap-info">
                                    <span><?= get_field('case_customer', get_the_ID()) ?></span>
                                </div>
                            </div>
                        </a>


                    <?php endwhile; ?>
                </div>

                <div class="case-paginate">
                    <?php
                    $preIcon = 'PREV';
                    $nextIcon = 'NEXT';

                    the_posts_pagination([
                        'prev_text' => $preIcon,
                        'next_text' => $nextIcon,
                    ]);
                    ?>
                </div>
            <?php else: ?>
                <div class="coming-soon u-fadeInMask js-visible">Coming Soon</div>
            <?php endif; ?>

        </section>

        <?= get_template_part('template-parts/contact/contact-section') ?>
    </div>

<?php

get_footer();
