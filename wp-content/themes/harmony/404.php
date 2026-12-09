<?php
get_header();
get_template_part('template-parts/page-hero', null, ['title' => 'Stránka nenalezena', 'sub' => 'Tahle stránka neexistuje nebo se přestěhovala.']);
?>
<div class="wrap entry">
    <p class="ctas">
        <a class="btn dark" href="<?php echo esc_url(home_url('/')); ?>">Na úvodní stránku</a>
        <a class="btn line" href="<?php echo esc_url(harmony_link('#rozvrh')); ?>">Rozvrh</a>
        <a class="btn line" href="<?php echo esc_url(harmony_link('#cenik')); ?>">Ceník</a>
    </p>
</div>
<?php
get_footer();
