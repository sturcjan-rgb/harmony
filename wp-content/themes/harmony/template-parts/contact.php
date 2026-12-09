<?php
$core = harmony_harmony_core_active();
?>
<section id="kontakt">
    <div class="wrap contact">
        <div>
            <a class="big" href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a>
            <a class="mail" href="mailto:<?php echo esc_attr(harmony_site('email')); ?>"><?php echo esc_html(harmony_site('email')); ?></a>
            <address>Harmony Sport &amp; Relax Club<br><?php echo esc_html(harmony_site('street') . ', ' . harmony_site('city')); ?></address>
            <div class="actions">
                <a class="btn" href="<?php echo esc_url(harmony_site('map')); ?>">Navigovat</a>
                <a class="btn line" href="<?php echo esc_url(harmony_site('facebook')); ?>">Facebook</a>
            </div>
        </div>
        <?php if ($core) :
            $today = harmony_today();
            $start = new DateTimeImmutable($today, wp_timezone());
            $special = harmony_upcoming_hour_changes('klub', 21);
            ?>
            <div class="hours">
                <h3>Otevírací doba klubu</h3>
                <table>
                    <?php for ($i = 0; $i < 7; $i++) :
                        $d = $start->modify("+{$i} days")->format('Y-m-d');
                        $h = harmony_hours_for($d, 'klub'); ?>
                        <tr class="<?php echo $d === $today ? 'now' : ''; ?><?php echo $h['source'] !== 'week' ? ' special' : ''; ?>">
                            <td><?php echo esc_html(harmony_day_names()[harmony_weekday($d)]); ?><?php echo $h['label'] ? ' <small>' . esc_html($h['label']) . '</small>' : ''; ?></td>
                            <td><?php echo esc_html(harmony_hours_text($h)); ?></td>
                        </tr>
                    <?php endfor; ?>
                </table>
                <?php foreach ($special as $d => $h) :
                    if ($d < $start->modify('+7 days')->format('Y-m-d')) continue; ?>
                    <p class="n"><?php echo esc_html(($h['label'] ?: 'Změna') . ' ' . harmony_format_date($d) . ': ' . harmony_hours_text($h) . '.'); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
