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
        </div>
        <div class="plan">
            <h3><?php echo esc_html($p['perm_title']); ?></h3>
            <p class="sub"><?php echo esc_html($p['perm_sub']); ?></p>
            <?php $table($p['perm']); ?>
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
