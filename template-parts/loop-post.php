<div class="news-latest-header">

    <div class="wrap-news-item ">
        <?php while (have_posts()) : the_post(); ?>
            <?php
            $terms = get_the_terms(get_the_ID(), 'category');
            ?>
            <div class="news-item js-visible u-fadeInMask">
                <p class="date"><?= get_the_time('Y/m/d') ?></p>
                <div class="tag">
                    <?php if ($terms): ?>
                        <span><?= $terms[0]->name ?></span>
                    <?php endif; ?>
                </div>
                <a href="<?= get_the_permalink() ?>" class="link-view">
                    <p class="text"><?= get_the_title() ?></p>
                    <span href="#" class="btn-view-more view-detail">
                            <img class="icon js-clone" src="<?= THEME_URI ?>/images/icons/icon-inner-button.svg"
                                 alt="icon"/>
                        </span>
                </a>
            </div>
        <?php endwhile; ?>
            
    </div>

    <div class="wrap-view-all js-visible u-fadeInMask">
        <a href="<?= home_url() ?>/news" class="view-all">VIEW ALL</a>
    </div>
</div>
