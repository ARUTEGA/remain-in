<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package remian-in
 */

?>
</main><!-- #main -->
<footer id="footer">
    <div class="wrap-content">

        <div class="left-container">
            <div class="wrap-logo">
                <a href="/">
                    <img loading="lazy" src="<?= THEME_URI ?>/images/logo-footer.svg" alt="logo">
                </a>
            </div>
            <table class="table-info">
                <tbody>
                <tr>
                    <td>社名</td>
                    <td>Remain in, Inc. （リメイン イン）</td>
                </tr>
                <tr>
                    <td>資本金</td>
                    <td>7,000,000 円</td>
                </tr>
                <tr>
                    <td>代表取締役</td>
                    <td>柴田 侑也</td>
                </tr>
                <tr>
                    <td>従業員数</td>
                    <td>57名 アルバイト・インターン含む</td>
                </tr>
                <tr>
                    <td>本社所在地</td>
                    <td>〒150-0041　東京都渋谷区神南１丁目６−５<br/>
                        Shibuya WayP 6-4
                    </td>
                </tr>
                <tr>
                    <td>事業内容</td>
                    <td class="multiple-line">
                        <div>
                            <span>コミュニケーション関連の統合的戦略</span>
                            <span>経営・事業コンサルティング</span>
                            <span>インフルエンサーPR</span>
                            <span>デジタルマーケティング</span>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <div class="right-container">
            <div class="wrap-menu">
                <ul>
                    <li>
                        <a href="/vision">
                            <h5>VISION</h5>
                            <span>経営指針</span>
                        </a>
                    </li>
                    <li>
                        <a href="/growth">
                            <h5>SERVICE</h5>
                            <span>事業内容</span>
                        </a>
                        <div class="sub-menu">
                            <a href="/growth"><h6>GROWTH</h6></a>
                            <a href="/marketing"><h6>MARKETING</h6></a>
                        </div>
                    </li>
                    <li>
                        <a href="/cases">
                            <h5>CASE</h5>
                            <span>実績</span>
                        </a>
                    </li>
                  
                    <li>
                        <a href="/who-we-are">
                            <h5>WHO WE ARE</h5>
                            <span>Remain inについて</span>
                        </a>
                    </li>
                    <li>
                        <a href="/recruit">
                            <h5>RECRUIT</h5>
                            <span>採用情報</span>
                        </a>
                    </li>
                    <!-- TODO: Restore blog link when blog page is ready
                    <li>
                        <a href="/blogs">
                            <h5>BLOG</h5>
                            <span>ブログ</span>
                        </a>
                    </li>
                    -->
                    <li>
                        <a href="/news">
                            <h5>NEWS</h5>
                            <span>お知らせ</span>
                        </a>
                    </li>
                    <li>
                        <a href="/contact">
                            <h5>CONTACT</h5>
                            <span>お問い合わせ</span>
                        </a>
                    </li>
                </ul>
            </div>
            <a href="/privacy" class="policy">PRIVACY POLICY</a>
        </div>
    </div>

    <div class="copy-right">
        <div>REMAININ ALL RIGHTS RESERVED.</div>
        <a href="/privacy" class="policy">PRIVACY POLICY</a>
    </div>
</footer>
</div>
</div>
</div>
<?= get_template_part('template-parts/recruite-modal') ?>
<div class="blurLoading d-none" id="blurLoading"></div>
<div class="loader d-none" id="loading"></div>
<script type="text/javascript">
    var BASE_URL = '<?= home_url() ?>';
    var URL_CONTACT_THANK = "<?= get_permalink(get_page_by_path('contact/thank')) ?>"
    var URL_ENTRY_THANK = "<?= get_permalink(get_page_by_path('recruit/thank')) ?>"
</script>
<?php wp_footer() ?>

</body>

</html>