<?php
/**
 * Partneři – partneři = příspěvky v kategorii „partneri“ (logo = náhledový obrázek, popis = stručný výpis/excerpt),
 * další loga = položky pluginu WP Logo Showcase (wlshowcase, odkaz v _wls_site_url),
 * sportovci = profily s příznakem „závodník“.
 */
get_header();
the_post();

$partners = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'category_name' => 'partneri', 'numberposts' => -1, 'orderby' => 'date', 'order' => 'ASC']);
$names = array_map(fn($p) => mb_strtolower(get_the_title($p)), $partners);

$logos = [];
foreach (get_posts(['post_type' => 'wlshowcase', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'menu_order date', 'order' => 'ASC']) as $l) {
    $title = get_the_title($l);
    $dup = false;
    foreach ($names as $n) {
        if (similar_text(mb_strtolower(strtok($title, ' ')), $n) >= 6 || str_contains($n, mb_strtolower(strtok($title, ' ')))) {
            $dup = true; // už je mezi hlavními partnery
        }
    }
    $img = get_the_post_thumbnail_url($l, 'medium') ?: get_post_meta($l->ID, '_wls_logo_img_url', true);
    if ($dup || !$img) {
        continue;
    }
    $logos[] = ['title' => $title, 'img' => $img, 'url' => get_post_meta($l->ID, '_wls_site_url', true)];
}

$athletes = get_posts(['post_type' => 'gym_trainer', 'post_status' => 'publish', 'numberposts' => -1, 'meta_key' => '_harmony_athlete', 'meta_value' => '1', 'orderby' => 'title', 'order' => 'ASC']);
$podporujeme = get_page_by_path('o-nas/podporujeme');

/** První externí odkaz v obsahu partnera = jeho web. */
$web = function (WP_Post $p): string {
    if (preg_match_all('~href="(https?://[^"]+)"~', $p->post_content, $m)) {
        foreach ($m[1] as $u) {
            $host = (string) parse_url($u, PHP_URL_HOST);
            if ($host && !str_contains($host, 'harmonypisek.cz') && !preg_match('~(^|\.)g\.co$|google\.|facebook\.|instagram\.~', $host)) {
                return $u;
            }
        }
    }
    return '';
};

harmony_sub_hero('Partneři', 'Vzájemná podpora a spolupráce má smysl. Děkujeme firmám, které s námi tvoří Harmony – a podporujeme písecké sportovce.', [
    [count($partners), 'partnerů'],
    [count($athletes), 'podporovaných sportovců'],
], '<a href="' . esc_url(harmony_link('o-nas')) . '">O klubu</a> / Partneři');
?>
<div class="wrap">
    <?php if ($partners) : ?>
        <div class="partners">
            <?php foreach ($partners as $p) :
                $logo = get_the_post_thumbnail_url($p, 'medium');
                $url = $web($p);
                $desc = has_excerpt($p) ? get_the_excerpt($p) : wp_trim_words(wp_strip_all_tags(strip_shortcodes($p->post_content)), 32); ?>
                <article class="partner">
                    <div class="plogo"><?php if ($logo) : ?><img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr(get_the_title($p)); ?>" loading="lazy"><?php endif; ?></div>
                    <h2><?php echo esc_html(preg_replace_callback('/\b(\p{Lu}{4,})\b/u', fn($m) => mb_convert_case($m[1], MB_CASE_TITLE), get_the_title($p))); ?></h2>
                    <p><?php echo esc_html($desc); ?></p>
                    <div class="plinks">
                        <?php if ($url) : ?><a class="btn" href="<?php echo esc_url($url); ?>" rel="noopener" target="_blank"><?php echo esc_html(preg_replace('~^www\.~', '', (string) parse_url($url, PHP_URL_HOST))); ?></a><?php endif; ?>
                        <a class="more" href="<?php echo esc_url(get_permalink($p)); ?>">Více o spolupráci</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($logos) : ?>
        <section class="sub-sec logos-sec">
            <h2 class="sec-h">Spolupracujeme také s</h2>
            <div class="logos">
                <?php foreach ($logos as $l) :
                    $tag = $l['url'] ? 'a' : 'span'; ?>
                    <<?php echo $tag; ?> class="lg"<?php echo $l['url'] ? ' href="' . esc_url($l['url']) . '" rel="noopener" target="_blank"' : ''; ?> title="<?php echo esc_attr($l['title']); ?>">
                        <img src="<?php echo esc_url($l['img']); ?>" alt="<?php echo esc_attr($l['title']); ?>" loading="lazy">
                    </<?php echo $tag; ?>>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($athletes) : ?>
        <section class="sub-sec" id="podporujeme">
            <h2 class="sec-h">Podporujeme písecké sportovce</h2>
            <p class="sec-p">Znáte nadaného sportovce, který potřebuje podporu? Napište nám a společně vymyslíme, jak mu na cestě za sportovními i životními cíli pomoct.</p>
            <?php harmony_people_grid($athletes, 'Závodník'); ?>
        </section>
    <?php endif; ?>

    <div class="people-cta" style="margin-bottom:100px">
        <p><strong>Chcete se stát partnerem Harmony?</strong> Nabízíme prezentaci v klubu i na webu, společné akce a soutěže pro naše návštěvníky.</p>
        <a class="btn" href="mailto:<?php echo esc_attr(harmony_site('email')); ?>?subject=Partnerství s Harmony"><?php echo esc_html(harmony_site('email')); ?></a>
        <a class="btn line" href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a>
    </div>
</div>
<?php get_footer();
