<?php
/*
Template Name: Page Whoweare
*/
get_header();
?>

<div id="page-whoweare">
  <section class="support">
    <div class="wrap-title js-visible">
      <div class="inner ">
        <img class="image" loading="lazy" src="<?= THEME_URI ?>/images/icons/icon-path-gradient.svg" alt="icon">
        <span class="u-gradientIn">WHO WE ARE</span>
      </div>
      <h3 class="u-fadeInMaskLeft">Remain inについて</h3>
    </div>
    <div class="wrap-content js-visible">
      <h6 class="u-fadeInMask">
        無限の可能性の中から、<br />
        "真の価値"を導き、生み出す。
      </h6>
      <div class="wrap-text u-fadeInMask">
        <p>無限の可能性から"真の価値"を導き、存在意義を生み出す。</p><br />
        <p>静寂の水面に投じられた石のように、マーケティングは波紋を広げ、世界を変えていく力を持っている。</p><br />
        <p>我々はその無限の力を信じ、顧客のビジネスを成長させ、さらに社会にインパクトを与える存在を目指している。</p>
        <p>大胆でユニークな発想とロジカルな思考を掛け合わせた唯一無二のマーケティングソリューションを創り上げる。</p>
        <p>我々は変化の激しい時代の中でも果敢に挑み続け、新たな可能性へと昇華させる。</p><br />
        <p>その過程が企業・ブランド・個人への知見資産と関係資産となり、その集合知をもって社会にそして世界に "真の価値" を発信し続ける。</p>
        <p>他の誰でもない、すべての答えをRemain inが導き、生み出していく。</p>
      </div>
    </div>
  </section>

  <section class="banner">
    <img class="image" loading="lazy" src="<?= THEME_URI ?>/images/whoweare/banner.jpg" alt="banner">
  </section>

  <section class="member">
    <div class="wrap-title js-visible">
      <h3 class="u-gradientIn">MEMBERS</h3>
      <span class="u-fadeInMaskLeft">役員紹介</span>
    </div>
    <div class="accordion accordion-pc" id="accordion-wrapper">
      <div class="wrap-card-member">
        <div class="card-member js-visible u-fadeInMask u-fadeInPic">
          <img class="image" loading="lazy" src="<?= THEME_URI ?>/images/whoweare/member-01.jpeg" alt="member">
          <p class="position">代表取締役 CEO</p>
          <div class="member-footer" data-bs-toggle="collapse" data-bs-target="#collapse-member-1"
            aria-controls="collapse-member-1">
            <p class="name">柴田 侑也</p>
            <div class="wrap-icon">
              <svg class="icon-open" xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17"
                fill="none">
                <path
                  d="M8 16.5996C12.4183 16.5996 16 13.0179 16 8.59961C16 4.18133 12.4183 0.599609 8 0.599609C3.58172 0.599609 0 4.18133 0 8.59961C0 13.0179 3.58172 16.5996 8 16.5996Z"
                  fill="#E45E3E" />
                <path d="M4.79297 8.61719H11.248" stroke="white" stroke-linecap="round" />
                <path d="M8.01953 5.39062V11.8456" stroke="white" stroke-linecap="round" />
              </svg>
              <svg class="icon-close" xmlns="http://www.w3.org/2000/svg" width="39" height="39" viewBox="0 0 39 39"
                fill="none">
                <path
                  d="M19 38.5996C29.4934 38.5996 38 30.093 38 19.5996C38 9.1062 29.4934 0.599609 19 0.599609C8.50659 0.599609 0 9.1062 0 19.5996C0 30.093 8.50659 38.5996 19 38.5996Z"
                  fill="#E45E3E" />
                <path d="M15.793 19.6191H22.248" stroke="white" stroke-linecap="round" />
              </svg>
            </div>
          </div>
        </div>
        <!-- <div class="card-member">
          <img class="image" loading="lazy" src="<?= THEME_URI ?>/images/whoweare/member-02.jpeg" alt="member">
          <p class="position">執行役員 CMO</p>
          <div class="member-footer" data-bs-toggle="collapse" data-bs-target="#collapse-member-2" aria-expanded="false"
            aria-controls="collapse-member-2">
            <p class="name">山口大輝</p>
            <div class="wrap-icon">
              <svg class="icon-open" xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17"
                fill="none">
                <path
                  d="M8 16.5996C12.4183 16.5996 16 13.0179 16 8.59961C16 4.18133 12.4183 0.599609 8 0.599609C3.58172 0.599609 0 4.18133 0 8.59961C0 13.0179 3.58172 16.5996 8 16.5996Z"
                  fill="#E45E3E" />
                <path d="M4.79297 8.61719H11.248" stroke="white" stroke-linecap="round" />
                <path d="M8.01953 5.39062V11.8456" stroke="white" stroke-linecap="round" />
              </svg>
              <svg class="icon-close" xmlns="http://www.w3.org/2000/svg" width="39" height="39" viewBox="0 0 39 39"
                fill="none">
                <path
                  d="M19 38.5996C29.4934 38.5996 38 30.093 38 19.5996C38 9.1062 29.4934 0.599609 19 0.599609C8.50659 0.599609 0 9.1062 0 19.5996C0 30.093 8.50659 38.5996 19 38.5996Z"
                  fill="#E45E3E" />
                <path d="M15.793 19.6191H22.248" stroke="white" stroke-linecap="round" />
              </svg>
            </div>
          </div>
        </div>
        <div class="card-member">
          <img class="image" loading="lazy" src="<?= THEME_URI ?>/images/whoweare/member-03.jpg" alt="member">
          <p class="position">執行役員 CMO</p>
          <div class="member-footer" data-bs-toggle="collapse" data-bs-target="#collapse-member-3" aria-expanded="false"
            aria-controls="collapse-member-3">
            <p class="name">山口大輝</p>
            <div class="wrap-icon">
              <svg class="icon-open" xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17"
                fill="none">
                <path
                  d="M8 16.5996C12.4183 16.5996 16 13.0179 16 8.59961C16 4.18133 12.4183 0.599609 8 0.599609C3.58172 0.599609 0 4.18133 0 8.59961C0 13.0179 3.58172 16.5996 8 16.5996Z"
                  fill="#E45E3E" />
                <path d="M4.79297 8.61719H11.248" stroke="white" stroke-linecap="round" />
                <path d="M8.01953 5.39062V11.8456" stroke="white" stroke-linecap="round" />
              </svg>
              <svg class="icon-close" xmlns="http://www.w3.org/2000/svg" width="39" height="39" viewBox="0 0 39 39"
                fill="none">
                <path
                  d="M19 38.5996C29.4934 38.5996 38 30.093 38 19.5996C38 9.1062 29.4934 0.599609 19 0.599609C8.50659 0.599609 0 9.1062 0 19.5996C0 30.093 8.50659 38.5996 19 38.5996Z"
                  fill="#E45E3E" />
                <path d="M15.793 19.6191H22.248" stroke="white" stroke-linecap="round" />
              </svg>
            </div>
          </div>
        </div>
        <div class="card-member">
          <img class="image" loading="lazy" src="<?= THEME_URI ?>/images/whoweare/member-03.jpg" alt="member">
          <p class="position">代表取締役 CEO</p>
          <div class="member-footer" data-bs-toggle="collapse" data-bs-target="#collapse-member-4" aria-expanded="false"
            aria-controls="collapse-member-4">
            <p class="name">大川裕也</p>
            <div class="wrap-icon">
              <svg class="icon-open" xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17"
                fill="none">
                <path
                  d="M8 16.5996C12.4183 16.5996 16 13.0179 16 8.59961C16 4.18133 12.4183 0.599609 8 0.599609C3.58172 0.599609 0 4.18133 0 8.59961C0 13.0179 3.58172 16.5996 8 16.5996Z"
                  fill="#E45E3E" />
                <path d="M4.79297 8.61719H11.248" stroke="white" stroke-linecap="round" />
                <path d="M8.01953 5.39062V11.8456" stroke="white" stroke-linecap="round" />
              </svg>
              <svg class="icon-close" xmlns="http://www.w3.org/2000/svg" width="39" height="39" viewBox="0 0 39 39"
                fill="none">
                <path
                  d="M19 38.5996C29.4934 38.5996 38 30.093 38 19.5996C38 9.1062 29.4934 0.599609 19 0.599609C8.50659 0.599609 0 9.1062 0 19.5996C0 30.093 8.50659 38.5996 19 38.5996Z"
                  fill="#E45E3E" />
                <path d="M15.793 19.6191H22.248" stroke="white" stroke-linecap="round" />
              </svg>
            </div>
          </div>
        </div> -->
      </div>

      <div class="wrap-collapse">
        <div id="collapse-member-1" class="accordion-collapse collapse" data-bs-parent="#accordion-wrapper">
          <div class="accordion-body">
            ミズーリ州立大学卒業後、株式会社電通にてマーケティング戦略設計からメディアバイイングまで総合的にプロデュースする統合戦略プランナーとして、国内〜グローバルまで幅広い業種のクライアントを担当。<br />
            2023年11月、Remain in,Inc 代表取締役CEOに就任。
          </div>
        </div>
        <!-- <div id="collapse-member-2" class="accordion-collapse collapse" data-bs-parent="#accordion-wrapper">
          <div class="accordion-body">
            Content here, content here. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor
            incididunt ut labore et dolore magna aliqua. <br />
            Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
            Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
          </div>
        </div>
        <div id="collapse-member-3" class="accordion-collapse collapse" data-bs-parent="#accordion-wrapper">
          <div class="accordion-body">
            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
            industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and
            scrambled it to make a type specimen book.
            <br />
            It has survived not only five centuries, but also the leap into electronic typesetting, remaining
            essentially unchanged.
          </div>
        </div>
        <div id="collapse-member-4" class="accordion-collapse collapse" data-bs-parent="#accordion-wrapper">
          <div class="accordion-body">
            All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this
            the first true generator on the Internet.
            <br />
            It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to
            generate Lorem Ipsum which looks reasonable.
          </div>
        </div> -->
      </div>
    </div>

    <div class="wrap-card-member-sp">
      <div class="card-member">
        <img class="image" loading="lazy" src="<?= THEME_URI ?>/images/whoweare/member-01.jpeg" alt="member">
        <p class="position">代表取締役 CEO</p>
        <div class="member-footer" data-bs-toggle="collapse" data-bs-target="#collapse-sp-member-1"
          aria-controls="collapse-sp-member-1">
          <p class="name">柴田 侑也</p>
          <div class="wrap-icon">
            <svg class="icon-open" xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17"
              fill="none">
              <path
                d="M8 16.5996C12.4183 16.5996 16 13.0179 16 8.59961C16 4.18133 12.4183 0.599609 8 0.599609C3.58172 0.599609 0 4.18133 0 8.59961C0 13.0179 3.58172 16.5996 8 16.5996Z"
                fill="#E45E3E" />
              <path d="M4.79297 8.61719H11.248" stroke="white" stroke-linecap="round" />
              <path d="M8.01953 5.39062V11.8456" stroke="white" stroke-linecap="round" />
            </svg>
            <svg class="icon-close" xmlns="http://www.w3.org/2000/svg" width="39" height="39" viewBox="0 0 39 39"
              fill="none">
              <path
                d="M19 38.5996C29.4934 38.5996 38 30.093 38 19.5996C38 9.1062 29.4934 0.599609 19 0.599609C8.50659 0.599609 0 9.1062 0 19.5996C0 30.093 8.50659 38.5996 19 38.5996Z"
                fill="#E45E3E" />
              <path d="M15.793 19.6191H22.248" stroke="white" stroke-linecap="round" />
            </svg>
          </div>
        </div>
        <div id="collapse-sp-member-1" class="collapse collapse-body">
          <div class="accordion-body">
            ミズーリ州立大学卒業後、株式会社電通にてマーケティング戦略設計からメディアバイイングまで総合的にプロデュースする統合戦略プランナーとして、国内〜グローバルまで幅広い業種のクライアントを担当。<br />
            2023年11月、Remain in,Inc 代表取締役CEOに就任。
          </div>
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
        <span>VIEW MORE</span>
        <a href="/recruit" class="btn-view-more view-more">
          <svg class="js-clone" width="30" height="8" viewBox="0 0 30 8" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1.11426 7H29.0948" stroke="#E45D3E" stroke-linecap="round" />
            <path d="M23.0989 1L29.0947 7" stroke="#E45D3E" stroke-linecap="round" />
          </svg>
        </a>
      </div>
    </div>
    <div class="right-content js-visible u-fadeInMask">
      <div class="right-content-image wrap-image-1 js-visible u-fadeInMask u-fadeInPic">
        <div class="right-content-slide wrap-image js-clone">
          <img class="image-item" loading="lazy" src="<?= THEME_URI ?>/images/home/professional-1.png" alt="recruit">
          <img class="image-item" loading="lazy" src="<?= THEME_URI ?>/images/home/professional-2.png" alt="recruit">
          <img class="image-item" loading="lazy" src="<?= THEME_URI ?>/images/home/professional-3.png" alt="recruit">
        </div>
      </div>
      <div class="right-content-image wrap-image-2 js-visible u-fadeInMask u-fadeInPic">
        <div class="right-content-slide wrap-image to-right js-clone">
          <img class="image-item" loading="lazy" src="<?= THEME_URI ?>/images/whoweare/member-02.jpeg" alt="recruit">
          <img class="image-item" loading="lazy" src="<?= THEME_URI ?>/images/whoweare/member-03.jpg" alt="recruit">
          <img class="image-item" loading="lazy" src="<?= THEME_URI ?>/images/home/professional-5.png" alt="recruit">
        </div>
      </div>
    </div>
  </section>
</div>

<?php get_footer() ?>