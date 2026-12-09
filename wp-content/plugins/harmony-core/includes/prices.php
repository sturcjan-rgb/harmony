<?php
defined('ABSPATH') || exit;

/* ==========================================================================
 * Ceník – data (upravují se v Harmony → Ceník)
 * ========================================================================== */

function harmony_default_prices(): array
{
    return [
        'valid_from' => '17. 11. 2025',
        'once_title' => 'Jednou si to zkusit',
        'once_sub' => 'Bez závazku, platíte na recepci.',
        'once' => [
            ['label' => 'Posilovna, 2 hodiny', 'adult' => '199', 'student' => '199', 'adult_note' => '', 'student_note' => ''],
            ['label' => 'Skupinová lekce', 'adult' => '199', 'student' => '199', 'adult_note' => '', 'student_note' => ''],
            ['label' => 'Wellness, 2 hodiny', 'adult' => '210', 'student' => '210', 'adult_note' => '', 'student_note' => ''],
            ['label' => 'Celý den bez wellness', 'adult' => '390', 'student' => '290', 'adult_note' => '', 'student_note' => ''],
        ],
        'perm_title' => 'Chodím občas',
        'perm_sub' => 'Permanentka na 10 vstupů, platí 3 měsíce.',
        'perm' => [
            ['label' => 'Lekce', 'adult' => '1800', 'student' => '1400', 'adult_note' => '9 + 1 zdarma', 'student_note' => '7 + 3 zdarma'],
            ['label' => 'Posilovna', 'adult' => '1600', 'student' => '1400', 'adult_note' => '8 + 2 zdarma', 'student_note' => '7 + 3 zdarma'],
            ['label' => 'Wellness', 'adult' => '2000', 'student' => '2000', 'adult_note' => '', 'student_note' => ''],
        ],
        'mem_title' => 'Chci chodit pravidelně',
        'mem_sub' => 'Členství, neomezený vstup na 30 dní.',
        'mem' => [
            ['label' => 'Fit', 'desc' => 'posilovna, open gym, lekce', 'adult' => '1690', 'student' => '1390'],
            ['label' => 'All-in', 'desc' => 'vše + wellness', 'adult' => '2190', 'student' => '1890'],
        ],
        'half' => [
            'label' => 'Na půl roku bez wellness',
            'adult_month' => '1390', 'adult_total' => '8340',
            'student_month' => '990', 'student_total' => '5940',
        ],
        'fine' => 'Permanentky a členství jsou nepřenosné a nelze je přerušit ani prodloužit. MultiSport doplatek do wellness 75 Kč. K zapůjčení ručník 20 Kč, prostěradlo 35 Kč, zámek za vratnou zálohu 50 Kč.',
    ];
}

function harmony_get_prices(): array
{
    $p = get_option('harmony_prices');
    return is_array($p) ? array_merge(harmony_default_prices(), $p) : harmony_default_prices();
}

/** „1800“ → „1 800 Kč“ (nezlomitelné mezery). Text, který není číslo, nechá být. */
function harmony_price(string $v, bool $currency = true): string
{
    $v = trim($v);
    if ($v === '') {
        return '';
    }
    $digits = str_replace([' ', "\u{00A0}"], '', $v);
    if (ctype_digit($digits)) {
        return number_format((int) $digits, 0, ',', "\u{00A0}") . ($currency ? "\u{00A0}Kč" : '');
    }
    return $v;
}
