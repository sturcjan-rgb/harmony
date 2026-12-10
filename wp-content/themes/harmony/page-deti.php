<?php
/** Pro děti – rozcestník programů. */
get_header();
the_post();
harmony_sub_hero('Pro děti', 'Pohybový kroužek, jiu-jitsu, příměstské tábory a lekce pro maminky s miminky.', [
    ['7–13 let', 'kroužek Kids Academy'],
    ['Zdarma', 'první trénink jiu-jitsu'],
    ['2× léto', 'příměstské tábory'],
]);
$programs = [
    ['Harmony Sport Kids Academy', '7–13 let', 'Všestranný pohybový kroužek: míčové sporty, gymnastika, atletika, týmové hry, základy sebeobrany a silového tréninku.', [['Pátek', '14:30–15:25']], '2 990 Kč za pololetí, 5 600 Kč za celý rok (1× týdně)', harmony_link('cviceni-pro-deti'), 'Kroužek a přihláška'],
    ['Brazilské jiu-jitsu pro děti', 'od 6 let', 'Sebevědomí, sebeobrana, disciplína a respekt. První trénink na zkoušku zdarma, stačí se nahlásit předem.', [['Úterý', '15:00–16:00'], ['Pátek', '14:30–15:30']], '2 990 Kč za pololetí (1× týdně), 4 990 Kč (2× týdně)', harmony_link('jiu-jitsu') . '#deti', 'Jiu-jitsu pro děti'],
    ['Příměstský tábor', 'léto', 'Pestrý program plný sportu, výletů do přírody a zábavy. Tábory 2026 už proběhly, termíny na rok 2027 zveřejníme.', [['2026', '20.–24. 7. a 10.–14. 8.']], 'přihlášky na recepci', harmony_link('cviceni-pro-deti'), 'Více o táborech'],
    ['Mama & Mimi Flow', 'maminky s miminky', 'Dech, core, pilates a silové cvičení s respektem k tělu po porodu. Miminka vítána, max. 10 na lekci.', [['Středa', '10:00']], (harmony_price_of('once', 'Skupinová lekce') ?: '199 Kč') . ' za lekci', harmony_link('cviceni-pro-maminky'), 'Lekce pro maminky'],
];
?>
<div class="wrap">
    <div class="programs">
        <?php foreach ($programs as [$t, $age, $p, $when, $price, $url, $cta]) : ?>
            <article class="prog">
                <span class="age"><?php echo esc_html($age); ?></span>
                <h2><?php echo esc_html($t); ?></h2>
                <p><?php echo esc_html($p); ?></p>
                <ul class="when"><?php foreach ($when as [$d, $h]) : ?><li><b><?php echo esc_html($d); ?></b><?php echo esc_html($h); ?></li><?php endforeach; ?></ul>
                <p class="price"><?php echo esc_html($price); ?></p>
                <a class="btn" href="<?php echo esc_url($url); ?>"><?php echo esc_html($cta); ?></a>
            </article>
        <?php endforeach; ?>
    </div>
    <div class="lbody">
        <div><div class="lbody-text"><?php the_content(); ?></div></div>
        <aside class="side">
            <h3>Přihlášky a dotazy</h3>
            <p class="side-p">Rádi vám poradíme, který program se pro vaše dítě hodí.</p>
            <a class="btn" href="tel:+420777622832">777 622 832</a>
            <a class="btn line" href="mailto:<?php echo esc_attr(harmony_site('email')); ?>"><?php echo esc_html(harmony_site('email')); ?></a>
        </aside>
    </div>
</div>
<?php get_footer();
