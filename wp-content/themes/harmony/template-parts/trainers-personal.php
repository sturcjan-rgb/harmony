<?php
$core = harmony_harmony_core_active();
?>
<?php if ($core) : ?>
    <?php $trainers = harmony_personal_trainers(10);
    if ($trainers) : ?>
        <!-- OSOBNÍ TRENÉŘI -->
        <section id="treneri">
            <div class="wrap">
                <div class="head">
                    <h2 class="cond">Osobní trenéři</h2>
                    <p>Trénink v posilovně na míru. První konzultace a diagnostika jsou zdarma, domluvíte se na recepci nebo přímo s trenérem.</p>
                </div>
                <div class="trainers">
                    <?php foreach ($trainers as $t) :
                        $img = harmony_trainer_photo($t); ?>
                        <a class="tr" href="<?php echo esc_url(get_permalink($t)); ?>"<?php echo $img ? ' style="background-image:url(\'' . esc_url($img) . '\')"' : ''; ?>>
                            <?php if (!$img) : ?><span class="ini"><?php echo esc_html(harmony_initials(get_the_title($t))); ?></span><?php endif; ?>
                            <h3><?php echo esc_html(get_the_title($t)); ?></h3>
                            <p><?php echo esc_html(get_post_meta($t->ID, '_harmony_focus', true)); ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
                <p class="more" style="margin-top:28px"><a href="<?php echo esc_url(harmony_link('treneri')); ?>">Všichni trenéři a lektoři</a></p>
            </div>
        </section>
    <?php endif; ?>

<?php endif; ?>
