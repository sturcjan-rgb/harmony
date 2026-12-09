<?php
get_header();
$title = is_home() ? (get_the_title((int) get_option('page_for_posts')) ?: 'Novinky') : (is_search() ? 'Hledání: ' . get_search_query() : wp_strip_all_tags(get_the_archive_title()));
get_template_part('template-parts/page-hero', null, ['title' => $title]);
?>
<div class="wrap archive">
    <?php if (have_posts()) : ?>
        <div class="news">
            <?php while (have_posts()) : the_post(); ?>
                <a class="nw" href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) : ?><span class="nw-img"><?php the_post_thumbnail('harmony-card'); ?></span><?php endif; ?>
                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('j. n. Y')); ?></time>
                    <h3><?php the_title(); ?></h3>
                    <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
                </a>
            <?php endwhile; ?>
        </div>
        <div class="pager"><?php the_posts_pagination(['mid_size' => 1, 'prev_text' => '←', 'next_text' => '→']); ?></div>
    <?php else : ?>
        <p>Nic jsme nenašli.</p>
    <?php endif; ?>
</div>
<?php
get_footer();
