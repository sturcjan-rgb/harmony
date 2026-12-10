<?php
/** Brazilské jiu-jitsu – dospělí i děti. */
get_header();
the_post();
[$harmony_body, $harmony_photos] = harmony_content_with_band();
harmony_sub_hero('Brazilské jiu-jitsu', 'BJJ v Písku pro nováčky i pokročilé, pro dospělé i děti. Trénujeme na tatami ve fight zóně v sále 2.', [
    ['3× týdně', 'tréninky dospělých'],
    ['2× týdně', 'tréninky dětí'],
    ['Gi i no-gi', 'kimono i bez'],
    ['Zdarma', 'první trénink dětí'],
], '<a href="' . esc_url(harmony_link('cviceni')) . '">Cvičení</a> / Jiu-jitsu');
$athlete = get_page_by_path('stepan-kroupa-bjj', OBJECT, 'gym_trainer');
?>
<div class="wrap"><?php harmony_photo_band($harmony_photos); ?></div>
<div class="wrap">
    <div class="bjj-times">
        <article class="prog">
            <span class="age">dospělí a mládež 15+</span>
            <h2>Tréninky dospělých</h2>
            <ul class="when">
                <li><b>Pondělí</b>17:00–18:30</li>
                <li><b>Středa</b>17:00–18:30</li>
                <li><b>Pátek</b>15:30–17:00 <small>domlouváme ve WhatsApp skupině</small></li>
                <li><b>Sparringy</b>podle domluvy ve skupině</li>
            </ul>
            <p class="price">Cenu a vstup do skupiny vám řekneme na recepci nebo na telefonu.</p>
            <a class="btn" href="tel:+420777622832">777 622 832</a>
        </article>
        <article class="prog" id="deti">
            <span class="age">děti</span>
            <h2>Tréninky dětí</h2>
            <ul class="when">
                <li><b>Úterý</b>15:00–16:00</li>
                <li><b>Pátek</b>14:30–15:30</li>
            </ul>
            <p class="price">2 990 Kč za pololetí (1× týdně), 4 990 Kč (2× týdně). Kdo začne v průběhu roku, platí poměrnou část.</p>
            <a class="btn" href="mailto:<?php echo esc_attr(harmony_site('email')); ?>">Přihláška e-mailem</a>
        </article>
    </div>
    <div class="lbody">
        <div><div class="lbody-text"><?php echo $harmony_body; // phpcs:ignore ?></div></div>
        <aside class="side">
            <h3>Poprvé na tréninku?</h3>
            <p class="side-p">Doražte 15–20 minut předem, nebo se ozvěte dopředu. Rádi vás provedeme.</p>
            <a class="btn" href="tel:+420777622832">777 622 832</a>
            <a class="btn line" href="<?php echo esc_url(harmony_link('posilovna')); ?>">Open gym a fight zóna</a>
            <?php if ($athlete) : ?>
                <h3 class="mt">Naši závodníci</h3>
                <p class="side-p"><a href="<?php echo esc_url(get_permalink($athlete)); ?>"><?php echo esc_html(get_the_title($athlete)); ?></a> – mistr ČR ADCC 2025 a další medaile.</p>
            <?php endif; ?>
        </aside>
    </div>
</div>
<?php get_footer();
