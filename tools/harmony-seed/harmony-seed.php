<?php
/**
 * Plugin Name: Harmony – jednorázové naplnění dat
 * Description: Naplní rozvrh (podle memberzone k 9. 12. 2026), otevírací dobu, kategorie lekcí a osobní trenéry. Po aktivaci se sám vypne – pak ho smažte.
 * Version: 1.0
 * Author: Tiptop Studio
 */

defined('ABSPATH') || exit;

register_activation_hook(__FILE__, function () {
    if (!function_exists('harmony_get_schedule')) {
        wp_die('Nejdřív aktivujte plugin Harmony Core.');
    }
    $log = [];

    $find = function (string $type, string $title) {
        global $wpdb;
        return (int) $wpdb->get_var($wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_status = 'publish' AND LOWER(post_title) = LOWER(%s) ORDER BY ID LIMIT 1",
            $type,
            $title
        ));
    };

    /* --- Lekce: kategorie, náročnost, popis (chybějící založit) --- */
    $classes = [
        'Zdravá záda' => [['mind'], 1, 'Úleva pro záda, mobilita páteře a protažení.'],
        'Problémové partie' => [['sila', 'cardio'], 2, 'Zpevnění břicha, stehen a hýždí.'],
        'Pilates' => [['mind', 'sila'], 1, 'Hluboký stabilizační systém, dech a držení těla.'],
        'Kruhový trénink' => [['sila', 'cardio'], 3, 'Stanoviště v open gymu, střídání zátěže a pauz.'],
        'Total Body' => [['sila', 'cardio'], 2, 'Celé tělo za hodinu: síla i kondice.'],
        'Zdravé cvičení' => [['mind'], 1, 'Klidné tempo, stabilita a koordinace. Vede rehabilitační lektorka.'],
        'Jumping' => [['cardio'], 2, 'Skákání na trampolínách v rytmu hudby. Šetrné ke kloubům.'],
        'BARRE' => [['sila', 'mind'], 2, 'Prvky baletu, pilates a posilování u tyče.'],
        'Spinning' => [['cardio'], 2, 'Jízda na kole ve skupině, tempo si řídíte sami.'],
        'Power Jóga' => [['mind', 'sila'], 2, 'Dynamická jóga pro sílu i protažení.'],
        'Power Pilates' => [['mind', 'sila'], 2, 'Dynamičtější pilates s větší zátěží.'],
        'Bodyform' => [['sila'], 2, 'Posilování s vlastní vahou a pomůckami.'],
        'Ranní BALL PILATES' => [['mind', 'sila'], 1, 'Ranní pilates s velkým míčem.'],
        'Břicho/Hýždě' => [['sila'], 2, 'Cílené posílení středu těla a hýždí.'],
        'SM Systém' => [['mind'], 1, 'Spirální stabilizace páteře podle MUDr. Smíška.'],
    ];
    $cid = [];
    foreach ($classes as $title => [$cats, $level, $short]) {
        $id = $find('gym_class', $title);
        if (!$id) {
            $id = wp_insert_post(['post_type' => 'gym_class', 'post_status' => 'publish', 'post_title' => $title, 'post_content' => $short]);
            $log[] = "Založena lekce: $title";
        }
        update_post_meta($id, '_harmony_cats', $cats);
        update_post_meta($id, '_harmony_level', $level);
        update_post_meta($id, '_harmony_short', $short);
        $cid[$title] = $id;
    }

    /* --- Lektoři: jména z memberzone → profily trenérů (kde existují) --- */
    $trainers = [
        'Lucka K.' => 'Lucka K.', 'Míša S.' => 'Míša Segečová', 'Klárka H.' => 'Klára Handrejchová',
        'Naty' => 'Naty V.', 'Lucka S.' => 'Lucka S.', 'Petra' => 'Peťa Ř.', 'Bára Ž.' => 'Barča Ž.', 'Edit B.' => 'Edita Bendová',
    ];
    $tr = function (string $name) use ($trainers, $find) {
        $id = isset($trainers[$name]) ? $find('gym_trainer', $trainers[$name]) : 0;
        return $id ? ['trainer_id' => $id, 'trainer_name' => ''] : ['trainer_id' => 0, 'trainer_name' => $name];
    };

    /* --- Týdenní rozvrh (memberzone, týden 9.–16. 12. 2026) --- */
    // [dny, od, do, lekce, lektor, sál]
    $rows = [
        [[1], '08:30', '09:25', 'Zdravá záda', 'Eliška G.', 'Sál 1'],
        [[1], '17:00', '17:55', 'Problémové partie', 'Edit B.', 'Sál 1'],
        [[1], '18:00', '18:55', 'Pilates', 'Jana D.', 'Sál 1'],
        [[1], '18:10', '19:05', 'Kruhový trénink', 'Vítek', 'Open gym'],
        [[1], '19:10', '20:05', 'Kruhový trénink', 'Vítek', 'Open gym'],
        [[2, 4], '08:00', '08:55', 'Total Body', 'Lucka K.', 'Sál 1'],
        [[2], '09:00', '09:55', 'Zdravé cvičení', 'Julie Č.', 'Sál 1'],
        [[2], '16:00', '16:55', 'Total Body', 'Míša S.', 'Sál 1'],
        [[2], '17:00', '17:55', 'Jumping', 'Míša S.', 'Sál 2'],
        [[2], '17:00', '17:55', 'BARRE', 'Lucka K.', 'Sál 1'],
        [[2], '18:00', '18:55', 'Spinning', 'Jitka D.', 'Sál 2'],
        [[2], '18:00', '18:55', 'Pilates', 'Klárka H.', 'Sál 1'],
        [[2], '19:00', '19:55', 'Power Jóga', 'Jitka D.', 'Sál 1'],
        [[3], '08:30', '09:25', 'Zdravé cvičení', 'Julie Č.', 'Sál 1'],
        [[3], '16:00', '16:55', 'Pilates', 'Eliška G.', 'Sál 1'],
        [[3], '17:00', '17:55', 'Power Pilates', 'Naty', 'Sál 1'],
        [[3], '18:00', '18:55', 'Bodyform', 'Klárka H.', 'Sál 1'],
        [[4], '16:00', '16:55', 'Zdravá záda', 'Jana D.', 'Sál 1'],
        [[4], '17:00', '17:55', 'Total Body', 'Naty', 'Sál 1'],
        [[4], '17:00', '17:55', 'Kruhový trénink', 'Vítek', 'Sál 2'],
        [[4], '18:00', '18:55', 'Pilates', 'Hanka H.', 'Sál 1'],
        [[4], '18:00', '19:00', 'BARRE', 'Lucka S.', 'Sál 2'],
        [[4], '18:10', '19:05', 'Kruhový trénink', 'Vítek', 'Sál 2'],
        [[4], '19:10', '20:05', 'Kruhový trénink', 'Vítek', 'Sál 2'],
        [[5], '08:00', '08:55', 'Ranní BALL PILATES', 'Lucka K.', 'Sál 1'],
        [[5], '16:00', '16:55', 'Zdravé cvičení', 'Julie Č.', 'Sál 1'],
        [[5], '17:00', '17:55', 'Total Body', 'Petra', 'Sál 1'],
        [[5], '17:10', '18:05', 'Jumping', 'Bára Ž.', 'Sál 2'],
        [[5], '18:00', '18:55', 'Total Body', 'Petra', 'Sál 1'],
        [[7], '17:00', '17:55', 'Jumping', 'Klárka H.', 'Sál 2'],
        [[7], '18:00', '18:55', 'Břicho/Hýždě', 'Jana D.', 'Sál 1'],
    ];
    $schedule = [];
    $slotId = [];
    foreach ($rows as [$days, $start, $end, $class, $who, $room]) {
        $id = 's' . substr(md5(implode(',', $days) . $start . $class . $room), 0, 10);
        $schedule[] = array_merge([
            'id' => $id, 'days' => $days, 'start' => $start, 'end' => $end,
            'class_id' => $cid[$class] ?? 0, 'room' => $room, 'capacity' => $class === 'Spinning' ? 12 : ($class === 'BARRE' ? 15 : 20), 'booking_url' => '',
        ], $tr($who));
        $slotId[implode(',', $days) . ' ' . $start . ' ' . $class . ' ' . $room] = $id;
    }
    update_option('harmony_schedule', $schedule, false);
    update_option('harmony_rooms', ['Sál 1', 'Sál 2', 'Open gym'], false);
    $log[] = 'Rozvrh: ' . count($schedule) . ' řádků';

    /* --- Otevírací doba (současný web) a wellness (+ saunové termíny z memberzone) --- */
    $d = fn($o, $c, $o2 = '', $c2 = '', $note = '', $closed = false) => ['closed' => $closed, 'open' => $o, 'close' => $c, 'open2' => $o2, 'close2' => $c2, 'note' => $note];
    $club = [1 => $d('06:15', '21:00'), 2 => $d('06:15', '21:00'), 3 => $d('06:15', '21:00'), 4 => $d('06:15', '21:00'), 5 => $d('06:15', '20:00'), 6 => $d('08:00', '13:00', '16:00', '20:00'), 7 => $d('08:00', '21:00')];
    $well = [
        1 => $d('16:30', '20:30'), 2 => $d('16:30', '20:30', '', '', 'jen ženy, na objednání'), 3 => $d('16:30', '20:30'),
        4 => $d('16:30', '20:30', '', '', 'na objednání'), 5 => $d('16:30', '19:30', '', '', 'na objednání'), 6 => $d('', '', '', '', '', true), 7 => $d('16:30', '20:30'),
    ];
    update_option('harmony_hours', [
        'places' => [['key' => 'klub', 'name' => 'Klub'], ['key' => 'wellness', 'name' => 'Wellness']],
        'week' => ['klub' => $club, 'wellness' => $well],
        'holidays' => [],
        'exceptions' => [],
    ], false);
    $log[] = 'Otevírací doba nastavena, svátky a výjimky vynulované';

    /* --- Testovací změny pryč, aktuální změny z memberzone --- */
    foreach (get_posts(['post_type' => 'harmony_change', 'numberposts' => -1, 'post_status' => 'any']) as $p) {
        wp_delete_post($p->ID, true);
    }
    $change = function (string $date, string $type, string $slot, array $extra = []) {
        $id = wp_insert_post(['post_type' => 'harmony_change', 'post_status' => 'publish', 'post_title' => 'změna']);
        $data = array_merge(['date' => $date, 'type' => $type, 'slot' => $slot, 'class' => 0, 'trainer' => 0, 'trainer_name' => '', 'start' => '', 'end' => '', 'room' => '', 'note' => ''], $extra);
        foreach ($data as $k => $v) {
            update_post_meta($id, '_hc_' . $k, $v);
        }
        $slotRow = harmony_get_slot($slot);
        $title = sprintf('%s %s – %s: %s', harmony_day_short()[harmony_weekday($date)], harmony_format_date($date), harmony_change_types()[$type], $slotRow ? $slotRow['start'] . ' ' . get_the_title($slotRow['class_id']) : '');
        wp_update_post(['ID' => $id, 'post_title' => $title]);
    };
    $change('2026-12-09', 'cancel', $slotId['3 16:00 Pilates Sál 1'], ['note' => 'Lekce má tento týden pauzu.']);
    $change('2026-12-09', 'sub', $slotId['3 18:00 Bodyform Sál 1'], ['trainer_name' => 'Jana D.']);
    $change('2026-12-10', 'cancel', $slotId['4 18:00 BARRE Sál 2'], ['note' => 'Lekce má tento týden pauzu.']);
    $log[] = 'Změny: 2 zrušení a 1 záskok podle memberzone';

    /* --- Osobní trenéři na úvodní stránce --- */
    foreach (['Martina Salátová' => 'Trénink a výživa', 'Míša Segečová' => 'Jumping, Total Body', 'Vojtěch Šanda' => 'Kondiční příprava, výživa', 'Jirka Hladík' => 'Kickbox a box'] as $name => $focus) {
        if ($id = $find('gym_trainer', $name)) {
            update_post_meta($id, '_harmony_personal', 1);
            update_post_meta($id, '_harmony_focus', $focus);
        }
    }

    /* --- Testovací stránka pryč --- */
    foreach (get_posts(['post_type' => 'page', 'post_status' => 'private', 'title' => 'Harmony – test výstupů', 'numberposts' => 5]) as $p) {
        wp_delete_post($p->ID, true);
    }

    update_option('harmony_seed_log', $log, false);
    // Plugin se po doběhnutí vypne (aktivace se dokončí, pak ho deaktivujeme).
    add_option('harmony_seed_deactivate', 1);
});

add_action('admin_init', function () {
    if (get_option('harmony_seed_deactivate')) {
        delete_option('harmony_seed_deactivate');
        deactivate_plugins(plugin_basename(__FILE__));
    }
});

add_action('admin_notices', function () {
    $log = get_option('harmony_seed_log');
    if ($log) {
        echo '<div class="notice notice-success"><p><strong>Data naplněna:</strong> ' . esc_html(implode(' · ', $log)) . '</p></div>';
        delete_option('harmony_seed_log');
    }
});
