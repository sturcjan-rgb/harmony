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

/**
 * Výchozí hlavní menu (návrh klienta 12/2026).
 * Položka: [text, odkaz, podmenu]. Podmenu = seznam [text, odkaz, podtitulek],
 * nebo ['cols' => [[nadpis sloupce, [[text, odkaz, podtitulek], …]], …]] = široký panel se sloupci.
 */
function harmony_default_nav(): array
{
    return [
        ['Rozvrh lekcí', harmony_link('#rozvrh')],
        ['Služby', harmony_link('cviceni'), ['cols' => [
            ['Fitness', [
                ['Posilovna', harmony_link('posilovna'), 'stroje Human, kardio zóna'],
                ['Open gym', harmony_link('posilovna') . '#open-gym', 'funkční a fight zóna'],
                ['Osobní trenéři', harmony_link('treneri') . '#personal', 'první konzultace zdarma'],
            ]],
            ['Lekce', [
                ['Skupinové lekce', harmony_link('cviceni') . '#lekce', '30+ lekcí týdně'],
                ['Bojové sporty', harmony_link('jiu-jitsu'), 'brazilské jiu-jitsu'],
            ]],
            ['Relax', [
                ['Finská a parní sauna', harmony_link('wellness'), 'bazének, odpočívárna'],
                ['Masáže', harmony_link('wellness') . '#masaze'],
                ['Solárium', harmony_link('wellness') . '#solarium'],
            ]],
        ]]],
        ['Galerie', harmony_link('galerie')],
        ['Děti', harmony_link('deti'), [
            ['Dětský kroužek', harmony_link('cviceni-pro-deti')],
            ['Jiu-jitsu pro děti', harmony_link('jiu-jitsu') . '#deti'],
            // ['Příměstský tábor', harmony_link('cviceni-pro-deti')], – skrytý, dokud nejsou termíny 2027
        ]],
        ['Ceník', harmony_link('#cenik')],
        ['O nás', harmony_link('o-nas'), [
            ['Otevírací doba', harmony_link('kontakty') . '#oteviraci-doba'],
            ['Novinky', harmony_link('novinky')],
            ['Trenéři a lektoři', harmony_link('treneri')],
            ['Závodníci', harmony_link('treneri') . '#zavodnik'],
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
        $link = fn($k) => sprintf('<li><a href="%s">%s%s</a></li>', esc_url($k[1]), esc_html($k[0]), !empty($k[2]) ? '<small>' . esc_html($k[2]) . '</small>' : '');
        if (isset($kids['cols'])) {
            echo '<div class="drop mega">';
            foreach ($kids['cols'] as [$title, $links]) {
                printf('<div class="mcol"><p class="mh">%s</p><ul>%s</ul></div>', esc_html($title), implode('', array_map($link, $links)));
            }
            echo '</div>';
        } elseif ($kids) {
            echo '<div class="drop"><ul>' . implode('', array_map($link, $kids)) . '</ul></div>';
        }
        echo '</li>';
    }
    echo '</ul>';
}
