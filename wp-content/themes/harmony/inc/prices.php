<?php
defined('ABSPATH') || exit;

/**
 * Ceník (platí od 17. 11. 2025).
 * Zatím v kódu – v další fázi přesuneme do administrace (Harmony → Ceník), aby ho klub upravoval sám.
 */
function harmony_prices(): array
{
    return apply_filters('harmony_prices', [
        'valid_from' => '17. 11. 2025',
        'adult' => [
            'once' => [['Posilovna, 2 hodiny', '199 Kč'], ['Skupinová lekce', '199 Kč'], ['Wellness, 2 hodiny', '210 Kč'], ['Celý den bez wellness', '390 Kč']],
            'perm' => [['Lekce, 9 + 1 zdarma', '1 800 Kč'], ['Posilovna, 8 + 2 zdarma', '1 600 Kč'], ['Wellness', '2 000 Kč']],
            'mem' => [['Fit', '1690', 'posilovna, open gym, lekce'], ['All-in', '2190', 'vše + wellness']],
            'half' => 'Na půl roku bez wellness jen <b>1&nbsp;390&nbsp;Kč měsíčně</b> (8&nbsp;340&nbsp;Kč najednou).',
        ],
        'student' => [
            'once' => [['Posilovna, 2 hodiny', '199 Kč'], ['Skupinová lekce', '199 Kč'], ['Wellness, 2 hodiny', '210 Kč'], ['Celý den bez wellness', '290 Kč']],
            'perm' => [['Posilovna nebo lekce, 7 + 3 zdarma', '1 400 Kč'], ['Wellness', '2 000 Kč']],
            'mem' => [['Fit', '1390', 'posilovna, open gym, lekce'], ['All-in', '1890', 'vše + wellness']],
            'half' => 'Na půl roku bez wellness jen <b>990&nbsp;Kč měsíčně</b> (5&nbsp;940&nbsp;Kč najednou).',
        ],
        'fine' => 'Permanentky a členství jsou nepřenosné a nelze je přerušit ani prodloužit. MultiSport doplatek do wellness 75 Kč. K zapůjčení ručník 20 Kč, prostěradlo 35 Kč, zámek za vratnou zálohu 50 Kč.',
    ]);
}

function harmony_render_price_group(array $g): void
{
    $dl = function (array $rows) {
        foreach ($rows as [$k, $v]) {
            printf('<dt>%s</dt><dd>%s</dd>', esc_html($k), esc_html($v));
        }
    };
    ?>
    <div class="plan">
        <h3>Jednou si to zkusit</h3>
        <p class="sub">Bez závazku, platíte na recepci.</p>
        <dl><?php $dl($g['once']); ?></dl>
    </div>
    <div class="plan">
        <h3>Chodím občas</h3>
        <p class="sub">Permanentka na 10 vstupů, platí 3 měsíce.</p>
        <dl><?php $dl($g['perm']); ?></dl>
    </div>
    <div class="plan card">
        <h3>Chci chodit pravidelně</h3>
        <p class="sub">Členství, neomezený vstup na 30 dní.</p>
        <div class="mem">
            <?php foreach ($g['mem'] as [$k, $v, $x]) : ?>
                <div><div class="k"><?php echo esc_html($k); ?><span><?php echo esc_html($x); ?></span></div><div class="p"><?php echo esc_html($v); ?><small>Kč</small></div></div>
            <?php endforeach; ?>
        </div>
        <div class="half"><?php echo wp_kses($g['half'], ['b' => []]); ?></div>
        <a class="btn" href="<?php echo esc_url(harmony_site('account')); ?>">Koupit členství</a>
    </div>
    <?php
}
