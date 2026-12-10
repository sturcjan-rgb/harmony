<?php
/**
 * Dárkové poukazy (prototyp, mimo navigaci, noindex).
 * ?objednano=N  poděkování · ?platba=N&k=…  QR Platba · ?poukaz=N&k=…  poukaz k tisku / PDF
 */
if (!function_exists('harmony_voucher')) {
    get_header();
    echo '<div class="wrap" style="padding:160px 0">Poukazy vyžadují plugin Harmony Core.</div>';
    get_footer();
    return;
}

/** Najde objednávku podle čísla a tajného tokenu z e-mailu. */
$find = function (int $number, string $token): ?array {
    $q = get_posts(['post_type' => 'harmony_voucher', 'post_status' => 'any', 'numberposts' => 1, 'meta_key' => '_number', 'meta_value' => $number]);
    if (!$q) {
        return null;
    }
    $v = harmony_voucher($q[0]->ID);
    return hash_equals($v['token'], $token) ? $v : null;
};

/** Poukaz (náhled i tisk). */
$card = function (array $v, bool $print = false): void {
    $logo = harmony_site('logo');
    $code = $v['code'] ?? '';
    ?>
    <div class="vc vc-<?php echo esc_attr($v['design']); ?>" id="vc" data-design="<?php echo esc_attr($v['design']); ?>">
        <div class="vc-l">
            <img class="vc-logo" src="<?php echo esc_url($logo); ?>" alt="Harmony Sport &amp; Relax Club">
            <p class="vc-k">Dárkový poukaz</p>
            <p class="vc-what" data-f="label"><?php echo esc_html($v['label']); ?></p>
            <p class="vc-val" data-f="value"><?php echo esc_html(harmony_voucher_money((int) $v['value'])); ?></p>
            <p class="vc-msg" data-f="message"><?php echo nl2br(esc_html($v['message'])); ?></p>
            <p class="vc-tf"><span data-f="to-wrap"<?php echo $v['to'] ? '' : ' hidden'; ?>>Pro: <b data-f="to"><?php echo esc_html($v['to']); ?></b></span> <span data-f="from-wrap"<?php echo $v['from'] ? '' : ' hidden'; ?>>Od: <b data-f="from"><?php echo esc_html($v['from']); ?></b></span></p>
        </div>
        <div class="vc-r">
            <div class="vc-qr" id="vc-qr" data-code="<?php echo esc_attr($code); ?>"><?php echo $code ? '' : '<span>QR kód<br>po zaplacení</span>'; ?></div>
            <p class="vc-code"><?php echo $code ? esc_html($code) : 'HM-••••-•••••'; ?></p>
            <p class="vc-valid"><?php echo !empty($v['valid_until']) ? 'Platí do ' . esc_html(wp_date('j. n. Y', strtotime($v['valid_until']))) : 'Platnost 12 měsíců od vydání'; ?></p>
            <p class="vc-addr">Gregorova 2599, Písek<br>773 994 994 · harmonypisek.cz</p>
        </div>
    </div>
    <?php
};

/* ---------- Poukaz k tisku ---------- */
if (isset($_GET['poukaz'])) {
    $v = $find((int) $_GET['poukaz'], (string) ($_GET['k'] ?? ''));
    ?><!doctype html><html lang="cs"><head><meta charset="utf-8"><meta name="robots" content="noindex,nofollow"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dárkový poukaz Harmony</title>
    <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/voucher.css?v=' . wp_get_theme()->get('Version')); ?>">
    </head><body class="vc-print">
    <?php if (!$v || $v['status'] !== 'paid') : ?>
        <p class="vc-note"><?php echo !$v ? 'Poukaz nenalezen.' : ($v['status'] === 'redeemed' ? 'Tento poukaz už byl uplatněn.' : 'Poukaz bude k dispozici po zaplacení.'); ?></p>
    <?php else : ?>
        <div class="vc-sheet"><?php $card($v, true); ?></div>
        <p class="vc-note noprint"><button onclick="print()">Vytisknout / uložit jako PDF</button> Poukaz vytiskněte na A4 a odstřihněte podle okraje. Kód je jedinečný – neposílejte ho nikomu jinému než obdarovanému.</p>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
        <script>var q=document.getElementById('vc-qr');new QRCode(q,{text:q.dataset.code,width:116,height:116,correctLevel:QRCode.CorrectLevel.M});</script>
    <?php endif; ?>
    </body></html><?php
    return;
}

get_header();
the_post();

/* ---------- QR Platba ---------- */
if (isset($_GET['platba'])) {
    $v = $find((int) $_GET['platba'], (string) ($_GET['k'] ?? ''));
    $s = harmony_voucher_settings();
    harmony_sub_hero('Platba poukazu', 'Naskenujte QR kód v bankovní aplikaci, údaje se vyplní samy.');
    ?>
    <div class="wrap" style="padding:56px 0 110px">
        <?php if (!$v) : ?>
            <p class="sec-p">Odkaz není platný. Zavolejte prosím na recepci 773 994 994.</p>
        <?php elseif ($v['status'] === 'paid' || $v['status'] === 'redeemed') : ?>
            <p class="sec-p">Objednávka č. <?php echo (int) $v['number']; ?> je už zaplacená. Děkujeme!</p>
        <?php else : $spd = harmony_voucher_spd($v); ?>
            <div class="pay">
                <div class="pay-qr" id="payqr" data-spd="<?php echo esc_attr($spd); ?>"><?php echo $spd ? '' : '<span>QR Platba bude dostupná po doplnění čísla účtu v administraci.</span>'; ?></div>
                <table class="hweek">
                    <tr><th>Částka</th><td><?php echo esc_html(harmony_voucher_money($v['value'])); ?></td></tr>
                    <tr><th>Účet</th><td><?php echo esc_html($s['account'] ?: ($s['iban'] ?: 'doplníme')); ?></td></tr>
                    <tr><th>Variabilní symbol</th><td><?php echo (int) $v['number']; ?></td></tr>
                    <tr><th>Poukaz</th><td><?php echo esc_html($v['label']); ?></td></tr>
                </table>
            </div>
            <p class="sec-p" style="margin-top:24px">Po připsání platby vám poukaz pošleme e-mailem jako PDF k vytištění.</p>
            <?php if ($spd) : ?>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
                <script>var p=document.getElementById('payqr');new QRCode(p,{text:p.dataset.spd,width:220,height:220,correctLevel:QRCode.CorrectLevel.M});</script>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php
    get_footer();
    return;
}

/* ---------- Objednávka ---------- */
$services = harmony_voucher_services();
$amounts = harmony_voucher_amounts();
$err = isset($_GET['chyba']) ? sanitize_text_field(wp_unslash($_GET['chyba'])) : '';
$done = (int) ($_GET['objednano'] ?? 0);
harmony_sub_hero('Dárkové poukazy', 'Darujte pohyb a relax. Vyberte částku nebo službu, design a věnování – poukaz připravíme na recepci.', [
    ['12 měsíců', 'platnost'],
    ['3 designy', 'k výběru'],
    ['Na recepci', 'nebo převodem'],
]);
$preview = ['label' => 'Na libovolné služby klubu', 'value' => 1000, 'design' => 'forest', 'to' => '', 'from' => '', 'message' => 'Užij si pohyb i relax!', 'code' => ''];
?>
<div class="wrap" id="objednat">
    <?php if ($done) : ?>
        <div class="vo-done">
            <h2>Děkujeme, objednávka č. <?php echo $done; ?> je přijatá</h2>
            <p>Potvrzení jsme vám poslali e-mailem. Recepce se vám ozve – poukaz si můžete vyzvednout a zaplatit na recepci, nebo vám pošleme výzvu k platbě s QR kódem a poukaz pak přijde e-mailem jako PDF.</p>
            <a class="btn line" href="<?php echo esc_url(harmony_voucher_page_url()); ?>">Objednat další poukaz</a>
        </div>
    <?php else : ?>
    <form class="vo" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="voform">
        <input type="hidden" name="action" value="harmony_voucher_order">
        <?php wp_nonce_field('harmony_voucher_order', '_hv'); ?>
        <p class="hp" aria-hidden="true"><label>Web <input name="web" tabindex="-1" autocomplete="off"></label></p>

        <div class="vo-form">
            <?php if ($err) : ?><p class="vo-err"><?php echo esc_html($err); ?></p><?php endif; ?>

            <fieldset>
                <legend><span>1</span> Co darujete</legend>
                <div class="vo-tabs" role="radiogroup">
                    <label><input type="radio" name="kind" value="amount" checked> Částka</label>
                    <label><input type="radio" name="kind" value="service"> Služba</label>
                </div>
                <div class="vo-kind" data-kind="amount">
                    <div class="vo-chips">
                        <?php foreach ($amounts as $i => $a) : ?>
                            <label><input type="radio" name="amount" value="<?php echo $a; ?>"<?php checked($a, 1000); ?>><span><?php echo esc_html(harmony_voucher_money($a)); ?></span></label>
                        <?php endforeach; ?>
                        <label><input type="radio" name="amount" value="-1"><span>Jiná částka</span></label>
                    </div>
                    <p class="vo-custom" hidden><input type="number" name="amount_custom" min="300" max="10000" step="50" placeholder="např. 800"> Kč <small>300–10 000 Kč</small></p>
                </div>
                <div class="vo-kind" data-kind="service" hidden>
                    <?php foreach ($services as $key => [$label, $price]) : ?>
                        <label class="vo-svc"><input type="radio" name="service" value="<?php echo esc_attr($key); ?>" data-label="<?php echo esc_attr($label); ?>" data-value="<?php echo (int) $price; ?>"><span><?php echo esc_html($label); ?></span><b><?php echo esc_html(harmony_voucher_money($price)); ?></b></label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset>
                <legend><span>2</span> Design</legend>
                <div class="vo-designs">
                    <?php foreach (HARMONY_VOUCHER_DESIGNS as $k => $name) : ?>
                        <label><input type="radio" name="design" value="<?php echo esc_attr($k); ?>"<?php checked($k, 'forest'); ?>><span class="sw vc-<?php echo esc_attr($k); ?>"></span><?php echo esc_html($name); ?></label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset>
                <legend><span>3</span> Text na poukaz</legend>
                <div class="vo-row">
                    <label>Pro koho<input name="to" maxlength="40" placeholder="Jana"></label>
                    <label>Od koho<input name="from" maxlength="40" placeholder="Petr"></label>
                </div>
                <label>Věnování <small id="msgc">160</small><textarea name="message" maxlength="160" rows="3">Užij si pohyb i relax!</textarea></label>
            </fieldset>

            <fieldset>
                <legend><span>4</span> Vaše údaje a platba</legend>
                <div class="vo-row">
                    <label>Jméno a příjmení *<input name="buyer_name" required autocomplete="name"></label>
                    <label>Telefon<input name="buyer_phone" type="tel" autocomplete="tel"></label>
                </div>
                <label>E-mail *<input name="buyer_email" type="email" required autocomplete="email"></label>
                <div class="vo-pay">
                    <label><input type="radio" name="payment" value="reception" checked><span><b>Zaplatím a vyzvednu na recepci</b>Poukaz vytiskneme na recepci, obvykle do druhého dne.</span></label>
                    <label><input type="radio" name="payment" value="transfer"><span><b>Pošlete mi výzvu k platbě</b>Zaplatíte převodem nebo QR kódem, poukaz přijde e-mailem jako PDF.</span></label>
                </div>
                <label class="vo-gdpr"><input type="checkbox" name="gdpr" value="1" required> Souhlasím se zpracováním údajů pro vyřízení objednávky.</label>
            </fieldset>

            <button class="btn vo-submit" type="submit">Objednat poukaz · <span id="vo-total">1 000 Kč</span></button>
            <p class="tnote">Objednávka je nezávazná, platí se až při vyzvednutí nebo podle výzvy k platbě.</p>
        </div>

        <aside class="vo-prev">
            <p class="vo-prev-l">Náhled poukazu</p>
            <?php $card($preview); ?>
            <p class="tnote">Jedinečný kód a QR kód dostane poukaz až po zaplacení – na recepci ho při uplatnění ověříme.</p>
        </aside>
    </form>
    <?php endif; ?>
</div>
<?php get_footer();
