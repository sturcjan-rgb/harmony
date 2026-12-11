<?php
defined('ABSPATH') || exit;

/**
 * Ceník – data z pluginu Harmony Core (Harmony → Ceník).
 * Dva sloupce: dospělí a student / senior (bez přepínače).
 */

/** Cena položky podle názvu, např. harmony_price_of('once', 'Skupinová lekce') → „199 Kč“. */
function harmony_price_of(string $group, string $label, string $who = 'adult'): string
{
    if (!function_exists('harmony_get_prices')) {
        return '';
    }
    foreach (harmony_get_prices()[$group] ?? [] as $row) {
        if (mb_strtolower($row['label']) === mb_strtolower($label) || str_starts_with(mb_strtolower($row['label']), mb_strtolower($label))) {
            return harmony_price($row[$who] ?? '');
        }
    }
    return '';
}

function harmony_render_prices(): void
{
    if (!function_exists('harmony_get_prices')) {
        return;
    }
    $p = harmony_get_prices();

    $table = function (array $rows) {
        ?>
        <div class="ptab">
            <div class="pr ph"><span></span><span>Dospělí</span><span>Student / senior</span></div>
            <?php foreach ($rows as $r) : ?>
                <div class="pr">
                    <span><?php echo esc_html($r['label']); ?></span>
                    <b><?php echo esc_html(harmony_price($r['adult'])); ?><?php if ($r['adult_note']) : ?><small><?php echo esc_html($r['adult_note']); ?></small><?php endif; ?></b>
                    <b><?php echo esc_html(harmony_price($r['student'])); ?><?php if ($r['student_note']) : ?><small><?php echo esc_html($r['student_note']); ?></small><?php endif; ?></b>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    };
    ?>
    <div class="prices">
        <div class="plan">
            <h3><?php echo esc_html($p['once_title']); ?></h3>
            <p class="sub"><?php echo esc_html($p['once_sub']); ?></p>
            <?php $table($p['once']); ?>
            <div class="plan-cta">
                <p>Vytvoř si svůj profil před 1. návštěvou</p>
                <a class="btn line" href="<?php echo esc_url(harmony_site('account')); ?>" target="_blank" rel="noopener">Vytvořit profil</a>
            </div>
        </div>
        <div class="plan">
            <h3><?php echo esc_html($p['perm_title']); ?></h3>
            <p class="sub"><?php echo esc_html($p['perm_sub']); ?></p>
            <?php $table($p['perm']); ?>
            <div class="plan-cta">
                <p>Vytvoř si svůj profil před 1. návštěvou</p>
                <a class="btn line" href="<?php echo esc_url(harmony_site('account')); ?>" target="_blank" rel="noopener">Vytvořit profil</a>
            </div>
        </div>
        <div class="plan card">
            <h3><?php echo esc_html($p['mem_title']); ?></h3>
            <p class="sub"><?php echo esc_html($p['mem_sub']); ?></p>
            <div class="mem">
                <?php foreach ($p['mem'] as $m) : ?>
                    <div>
                        <div class="k"><?php echo esc_html($m['label']); ?><span><?php echo esc_html($m['desc']); ?></span></div>
                        <div class="p"><?php echo esc_html(harmony_price($m['adult'], false)); ?><small>Kč</small></div>
                        <?php if ($m['student'] !== '') : ?>
                            <div class="ps">student / senior <b><?php echo esc_html(harmony_price($m['student'])); ?></b></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php $h = $p['half'];
            if ($h['label'] && $h['adult_month']) : ?>
                <div class="half">
                    <?php echo esc_html($h['label']); ?> jen <b><?php echo esc_html(harmony_price($h['adult_month'])); ?> měsíčně</b><?php if ($h['adult_total']) : ?> (<?php echo esc_html(harmony_price($h['adult_total'])); ?> najednou)<?php endif; ?><?php if ($h['student_month']) : ?>, student a senior <b><?php echo esc_html(harmony_price($h['student_month'])); ?> měsíčně</b><?php if ($h['student_total']) : ?> (<?php echo esc_html(harmony_price($h['student_total'])); ?>)<?php endif; ?><?php endif; ?>.
                </div>
            <?php endif; ?>
            <a class="btn" href="<?php echo esc_url(harmony_site('account')); ?>">Koupit členství</a>
        </div>
    </div>
    <?php if ($p['fine']) : ?>
        <p class="fine"><?php echo esc_html($p['fine']); ?></p>
    <?php endif;
}

/**
 * Cena jednoho vstupu s permanentkou (cena ÷ počet vstupů z poznámky „8 + 2 zdarma“, jinak 10).
 * Vrací int, nebo 0, když položka v ceníku není.
 */
function harmony_perm_entry(string $label, string $who = 'adult'): int
{
    if (!function_exists('harmony_get_prices')) {
        return 0;
    }
    foreach (harmony_get_prices()['perm'] ?? [] as $row) {
        if (!str_starts_with(mb_strtolower($row['label']), mb_strtolower($label))) {
            continue;
        }
        $price = (int) str_replace([' ', "\u{00A0}"], '', (string) ($row[$who] ?? ''));
        $n = 10;
        if (preg_match('~(\d+)\s*\+\s*(\d+)~', (string) ($row[$who . '_note'] ?? ''), $m)) {
            $n = (int) $m[1] + (int) $m[2];
        }
        return $price && $n ? (int) round($price / $n) : 0;
    }
    return 0;
}

/** Text na kartu úvodu: „s permanentkou 160 Kč za vstup, student 140 Kč“, jinak jednorázová cena. */
function harmony_perm_entry_text(string $label, string $fallback): string
{
    $a = harmony_perm_entry($label);
    $s = harmony_perm_entry($label, 'student');
    if (!$a) {
        return 'jednorázově ' . $fallback;
    }
    $t = 's permanentkou ' . harmony_price((string) $a) . ' za vstup';
    if ($s && $s < $a) {
        $t .= ', student ' . harmony_price((string) $s);
    }
    return $t;
}
