<?php
defined('ABSPATH') || exit;

/* ==========================================================================
 * Obrazovka: Změny a záskoky (typ obsahu harmony_change)
 * ========================================================================== */

add_action('add_meta_boxes_harmony_change', function () {
    remove_meta_box('submitdiv', 'harmony_change', 'side');
    add_meta_box('harmony_change_form', 'Změna v rozvrhu', 'harmony_render_change_box', 'harmony_change', 'normal', 'high');
    add_meta_box('harmony_change_submit', 'Uložit', 'harmony_render_change_submit', 'harmony_change', 'side', 'high');
});

/** Titulek se generuje sám – pole pro název skryjeme. */
add_action('admin_head-post.php', 'harmony_hide_change_title');
add_action('admin_head-post-new.php', 'harmony_hide_change_title');
function harmony_hide_change_title(): void
{
    if (get_current_screen()->post_type === 'harmony_change') {
        echo '<style>#titlediv{display:none}</style>';
    }
}

function harmony_render_change_submit(WP_Post $post): void
{
    ?>
    <div class="harmony-submit">
        <?php submit_button($post->post_status === 'publish' ? 'Uložit změnu' : 'Zveřejnit změnu', 'primary large', 'publish', false); ?>
        <?php if ($post->post_status === 'publish') : ?>
            <p><a class="submitdelete" href="<?php echo esc_url(get_delete_post_link($post->ID)); ?>">Smazat změnu</a></p>
        <?php endif; ?>
    </div>
    <?php
}

function harmony_render_change_box(WP_Post $post): void
{
    $c = harmony_change_data($post->ID);
    if (!$c['date']) {
        $c['date'] = harmony_today();
        $c['type'] = 'sub';
    }
    wp_nonce_field('harmony_save_change', 'harmony_change_nonce');
    $schedule = harmony_get_schedule();
    ?>
    <table class="form-table harmony-change-form" data-type="<?php echo esc_attr($c['type']); ?>">
        <tr>
            <th><label for="hc-date">Datum</label></th>
            <td><input type="date" id="hc-date" name="hc[date]" value="<?php echo esc_attr($c['date']); ?>" required></td>
        </tr>
        <tr>
            <th>Co se děje</th>
            <td class="harmony-type-radios">
                <?php foreach (harmony_change_types() as $key => $label) : ?>
                    <label class="harmony-pill"><input type="radio" name="hc[type]" value="<?php echo esc_attr($key); ?>" <?php checked($c['type'], $key); ?>> <?php echo esc_html($label); ?></label>
                <?php endforeach; ?>
            </td>
        </tr>
        <tr class="hc-field" data-show="sub cancel move room">
            <th><label for="hc-slot">Lekce</label></th>
            <td>
                <select id="hc-slot" name="hc[slot]">
                    <option value="">— vyberte lekci z rozvrhu —</option>
                    <?php foreach ($schedule as $row) : ?>
                        <option value="<?php echo esc_attr($row['id']); ?>" data-days="<?php echo esc_attr(implode(' ', $row['days'])); ?>" <?php selected($c['slot'], $row['id']); ?>><?php echo esc_html(harmony_slot_label($row)); ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="description">Nabízí se jen lekce ze dne, na který připadá zvolené datum.</p>
            </td>
        </tr>
        <tr class="hc-field" data-show="extra">
            <th><label for="hc-class">Lekce</label></th>
            <td><select id="hc-class" name="hc[class]"><?php echo harmony_options('gym_class', $c['class_id'], '— vyberte lekci —'); ?></select></td>
        </tr>
        <tr class="hc-field" data-show="sub extra">
            <th><label for="hc-trainer"><span data-label-for="sub">Zaskakuje</span><span data-label-for="extra">Lektor</span></label></th>
            <td>
                <select id="hc-trainer" name="hc[trainer]"><?php echo harmony_options('gym_trainer', $c['trainer_id'], '— jiný / bez profilu —'); ?></select>
                <input type="text" id="hc-trainer-name" name="hc[trainer_name]" value="<?php echo esc_attr($c['trainer_name']); ?>" placeholder="jméno, když nemá profil">
            </td>
        </tr>
        <tr class="hc-field" data-show="move extra">
            <th>Čas</th>
            <td>
                <input type="time" name="hc[start]" value="<?php echo esc_attr($c['start']); ?>"> –
                <input type="time" name="hc[end]" value="<?php echo esc_attr($c['end']); ?>">
            </td>
        </tr>
        <tr class="hc-field" data-show="room extra">
            <th><label for="hc-room">Sál</label></th>
            <td>
                <input type="text" id="hc-room" list="harmony-rooms" name="hc[room]" value="<?php echo esc_attr($c['room']); ?>">
                <datalist id="harmony-rooms"><?php foreach (harmony_rooms() as $r) : ?><option value="<?php echo esc_attr($r); ?>"><?php endforeach; ?></datalist>
            </td>
        </tr>
        <tr>
            <th><label for="hc-note">Poznámka pro návštěvníky</label></th>
            <td><input type="text" class="large-text" id="hc-note" name="hc[note]" value="<?php echo esc_attr($c['note']); ?>" placeholder="Nepovinné, např. „Omlouváme se, lektorka je nemocná.“"></td>
        </tr>
    </table>
    <p class="description">Změna se na webu ukáže v rozvrhu na daný den a v liště „Změny v rozvrhu“. Po proběhnutí sama zmizí.</p>
    <?php
}

add_action('save_post_harmony_change', function (int $post_id, WP_Post $post) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!isset($_POST['harmony_change_nonce']) || !wp_verify_nonce($_POST['harmony_change_nonce'], 'harmony_save_change')) {
        return;
    }
    if (!current_user_can(HARMONY_CAP)) {
        return;
    }

    $in = wp_unslash((array) ($_POST['hc'] ?? []));
    $type = array_key_exists($in['type'] ?? '', harmony_change_types()) ? $in['type'] : 'sub';
    $data = [
        'date' => harmony_valid_date($in['date'] ?? '') ? $in['date'] : harmony_today(),
        'type' => $type,
        'slot' => $type === 'extra' ? '' : harmony_clean_id($in['slot'] ?? ''),
        'class' => $type === 'extra' ? absint($in['class'] ?? 0) : 0,
        'trainer' => in_array($type, ['sub', 'extra'], true) ? absint($in['trainer'] ?? 0) : 0,
        'trainer_name' => in_array($type, ['sub', 'extra'], true) && !absint($in['trainer'] ?? 0) ? sanitize_text_field($in['trainer_name'] ?? '') : '',
        'start' => in_array($type, ['move', 'extra'], true) ? harmony_clean_time($in['start'] ?? '') : '',
        'end' => in_array($type, ['move', 'extra'], true) ? harmony_clean_time($in['end'] ?? '') : '',
        'room' => in_array($type, ['room', 'extra'], true) ? sanitize_text_field($in['room'] ?? '') : '',
        'note' => sanitize_text_field($in['note'] ?? ''),
    ];
    foreach ($data as $k => $v) {
        update_post_meta($post_id, '_hc_' . $k, $v);
    }

    // Čitelný název do přehledu, např. „Út 16. 12. – Záskok: 18:00 Kruhový trénink“
    $what = '';
    if ($data['slot'] && ($slot = harmony_get_slot($data['slot']))) {
        $what = $slot['start'] . ' ' . harmony_post_title((int) $slot['class_id']);
    } elseif ($type === 'extra') {
        $what = $data['start'] . ' ' . harmony_post_title($data['class']);
    }
    $title = sprintf(
        '%s %s – %s: %s',
        harmony_day_short()[harmony_weekday($data['date'])],
        harmony_format_date($data['date']),
        harmony_change_types()[$type],
        trim($what)
    );

    // Přímý zápis, aby se znovu nespouštěl save_post.
    global $wpdb;
    $wpdb->update($wpdb->posts, ['post_title' => $title, 'post_name' => sanitize_title($title)], ['ID' => $post_id]);
    clean_post_cache($post_id);
}, 10, 2);

/* Přehled změn: sloupce a řazení podle data */

add_filter('manage_harmony_change_posts_columns', function () {
    return [
        'cb' => '<input type="checkbox">',
        'title' => 'Změna',
        'hc_date' => 'Datum',
        'hc_type' => 'Typ',
        'hc_note' => 'Poznámka',
    ];
});

add_action('manage_harmony_change_posts_custom_column', function ($col, $post_id) {
    $c = harmony_change_data($post_id);
    if ($col === 'hc_date' && $c['date']) {
        $past = $c['date'] < harmony_today();
        printf('<span class="%s">%s</span>', $past ? 'harmony-muted' : '', esc_html(harmony_format_date($c['date'], true) . ($past ? ' (proběhlo)' : '')));
    } elseif ($col === 'hc_type') {
        printf('<span class="harmony-badge harmony-badge-%1$s">%2$s</span>', esc_attr($c['type']), esc_html(harmony_change_types()[$c['type']] ?? ''));
    } elseif ($col === 'hc_note') {
        echo esc_html($c['note']);
    }
}, 10, 2);

add_action('pre_get_posts', function (WP_Query $q) {
    if (!is_admin() || !$q->is_main_query() || $q->get('post_type') !== 'harmony_change') {
        return;
    }
    if (!$q->get('orderby')) {
        $q->set('meta_key', '_hc_date');
        $q->set('orderby', 'meta_value');
        $q->set('order', 'DESC');
    }
});

/** Po uložení zpět na přehled (rychlejší pro recepci). */
add_filter('redirect_post_location', function ($location, $post_id) {
    if (get_post_type($post_id) === 'harmony_change') {
        return admin_url('edit.php?post_type=harmony_change&saved=1');
    }
    return $location;
}, 10, 2);

add_action('admin_notices', function () {
    $s = get_current_screen();
    if ($s && $s->id === 'edit-harmony_change') {
        harmony_admin_saved_notice();
    }
});
