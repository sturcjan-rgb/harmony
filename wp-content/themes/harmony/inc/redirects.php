<?php
/**
 * Přesměrování starých adres (301), aby se neztratilo SEO ani odkazy zvenku.
 * Klíč = slug staré stránky (funguje s pěknými i s ?page_id= adresami), hodnota = cíl.
 */

defined('ABSPATH') || exit;

function harmony_redirect_map(): array
{
    return [
        'rozvrh-barevny' => '#rozvrh',
    ];
}

add_action('template_redirect', function () {
    if (!is_page()) {
        return;
    }
    $slug = get_post_field('post_name', get_queried_object_id());
    $map = harmony_redirect_map();
    if (!isset($map[$slug])) {
        return;
    }
    $to = $map[$slug];
    $url = str_starts_with($to, '#') ? home_url('/') . $to : harmony_link($to);
    wp_safe_redirect($url, 301, 'Harmony');
    exit;
});
