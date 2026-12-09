<?php
defined('ABSPATH') || exit;

/* ==========================================================================
 * Obrazovka: Rozvrh (týdenní šablona)
 * ========================================================================== */

function harmony_render_schedule_page(): void
{
    if (!current_user_can(HARMONY_CAP)) {
        return;
    }
    $rows = harmony_get_schedule();
    $days = harmony_day_names();
    $rooms = harmony_rooms();
    ?>
    <div class="wrap harmony-wrap">
        <h1>Týdenní rozvrh</h1>
        <p class="description">Pravidelné lekce, které se opakují každý týden. Když je stejná lekce (stejný čas a lektor) víc dní v týdnu, stačí jeden řádek a zaškrtnout dny. Podobnou lekci rychle vytvoříte tlačítkem <span class="dashicons dashicons-admin-page"></span> Duplikovat. Jednorázové změny (záskok, zrušení, jiný čas) zadávejte v sekci <a href="<?php echo esc_url(admin_url('edit.php?post_type=harmony_change')); ?>">Změny a záskoky</a>.</p>
        <?php harmony_admin_saved_notice(); ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="harmony_save_schedule">
            <?php wp_nonce_field('harmony_save_schedule'); ?>

            <div class="harmony-filter">
                <span>Zobrazit:</span>
                <button type="button" class="button harmony-day-filter is-active" data-day="all">Vše</button>
                <?php foreach (harmony_day_short() as $n => $short) : ?>
                    <button type="button" class="button harmony-day-filter" data-day="<?php echo (int) $n; ?>"><?php echo esc_html($short); ?></button>
                <?php endforeach; ?>
            </div>

            <table class="widefat harmony-table harmony-schedule">
                <thead>
                <tr>
                    <th class="col-day">Opakuje se</th>
                    <th class="col-time">Od</th>
                    <th class="col-time">Do</th>
                    <th>Lekce</th>
                    <th>Lektor</th>
                    <th class="col-room">Sál</th>
                    <th class="col-cap">Kapacita</th>
                    <th>Odkaz na rezervaci</th>
                    <th class="col-act"></th>
                </tr>
                </thead>
                <tbody>
                <?php
                foreach ($rows as $i => $row) {
                    harmony_schedule_row($i, $row);
                }
                ?>
                </tbody>
            </table>

            <template id="harmony-schedule-row">
                <?php harmony_schedule_row('__i__', []); ?>
            </template>

            <p>
                <button type="button" class="button harmony-add-row" data-template="harmony-schedule-row" data-target=".harmony-schedule tbody">+ Přidat lekci</button>
            </p>

            <h2>Sály</h2>
            <p class="description">Jeden sál na řádek. Nabízejí se při zadávání rozvrhu a změn.</p>
            <textarea name="rooms" rows="3" cols="40"><?php echo esc_textarea(implode("\n", $rooms)); ?></textarea>

            <datalist id="harmony-rooms">
                <?php foreach ($rooms as $r) : ?>
                    <option value="<?php echo esc_attr($r); ?>">
                <?php endforeach; ?>
            </datalist>

            <?php submit_button('Uložit rozvrh'); ?>
        </form>
    </div>
    <?php
}

function harmony_schedule_row($i, array $row): void
{
    $row = wp_parse_args($row, [
        'id' => '', 'days' => [], 'start' => '', 'end' => '', 'class_id' => 0,
        'trainer_id' => 0, 'trainer_name' => '', 'room' => '', 'capacity' => '', 'booking_url' => '',
    ]);
    $name = fn($f) => esc_attr("rows[{$i}][{$f}]");
    ?>
    <?php $days = $row['days'] ?: harmony_slot_days($row); ?>
    <tr data-days="<?php echo esc_attr(implode(' ', $days)); ?>">
        <td class="harmony-days">
            <input type="hidden" name="<?php echo $name('id'); ?>" value="<?php echo esc_attr($row['id']); ?>">
            <?php foreach (harmony_day_short() as $n => $short) : ?>
                <label class="harmony-daypill" title="<?php echo esc_attr(harmony_day_names()[$n]); ?>"><input type="checkbox" name="<?php echo $name('days'); ?>[]" value="<?php echo (int) $n; ?>" <?php checked(in_array($n, $days, true)); ?>><span><?php echo esc_html($short); ?></span></label>
            <?php endforeach; ?>
        </td>
        <td><input type="time" name="<?php echo $name('start'); ?>" value="<?php echo esc_attr($row['start']); ?>" required></td>
        <td><input type="time" name="<?php echo $name('end'); ?>" value="<?php echo esc_attr($row['end']); ?>"></td>
        <td><select name="<?php echo $name('class_id'); ?>"><?php echo harmony_options('gym_class', (int) $row['class_id'], '— vyberte lekci —'); ?></select></td>
        <td>
            <select name="<?php echo $name('trainer_id'); ?>"><?php echo harmony_options('gym_trainer', (int) $row['trainer_id'], '— jiný / bez profilu —'); ?></select>
            <input type="text" class="harmony-trainer-name" name="<?php echo $name('trainer_name'); ?>" value="<?php echo esc_attr($row['trainer_name']); ?>" placeholder="jméno, když nemá profil">
        </td>
        <td><input type="text" list="harmony-rooms" name="<?php echo $name('room'); ?>" value="<?php echo esc_attr($row['room']); ?>"></td>
        <td><input type="number" min="0" name="<?php echo $name('capacity'); ?>" value="<?php echo esc_attr($row['capacity']); ?>"></td>
        <td><input type="url" name="<?php echo $name('booking_url'); ?>" value="<?php echo esc_attr($row['booking_url']); ?>" placeholder="https://"></td>
        <td class="harmony-row-actions">
            <button type="button" class="button-link harmony-dup-row" title="Duplikovat řádek" aria-label="Duplikovat řádek"><span class="dashicons dashicons-admin-page"></span></button>
            <button type="button" class="button-link harmony-remove-row" title="Odebrat" aria-label="Odebrat řádek"><span class="dashicons dashicons-trash"></span></button>
        </td>
    </tr>
    <?php
}

add_action('admin_post_harmony_save_schedule', function () {
    if (!current_user_can(HARMONY_CAP)) {
        wp_die('Nemáte oprávnění.');
    }
    check_admin_referer('harmony_save_schedule');

    $rows = [];
    foreach ((array) ($_POST['rows'] ?? []) as $r) {
        $r = wp_unslash($r);
        $start = harmony_clean_time($r['start'] ?? '');
        if (!$start || empty($r['days'])) {
            continue; // řádek bez času nebo bez dne = nevyplněný
        }
        $rows[] = [
            'id' => harmony_clean_id($r['id'] ?? '') ?: 's' . strtolower(wp_generate_password(10, false, false)),
            'days' => harmony_slot_days(['days' => $r['days'] ?? []]),
            'start' => $start,
            'end' => harmony_clean_time($r['end'] ?? ''),
            'class_id' => absint($r['class_id'] ?? 0),
            'trainer_id' => absint($r['trainer_id'] ?? 0),
            'trainer_name' => absint($r['trainer_id'] ?? 0) ? '' : sanitize_text_field($r['trainer_name'] ?? ''),
            'room' => sanitize_text_field($r['room'] ?? ''),
            'capacity' => ($r['capacity'] ?? '') === '' ? '' : absint($r['capacity']),
            'booking_url' => esc_url_raw($r['booking_url'] ?? ''),
        ];
    }

    // Seřadit podle dne a času, ať je to v administraci i na webu přehledné.
    usort($rows, fn($a, $b) => [$a['days'][0], $a['start']] <=> [$b['days'][0], $b['start']]);
    update_option('harmony_schedule', $rows, false);

    $rooms = array_filter(array_map('sanitize_text_field', preg_split('/\R/', wp_unslash($_POST['rooms'] ?? ''))));
    update_option('harmony_rooms', array_values($rooms), false);

    wp_safe_redirect(admin_url('admin.php?page=harmony&saved=1'));
    exit;
});
