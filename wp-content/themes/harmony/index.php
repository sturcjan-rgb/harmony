<?php
/**
 * Výpis novinek – čistě typografický: datum, velký nadpis, perex. Bez obrázků.
 */
get_header();
$title = is_home() ? (get_the_title((int) get_option('page_for_posts')) ?: 'Novinky') : (is_search() ? 'Hledání: ' . get_search_query() : wp_strip_all_tags(get_the_archive_title()));
get_template_part('template-parts/page-hero', null, ['title' => $title]);
$months = ['', 'ledna', 'února', 'března', 'dubna', 'května', 'června', 'července', 'srpna', 'září', 'října', 'listopadu', 'prosince'];
$lastYear = null;
$i = 0;
$paged = max(1, (int) get_query_var('paged'));
?>
<div class="wrap tnews">
    <?php if (have_posts()) : ?>
        <ol class="tn-list">
            <?php while (have_posts()) : the_post();
                $year = get_the_date('Y');
                $first = $i === 0 && $paged === 1;
                if ($year !== $lastYear && !$first) : ?>
                    <li class="tn-year" aria-hidden="true"><?php echo esc_html($year); ?></li>
                <?php endif;
                $lastYear = $year;
                $cats = get_the_category();
                $cat = $cats && $cats[0]->slug !== 'uncategorized' && $cats[0]->slug !== 'nezarazene' ? $cats[0]->name : '';
                ?>
                <li class="tn<?php echo $first ? ' tn-first' : ''; ?>">
                    <a href="<?php the_permalink(); ?>">
                        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                            <b><?php echo esc_html(get_the_date('j')); ?></b>
                            <span><?php echo esc_html($months[(int) get_the_date('n')] . ' ' . $year); ?></span>
                        </time>
                        <span class="tn-body">
                            <?php if ($cat) : ?><span class="tn-cat"><?php echo esc_html($cat); ?></span><?php endif; ?>
                            <span class="tn-title"><?php echo esc_html(harmony_nice_title(get_the_title())); ?></span>
                            <span class="tn-ex"><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()), $first ? 40 : 24)); ?></span>
                        </span>
                        <span class="tn-arrow" aria-hidden="true">→</span>
                    </a>
                </li>
            <?php $i++; endwhile; ?>
        </ol>
        <div class="pager"><?php the_posts_pagination(['mid_size' => 1, 'prev_text' => '← Novější', 'next_text' => 'Starší →']); ?></div>
    <?php else : ?>
        <p>Nic jsme nenašli.</p>
    <?php endif; ?>
</div>
<?php
get_footer();
