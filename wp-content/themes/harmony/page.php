<?php
get_header();
while (have_posts()) :
    the_post();
    get_template_part('template-parts/page-hero');
    ?>
    <article <?php post_class('entry wrap'); ?>>
        <div class="entry-content">
            <?php the_content(); ?>
        </div>
    </article>
<?php
endwhile;
get_footer();
