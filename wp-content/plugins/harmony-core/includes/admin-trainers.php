<?php
defined('ABSPATH') || exit;

/* Trenéři: zaměření a zobrazení mezi osobními trenéry na úvodní stránce. */

add_action('add_meta_boxes_gym_trainer', function () {
    add_meta_box('harmony_trainer', 'Na webu', function (WP_Post $post) {
        wp_nonce_field('harmony_save_trainer', 'harmony_trainer_nonce');
        ?>
        <p><label><input type="checkbox" name="harmony_personal" value="1" <?php checked((bool) get_post_meta($post->ID, '_harmony_personal', true)); ?>> Osobní trenér (zobrazit na úvodní stránce)</label></p>
        <p><label for="harmony-focus"><strong>Zaměření</strong> (krátce, např. „Kickbox a box“)</label>
            <input type="text" id="harmony-focus" name="harmony_focus" value="<?php echo esc_attr(get_post_meta($post->ID, '_harmony_focus', true)); ?>" style="width:100%"></p>
        <p class="description">Pořadí na webu určuje pole „Pořadí“ (Atributy stránky), případně abeceda.</p>
        <?php
    }, 'gym_trainer', 'side', 'high');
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
    update_post_meta($post_id, '_harmony_personal', empty($_POST['harmony_personal']) ? 0 : 1);
    update_post_meta($post_id, '_harmony_focus', sanitize_text_field(wp_unslash($_POST['harmony_focus'] ?? '')));
});

/** Osobní trenéři pro úvodní stránku. */
function harmony_personal_trainers(int $limit = 5): array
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
