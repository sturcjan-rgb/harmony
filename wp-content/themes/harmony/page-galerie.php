<?php
/**
 * Galerie – fotky z typu obsahu gym_gallery (spravují se v administraci jako dřív: Galerie → přidat, náhledový obrázek, kategorie).
 */
get_header();
the_post();

[$photos, $used] = harmony_gallery_photos();
harmony_sub_hero('Galerie', 'Posilovna, open gym, sály, wellness i zázemí klubu. Přijďte se podívat i osobně – recepce vás ráda provede.', [[count($photos), 'fotek']], 'O klubu / Galerie');
?>
<div class="wrap gal-page">
    <?php if (count($used) > 1) : ?>
        <div class="chips gal-chips" id="galchips">
            <button type="button" data-g="" aria-pressed="true">Vše</button>
            <?php foreach ($used as $slug => $name) : ?>
                <button type="button" data-g="<?php echo esc_attr($slug); ?>" aria-pressed="false"><?php echo esc_html($name); ?></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($photos) : ?>
        <div class="gal" id="gal">
            <?php foreach ($photos as $p) : ?>
                <a href="<?php echo esc_url($p['full']); ?>" class="gal-i" data-lb data-cats="<?php echo esc_attr(implode(' ', $p['cats'])); ?>">
                    <img src="<?php echo esc_url($p['thumb']); ?>" alt="<?php echo esc_attr($p['alt']); ?>" loading="lazy">
                </a>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <p class="sec-p" style="padding:60px 0">Galerie je zatím prázdná.</p>
    <?php endif; ?>
</div>
<?php get_footer();
