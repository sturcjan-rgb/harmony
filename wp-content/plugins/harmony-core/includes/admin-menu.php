<?php
defined('ABSPATH') || exit;

add_action('admin_menu', function () {
    add_menu_page(
        'Harmony',
        'Harmony',
        HARMONY_CAP,
        'harmony',
        'harmony_render_schedule_page',
        'dashicons-calendar-alt',
        3
    );
    add_submenu_page('harmony', 'Rozvrh', 'Rozvrh', HARMONY_CAP, 'harmony', 'harmony_render_schedule_page');
    add_submenu_page('harmony', 'Otevírací doba', 'Otevírací doba', HARMONY_CAP, 'harmony-hours', 'harmony_render_hours_page');
    // „Změny a záskoky“ přidává typ obsahu harmony_change (show_in_menu => harmony).
});

add_action('admin_enqueue_scripts', function ($hook) {
    $screen = get_current_screen();
    $ours = str_contains($hook, 'harmony') || ($screen && $screen->post_type === 'harmony_change');
    if (!$ours) {
        return;
    }
    wp_enqueue_style('harmony-admin', HARMONY_CORE_URL . 'assets/admin.css', [], HARMONY_CORE_VERSION);
    wp_enqueue_script('harmony-admin', HARMONY_CORE_URL . 'assets/admin.js', [], HARMONY_CORE_VERSION, true);
});

/** Hlášky po uložení. */
function harmony_admin_saved_notice(): void
{
    if (!empty($_GET['saved'])) {
        echo '<div class="notice notice-success is-dismissible"><p>Uloženo.</p></div>';
    }
}

/** Seznam příspěvků daného typu pro <select>. */
function harmony_options(string $post_type, int $selected = 0, string $empty = '—'): string
{
    static $cache = [];
    $posts = $cache[$post_type] ??= get_posts([
        'post_type' => $post_type,
        'post_status' => 'publish',
        'numberposts' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    ]);
    $html = '<option value="0">' . esc_html($empty) . '</option>';
    foreach ($posts as $p) {
        $html .= sprintf(
            '<option value="%d"%s>%s</option>',
            $p->ID,
            selected($selected, $p->ID, false),
            esc_html(get_the_title($p))
        );
    }
    return $html;
}

/** Pole „lektor“: jeden text s našeptávačem profilů trenérů. */
function harmony_trainer_datalist(): string
{
    static $done = false;
    if ($done) {
        return '';
    }
    $done = true;
    $posts = get_posts(['post_type' => 'gym_trainer', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC']);
    $html = '<datalist id="harmony-trainers">';
    foreach ($posts as $p) {
        $html .= '<option value="' . esc_attr(get_the_title($p)) . '">';
    }
    return $html . '</datalist>';
}

/** Ze zadaného jména: [trainer_id, trainer_name] – když jméno sedí na profil, uloží se odkaz na něj. */
function harmony_resolve_trainer(string $name): array
{
    $name = trim(sanitize_text_field($name));
    if ($name === '') {
        return [0, ''];
    }
    global $wpdb;
    $id = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'gym_trainer' AND post_status = 'publish' AND LOWER(post_title) = LOWER(%s) LIMIT 1",
        $name
    ));
    return $id ? [$id, ''] : [0, $name];
}
