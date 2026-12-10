<?php
/**
 * Galerie – fotky z typu obsahu gym_gallery (spravují se v administraci jako dřív: Galerie → přidat, náhledový obrázek, kategorie).
 */
get_header();
the_post();

$items = get_posts(['post_type' => 'gym_gallery', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'menu_order date', 'order' => 'DESC']);
$tax = taxonomy_exists('gym_gallery_category') ? 'gym_gallery_category' : '';
$photos = [];
$used = [];
foreach ($items as $it) {
    $id = get_post_thumbnail_id($it);
    $file = $id ? get_attached_file($id) : '';
    if (!$id || !$file || !file_exists($file)) {
        continue; // chybí obrázek nebo soubor na disku
    }
    $terms = $tax ? wp_get_post_terms($it->ID, $tax) : [];
    $slugs = [];
    foreach (is_array($terms) ? $terms : [] as $t) {
        $slugs[] = $t->slug;
        $used[$t->slug] = $t->name;
    }
    $photos[] = [
        'thumb' => wp_get_attachment_image_url($id, 'harmony-card') ?: wp_get_attachment_image_url($id, 'large'),
        'full' => wp_get_attachment_image_url($id, 'large'),
        'alt' => get_the_title($it),
        'cats' => $slugs,
    ];
}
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
