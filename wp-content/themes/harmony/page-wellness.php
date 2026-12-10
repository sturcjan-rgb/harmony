<?php
/** Wellness: sauna, pára, bazének, masáže, solárium + otevírací doba wellness živě. */
get_header();
the_post();
[$harmony_body, $harmony_photos] = harmony_content_with_band();
$core = harmony_harmony_core_active();
$well = harmony_price_of('once', 'Wellness') ?: '210 Kč';
harmony_sub_hero('Wellness', 'Finská a parní sauna, ochlazovací bazének, odpočívárna, masáže a solárium. Po tréninku i místo něj.', [
    ['90 °C', 'finská sauna'],
    ['45 °C', 'parní sauna, vlhkost až 100 %'],
    [$well, 'vstup na 2 hodiny'],
    ['Út', 'jen pro ženy, na objednání'],
]);
$masers = get_posts(['post_type' => 'gym_trainer', 'post_status' => 'publish', 'numberposts' => -1, 'meta_key' => '_harmony_maser', 'meta_value' => '1', 'orderby' => 'title', 'order' => 'ASC']);
?>
<div class="wrap"><?php harmony_photo_band($harmony_photos); ?></div>


<div class="wrap">
    <div class="lbody">
        <div><div class="lbody-text"><?php echo $harmony_body; // phpcs:ignore ?></div></div>
        <aside class="side">
            <?php if ($core) : ?>
                <h3>Otevírací doba</h3>
                <?php harmony_hours_week_table('wellness'); ?>
                <p class="side-p" style="margin-top:12px">Ve dny „na objednání“ vám saunu rádi zatopíme – stačí ji rezervovat online (v rezervacích zvolte <b>Wellness</b>) nebo zavolat na <a href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a>.</p>
                <a class="btn" href="<?php echo esc_url(harmony_site('account')); ?>">Objednat saunu online</a>
                <h3 class="mt">Kolik to stojí</h3>
            <?php else : ?>
                <h3>Kolik to stojí</h3>
            <?php endif; ?>
            <?php harmony_price_table([
                ['Wellness, 2 hodiny', 'once', 'Wellness'],
                ['Permanentka na 10 vstupů', 'perm', 'Wellness'],
                ['Členství All-in (vše + wellness)', 'mem', 'All-in'],
            ]); ?>
            <p class="side-p" style="margin-top:12px">MultiSport doplatek do wellness 75 Kč. Ručník 20 Kč, prostěradlo 35 Kč.</p>
        </aside>
    </div>

    <?php if ($masers) : ?>
        <section class="sub-sec" id="masaze">
            <h2 class="sec-h">Masáže</h2>
            <p class="sec-p">Sportovní, rekondiční, relaxační, celostní i lymfatické masáže, baňkování a tejpování. Termín si domluvíte přímo s masérkou nebo na recepci, ceny najdete v profilu.</p>
            <?php harmony_people_grid($masers, 'Masáže'); ?>
        </section>
    <?php endif; ?>
</div>
<?php get_footer();
