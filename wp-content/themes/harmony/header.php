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
            <img src="<?php echo esc_url(harmony_site('logo')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="160" height="42">
        </a>
        <?php harmony_nav(); ?>
        <button type="button" class="menu-btn" aria-expanded="false" aria-controls="menu">Menu</button>
        <a class="login" href="<?php echo esc_url(harmony_site('account')); ?>">Přihlásit</a>
        <a class="btn sm" href="<?php echo esc_url(harmony_site('booking')); ?>">Rezervovat</a>
    </div>
</div>

<main id="top">
