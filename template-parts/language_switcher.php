<?php

$array = trp_custom_language_switcher();
$home = get_home_url();
$url = str_replace('/en', '', $home);
$classJP = 'active';
$classEn = '';
if (strpos(get_home_url(), '/en')) {
    $classJP = '';
    $classEn = 'active';
}
?>
<?php if ( apply_filters( 'trp_allow_tp_to_run', true ) ){ ?>
    <div class="wrap-locale" data-no-translation>
        <a href="<?= $url ?>"  class="<?= $classJP ?>">JP</a>
        <div class="line"></div>
        <a href="<?= $url ?>/en" class="<?= $classEn ?>">EN</a>
    </div>
<?php } ?>
