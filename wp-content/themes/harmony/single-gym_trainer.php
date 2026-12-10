<?php
/**
 * Profil trenéra – jednotná struktura:
 * O mně · Certifikace · Služby · (Úspěchy) · Rozvrh · Cena · Citát · Rezervovat
 */
get_header();

while (have_posts()) :
    the_post();
    $id = get_the_ID();
    $m = function_exists('harmony_trainer_meta') ? harmony_trainer_meta($id) : [];
    $m += ['focus' => '', 'certs' => [], 'services' => [], 'achievements' => [], 'prices' => [], 'quote' => '', 'quote_author' => '', 'phone' => '', 'instagram' => '', 'personal' => false, 'maser' => false, 'athlete' => false];
    $slots = function_exists('harmony_trainer_slots') ? harmony_trainer_slots($id) : [];
    $isLektor = (bool) $slots;
    $name = get_the_title();
    $first = explode(' ', preg_replace('/^(Bc|Mgr|Ing)\.\s*/u', '', $name))[0];

    // O mně: obsah bez obrázků (fotky ze starého obsahu jsou vedlejší)
    [$about, $images] = harmony_split_images(apply_filters('the_content', get_the_content()));
    if (str_contains(mb_strtolower(wp_strip_all_tags($about)), 'připravujeme') && mb_strlen(wp_strip_all_tags($about)) < 60) {
        $about = '';
    }

    // Termíny lekcí
    $terms = [];
    foreach ($slots as $r) {
        foreach ($r['days'] as $d) {
            $terms[] = ['day' => $d, 'row' => $r];
        }
    }
    usort($terms, fn($a, $b) => [$a['day'], $a['row']['start']] <=> [$b['day'], $b['row']['start']]);

    // Role
    $roles = [];
    if ($m['personal']) $roles[] = 'Osobní trenér';
    if ($isLektor) $roles[] = 'Lektor lekcí';
    if ($m['maser']) $roles[] = 'Masáže';
    if ($m['athlete']) $roles[] = 'Závodník';

    // Rezervace: lektor → rezervační systém, trenér/masér → telefon
    $phone = $m['phone'] ?: harmony_site('phone');
    $phoneHref = '+420' . preg_replace('/\D/', '', preg_replace('/^\+?420/', '', $phone));
    $canBookPersonal = $m['personal'] || $m['maser'];
    ?>

    <section class="lhero thero">
        <div class="wrap thero-grid">
            <div>
                <p class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">Úvod</a> / <a href="<?php echo esc_url(harmony_link('treneri')); ?>">Trenéři a lektoři</a> / <?php echo esc_html($name); ?></p>
                <?php if ($roles) : ?>
                    <div class="tags"><?php foreach ($roles as $i => $r) : ?><span class="tag rtag<?php echo $i ? '' : ' main'; ?>"><?php echo esc_html($r); ?></span><?php endforeach; ?></div>
                <?php endif; ?>
                <h1><?php echo esc_html($name); ?></h1>
                <?php if ($m['focus']) : ?><p class="lead"><?php echo esc_html($m['focus']); ?></p><?php endif; ?>
                <div class="facts">
                    <?php if ($isLektor) : ?><div><b><?php echo count($terms); ?>× týdně</b>vede lekce</div><?php endif; ?>
                    <?php if ($m['certs']) : ?><div><b><?php echo count($m['certs']); ?></b><?php echo count($m['certs']) === 1 ? 'certifikace' : (count($m['certs']) < 5 ? 'certifikace' : 'certifikací a kurzů'); ?></div><?php endif; ?>
                    <?php if ($m['personal']) : ?><div><b>Zdarma</b>první konzultace</div><?php endif; ?>
                    <?php if ($m['instagram']) : ?><div><b><a href="https://www.instagram.com/<?php echo esc_attr(ltrim($m['instagram'], '@')); ?>/" rel="noopener"><?php echo esc_html('@' . ltrim($m['instagram'], '@')); ?></a></b>Instagram</div><?php endif; ?>
                </div>
            </div>
            <?php if (harmony_trainer_photo($id)) : ?>
                <figure class="tphoto"><?php the_post_thumbnail('harmony-portrait', ['alt' => esc_attr($name)]); ?></figure>
            <?php endif; ?>
        </div>
    </section>

    <div class="wrap">
        <div class="lbody">
            <div>
                <?php if (trim(wp_strip_all_tags($about))) : ?>
                    <h2>O mně</h2>
                    <div class="lbody-text"><?php echo $about; ?></div>
                <?php elseif (current_user_can('edit_post', $id)) : ?>
                    <div class="ph-text">Tady zatím chybí text „O mně“. Doplníte ho v úpravě trenéra. (Tuhle poznámku vidí jen přihlášení.)</div>
                <?php endif; ?>

                <?php if ($m['certs']) : ?>
                    <h2>Certifikace</h2>
                    <ul class="tlist"><?php foreach ($m['certs'] as $c) : ?><li><?php echo esc_html($c); ?></li><?php endforeach; ?></ul>
                <?php endif; ?>

                <?php if ($m['services']) : ?>
                    <h2>Služby</h2>
                    <ul class="tlist tick"><?php foreach ($m['services'] as $s) : ?><li><?php echo esc_html($s); ?></li><?php endforeach; ?></ul>
                <?php endif; ?>

                <?php if ($m['achievements']) : ?>
                    <h2>Úspěchy</h2>
                    <ul class="tlist"><?php foreach ($m['achievements'] as $a) : ?><li><?php echo esc_html($a); ?></li><?php endforeach; ?></ul>
                <?php endif; ?>

                <?php if ($terms) : ?>
                    <h2>Rozvrh</h2>
                    <ul class="terms">
                        <?php foreach ($terms as $t) :
                            $r = $t['row'];
                            $cl = (int) $r['class_id']; ?>
                            <li>
                                <span class="d"><?php echo esc_html(harmony_t($r['start'])); ?></span>
                                <span><b><?php echo $cl ? '<a href="' . esc_url(get_permalink($cl)) . '">' . esc_html(get_the_title($cl)) . '</a>' : ''; ?></b><br><span class="w"><?php echo esc_html(harmony_day_names()[$t['day']] . ($r['room'] ? ', ' . mb_strtolower($r['room']) : '')); ?></span></span>
                                <a class="btn sm" href="<?php echo esc_url($r['booking_url'] ?: harmony_site('booking')); ?>">Rezervovat</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!$m['athlete'] || $m['prices']) : ?>
                    <h2>Cena</h2>
                    <?php if ($m['prices']) : ?>
                        <div class="tprices">
                            <?php foreach ($m['prices'] as $line) :
                                $parts = array_map('trim', explode('|', $line, 2)); ?>
                                <div class="pr2"><span><?php echo esc_html($parts[0]); ?></span><b><?php echo esc_html(isset($parts[1]) ? (function_exists('harmony_price') ? harmony_price($parts[1]) : $parts[1]) : ''); ?></b></div>
                            <?php endforeach; ?>
                        </div>
                    <?php elseif ($isLektor && !$canBookPersonal) : ?>
                        <p class="tnote">Skupinová lekce <b><?php echo esc_html(harmony_price_of('once', 'Skupinová lekce') ?: '199 Kč'); ?></b> jednorázově, nebo v permanentce. <a href="<?php echo esc_url(harmony_link('#cenik')); ?>">Celý ceník</a></p>
                    <?php elseif ($m['maser'] && !$m['personal']) : ?>
                        <p class="tnote">Ceny masáží najdete v <a href="<?php echo esc_url(harmony_link('cenik-masazi')); ?>">ceníku masáží</a>, termín domluvíte telefonicky.</p>
                    <?php else : ?>
                        <p class="tnote">Cena po domluvě. První konzultace je zdarma. <a href="<?php echo esc_url(harmony_link('cenik-osobnich-treneru')); ?>">Ceník osobních trenérů</a></p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <aside class="side">
                <?php if ($canBookPersonal) : ?>
                    <h3><?php echo $m['personal'] ? 'Domluvit trénink' : 'Objednat masáž'; ?></h3>
                    <p class="side-p">Zavolejte <?php echo $m['phone'] ? esc_html($first) : 'na recepci'; ?> a domluvte si termín.</p>
                    <a class="btn" href="tel:<?php echo esc_attr($phoneHref); ?>"><?php echo esc_html($phone); ?></a>
                    <?php if ($isLektor) : ?><a class="btn line" href="<?php echo esc_url(harmony_site('booking')); ?>">Rezervovat lekci</a><?php endif; ?>
                <?php elseif ($isLektor) : ?>
                    <h3>Rezervace</h3>
                    <p class="side-p">Na lekci se rezervuje online. Přijďte aspoň 5 minut předem, jinak rezervace propadá.</p>
                    <a class="btn" href="<?php echo esc_url(harmony_site('booking')); ?>">Rezervovat lekci</a>
                <?php else : ?>
                    <h3>Přijďte k nám</h3>
                    <p class="side-p">Posilovna, open gym, lekce i wellness v Písku, sedm dní v týdnu.</p>
                    <a class="btn" href="<?php echo esc_url(harmony_link('#cenik')); ?>">Ceník</a>
                <?php endif; ?>
                <?php if ($images) : ?>
                    <h3 class="mt">Fotky</h3>
                    <div class="thumbs">
                        <?php foreach (array_slice($images, 0, 8) as $img) : ?>
                            <a href="<?php echo esc_url($img['full']); ?>" target="_blank" rel="noopener"><img src="<?php echo esc_url($img['thumb']); ?>" alt="<?php echo esc_attr($img['alt'] ?: $name); ?>" loading="lazy" width="150" height="150"></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>

    <?php if ($m['quote']) : ?>
        <section class="tquote">
            <div class="wrap">
                <blockquote><?php echo esc_html(trim($m['quote'], " \"„“”")); ?></blockquote>
                <cite><?php echo esc_html($m['quote_author'] ?: $name); ?></cite>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!$m['athlete'] || $isLektor) : ?>
        <section class="tcta">
            <div class="wrap">
                <h2>Rezervovat</h2>
                <div class="ctas">
                    <?php if ($isLektor) : ?><a class="btn" href="<?php echo esc_url(harmony_site('booking')); ?>">Rezervovat lekci</a><?php endif; ?>
                    <?php if ($canBookPersonal) : ?><a class="btn<?php echo $isLektor ? ' line' : ''; ?>" href="tel:<?php echo esc_attr($phoneHref); ?>"><?php echo esc_html(($m['personal'] ? 'Domluvit trénink: ' : 'Objednat masáž: ') . $phone); ?></a><?php endif; ?>
                    <?php if (!$isLektor && !$canBookPersonal) : ?><a class="btn" href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>">Recepce <?php echo esc_html(harmony_site('phone')); ?></a><?php endif; ?>
                    <a class="btn line" href="<?php echo esc_url(harmony_link('treneri')); ?>">Všichni trenéři</a>
                </div>
            </div>
        </section>
    <?php endif; ?>

<?php
endwhile;
get_footer();
