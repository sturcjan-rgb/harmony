<?php
/** O klubu – krátký rozcestník: co u nás najdete, poprvé u nás, odkazy na další stránky o klubu. Text stránky je editovatelný. */
get_header();
the_post();
harmony_sub_hero('O klubu', 'Posilovna, skupinové lekce a wellness pod jednou střechou v Písku. Jsme tu pro vás 7 dní v týdnu, 12 měsíců v roce.', [
    ['160 m²', 'funkční a fight zóna'],
    ['2 sály', 'na skupinové lekce'],
    ['30+', 'lekcí týdně'],
    ['7 dní', 'v týdnu'],
]);
$cards = [
    ['Posilovna a open gym', 'Stroje Human, kardio zóna, volné váhy, funkční a fight zóna.', harmony_link('posilovna')],
    ['Skupinové lekce', 'Kardio, síla, klid a mobilita – ve dvou sálech od rána do večera.', harmony_link('cviceni') . '#lekce'],
    ['Osobní trenéři', 'Plán na míru, diagnostika, jídelníčky. První konzultace zdarma.', harmony_link('treneri')],
    ['Wellness', 'Finská a parní sauna, ochlazovací bazének, odpočívárna.', harmony_link('wellness')],
    ['Masáže a solárium', 'Sportovní, relaxační i lymfatické masáže, solárium Smartsun.', harmony_link('wellness') . '#masaze'],
    ['Pro děti', 'Kids Academy, jiu-jitsu pro děti, Mama & Mimi Flow.', harmony_link('deti')],
];
$beginner = [];
foreach (['zdrava-zada' => 'Zdravá záda', 'total-body' => 'Total Body', 'pilates' => 'Pilates'] as $slug => $label) {
    $c = get_page_by_path($slug, OBJECT, 'gym_class');
    if ($c && $c->post_status === 'publish') {
        $beginner[] = '<a href="' . esc_url(get_permalink($c)) . '">' . esc_html($label) . '</a>';
    }
}
$more = [
    ['Trenéři a lektoři', harmony_link('treneri')],
    ['Galerie', harmony_link('galerie')],
    ['Partneři', harmony_link('partneri')],
    ['Podporujeme sportovce', harmony_link('partneri') . '#podporujeme'],
    ['Novinky', harmony_link('novinky')],
    ['Kontakt a otevírací doba', harmony_link('kontakty')],
];
?>
<div class="wrap">
    <section class="sub-sec" style="padding-top:64px">
        <h2 class="sec-h">Pod jednou střechou</h2>
        <div class="hub hub-3" style="padding-top:0">
            <?php foreach ($cards as [$t, $p, $u]) : ?>
                <a class="hub-card" href="<?php echo esc_url($u); ?>"><h2><?php echo esc_html($t); ?></h2><p><?php echo esc_html($p); ?></p><span class="go">Více</span></a>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="lbody" style="padding-top:0">
        <div><div class="lbody-text"><?php the_content(); ?></div></div>
        <aside class="side">
            <h3>Poprvé u nás?</h3>
            <p class="side-p">Bojíte se první návštěvy? Zavolejte nebo se zastavte na recepci, rádi vás provedeme a poradíme.</p>
            <?php if ($beginner) : ?>
                <p class="side-p" style="margin-top:12px">Lekce vhodné na začátek: <?php echo implode(', ', $beginner); ?>.</p>
            <?php endif; ?>
            <p class="side-p" style="margin-top:12px">V posilovně je vám kdykoli k dispozici instruktor. S osobním trenérem máte první konzultaci a diagnostiku zdarma.</p>
            <a class="btn" href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a>
            <a class="btn line" href="<?php echo esc_url(harmony_link('#rozvrh')); ?>">Rozvrh lekcí</a>
        </aside>
    </div>

    <?php [$photos] = harmony_gallery_photos();
    if ($photos) :
        // výběr: z každé kategorie postupně, ať je vidět celý klub
        $pick = [];
        $byCat = [];
        foreach ($photos as $ph) {
            $byCat[$ph['cats'][0] ?? '-'][] = $ph;
        }
        while (count($pick) < 9 && $byCat) {
            foreach ($byCat as $k => &$list) {
                if ($list) {
                    $pick[] = array_shift($list);
                }
                if (!$list) {
                    unset($byCat[$k]);
                }
                if (count($pick) >= 9) {
                    break;
                }
            }
            unset($list);
        } ?>
        <section class="sub-sec">
            <div class="sec-row"><h2 class="sec-h">Jak to u nás vypadá</h2><a class="more" href="<?php echo esc_url(harmony_link('galerie')); ?>">Celá galerie (<?php echo count($photos); ?> fotek)</a></div>
            <div class="gal gal-8">
                <?php foreach ($pick as $ph) : ?>
                    <a href="<?php echo esc_url($ph['full']); ?>" class="gal-i" data-lb><img src="<?php echo esc_url($ph['thumb']); ?>" alt="<?php echo esc_attr($ph['alt']); ?>" loading="lazy"></a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <nav class="more-links" aria-label="O klubu">
        <?php foreach ($more as [$t, $u]) : ?><a href="<?php echo esc_url($u); ?>"><?php echo esc_html($t); ?></a><?php endforeach; ?>
    </nav>
</div>
<?php get_footer();
