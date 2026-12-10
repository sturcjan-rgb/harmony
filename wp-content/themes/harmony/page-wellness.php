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
<?php if ($core) : ?>
    <section id="wellness" class="well-week">
        <div class="wrap">
            <div class="head"><h2 class="cond">Kdy je otevřeno</h2><p style="color:inherit;opacity:.8">Ve dny „na objednání“ vám saunu rádi zatopíme. Stačí si ji zarezervovat online nebo zavolat na recepci.</p></div>
            <div class="wtimes">
                <?php
                $today = harmony_today();
                $mon = new DateTimeImmutable(harmony_week_monday(), wp_timezone());
                for ($i = 0; $i < 7; $i++) :
                    $d = $mon->modify("+{$i} days")->format('Y-m-d');
                    $h = harmony_hours_for($d, 'wellness');
                    $open = (bool) harmony_ranges($h) && !$h['note']; ?>
                    <div class="wd<?php echo $open ? ' open' : ''; ?><?php echo $d === $today ? ' today' : ''; ?>">
                        <b><?php echo esc_html(harmony_day_names()[$i + 1]); ?></b>
                        <span><?php echo esc_html($h['note'] ?: harmony_hours_text($h)); ?><?php echo $h['label'] ? ' · ' . esc_html($h['label']) : ''; ?></span>
                    </div>
                <?php endfor; ?>
            </div>
            <div class="sauna-cta"><a class="btn dark" href="<?php echo esc_url(harmony_site('account')); ?>">Objednat saunu online</a><small>V rezervacích zvolte <b>Wellness</b> a čas, nebo zavolejte na <a href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a>.</small></div>
        </div>
    </section>
<?php endif; ?>

<div class="wrap">
    <div class="lbody">
        <div><div class="lbody-text"><?php echo $harmony_body; // phpcs:ignore ?></div></div>
        <aside class="side">
            <h3>Kolik to stojí</h3>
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
