<?php
/**
 * Plugin Name: Harmony – jiu-jitsu do rozvrhu, fotky, skrytí táborů
 * Description: Jednorázově: založí lekce Brazilské jiu-jitsu a Jiu-jitsu pro děti, přidá jejich tréninky do rozvrhu, vloží fotky do stránek Jiu-jitsu a Wellness a skryje zmínku o táborech. Po aktivaci se sám vypne.
 * Version: 1.0
 * Author: Tiptop Studio
 */

defined('ABSPATH') || exit;

function harmony_u1210_att(string $rel): int
{
    $id = attachment_url_to_postid(wp_get_upload_dir()['baseurl'] . '/' . $rel);
    if (!$id) {
        global $wpdb;
        $id = (int) $wpdb->get_var($wpdb->prepare("SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key='_wp_attached_file' AND meta_value=%s LIMIT 1", $rel));
    }
    return (int) $id;
}

function harmony_u1210_imgs(array $rels): string
{
    $out = '';
    foreach ($rels as $rel => $alt) {
        $id = harmony_u1210_att($rel);
        $src = $id ? wp_get_attachment_image_url($id, 'large') : wp_get_upload_dir()['baseurl'] . '/' . $rel;
        $out .= sprintf("\n<p><img class=\"%s\" src=\"%s\" alt=\"%s\"></p>", $id ? 'wp-image-' . $id : '', esc_url($src), esc_attr($alt));
    }
    return $out;
}

function harmony_u1210_class(string $slug, string $title, array $cats, string $short, string $content, string $photo): int
{
    $p = get_page_by_path($slug, OBJECT, 'gym_class');
    $id = $p ? $p->ID : (int) wp_insert_post(['post_type' => 'gym_class', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content]);
    update_post_meta($id, '_harmony_cats', $cats);
    update_post_meta($id, '_harmony_short', $short);
    update_post_meta($id, '_harmony_level', 0);
    if (!has_post_thumbnail($id) && ($att = harmony_u1210_att($photo))) {
        set_post_thumbnail($id, $att);
    }
    return $id;
}

register_activation_hook(__FILE__, function () {
    $log = [];
    $jj = get_page_by_path('jiu-jitsu');
    $more = $jj ? '<p>Vše o trénincích, cenách a seminářích najdete na stránce <a href="' . esc_url(get_permalink($jj)) . '">Brazilské jiu-jitsu</a>.</p>' : '';

    $adult = harmony_u1210_class('brazilske-jiu-jitsu-trenink', 'Brazilské jiu-jitsu', ['boj'], 'Bojové umění na zemi, kde technika a páka vítězí nad silou. Pro nováčky i pokročilé.',
        '<p>Tréninky brazilského jiu-jitsu (BJJ) na tatami ve fight zóně v sále 2. Na první trénink doražte 15–20 minut předem, nebo se ozvěte na 777 622 832. Páteční tréninky a sparringy domlouváme ve WhatsApp skupině.</p>' . $more,
        '2024/10/Brazilske_jiu_jitsu_pisek_harmony_spolecne_foto_brazilian_jiu_jitsu.jpeg');
    $kids = harmony_u1210_class('jiu-jitsu-pro-deti', 'Jiu-jitsu pro děti', ['boj', 'deti'], 'Sebevědomí, sebeobrana, disciplína a respekt. První trénink zdarma.',
        '<p>Brazilské jiu-jitsu pro děti pod vedením zkušeného trenéra. První trénink na zkoušku je zdarma, stačí se nahlásit předem na info@harmonypisek.cz nebo 777 622 832. 2 990 Kč za pololetí (1× týdně), 4 990 Kč (2× týdně).</p>' . $more,
        '2024/01/brazilske_jiu_jitsu_pisek_harmony_robert_keno-4_optimized.jpeg');

    // Rozvrh: přidat, pokud tam jiu-jitsu ještě není
    $sched = get_option('harmony_schedule', []);
    $has = array_filter($sched, fn($r) => in_array((int) ($r['class_id'] ?? 0), [$adult, $kids], true));
    if (!$has) {
        $rows = [
            [[1, 3], '17:00', '18:30', $adult],
            [[5], '15:30', '17:00', $adult],
            [[2], '15:00', '16:00', $kids],
            [[5], '14:30', '15:30', $kids],
        ];
        foreach ($rows as [$days, $start, $end, $cid]) {
            $sched[] = ['id' => 's' . substr(md5(implode(',', $days) . $start . $cid), 0, 10), 'days' => $days, 'start' => $start, 'end' => $end, 'class_id' => $cid, 'room' => 'Sál 2', 'capacity' => 0, 'booking_url' => '', 'trainer' => 0, 'trainer_name' => ''];
        }
        usort($sched, fn($a, $b) => [min($a['days'] ?? [9]), $a['start']] <=> [min($b['days'] ?? [9]), $b['start']]);
        update_option('harmony_schedule', $sched, false);
        $log[] = 'rozvrh: +4 řádky jiu-jitsu';
    }

    // Fotky do stránek (šablona je vytáhne do pásu pod nadpisem)
    $photos = [
        'jiu-jitsu' => [
            '2024/01/brazilske_jiu_jitsu_pisek_harmony_robert_keno-0_optimized.jpeg' => 'Seminář BJJ s Robertem Keňem v Harmony',
            '2024/10/Brazilske_jiu_jitsu_pisek_harmony_spolecne_foto_brazilian_jiu_jitsu.jpeg' => 'Společná fotka po tréninku BJJ',
            '2024/01/brazilske_jiu_jitsu_pisek_harmony_robert_keno-4_optimized.jpeg' => 'Trénink na tatami',
        ],
        'wellness' => [
            '2017/07/sauna.jpg' => 'Finská sauna',
            '2017/07/odpocivarna.jpg' => 'Odpočívárna',
            '2016/11/masaze.jpg' => 'Masáže',
            '2022/10/Solarium_Harmony_Pisek_web.jpg' => 'Solárium',
        ],
    ];
    foreach ($photos as $slug => $imgs) {
        $page = get_page_by_path($slug);
        if ($page && !str_contains($page->post_content, '<img')) {
            wp_update_post(['ID' => $page->ID, 'post_content' => trim(harmony_u1210_imgs($imgs)) . "\n\n" . $page->post_content]);
            $log[] = "fotky: $slug";
        }
    }

    // Tábory zatím skrýt
    if ($deti = get_page_by_path('deti')) {
        $c = str_replace(['přes léto příměstské tábory a ', ' přes léto příměstské tábory,'], ['', ''], $deti->post_content);
        wp_update_post(['ID' => $deti->ID, 'post_content' => $c]);
    }

    update_option('harmony_u1210_log', $log, false);
    add_option('harmony_u1210_deactivate', 1);
});

add_action('admin_init', function () {
    if (get_option('harmony_u1210_deactivate')) {
        delete_option('harmony_u1210_deactivate');
        deactivate_plugins(plugin_basename(__FILE__));
    }
});
