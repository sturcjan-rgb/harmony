<?php
/** Kontakt: telefon, e-mail, adresa, mapa (načte se až po kliknutí), otevírací doba živě. */
get_header();
the_post();
$core = harmony_harmony_core_active();
$status = $core ? harmony_status_now('klub') : null;
harmony_sub_hero('Kontakt', 'Gregorova 2599, Písek. Recepce je vám k dispozici po celou otevírací dobu.');
// Mapa: statický obrázek z médií (harmony-mapa-gregorova-2599), viz níže
?>
<div class="wrap">
    <div class="kontakt">
        <div>
            <a class="big" href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a>
            <a class="mail" href="mailto:<?php echo esc_attr(harmony_site('email')); ?>"><?php echo esc_html(harmony_site('email')); ?></a>
            <address>Harmony Sport &amp; Relax Club<br><?php echo esc_html(harmony_site('street') . ', ' . harmony_site('city')); ?></address>
            <p class="side-p">Jiu-jitsu, dětské programy a paddleboardy: <a href="tel:+420777622832">777 622 832</a></p>
            <div class="ctas" style="margin-top:20px">
                <a class="btn" href="<?php echo esc_url(harmony_site('map')); ?>">Navigovat</a>
                <a class="btn line" href="<?php echo esc_url(harmony_site('facebook')); ?>">Facebook</a>
            </div>
        </div>
        <?php
        // Statická mapa (OpenStreetMap, uložená v médiích) – nic se nenačítá od třetích stran, klik otevře Google Mapy
        $mapImg = get_posts(['post_type' => 'attachment', 'name' => 'mapa-harmony-gregorova-2599-pisek', 'post_status' => 'inherit', 'numberposts' => 1]);
        ?>
        <a class="map map-static" href="<?php echo esc_url(harmony_site('map')); ?>" target="_blank" rel="noopener" aria-label="Otevřít v Google Mapách">
            <?php if ($mapImg) {
                echo wp_get_attachment_image($mapImg[0]->ID, 'full', false, ['alt' => 'Mapa: Harmony Sport & Relax Club, Gregorova 2599, Písek', 'loading' => 'lazy', 'sizes' => '(max-width: 900px) 100vw, 620px']);
            } ?>
            <span class="map-cta">Otevřít v Google Mapách</span>
        </a>
    </div>

    <?php if ($core) : ?>
        <div class="hours-2" id="oteviraci-doba">
            <div>
                <h2 class="sec-h">Klub</h2>
                <?php if ($status) : ?><p class="side-status <?php echo $status['open'] ? 'is-open' : ''; ?>"><span class="dot"></span><?php echo esc_html($status['text']); ?></p><?php endif; ?>
                <?php harmony_hours_week_table('klub'); ?>
            </div>
            <div>
                <h2 class="sec-h">Wellness</h2>
                <?php harmony_hours_week_table('wellness'); ?>
            </div>
        </div>
        <?php $changes = harmony_upcoming_hour_changes('klub', 60);
        if ($changes) : ?>
            <div class="lchanges"><h3>Změny otevírací doby</h3><ul>
                <?php foreach ($changes as $d => $h) : ?>
                    <li><b><?php echo esc_html(harmony_day_short()[harmony_weekday($d)] . ' ' . harmony_format_date($d)); ?></b> <?php echo esc_html(($h['label'] ? $h['label'] . ': ' : '') . harmony_hours_text($h)); ?></li>
                <?php endforeach; ?>
            </ul></div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="entry-content kontakt-fine"><?php the_content(); ?></div>
</div>
<?php get_footer();
