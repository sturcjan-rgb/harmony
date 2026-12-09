<?php
/**
 * Úvodní stránka – podle prototypu index-outfit.html.
 * Rozvrh, otevírací doba a změny jsou živá data z pluginu Harmony Core.
 */
get_header();

$core = harmony_harmony_core_active();
$today = $core ? harmony_today() : wp_date('Y-m-d');
$cats = $core ? harmony_categories() : [];
$dayNames = $core ? harmony_day_names() : [];
$prices = harmony_prices();
?>

<!-- HERO -->
<div class="hero">
    <div class="hero-bg" aria-hidden="true"></div>
    <div class="wrap">
        <div>
            <h1 class="cond"><span><i>Cvičit.</i></span><span><i>Zapotit se.</i></span><span><i>Relaxovat.</i></span></h1>
            <p class="claim">Najdi svou Harmony.</p>
            <div class="hero-sub">
                <p>Posilovna, open gym, přes 30 lekcí týdně, jiu-jitsu a wellness. Jeden klub v Písku, sedm dní v týdnu.</p>
                <a class="btn" href="#rozvrh">Vybrat lekci</a>
                <a class="btn line" href="#cenik">Ceník</a>
            </div>
        </div>
        <?php if ($core) :
            $status = harmony_status_now('klub');
            $club = harmony_hours_for($today, 'klub');
            $well = harmony_hours_for($today, 'wellness');
            $lessons = harmony_get_day($today);
            ?>
            <aside class="today" aria-label="Dnes v Harmony" data-today="<?php echo esc_attr($today); ?>">
                <div class="status"><span class="dot<?php echo $status['open'] ? '' : ' off'; ?>"></span><span><?php echo esc_html($status['text']); ?></span></div>
                <div class="hrs"><?php echo esc_html($dayNames[harmony_weekday($today)] . ' ' . harmony_hours_text($club) . ', wellness ' . harmony_hours_text($well)); ?></div>
                <h2 class="today-title" data-total="<?php echo count($lessons); ?>">Lekce dnes</h2>
                <ul class="upcoming">
                    <?php foreach ($lessons as $l) : ?>
                        <li data-start="<?php echo esc_attr($l['start']); ?>" data-end="<?php echo esc_attr($l['end'] ?: $l['start']); ?>" class="<?php echo $l['status'] === 'cancel' ? 'cancel' : ''; ?>">
                            <span class="t"><?php echo esc_html(harmony_t($l['start'])); ?></span>
                            <span class="n"><?php echo esc_html($l['class']); ?></span>
                            <span class="l"><?php
                                echo esc_html($l['status'] === 'cancel' ? 'zrušeno' : trim($l['trainer'] . ($l['room'] ? ', ' . mb_strtolower($l['room']) : ''), ', '));
                            ?></span>
                        </li>
                    <?php endforeach; ?>
                    <?php if (!$lessons) : ?>
                        <li class="none"><span class="n">Dnes nejsou skupinové lekce.</span></li>
                    <?php endif; ?>
                </ul>
                <a class="btn" href="#rozvrh">Celý rozvrh</a>
            </aside>
        <?php endif; ?>
    </div>
    <div class="ribbon">
        <div class="wrap">
            <a href="<?php echo esc_url(harmony_site('map')); ?>"><em>Kde</em><?php echo esc_html(harmony_site('street')); ?>, Písek</a>
            <a href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><em>Recepce</em><?php echo esc_html(harmony_site('phone')); ?></a>
            <a href="mailto:<?php echo esc_attr(harmony_site('email')); ?>"><em>E-mail</em><?php echo esc_html(harmony_site('email')); ?></a>
            <span><em>Otevřeno</em>7 dní v týdnu</span>
        </div>
    </div>
</div>

<!-- CO CHCETE DĚLAT -->
<section id="cviceni">
    <div class="wrap">
        <div class="head">
            <h2 class="cond">Co chcete dělat?</h2>
            <p>Od ranní posilovny po večerní saunu. Vyberte si podle toho, na co máte zrovna chuť.</p>
        </div>
        <div class="intent">
            <article class="it it-lektor">
                <div class="ph"></div>
                <div class="body">
                    <h3 class="cond">Cvičit s lektorem</h3>
                    <p>Přes 30 skupinových lekcí týdně – kardio, síla, klid a mobilita. Nebo osobní trenér v posilovně, který vám sestaví plán na míru.</p>
                    <em>lekce od <?php echo esc_html($prices['adult']['once'][1][1]); ?> · konzultace s trenérem zdarma</em>
                    <div class="ctas"><a class="go" href="#lekce">Najít lekci</a><a class="go line" href="#treneri">Najít trenéra</a></div>
                </div>
            </article>
            <a class="it" href="#cenik">
                <div class="ph"></div>
                <div class="body">
                    <h3 class="cond">Cvičit sám</h3>
                    <p>Posilovna: stroje Human, kardio zóna a open gym se 160 m² funkční a fight zóny. Jeden vstup na všechno.</p>
                    <em>vstup od <?php echo esc_html($prices['adult']['once'][0][1]); ?></em>
                    <i class="go">Ceník a otevírací doba</i>
                </div>
            </a>
            <a class="it it-relax" href="#wellness">
                <div class="ph"></div>
                <div class="body">
                    <h3 class="cond">Odpočinout si</h3>
                    <p>Finská a parní sauna, ochlazovací bazének, masáže a solárium.</p>
                    <em>2 hodiny za <?php echo esc_html($prices['adult']['once'][2][1]); ?></em>
                    <i class="go">Kdy je otevřeno</i>
                </div>
            </a>
        </div>
        <p class="more"><span>Další aktivity</span><a href="<?php echo esc_url(harmony_link('brazilske-jiu-jitsu')); ?>">Brazilské jiu-jitsu</a><a href="<?php echo esc_url(harmony_link('cviceni-pro-deti')); ?>">Pro děti</a></p>
    </div>
</section>

<?php if ($core) :
    // Kdy se lekce koná (z týdenního rozvrhu): „Po 18:00, Čt 19:00“
    $when = [];
    foreach (harmony_get_schedule() as $row) {
        foreach ($row['days'] as $d) {
            $when[(int) $row['class_id']][] = [$d, $row['start']];
        }
    }
    $classes = harmony_group_classes();
    $mainCats = ['cardio', 'sila', 'mind'];
    ?>
    <!-- LEKCE -->
    <section id="lekce">
        <div class="wrap">
            <div class="lhead">
                <h3>Skupinové lekce</h3>
                <p>Každá lekce má jednu hlavní skupinu (barva v rozvrhu) a případně vedlejší. Filtr ukáže všechny lekce, které do skupiny patří.</p>
            </div>
            <div class="vchips" id="vchips">
                <button type="button" aria-pressed="true" data-v="">Všechny lekce <span class="n"><?php echo count($classes); ?></span></button>
                <?php foreach ($mainCats as $k) :
                    $n = count(array_filter($classes, fn($p) => in_array($k, harmony_class_cats($p->ID), true)));
                    if (!$n) continue; ?>
                    <button type="button" aria-pressed="false" data-v="<?php echo esc_attr($k); ?>" class="c-<?php echo esc_attr($k); ?>"><span class="sw"></span><?php echo esc_html($cats[$k]['name']); ?> <span class="n"><?php echo (int) $n; ?></span></button>
                <?php endforeach; ?>
            </div>
            <div class="lgrid" id="lgrid">
                <?php foreach ($classes as $p) :
                    $pc = harmony_class_cats($p->ID);
                    $lv = (int) get_post_meta($p->ID, '_harmony_level', true);
                    $w = $when[$p->ID] ?? [];
                    usort($w, fn($a, $b) => [$a[0], $a[1]] <=> [$b[0], $b[1]]);
                    $wtxt = implode(', ', array_slice(array_map(fn($x) => harmony_day_short()[$x[0]] . ' ' . harmony_t($x[1]), $w), 0, 3)) . (count($w) > 3 ? ' …' : '');
                    $short = get_post_meta($p->ID, '_harmony_short', true) ?: get_the_excerpt($p);
                    ?>
                    <a class="lc <?php echo esc_attr(harmony_cat_class($pc)); ?>" href="<?php echo esc_url(get_permalink($p)); ?>" data-cats="<?php echo esc_attr(implode(' ', $pc)); ?>">
                        <div class="tags">
                            <?php foreach ($pc as $i => $c) : ?>
                                <span class="tag <?php echo $i ? '' : 'main'; ?> c-<?php echo esc_attr($c); ?>"><span class="sw"></span><?php echo esc_html($cats[$c]['name']); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <h4><?php echo esc_html(get_the_title($p)); ?></h4>
                        <p><?php echo esc_html(wp_trim_words($short, 18)); ?></p>
                        <div class="meta">
                            <span><?php echo esc_html($wtxt ?: 'termín upřesníme'); ?></span>
                            <?php if ($lv) : ?>
                                <span class="lvl" title="Náročnost <?php echo (int) $lv; ?> ze 3"><?php for ($i = 1; $i <= 3; $i++) : ?><i class="<?php echo $i <= $lv ? 'on' : ''; ?>"></i><?php endfor; ?></span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php $trainers = harmony_personal_trainers(5);
    if ($trainers) : ?>
        <!-- OSOBNÍ TRENÉŘI -->
        <section id="treneri">
            <div class="wrap">
                <div class="head">
                    <h2 class="cond">Osobní trenéři</h2>
                    <p>Trénink v posilovně na míru. První konzultace a diagnostika jsou zdarma, domluvíte se na recepci nebo přímo s trenérem.</p>
                </div>
                <div class="trainers">
                    <?php foreach ($trainers as $t) :
                        $img = get_the_post_thumbnail_url($t, 'harmony-portrait'); ?>
                        <a class="tr" href="<?php echo esc_url(get_permalink($t)); ?>"<?php echo $img ? ' style="background-image:url(\'' . esc_url($img) . '\')"' : ''; ?>>
                            <h3><?php echo esc_html(get_the_title($t)); ?></h3>
                            <p><?php echo esc_html(get_post_meta($t->ID, '_harmony_focus', true)); ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
                <p class="more" style="margin-top:28px"><a href="<?php echo esc_url(get_post_type_archive_link('gym_trainer') ?: harmony_link('o-nas')); ?>">Všichni trenéři a lektoři</a></p>
            </div>
        </section>
    <?php endif; ?>

    <?php
    // ROZVRH – data pro interaktivní tabuli (vykresluje assets/js/main.js)
    $monday = harmony_week_monday();
    $range = harmony_get_range($monday, 7);
    $rooms = harmony_rooms();
    $days = [];
    foreach ($range as $date => $items) {
        $dow = harmony_weekday($date);
        $days[] = [
            'date' => $date,
            'short' => harmony_day_short()[$dow],
            'dm' => harmony_format_date($date),
            'closed' => harmony_hours_for($date, 'klub')['closed'],
            'items' => array_map(function ($i) use (&$rooms) {
                if ($i['room'] && !in_array($i['room'], $rooms, true)) {
                    $rooms[] = $i['room'];
                }
                return [
                    'start' => $i['start'],
                    'end' => $i['end'] ?: date('H:i', strtotime($i['start'] . ' +55 minutes')),
                    'name' => $i['class'],
                    'who' => $i['trainer'],
                    'room' => $i['room'],
                    'cats' => $i['cats'],
                    'status' => $i['status'],
                    'flag' => $i['status'] !== 'normal' ? harmony_status_text($i) : '',
                    'note' => $i['note'],
                    'book' => $i['booking_url'] ?: harmony_site('booking'),
                ];
            }, $items),
        ];
    }
    $data = [
        'today' => $today,
        'now' => wp_date('H:i'),
        'days' => $days,
        'rooms' => array_values($rooms),
        'cats' => array_map(fn($c) => $c['name'], $cats),
    ];
    ?>
    <section id="rozvrh">
        <div class="wrap">
            <div class="head">
                <h2 class="cond">Rozvrh</h2>
                <p>Klikněte na lekci a rovnou se zarezervujte. Záskoky a změny jsou v rozvrhu vždy vyznačené.</p>
            </div>
            <div class="controls">
                <div class="days" role="tablist" id="days"></div>
                <div class="filters" id="filters"></div>
            </div>
            <div class="board" id="board"></div>
            <ul class="list" id="list"></ul>
            <noscript><p><a class="btn" href="<?php echo esc_url(harmony_site('booking')); ?>">Rozvrh v rezervačním systému</a></p></noscript>
            <p class="note">Barva bloku = skupina lekce. Hodiny bez lekcí jsou zkrácené do proužku „pauza“. Na lekci přijďte aspoň 5 minut předem, jinak rezervace propadá. Plná lekce? Zapište se jako náhradník, při uvolnění místa vám přijde e-mail.</p>
        </div>
        <script id="harmony-schedule" type="application/json"><?php echo wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
    </section>
<?php endif; ?>

<!-- CENÍK -->
<section id="cenik">
    <div class="wrap">
        <div class="head">
            <h2 class="cond">Ceník</h2>
            <p>Platí od <?php echo esc_html($prices['valid_from']); ?>. Studenti do 26 a senioři 65+ mají vlastní ceny.</p>
        </div>
        <div class="toggle" role="group" aria-label="Pro koho">
            <button type="button" aria-pressed="true" data-who="adult">Dospělí</button>
            <button type="button" aria-pressed="false" data-who="student">Student / senior</button>
        </div>
        <div class="prices" data-who="adult"><?php harmony_render_price_group($prices['adult']); ?></div>
        <div class="prices" data-who="student" hidden><?php harmony_render_price_group($prices['student']); ?></div>
        <p class="fine"><?php echo esc_html($prices['fine']); ?></p>
    </div>
</section>

<!-- WELLNESS -->
<section id="wellness">
    <div class="wrap">
        <div class="head">
            <h2 class="cond">Wellness</h2>
            <p style="color:inherit;opacity:.8">Finská a parní sauna s ochlazovacím bazénkem. Vstup na 2 hodiny za <?php echo esc_html($prices['adult']['once'][2][1]); ?>, s členstvím All-in v ceně.</p>
        </div>
        <div class="temps">
            <div class="temp"><div class="v">90<sup>°C</sup></div><p>Finská sauna<span>80–100 °C, suchý vzduch</span></p></div>
            <div class="temp"><div class="v">2<sup>h</sup></div><p>Vstup za <?php echo esc_html($prices['adult']['once'][2][1]); ?><span>finská i parní sauna, ochlazovací bazének</span></p></div>
            <div class="temp"><div class="v">Út</div><p>Jen pro ženy<span>na objednání přes online rezervace</span></p></div>
        </div>
        <?php if ($core) : ?>
            <div class="wtimes">
                <?php
                $mon = new DateTimeImmutable(harmony_week_monday(), wp_timezone());
                for ($i = 0; $i < 7; $i++) :
                    $d = $mon->modify("+{$i} days")->format('Y-m-d');
                    $h = harmony_hours_for($d, 'wellness');
                    $open = (bool) harmony_ranges($h) && !$h['note']; ?>
                    <div class="wd<?php echo $open ? ' open' : ''; ?><?php echo $d === $today ? ' today' : ''; ?>">
                        <b><?php echo esc_html($dayNames[$i + 1]); ?></b>
                        <span><?php echo esc_html($h['note'] ?: harmony_hours_text($h)); ?><?php echo $h['label'] ? ' · ' . esc_html($h['label']) : ''; ?></span>
                    </div>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
        <div class="wfoot">
            <p>Ve dny „na objednání“ vám saunu rádi zatopíme. Stačí si ji zarezervovat online nebo zavolat na recepci. Dále u nás najdete <b>masáže</b> (sportovní, relaxační, lávové kameny) a <b>solárium</b>.</p>
            <div class="sauna-cta"><a class="btn dark" href="<?php echo esc_url(harmony_site('account')); ?>">Objednat saunu online</a><small>V rezervacích zvolte <b>Wellness</b> a čas. Nebo zavolejte na recepci <a href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a>.</small></div>
        </div>
    </div>
</section>

<!-- NOVINKY -->
<?php $news = get_posts(['numberposts' => 3, 'post_status' => 'publish']); ?>
<section id="novinky">
    <div class="wrap">
        <div class="head">
            <h2 class="cond">Novinky</h2>
            <p><a href="<?php echo esc_url(harmony_link('novinky')); ?>">Všechny novinky</a></p>
        </div>
        <div class="news">
            <?php foreach ($news as $n) : ?>
                <a class="nw" href="<?php echo esc_url(get_permalink($n)); ?>">
                    <time datetime="<?php echo esc_attr(get_the_date('c', $n)); ?>"><?php echo esc_html(get_the_date('j. n. Y', $n)); ?></time>
                    <h3><?php echo esc_html(get_the_title($n)); ?></h3>
                    <p><?php echo esc_html(wp_trim_words(get_the_excerpt($n), 20)); ?></p>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="quotes">
            <figure class="q"><blockquote>Mám sedavé zaměstnání, a proto se vždy těším na aktivní relax v Harmony. Díky široké nabídce lekcí a vybavené posilovně si vždy vyberu sport, na který mám zrovna náladu.</blockquote><cite>Aneta, 28 let</cite></figure>
            <figure class="q"><blockquote>V práci prosedím spoustu hodin před počítačem a kompenzuji to cvičením v Harmony. Možná právě díky tomu si na rozdíl od kolegů nestěžuji na bolesti zad.</blockquote><cite>Jiří, 31 let</cite></figure>
            <figure class="q"><blockquote>Po náročném tréninku je naprosto dokonalé zalézt si do vyhřáté sauny. Personál vždy poradí s technikou cvičení i jídelníčkem.</blockquote><cite>Klára, 27 let</cite></figure>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/contact'); ?>

<?php get_footer();
