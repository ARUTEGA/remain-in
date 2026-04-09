<?php
$posts = get_posts([
    'post_type' => 'post',
    'orderby' => 'date',
    'order' => 'DESC',
    'posts_per_page' => 3
]);

?>
<section class="news-latest ">
    <div class="wrap-title js-visible">
        <h3 class="u-gradientIn">NEWS</h3>
        <span class="u-fadeInMaskLeft">お知らせ</span>
    </div>
    <div class="wrap-news-item ">
        <?php foreach ($posts as $post) {
            $terms = get_the_terms($post->ID, 'category');

            ?>
            <div class="news-item js-visible u-fadeInMask">
                <p class="date"><?= get_the_time('Y/m/d', $post->ID) ?></p>
                <div class="tag">
                    <?php if ($terms): ?>
                        <span><?= $terms[0]->name ?></span>
                    <?php endif; ?>
                </div>
                <a href="<?= get_the_permalink($post->ID) ?>" class="link-view">
                    <p class="text"><?= get_the_title($post->ID) ?></p>
                    <span href="#" class="btn-view-more view-detail">
                            <img class="icon js-clone" src="<?= THEME_URI ?>/images/icons/icon-inner-button.svg"
                                 alt="icon"/>
                        </span>
                </a>
            </div>
        <?php } ?>
    </div>
    <div class="wrap-view-all js-visible u-fadeInMask">
        <a href="<?= home_url() ?>/news" class="view-all">VIEW ALL</a>
    </div>
</section>
