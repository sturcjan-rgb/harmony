<?php
/** Posilovna a open gym: jak to chodí, co tam je, kolik to stojí, trenéři. */
get_header();
the_post();
$core = harmony_harmony_core_active();
$status = $core ? harmony_status_now('klub') : null;
harmony_sub_hero('Posilovna a open gym', 'Stroje Human, kardio zóna, funkční open gym s fight zónou a osobní trenéři. Bez rezervace, kdykoli v otevírací době.', [
    [harmony_price_of('once', 'Posilovna') ?: '199 Kč', 'vstup na 2 hodiny'],
    ['7 dní', 'v týdnu'],
    ['Zdarma', 'první konzultace s trenérem'],
], '<a href="' . esc_url(harmony_link('cviceni')) . '">Cvičení</a> / Posilovna');
?>
<div class="wrap">
    <section class="steps-sec">
        <h2 class="sec-h">Jak to chodí</h2>
        <ol class="steps">
            <li><b>Přijďte</b><span>Kdykoli v otevírací době, rezervace není potřeba.</span></li>
            <li><b>Na recepci</b><span>Zaplaťte vstup na 2 hodiny, nebo načtěte permanentku či členství.</span></li>
            <li><b>Cvičte</b><span>Fitness instruktor vám kdykoli poradí nebo dopomůže u těžšího cviku.</span></li>
            <li><b>Chcete plán?</b><span>Domluvte si osobního trenéra, první konzultace a diagnostika jsou zdarma.</span></li>
        </ol>
    </section>

    <div class="lbody">
        <div>
            <div class="lbody-text"><?php the_content(); ?></div>
        </div>
        <aside class="side">
            <?php if ($status) : ?>
                <p class="side-status <?php echo $status['open'] ? 'is-open' : ''; ?>"><span class="dot"></span><?php echo esc_html($status['text']); ?></p>
            <?php endif; ?>
            <h3>Otevírací doba</h3>
            <?php harmony_hours_week_table('klub'); ?>
            <a class="btn line" href="<?php echo esc_url(harmony_link('kontakty')); ?>">Kontakt a mapa</a>
        </aside>
    </div>

    <section class="sub-sec" id="cena">
        <h2 class="sec-h">Kolik to stojí</h2>
        <div class="sub-prices">
            <?php harmony_price_table([
                ['Jednorázový vstup, 2 hodiny', 'once', 'Posilovna'],
                ['Celý den bez wellness', 'once', 'Celý den'],
                ['Permanentka na 10 vstupů', 'perm', 'Posilovna'],
                ['Členství Fit (posilovna, open gym, lekce)', 'mem', 'Fit'],
                ['Členství All-in (vše + wellness)', 'mem', 'All-in'],
            ]); ?>
            <p class="tnote">Permanentka platí 3 měsíce, členství je neomezený vstup na 30 dní. <a href="<?php echo esc_url(harmony_link('#cenik')); ?>">Celý ceník</a></p>
        </div>
    </section>
</div>

<?php get_template_part('template-parts/trainers-personal'); ?>

<?php get_footer();
