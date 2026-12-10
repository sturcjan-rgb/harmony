<?php
defined('ABSPATH') || exit;

/**
 * Hlavní menu.
 * Když je v Vzhled → Menu přiřazené menu „Hlavní menu“, použije se (podmenu = rozbalovací panel,
 * popis položky = šedý podtitulek). Jinak se vypíše výchozí struktura z prototypu.
 */
class Harmony_Nav_Walker extends Walker_Nav_Menu
{
    public function start_lvl(&$output, $depth = 0, $args = null)
    {
        $output .= '<div class="drop"><ul>';
    }

    public function end_lvl(&$output, $depth = 0, $args = null)
    {
        $output .= '</ul></div>';
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $has = in_array('menu-item-has-children', (array) $item->classes, true);
        $output .= '<li' . ($depth === 0 && $has ? ' class="has"' : '') . '>';
        $small = $depth > 0 && $item->description ? '<small>' . esc_html($item->description) . '</small>' : '';
        $output .= sprintf('<a href="%s">%s%s</a>', esc_url($item->url), esc_html($item->title), $small);
    }

    public function end_el(&$output, $item, $depth = 0, $args = null)
    {
        $output .= '</li>';
    }
}

function harmony_default_nav(): array
{
    return [
        ['Rozvrh', harmony_link('#rozvrh')],
        ['Cvičení', harmony_link('cviceni'), [
            ['Posilovna a open gym', harmony_link('posilovna'), 'stroje Human, kardio, funkční zóna'],
            ['Skupinové lekce', harmony_link('cviceni') . '#lekce', 'kardio, síla, klid a mobilita'],
            ['Osobní trénink', harmony_link('treneri'), 'první konzultace zdarma'],
            ['Brazilské jiu-jitsu', harmony_link('jiu-jitsu'), 'dospělí i děti'],
        ]],
        ['Wellness', harmony_link('wellness'), [
            ['Sauna a bazének', harmony_link('wellness')],
            ['Masáže', harmony_link('wellness') . '#masaze'],
            ['Solárium', harmony_link('wellness')],
        ]],
        ['Děti', harmony_link('deti'), [
            ['Kids Academy 7–13 let', harmony_link('cviceni-pro-deti')],
            ['Jiu-jitsu pro děti', harmony_link('jiu-jitsu') . '#deti'],
            ['Příměstský tábor', harmony_link('cviceni-pro-deti')],
            ['Mama & Mimi Flow', harmony_link('cviceni-pro-maminky')],
        ]],
        ['Jiu-jitsu', harmony_link('jiu-jitsu')],
        ['Ceník', harmony_link('#cenik')],
        ['O klubu', harmony_link('o-nas'), [
            ['Novinky', harmony_link('novinky')],
            ['Trenéři a lektoři', harmony_link('treneri')],
            ['Galerie', harmony_link('galerie')],
            ['Partneři', harmony_link('partneri')],
        ]],
        ['Kontakt', harmony_link('kontakty')],
    ];
}

function harmony_nav(): void
{
    if (has_nav_menu('primary')) {
        wp_nav_menu([
            'theme_location' => 'primary',
            'container' => false,
            'menu_id' => 'menu',
            'items_wrap' => '<ul id="%1$s">%3$s</ul>',
            'depth' => 2,
            'walker' => new Harmony_Nav_Walker(),
        ]);
        return;
    }

    echo '<ul id="menu">';
    foreach (harmony_default_nav() as $item) {
        $kids = $item[2] ?? [];
        printf('<li%s><a href="%s">%s</a>', $kids ? ' class="has"' : '', esc_url($item[1]), esc_html($item[0]));
        if ($kids) {
            echo '<div class="drop"><ul>';
            foreach ($kids as $k) {
                printf('<li><a href="%s">%s%s</a></li>', esc_url($k[1]), esc_html($k[0]), !empty($k[2]) ? '<small>' . esc_html($k[2]) . '</small>' : '');
            }
            echo '</ul></div>';
        }
        echo '</li>';
    }
    echo '</ul>';
}
