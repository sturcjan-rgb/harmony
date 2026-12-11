<?php
defined('ABSPATH') || exit;

define('HARMONY_THEME_VERSION', '0.1.1');

require_once get_template_directory() . '/inc/site.php';
require_once get_template_directory() . '/inc/nav.php';
require_once get_template_directory() . '/inc/prices.php';
require_once get_template_directory() . '/inc/redirects.php';
require_once get_template_directory() . '/inc/home-photos.php';
require_once get_template_directory() . '/inc/consent.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets']);
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');

    register_nav_menus([
        'primary' => 'Hlavní menu',
        'footer' => 'Patička',
    ]);

    add_image_size('harmony-card', 720, 540, true);
    add_image_size('harmony-portrait', 600, 750, true);
});

add_action('wp_enqueue_scripts', function () {
    $uri = get_template_directory_uri();
    $dir = get_template_directory();

    // Preload hlavních řezů – bez nich problikne systémové písmo.
    add_action('wp_head', function () use ($uri) {
        foreach (['outfit-latin-wght-normal', 'archivo-latin-wght-normal'] as $f) {
            printf('<link rel="preload" href="%s/assets/fonts/%s.woff2" as="font" type="font/woff2" crossorigin>' . "\n", esc_url($uri), esc_attr($f));
        }
    }, 1);

    wp_enqueue_style('harmony-prototype', $uri . '/assets/css/prototype.css', [], filemtime($dir . '/assets/css/prototype.css'));
    wp_enqueue_style('harmony-site', $uri . '/assets/css/site.css', ['harmony-prototype'], filemtime($dir . '/assets/css/site.css'));
    if (is_page('poukazy')) {
        wp_enqueue_style('harmony-voucher', $uri . '/assets/css/voucher.css', ['harmony-site'], filemtime($dir . '/assets/css/voucher.css'));
    }
    wp_enqueue_script('harmony', $uri . '/assets/js/main.js', [], filemtime($dir . '/assets/js/main.js'), true);

    // Plugin má vlastní základní styl rozvrhu – šablona si ho řeší sama.
    add_filter('harmony_load_front_css', '__return_false');
});

/* Úklid hlavičky: emoji, oEmbed, generator. */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');

/* Třídy na <body> pro hlavičku: na úvodní stránce průhledná, jinde plná. */
add_filter('body_class', function ($classes) {
    if (!is_front_page()) {
        $classes[] = 'inner';
    }
    if (harmony_alert_text()) {
        $classes[] = 'has-alert';
    }
    return $classes;
});

/* Výpis novinek: kratší perex. */
add_filter('excerpt_length', fn() => 22);
add_filter('excerpt_more', fn() => '…');

/* Komentáře na webu nepoužíváme (byl jimi jen spam). */
add_filter('comments_open', '__return_false', 20);
add_filter('pings_open', '__return_false', 20);
add_filter('comments_array', '__return_empty_array', 10);

/* Favicon: značka z loga (kapka + lístek) – nahrazuje ikonu webu z Přizpůsobení */
remove_action('wp_head', 'wp_site_icon', 99);
add_action('wp_head', function () {
    $u = get_template_directory_uri() . '/assets/img/';
    echo '<link rel="icon" href="' . esc_url($u . 'favicon.ico') . '" sizes="48x48">' . "\n";
    echo '<link rel="icon" href="' . esc_url($u . 'favicon.svg') . '" type="image/svg+xml">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url($u . 'apple-touch-icon.png') . '">' . "\n";
    echo '<meta name="theme-color" content="#0B3328">' . "\n";
}, 2);
