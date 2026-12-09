<?php
defined('ABSPATH') || exit;

/* ==========================================================================
 * Trenéři: jednotná struktura profilu
 *   O mně (hlavní text) · Certifikace · Služby · Úspěchy · Rozvrh (z rozvrhu) · Cena · Citát · Rezervovat
 * ========================================================================== */

function harmony_trainer_fields(): array
{
    return [
        'focus' => ['Zaměření', 'text', 'Krátce, např. „Kickbox a box“. Ukazuje se pod jménem.'],
        'certs' => ['Certifikace', 'lines', 'Jedna na řádek.'],
        'services' => ['Služby', 'lines', 'Jedna na řádek, např. „Osobní tréninky“.'],
        'achievements' => ['Úspěchy', 'lines', 'Hlavně u závodníků. Jeden na řádek.'],
        'prices' => ['Cena', 'lines', 'Jedna položka na řádek ve tvaru „název | cena“, např. „Osobní trénink 60 min | 350“. Bez ceny se u lektorů ukáže cena lekce, u ostatních „po domluvě“.'],
        'quote' => ['Citát', 'text', ''],
        'quote_author' => ['Autor citátu', 'text', 'Nechte prázdné, když je citát trenéra.'],
        'phone' => ['Telefon pro rezervaci', 'text', 'Když chybí, použije se recepce.'],
        'instagram' => ['Instagram', 'text', 'Uživatelské jméno, např. @lucypoctova'],
    ];
}

function harmony_trainer_meta(int $id): array
{
    $out = [];
    foreach (harmony_trainer_fields() as $k => [$label, $type]) {
        $v = (string) get_post_meta($id, '_harmony_' . $k, true);
        $out[$k] = $type === 'lines' ? array_values(array_filter(array_map('trim', preg_split('/\R/', $v)))) : trim($v);
    }
    $out['personal'] = (bool) get_post_meta($id, '_harmony_personal', true);
    $out['maser'] = (bool) get_post_meta($id, '_harmony_maser', true);
    $out['athlete'] = (bool) get_post_meta($id, '_harmony_athlete', true);
    return $out;
}

add_action('add_meta_boxes_gym_trainer', function () {
    add_meta_box('harmony_trainer', 'Profil na webu', function (WP_Post $post) {
        wp_nonce_field('harmony_save_trainer', 'harmony_trainer_nonce');
        ?>
        <p class="description">Hlavní text nahoře je sekce <strong>O mně</strong>. Rozvrh se doplní sám z Harmony → Rozvrh. Prázdné sekce se na webu nezobrazí.</p>
        <p>
            <label><input type="checkbox" name="harmony_personal" value="1" <?php checked((bool) get_post_meta($post->ID, '_harmony_personal', true)); ?>> Osobní trenér (i na úvodní stránce)</label> &nbsp;
            <label><input type="checkbox" name="harmony_maser" value="1" <?php checked((bool) get_post_meta($post->ID, '_harmony_maser', true)); ?>> Masér/ka</label> &nbsp;
            <label><input type="checkbox" name="harmony_athlete" value="1" <?php checked((bool) get_post_meta($post->ID, '_harmony_athlete', true)); ?>> Závodník (sportovec klubu)</label>
        </p>
        <table class="form-table harmony-trainer-form">
            <?php foreach (harmony_trainer_fields() as $k => [$label, $type, $help]) :
                $v = (string) get_post_meta($post->ID, '_harmony_' . $k, true); ?>
                <tr>
                    <th><label for="ht-<?php echo esc_attr($k); ?>"><?php echo esc_html($label); ?></label></th>
                    <td>
                        <?php if ($type === 'lines') : ?>
                            <textarea id="ht-<?php echo esc_attr($k); ?>" name="harmony_t[<?php echo esc_attr($k); ?>]" rows="<?php echo $k === 'prices' ? 4 : 5; ?>" class="large-text"><?php echo esc_textarea($v); ?></textarea>
                        <?php else : ?>
                            <input type="text" id="ht-<?php echo esc_attr($k); ?>" name="harmony_t[<?php echo esc_attr($k); ?>]" value="<?php echo esc_attr($v); ?>" class="large-text">
                        <?php endif; ?>
                        <?php if ($help) : ?><p class="description"><?php echo esc_html($help); ?></p><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php
    }, 'gym_trainer', 'normal', 'high');
});

add_action('save_post_gym_trainer', function (int $post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!isset($_POST['harmony_trainer_nonce']) || !wp_verify_nonce($_POST['harmony_trainer_nonce'], 'harmony_save_trainer')) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    foreach (['personal', 'maser', 'athlete'] as $flag) {
        update_post_meta($post_id, '_harmony_' . $flag, empty($_POST['harmony_' . $flag]) ? 0 : 1);
    }
    $in = wp_unslash((array) ($_POST['harmony_t'] ?? []));
    foreach (harmony_trainer_fields() as $k => [$label, $type]) {
        $v = (string) ($in[$k] ?? '');
        update_post_meta($post_id, '_harmony_' . $k, $type === 'lines' ? sanitize_textarea_field($v) : sanitize_text_field($v));
    }
});

/** Osobní trenéři pro úvodní stránku. */
function harmony_personal_trainers(int $limit = 10): array
{
    return get_posts([
        'post_type' => 'gym_trainer',
        'post_status' => 'publish',
        'numberposts' => $limit,
        'meta_key' => '_harmony_personal',
        'meta_value' => '1',
        'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
    ]);
}

/** Lekce, které trenér vede (řádky rozvrhu). */
function harmony_trainer_slots(int $trainer_id): array
{
    if (!function_exists('harmony_get_schedule')) {
        return [];
    }
    return array_values(array_filter(harmony_get_schedule(), fn($r) => (int) $r['trainer_id'] === $trainer_id));
}
