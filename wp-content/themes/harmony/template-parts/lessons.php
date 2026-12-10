<?php
$core = harmony_harmony_core_active();
$cats = $core ? harmony_categories() : [];
?>
<?php if ($core) :
    // Kdy se lekce koná (z týdenního rozvrhu): „Po 18:00, Čt 19:00“
    $when = [];
    foreach (harmony_get_schedule() as $row) {
        foreach ($row['days'] as $d) {
            $when[(int) $row['class_id']][] = [$d, $row['start']];
        }
    }
    $classes = harmony_group_classes();
    $mainCats = ['cardio', 'sila', 'mind'];
    ?>
    <!-- LEKCE -->
    <section id="lekce">
        <div class="wrap">
            <div class="lhead">
                <h3>Skupinové lekce</h3>
                <p>Každá lekce má jednu hlavní skupinu (barva v rozvrhu) a případně vedlejší. Filtr ukáže všechny lekce, které do skupiny patří.</p>
            </div>
            <div class="vchips" id="vchips">
                <button type="button" aria-pressed="true" data-v="">Všechny lekce <span class="n"><?php echo count($classes); ?></span></button>
                <?php foreach ($mainCats as $k) :
                    $n = count(array_filter($classes, fn($p) => in_array($k, harmony_class_cats($p->ID), true)));
                    if (!$n) continue; ?>
                    <button type="button" aria-pressed="false" data-v="<?php echo esc_attr($k); ?>" class="c-<?php echo esc_attr($k); ?>"><span class="sw"></span><?php echo esc_html($cats[$k]['name']); ?> <span class="n"><?php echo (int) $n; ?></span></button>
                <?php endforeach; ?>
            </div>
            <div class="lgrid" id="lgrid">
                <?php foreach ($classes as $p) :
                    $pc = harmony_class_cats($p->ID);
                    $lv = (int) get_post_meta($p->ID, '_harmony_level', true);
                    $w = $when[$p->ID] ?? [];
                    usort($w, fn($a, $b) => [$a[0], $a[1]] <=> [$b[0], $b[1]]);
                    $wtxt = implode(', ', array_slice(array_map(fn($x) => harmony_day_short()[$x[0]] . ' ' . harmony_t($x[1]), $w), 0, 3)) . (count($w) > 3 ? ' …' : '');
                    $short = get_post_meta($p->ID, '_harmony_short', true) ?: get_the_excerpt($p);
                    ?>
                    <a class="lc <?php echo esc_attr(harmony_cat_class($pc)); ?>" href="<?php echo esc_url(get_permalink($p)); ?>" data-cats="<?php echo esc_attr(implode(' ', $pc)); ?>">
                        <div class="tags">
                            <?php foreach ($pc as $i => $c) : ?>
                                <span class="tag <?php echo $i ? '' : 'main'; ?> c-<?php echo esc_attr($c); ?>"><span class="sw"></span><?php echo esc_html($cats[$c]['name']); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <h4><?php echo esc_html(get_the_title($p)); ?></h4>
                        <p><?php echo esc_html(wp_trim_words($short, 18)); ?></p>
                        <div class="meta">
                            <span><?php echo esc_html($wtxt ?: 'termín upřesníme'); ?></span>
                            <?php if ($lv) : ?>
                                <span class="lvl" title="Náročnost <?php echo (int) $lv; ?> ze 3"><?php for ($i = 1; $i <= 3; $i++) : ?><i class="<?php echo $i <= $lv ? 'on' : ''; ?>"></i><?php endfor; ?></span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php endif; ?>
