<?php
/**
 * Přesměrování starých adres (301) – aby se při přechodu na nový web neztratilo SEO ani odkazy zvenku.
 *
 * Klíč  = stará cesta bez domény a bez lomítek na krajích ("shop", "o-nas/podporujeme").
 *         Hvězdička na konci = celá skupina ("kalendarakci/*").
 * Hodnota = cíl: slug stránky ("cenik"), kotva na úvodu ("#rozvrh"), "/" = úvod, nebo slug + kotva ("wellness#masaze").
 *
 * Staré slugy článků (např. /seminar-brazilskeho-jiu-jitsu/) přesměrovává sám WordPress, ty tu nejsou.
 * Podrobná tabulka s důvody: projekt Harmony → claude/presmerovani-2026-12-10.md
 */

defined('ABSPATH') || exit;

function harmony_redirect_map(): array
{
    $demo = [
        // demo stránky šablony GymEdge
        'class-2', 'class-3', 'class-grid', 'class-grid-without-pagination', 'class-slider', 'class-slider-2', 'upcoming-class',
        'home-1-onepage', 'home-2', 'home-2-onepage', 'home-3', 'home-3-onepage', 'home-4', 'home-4-onepage', 'home-5', 'home-5-onepage',
        'post-grid', 'post-slider', 'post-slider-2', 'post-slider-3', 'buttons', 'counter', 'section-title', 'bmi-calculator', 'routine',
        'call-to-action-dark', 'call-to-action-light', 'cta-signup', 'cta-discount', 'info-text-1', 'info-text-2', 'info-text-3',
        'testimonial-1', 'testimonial-2', 'product-slider-1', 'product-slider-2', 'sample-page', 'testing', 'menu', 'stranky-sluzeb',
        // e-shop
        'shop', 'cart', 'checkout', 'wishlist',
    ];
    $map = array_fill_keys($demo, '/');

    return array_merge($map, [
        // rozvrh
        'rozvrh-barevny' => '#rozvrh',
        'week-based-schedule' => '#rozvrh',
        'schedule-with-background' => '#rozvrh',
        'schedule-by-class' => '#rozvrh',
        'schedule-style-1' => '#rozvrh',
        'schedule-style-2' => '#rozvrh',
        'schedule-style-3' => '#rozvrh',
        'schedule-style-4' => '#rozvrh',
        // ceníky
        'pricing-table' => 'cenik',
        'letni-cenik' => 'cenik',
        'cenik-ostatni-sluzby' => 'cenik',
        // trenéři
        'trainer' => 'treneri',
        'trainers-2' => 'treneri',
        'trainers-3' => 'treneri',
        'trainers-4' => 'treneri',
        'trainer-2' => 'treneri',
        'trainer-slider-3' => 'treneri',
        'trainer-slider-4' => 'treneri',
        'single-trainer-1' => 'treneri',
        'personal' => 'treneri',
        'zavodnici' => 'treneri',
        'zavodnici-2' => 'treneri',
        // lekce
        'class' => 'cviceni',
        'class/sm-system' => 'cviceni',
        'class/total-body-slow' => 'class/total-body',
        'class/9502' => 'cviceni',
        'class/posilovna' => 'posilovna',
        'class/opengym' => 'posilovna',
        'class/wellness' => 'wellness',
        'class/masaze' => 'wellness#masaze',
        'class/solarium' => 'wellness',
        'stranky-sluzeb/posilovna' => 'posilovna',
        // galerie, kontakt, účet
        'gallery-1' => 'galerie',
        'gallery-2' => 'galerie',
        'contact-us' => 'kontakty',
        'oteviraci-doba' => 'kontakty',
        'my-account' => 'online-rezervace',
        // články v koši / v konceptu
        'novinka-inbody' => 'novinky',
        'cyklo-turistika' => 'novinky',
        'kz' => 'posilovna',
        'streetdance' => 'class/street-dance',
        'vizazistka-v-harmony' => 'class/vizazistka',
        // kalendář akcí (plugin The Events Calendar je pryč)
        'kalendarakci/*' => 'novinky',
        'event/*' => 'novinky',
        'events/*' => 'novinky',
    ]);
}

/** Stará adresa (bez domény) → cílová URL, nebo '' když se nepřesměrovává. Čistá funkce kvůli testům. */
function harmony_redirect_target(string $path, array $query = []): string
{
    // dotazové adresy starých typů obsahu GymEdge (galerie, reference)
    if (isset($query['gym_gallery']) || ($query['post_type'] ?? '') === 'gym_gallery') {
        return harmony_redirect_url('galerie');
    }
    if (isset($query['gym_testimonial']) || ($query['post_type'] ?? '') === 'gym_testimonial') {
        return harmony_redirect_url('/');
    }

    $path = strtolower(trim(rawurldecode($path), '/'));
    if ($path === '') {
        return '';
    }
    $map = harmony_redirect_map();
    if (isset($map[$path])) {
        return harmony_redirect_url($map[$path]);
    }
    foreach ($map as $from => $to) {
        if (str_ends_with($from, '/*') && str_starts_with($path . '/', substr($from, 0, -1))) {
            return harmony_redirect_url($to);
        }
    }
    return '';
}

function harmony_redirect_url(string $to): string
{
    if ($to === '/') {
        return home_url('/');
    }
    if (str_starts_with($to, '#')) {
        return home_url('/') . $to;
    }
    [$slug, $hash] = array_pad(explode('#', $to, 2), 2, '');
    if (str_contains($slug, '/')) {
        // lekce / trenér: class/total-body
        [$type, $name] = explode('/', $slug, 2);
        $pt = ['class' => 'gym_class', 'trainer' => 'gym_trainer'][$type] ?? '';
        $post = $pt ? get_page_by_path($name, OBJECT, $pt) : null;
        $url = $post && $post->post_status === 'publish' ? get_permalink($post) : harmony_link($type === 'class' ? 'cviceni' : 'treneri');
    } else {
        $url = harmony_link($slug);
    }
    return $url . ($hash ? '#' . $hash : '');
}

add_action('template_redirect', function () {
    if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return;
    }
    $uri = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    $base = (string) parse_url(home_url('/'), PHP_URL_PATH);
    if ($base !== '/' && str_starts_with($uri, rtrim($base, '/'))) {
        $uri = substr($uri, strlen(rtrim($base, '/')));
    }

    // jednoduché permalinky (staging): ?page_id=3249 → slug stránky
    if (is_page() && trim($uri, '/') === '') {
        $uri = get_page_uri(get_queried_object_id());
    }

    $to = harmony_redirect_target($uri, $_GET);
    if ($to && untrailingslashit(strtok($to, '#')) !== untrailingslashit(home_url($uri))) {
        wp_safe_redirect($to, 301, 'Harmony');
        exit;
    }
}, 1);

/* Do sitemapy nepatří staré typy obsahu, které se přesměrovávají, ani interní záznamy. */
add_filter('rank_math/sitemap/exclude_post_type', function ($exclude, $type) {
    return in_array($type, ['gym_gallery', 'gym_testimonial', 'harmony_change', 'tribe_events'], true) ? true : $exclude;
}, 10, 2);
