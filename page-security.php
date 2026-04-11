<?php
/*
Template Name: Security
*/
get_header();
?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <div class="p-privacy">
        <div class="l-container l-container--12">
            <div class="p-privacy-head">
                <div class="c-heading-section js-visible">
                    <p class="c-heading-section__en u-gradientIn">SECURITY</p>
                    <h1 class="c-heading-section__ja u-fadeInMaskLeft">情報セキュリティ基本方針</h1>
                </div>
            </div>
            <div class="p-privacy-lead">
                <p class="c-paragraph">
                    Remain in, Inc.（以下、当社）は、「永続する真価を創る」というVISIONのもと、DAO型スタートアップスタジオとして、経営・事業コンサルティングからデジタルマーケティング、インフルエンサーPRに至るまで、企業の持続的な成長を支援しております。<br>
                    当社の事業において取り扱うお客様の機密情報や当社の情報資産は、新たな価値を共創するための極めて重要な基盤です。<br>
                    これらを事故・災害・犯罪などの脅威から守り、お客様ならびに社会の信頼に応えるべく、以下の方針に基づき全社で情報セキュリティに取り組みます。
                </p>
            </div>
            <div class="p-privacy-body">
                <h3>1.【経営者の責任】</h3>
                <p class="c-paragraph">当社は、経営者主導で組織的かつ継続的に情報セキュリティの改善・向上に努め、社会とビジネスが共に成長できる環境の構築を目指します。</p>
            </div><!-- /p-privacy-body -->

            <div class="p-privacy-body">
                <h3>2.【社内体制の整備】</h3>
                <p class="c-paragraph">当社は、情報セキュリティの維持及び改善のために組織を設置し、情報セキュリティ対策を社内の正式な規則として定めます。</p>
            </div><!-- /p-privacy-body -->

            <div class="p-privacy-body">
                <h3>3.【従業員の取組み】</h3>
                <p class="c-paragraph">当社の従業員は、情報セキュリティのために必要とされる知識、技術を習得し、情報セキュリティへの取り組みを確かなものにします。</p>
            </div><!-- /p-privacy-body -->

            <div class="p-privacy-body">
                <h3>4.【アクセス制御と情報資産の管理】</h3>
                <p class="c-paragraph">当社において、情報へのアクセスは適切な権限を持たせ、業務上必要な者が、必要な情報の閲覧のみが可能となるように体制及びルールを構築すると共に、外部からの不正な侵入を防ぐよう努めます。</p>
            </div><!-- /p-privacy-body -->

            <div class="p-privacy-body">
                <h3>5.【 委託先・パートナーの管理の徹底】</h3>
                <p class="c-paragraph">当社は、事業推進において外部委託等を行う際に必要なセキュリティレベルを確保するため、セキュリティ面における適格性を十分に審査し、外部委託先からの情報漏えい等の防止に努めます。</p>
            </div><!-- /p-privacy-body -->

            <div class="p-privacy-body">
                <h3>6.【 法令及び契約上の要求事項の遵守】</h3>
                <p class="c-paragraph">当社は、情報セキュリティに関わる法令、規制、規範、契約上の義務を遵守するとともに、お客様の期待に応えます。</p>
            </div><!-- /p-privacy-body -->

            <div class="p-privacy-body">
                <h3>7.【 違反及び事故への対応】</h3>
                <p class="c-paragraph">当社は、情報セキュリティに関わる法令違反、契約違反及び事故が発生した場合には適切に対処し、再発防止に努めます。</p>
            </div><!-- /p-privacy-body -->
            <div class="p-privacy-body">
                <p class="c-paragraph" style="text-align:right;">制定日：2026年4月6日<br>Remain in, Inc. 代表取締役 CEO　柴田 侑也</p>
            </div><!-- /p-privacy-body -->

            <div class="p-privacy-foot"><a class="c-link-text" href="<?= home_url() ?>/"><span class="c-link-text__en">トップページへ戻る</span></a></div>
        </div>
    </div>
    <?php get_template_part('template-parts/cta/cm-cta') ?>
<?php endwhile; endif; ?>
<?php get_footer(); ?>