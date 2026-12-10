<?php
/**
 * Dárkové poukazy (prototyp, mimo navigaci, noindex).
 * ?platba=N&k=…  poděkování + QR Platba (hned po objednání) · ?poukaz=N&k=…  poukaz k tisku / PDF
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
            <div class="vc-qr" id="vc-qr" data-code="<?php echo esc_attr($code); ?>"><?php echo $code ? '' : '<span>QR kód<br>poukazu</span>'; ?></div>
            <p class="vc-code"><?php echo $code ? esc_html(harmony_voucher_code_display($code)) : '•••• ••••'; ?></p>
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
        <script src="<?php echo esc_url(get_template_directory_uri() . '/assets/js/qrcode.js'); ?>"></script>
        <script>var q=document.getElementById('vc-qr'),g=qrcode(0,'M');g.addData(q.dataset.code);g.make();q.innerHTML=g.createSvgTag({cellSize:4,margin:0,scalable:true});</script>
    <?php endif; ?>
    </body></html><?php
    return;
}

get_header();
the_post();

/* ---------- Poděkování + QR Platba ---------- */
if (isset($_GET['platba'])) {
    $v = $find((int) $_GET['platba'], (string) ($_GET['k'] ?? ''));
    $s = harmony_voucher_settings();
    $paid = $v && in_array($v['status'], ['paid', 'redeemed'], true);
    harmony_sub_hero($paid ? 'Poukaz je zaplacený' : 'Zaplaťte poukaz', $paid ? 'Děkujeme, platba dorazila.' : 'Objednávka je přijatá. Naskenujte QR kód v bankovní aplikaci – údaje se vyplní samy.');
    ?>
    <div class="wrap" style="padding-top:56px;padding-bottom:110px">
        <?php if (!$v) : ?>
            <p class="sec-p">Odkaz není platný. Zavolejte prosím na recepci 773 994 994.</p>
        <?php elseif ($paid) : ?>
            <p class="sec-p">Poukaz s kódem <?php echo esc_html(harmony_voucher_code_display($v['code'])); ?> je zaplacený. Poslali jsme vám ho e-mailem, případně si ho vyzvedněte na recepci.</p>
        <?php elseif ($v['status'] === 'cancelled') : ?>
            <p class="sec-p">Tato objednávka byla zrušena. Zavolejte prosím na recepci 773 994 994.</p>
        <?php else : $spd = harmony_voucher_spd($v); ?>
            <div class="pay">
                <div class="pay-qr" id="payqr" data-spd="<?php echo esc_attr($spd); ?>"><?php echo $spd ? '' : '<span>QR Platba bude dostupná po doplnění čísla účtu.</span>'; ?></div>
                <div>
                    <table class="hweek">
                        <tr><th>Částka</th><td><?php echo esc_html(harmony_voucher_money($v['value'])); ?></td></tr>
                        <tr><th>Účet</th><td><?php echo esc_html($s['account'] ?: chunk_split(harmony_voucher_iban(), 4, ' ')); ?></td></tr>
                        <tr><th>Variabilní symbol</th><td><strong><?php echo esc_html($v['code']); ?></strong></td></tr>
                        <tr><th>Poukaz</th><td><?php echo esc_html($v['label']); ?></td></tr>
                    </table>
                    <?php if (harmony_voucher_iban_is_demo()) : ?><p class="vo-err" style="margin-top:16px">Staging: ukázkový účet z dokumentace QR Platby. Neplaťte – doplňte skutečný účet v Harmony → Poukazy → Nastavení.</p><?php endif; ?>
                </div>
            </div>
            <div class="pay-next">
                <p><strong>Co bude dál?</strong> Po připsání platby (obvykle do 1–2 pracovních dnů) vám poukaz pošleme e-mailem jako PDF k vytištění. Platební údaje máte i v e-mailu.</p>
                <p>Raději platíte na místě? Zaplaťte na recepci klubu (Gregorova 2599, Písek) – stačí nahlásit variabilní symbol <strong><?php echo esc_html($v['code']); ?></strong>.</p>
            </div>
            <?php if ($spd) : ?>
                <script src="<?php echo esc_url(get_template_directory_uri() . '/assets/js/qrcode.js'); ?>"></script>
                <script>var p=document.getElementById('payqr'),g=qrcode(0,'M');g.addData(p.dataset.spd);g.make();p.innerHTML=g.createSvgTag({cellSize:6,margin:0,scalable:true});</script>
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
harmony_sub_hero('Dárkové poukazy', 'Darujte pohyb a relax. Vyberte částku nebo službu, design a věnování, zaplaťte QR kódem a poukaz vám přijde e-mailem.', [
    ['12 měsíců', 'platnost'],
    ['3 designy', 'k výběru'],
    ['QR Platba', 'hned po objednání'],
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
                <legend><span>4</span> Vaše údaje</legend>
                <div class="vo-row">
                    <label>Jméno a příjmení *<input name="buyer_name" required autocomplete="name"></label>
                    <label>Telefon<input name="buyer_phone" type="tel" autocomplete="tel"></label>
                </div>
                <label>E-mail *<input name="buyer_email" type="email" required autocomplete="email"></label>
                <label class="vo-gdpr"><input type="checkbox" name="gdpr" value="1" required> Souhlasím se zpracováním údajů pro vyřízení objednávky.</label>
            </fieldset>

            <button class="btn vo-submit" type="submit">Objednat a zaplatit · <span id="vo-total">1 000 Kč</span></button>
            <p class="tnote">Po odeslání hned uvidíte QR kód k platbě. Po připsání platby vám poukaz pošleme e-mailem jako PDF. Zaplatit můžete i na recepci.</p>
        </div>

        <aside class="vo-prev">
            <p class="vo-prev-l">Náhled poukazu</p>
            <?php $card($preview); ?>
            <p class="tnote">Každý poukaz má jedinečný kód, který platí až po zaplacení – na recepci ho při uplatnění ověříme.</p>
        </aside>
    </form>
    <?php endif; ?>
</div>
<?php get_footer();
