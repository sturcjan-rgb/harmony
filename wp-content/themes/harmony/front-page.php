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
$validFrom = function_exists('harmony_get_prices') ? harmony_get_prices()['valid_from'] : '';
$pLesson = harmony_price_of('once', 'Skupinová lekce') ?: '199 Kč';
$pGym = harmony_price_of('once', 'Posilovna') ?: '199 Kč';
$pWell = harmony_price_of('once', 'Wellness') ?: '210 Kč';
?>

<!-- HERO -->
<div class="hero">
    <?php harmony_hero_bg(); ?>
    <div class="wrap">
        <div>
            <h1 class="cond"><span><i>Síla.</i></span><span><i>Zdraví.</i></span><span><i>Relaxace.</i></span></h1>
            <p class="claim">1&nbsp;600&nbsp;m² pro váš pohyb a relax.</p>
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
            <?php [$ol, $ov] = harmony_open_label(); ?><a href="<?php echo esc_url(harmony_link('kontakty')); ?>#oteviraci-doba"><em><?php echo esc_html($ol); ?></em><?php echo esc_html($ov); ?></a>
            <span class="soc"><em>Sleduj nás</em>
                <a href="<?php echo esc_url(harmony_site('facebook')); ?>" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21h3.1z"/></svg></a>
                <a href="<?php echo esc_url(harmony_site('instagram')); ?>" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".6" fill="currentColor" stroke="none"/></svg></a>
            </span>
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
                <div class="ph"<?php echo harmony_card_ph('lektor'); ?>></div>
                <div class="body">
                    <h3 class="cond">Skupinové lekce</h3>
                    <p>Přes 30 skupinových lekcí týdně – kardio, síla, klid a mobilita. Nebo osobní trenér v posilovně, který vám sestaví plán na míru.</p>
                    <em><?php echo esc_html(harmony_perm_entry_text('Lekce', $pLesson)); ?></em>
                    <div class="ctas"><a class="go" href="#lekce">Najít lekci</a><a class="go line" href="#treneri">Najít trenéra</a></div>
                </div>
            </article>
            <a class="it" href="#cenik">
                <div class="ph"<?php echo harmony_card_ph('sam'); ?>></div>
                <div class="body">
                    <h3 class="cond">Posilovna</h3>
                    <p>Stroje Human, kardio zóna a open gym se 160 m² funkční a fight zóny. Jeden vstup na všechno.</p>
                    <em><?php echo esc_html(harmony_perm_entry_text('Posilovna', $pGym)); ?></em>
                    <i class="go">Ceník a otevírací doba</i>
                </div>
            </a>
            <a class="it it-relax" href="#wellness">
                <div class="ph"<?php echo harmony_card_ph('relax'); ?>></div>
                <div class="body">
                    <h3 class="cond">Relax</h3>
                    <p>Finská a parní sauna, ochlazovací bazének, masáže a solárium.</p>
                    <em>2 hodiny za <?php echo esc_html($pWell); ?></em>
                    <i class="go">Kdy je otevřeno</i>
                </div>
            </a>
        </div>
        <p class="more"><span>Další aktivity</span><a href="<?php echo esc_url(harmony_link('jiu-jitsu')); ?>">Brazilské jiu-jitsu</a><a href="<?php echo esc_url(harmony_link('cviceni-pro-deti')); ?>">Pro děti</a></p>
    </div>
</section>

<?php get_template_part('template-parts/lessons'); ?>

<?php get_template_part('template-parts/trainers-personal'); ?>

<?php get_template_part('template-parts/schedule'); ?>

<!-- CENÍK -->
<section id="cenik">
    <div class="wrap">
        <div class="head">
            <h2 class="cond">Ceník</h2>
            <p><?php echo $validFrom ? 'Platí od ' . esc_html($validFrom) . '. ' : ''; ?>Ceny pro studenty do 26 let a seniory 65+ jsou ve druhém sloupci.</p>
        </div>
        <?php harmony_render_prices(); ?>
    </div>
</section>

<!-- WELLNESS -->
<section id="wellness">
    <div class="wrap">
        <div class="head">
            <h2 class="cond">Wellness</h2>
            <p style="color:inherit;opacity:.8">Finská a parní sauna s ochlazovacím bazénkem. Vstup na 2 hodiny za <?php echo esc_html($pWell); ?>, s členstvím All-in v ceně.</p>
        </div>
        <div class="temps">
            <div class="temp"><div class="v">90<sup>°C</sup></div><p>Finská sauna<span>80–100 °C, suchý vzduch</span></p></div>
            <div class="temp"><div class="v">2<sup>h</sup></div><p>Vstup za <?php echo esc_html($pWell); ?><span>finská i parní sauna, ochlazovací bazének</span></p></div>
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
                    <h3><?php echo esc_html(harmony_nice_title(get_the_title($n))); ?></h3>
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


<?php get_footer();
