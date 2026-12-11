<?php
/**
 * Fotky úvodní stránky: hero (víc fotek, prolínají se) + fotka pro každou ze tří karet „Co chcete dělat?“.
 * Nastavení: Harmony → Fotky úvodu (bez harmony-core: Vzhled → Fotky úvodu).
 */
defined('ABSPATH') || exit;

const HARMONY_HOME_PHOTOS = 'harmony_home_photos';

function harmony_home_cards(): array
{
    return ['lektor' => 'Cvičit s lektorem', 'sam' => 'Cvičit sám', 'relax' => 'Odpočinout si'];
}

function harmony_home_photos(): array
{
    $o = get_option(HARMONY_HOME_PHOTOS, []);
    $o = is_array($o) ? $o : [];
    $hero = array_values(array_filter(array_map('intval', (array) ($o['hero'] ?? [])), fn($id) => $id && wp_attachment_is_image($id)));
    $cards = [];
    foreach (harmony_home_cards() as $k => $_) {
        $id = (int) ($o['cards'][$k] ?? 0);
        $cards[$k] = $id && wp_attachment_is_image($id) ? $id : 0;
    }
    $interval = max(2, min(20, (int) ($o['interval'] ?? 3)));
    return ['hero' => $hero, 'cards' => $cards, 'interval' => $interval];
}

/** Pozadí hero: fotky jako vrstvy, první viditelná hned, další se střídají (main.js). */
function harmony_hero_bg(): void
{
    $p = harmony_home_photos();
    shuffle($p['hero']); // náhodné pořadí, i první fotka
    echo '<div class="hero-bg' . ($p['hero'] ? ' has-photos' : '') . '" aria-hidden="true"' . ($p['hero'] ? ' data-interval="' . (int) $p['interval'] . '"' : '') . '>';
    foreach ($p['hero'] as $i => $id) {
        echo wp_get_attachment_image($id, 'full', false, [
            'class' => 'hero-ph' . ($i === 0 ? ' on' : ''),
            'alt' => '',
            'sizes' => '100vw',
            'loading' => $i === 0 ? 'eager' : 'lazy',
            'fetchpriority' => $i === 0 ? 'high' : 'auto',
            'decoding' => 'async',
        ]);
    }
    echo '</div>';
}

/** Styl pro .ph karty (prázdný = původní barevná plocha). */
function harmony_card_ph(string $key): string
{
    $id = harmony_home_photos()['cards'][$key] ?? 0;
    $url = $id ? wp_get_attachment_image_url($id, 'harmony-card') : '';
    return $url ? ' style="background-image:url(' . esc_url($url) . ')"' : '';
}

/* ---------- administrace ---------- */

add_action('admin_menu', function () {
    $cap = defined('HARMONY_CAP') ? HARMONY_CAP : 'edit_pages';
    if (function_exists('harmony_render_schedule_page')) {
        add_submenu_page('harmony', 'Fotky úvodní stránky', 'Fotky úvodu', $cap, 'harmony-home-photos', 'harmony_render_home_photos');
    } else {
        add_theme_page('Fotky úvodní stránky', 'Fotky úvodu', $cap, 'harmony-home-photos', 'harmony_render_home_photos');
    }
}, 20);

add_action('admin_post_harmony_home_photos', function () {
    $cap = defined('HARMONY_CAP') ? HARMONY_CAP : 'edit_pages';
    if (!current_user_can($cap)) {
        wp_die('Nemáte oprávnění.');
    }
    check_admin_referer('harmony_home_photos');
    $hero = array_values(array_filter(array_map('intval', explode(',', (string) ($_POST['hero'] ?? '')))));
    $cards = [];
    foreach (harmony_home_cards() as $k => $_) {
        $cards[$k] = (int) ($_POST['card_' . $k] ?? 0);
    }
    update_option(HARMONY_HOME_PHOTOS, [
        'hero' => $hero,
        'cards' => $cards,
        'interval' => (int) ($_POST['interval'] ?? 3),
    ], false);
    wp_safe_redirect(add_query_arg('saved', 1, wp_get_referer() ?: admin_url()));
    exit;
});

add_action('admin_enqueue_scripts', function ($hook) {
    if (!str_contains($hook, 'harmony-home-photos')) {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script('jquery-ui-sortable');
});

function harmony_render_home_photos(): void
{
    $p = harmony_home_photos();
    $thumb = fn($id) => $id ? wp_get_attachment_image_url($id, 'medium') : '';
    ?>
    <div class="wrap hhp">
        <h1>Fotky úvodní stránky</h1>
        <?php if (!empty($_GET['saved'])) : ?><div class="notice notice-success is-dismissible"><p>Uloženo.</p></div><?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="harmony_home_photos">
            <?php wp_nonce_field('harmony_home_photos'); ?>

            <h2>Úvodní fotka (hero)</h2>
            <p class="description">Vyberte jednu nebo více fotek. Víc fotek se na webu střídá v náhodném pořadí a plynule prolíná. Přes fotky je tmavý filtr kvůli čitelnosti textu. Text je vlevo, takže hlavní motiv fotky by měl být spíš vpravo nebo uprostřed. Ideálně na šířku, aspoň 2000 px.</p>
            <input type="hidden" name="hero" id="hhp-hero" value="<?php echo esc_attr(implode(',', $p['hero'])); ?>">
            <ul class="hhp-list" id="hhp-list">
                <?php foreach ($p['hero'] as $id) : ?>
                    <li data-id="<?php echo (int) $id; ?>"><img src="<?php echo esc_url($thumb($id)); ?>" alt=""><button type="button" class="hhp-x" aria-label="Odebrat">×</button></li>
                <?php endforeach; ?>
            </ul>
            <p><button type="button" class="button button-primary" id="hhp-add">Přidat fotky</button></p>
            <p><label>Střídat každých <input type="number" name="interval" min="2" max="20" value="<?php echo (int) $p['interval']; ?>" style="width:60px"> s</label></p>

            <h2 style="margin-top:32px">Karty „Co chcete dělat?“</h2>
            <p class="description">Fotka v horní části každé karty. Ořízne se na šířku (cca 4 : 3), bez fotky zůstane barevná plocha.</p>
            <div class="hhp-cards">
                <?php foreach (harmony_home_cards() as $k => $label) : $id = $p['cards'][$k]; ?>
                    <div class="hhp-card" data-key="<?php echo esc_attr($k); ?>">
                        <strong><?php echo esc_html($label); ?></strong>
                        <div class="hhp-img"><?php if ($id) : ?><img src="<?php echo esc_url($thumb($id)); ?>" alt=""><?php else : ?><span>bez fotky</span><?php endif; ?></div>
                        <input type="hidden" name="card_<?php echo esc_attr($k); ?>" value="<?php echo (int) $id; ?>">
                        <button type="button" class="button hhp-pick">Vybrat fotku</button>
                        <button type="button" class="button-link hhp-clear"<?php echo $id ? '' : ' hidden'; ?>>Odebrat</button>
                    </div>
                <?php endforeach; ?>
            </div>

            <p style="margin-top:28px"><button class="button button-primary button-large">Uložit</button>
                <a class="button button-large" href="<?php echo esc_url(home_url('/')); ?>" target="_blank">Zobrazit web</a></p>
        </form>
    </div>
    <style>
        .hhp .hhp-list{display:flex;flex-wrap:wrap;gap:12px;margin:12px 0;min-height:20px}
        .hhp .hhp-list li{position:relative;width:220px;height:124px;margin:0;cursor:move;background:#ddd;border-radius:4px;overflow:hidden}
                .hhp .hhp-list img,.hhp .hhp-img img{width:100%;height:100%;object-fit:cover;display:block}
        .hhp .hhp-x{position:absolute;top:6px;right:6px;width:26px;height:26px;border:0;border-radius:50%;background:rgba(0,0,0,.65);color:#fff;font-size:18px;line-height:1;cursor:pointer}
        .hhp .hhp-cards{display:grid;grid-template-columns:repeat(3,minmax(0,260px));gap:20px;margin-top:12px}
        .hhp .hhp-card{display:flex;flex-direction:column;gap:8px;align-items:flex-start}
        .hhp .hhp-img{width:100%;aspect-ratio:4/3;background:#e5e5e5;border-radius:4px;overflow:hidden;display:flex;align-items:center;justify-content:center;color:#777}
        .hhp .hhp-list-ph{width:220px;height:124px;background:#f0f6fc;border:2px dashed #2271b1;margin:0}
    </style>
    <script>
    jQuery(function ($) {
        var $list = $('#hhp-list'), $val = $('#hhp-hero');
        function sync() { $val.val($list.children().map(function () { return $(this).data('id'); }).get().join(',')); }
        $list.sortable({ update: sync, placeholder: 'hhp-list-ph' });
        $list.on('click', '.hhp-x', function () { $(this).parent().remove(); sync(); });
        $('#hhp-add').on('click', function () {
            var f = wp.media({ title: 'Fotky do úvodu', button: { text: 'Přidat' }, multiple: 'add', library: { type: 'image' } });
            f.on('select', function () {
                f.state().get('selection').each(function (a) {
                    a = a.toJSON();
                    if ($list.children('[data-id="' + a.id + '"]').length) return;
                    var src = (a.sizes && (a.sizes.medium || a.sizes.full) || a).url;
                    $list.append($('<li>').attr('data-id', a.id).append($('<img alt="">').attr('src', src), '<button type="button" class="hhp-x" aria-label="Odebrat">×</button>'));
                });
                sync();
            });
            f.open();
        });
        $('.hhp-card').each(function () {
            var $c = $(this), $in = $c.find('input'), $img = $c.find('.hhp-img'), $clr = $c.find('.hhp-clear');
            $c.find('.hhp-pick').on('click', function () {
                var f = wp.media({ title: $c.find('strong').text(), button: { text: 'Použít' }, multiple: false, library: { type: 'image' } });
                f.on('select', function () {
                    var a = f.state().get('selection').first().toJSON();
                    $in.val(a.id);
                    $img.html($('<img alt="">').attr('src', (a.sizes && (a.sizes.medium || a.sizes.full) || a).url));
                    $clr.prop('hidden', false);
                });
                f.open();
            });
            $clr.on('click', function () { $in.val(0); $img.html('<span>bez fotky</span>'); $clr.prop('hidden', true); });
        });
    });
    </script>
    <?php
}
