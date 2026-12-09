<?php
defined('ABSPATH') || exit;

/**
 * Ochrana stagingu: pokud web neběží na produkční adrese, neodesílá žádné e-maily
 * (formuláře, notifikace) a v administraci je vidět výrazné upozornění.
 */
function harmony_is_staging(): bool
{
    $home = untrailingslashit(home_url());
    $production = apply_filters('harmony_production_url', 'https://harmonypisek.cz');
    return $home !== $production && $home !== str_replace('://', '://www.', $production);
}

add_action('plugins_loaded', function () {
    if (!harmony_is_staging()) {
        return;
    }

    // Zablokuje veškerou poštu z WordPressu (wp_mail).
    add_filter('pre_wp_mail', '__return_false', 999);
    // Contact Form 7 – formulář se tváří jako odeslaný, ale e-mail nejde.
    add_filter('wpcf7_skip_mail', '__return_true', 999);

    add_action('admin_notices', function () {
        echo '<div class="notice notice-warning"><p><strong>STAGING</strong> – testovací kopie webu. E-maily se neodesílají, změny se neprojeví na harmonypisek.cz.</p></div>';
    });

    add_action('admin_bar_menu', function ($bar) {
        $bar->add_node([
            'id' => 'harmony-staging',
            'title' => 'STAGING',
            'meta' => ['class' => 'harmony-staging-flag'],
        ]);
    }, 1);

    $css = function () {
        echo '<style>#wpadminbar .harmony-staging-flag > .ab-item{background:#d63638!important;color:#fff!important;font-weight:600}</style>';
    };
    add_action('admin_head', $css);
    add_action('wp_head', $css);
});
