<?php
/**
 * Detail lekce – podle prototypu lekce.html.
 * Fotky z původního obsahu jsou vedlejší: vytáhneme je z textu a ukážeme jako malé náhledy v postranním panelu.
 */
get_header();

while (have_posts()) :
    the_post();
    $id = get_the_ID();
    $core = harmony_harmony_core_active();
    $cats = $core ? harmony_class_cats($id) : [];
    $catDefs = $core ? harmony_categories() : [];
    $level = (int) get_post_meta($id, '_harmony_level', true);
    $short = (string) get_post_meta($id, '_harmony_short', true);
    $prices = harmony_prices();

    // Text bez obrázků + seznam obrázků zvlášť
    [$body, $images] = harmony_split_images(apply_filters('the_content', get_the_content()));
    if (has_post_thumbnail()) {
        array_unshift($images, [
            'thumb' => get_the_post_thumbnail_url($id, 'thumbnail'),
            'full' => get_the_post_thumbnail_url($id, 'large'),
            'alt' => get_the_title(),
        ]);
    }
    $images = array_slice(array_values(array_unique($images, SORT_REGULAR)), 0, 9);

    // Pravidelné termíny z rozvrhu
    $rows = $core ? array_values(array_filter(harmony_get_schedule(), fn($r) => (int) $r['class_id'] === $id)) : [];
    $terms = [];
    foreach ($rows as $r) {
        foreach ($r['days'] as $d) {
            $terms[] = ['day' => $d, 'row' => $r];
        }
    }
    usort($terms, fn($a, $b) => [$a['day'], $a['row']['start']] <=> [$b['day'], $b['row']['start']]);

    // Změny v příštích 14 dnech pro tuto lekci
    $changes = [];
    if ($core) {
        foreach (harmony_get_range(harmony_today(), 14) as $date => $items) {
            foreach ($items as $i) {
                if ($i['class_id'] === $id && $i['status'] !== 'normal') {
                    $changes[] = [$date, $i];
                }
            }
        }
    }

    // Lektoři
    $lect = [];
    foreach ($rows as $r) {
        $name = harmony_slot_trainer($r);
        if ($name) {
            $lect[$name] = (int) $r['trainer_id'] ? get_permalink((int) $r['trainer_id']) : '';
        }
    }

    // Délka a sály
    $dur = 55;
    if ($rows && $rows[0]['end']) {
        $dur = harmony_min($rows[0]['end']) - harmony_min($rows[0]['start']);
    }
    $rooms = array_values(array_unique(array_filter(array_column($rows, 'room'))));
    $lvlTxt = ['', 'Pro začátečníky', 'Mírně pokročilí', 'Náročná'][$level] ?? '';

    // Podobné lekce (stejná hlavní kategorie)
    $related = [];
    if ($core && $cats) {
        foreach (harmony_group_classes() as $p) {
            $pc = harmony_class_cats($p->ID);
            if ($p->ID !== $id && $pc && $pc[0] === $cats[0]) {
                $related[] = $p;
            }
        }
        $related = array_slice($related, 0, 4);
    }
    ?>

    <section class="lhero">
        <div class="wrap">
            <p class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">Úvod</a> / <a href="<?php echo esc_url(harmony_link('#lekce')); ?>">Skupinové lekce</a> / <?php the_title(); ?></p>
            <?php if ($cats) : ?>
                <div class="tags">
                    <?php foreach ($cats as $i => $c) : ?>
                        <span class="tag <?php echo $i ? '' : 'main'; ?> c-<?php echo esc_attr($c); ?>"><span class="sw"></span><?php echo esc_html($catDefs[$c]['name']); ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <h1><?php the_title(); ?></h1>
            <?php if ($short) : ?><p class="lead"><?php echo esc_html($short); ?></p><?php endif; ?>
            <div class="facts">
                <div><b><?php echo (int) $dur; ?> min</b>délka lekce</div>
                <?php if ($level) : ?>
                    <div><b><span class="lvl"><?php for ($i = 1; $i <= 3; $i++) : ?><i class="<?php echo $i <= $level ? 'on' : ''; ?>"></i><?php endfor; ?></span></b><?php echo esc_html($lvlTxt); ?></div>
                <?php endif; ?>
                <div><b><?php echo $terms ? count($terms) . '× týdně' : '—'; ?></b><?php echo esc_html($rooms ? implode(', ', $rooms) : 'termín upřesníme'); ?></div>
                <div><b><?php echo esc_html($prices['adult']['once'][1][1]); ?></b>jednorázově, nebo v permanentce</div>
            </div>
        </div>
    </section>

    <div class="wrap">
        <div class="lbody">
            <div>
                <?php if (trim(wp_strip_all_tags($body))) : ?>
                    <h2>O lekci</h2>
                    <div class="lbody-text"><?php echo $body; // výstup the_content, bez obrázků ?></div>
                <?php elseif (current_user_can('edit_post', $id)) : ?>
                    <div class="ph-text">Tady zatím chybí delší popis: co se na lekci dělá, pro koho je vhodná, co si vzít s sebou. Doplníte ho v úpravě lekce. (Tuhle poznámku vidí jen přihlášení.)</div>
                <?php endif; ?>

                <h2>Kdy cvičíme</h2>
                <ul class="terms">
                    <?php foreach ($terms as $t) :
                        $r = $t['row']; ?>
                        <li>
                            <span class="d"><?php echo esc_html(harmony_t($r['start'])); ?></span>
                            <span><b><?php echo esc_html(harmony_day_names()[$t['day']]); ?></b><br><span class="w"><?php echo esc_html(trim(harmony_slot_trainer($r) . ($r['room'] ? ', ' . mb_strtolower($r['room']) : ''), ', ')); ?></span></span>
                            <a class="btn sm" href="<?php echo esc_url($r['booking_url'] ?: harmony_site('booking')); ?>">Rezervovat</a>
                        </li>
                    <?php endforeach; ?>
                    <?php if (!$terms) : ?>
                        <li><span></span><span class="w">Termín zatím upřesňujeme.</span><span></span></li>
                    <?php endif; ?>
                </ul>

                <?php if ($changes) : ?>
                    <div class="lchanges">
                        <h3>Změny v nejbližších dnech</h3>
                        <ul>
                            <?php foreach ($changes as [$date, $i]) : ?>
                                <li><b><?php echo esc_html(harmony_day_short()[harmony_weekday($date)] . ' ' . harmony_format_date($date) . ' ' . harmony_t($i['original']['start'] ?? $i['start'])); ?></b> <?php echo esc_html(harmony_status_text($i)); ?><?php echo $i['note'] ? ' – ' . esc_html($i['note']) : ''; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="side">
                <h3>Lekci vede</h3>
                <p class="side-p">
                    <?php if ($lect) :
                        $out = [];
                        foreach ($lect as $name => $url) {
                            $out[] = $url ? '<a href="' . esc_url($url) . '">' . esc_html($name) . '</a>' : esc_html($name);
                        }
                        echo implode(', ', $out);
                    else : ?>upřesníme<?php endif; ?>
                </p>
                <h3 class="mt">Rezervace</h3>
                <p class="side-p">Na lekci se rezervuje online. Přijďte aspoň 5 minut předem, jinak rezervace propadá.</p>
                <a class="btn" href="<?php echo esc_url(harmony_site('booking')); ?>">Rezervovat lekci</a>
                <a class="btn line" href="<?php echo esc_url(harmony_link('#cenik')); ?>">Ceník</a>

                <?php if ($images) : ?>
                    <h3 class="mt">Fotky</h3>
                    <div class="thumbs">
                        <?php foreach ($images as $img) : ?>
                            <a href="<?php echo esc_url($img['full']); ?>" target="_blank" rel="noopener"><img src="<?php echo esc_url($img['thumb']); ?>" alt="<?php echo esc_attr($img['alt']); ?>" loading="lazy" width="150" height="150"></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>

    <?php if ($related) : ?>
        <section class="rel">
            <div class="wrap">
                <h2>Podobné lekce</h2>
                <div class="lgrid">
                    <?php foreach ($related as $p) :
                        $pc = harmony_class_cats($p->ID); ?>
                        <a class="lc <?php echo esc_attr(harmony_cat_class($pc)); ?>" href="<?php echo esc_url(get_permalink($p)); ?>">
                            <div class="tags">
                                <?php foreach ($pc as $i => $c) : ?>
                                    <span class="tag <?php echo $i ? '' : 'main'; ?> c-<?php echo esc_attr($c); ?>"><span class="sw"></span><?php echo esc_html($catDefs[$c]['name']); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <h4><?php echo esc_html(get_the_title($p)); ?></h4>
                            <p><?php echo esc_html(get_post_meta($p->ID, '_harmony_short', true)); ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

<?php
endwhile;
get_footer();
