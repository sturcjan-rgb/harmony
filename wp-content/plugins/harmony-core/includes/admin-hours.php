<?php
defined('ABSPATH') || exit;

/* ==========================================================================
 * Obrazovka: Otevírací doba
 * ========================================================================== */

function harmony_render_hours_page(): void
{
    if (!current_user_can(HARMONY_CAP)) {
        return;
    }
    $hours = harmony_get_hours();
    $places = $hours['places'];
    $days = harmony_day_names();
    ?>
    <div class="wrap harmony-wrap">
        <h1>Otevírací doba</h1>
        <?php harmony_admin_saved_notice(); ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="harmony_save_hours">
            <?php wp_nonce_field('harmony_save_hours'); ?>

            <h2>Běžný týden</h2>
            <p class="description">Druhý úsek vyplňte, jen když je přes den pauza (např. sobota 8–13 a 16–20). Poznámka se zobrazí na webu – u zavřeného dne místo slova „zavřeno“ (např. „na objednání“).</p>
            <div class="harmony-places">
                <?php foreach ($places as $p) :
                    $key = $p['key']; ?>
                    <div class="harmony-card">
                        <h3><?php echo esc_html($p['name']); ?></h3>
                        <table class="harmony-week">
                            <?php foreach ($days as $n => $label) :
                                $d = $hours['week'][$key][$n] ?? ['closed' => false, 'open' => '', 'close' => ''];
                                $base = "week[{$key}][{$n}]"; ?>
                                <tr class="<?php echo !empty($d['closed']) ? 'is-closed' : ''; ?>">
                                    <th><?php echo esc_html($label); ?></th>
                                    <td><input type="time" name="<?php echo esc_attr($base); ?>[open]" value="<?php echo esc_attr($d['open']); ?>"></td>
                                    <td>–</td>
                                    <td><input type="time" name="<?php echo esc_attr($base); ?>[close]" value="<?php echo esc_attr($d['close']); ?>"></td>
                                    <td class="harmony-second">
                                        a <input type="time" name="<?php echo esc_attr($base); ?>[open2]" value="<?php echo esc_attr($d['open2'] ?? ''); ?>" title="Druhý úsek (nepovinné)"> –
                                        <input type="time" name="<?php echo esc_attr($base); ?>[close2]" value="<?php echo esc_attr($d['close2'] ?? ''); ?>">
                                    </td>
                                    <td><label><input type="checkbox" class="harmony-closed-toggle" name="<?php echo esc_attr($base); ?>[closed]" value="1" <?php checked(!empty($d['closed'])); ?>> zavřeno</label></td>
                                    <td><input type="text" class="harmony-day-note" name="<?php echo esc_attr($base); ?>[note]" value="<?php echo esc_attr($d['note'] ?? ''); ?>" placeholder="poznámka, např. na objednání"></td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                <?php endforeach; ?>
            </div>

            <h2>Svátky</h2>
            <p class="description">Doplňují se automaticky každý rok. Nastavení platí pro všechny provozy a opakuje se (např. „Štědrý den – zavřeno“ platí každý rok). Konkrétní odchylky zadejte níže ve výjimkách.</p>
            <table class="widefat harmony-table harmony-holidays">
                <thead><tr><th>Datum</th><th>Svátek</th><th>Otevřeno</th><th>Upravená doba</th></tr></thead>
                <tbody>
                <?php foreach (harmony_upcoming_holidays(12) as $date => $h) :
                    $set = $hours['holidays'][$h['key']] ?? ['type' => 'regular', 'open' => '', 'close' => ''];
                    $base = 'holidays[' . $h['key'] . ']'; ?>
                    <tr>
                        <td><?php echo esc_html(harmony_day_short()[harmony_weekday($date)] . ' ' . harmony_format_date($date, true)); ?></td>
                        <td><?php echo esc_html($h['name']); ?></td>
                        <td>
                            <select name="<?php echo esc_attr($base); ?>[type]" class="harmony-type-select">
                                <option value="regular" <?php selected($set['type'], 'regular'); ?>>Běžná doba</option>
                                <option value="closed" <?php selected($set['type'], 'closed'); ?>>Zavřeno</option>
                                <option value="custom" <?php selected($set['type'], 'custom'); ?>>Upravená doba</option>
                            </select>
                        </td>
                        <td class="harmony-custom-times">
                            <input type="time" name="<?php echo esc_attr($base); ?>[open]" value="<?php echo esc_attr($set['open'] ?? ''); ?>"> –
                            <input type="time" name="<?php echo esc_attr($base); ?>[close]" value="<?php echo esc_attr($set['close'] ?? ''); ?>">
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <h2>Výjimky a mimořádné změny</h2>
            <p class="description">Dovolená, údržba, sanitární dny, zkrácený provoz… Výjimka má přednost před svátkem i běžným týdnem. Proběhlé výjimky se na webu samy přestanou zobrazovat.</p>
            <table class="widefat harmony-table harmony-exceptions">
                <thead><tr><th>Od</th><th>Do</th><th>Název (zobrazí se na webu)</th><th>Provoz</th><th>Stav</th><th>Upravená doba</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($hours['exceptions'] as $i => $ex) {
                    harmony_exception_row($i, $ex, $places);
                } ?>
                </tbody>
            </table>
            <template id="harmony-exception-row"><?php harmony_exception_row('__i__', [], $places); ?></template>
            <p><button type="button" class="button harmony-add-row" data-template="harmony-exception-row" data-target=".harmony-exceptions tbody">+ Přidat výjimku</button></p>

            <h2>Provozy</h2>
            <p class="description">Části klubu s vlastní otevírací dobou. Formát: <code>klic|Název</code>, jeden na řádek (např. <code>solarium|Solárium</code>).</p>
            <textarea name="places" rows="4" cols="40"><?php echo esc_textarea(implode("\n", array_map(fn($p) => $p['key'] . '|' . $p['name'], $places))); ?></textarea>

            <?php submit_button('Uložit otevírací dobu'); ?>
        </form>
    </div>
    <?php
}

function harmony_exception_row($i, array $ex, array $places): void
{
    $ex = wp_parse_args($ex, ['from' => '', 'to' => '', 'name' => '', 'place' => 'all', 'type' => 'closed', 'open' => '', 'close' => '']);
    $past = $ex['from'] && ($ex['to'] ?: $ex['from']) < harmony_today();
    $n = fn($f) => esc_attr("exceptions[{$i}][{$f}]");
    ?>
    <tr class="<?php echo $past ? 'is-past' : ''; ?>">
        <td><input type="date" name="<?php echo $n('from'); ?>" value="<?php echo esc_attr($ex['from']); ?>"></td>
        <td><input type="date" name="<?php echo $n('to'); ?>" value="<?php echo esc_attr($ex['to']); ?>"></td>
        <td><input type="text" name="<?php echo $n('name'); ?>" value="<?php echo esc_attr($ex['name']); ?>" placeholder="Např. Sanitární den"></td>
        <td>
            <select name="<?php echo $n('place'); ?>">
                <option value="all" <?php selected($ex['place'], 'all'); ?>>Celý klub</option>
                <?php foreach ($places as $p) : ?>
                    <option value="<?php echo esc_attr($p['key']); ?>" <?php selected($ex['place'], $p['key']); ?>><?php echo esc_html($p['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </td>
        <td>
            <select name="<?php echo $n('type'); ?>" class="harmony-type-select">
                <option value="closed" <?php selected($ex['type'], 'closed'); ?>>Zavřeno</option>
                <option value="custom" <?php selected($ex['type'], 'custom'); ?>>Upravená doba</option>
            </select>
        </td>
        <td class="harmony-custom-times">
            <input type="time" name="<?php echo $n('open'); ?>" value="<?php echo esc_attr($ex['open']); ?>"> –
            <input type="time" name="<?php echo $n('close'); ?>" value="<?php echo esc_attr($ex['close']); ?>">
        </td>
        <td><button type="button" class="button-link harmony-remove-row" aria-label="Odebrat"><span class="dashicons dashicons-trash"></span></button></td>
    </tr>
    <?php
}

add_action('admin_post_harmony_save_hours', function () {
    if (!current_user_can(HARMONY_CAP)) {
        wp_die('Nemáte oprávnění.');
    }
    check_admin_referer('harmony_save_hours');
    $post = wp_unslash($_POST);
    $old = harmony_get_hours();

    // Provozy
    $places = [];
    foreach (preg_split('/\R/', (string) ($post['places'] ?? '')) as $line) {
        $parts = array_map('trim', explode('|', $line, 2));
        $key = sanitize_key($parts[0] ?? '');
        if ($key && $key !== 'all') {
            $places[$key] = ['key' => $key, 'name' => sanitize_text_field($parts[1] ?? $key)];
        }
    }
    $places = array_values($places) ?: $old['places'];

    // Týden
    $week = [];
    foreach ($places as $p) {
        foreach (range(1, 7) as $d) {
            $in = $post['week'][$p['key']][$d] ?? null;
            $prev = $old['week'][$p['key']][$d] ?? ['closed' => false, 'open' => '', 'close' => ''];
            $week[$p['key']][$d] = $in === null ? $prev : [
                'closed' => !empty($in['closed']),
                'open' => harmony_clean_time($in['open'] ?? ''),
                'close' => harmony_clean_time($in['close'] ?? ''),
                'open2' => harmony_clean_time($in['open2'] ?? ''),
                'close2' => harmony_clean_time($in['close2'] ?? ''),
                'note' => sanitize_text_field($in['note'] ?? ''),
            ];
        }
    }

    // Svátky (ponecháme i ty, které teď nejsou v nejbližších 12 měsících)
    $holidays = $old['holidays'];
    foreach ((array) ($post['holidays'] ?? []) as $key => $h) {
        $key = sanitize_text_field($key);
        if (!isset(harmony_holiday_definitions()[$key])) {
            continue;
        }
        $type = in_array($h['type'] ?? '', ['regular', 'closed', 'custom'], true) ? $h['type'] : 'regular';
        $holidays[$key] = [
            'type' => $type,
            'open' => harmony_clean_time($h['open'] ?? ''),
            'close' => harmony_clean_time($h['close'] ?? ''),
        ];
    }

    // Výjimky
    $valid_places = array_merge(['all'], wp_list_pluck($places, 'key'));
    $exceptions = [];
    foreach ((array) ($post['exceptions'] ?? []) as $ex) {
        if (!harmony_valid_date($ex['from'] ?? '')) {
            continue;
        }
        $to = harmony_valid_date($ex['to'] ?? '') ? $ex['to'] : $ex['from'];
        if ($to < $ex['from']) {
            $to = $ex['from'];
        }
        $exceptions[] = [
            'from' => $ex['from'],
            'to' => $to,
            'name' => sanitize_text_field($ex['name'] ?? ''),
            'place' => in_array($ex['place'] ?? 'all', $valid_places, true) ? $ex['place'] : 'all',
            'type' => ($ex['type'] ?? '') === 'custom' ? 'custom' : 'closed',
            'open' => harmony_clean_time($ex['open'] ?? ''),
            'close' => harmony_clean_time($ex['close'] ?? ''),
        ];
    }
    usort($exceptions, fn($a, $b) => strcmp($a['from'], $b['from']));

    update_option('harmony_hours', compact('places', 'week', 'holidays', 'exceptions'), false);

    wp_safe_redirect(admin_url('admin.php?page=harmony-hours&saved=1'));
    exit;
});
