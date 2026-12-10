<?php
/** Cvičení – rozcestník: posilovna, lekce, osobní trénink, jiu-jitsu + přehled lekcí a rozvrh. */
get_header();
the_post();
harmony_sub_hero('Cvičení', wp_strip_all_tags(get_the_content()) ?: 'Posilovna, open gym, přes 30 skupinových lekcí týdně a osobní trenéři.', [
    [harmony_price_of('once', 'Skupinová lekce') ?: '199 Kč', 'lekce nebo vstup do posilovny'],
    ['30+', 'lekcí týdně'],
    ['Zdarma', 'první konzultace s trenérem'],
]);
$cards = [
    ['Posilovna a open gym', 'Stroje Human, kardio zóna, funkční zóna s volnými vahami a fight zóna.', harmony_link('posilovna'), 'Jak to chodí a ceny'],
    ['Skupinové lekce', 'Kardio, síla, klid a mobilita. Pilates, Jumping, Kruhový trénink, Barre a další.', '#lekce', 'Přehled lekcí'],
    ['Osobní trénink', 'Plán na míru, diagnostika, jídelníčky. První konzultace zdarma.', harmony_link('treneri'), 'Vybrat trenéra'],
    ['Brazilské jiu-jitsu', 'Pro nováčky i pokročilé, pro dospělé i děti. Tatami ve fight zóně.', harmony_link('jiu-jitsu'), 'Tréninky a ceny'],
];
?>
<div class="wrap">
    <div class="hub">
        <?php foreach ($cards as [$t, $p, $u, $cta]) : ?>
            <a class="hub-card" href="<?php echo esc_url($u); ?>">
                <h2><?php echo esc_html($t); ?></h2>
                <p><?php echo esc_html($p); ?></p>
                <span class="go"><?php echo esc_html($cta); ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<?php get_template_part('template-parts/lessons'); ?>
<?php get_template_part('template-parts/schedule'); ?>
<?php get_footer();
