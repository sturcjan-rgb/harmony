<?php
defined('ABSPATH') || exit;

/* ==========================================================================
 * Pomocné funkce
 * ========================================================================== */

/** ID řádku rozvrhu – zachová velikost písmen (sanitize_key by je převedl na malá). */
function harmony_clean_id(?string $v): string
{
    return preg_replace('/[^A-Za-z0-9_-]/', '', (string) $v);
}

function harmony_today(): string
{
    return wp_date('Y-m-d');
}

function harmony_day_names(): array
{
    return [1 => 'Pondělí', 2 => 'Úterý', 3 => 'Středa', 4 => 'Čtvrtek', 5 => 'Pátek', 6 => 'Sobota', 7 => 'Neděle'];
}

function harmony_day_short(): array
{
    return [1 => 'Po', 2 => 'Út', 3 => 'St', 4 => 'Čt', 5 => 'Pá', 6 => 'So', 7 => 'Ne'];
}

/** ISO den v týdnu (1 = pondělí) pro datum Y-m-d. */
function harmony_weekday(string $ymd): int
{
    return (int) (new DateTimeImmutable($ymd, wp_timezone()))->format('N');
}

function harmony_valid_date(?string $v): bool
{
    return is_string($v) && (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $v);
}

function harmony_clean_time(?string $v): string
{
    $v = trim((string) $v);
    if (preg_match('/^(\d{1,2})[:.](\d{2})$/', $v, $m) && (int) $m[1] < 24 && (int) $m[2] < 60) {
        return sprintf('%02d:%02d', $m[1], $m[2]);
    }
    return '';
}

/** „7. 12.“ nebo „7. 12. 2026“ */
function harmony_format_date(string $ymd, bool $year = false): string
{
    $d = new DateTimeImmutable($ymd, wp_timezone());
    return $d->format('j') . '. ' . $d->format('n') . '.' . ($year ? ' ' . $d->format('Y') : '');
}

function harmony_post_title(int $id): string
{
    return $id ? get_the_title($id) : '';
}

/* ==========================================================================
 * Rozvrh (týdenní šablona)
 * ========================================================================== */

/**
 * Řádek: id, day (1–7), start, end, class_id, trainer_id, room, capacity, booking_url
 */
function harmony_get_schedule(): array
{
    $rows = get_option('harmony_schedule', []);
    if (!is_array($rows)) {
        return [];
    }
    foreach ($rows as &$r) {
        // Řádky vložené importem nemusí mít všechny klíče – doplníme výchozí hodnoty (jinak tisíce varování PHP → 502).
        $r += ['id' => '', 'start' => '', 'end' => '', 'class_id' => 0, 'trainer_id' => 0, 'trainer_name' => '', 'room' => '', 'capacity' => '', 'booking_url' => ''];
        $r['days'] = harmony_slot_days($r);
    }
    unset($r);
    return $rows;
}

/** Dny, kdy se lekce opakuje (1 = pondělí). Starší řádky měly jen 'day'. */
function harmony_slot_days(array $row): array
{
    $days = $row['days'] ?? (isset($row['day']) ? [$row['day']] : []);
    $days = array_values(array_unique(array_filter(array_map('intval', (array) $days), fn($d) => $d >= 1 && $d <= 7)));
    sort($days);
    return $days;
}

function harmony_get_slot(string $id): ?array
{
    foreach (harmony_get_schedule() as $row) {
        if (($row['id'] ?? '') === $id) {
            return $row;
        }
    }
    return null;
}

function harmony_slot_label(array $row): string
{
    $days = harmony_day_short();
    return sprintf(
        '%s %s %s%s',
        implode(', ', array_map(fn($d) => $days[$d] ?? '', harmony_slot_days($row))),
        $row['start'],
        harmony_post_title((int) $row['class_id']) ?: '(bez lekce)',
        ($t = harmony_slot_trainer($row)) ? ' · ' . $t : ''
    );
}

/** Jméno lektora: profil trenéra, jinak volný text. */
function harmony_slot_trainer(array $row): string
{
    return harmony_post_title((int) ($row['trainer_id'] ?? 0)) ?: (string) ($row['trainer_name'] ?? '');
}

/* ==========================================================================
 * Kategorie lekcí (barvy v rozvrhu, filtry)
 * ========================================================================== */

function harmony_categories(): array
{
    return apply_filters('harmony_categories', [
        'cardio' => ['name' => 'Kardio', 'color' => '#B48CF2'],
        'sila' => ['name' => 'Síla', 'color' => '#FF6B57'],
        'mind' => ['name' => 'Klid a mobilita', 'color' => '#F2C744'],
        'boj' => ['name' => 'Bojové sporty', 'color' => '#6FA0FF'],
        'deti' => ['name' => 'Děti', 'color' => '#7FD69A'],
    ]);
}

/** Kategorie lekce v pořadí (první = hlavní, určuje barvu). */
function harmony_class_cats(int $class_id): array
{
    if (!$class_id) {
        return [];
    }
    $cats = get_post_meta($class_id, '_harmony_cats', true);
    return is_array($cats) ? array_values(array_intersect($cats, array_keys(harmony_categories()))) : [];
}

/** Skupinové lekce (mají aspoň jednu kategorii) – pro přehled lekcí na webu. */
function harmony_group_classes(): array
{
    $posts = get_posts([
        'post_type' => 'gym_class',
        'post_status' => 'publish',
        'numberposts' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
        'meta_query' => [['key' => '_harmony_cats', 'compare' => 'EXISTS']],
    ]);
    return array_values(array_filter($posts, fn($p) => harmony_class_cats($p->ID)));
}

function harmony_rooms(): array
{
    $rooms = get_option('harmony_rooms', ['Sál 1', 'Sál 2']);
    return is_array($rooms) ? array_values(array_filter($rooms)) : [];
}

/* ==========================================================================
 * Změny v rozvrhu
 * ========================================================================== */

function harmony_change_types(): array
{
    return [
        'sub' => 'Záskok',
        'cancel' => 'Zrušeno',
        'move' => 'Jiný čas',
        'room' => 'Jiný sál',
        'extra' => 'Lekce navíc',
    ];
}

/** Změny pro rozsah dat: [ 'Y-m-d' => [ změna, ... ] ] */
function harmony_get_changes(string $from, string $to): array
{
    $q = new WP_Query([
        'post_type' => 'harmony_change',
        'post_status' => 'publish',
        'posts_per_page' => 500,
        'no_found_rows' => true,
        'meta_query' => [[
            'key' => '_hc_date',
            'value' => [$from, $to],
            'compare' => 'BETWEEN',
            'type' => 'DATE',
        ]],
    ]);

    $out = [];
    foreach ($q->posts as $p) {
        $c = harmony_change_data($p->ID);
        $out[$c['date']][] = $c;
    }
    return $out;
}

function harmony_change_data(int $post_id): array
{
    $m = fn($k) => get_post_meta($post_id, '_hc_' . $k, true);
    return [
        'post_id' => $post_id,
        'date' => (string) $m('date'),
        'type' => (string) $m('type'),
        'slot' => (string) $m('slot'),
        'trainer_id' => (int) $m('trainer'),
        'trainer_name' => (string) $m('trainer_name'),
        'class_id' => (int) $m('class'),
        'start' => (string) $m('start'),
        'end' => (string) $m('end'),
        'room' => (string) $m('room'),
        'note' => (string) $m('note'),
    ];
}

/* ==========================================================================
 * Rozvrh pro konkrétní den = týdenní šablona + změny
 * ========================================================================== */

/**
 * Vrátí lekce pro datum, seřazené podle času.
 * Každá položka: start, end, class_id, class, trainer_id, trainer, room, capacity, booking_url,
 * status (normal|sub|cancel|move|room|extra), note, original (pole s původními hodnotami, pokud se něco změnilo)
 */
function harmony_get_day(string $ymd, ?array $changes_for_day = null): array
{
    $dow = harmony_weekday($ymd);
    if ($changes_for_day === null) {
        $changes_for_day = harmony_get_changes($ymd, $ymd)[$ymd] ?? [];
    }

    $by_slot = [];
    $extras = [];
    foreach ($changes_for_day as $c) {
        if ($c['type'] === 'extra') {
            $extras[] = $c;
        } elseif ($c['slot']) {
            $by_slot[$c['slot']] = $c;
        }
    }

    $items = [];
    foreach (harmony_get_schedule() as $row) {
        if (!in_array($dow, $row['days'], true)) {
            continue;
        }
        $item = harmony_make_item($row);
        if (isset($by_slot[$row['id']])) {
            $item = harmony_apply_change($item, $by_slot[$row['id']]);
        }
        $items[] = $item;
    }

    foreach ($extras as $c) {
        $item = harmony_make_item([
            'id' => 'extra-' . $c['post_id'],
            'start' => $c['start'],
            'end' => $c['end'],
            'class_id' => $c['class_id'],
            'trainer_id' => $c['trainer_id'],
            'trainer_name' => $c['trainer_name'],
            'room' => $c['room'],
            'capacity' => '',
            'booking_url' => '',
        ]);
        $item['status'] = 'extra';
        $item['note'] = $c['note'];
        $items[] = $item;
    }

    usort($items, fn($a, $b) => strcmp($a['start'], $b['start']));
    return $items;
}

function harmony_make_item(array $row): array
{
    return [
        'slot' => (string) ($row['id'] ?? ''),
        'start' => (string) ($row['start'] ?? ''),
        'end' => (string) ($row['end'] ?? ''),
        'class_id' => (int) ($row['class_id'] ?? 0),
        'class' => harmony_post_title((int) $row['class_id']),
        'class_url' => $row['class_id'] ? get_permalink((int) $row['class_id']) : '',
        'trainer_id' => (int) ($row['trainer_id'] ?? 0),
        'trainer' => harmony_post_title((int) ($row['trainer_id'] ?? 0)) ?: (string) ($row['trainer_name'] ?? ''),
        'cats' => harmony_class_cats((int) $row['class_id']),
        'level' => (int) get_post_meta((int) $row['class_id'], '_harmony_level', true),
        'room' => (string) ($row['room'] ?? ''),
        'capacity' => (string) ($row['capacity'] ?? ''),
        'booking_url' => (string) ($row['booking_url'] ?? ''),
        'status' => 'normal',
        'note' => '',
        'original' => null,
    ];
}

function harmony_apply_change(array $item, array $c): array
{
    $original = ['start' => $item['start'], 'end' => $item['end'], 'trainer' => $item['trainer'], 'room' => $item['room']];
    $item['status'] = $c['type'];
    $item['note'] = $c['note'];

    switch ($c['type']) {
        case 'sub':
            if ($c['trainer_id'] || $c['trainer_name']) {
                $item['trainer_id'] = $c['trainer_id'];
                $item['trainer'] = harmony_post_title($c['trainer_id']) ?: $c['trainer_name'];
            }
            break;
        case 'move':
            if ($c['start']) {
                $item['start'] = $c['start'];
            }
            if ($c['end']) {
                $item['end'] = $c['end'];
            }
            break;
        case 'room':
            if ($c['room']) {
                $item['room'] = $c['room'];
            }
            break;
        case 'cancel':
            $item['booking_url'] = '';
            break;
    }

    $item['original'] = $original;
    return $item;
}

/** Rozvrh pro více dní najednou (jeden dotaz na změny). [ 'Y-m-d' => položky ] */
function harmony_get_range(string $from, int $days): array
{
    $start = new DateTimeImmutable($from, wp_timezone());
    $to = $start->modify('+' . max(0, $days - 1) . ' days')->format('Y-m-d');
    $changes = harmony_get_changes($from, $to);

    $out = [];
    for ($i = 0; $i < $days; $i++) {
        $d = $start->modify("+{$i} days")->format('Y-m-d');
        $out[$d] = harmony_get_day($d, $changes[$d] ?? []);
    }
    return $out;
}

/* ==========================================================================
 * Otevírací doba
 * ========================================================================== */

function harmony_default_hours(): array
{
    $week = [];
    foreach (range(1, 7) as $d) {
        $week[$d] = ['closed' => false, 'open' => $d <= 5 ? '06:00' : '08:00', 'close' => $d <= 5 ? '21:30' : '20:00'];
    }
    return [
        'places' => [
            ['key' => 'klub', 'name' => 'Klub'],
            ['key' => 'wellness', 'name' => 'Wellness'],
        ],
        'week' => ['klub' => $week, 'wellness' => $week],
        'holidays' => [],
        'exceptions' => [],
    ];
}

function harmony_get_hours(): array
{
    $h = get_option('harmony_hours');
    return is_array($h) ? array_merge(harmony_default_hours(), $h) : harmony_default_hours();
}

/**
 * Otevírací doba pro datum a provoz.
 * Vrací: closed (bool), open, close, source (week|holiday|exception), label (název svátku/výjimky)
 * Priorita: ručně zadaná výjimka > nastavení svátku > běžný týden.
 */
function harmony_hours_for(string $ymd, string $place = 'klub', ?array $hours = null): array
{
    $hours = $hours ?? harmony_get_hours();
    $dow = harmony_weekday($ymd);
    $week = $hours['week'][$place][$dow] ?? ['closed' => true, 'open' => '', 'close' => ''];
    $result = [
        'closed' => !empty($week['closed']),
        'open' => $week['open'] ?? '',
        'close' => $week['close'] ?? '',
        'open2' => empty($week['closed']) ? ($week['open2'] ?? '') : '',
        'close2' => empty($week['closed']) ? ($week['close2'] ?? '') : '',
        'note' => $week['note'] ?? '',
        'source' => 'week',
        'label' => '',
    ];

    $holiday = harmony_holiday_on($ymd);
    if ($holiday) {
        $set = $hours['holidays'][$holiday['key']] ?? ['type' => 'regular'];
        $result['label'] = $holiday['name'];
        if (($set['type'] ?? 'regular') === 'closed') {
            $result = ['closed' => true, 'open' => '', 'close' => '', 'open2' => '', 'close2' => '', 'note' => '', 'source' => 'holiday', 'label' => $holiday['name']];
        } elseif (($set['type'] ?? '') === 'custom') {
            $result = ['closed' => false, 'open' => $set['open'], 'close' => $set['close'], 'open2' => '', 'close2' => '', 'note' => '', 'source' => 'holiday', 'label' => $holiday['name']];
        }
    }

    foreach ($hours['exceptions'] as $ex) {
        if ($ymd < $ex['from'] || $ymd > ($ex['to'] ?: $ex['from'])) {
            continue;
        }
        if ($ex['place'] !== 'all' && $ex['place'] !== $place) {
            continue;
        }
        $result = [
            'closed' => $ex['type'] === 'closed',
            'open' => $ex['type'] === 'closed' ? '' : $ex['open'],
            'close' => $ex['type'] === 'closed' ? '' : $ex['close'],
            'open2' => '',
            'close2' => '',
            'note' => '',
            'source' => 'exception',
            'label' => $ex['name'],
        ];
    }

    return $result;
}

/** 06:15 → 6:15 */
function harmony_t(string $hm): string
{
    return ltrim(substr($hm, 0, 1), '0') . substr($hm, 1);
}

/** Úseky otevření jako pole [[open, close], ...] */
function harmony_ranges(array $h): array
{
    if ($h['closed']) {
        return [];
    }
    $r = [];
    if ($h['open'] && $h['close']) {
        $r[] = [$h['open'], $h['close']];
    }
    if (!empty($h['open2']) && !empty($h['close2'])) {
        $r[] = [$h['open2'], $h['close2']];
    }
    return $r;
}

/** Text pro web: „6:15–21:00“, „8:00–13:00, 16:00–20:00“, „na objednání“, „zavřeno“. */
function harmony_hours_text(array $h): string
{
    $ranges = harmony_ranges($h);
    if (!$ranges) {
        return $h['note'] ?: 'zavřeno';
    }
    $txt = implode(', ', array_map(fn($r) => harmony_t($r[0]) . '–' . harmony_t($r[1]), $ranges));
    return $h['note'] ? $txt . ' (' . $h['note'] . ')' : $txt;
}

/**
 * Stav „teď“: ['open' => bool, 'text' => 'Otevřeno do 21:00' | 'Zavřeno, otevíráme v 16:00' | ...]
 */
function harmony_status_now(string $place = 'klub'): array
{
    $hours = harmony_get_hours();
    $today = harmony_today();
    $now = wp_date('H:i');
    $ranges = harmony_ranges(harmony_hours_for($today, $place, $hours));
    foreach ($ranges as [$a, $b]) {
        if ($now >= $a && $now < $b) {
            return ['open' => true, 'text' => 'Otevřeno do ' . harmony_t($b)];
        }
        if ($now < $a) {
            return ['open' => false, 'text' => 'Zavřeno, otevíráme v ' . harmony_t($a)];
        }
    }
    $start = new DateTimeImmutable($today, wp_timezone());
    for ($i = 1; $i <= 7; $i++) {
        $d = $start->modify("+{$i} days")->format('Y-m-d');
        $r = harmony_ranges(harmony_hours_for($d, $place, $hours));
        if ($r) {
            $when = $i === 1 ? 'zítra' : mb_strtolower(harmony_day_names()[harmony_weekday($d)]);
            return ['open' => false, 'text' => 'Zavřeno, ' . $when . ' od ' . harmony_t($r[0][0])];
        }
    }
    return ['open' => false, 'text' => 'Zavřeno'];
}

/** Dny v nejbližším období, kdy se otevírací doba liší od běžného týdne. */
function harmony_upcoming_hour_changes(string $place = 'klub', int $days = 21): array
{
    $hours = harmony_get_hours();
    $start = new DateTimeImmutable(harmony_today(), wp_timezone());
    $out = [];
    for ($i = 0; $i < $days; $i++) {
        $d = $start->modify("+{$i} days")->format('Y-m-d');
        $h = harmony_hours_for($d, $place, $hours);
        if ($h['source'] !== 'week') {
            $out[$d] = $h;
        }
    }
    return $out;
}
