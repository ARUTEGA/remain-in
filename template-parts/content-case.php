<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Remain_In
 */

?>

<div id="case" class="p-top">
    <section class="case-detail">
        <div class="case-header">
            <div class="case-title"><?= get_the_title() ?></div>
            <div class="case-thumbnail">
                <img class="image-item" loading="lazy" src="<?= get_the_post_thumbnail_url() ?>"
                     alt="<?= get_the_title() ?>">
            </div>
        </div>
        <div class="case-info">
            <div class="case-info-item">
                <div class="case-info-item__title">
                    クライアント
                </div>
                <div class="case-info-item__content">
                    <?= get_field('case_customer') ?>
                </div>
            </div>
            <div class="case-info-item">
                <div class="case-info-item__title">
                    プロジェクト
                </div>
                <div class="case-info-item__content">
                    <?= get_field('case_project') ?>
                </div>
            </div>
            <div class="case-info-item">
                <div class="case-info-item__title">
                    取り組んだこと
                </div>
                <div class="case-info-item__content">
                    <?= get_field('case_efforts') ?>
                </div>
            </div>
            <div class="case-info-item">
                <div class="case-info-item__title">
                    実施背景
                </div>
                <div class="case-info-item__content">
                    <?= get_field('case_backgroud') ?>
                </div>
            </div>
        </div>
        <div class="case-content">
            <div class="case-content-title">施策概要</div>
            <div class="case-content-main">
                <?php the_content(); ?>
            </div>
        </div>
    </section>


    <?= get_template_part('template-parts/contact/contact-section') ?>

    <div class="divider"></div>

    <?php get_template_part('template-parts/loop-case-no-title') ?>
</div>