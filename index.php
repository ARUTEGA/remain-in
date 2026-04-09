<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Remain_In
 */

get_header();
?>
<div class="p-news">
    <div class="l-container l-container--12">
        <div class="p-news-head">
            <div class="c-heading-section js-visible">
                <p class="c-heading-section__en u-gradientIn">News</p>
                <h1 class="c-heading-section__ja u-fadeInMaskLeft">お知らせ</h1>
            </div>
        </div>
        <div class="p-news-nav js-visible u-fadeInMask">
            <ul>
                <?php
                $query_object = get_queried_object();
                $current_term = $query_object->slug;

                $categories = get_categories(['taxonomy' => 'category']);
                foreach ($categories as $term) {
                    $class = $term->slug;
                    $class .= $term->slug == $current_term? ' current': '';
                    echo sprintf('<li class="%s"><a class="c-link-text" href="%s"><span class="c-link-text__en">%s</span></a></li>',
                        $class,
                        get_term_link($term),
                        $term->cat_name
                    );
                }
                ?>
            </ul>
        </div>
        <div class="p-news-list">
            <div class="cm-list-news">

                <?php get_template_part('template-parts/loop-new') ?>



            </div>
        </div>
        <div class="p-news-foot js-visible u-fadeInMask">
<!--            --><?php //theme_posts_pagination() ?>
        </div>
    </div>
</div>
<?php get_template_part('template-parts/cta/cm-cta') ?>
<?php get_footer(); ?>
