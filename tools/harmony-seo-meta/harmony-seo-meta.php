<?php
/**
 * Plugin Name: Harmony – SEO titulky a popisy podstránek
 * Description: Jednorázově nastaví Rank Math titulek, meta popis a hlavní klíčové slovo předělaným podstránkám. Původní hodnoty zálohuje do _harmony_old_seo. U úvodní stránky, ceníku a trenérů jen doplní prázdné. Po aktivaci se sám vypne.
 * Version: 1.0
 * Author: Tiptop Studio
 */

defined('ABSPATH') || exit;

register_activation_hook(__FILE__, function () {
    // slug => [titulek, popis, klíčové slovo, přepsat existující?]
    $seo = [
        'jiu-jitsu' => ['Brazilské jiu-jitsu Písek – tréninky pro dospělé i děti | Harmony', 'BJJ v Písku pro nováčky i pokročilé. Tréninky dospělých Po, St a Pá, dětí Út a Pá na tatami ve fight zóně. První trénink pro děti zdarma.', 'jiu-jitsu Písek', true],
        'wellness' => ['Wellness Písek – finská a parní sauna, masáže, solárium | Harmony', 'Finská a parní sauna, ochlazovací bazének, odpočívárna, masáže a solárium v Harmony Písek. Aktuální otevírací doba wellness a ceny vstupu.', 'sauna Písek', true],
        'posilovna' => ['Posilovna a open gym Písek – stroje Human, funkční zóna | Harmony', 'Posilovna v Písku se stroji Human, kardio zónou a open gymem s fight zónou. Bez rezervace 7 dní v týdnu, první konzultace s trenérem zdarma.', 'posilovna Písek', true],
        'cviceni' => ['Cvičení v Písku – skupinové lekce, posilovna, trenéři | Harmony', 'Přes 30 skupinových lekcí týdně, posilovna a open gym, osobní trenéři a jiu-jitsu v Harmony Písek. Přehled lekcí a aktuální rozvrh.', 'skupinové lekce Písek', true],
        'deti' => ['Sport pro děti Písek – kroužek, jiu-jitsu, Mama & Mimi | Harmony', 'Pohybový kroužek Harmony Sport Kids Academy pro děti 7–13 let, jiu-jitsu pro děti a Mama & Mimi Flow pro maminky s miminky v Písku.', 'kroužek pro děti Písek', true],
        'kontakty' => ['Kontakt a otevírací doba | Harmony Sport & Relax Club Písek', 'Harmony Sport & Relax Club, Gregorova 2599, Písek. Recepce 773 994 994, info@harmonypisek.cz. Aktuální otevírací doba klubu i wellness.', 'Harmony Písek', true],
        'o-nas' => ['O klubu – fitness, lekce a wellness v Písku | Harmony', 'Harmony Sport & Relax Club v Písku: posilovna a open gym, dva sály na skupinové lekce, wellness, masáže a osobní trenéři. Poradíme i začátečníkům.', 'fitness Písek', true],
        'partneri' => ['Partneři a podporovaní sportovci | Harmony Sport & Relax Club Písek', 'Partneři Harmony Písek – BMW CarTec Praha, Cyklošvec, Progress Sportswear, časopisy Motocykl a Velo – a písečtí sportovci, které podporujeme.', 'Harmony Písek partneři', true],
        'galerie' => ['Galerie – posilovna, open gym, sály a wellness | Harmony Písek', 'Fotky z Harmony Sport & Relax Clubu v Písku: posilovna a open gym, sály pro skupinové lekce, wellness, sauna a zázemí klubu.', 'Harmony Písek galerie', true],
        'online-rezervace' => ['Online rezervace lekcí a storno podmínky | Harmony Písek', 'Jak se zaregistrovat a rezervovat lekce online v Harmony Písek: záloha 170 Kč, storno poplatky, náhradníci a rušení lekcí s nízkou účastí.', 'rezervace lekcí Písek', true],
        'treneri' => ['Osobní trenéři a lektoři v Písku | Harmony Sport & Relax Club', 'Osobní trenéři, lektoři skupinových lekcí a masérky Harmony Písek. První konzultace a diagnostika s osobním trenérem zdarma.', 'osobní trenér Písek', false],
        'cenik' => ['Ceník – vstupy, permanentky, členství | Harmony Písek', 'Aktuální ceny Harmony Písek: jednorázové vstupy do posilovny, na lekce a do wellness, permanentky a měsíční členství pro dospělé i studenty.', 'fitness Písek ceník', false],
    ];
    $keys = ['title' => 'rank_math_title', 'desc' => 'rank_math_description', 'kw' => 'rank_math_focus_keyword'];
    $log = [];
    foreach ($seo as $slug => [$title, $desc, $kw, $force]) {
        $page = get_page_by_path($slug);
        if (!$page) {
            $found = get_posts(['post_type' => 'page', 'name' => $slug, 'post_status' => 'publish', 'numberposts' => 1]);
            $page = $found[0] ?? null;
        }
        if (!$page) {
            $log[] = "$slug: nenalezeno";
            continue;
        }
        $old = [];
        foreach ($keys as $k => $meta) {
            $old[$meta] = get_post_meta($page->ID, $meta, true);
        }
        if (!get_post_meta($page->ID, '_harmony_old_seo', true)) {
            update_post_meta($page->ID, '_harmony_old_seo', $old);
        }
        $new = ['rank_math_title' => $title, 'rank_math_description' => $desc, 'rank_math_focus_keyword' => $kw];
        foreach ($new as $meta => $val) {
            if ($force || $old[$meta] === '' || $old[$meta] === false) {
                update_post_meta($page->ID, $meta, $val);
            }
        }
        $log[] = "$slug ({$page->ID})" . ($force ? '' : ' jen prázdné');
    }
    // Poukazy (prototyp) – noindex i v Rank Math
    if ($p = get_page_by_path('poukazy')) {
        update_post_meta($p->ID, 'rank_math_robots', ['noindex', 'nofollow']);
    }
    update_option('harmony_seo_meta_log', $log, false);
    add_option('harmony_seo_meta_deactivate', 1);
});

add_action('admin_init', function () {
    if (get_option('harmony_seo_meta_deactivate')) {
        delete_option('harmony_seo_meta_deactivate');
        deactivate_plugins(plugin_basename(__FILE__));
    }
});
