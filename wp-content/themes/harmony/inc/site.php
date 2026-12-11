<?php
defined('ABSPATH') || exit;

/* ==========================================================================
 * Údaje o klubu a pomocné funkce šablony
 * ========================================================================== */

function harmony_site(string $key): string
{
    $site = apply_filters('harmony_site', [
        'phone' => '773 994 994',
        'phone_href' => '+420773994994',
        'email' => 'info@harmonypisek.cz',
        'street' => 'Gregorova 2599',
        'city' => '397 01 Písek',
        'map' => 'https://www.google.com/maps/search/?api=1&query=Harmony%20Sport%20%26%20Relax%20Club%2C%20Gregorova%202599%2C%20P%C3%ADsek',
        'facebook' => 'https://www.facebook.com/HarmonySportRelaxClubPisek',
        'instagram' => 'https://www.instagram.com/harmonysportandrelaxclubpisek/',
        'booking' => 'https://memberzone.cz/HARMONYpisek/StudioveHodiny.aspx',
        'account' => 'https://memberzone.cz/HARMONYpisek/Uvod.aspx',
        'operator' => 'Provozovatel IVAN SVATOŠ a.s., IČO 25151673',
        // Údaje dle § 435 OZ (ARES, ověřeno 11. 12. 2026)
        'operator_full' => 'Provozovatel: IVAN SVATOŠ a.s., Palackého 1231, 389 01 Vodňany, IČO 25151673, DIČ CZ25151673, zapsaná v obchodním rejstříku vedeném Krajským soudem v Českých Budějovicích, oddíl B, vložka 774',
        'ga4' => 'G-MELL2S8GTG',
        'logo' => 'https://harmonypisek.cz/wp-content/uploads/2024/03/harmony2024.png',
    ]);
    return $site[$key] ?? '';
}

/**
 * Odkaz na stránku podle její adresy (slug). Funguje i na stagingu s „ošklivými“ adresami.
 * Kotvy na úvodní stránce: harmony_link('#rozvrh').
 */
function harmony_link(string $path): string
{
    if (str_starts_with($path, '#')) {
        return is_front_page() ? $path : home_url('/') . $path;
    }
    if ($path === 'novinky') {
        $posts_page = (int) get_option('page_for_posts');
        if ($posts_page) {
            return get_permalink($posts_page);
        }
    }
    $slug = trim($path, '/');
    $page = get_page_by_path($slug);
    if (!$page && !str_contains($slug, '/')) {
        // podstránka (např. posilovna pod jinou stránkou) – najdi podle slugu
        $found = get_posts(['post_type' => 'page', 'name' => $slug, 'post_status' => 'publish', 'numberposts' => 1]);
        $page = $found[0] ?? null;
    }
    return $page ? get_permalink($page) : home_url('/' . $slug . '/');
}

function harmony_harmony_core_active(): bool
{
    return function_exists('harmony_get_range');
}

/** Pondělí aktuálního týdne (Y-m-d). */
function harmony_week_monday(): string
{
    $today = new DateTimeImmutable(harmony_today(), wp_timezone());
    return $today->modify('-' . ((int) $today->format('N') - 1) . ' days')->format('Y-m-d');
}

/** Minuty od půlnoci z „HH:MM“. */
function harmony_min(string $hm): int
{
    [$h, $m] = array_map('intval', explode(':', $hm . ':0'));
    return $h * 60 + $m;
}

/** CSS třída barvy podle hlavní kategorie lekce. */
function harmony_cat_class(array $cats): string
{
    return $cats ? 'c-' . $cats[0] : 'c-none';
}

/* ==========================================================================
 * Lišta „Pozor, změna“ – dnešní změny v rozvrhu a otevírací době
 * ========================================================================== */

function harmony_alert_text(): string
{
    static $text = null;
    if ($text !== null) {
        return $text;
    }
    $text = '';
    if (!harmony_harmony_core_active()) {
        return $text;
    }

    $today = harmony_today();
    $parts = [];
    foreach (harmony_get_day($today) as $i) {
        $o = $i['original'] ?? [];
        switch ($i['status']) {
            case 'sub':
                $parts[] = sprintf('%s v %s vede %s (záskok).', $i['class'], harmony_t($i['start']), $i['trainer'] ?: 'jiný lektor');
                break;
            case 'cancel':
                $parts[] = sprintf('%s v %s se ruší.', $i['class'], harmony_t($i['start']));
                break;
            case 'move':
                $parts[] = sprintf('%s se přesouvá z %s na %s.', $i['class'], harmony_t($o['start'] ?? ''), harmony_t($i['start']));
                break;
            case 'room':
                $parts[] = sprintf('%s v %s je v sále %s.', $i['class'], harmony_t($i['start']), $i['room']);
                break;
            case 'extra':
                $parts[] = sprintf('Navíc %s v %s.', $i['class'], harmony_t($i['start']));
                break;
        }
    }
    foreach (harmony_get_hours()['places'] as $p) {
        $h = harmony_hours_for($today, $p['key']);
        if ($h['source'] !== 'week') {
            $parts[] = sprintf('%s: %s%s.', $p['name'], harmony_hours_text($h), $h['label'] ? ' (' . $h['label'] . ')' : '');
        }
    }

    if ($parts) {
        $d = new DateTimeImmutable($today, wp_timezone());
        $parts = array_map(fn($p) => preg_replace('/\.\.$/', '.', $p), $parts);
        $text = 'Dnes ' . mb_strtolower(harmony_day_short()[(int) $d->format('N')]) . ' ' . harmony_format_date($today) . ': ' . implode(' ', $parts);
    }
    return $text;
}

/* ==========================================================================
 * Ikony
 * ========================================================================== */

function harmony_icon(string $name): string
{
    $icons = [
        'calendar' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>',
        'phone' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>',
        'user' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>',
    ];
    return $icons[$name] ?? '';
}

/* ==========================================================================
 * Obrázky z obsahu: vytáhnout z textu a vrátit zvlášť (detail lekce)
 * ========================================================================== */

/**
 * @return array{0: string, 1: array<int, array{thumb: string, full: string, alt: string}>}
 */
function harmony_split_images(string $html): array
{
    $images = [];
    if (!class_exists('DOMDocument') || trim($html) === '') {
        return [$html, $images];
    }

    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><div id="harmony-root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    $xp = new DOMXPath($doc);

    foreach (iterator_to_array($xp->query('//img')) as $img) {
        /** @var DOMElement $img */
        $src = $img->getAttribute('src');
        if (!$src || str_contains($src, 'emoji')) {
            continue;
        }
        $thumb = $src;
        $full = $src;
        if (preg_match('/wp-image-(\d+)/', $img->getAttribute('class'), $m)) {
            $thumb = wp_get_attachment_image_url((int) $m[1], 'thumbnail') ?: $src;
            $full = wp_get_attachment_image_url((int) $m[1], 'large') ?: $src;
        }
        $images[] = ['thumb' => $thumb, 'full' => $full, 'alt' => $img->getAttribute('alt')];
        $img->parentNode->removeChild($img);
    }

    // Prázdné obaly po obrázcích (figure, odkazy, odstavce, bloky WPBakery)
    $q = '//*[self::figure or self::a or self::p or self::div or self::span][not(normalize-space()) and not(.//img) and not(.//iframe) and not(.//video) and not(.//input)]';
    for ($pass = 0; $pass < 4; $pass++) {
        $nodes = iterator_to_array($xp->query($q));
        if (!$nodes) {
            break;
        }
        foreach ($nodes as $n) {
            if ($n->getAttribute('id') !== 'harmony-root' && $n->parentNode) {
                $n->parentNode->removeChild($n);
            }
        }
    }

    $root = $doc->getElementById('harmony-root');
    $out = '';
    foreach ($root ? $root->childNodes : [] as $child) {
        $out .= $doc->saveHTML($child);
    }
    return [$out, $images];
}

/** Titulek psaný VELKÝMI PÍSMENY převede na běžný tvar („NOVÝ ROZVRH“ → „Nový rozvrh“). */
function harmony_nice_title(string $t): string
{
    $t = html_entity_decode($t, ENT_QUOTES, 'UTF-8');
    $letters = preg_replace('/[^\p{L}]/u', '', $t);
    if ($letters === '' || mb_strlen($letters) < 4) {
        return $t;
    }
    $upper = preg_replace('/[^\p{Lu}]/u', '', $letters);
    if (mb_strlen($upper) / mb_strlen($letters) < 0.6) {
        return $t;
    }
    $lower = mb_strtolower($t);
    return mb_strtoupper(mb_substr($lower, 0, 1)) . mb_substr($lower, 1);
}

/* ==========================================================================
 * Díly pro podstránky
 * ========================================================================== */

/** Tabulka otevírací doby na aktuální týden (Po–Ne), dnešek a odchylky zvýrazněné. */
function harmony_hours_week_table(string $place = 'klub'): void
{
    if (!harmony_harmony_core_active()) {
        return;
    }
    $today = harmony_today();
    $mon = new DateTimeImmutable(harmony_week_monday(), wp_timezone());
    echo '<table class="hweek">';
    for ($i = 0; $i < 7; $i++) {
        $d = $mon->modify("+{$i} days")->format('Y-m-d');
        $h = harmony_hours_for($d, $place);
        printf(
            '<tr class="%s%s"><th>%s%s</th><td>%s</td></tr>',
            $d === $today ? 'now' : '',
            $h['source'] !== 'week' ? ' special' : '',
            esc_html(harmony_day_names()[$i + 1]),
            $h['label'] ? ' <small>' . esc_html($h['label']) . '</small>' : '',
            esc_html(harmony_hours_text($h))
        );
    }
    echo '</table>';
}

/** Mřížka lidí (trenéři, masérky). */
function harmony_people_grid(array $posts, string $badge = ''): void
{
    if (!$posts) {
        return;
    }
    echo '<div class="people">';
    foreach ($posts as $t) {
        $img = harmony_trainer_photo($t);
        printf(
            '<a class="person%s" href="%s"><span class="pp"%s>%s</span><span class="pb"><span class="pn">%s</span>%s</span></a>',
            $img ? '' : ' no-img',
            esc_url(get_permalink($t)),
            $img ? ' style="background-image:url(\'' . esc_url($img) . '\')"' : '',
            ($badge ? '<span class="badge">' . esc_html($badge) . '</span>' : '') . ($img ? '' : '<span class="ini">' . esc_html(harmony_initials(get_the_title($t))) . '</span>'),
            esc_html(get_the_title($t)),
            ($f = get_post_meta($t->ID, '_harmony_focus', true)) ? '<span class="pf">' . esc_html($f) . '</span>' : ''
        );
    }
    echo '</div>';
}

/** Řádky ceníku podle názvu položek: [['Vstup', 'once', 'Posilovna'], …] → tabulka dospělí / student. */
function harmony_price_table(array $rows): void
{
    if (!function_exists('harmony_get_prices')) {
        return;
    }
    $p = harmony_get_prices();
    echo '<div class="ptab"><div class="pr ph"><span></span><span>Dospělí</span><span>Student / senior</span></div>';
    foreach ($rows as [$label, $group, $match]) {
        foreach ($p[$group] ?? [] as $r) {
            if (str_starts_with(mb_strtolower($r['label']), mb_strtolower($match))) {
                printf(
                    '<div class="pr"><span>%s</span><b>%s%s</b><b>%s%s</b></div>',
                    esc_html($label ?: $r['label']),
                    esc_html(harmony_price($r['adult'])),
                    $group === 'mem' ? '<small>měsíčně</small>' : (!empty($r['adult_note']) ? '<small>' . esc_html($r['adult_note']) . '</small>' : ''),
                    esc_html(harmony_price($r['student'])),
                    $group === 'mem' ? '<small>měsíčně</small>' : (!empty($r['student_note']) ? '<small>' . esc_html($r['student_note']) . '</small>' : '')
                );
                break;
            }
        }
    }
    echo '</div>';
}

/** Čísla pro „fakta“ pod nadpisem: [['199 Kč', 'vstup na 2 hodiny'], …] */
function harmony_facts(array $facts): void
{
    echo '<div class="facts">';
    foreach ($facts as [$b, $t]) {
        printf('<div><b>%s</b>%s</div>', esc_html($b), esc_html($t));
    }
    echo '</div>';
}

/** Hlavička podstránky ve stylu detailu lekce. */
function harmony_sub_hero(string $title, string $lead, array $facts = [], string $crumb = ''): void
{
    echo '<section class="lhero"><div class="wrap">';
    printf('<p class="crumb"><a href="%s">Úvod</a> / %s</p>', esc_url(home_url('/')), $crumb ?: esc_html($title));
    printf('<h1>%s</h1>', esc_html($title));
    if ($lead) {
        printf('<p class="lead">%s</p>', esc_html($lead));
    }
    if ($facts) {
        harmony_facts($facts);
    }
    echo '</div></section>';
}

/**
 * Zbytky po WPBakery / starém tématu: [vc_row]…[/vc_row] apod. Značky odstraníme, obsah uvnitř zůstane.
 * Obrázky z [vc_single_image image="123"] převedeme na <img>.
 */
add_filter('the_content', function (string $c): string {
    if (!str_contains($c, '[vc_') && !str_contains($c, '[/vc_')) {
        return $c;
    }
    $c = preg_replace_callback('~\[vc_single_image[^\]]*image="(\d+)"[^\]]*\]~', fn($m) => wp_get_attachment_image((int) $m[1], 'large'), $c);
    $c = preg_replace('~\[/?(vc_|gym_|rs_|layerslider|ultimate_|ult_|bsf-)[^\]]*\]~', '', $c);
    return $c;
}, 9);

/** Profilovka trenéra – URL, nebo '' když žádná není nebo je to zástupný obrázek (silueta z fotobanky apod.). */
function harmony_trainer_photo($t, string $size = 'harmony-portrait'): string
{
    $id = get_post_thumbnail_id($t);
    if (!$id) {
        return '';
    }
    $file = (string) get_post_meta($id, '_wp_attached_file', true);
    if (preg_match('~silhouette|placeholder|avatar|no-?image|shutterstock|\d{3}nw-\d+~i', $file)) {
        return '';
    }
    $path = get_attached_file($id);
    if (!$path || !file_exists($path)) {
        return ''; // soubor na serveru chybí
    }
    return (string) wp_get_attachment_image_url($id, $size);
}

/** Iniciály ze jména („Bc. Iva Kroupová“ → „IK“). */
function harmony_initials(string $name): string
{
    $words = array_values(array_filter(preg_split('/\s+/', $name), fn($w) => !str_ends_with($w, '.')));
    return mb_strtoupper(implode('', array_map(fn($w) => mb_substr($w, 0, 1), array_slice($words, 0, 2))));
}

/** Obsah stránky bez obrázků + pás fotek z nich (fotky se mění v editoru stránky). */
function harmony_content_with_band(): array
{
    [$body, $images] = harmony_split_images(apply_filters('the_content', get_the_content()));
    return [$body, array_slice($images, 0, 4)];
}

function harmony_photo_band(array $images): void
{
    if (!$images) {
        return;
    }
    printf('<div class="pband n%d">', count($images));
    foreach ($images as $im) {
        printf('<a href="%s" class="pb-i"><img src="%s" alt="%s" loading="lazy"></a>', esc_url($im['full']), esc_url($im['full']), esc_attr($im['alt']));
    }
    echo '</div>';
}

/** Fotky galerie klubu (gym_gallery): [fotky, použité kategorie slug => název]. */
function harmony_gallery_photos(): array
{
    $items = get_posts(['post_type' => 'gym_gallery', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'menu_order date', 'order' => 'DESC']);
    $tax = taxonomy_exists('gym_gallery_category') ? 'gym_gallery_category' : '';
    $photos = [];
    $used = [];
    foreach ($items as $it) {
        $id = get_post_thumbnail_id($it);
        $file = $id ? get_attached_file($id) : '';
        if (!$id || !$file || !file_exists($file)) {
            continue; // chybí obrázek nebo soubor na disku
        }
        $terms = $tax ? wp_get_post_terms($it->ID, $tax) : [];
        $slugs = [];
        foreach (is_array($terms) ? $terms : [] as $t) {
            $slugs[] = $t->slug;
            $used[$t->slug] = $t->name;
        }
        $photos[] = [
            'thumb' => wp_get_attachment_image_url($id, 'harmony-card') ?: wp_get_attachment_image_url($id, 'large'),
            'full' => wp_get_attachment_image_url($id, 'large'),
            'alt' => get_the_title($it),
            'cats' => $slugs,
        ];
    }
    return [$photos, $used];
}

/** Kotvy u nadpisů v obsahu stránek (např. #open-gym, #solarium) – pro odkazy z menu. */
add_filter('the_content', function (string $c): string {
    if (!is_page()) {
        return $c;
    }
    return preg_replace_callback('~<(h[23])(?![^>]*\bid=)([^>]*)>(.*?)</\1>~is', function ($m) {
        $id = sanitize_title(wp_strip_all_tags($m[3]));
        return $id ? "<{$m[1]} id=\"{$id}\"{$m[2]}>{$m[3]}</{$m[1]}>" : $m[0];
    }, $c);
}, 20);

/**
 * Stav klubu pro krátký proužek: ['Otevřeno', 'dnes do 21:00'] / ['Otevíráme', 'dnes v 8:00'] / ['Otevíráme', 'zítra v 6:15'].
 * Počítá se svátky a výjimkami (harmony_hours_for).
 */
function harmony_open_label(string $place = 'klub'): array
{
    if (!harmony_harmony_core_active()) {
        return ['Otevřeno', '7 dní v týdnu'];
    }
    $now = wp_date('H:i');
    $start = new DateTimeImmutable(harmony_today(), wp_timezone());
    $na = [1 => 'v pondělí', 'v úterý', 've středu', 've čtvrtek', 'v pátek', 'v sobotu', 'v neděli'];
    for ($i = 0; $i <= 7; $i++) {
        $d = $start->modify("+{$i} days")->format('Y-m-d');
        foreach (harmony_ranges(harmony_hours_for($d, $place)) as [$a, $b]) {
            if ($i === 0 && $now >= $a && $now < $b) {
                return ['Otevřeno', 'dnes do ' . harmony_t($b)];
            }
            if ($i > 0 || $now < $a) {
                $when = $i === 0 ? 'dnes' : ($i === 1 ? 'zítra' : $na[harmony_weekday($d)]);
                return ['Otevíráme', $when . ' v ' . harmony_t($a)];
            }
        }
    }
    return ['Otevřeno', '7 dní v týdnu'];
}

/**
 * Odkazy v obsahu stránek psané jako href="/slug/" (např. /vop/) převede na skutečnou adresu stránky –
 * funguje tak na stagingu (/tiptop, ?page_id=) i na ostrém webu.
 */
add_filter('the_content', function (string $c): string {
    return preg_replace_callback('~href="/([a-z0-9-]+)/(#[^"]*)?"~', function ($m) {
        $p = get_page_by_path($m[1]);
        return $p ? 'href="' . esc_url(get_permalink($p) . ($m[2] ?? '')) . '"' : $m[0];
    }, $c);
}, 30);
