<?php
/*
Template Name: Page Home
*/
get_header();
?>
    <div id="home" class="p-top">
        <!--    <section class="p-top-mv" id="mv">-->
        <!--        <p class="p-top-mv__type3">-->
        <!--            <span>We Are A Strategic Marketing Agency </span>-->
        <!--            <span>Based In Tokyo, Working - Worldwide.</span>-->
        <!--    </section>-->
        <section class="header-top js-visible">
            <div class="header-title ">
                <span class="u-gradientIn">CREATE THE</span>
                <br>
                <span class="u-gradientIn">EVERLASTING</span>
                <br class="sp">
                <span class="u-gradientIn">VALUES</span>
            </div>
            <span class="u-gradientIn header-sub">We Are A Strategic Marketing Agency <br class="sp"> Based In Tokyo, Working - Worldwide.</span>
        </section>
        <section class="banner js-visible u-fadeInMask u-fadeInPic section-full">
            <img loading="lazy" src="<?= THEME_URI ?>/images/home/banner-home.svg" alt="banner">
        </section>
        <section class="vision">
            <div class="wrapper js-visible">
                <span class="name u-fadeInMaskLeft">Vision</span>
                <div class="wrap-content">
                    <div class="left-content js-visible">
                        <h4 class="u-gradientIn">永続する真価を創る</h4>
                    </div>
                    <div class="right-content">
                        <div class="wrap-text js-visible u-fadeInMask">
                            <p>
                                私たちは"永続する真価" を作ることを使命とするマーケティング集団です。

                            </p>
                            <p>
                                一時的な収益の範疇を超えて、世界・社会・顧客を支えるパートナーとして、未知の領域に果敢に挑み、その可能性を実現する。
                            </p>
                            <p>
                                社会とビジネス、そして個人の３者が共に成長できる環境の構築を志し、
                                想像力と実行力を結集しよりより未来の実現、永続する真価を創り続ける。
                            </p>
                        </div>
                        <div class="js-visible u-fadeInMask">
                            <a href="/vision" class="view-more">VIEW MORE</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="service">
            <div class="service-marquee u-fadeInMask js-visible">
                <div class="service-marquee__typeCircle"></div>

            </div>
            <div class="service-content js-visibleB">
                <div class="title js-visible">
                    <h3 class="u-gradientIn">SERVICE</h3>
                    <span class="u-fadeInMaskLeft u-fadeInMaskLeftNoneBg">事業内容</span>
                </div>
                <div class="wrap-text js-visible u-fadeInMaskLeft u-fadeInMaskLeftNoneBg">
                    <p class="text-title">マーケティングの戦略基盤に基づいた提案力</p>
                    <p class="text-desc">
                        マーケティングコンサルで培った深い洞察力と戦略的思考を基盤に、経営の上流から実行段階まで一貫したサポートを提供いたします。
                    </p>
                </div>
                <div class="wrap-item-service u-fadeInMask js-visible">
                    <div class="item-service">
                        <div class="d-flex gap-2 align-items-center">
                            <div class="serial">01</div>
                            <p class="text-key">Business Growth</p>
                        </div>

                        <p class="text-title">事業グロース支援</p>
                        <div class="wrap-image">
                            <a href="<?= home_url() ?>/growth">
                                <img class="image" loading="lazy" src="<?= THEME_URI ?>/images/home/service-1.png"
                                     alt="service">
                            </a>
                            <a href="<?= home_url() ?>/growth" class="btn-view-more view-detail">
                                <span class="view-more">
                                     <img class="icon js-clone"
                                          src="<?= THEME_URI ?>/images/icons/icon-inner-button.svg"
                                          alt="icon"/>
                                </span>

                            </a>
                        </div>
                        <p class="text-desc">
                            ブランド・企業を戦略上流からサポートします。財務改善、事業再構築、組織改革を通じ、予算の決定から実行までを一気通貫で道筋を確立。持続可能な経営を目指します。
                        </p>
                        <div class="wrap-tag">
                            <div class="tag">経営戦略</div>
                            <div class="tag">組織マネジメント</div>
                            <div class="tag">ファイナンス</div>
                        </div>
                    </div>
                    <div class="item-service">
                        <div class="d-flex gap-2 align-items-center">
                            <div class="serial">02</div>
                            <p class="text-key">Brand Experience Marketing</p>
                        </div>
                        <p class="text-title">マーケティング支援</p>
                        <div class="wrap-image">
                            <a href="<?= home_url() ?>/marketing">
                                <img class="image" loading="lazy" src="<?= THEME_URI ?>/images/home/service-2.png"
                                     alt="service">
                            </a>
                            <a href="<?= home_url() ?>/marketing" class="btn-view-more view-detail">
                                <span class="view-more">
                                     <img class="icon js-clone"
                                          src="<?= THEME_URI ?>/images/icons/icon-inner-button.svg"
                                          alt="icon"/>
                                </span>
                            </a>
                        </div>
                        <p class="text-desc">
                            マーケティングを起点に、0→1、1→10、10→100をすべて対応できる組織体と実行力を形成し、ブランド体験（BX）を通じて、ブランドを永続させることをRemain
                            inが生み出す真価とし、顧客（消費者）から選ばれ続けるブランドまでの成長支援します。
                        </p>
                        <div class="wrap-tag">
                            <div class="tag">ブランド戦略</div>
                            <div class="tag">メディア</div>
                            <div class="tag">クリエイティブ</div>
                        </div>
                    </div>
                </div>
            </div>

        </section>


        <?php get_template_part('template-parts/loop-case') ?>


        <div class="line"></div>

        <section class="logos-client u-fadeInMask js-visible">
            <ul class="logos-client-slide js-clone">
                <?php for ($i = 0; $i < 2; $i++) { ?>
                    <li>
                        <img loading="lazy" class="icon" src="<?= THEME_URI ?>/images/home/clients/client1.png"
                             alt="logo"/>
                    </li>
                    <li>
                        <img loading="lazy" class="icon" src="<?= THEME_URI ?>/images/home/clients/client2.png"
                             alt="logo"/>

                    </li>
                    <li>
                        <img loading="lazy" class="icon" src="<?= THEME_URI ?>/images/home/clients/client3.png"
                             alt="logo"/>
                    </li>
                    <li>
                        <img loading="lazy" class="icon" src="<?= THEME_URI ?>/images/home/clients/client4.png"
                             alt="logo"/>

                    </li>
                    <li>
                        <img loading="lazy" class="icon" src="<?= THEME_URI ?>/images/home/clients/client5.png"
                             alt="logo"/>
                    </li>
                    <li>
                        <img loading="lazy" class="icon" src="<?= THEME_URI ?>/images/home/clients/client6.png"
                             alt="logo"/>

                    </li>
                    <li>
                        <img loading="lazy" class="icon" src="<?= THEME_URI ?>/images/home/clients/client7.png"
                             alt="logo"/>

                    </li>
                    <li>
                        <img loading="lazy" class="icon" src="<?= THEME_URI ?>/images/home/clients/client8.png"
                             alt="logo"/>

                    </li>
                    <li>
                        <img loading="lazy" class="icon" src="<?= THEME_URI ?>/images/home/clients/client9.png"
                             alt="logo"/>

                    </li>
                    <li>
                        <img loading="lazy" class="icon" src="<?= THEME_URI ?>/images/home/clients/client10.png"
                             alt="logo"/>

                    </li>
                    <li>
                        <img loading="lazy" class="icon" src="<?= THEME_URI ?>/images/home/clients/client11.png"
                             alt="logo"/>

                    </li>
                <?php } ?>
            </ul>

        </section>
        <div class="logo-view-more">※掲載許諾取得済み企業のみ</div>



        <section class="who-we-are js-visible">
            <div class="title-sp js-visible">
                <img class="image" loading="lazy" src="<?= THEME_URI ?>/images/icons/icon-path-gradient.svg" alt="icon">
                <h4 class="u-gradientIn">WHO WE ARE</h4>
            </div>
            <div class="wrapper js-visible js-visibleB">
                <div class="wrap-avatar u-fadeInMask u-fadeInPic">
                    <img class="image" loading="lazy" src="<?= THEME_URI ?>/images/home/avatar-ceo.jpeg" alt="avatar">
                    <p class="text-positon">代表取締役 CEO</p>
                    <p class="text-name">柴田 侑也</p>
                </div>
                <div class="wrap-text">
                    <div class="title js-visible">
                        <img class="image" loading="lazy" src="<?= THEME_URI ?>/images/icons/icon-path-gradient.svg"
                             alt="icon">
                        <h4 class="u-gradientIn">WHO WE ARE</h4>
                    </div>
                    <p class="text-desc  u-fadeInMask js-visible">
                        本来、交わることのない各業界で活躍してきたトップパフォーマーたちが「DAO型スタートアップスタジオ」という難しい組織形態を創り上げ、それぞれの夢や野望を共有し共感しそして共創する。前⼈未踏の領域に果敢に挑み、全員で思考を巡らせ、合理的に・論理的に・時には感情的に最適解を導き出す。つまり、全員で永続する真価を創る集団。さまざまなバックグラウンドを持つ優秀な人材たちが織りなす事業共創は他には味わえない魅力がある。
                    </p>
                    <div class="wrap-view-more  u-fadeInMask js-visible">
                        <a href="/who-we-are" class="btn-view-more">
                            <span>VIEW MORE</span>
                            <span class="view-more">
                                <img class="icon js-clone" src="<?= THEME_URI ?>/images/icons/icon-inner-button.svg"
                                     alt="icon"/>
                            </span>
                        </a>

                    </div>
                </div>
            </div>
        </section>

        <section class="recruit">
            <div class="left-content js-visible">
                <div class="title">
                    <h3 class="u-gradientIn">RECRUIT</h3>
                    <span class="u-fadeInMaskLeft u-fadeInMaskLeftOrangeBg">採用情報</span>
                </div>
                <p class="desc js-visible u-fadeInMask u-fadeInMaskLeftOrangeBg">
                    私たちは本当に良い製品/サービスは永続的に繁栄すると信じています。そしてビジネスとして成立させていくには、クライアントの声に耳を傾け、常に判断し続ける事が必要です。難しい意思決定をすることが多いですが、多くの成長機会が揃っています。マーケティングを武器に一緒に世の中を変え続けませんか？
                </p>
                <div class="wrap-view-more js-visible u-fadeInMask u-fadeInMaskLeftOrangeBg">
                    <a href="/recruit" class="btn-view-more ">
                        <span>VIEW MORE</span>
                        <span class="view-more">
                               <svg class="js-clone" width="30" height="8" viewBox="0 0 30 8" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                            <path d="M1.11426 7H29.0948" stroke="#E45D3E" stroke-linecap="round"/>
                            <path d="M23.0989 1L29.0947 7" stroke="#E45D3E" stroke-linecap="round"/>
                        </svg>
                        </span>
                    </a>
                </div>
            </div>
            <div class="right-content js-visible u-fadeInMask">
                <div class="right-content-image wrap-image-1 js-visible u-fadeInMask u-fadeInPic">
                    <ul class="right-content-slide wrap-image js-clone">
                        <li>
                            <img class="image-item" loading="lazy" src="<?= THEME_URI ?>/images/home/professional-1.png"
                                 alt="recruit">
                        </li>

                        <li>
                            <img class="image-item" loading="lazy" src="<?= THEME_URI ?>/images/home/professional-2.png"
                                 alt="recruit">
                        </li>
                        <li>
                            <img class="image-item" loading="lazy" src="<?= THEME_URI ?>/images/home/professional-3.png"
                                 alt="recruit">
                        </li>
                    </ul>
                </div>
                <div class="right-content-image wrap-image-2 js-visible u-fadeInMask u-fadeInPic">
                    <ul class="right-content-slide wrap-image to-right js-clone">
                        <li>
                            <img class="image-item" loading="lazy" src="<?= THEME_URI ?>/images/whoweare/member-02.jpeg"
                                 alt="recruit">
                        </li>
                        <li>
                            <img class="image-item" loading="lazy" src="<?= THEME_URI ?>/images/whoweare/member-03.jpg"
                                 alt="recruit">
                        </li>

                        <li>
                            <img class="image-item" loading="lazy" src="<?= THEME_URI ?>/images/home/professional-5.png"
                                 alt="recruit">
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <?= get_template_part('template-parts/loop-post-home') ?>
        <?= get_template_part('template-parts/contact/contact-section') ?>

    </div>


<?php get_footer() ?>
