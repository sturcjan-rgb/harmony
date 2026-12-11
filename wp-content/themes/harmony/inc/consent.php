<?php
/**
 * Souhlas s cookies (opt-in) + Google Analytics 4 až po souhlasu.
 *
 * - Bez souhlasu web neukládá žádné netechnické cookies a nenačítá nic od Googlu.
 * - Volba se ukládá do technické cookie harmony_consent (12 měsíců): "analytics" nebo "necessary".
 * - Odkaz s class="js-consent" (patička) lištu znovu otevře.
 * - Na stagingu se GA nenačítá nikdy (měření by míchalo testovací návštěvy do statistik klubu).
 *
 * Při spuštění: vypnout v ostrém webu plugin Site Kit (UA + GA4 bez souhlasu) a GTM plugin,
 * jinak se měření načte dvakrát a bez souhlasu.
 */
defined('ABSPATH') || exit;

function harmony_ga4_id(): string
{
    if (function_exists('harmony_is_staging') && harmony_is_staging()) {
        return '';
    }
    return (string) apply_filters('harmony_ga4_id', harmony_site('ga4'));
}

add_action('wp_enqueue_scripts', function () {
    $dir = get_template_directory();
    $uri = get_template_directory_uri();
    wp_enqueue_script('harmony-consent', $uri . '/assets/js/consent.js', [], filemtime($dir . '/assets/js/consent.js'), true);
    wp_localize_script('harmony-consent', 'HARMONY_CONSENT', [
        'ga' => harmony_ga4_id(),
    ]);
});

add_action('wp_footer', function () {
    if (isset($_GET['poukaz'])) {
        return; // tisková stránka poukazu
    }
    $privacy = harmony_link('ochrana-osobnich-udaju');
    ?>
    <div class="consent" id="consent" role="dialog" aria-modal="false" aria-labelledby="consent-h" hidden>
        <div class="consent-in">
            <p class="consent-h" id="consent-h">Cookies na tomto webu</p>
            <p class="consent-p">Používáme jen nezbytné cookies, aby web fungoval. Se svolením navíc měříme návštěvnost (Google Analytics), abychom věděli, co lidé na webu hledají. Bez souhlasu nic neměříme. <a href="<?php echo esc_url($privacy); ?>#cookies">Více o cookies</a></p>
            <div class="consent-opts" hidden>
                <label><input type="checkbox" checked disabled> <b>Nezbytné</b> – fungování webu a uložení vaší volby. Vždy zapnuté.</label>
                <label><input type="checkbox" id="consent-analytics"> <b>Analytické</b> – anonymní statistiky návštěvnosti (Google Analytics).</label>
            </div>
            <div class="consent-btns">
                <button type="button" class="btn" data-consent="all">Přijmout vše</button>
                <button type="button" class="btn line" data-consent="necessary">Jen nezbytné</button>
                <button type="button" class="consent-more" data-consent="settings">Nastavení</button>
                <button type="button" class="btn line" data-consent="save" hidden>Uložit volbu</button>
            </div>
        </div>
    </div>
    <?php
}, 5);
