<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#top">Přeskočit na obsah</a>

<div id="hdr" class="<?php echo is_front_page() ? '' : 'solid'; ?>">
    <?php if ($alert = harmony_alert_text()) : ?>
        <div class="alert" id="alert" role="status">
            <div class="wrap">
                <b>Pozor, změna</b>
                <p><?php echo esc_html($alert); ?></p>
                <a href="<?php echo esc_url(harmony_link('#rozvrh')); ?>">Rozvrh</a>
                <button type="button" aria-label="Zavřít oznámení" id="alertClose">×</button>
            </div>
        </div>
    <?php endif; ?>
    <div class="wrap nav">
        <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">
            <img class="logo-neg" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/harmony-logo-negativ.svg'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="131" height="42">
            <img class="logo-pos" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/harmony-logo.svg'); ?>" alt="" aria-hidden="true" width="131" height="42">
        </a>
        <?php harmony_nav(); ?>
        <button type="button" class="menu-btn" aria-expanded="false" aria-controls="menu">Menu</button>
        <a class="btn sm btn-acc" href="<?php echo esc_url(harmony_site('account')); ?>"><small>Můj účet</small>Rezervovat</a>
    </div>
</div>

<main id="top">
