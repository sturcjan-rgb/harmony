<?php
defined('ABSPATH') || exit;

/**
 * České státní svátky (+ Silvestr, který svátek není, ale klub ho obvykle řeší).
 * Klíč je stabilní napříč roky – nastavení „Štědrý den = zavřeno“ tak platí každý rok.
 */
function harmony_holiday_definitions(): array
{
    return [
        '01-01' => 'Nový rok',
        'easter-fri' => 'Velký pátek',
        'easter-mon' => 'Velikonoční pondělí',
        '05-01' => 'Svátek práce',
        '05-08' => 'Den vítězství',
        '07-05' => 'Cyril a Metoděj',
        '07-06' => 'Mistr Jan Hus',
        '09-28' => 'Den české státnosti',
        '10-28' => 'Vznik Československa',
        '11-17' => 'Den boje za svobodu a demokracii',
        '12-24' => 'Štědrý den',
        '12-25' => '1. svátek vánoční',
        '12-26' => '2. svátek vánoční',
        '12-31' => 'Silvestr',
    ];
}

/** Velikonoční neděle (anonymní gregoriánský algoritmus – nezávisí na ext/calendar). */
function harmony_easter_sunday(int $year): DateTimeImmutable
{
    $a = $year % 19;
    $b = intdiv($year, 100);
    $c = $year % 100;
    $d = intdiv($b, 4);
    $e = $b % 4;
    $f = intdiv($b + 8, 25);
    $g = intdiv($b - $f + 1, 3);
    $h = (19 * $a + $b - $d - $g + 15) % 30;
    $i = intdiv($c, 4);
    $k = $c % 4;
    $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
    $m = intdiv($a + 11 * $h + 22 * $l, 451);
    $month = intdiv($h + $l - 7 * $m + 114, 31);
    $day = (($h + $l - 7 * $m + 114) % 31) + 1;

    return new DateTimeImmutable(sprintf('%04d-%02d-%02d', $year, $month, $day), wp_timezone());
}

/** Svátky v daném roce: [ 'Y-m-d' => ['key' => ..., 'name' => ...] ] */
function harmony_holidays_for_year(int $year): array
{
    $out = [];
    $easter = harmony_easter_sunday($year);
    foreach (harmony_holiday_definitions() as $key => $name) {
        if ($key === 'easter-fri') {
            $date = $easter->modify('-2 days')->format('Y-m-d');
        } elseif ($key === 'easter-mon') {
            $date = $easter->modify('+1 day')->format('Y-m-d');
        } else {
            $date = $year . '-' . $key;
        }
        $out[$date] = ['key' => $key, 'name' => $name];
    }
    ksort($out);
    return $out;
}

/** Svátek pro konkrétní datum, nebo null. */
function harmony_holiday_on(string $ymd): ?array
{
    $year = (int) substr($ymd, 0, 4);
    $all = harmony_holidays_for_year($year);
    return $all[$ymd] ?? null;
}

/** Nejbližší svátky od dnešního dne (pro administraci). */
function harmony_upcoming_holidays(int $months = 12): array
{
    $today = harmony_today();
    $until = (new DateTimeImmutable($today, wp_timezone()))->modify("+{$months} months")->format('Y-m-d');
    $year = (int) substr($today, 0, 4);
    $list = harmony_holidays_for_year($year) + harmony_holidays_for_year($year + 1);
    $out = [];
    foreach ($list as $date => $h) {
        if ($date >= $today && $date <= $until) {
            $out[$date] = $h;
        }
    }
    return $out;
}
