<?php
defined('ABSPATH') || exit;

/* ==========================================================================
 * Výstupy pro web: shortcody, REST API a strukturovaná data.
 * Vzhled řeší šablona – plugin vypisuje sémantické HTML s třídami hc-*.
 * ========================================================================== */

add_action('wp_enqueue_scripts', function () {
    wp_register_style('harmony-front', HARMONY_CORE_URL . 'assets/front.css', [], HARMONY_CORE_VERSION);
});

function harmony_front_css(): void
{
    if (apply_filters('harmony_load_front_css', true)) {
        wp_enqueue_style('harmony-front');
    }
}

/* --- Pomocné vykreslení ------------------------------------------------- */

function harmony_status_text(array $item): string
{
    $o = $item['original'] ?? [];
    switch ($item['status']) {
        case 'sub':
            return 'Záskok' . ($item['trainer'] ? ': ' . $item['trainer'] : '');
        case 'cancel':
            return 'Zrušeno';
        case 'move':
            return 'Přesunuto' . (!empty($o['start']) ? ' z ' . $o['start'] : '');
        case 'room':
            return 'Jiný sál' . ($item['room'] ? ': ' . $item['room'] : '');
        case 'extra':
            return 'Lekce navíc';
    }
    return '';
}

function harmony_render_item(array $item): string
{
    $cls = 'hc-lesson hc-status-' . $item['status'];
    $time = $item['start'] . ($item['end'] ? '–' . $item['end'] : '');
    $title = $item['class_url']
        ? sprintf('<a href="%s">%s</a>', esc_url($item['class_url']), esc_html($item['class']))
        : esc_html($item['class']);

    $html = '<li class="' . esc_attr($cls) . '">';
    $html .= '<time class="hc-time">' . esc_html($time) . '</time>';
    $html .= '<span class="hc-name">' . $title . '</span>';
    if ($item['trainer']) {
        $html .= '<span class="hc-trainer">' . esc_html($item['trainer']) . '</span>';
    }
    if ($item['room']) {
        $html .= '<span class="hc-room">' . esc_html($item['room']) . '</span>';
    }
    if ($item['status'] !== 'normal') {
        $html .= '<span class="hc-flag">' . esc_html(harmony_status_text($item)) . '</span>';
    }
    if ($item['note']) {
        $html .= '<span class="hc-note">' . esc_html($item['note']) . '</span>';
    }
    if ($item['booking_url'] && $item['status'] !== 'cancel') {
        $html .= '<a class="hc-book" href="' . esc_url($item['booking_url']) . '">Rezervovat</a>';
    }
    return $html . '</li>';
}

function harmony_day_heading(string $ymd): string
{
    $today = harmony_today();
    $tomorrow = (new DateTimeImmutable($today, wp_timezone()))->modify('+1 day')->format('Y-m-d');
    $name = harmony_day_names()[harmony_weekday($ymd)];
    $prefix = $ymd === $today ? 'Dnes · ' : ($ymd === $tomorrow ? 'Zítra · ' : '');
    return $prefix . $name . ' ' . harmony_format_date($ymd);
}

/* --- [harmony_rozvrh dni="7" od="dnes"] ----------------------------------- */

add_shortcode('harmony_rozvrh', function ($atts) {
    $a = shortcode_atts(['dni' => 7, 'od' => 'dnes'], $atts);
    harmony_front_css();

    $from = harmony_valid_date($a['od']) ? $a['od'] : harmony_today();
    $range = harmony_get_range($from, min(31, max(1, (int) $a['dni'])));

    $html = '<div class="hc-schedule">';
    foreach ($range as $date => $items) {
        $html .= '<section class="hc-day" data-date="' . esc_attr($date) . '">';
        $html .= '<h3 class="hc-day-title">' . esc_html(harmony_day_heading($date)) . '</h3>';
        $hours = harmony_hours_for($date);
        if ($hours['closed']) {
            $html .= '<p class="hc-closed">Zavřeno' . ($hours['label'] ? ' – ' . esc_html($hours['label']) : '') . '</p>';
        }
        if ($items) {
            $html .= '<ul class="hc-lessons">' . implode('', array_map('harmony_render_item', $items)) . '</ul>';
        } elseif (!$hours['closed']) {
            $html .= '<p class="hc-empty">Žádné skupinové lekce.</p>';
        }
        $html .= '</section>';
    }
    return $html . '</div>';
});

/* --- [harmony_lekce_dnes] – zbývající lekce dnešního dne ----------------- */

add_shortcode('harmony_lekce_dnes', function ($atts) {
    $a = shortcode_atts(['limit' => 5], $atts);
    harmony_front_css();

    $now = wp_date('H:i');
    $items = array_values(array_filter(
        harmony_get_day(harmony_today()),
        fn($i) => ($i['end'] ?: $i['start']) >= $now
    ));
    $total = count($items);
    $items = array_slice($items, 0, (int) $a['limit']);

    if (!$items) {
        return '<div class="hc-today hc-today-empty"><p>Dnes už žádné lekce nezbývají.</p></div>';
    }
    $html = '<div class="hc-today"><p class="hc-today-meta">Lekce dnes · zbývá ' . (int) $total . '</p>';
    $html .= '<ul class="hc-lessons">' . implode('', array_map('harmony_render_item', $items)) . '</ul></div>';
    return $html;
});

/* --- [harmony_zmeny dni="7"] – lišta se změnami v nejbližších dnech ------ */

add_shortcode('harmony_zmeny', function ($atts) {
    $a = shortcode_atts(['dni' => 7], $atts);
    harmony_front_css();

    $lines = [];
    foreach (harmony_get_range(harmony_today(), max(1, (int) $a['dni'])) as $date => $items) {
        foreach ($items as $i) {
            if ($i['status'] === 'normal') {
                continue;
            }
            $lines[] = sprintf(
                '<li class="hc-status-%s"><strong>%s %s</strong> %s – %s%s</li>',
                esc_attr($i['status']),
                esc_html(harmony_day_short()[harmony_weekday($date)] . ' ' . harmony_format_date($date)),
                esc_html($i['start']),
                esc_html($i['class']),
                esc_html(harmony_status_text($i)),
                $i['note'] ? ' <span class="hc-note">' . esc_html($i['note']) . '</span>' : ''
            );
        }
    }
    foreach (harmony_upcoming_hour_changes('klub', (int) $a['dni']) as $date => $h) {
        $lines[] = sprintf(
            '<li class="hc-hours-change"><strong>%s</strong> %s – %s</li>',
            esc_html(harmony_day_short()[harmony_weekday($date)] . ' ' . harmony_format_date($date)),
            esc_html($h['label'] ?: 'Změna otevírací doby'),
            esc_html(harmony_hours_text($h))
        );
    }

    if (!$lines) {
        return '';
    }
    return '<aside class="hc-changes" aria-label="Změny v rozvrhu"><h3>Změny v rozvrhu</h3><ul>' . implode('', $lines) . '</ul></aside>';
});

/* --- [harmony_oteviraci_doba provoz="klub"] ------------------------------ */

add_shortcode('harmony_oteviraci_doba', function ($atts) {
    $a = shortcode_atts(['provoz' => 'klub', 'tyden' => 'ano'], $atts);
    harmony_front_css();

    $hours = harmony_get_hours();
    $place = sanitize_key($a['provoz']);
    $today = harmony_today();
    $now = harmony_status_now($place);

    $html = '<div class="hc-hours">';
    $html .= '<p class="hc-hours-now ' . ($now['open'] ? 'is-open' : 'is-closed') . '">' . esc_html($now['text']) . '</p>';

    if ($a['tyden'] === 'ano') {
        $html .= '<table class="hc-hours-week"><tbody>';
        $start = new DateTimeImmutable($today, wp_timezone());
        for ($i = 0; $i < 7; $i++) {
            $d = $start->modify("+{$i} days")->format('Y-m-d');
            $x = harmony_hours_for($d, $place, $hours);
            $label = harmony_day_names()[harmony_weekday($d)];
            $val = harmony_hours_text($x);
            $extra = $x['source'] !== 'week' && $x['label'] ? ' <span class="hc-note">' . esc_html($x['label']) . '</span>' : '';
            $html .= sprintf(
                '<tr class="%s%s"><th>%s</th><td>%s%s</td></tr>',
                $d === $today ? 'is-today' : '',
                $x['source'] !== 'week' ? ' is-special' : '',
                esc_html($label),
                esc_html($val),
                $extra
            );
        }
        $html .= '</tbody></table>';
    }
    return $html . '</div>';
});

/* --- REST API: /wp-json/harmony/v1/... ----------------------------------- */

add_action('rest_api_init', function () {
    register_rest_route('harmony/v1', '/schedule', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => [
            'from' => ['default' => '', 'sanitize_callback' => 'sanitize_text_field'],
            'days' => ['default' => 7, 'sanitize_callback' => 'absint'],
        ],
        'callback' => function (WP_REST_Request $r) {
            $from = harmony_valid_date($r['from']) ? $r['from'] : harmony_today();
            $days = min(31, max(1, (int) $r['days']));
            $out = [];
            foreach (harmony_get_range($from, $days) as $date => $items) {
                $out[] = ['date' => $date, 'hours' => harmony_hours_for($date), 'lessons' => $items];
            }
            return rest_ensure_response($out);
        },
    ]);

    register_rest_route('harmony/v1', '/hours', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => [
            'place' => ['default' => 'klub', 'sanitize_callback' => 'sanitize_key'],
            'days' => ['default' => 14, 'sanitize_callback' => 'absint'],
        ],
        'callback' => function (WP_REST_Request $r) {
            $hours = harmony_get_hours();
            $start = new DateTimeImmutable(harmony_today(), wp_timezone());
            $out = [];
            for ($i = 0; $i < min(60, max(1, (int) $r['days'])); $i++) {
                $d = $start->modify("+{$i} days")->format('Y-m-d');
                $out[] = ['date' => $d] + harmony_hours_for($d, $r['place'], $hours);
            }
            return rest_ensure_response(['places' => $hours['places'], 'days' => $out]);
        },
    ]);
});

/* --- Strukturovaná data (schema.org) ------------------------------------- */

/** openingHoursSpecification: běžný týden + odchylky v příštích 60 dnech. */
function harmony_opening_hours_schema(string $place = 'klub'): array
{
    $hours = harmony_get_hours();
    $map = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
    $spec = [];
    foreach ($hours['week'][$place] ?? [] as $d => $h) {
        if (!empty($h['closed'])) {
            continue;
        }
        foreach ([['open', 'close'], ['open2', 'close2']] as [$o, $c]) {
            if (!empty($h[$o]) && !empty($h[$c])) {
                $spec[] = [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => 'https://schema.org/' . $map[$d],
                    'opens' => $h[$o],
                    'closes' => $h[$c],
                ];
            }
        }
    }
    foreach (harmony_upcoming_hour_changes($place, 60) as $date => $h) {
        $spec[] = [
            '@type' => 'OpeningHoursSpecification',
            'validFrom' => $date,
            'validThrough' => $date,
            'opens' => $h['closed'] ? '00:00' : $h['open'],
            'closes' => $h['closed'] ? '00:00' : $h['close'],
        ];
    }
    return $spec;
}

/**
 * Rank Math už vypisuje LocalBusiness – otevírací dobu doplníme do něj,
 * aby na webu nebyly dvě konkurenční firmy.
 */
add_filter('rank_math/json_ld', function ($data) {
    $local = ['LocalBusiness', 'HealthClub', 'SportsActivityLocation', 'ExerciseGym'];
    foreach ($data as $k => $entity) {
        $types = (array) ($entity['@type'] ?? []);
        if (array_intersect($types, $local)) {
            $data[$k]['openingHoursSpecification'] = harmony_opening_hours_schema();
            unset($data[$k]['openingHours']);
        }
    }
    return $data;
}, 99);
