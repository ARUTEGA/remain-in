<?php
/*
Template Name: Page Contact
*/
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <div class="p-contact">
        <div class="l-container l-container--12">
            <div class="p-contact-head">
                <div class="c-heading-section js-visible">
                    <p class="c-heading-section__en u-gradientIn">Contact</p>
                    <h1 class="c-heading-section__ja u-fadeInMaskLeft">お問い合わせ</h1>
                </div>
            </div>
            <div class="p-contact-lead">
                <p class="c-paragraph">弊社へご興味をもっていただきありがとうございます。<br/>「こんなことやってみたい！」と、ぜひ気軽にご相談ください。</p>
            </div>
            <div class="p-contact-body">
                <?php echo do_shortcode('[contact-form-7 id="8d01037" title="Entry" html_id="form-contact"]') ?>

            </div>
        </div>
    </div>
    <?php get_template_part('template-parts/cta/cm-cta') ?>
<?php endwhile; endif; ?>
<?php get_footer(); ?>