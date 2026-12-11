<?php
/**
 * Dětský kroužek – Harmony Sport Kids Academy.
 * Obsah je v šabloně (starý text stránky měl verzálky, emoji z FB a prošlé termíny táborů).
 */
get_header();
the_post();
harmony_sub_hero('Harmony Sport Kids Academy', 'Všestranný pohybový kroužek pro děti od 7 do 13 let. Celý školní rok, jednou týdně, s pravidelnou zpětnou vazbou pro rodiče.', [
    ['7–13 let', 'věk dětí'],
    ['Pátek', '14:30–15:25'],
    ['2 990 Kč', 'za pololetí'],
    ['Kdykoli', 'připojit se jde i během pololetí'],
], '<a href="' . esc_url(harmony_link('deti')) . '">Pro děti</a> / Dětský kroužek');

$pillars = [
    ['Všestranný pohyb', 'gymnastika, atletika, obratnost a koordinace'],
    ['Míčové a týmové hry', 'spolupráce, fair play a týmový duch'],
    ['Základy síly', 'posilování přizpůsobené dětem, správná technika'],
    ['Sebeobrana', 'základy bojových sportů, sebedůvěra a respekt'],
    ['Protažení', 'mobilita a prevence zranění'],
];
$poster = get_posts(['post_type' => 'attachment', 'name' => 'harmony-sport-kids-academy_krouzek_cviceni_deti_pisek_web', 'numberposts' => 1]);
$poster_id = $poster ? $poster[0]->ID : 0;
?>
<div class="wrap">
    <p class="kids-news"><b>Přihlášky na 1. pololetí 2026/27 jsou otevřené.</b> Přihlásit se můžete e-mailem nebo na recepci, připojit se jde i v průběhu pololetí.</p>

    <div class="bjj-times">
        <article class="prog">
            <span class="age">7–13 let</span>
            <h2>Kdy a kolik</h2>
            <ul class="when">
                <li><b>Pátek</b>14:30–15:25</li>
            </ul>
            <dl class="kids-price">
                <dt>Pololetí 2026/27</dt><dd>2 990 Kč<small>17–18 tréninků, cca 170 Kč za trénink</small></dd>
                <dt>Celý školní rok</dt><dd>5 600 Kč<small>cca 160 Kč za trénink</small></dd>
            </dl>
            <a class="btn" href="mailto:<?php echo esc_attr(harmony_site('email')); ?>?subject=<?php echo rawurlencode('Přihláška – Harmony Sport Kids Academy'); ?>">Chci přihlášku</a>
        </article>
        <article class="prog">
            <span class="age">co děti čeká</span>
            <h2>Pět pilířů kroužku</h2>
            <ul class="pillars">
                <?php foreach ($pillars as [$t, $d]) : ?>
                    <li><b><?php echo esc_html($t); ?></b><?php echo esc_html($d); ?></li>
                <?php endforeach; ?>
            </ul>
        </article>
    </div>

    <div class="lbody">
        <div>
            <div class="lbody-text">
                <h2>Pro koho kroužek je</h2>
                <p>Pro děti, které chtějí sport poznat ze všech stran. Místo jednoho sportu si vyzkouší gymnastiku, atletiku, míčové hry i základy sebeobrany a silového tréninku. Lektoři hlídají, aby se děti hlavně bavily a hýbaly a zároveň se něco naučily.</p>
                <h2>Zpětná vazba pro rodiče</h2>
                <p>Pravidelně vám dáme vědět, jak dítě dělá pokroky, co mu jde nejlépe a na jaké sporty má předpoklady. Pomůže vám to vybrat, čemu se věnovat dál.</p>
                <h2>Starší děti a jiné programy</h2>
                <p>Děti od 15 let mohou chodit na skupinové lekce v rozvrhu nebo do posilovny s trenérem. Od 6 let máme také <a href="<?php echo esc_url(harmony_link('jiu-jitsu') . '#deti'); ?>">brazilské jiu-jitsu pro děti</a> s prvním tréninkem zdarma.</p>
                <p>Příměstské tábory 2026 už proběhly. Termíny na rok 2027 zveřejníme tady a na recepci.</p>
            </div>
            <?php if ($poster_id) : ?>
                <figure class="kids-poster"><?php echo wp_get_attachment_image($poster_id, 'large', false, ['alt' => 'Pilíře kroužku Harmony Sport Kids Academy']); ?></figure>
            <?php endif; ?>
        </div>
        <aside class="side">
            <h3>Přihlášky a dotazy</h3>
            <p class="side-p">Napište nám, pošleme přihlášku a podrobnosti. Nebo se zastavte na recepci.</p>
            <a class="btn" href="mailto:<?php echo esc_attr(harmony_site('email')); ?>"><?php echo esc_html(harmony_site('email')); ?></a>
            <a class="btn line" href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a>
            <h3 class="mt">Další pro děti</h3>
            <p class="side-p"><a href="<?php echo esc_url(harmony_link('jiu-jitsu') . '#deti'); ?>">Jiu-jitsu pro děti</a> · <a href="<?php echo esc_url(harmony_link('deti')); ?>">Všechny programy</a></p>
        </aside>
    </div>
</div>
<?php get_footer();
