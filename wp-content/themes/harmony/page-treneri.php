<?php
/**
 * Stránka „Trenéři“ (slug treneri) – mřížka všech trenérů a lektorů.
 * Profily = typ obsahu gym_trainer; lektoři bez profilu se doplní z rozvrhu (jen jméno a lekce).
 */
get_header();

$core = harmony_harmony_core_active();

// Kdo co vede (z týdenního rozvrhu): id profilu nebo jméno → [lekce]
$teaches = [];
if ($core) {
    foreach (harmony_get_schedule() as $r) {
        $key = (int) $r['trainer_id'] ?: 'n:' . ($r['trainer_name'] ?? '');
        if ($key === 'n:') {
            continue;
        }
        $class = harmony_post_title((int) $r['class_id']);
        if ($class) {
            $teaches[$key][$class] = $r['class_id'] ? get_permalink((int) $r['class_id']) : '';
        }
    }
}

$people = [];
foreach (get_posts(['post_type' => 'gym_trainer', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC']]) as $t) {
    $personal = (bool) get_post_meta($t->ID, '_harmony_personal', true);
    $maser = (bool) get_post_meta($t->ID, '_harmony_maser', true);
    $athlete = (bool) get_post_meta($t->ID, '_harmony_athlete', true);
    $lessons = $teaches[$t->ID] ?? [];
    $people[] = [
        'name' => get_the_title($t),
        'url' => get_permalink($t),
        'img' => get_the_post_thumbnail_url($t, 'harmony-portrait'),
        'focus' => get_post_meta($t->ID, '_harmony_focus', true),
        'lessons' => $lessons,
        'roles' => array_values(array_filter([$personal ? 'personal' : '', $lessons ? 'lektor' : '', $maser ? 'maser' : '', $athlete ? 'zavodnik' : ''])),
    ];
}
foreach ($teaches as $key => $lessons) {
    if (is_string($key) && str_starts_with($key, 'n:')) {
        $people[] = ['name' => substr($key, 2), 'url' => '', 'img' => '', 'focus' => '', 'lessons' => $lessons, 'roles' => ['lektor']];
    }
}

// Osobní trenéři první, pak lektoři, pak ostatní; v rámci skupiny abecedně
$rank = fn($p) => in_array('personal', $p['roles'], true) ? 0 : (in_array('lektor', $p['roles'], true) ? 1 : (in_array('maser', $p['roles'], true) ? 2 : (in_array('zavodnik', $p['roles'], true) ? 3 : 4)));
usort($people, fn($a, $b) => [$rank($a), $a['name']] <=> [$rank($b), $b['name']]);

$count = fn($role) => count(array_filter($people, fn($p) => in_array($role, $p['roles'], true)));
$initials = function (string $name) {
    $parts = preg_split('/\s+/', trim(preg_replace('/\(.*?\)|\b(Bc|Mgr|Ing|MUDr)\.\s*/u', '', $name)));
    return mb_strtoupper(implode('', array_map(fn($p) => mb_substr($p, 0, 1), array_slice($parts, 0, 2))));
};

get_template_part('template-parts/page-hero', null, [
    'title' => get_the_title(),
    'sub' => 'Osobní trenéři v posilovně a lektoři skupinových lekcí. První konzultace s osobním trenérem je zdarma.',
]);
?>

<div class="wrap people-page">
    <div class="vchips" id="pchips">
        <button type="button" aria-pressed="true" data-r="">Všichni <span class="n"><?php echo count($people); ?></span></button>
        <button type="button" aria-pressed="false" data-r="personal">Osobní trenéři <span class="n"><?php echo (int) $count('personal'); ?></span></button>
        <button type="button" aria-pressed="false" data-r="lektor">Lektoři lekcí <span class="n"><?php echo (int) $count('lektor'); ?></span></button>
        <?php if ($n = $count('maser')) : ?><button type="button" aria-pressed="false" data-r="maser">Masáže <span class="n"><?php echo (int) $n; ?></span></button><?php endif; ?>
        <?php if ($n = $count('zavodnik')) : ?><button type="button" aria-pressed="false" data-r="zavodnik">Závodníci <span class="n"><?php echo (int) $n; ?></span></button><?php endif; ?>
        <?php if ($others = count(array_filter($people, fn($p) => !$p['roles']))) : ?>
            <button type="button" aria-pressed="false" data-r="ostatni">Další <span class="n"><?php echo (int) $others; ?></span></button>
        <?php endif; ?>
    </div>

    <div class="people">
        <?php foreach ($people as $p) :
            $tag = $p['url'] ? 'a' : 'div'; ?>
            <<?php echo $tag; ?> class="person<?php echo $p['img'] ? '' : ' no-img'; ?>" data-roles="<?php echo esc_attr($p['roles'] ? implode(' ', $p['roles']) : 'ostatni'); ?>"<?php echo $p['url'] ? ' href="' . esc_url($p['url']) . '"' : ''; ?>>
                <span class="pp"<?php echo $p['img'] ? ' style="background-image:url(\'' . esc_url($p['img']) . '\')"' : ''; ?>>
                    <?php if (!$p['img']) : ?><span class="ini"><?php echo esc_html($initials($p['name'])); ?></span><?php endif; ?>
                    <?php if (in_array('personal', $p['roles'], true)) : ?><span class="badge">Osobní trenér</span><?php elseif (in_array('maser', $p['roles'], true)) : ?><span class="badge">Masáže</span><?php elseif (in_array('zavodnik', $p['roles'], true)) : ?><span class="badge">Závodník</span><?php endif; ?>
                </span>
                <span class="pb">
                    <span class="pn"><?php echo esc_html($p['name']); ?></span>
                    <?php if ($p['focus']) : ?><span class="pf"><?php echo esc_html($p['focus']); ?></span><?php endif; ?>
                    <?php if ($p['lessons']) : ?><span class="pl"><?php echo esc_html(implode(' · ', array_keys($p['lessons']))); ?></span><?php endif; ?>
                </span>
            </<?php echo $tag; ?>>
        <?php endforeach; ?>
    </div>

    <div class="people-cta">
        <p>Chcete trénovat s osobním trenérem? Domluvte se na recepci nebo zavolejte.</p>
        <a class="btn dark" href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a>
        <a class="btn line" href="<?php echo esc_url(harmony_link('cenik-osobnich-treneru')); ?>">Ceník osobních trenérů</a>
    </div>
</div>

<?php
get_footer();
