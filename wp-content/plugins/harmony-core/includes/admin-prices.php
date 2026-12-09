<?php
defined('ABSPATH') || exit;

/* ==========================================================================
 * Obrazovka: Ceník
 * ========================================================================== */

add_action('admin_menu', function () {
    add_submenu_page('harmony', 'Ceník', 'Ceník', HARMONY_CAP, 'harmony-prices', 'harmony_render_prices_page');
}, 20);

function harmony_render_prices_page(): void
{
    if (!current_user_can(HARMONY_CAP)) {
        return;
    }
    $p = harmony_get_prices();
    ?>
    <div class="wrap harmony-wrap">
        <h1>Ceník</h1>
        <p class="description">Ceny pište jen číslem (např. <code>1800</code>), „Kč“ a mezery se doplní samy. Řádky přidáte tlačítkem, odeberete košem.</p>
        <?php harmony_admin_saved_notice(); ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="harmony_save_prices">
            <?php wp_nonce_field('harmony_save_prices'); ?>

            <table class="form-table">
                <tr>
                    <th><label for="hp-valid">Platí od</label></th>
                    <td><input type="text" id="hp-valid" name="valid_from" value="<?php echo esc_attr($p['valid_from']); ?>" placeholder="17. 11. 2025"></td>
                </tr>
            </table>

            <?php foreach (['once' => 'Jednorázové vstupy', 'perm' => 'Permanentky'] as $key => $heading) : ?>
                <h2><?php echo esc_html($heading); ?></h2>
                <p>
                    <input type="text" class="regular-text" name="<?php echo esc_attr($key); ?>_title" value="<?php echo esc_attr($p[$key . '_title']); ?>" placeholder="Nadpis">
                    <input type="text" class="regular-text" name="<?php echo esc_attr($key); ?>_sub" value="<?php echo esc_attr($p[$key . '_sub']); ?>" placeholder="Podnadpis">
                </p>
                <table class="widefat harmony-table harmony-prices-<?php echo esc_attr($key); ?>">
                    <thead><tr><th>Položka</th><th class="col-price">Dospělí</th><th>Poznámka dospělí</th><th class="col-price">Student / senior</th><th>Poznámka student</th><th class="col-act"></th></tr></thead>
                    <tbody>
                        <?php foreach ($p[$key] as $i => $row) {
                            harmony_price_row($key, $i, $row);
                        } ?>
                    </tbody>
                </table>
                <template id="harmony-price-<?php echo esc_attr($key); ?>"><?php harmony_price_row($key, '__i__', []); ?></template>
                <p><button type="button" class="button harmony-add-row" data-template="harmony-price-<?php echo esc_attr($key); ?>" data-target=".harmony-prices-<?php echo esc_attr($key); ?> tbody">+ Přidat řádek</button></p>
            <?php endforeach; ?>

            <h2>Členství</h2>
            <p>
                <input type="text" class="regular-text" name="mem_title" value="<?php echo esc_attr($p['mem_title']); ?>" placeholder="Nadpis">
                <input type="text" class="regular-text" name="mem_sub" value="<?php echo esc_attr($p['mem_sub']); ?>" placeholder="Podnadpis">
            </p>
            <table class="widefat harmony-table harmony-prices-mem">
                <thead><tr><th>Název</th><th>Co zahrnuje</th><th class="col-price">Dospělí / měsíc</th><th class="col-price">Student / senior</th><th class="col-act"></th></tr></thead>
                <tbody>
                    <?php foreach ($p['mem'] as $i => $row) {
                        harmony_mem_row($i, $row);
                    } ?>
                </tbody>
            </table>
            <template id="harmony-price-mem"><?php harmony_mem_row('__i__', []); ?></template>
            <p><button type="button" class="button harmony-add-row" data-template="harmony-price-mem" data-target=".harmony-prices-mem tbody">+ Přidat členství</button></p>

            <h3>Výhodná nabídka v rámečku</h3>
            <table class="form-table">
                <tr><th>Text</th><td><input type="text" class="regular-text" name="half[label]" value="<?php echo esc_attr($p['half']['label']); ?>"> <span class="description">Nechte prázdné, aby se rámeček neukázal.</span></td></tr>
                <tr><th>Dospělí</th><td><input type="text" class="small-text" name="half[adult_month]" value="<?php echo esc_attr($p['half']['adult_month']); ?>"> Kč měsíčně, <input type="text" class="small-text" name="half[adult_total]" value="<?php echo esc_attr($p['half']['adult_total']); ?>"> Kč najednou</td></tr>
                <tr><th>Student / senior</th><td><input type="text" class="small-text" name="half[student_month]" value="<?php echo esc_attr($p['half']['student_month']); ?>"> Kč měsíčně, <input type="text" class="small-text" name="half[student_total]" value="<?php echo esc_attr($p['half']['student_total']); ?>"> Kč najednou</td></tr>
            </table>

            <h2>Poznámka pod ceníkem</h2>
            <textarea name="fine" rows="3" class="large-text"><?php echo esc_textarea($p['fine']); ?></textarea>

            <?php submit_button('Uložit ceník'); ?>
        </form>
    </div>
    <?php
}

function harmony_price_row(string $key, $i, array $row): void
{
    $row = wp_parse_args($row, ['label' => '', 'adult' => '', 'student' => '', 'adult_note' => '', 'student_note' => '']);
    $n = fn($f) => esc_attr("{$key}[{$i}][{$f}]");
    ?>
    <tr>
        <td><input type="text" name="<?php echo $n('label'); ?>" value="<?php echo esc_attr($row['label']); ?>"></td>
        <td><input type="text" class="harmony-price-in" name="<?php echo $n('adult'); ?>" value="<?php echo esc_attr($row['adult']); ?>"></td>
        <td><input type="text" name="<?php echo $n('adult_note'); ?>" value="<?php echo esc_attr($row['adult_note']); ?>" placeholder="např. 9 + 1 zdarma"></td>
        <td><input type="text" class="harmony-price-in" name="<?php echo $n('student'); ?>" value="<?php echo esc_attr($row['student']); ?>"></td>
        <td><input type="text" name="<?php echo $n('student_note'); ?>" value="<?php echo esc_attr($row['student_note']); ?>"></td>
        <td><button type="button" class="button-link harmony-remove-row" aria-label="Odebrat"><span class="dashicons dashicons-trash"></span></button></td>
    </tr>
    <?php
}

function harmony_mem_row($i, array $row): void
{
    $row = wp_parse_args($row, ['label' => '', 'desc' => '', 'adult' => '', 'student' => '']);
    $n = fn($f) => esc_attr("mem[{$i}][{$f}]");
    ?>
    <tr>
        <td><input type="text" name="<?php echo $n('label'); ?>" value="<?php echo esc_attr($row['label']); ?>"></td>
        <td><input type="text" name="<?php echo $n('desc'); ?>" value="<?php echo esc_attr($row['desc']); ?>"></td>
        <td><input type="text" class="harmony-price-in" name="<?php echo $n('adult'); ?>" value="<?php echo esc_attr($row['adult']); ?>"></td>
        <td><input type="text" class="harmony-price-in" name="<?php echo $n('student'); ?>" value="<?php echo esc_attr($row['student']); ?>"></td>
        <td><button type="button" class="button-link harmony-remove-row" aria-label="Odebrat"><span class="dashicons dashicons-trash"></span></button></td>
    </tr>
    <?php
}

add_action('admin_post_harmony_save_prices', function () {
    if (!current_user_can(HARMONY_CAP)) {
        wp_die('Nemáte oprávnění.');
    }
    check_admin_referer('harmony_save_prices');
    $in = wp_unslash($_POST);
    $t = fn($v) => sanitize_text_field((string) $v);
    $num = fn($v) => trim(sanitize_text_field((string) $v));

    $rows = function (string $key, array $fields) use ($in, $t) {
        $out = [];
        foreach ((array) ($in[$key] ?? []) as $r) {
            if (trim((string) ($r['label'] ?? '')) === '') {
                continue;
            }
            $row = [];
            foreach ($fields as $f) {
                $row[$f] = $t($r[$f] ?? '');
            }
            $out[] = $row;
        }
        return $out;
    };

    $data = [
        'valid_from' => $t($in['valid_from'] ?? ''),
        'once_title' => $t($in['once_title'] ?? ''),
        'once_sub' => $t($in['once_sub'] ?? ''),
        'once' => $rows('once', ['label', 'adult', 'student', 'adult_note', 'student_note']),
        'perm_title' => $t($in['perm_title'] ?? ''),
        'perm_sub' => $t($in['perm_sub'] ?? ''),
        'perm' => $rows('perm', ['label', 'adult', 'student', 'adult_note', 'student_note']),
        'mem_title' => $t($in['mem_title'] ?? ''),
        'mem_sub' => $t($in['mem_sub'] ?? ''),
        'mem' => $rows('mem', ['label', 'desc', 'adult', 'student']),
        'half' => [
            'label' => $t($in['half']['label'] ?? ''),
            'adult_month' => $num($in['half']['adult_month'] ?? ''),
            'adult_total' => $num($in['half']['adult_total'] ?? ''),
            'student_month' => $num($in['half']['student_month'] ?? ''),
            'student_total' => $num($in['half']['student_total'] ?? ''),
        ],
        'fine' => sanitize_textarea_field((string) ($in['fine'] ?? '')),
    ];
    update_option('harmony_prices', $data, false);

    wp_safe_redirect(admin_url('admin.php?page=harmony-prices&saved=1'));
    exit;
});
