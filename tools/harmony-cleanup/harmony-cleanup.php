<?php
/**
 * Plugin Name: Harmony – úklid a nové stránky
 * Description: Jednorázově vyčistí spamové odkazy z napadení webu, přesune do koše lekci SM Systém a stránky e-shopu, založí stránky Wellness a Jiu-jitsu a naplní texty stránek Cvičení, Děti, Wellness, Jiu-jitsu a Kontakty. Původní obsah zálohuje do _harmony_old_content. Po aktivaci se sám vypne.
 * Version: 1.0
 * Author: Tiptop Studio
 */

defined('ABSPATH') || exit;

function harmony_cleanup_backup(int $id): void
{
    $p = get_post($id);
    if ($p && !get_post_meta($id, '_harmony_old_content', true)) {
        update_post_meta($id, '_harmony_old_content', $p->post_content);
    }
}

/** Nahradí spamový odkaz (podle domény nebo textu) daným textem. */
function harmony_cleanup_replace_link(int $id, string $needle, string $replacement): bool
{
    $p = get_post($id);
    if (!$p) {
        return false;
    }
    $pattern = '~<a\b[^>]*>[^<]*' . preg_quote($needle, '~') . '[^<]*</a>~iu';
    $new = preg_replace($pattern, $replacement, $p->post_content, -1, $count);
    if (!$count) {
        $pattern = '~<a\b[^>]*' . preg_quote($needle, '~') . '[^>]*>.*?</a>~isu';
        $new = preg_replace($pattern, $replacement, $p->post_content, -1, $count);
    }
    if ($count) {
        harmony_cleanup_backup($id);
        // prázdné odstavce po odstraněném odkazu
        $new = preg_replace('~<p>\s*(&nbsp;)?\s*</p>~u', '', $new);
        wp_update_post(['ID' => $id, 'post_content' => $new]);
    }
    return (bool) $count;
}

function harmony_cleanup_page(string $slug, string $title, string $content): int
{
    $page = get_page_by_path($slug);
    if ($page) {
        harmony_cleanup_backup($page->ID);
        wp_update_post(['ID' => $page->ID, 'post_title' => $title, 'post_content' => $content, 'post_status' => 'publish']);
        return $page->ID;
    }
    return (int) wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content]);
}

register_activation_hook(__FILE__, function () {
    $log = [];

    /* --- 1. Spam z napadení webu --- */
    $spam = [
        [4579, 'ezetimibe', ''],
        [4497, 'weight loss', 'abyste se pak'],
        [4528, 'depression', 'bolesti svalů a kloubů'],
        [4393, 'anxiety', ''],
    ];
    $masaze = get_page_by_path('masaze', OBJECT, 'gym_class');
    if ($masaze) {
        $spam[] = [$masaze->ID, 'capecitabine', 'léčení'];
    }
    foreach ($spam as [$id, $needle, $rep]) {
        $log[] = (harmony_cleanup_replace_link($id, $needle, $rep) ? 'vyčištěno ' : 'nenalezeno ') . $id;
    }
    // zbytky textu kolem odkazů (pokud byl odkazem jen kus spamové věty)
    $tidy = [
        4579 => ['~všechno\s*(buy\s*)?(online)?\s*\.~u' => 'všechno, co ztrácíte.'],
        4528 => ['~léčit\s*(stop\s*)?(depression\s*)?(meds\s*)?(bolesti svalů a kloubů)\s*~u' => 'léčit $4 '],
        $masaze ? $masaze->ID : 0 => ['~i\s*(buy\s*)?léčení~u' => 'i léčení'],
    ];
    foreach ($tidy as $id => $rules) {
        if ($id && ($post = get_post($id))) {
            $c = preg_replace(array_keys($rules), array_values($rules), $post->post_content);
            if ($c !== $post->post_content) {
                wp_update_post(['ID' => $id, 'post_content' => $c]);
            }
        }
    }

    /* --- 2. Do koše: SM Systém, e-shop --- */
    $sm = get_page_by_path('sm-system', OBJECT, 'gym_class');
    if ($sm) {
        wp_trash_post($sm->ID);
        $log[] = 'SM Systém v koši';
    }
    foreach ([1777, 1778, 1779, 1782] as $id) {
        if (get_post($id)) {
            wp_trash_post($id);
        }
    }
    $log[] = 'Shop, Cart, Checkout, Wishlist v koši';

    /* --- 3. Texty stránek (editovatelné v administraci, šablona k nim přidává živá data) --- */
    $p = fn(string ...$x) => implode("\n\n", $x);

    harmony_cleanup_page('wellness', 'Wellness', $p(
        '<h2>Sauna, pára a odpočinek</h2>',
        '<p>Pro naše tělo je relaxace stejně důležitá jako sportování. Uvolňuje svalové i psychické napětí, zbavuje stresu a únavy a pomáhá předcházet zdravotním potížím. Zastavte se s námi, odpočiňte si a načerpejte novou energii.</p>',
        '<h3>Finská sauna</h3>',
        '<p>Teplota 80–100 °C a relativní vlhkost 10–15 %. Intenzivní pocení čistí pokožku a podporuje látkovou výměnu, uvolňují se unavené svaly a zklidňuje se mysl. Doporučená doba neexistuje – platí zlaté pravidlo „dokud je vám to příjemné“, jen dbejte na pocit pálení nosu a kůže obličeje.</p>',
        '<h3>Parní sauna</h3>',
        '<p>Zdravá potní lázeň s jiným klimatem: teplota 40–50 °C a vlhkost až 100 %. Uvolňuje svaly i průdušky, podporuje prokrvení a čistí pokožku. Je šetrnější než suchá sauna, a tak ji můžete do tréninku zařadit častěji (1–4× týdně).</p>',
        '<h3>Ochlazovací bazének a odpočívárna</h3>',
        '<p>Po každém prohřátí se ochlaďte a stejnou dobu odpočívejte. K tomu slouží ochlazovací bazének a klidná odpočívárna.</p>',
        '<h3>Solárium</h3>',
        '<p>Solárium PowerSun se Smartsun lampami: kombinace červeného kolagenového světla a UV opalování podle normy EU. Prohřeje svaly a klouby a dodá vitamin D. Člen klubu 12 Kč/min, nečlen 14 Kč/min, permanentka 100 minut za 1 200 Kč.</p>'
    ));

    harmony_cleanup_page('jiu-jitsu', 'Brazilské jiu-jitsu', $p(
        '<p>Brazilské jiu-jitsu (BJJ) je bojové umění na zemi, ve kterém technika a páka vítězí nad silou. V Harmony ho trénujeme od listopadu 2023 na tatami ve fight zóně v sále 2. Vítáme nováčky i pokročilé, dospělé i děti.</p>',
        '<h2>Jak začít</h2>',
        '<ul><li>Na první trénink doražte aspoň 15–20 minut předem, nebo se ozvěte dopředu na recepci či na telefonu 777 622 832.</li><li>Trénujeme v gi (kimono) i no-gi. Na začátek stačí sportovní oblečení.</li><li>Páteční tréninky a sparringy se domlouvají ve WhatsApp skupině – informujte se na recepci.</li><li>Dětem nabízíme první trénink na zkoušku zdarma, stačí se nahlásit předem.</li></ul>',
        '<h2>Proč jiu-jitsu pro děti</h2>',
        '<ul><li><strong>Sebevědomí a sebeobrana</strong> – děti získají jistotu samy v sebe a naučí se bránit.</li><li><strong>Disciplína a respekt</strong> – učí trpělivosti, respektu a fair play.</li><li><strong>Bezpečné prostředí</strong> – pod vedením zkušeného trenéra v přátelské atmosféře.</li><li><strong>Rozvoj osobnosti</strong> – zlepšuje soustředění, řešení problémů a zvládání stresu.</li><li><strong>Fyzická kondice</strong> – posiluje celé tělo, koordinaci a obratnost.</li></ul>',
        '<h2>Semináře</h2>',
        '<p>Pořádáme i semináře s hosty. K prvnímu výročí BJJ v Harmony (listopad 2024) vedl seminář Robert Keňo – mistr světa Masters 2012 z Rio de Janeira v těžké váze i Open a držitel černého pásu pod brazilským trenérem Fernandem Araujem. O dalších seminářích dáváme vědět v novinkách a na Instagramu.</p>'
    ));

    harmony_cleanup_page('deti', 'Pro děti', $p(
        '<p>V Harmony mají děti pravidelný pohybový kroužek po celý školní rok, jiu-jitsu, přes léto příměstské tábory a maminky s miminky vlastní lekce. Starší děti od 15 let mohou chodit na naše lekce pro dospělé nebo do posilovny s trenérem.</p>',
        '<h2>Harmony Sport Kids Academy</h2>',
        '<p>Všestranný pohybový kroužek pro děti 7–13 let zaměřený na rozvoj všestrannosti: míčové sporty, gymnastika, atletika, týmové hry, základy sebeobrany, posilování přizpůsobené dětem, základy silového tréninku a pořádné protažení. Rodičům pravidelně dáváme zpětnou vazbu o pokrocích a o tom, na jaké sporty mají děti předpoklady.</p>',
        '<p>Přihlášky na recepci nebo na <a href="mailto:info@harmonypisek.cz">info@harmonypisek.cz</a>. Připojit se dá i v průběhu pololetí.</p>'
    ));

    harmony_cleanup_page('posilovna', 'Posilovna a open gym', $p(
        '<p>Fitness v našem klubu je pro každého – nejen pro ty, kdo „tahají“ činky. Máme klasické posilovací stroje, stroje nové generace Human, kardio zónu a funkční open gym s fight zónou.</p>',
        '<h2>Stroje Human</h2>',
        '<p>Stroje nové generace jsou konstruované jako systém kladek. Cvičí se v různých úrovních zátěže a nedílnou součástí cvičení je zapojení hlubokého stabilizačního systému – břicha a zad.</p>',
        '<h2>Open gym</h2>',
        '<p>Nehledáte stroje, ale volné váhy a prostor? Funkční zóna je ideální pro přípravu na závody jako Hyrox, BCross Run nebo Spartan: hrazdy, vesla, bezmotorový běžecký pás, airbike, lana, kruhy, „rybí“ schůdky, SkiErg, saně, osy, kettlebelly, činky, TRX a volné váhy. Ve fight zóně v sále 2 jsou tatami a boxovací pytle.</p>',
        '<p>Open gym je otevřený denně podle otevírací doby klubu. Část prostoru bývá v některých časech rezervovaná (kruhový trénink, jiu-jitsu, tréninky klubů) – ostatní stanoviště můžete většinou využít po domluvě na místě.</p>',
        '<h2>O čem sníte?</h2>',
        '<ul><li>Zhubnout</li><li>Mít pevné svaly</li><li>Nabrat svalovou hmotu</li><li>Zbavit se bolesti zad</li></ul>',
        '<p>S osobním trenérem získáte první konzultaci a funkční diagnostiku zdarma. Diagnostika ukáže stav svalů, případné dysbalance a postavení pánve a páteře – je to nejlepší začátek tréninkového plánu. Fitness instruktor je vám v posilovně kdykoli k dispozici, když potřebujete poradit nebo dopomoc u těžšího cviku.</p>'
    ));

    harmony_cleanup_page('cviceni', 'Cvičení', $p(
        '<p>Posilovna se stroji Human, funkční open gym, přes 30 skupinových lekcí týdně a osobní trenéři. Vyberte si, jak chcete cvičit – sami, ve skupině, nebo s trenérem.</p>'
    ));

    $kontakty = get_page_by_path('kontakty');
    if ($kontakty) {
        harmony_cleanup_page('kontakty', 'Kontakt', '<p>Fakturační údaje: IVAN SVATOŠ a.s., IČO 25151673, Palackého 1231, 389 01 Vodňany II. Provozovna: Harmony Sport &amp; Relax Club, Gregorova 2599, 397 01 Písek.</p>');
    }
    $log[] = 'stránky Wellness, Jiu-jitsu, Děti, Cvičení, Kontakt připravené';

    update_option('harmony_cleanup_log', $log, false);
    add_option('harmony_cleanup_deactivate', 1);
});

add_action('admin_init', function () {
    if (get_option('harmony_cleanup_deactivate')) {
        delete_option('harmony_cleanup_deactivate');
        deactivate_plugins(plugin_basename(__FILE__));
    }
});

add_action('admin_notices', function () {
    if ($log = get_option('harmony_cleanup_log')) {
        echo '<div class="notice notice-success"><p><strong>Úklid hotov:</strong> ' . esc_html(implode(' · ', $log)) . '</p></div>';
        delete_option('harmony_cleanup_log');
    }
});
