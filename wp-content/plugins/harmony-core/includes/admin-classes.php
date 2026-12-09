<?php
defined('ABSPATH') || exit;

/* ==========================================================================
 * Lekce (gym_class): kategorie, náročnost a krátký popis pro rozvrh a přehled lekcí
 * ========================================================================== */

add_action('add_meta_boxes_gym_class', function () {
    add_meta_box('harmony_class', 'Skupinová lekce na webu', 'harmony_render_class_box', 'gym_class', 'side', 'high');
});

function harmony_render_class_box(WP_Post $post): void
{
    $cats = harmony_class_cats($post->ID);
    $level = (int) get_post_meta($post->ID, '_harmony_level', true);
    $short = (string) get_post_meta($post->ID, '_harmony_short', true);
    wp_nonce_field('harmony_save_class', 'harmony_class_nonce');
    ?>
    <p><strong>Kategorie</strong><br><span class="description">První zaškrtnutá je hlavní (barva v rozvrhu). Bez kategorie se lekce v přehledu lekcí neukáže (vhodné pro služby jako solárium).</span></p>
    <p>
        <label for="harmony-main-cat">Hlavní</label><br>
        <select id="harmony-main-cat" name="harmony_cats[]">
            <option value="">— není skupinová lekce —</option>
            <?php foreach (harmony_categories() as $k => $c) : ?>
                <option value="<?php echo esc_attr($k); ?>" <?php selected($cats[0] ?? '', $k); ?>><?php echo esc_html($c['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>Vedlejší<br>
        <?php foreach (harmony_categories() as $k => $c) : ?>
            <label style="display:block"><input type="checkbox" name="harmony_cats_side[]" value="<?php echo esc_attr($k); ?>" <?php checked(in_array($k, array_slice($cats, 1), true)); ?>> <?php echo esc_html($c['name']); ?></label>
        <?php endforeach; ?>
    </p>
    <p>
        <label for="harmony-level"><strong>Náročnost</strong></label><br>
        <select id="harmony-level" name="harmony_level">
            <option value="0">—</option>
            <?php foreach ([1 => 'Lehká', 2 => 'Střední', 3 => 'Náročná'] as $n => $l) : ?>
                <option value="<?php echo (int) $n; ?>" <?php selected($level, $n); ?>><?php echo esc_html($l); ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label for="harmony-short"><strong>Krátký popis</strong> (1 věta do přehledu lekcí)</label>
        <textarea id="harmony-short" name="harmony_short" rows="3" style="width:100%"><?php echo esc_textarea($short); ?></textarea>
    </p>
    <?php
}

add_action('save_post_gym_class', function (int $post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!isset($_POST['harmony_class_nonce']) || !wp_verify_nonce($_POST['harmony_class_nonce'], 'harmony_save_class')) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    $valid = array_keys(harmony_categories());
    $main = sanitize_key(($_POST['harmony_cats'] ?? [''])[0] ?? '');
    $cats = [];
    if (in_array($main, $valid, true)) {
        $cats[] = $main;
        foreach ((array) ($_POST['harmony_cats_side'] ?? []) as $c) {
            $c = sanitize_key($c);
            if (in_array($c, $valid, true) && !in_array($c, $cats, true)) {
                $cats[] = $c;
            }
        }
    }
    if ($cats) {
        update_post_meta($post_id, '_harmony_cats', $cats);
    } else {
        delete_post_meta($post_id, '_harmony_cats');
    }
    update_post_meta($post_id, '_harmony_level', min(3, absint($_POST['harmony_level'] ?? 0)));
    update_post_meta($post_id, '_harmony_short', sanitize_textarea_field(wp_unslash($_POST['harmony_short'] ?? '')));
});
