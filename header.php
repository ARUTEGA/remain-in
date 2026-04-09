<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package remian-in
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <?php wp_head(); ?>
</head>
<?php
$bodyClass = '';
if (is_front_page()) {
    $bodyClass .= 'page-front';
}
?>
<body  <?php body_class( $bodyClass ); ?> data-src="<?= get_stylesheet_directory_uri() ?>">
<?php wp_body_open(); ?>

<div class="l-body-wrap">
    <header id="header" class="l-header">
        <div class="l-header__bar">
            <div class="wrap-logo">
                <a href="<?= home_url()?>">
                    <img loading="lazy" src="<?= THEME_URI ?>/images/logo.svg" alt="logo">
                </a>
            </div>
            <div class="wrap-menu">
                <ul>
                    <li>
                        <a href="<?= home_url()?>/vision">VISION</a>
                    </li>
                    <li>
                        <div class="dropdown">
                            <div class="menu-item" id="menu-item-service">
                                SERVICE
                                <span>&nbsp;+</span>
                            </div>
                            <div class="dropdown-menu" aria-labelledby="menu-item-service">
                                <a class="dropdown-item" href="<?= home_url()?>/growth">GROWTH</a>
                                <a class="dropdown-item" href="<?= home_url()?>/marketing">MARKETING</a>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="<?= home_url()?>/cases">CASE</a>
                    </li>
                 
                    <li>
                        <a href="<?= home_url()?>/who-we-are">WHO WE ARE</a>
                    </li>
                    <li>
                        <a href="<?= home_url()?>/recruit">RECRUIT</a>
                    </li>
                    <!-- TODO: Restore blog link when blog page is ready
                    <li>
                        <a href="<?= home_url()?>/blogs">BLOG</a>
                    </li>
                    -->
                    <li>
                        <a href="<?= home_url()?>/news">NEWS</a>
                    </li>
                </ul>
                <!-- TODO: Restore language switcher when EN version is ready
                <?= get_template_part('template-parts/language_switcher') ?>
                -->
                <a class="contact" href="<?= home_url()?>/contact">CONTACT</a>
            </div>
            <button class="l-header-menu">
                <div><span></span><span></span></div>
            </button>
        </div>
        <div class="l-header-drawer">
            <div class="l-header-drawer__bg"></div>
            <div class="l-header-drawer__wrap">
                <div class="l-header-drawer__container">
                    <nav class="l-header-drawer__nav">
                        <div class="l-header-drawer-nav-item"><a class="l-header-drawer-nav-item__link u-gradientIn" href="<?= home_url() ?>/"><span class="_en">Top</span><span class="_ja">トップページ</span></a></div>
                        <div class="l-header-drawer-nav-item"><a class="l-header-drawer-nav-item__link u-gradientIn" href="<?= home_url() ?>/vision"><span class="_en">Vision</span><span class="_ja">経営指針</span></a></div>
                        <div class="l-header-drawer-nav-item">
                            <div class="l-header-drawer-nav-item__link js-drawer-nav-btn u-gradientIn"><span class="_en">Service</span><span class="_ja">事業内容</span><i class="c-btn-plus"></i></div>
                            <div class="l-header-drawer-nav-item__body">
                                <div class="l-header-drawer-nav-item__business">
                                    <ul class="d-flex align-items-center gap-5">
                                        <li><a href="<?= home_url() ?>/service/growth"><span class="_en">GROWTH</span></a></li>
                                        <li><a href="<?= home_url() ?>/service/marketing"><span class="_en">MARKETING</span></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="l-header-drawer-nav-item"><a class="l-header-drawer-nav-item__link u-gradientIn" href="<?= home_url() ?>/cases"><span class="_en">Case</span><span class="_ja">実績</span></a></div>
                        <div class="l-header-drawer-nav-item"><a class="l-header-drawer-nav-item__link u-gradientIn" href="<?= home_url() ?>/who-we-are"><span class="_en">Who We Are</span><span class="_ja">私たちのこと</span></a></div>
                        <div class="l-header-drawer-nav-item"><a class="l-header-drawer-nav-item__link u-gradientIn" href="<?= home_url() ?>/recruit"><span class="_en">Recruit</span><span class="_ja">採用情報</span></a></div>
                        <!-- TODO: Restore blog link when blog page is ready
                        <div class="l-header-drawer-nav-item"><a class="l-header-drawer-nav-item__link u-gradientIn" href="<?= home_url() ?>/blogs"><span class="_en">Blog</span><span class="_ja">ブログ</span></a></div>
                        -->
                        <div class="l-header-drawer-nav-item">
                            <div class="l-header-drawer-nav-item__link js-drawer-nav-btn u-gradientIn"><span class="_en">NEWS</span><span class="_ja">お知らせ</span><i class="c-btn-plus"></i></div>
                            <div class="l-header-drawer-nav-item__body">
                                <div class="l-header-drawer-nav-item__news">
                                    <div class="l-header-drawer-nav-item__newsList">
                                        <div class="cm-list-news">

                                            <?php
                                            $args = [
                                                'post_type' => 'post',
                                                'paged' => 1,
                                                'posts_per_page' => 3,
                                            ];
                                            $wp_query = new WP_Query($args);
                                            ?>
                                            <?php if (have_posts()) : ?>
                                                <?php get_template_part('template-parts/loop-post') ?>
                                            <?php endif; wp_reset_query(); ?>

                                        </div>
                                    </div>
<!--                                    <div class="l-header-drawer-nav-item__newsMore"><a class="c-link-text" href="--><?php //= home_url() ?><!--/news"><span class="c-link-text__en">VIEW ALL</span></a></div>-->
                                </div>
                            </div>
                        </div>
                        <div class="l-header-drawer-nav-item"><a class="l-header-drawer-nav-item__link u-gradientIn" href="<?= home_url() ?>/contact"><span class="_en">CONTACT</span><span class="_ja">お問い合わせ</span></a></div>
                    </nav>
                    <!-- TODO: Restore language switcher when EN version is ready
                    <?php

                    $array = trp_custom_language_switcher();
                    $home = get_home_url();
                    $url = str_replace('/en', '', $home);
                    $classJP = 'is-current';
                    $classEn = '';
                    if (strpos(get_home_url(), '/en')) {
                        $classJP = '';
                        $classEn = 'is-current';
                    }
                    ?>
                    <ul class="l-header-drawer__language" data-no-translation>
                        <li><a href="<?= home_url() ?>/" class="<?= $classJP ?>">JP</a></li>
                        <li><a href="<?= home_url() ?>/en/" class="<?= $classEn ?>">EN</a></li>
                    </ul>
                    -->

                    <p class="l-header-drawer__info">〒150-0041<br/>東京都渋谷区神南１丁目６−５<br/>Shibuya WayP 6-4<br/><br/><a class="c-link-text" href="https://www.google.com/maps/search/?api=1&query=%E6%9D%B1%E4%BA%AC%E9%83%BD%E6%B8%8B%E8%B0%B7%E5%8C%BA%E7%A5%9E%E5%8D%97%EF%BC%91%E4%B8%81%E7%9B%AE%EF%BC%96%E2%88%92%EF%BC%95+Shibuya+WayP" target="_blank"><span class="c-link-text__en">Google Map</span></a></p>
                    <p class="l-header-drawer__copy">Remain in, Inc.</p>
                </div>
            </div>
        </div>
    </header>

    <div id="smooth-wrapper">
        <div id="smooth-content">
            <main id="primary" class="site-main l-main">
