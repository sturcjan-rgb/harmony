<?php
get_header();
while (have_posts()) :
    the_post();
    $kicker = get_post_type() === 'post' ? get_the_date('j. n. Y') : (get_post_type_object(get_post_type())->labels->singular_name ?? '');
    get_template_part('template-parts/page-hero', null, ['kicker' => $kicker]);
    ?>
    <article <?php post_class('entry wrap'); ?>>
        <?php if (has_post_thumbnail() && get_post_type() !== 'gym_trainer') : ?>
            <figure class="entry-thumb"><?php the_post_thumbnail('large'); ?></figure>
        <?php endif; ?>
        <div class="entry-content">
            <?php if (get_post_type() === 'gym_trainer' && has_post_thumbnail()) : ?>
                <figure class="entry-portrait"><?php the_post_thumbnail('harmony-portrait'); ?></figure>
            <?php endif; ?>
            <?php the_content(); ?>
        </div>
        <?php if (get_post_type() === 'gym_class' && function_exists('harmony_get_schedule')) :
            $slots = array_filter(harmony_get_schedule(), fn($r) => (int) $r['class_id'] === get_the_ID());
            if ($slots) : ?>
                <div class="entry-when">
                    <h2>Kdy lekce probíhá</h2>
                    <ul>
                        <?php foreach ($slots as $r) : ?>
                            <li><b><?php echo esc_html(implode(', ', array_map(fn($d) => harmony_day_names()[$d], $r['days']))); ?></b> <?php echo esc_html(harmony_t($r['start']) . ($r['end'] ? '–' . harmony_t($r['end']) : '')); ?><?php echo ($t = harmony_slot_trainer($r)) ? ' · ' . esc_html($t) : ''; ?><?php echo $r['room'] ? ' · ' . esc_html($r['room']) : ''; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="btn" href="<?php echo esc_url(harmony_site('booking')); ?>">Rezervovat</a>
                </div>
            <?php endif;
        endif; ?>
    </article>
<?php
endwhile;
get_footer();
