<?php
/**
 * Dárkové poukazy (prototyp).
 *
 * Tok: objednávka z webu (vznikne kód = variabilní symbol) → zákazník hned zaplatí QR Platbou
 * → recepce po připsání platby klikne „Platba přišla“ → poukaz začne platit a odejde zákazníkovi e-mailem → tisk / PDF poukazu → při uplatnění recepce kód ověří a označí.
 *
 * Ochrana: kód (8 číslic, zároveň variabilní symbol) je náhodný (~90 milionů možností), poukaz platí až po potvrzení platby,
 * ověřuje se jen v administraci, eviduje se v databázi se stavem a platností; uplatnit jde jen jednou. QR na poukazu obsahuje jen kód.
 */

defined('ABSPATH') || exit;

const HARMONY_VOUCHER_STATUSES = [
    'new' => 'Nová objednávka',
    'awaiting' => 'Čeká na platbu',
    'paid' => 'Zaplaceno – vydáno',
    'redeemed' => 'Uplatněno',
    'cancelled' => 'Zrušeno',
];

const HARMONY_VOUCHER_DESIGNS = [
    'forest' => 'Zelený',
    'sauna' => 'Sauna',
    'light' => 'Světlý',
];

add_action('init', function () {
    register_post_type('harmony_voucher', [
        'labels' => ['name' => 'Poukazy', 'singular_name' => 'Poukaz'],
        'public' => false,
        'show_ui' => false,
        'supports' => ['title'],
    ]);
});

function harmony_voucher_settings(): array
{
    $s = get_option('harmony_voucher_settings', []);
    return array_merge([
        'iban' => '',
        'account' => '',
        'valid_months' => 12,
        'notify' => function_exists('harmony_site') ? harmony_site('email') : get_option('admin_email'),
    ], is_array($s) ? $s : []);
}

/** Nabídka služeb – ceny z Harmony → Ceník (dospělí). */
function harmony_voucher_services(): array
{
    $p = function_exists('harmony_get_prices') ? harmony_get_prices() : [];
    $find = function (string $group, string $prefix) use ($p): int {
        foreach ($p[$group] ?? [] as $r) {
            if (str_starts_with(mb_strtolower($r['label']), mb_strtolower($prefix))) {
                return (int) preg_replace('/\D/', '', (string) $r['adult']);
            }
        }
        return 0;
    };
    $list = [
        'vstup-posilovna' => ['Vstup do posilovny (2 h)', $find('once', 'Posilovna')],
        'vstup-wellness' => ['Vstup do wellness (2 h)', $find('once', 'Wellness')],
        'perm-lekce' => ['Permanentka na 10 lekcí', $find('perm', 'Lekce')],
        'perm-posilovna' => ['Permanentka do posilovny (10 vstupů)', $find('perm', 'Posilovna')],
        'perm-wellness' => ['Permanentka do wellness (10 vstupů)', $find('perm', 'Wellness')],
        'clenstvi-fit' => ['Měsíční členství Fit', $find('mem', 'Fit')],
        'clenstvi-allin' => ['Měsíční členství All-in', $find('mem', 'All-in')],
    ];
    return array_filter($list, fn($s) => $s[1] > 0);
}

function harmony_voucher_amounts(): array
{
    return [500, 1000, 1500, 2000];
}

function harmony_voucher_money(int $v): string
{
    return number_format($v, 0, ',', ' ') . ' Kč';
}

/**
 * Kód poukazu = variabilní symbol platby: 8 číslic, nezačíná nulou (např. 48207395) → 90 milionů kombinací.
 * Vzniká hned při objednávce (je ve QR Platbě), ale poukaz platí až po označení „Zaplaceno“.
 */
function harmony_voucher_new_code(): string
{
    do {
        $code = (string) random_int(10000000, 99999999);
    } while (harmony_voucher_by_code($code));
    return $code;
}

/** Úprava zadaného kódu: jen číslice (mezery, pomlčky pryč). Starší testovací kódy s písmeny zůstávají dohledatelné. */
function harmony_voucher_normalize_code(string $c): string
{
    $digits = preg_replace('/\D/', '', $c);
    if (strlen($digits) === 8) {
        return $digits;
    }
    $c = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $c));
    if (strlen($c) === 11 && str_starts_with($c, 'HM')) {
        return 'HM-' . substr($c, 2, 4) . '-' . substr($c, 6);
    }
    return strlen($c) === 5 ? $c : '';
}

function harmony_voucher_code_valid(string $code): bool
{
    return (bool) preg_match('/^[1-9]\d{7}$/', $code);
}

/** Kód pro čtení: 4820 7395 */
function harmony_voucher_code_display(string $code): string
{
    return preg_match('/^\d{8}$/', $code) ? substr($code, 0, 4) . ' ' . substr($code, 4) : $code;
}

function harmony_voucher_by_code(string $code): ?WP_Post
{
    $q = get_posts(['post_type' => 'harmony_voucher', 'post_status' => 'any', 'numberposts' => 1, 'meta_key' => '_code', 'meta_value' => $code]);
    return $q[0] ?? null;
}

function harmony_voucher(int $id): array
{
    $m = fn($k) => get_post_meta($id, '_' . $k, true);
    return [
        'id' => $id,
        'number' => (int) $m('number'),
        'code' => (string) $m('code'),
        'kind' => (string) $m('kind'),
        'service' => (string) $m('service'),
        'label' => (string) $m('label'),
        'value' => (int) $m('value'),
        'design' => (string) ($m('design') ?: 'forest'),
        'to' => (string) $m('to'),
        'from' => (string) $m('from'),
        'message' => (string) $m('message'),
        'buyer_name' => (string) $m('buyer_name'),
        'buyer_email' => (string) $m('buyer_email'),
        'buyer_phone' => (string) $m('buyer_phone'),
        'payment' => (string) $m('payment'),
        'status' => (string) ($m('status') ?: 'new'),
        'valid_until' => (string) $m('valid_until'),
        'redeemed_at' => (string) $m('redeemed_at'),
        'token' => (string) $m('token'),
        'log' => (array) ($m('log') ?: []),
        'mails' => (array) ($m('mails') ?: []),
        'created' => get_post_time('Y-m-d H:i', false, $id),
    ];
}

function harmony_voucher_log(int $id, string $msg): void
{
    $log = (array) (get_post_meta($id, '_log', true) ?: []);
    $u = wp_get_current_user();
    $log[] = wp_date('j. n. Y H:i') . ' – ' . $msg . ($u && $u->ID ? ' (' . $u->display_name . ')' : '');
    update_post_meta($id, '_log', $log);
}

/** Odešle e-mail a zároveň ho uloží k objednávce (na stagingu se pošta neodesílá – v administraci je vidět, co by odešlo). */
function harmony_voucher_mail(int $id, string $to, string $subject, string $body): void
{
    $mails = (array) (get_post_meta($id, '_mails', true) ?: []);
    $mails[] = ['at' => wp_date('j. n. Y H:i'), 'to' => $to, 'subject' => $subject, 'body' => $body];
    update_post_meta($id, '_mails', $mails);
    wp_mail($to, $subject, $body);
}

/** Řetězec QR Platby (SPD) pro bankovní aplikace. */
function harmony_voucher_spd(array $v): string
{
    $iban = harmony_voucher_iban();
    if (!$iban || !$v['code']) {
        return '';
    }
    return sprintf('SPD*1.0*ACC:%s*AM:%s*CC:CZK*X-VS:%s*MSG:%s', $iban, number_format($v['value'], 2, '.', ''), $v['code'], 'DARKOVY POUKAZ HARMONY');
}

/** IBAN z nastavení. Na stagingu bez vyplněného účtu ukázkový IBAN z dokumentace QR Platby (jen pro test). */
function harmony_voucher_iban(): string
{
    $iban = strtoupper(preg_replace('/\s+/', '', harmony_voucher_settings()['iban']));
    if (!$iban && function_exists('harmony_is_staging') && harmony_is_staging()) {
        return 'CZ6508000000192000145399';
    }
    return $iban;
}

function harmony_voucher_iban_is_demo(): bool
{
    return !harmony_voucher_settings()['iban'] && function_exists('harmony_is_staging') && harmony_is_staging();
}

function harmony_voucher_pay_url(array $v): string
{
    return add_query_arg(['platba' => $v['number'], 'k' => $v['token']], harmony_voucher_page_url());
}

function harmony_voucher_page_url(): string
{
    $p = get_page_by_path('poukazy');
    return $p ? get_permalink($p) : home_url('/');
}

/* ==========================================================================
 * Objednávka z webu
 * ========================================================================== */

function harmony_voucher_handle_order(): void
{
    $back = wp_get_referer() ?: harmony_voucher_page_url();
    $fail = function (string $msg) use ($back) {
        wp_safe_redirect(add_query_arg('chyba', rawurlencode($msg), $back) . '#objednat');
        exit;
    };
    if (!wp_verify_nonce($_POST['_hv'] ?? '', 'harmony_voucher_order')) {
        $fail('Formulář vypršel, zkuste to prosím znovu.');
    }
    if (!empty($_POST['web'])) { // honeypot
        wp_safe_redirect($back);
        exit;
    }
    $ip = md5($_SERVER['REMOTE_ADDR'] ?? '');
    $n = (int) get_transient('hv_rate_' . $ip);
    if ($n >= 5) {
        $fail('Příliš mnoho objednávek za krátkou dobu. Zkuste to později nebo zavolejte na recepci.');
    }

    $kind = ($_POST['kind'] ?? '') === 'service' ? 'service' : 'amount';
    $services = harmony_voucher_services();
    if ($kind === 'service') {
        $key = sanitize_key($_POST['service'] ?? '');
        if (!isset($services[$key])) {
            $fail('Vyberte službu.');
        }
        [$label, $value] = $services[$key];
    } else {
        $key = '';
        $value = (int) ($_POST['amount'] ?? 0);
        if ($value === -1) {
            $value = (int) ($_POST['amount_custom'] ?? 0);
        }
        if ($value < 300 || $value > 10000) {
            $fail('Částka musí být mezi 300 a 10 000 Kč.');
        }
        $value = (int) (round($value / 50) * 50);
        $label = 'Na libovolné služby klubu';
    }
    $design = array_key_exists($_POST['design'] ?? '', HARMONY_VOUCHER_DESIGNS) ? $_POST['design'] : 'forest';
    $to = mb_substr(sanitize_text_field(wp_unslash($_POST['to'] ?? '')), 0, 40);
    $from = mb_substr(sanitize_text_field(wp_unslash($_POST['from'] ?? '')), 0, 40);
    $message = mb_substr(sanitize_textarea_field(wp_unslash($_POST['message'] ?? '')), 0, 160);
    $name = mb_substr(sanitize_text_field(wp_unslash($_POST['buyer_name'] ?? '')), 0, 80);
    $email = sanitize_email(wp_unslash($_POST['buyer_email'] ?? ''));
    $phone = mb_substr(preg_replace('/[^\d+ ]/', '', (string) ($_POST['buyer_phone'] ?? '')), 0, 20);
    $payment = 'transfer';
    if (!$name || !is_email($email)) {
        $fail('Vyplňte jméno a platný e-mail.');
    }
    if (empty($_POST['gdpr'])) {
        $fail('Potvrďte prosím souhlas se zpracováním údajů.');
    }

    $number = (int) get_option('harmony_voucher_seq', 2026000) + 1;
    update_option('harmony_voucher_seq', $number, false);
    $id = wp_insert_post(['post_type' => 'harmony_voucher', 'post_status' => 'private', 'post_title' => $number . ' – ' . $name]);
    $meta = compact('number', 'kind', 'label', 'value', 'design', 'to', 'from', 'message', 'payment') + [
        'service' => $key,
        'buyer_name' => $name,
        'buyer_email' => $email,
        'buyer_phone' => $phone,
        'status' => 'awaiting',
        'code' => harmony_voucher_new_code(),
        'token' => wp_generate_password(20, false),
    ];
    foreach ($meta as $k => $v) {
        update_post_meta($id, '_' . $k, $v);
    }
    harmony_voucher_log($id, 'Objednávka z webu');
    set_transient('hv_rate_' . $ip, $n + 1, HOUR_IN_SECONDS);

    $v = harmony_voucher($id);
    $s = harmony_voucher_settings();
    $vs = $v['code'];
    $acc = $s['account'] ?: harmony_voucher_iban();
    harmony_voucher_mail($id, $s['notify'], "Nová objednávka poukazu – VS {$vs} – " . harmony_voucher_money($value),
        "Nová objednávka dárkového poukazu z webu. Zákazník platí QR Platbou / převodem.\n\nKód poukazu = variabilní symbol: {$vs}\nPoukaz: {$label}\nHodnota: " . harmony_voucher_money($value)
        . "\nDesign: " . HARMONY_VOUCHER_DESIGNS[$design] . "\nPro: {$to}\nOd: {$from}\nVěnování: {$message}\n\nObjednal(a): {$name}, {$email}, {$phone}\n\nAž platba s VS {$vs} dorazí, označte ji jako zaplacenou: " . admin_url('admin.php?page=harmony-vouchers&v=' . $id));
    harmony_voucher_mail($id, $email, "Dárkový poukaz do Harmony – platební údaje (VS {$vs})",
        "Dobrý den,\n\nděkujeme za objednávku dárkového poukazu do Harmony Sport & Relax Clubu.\n\nPoukaz: {$label}\nČástka: " . harmony_voucher_money($value) . "\nÚčet: {$acc}\nVariabilní symbol: {$vs}\n\nQR kód pro platbu: " . harmony_voucher_pay_url($v)
        . "\n\nPo připsání platby vám poukaz pošleme e-mailem jako PDF k vytištění. Variabilní symbol je zároveň kódem vašeho poukazu.\n\nTěšíme se na vás,\nHarmony Sport & Relax Club\n773 994 994");

    wp_safe_redirect(harmony_voucher_pay_url($v));
    exit;
}
add_action('admin_post_nopriv_harmony_voucher_order', 'harmony_voucher_handle_order');
add_action('admin_post_harmony_voucher_order', 'harmony_voucher_handle_order');

/* ==========================================================================
 * Administrace: Harmony → Poukazy
 * ========================================================================== */

add_action('admin_menu', function () {
    add_submenu_page('harmony', 'Dárkové poukazy', 'Poukazy', defined('HARMONY_CAP') ? HARMONY_CAP : 'edit_posts', 'harmony-vouchers', 'harmony_render_vouchers_page');
}, 20);

add_action('admin_post_harmony_voucher_action', function () {
    $cap = defined('HARMONY_CAP') ? HARMONY_CAP : 'edit_posts';
    if (!current_user_can($cap) || !check_admin_referer('harmony_voucher_action')) {
        wp_die('Nemáte oprávnění.');
    }
    $id = (int) ($_POST['id'] ?? 0);
    $do = sanitize_key($_POST['do'] ?? '');
    $back = admin_url('admin.php?page=harmony-vouchers');

    if ($do === 'settings') {
        update_option('harmony_voucher_settings', [
            'iban' => strtoupper(preg_replace('/\s+/', '', sanitize_text_field($_POST['iban'] ?? ''))),
            'account' => sanitize_text_field($_POST['account'] ?? ''),
            'valid_months' => max(1, min(36, (int) ($_POST['valid_months'] ?? 12))),
            'notify' => sanitize_email($_POST['notify'] ?? ''),
        ], false);
        wp_safe_redirect(add_query_arg('msg', 'nastaveni', $back));
        exit;
    }
    if ($do === 'verify') {
        $code = harmony_voucher_normalize_code((string) ($_POST['code'] ?? ''));
        $p = $code ? harmony_voucher_by_code($code) : null;
        $raw = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($_POST['code'] ?? '')));
        $bad = $raw && (strlen($raw) !== 5 || !harmony_voucher_code_valid($raw)) && !str_starts_with($raw, 'HM');
        wp_safe_redirect($p ? add_query_arg('v', $p->ID, $back) : add_query_arg(['msg' => $bad ? 'preklep' : 'nenalezen'], $back));
        exit;
    }

    $p = get_post($id);
    if (!$p || $p->post_type !== 'harmony_voucher') {
        wp_safe_redirect($back);
        exit;
    }
    $v = harmony_voucher($id);
    $s = harmony_voucher_settings();
    switch ($do) {
        case 'request':
            update_post_meta($id, '_status', 'awaiting');
            if (!$v['code']) {
                update_post_meta($id, '_code', harmony_voucher_new_code());
                $v = harmony_voucher($id);
            }
            $acc = $s['account'] ?: harmony_voucher_iban();
            harmony_voucher_mail($id, $v['buyer_email'], "Připomínka platby – dárkový poukaz (VS {$v['code']})",
                "Dobrý den,\n\nposíláme znovu platební údaje k dárkovému poukazu.\n\nČástka: " . harmony_voucher_money($v['value']) . "\nÚčet: {$acc}\nVariabilní symbol: {$v['code']}\n\nQR kód pro platbu v bankovní aplikaci: " . harmony_voucher_pay_url($v)
                . "\n\nPo připsání platby vám pošleme poukaz k vytištění.\n\nHarmony Sport & Relax Club");
            harmony_voucher_log($id, 'Znovu odeslány platební údaje');
            break;
        case 'paid':
            if (!$v['code']) {
                update_post_meta($id, '_code', harmony_voucher_new_code());
            }
            update_post_meta($id, '_status', 'paid');
            update_post_meta($id, '_valid_until', wp_date('Y-m-d', strtotime('+' . (int) $s['valid_months'] . ' months')));
            harmony_voucher_log($id, 'Zaplaceno – poukaz ' . get_post_meta($id, '_code', true) . ' platí');
            harmony_voucher_send($id); // zaplaceno = poukaz rovnou odejde zákazníkovi
            break;
        case 'send':
            harmony_voucher_send($id);
            break;
        case 'redeem':
            if ($v['status'] !== 'paid') {
                wp_safe_redirect(add_query_arg(['v' => $id, 'msg' => 'nelze'], $back));
                exit;
            }
            update_post_meta($id, '_status', 'redeemed');
            update_post_meta($id, '_redeemed_at', wp_date('Y-m-d H:i'));
            harmony_voucher_log($id, 'Uplatněno');
            break;
        case 'cancel':
            update_post_meta($id, '_status', 'cancelled');
            harmony_voucher_log($id, 'Zrušeno');
            break;
    }
    wp_safe_redirect(add_query_arg(['v' => $id, 'msg' => $do], $back));
    exit;
});

/** Pošle zákazníkovi poukaz (odkaz na tisk / PDF). */
function harmony_voucher_send(int $id): void
{
    $v = harmony_voucher($id);
    $code = harmony_voucher_code_display($v['code']);
    harmony_voucher_mail($id, $v['buyer_email'], "Váš dárkový poukaz do Harmony ({$code})",
        "Dobrý den,\n\nděkujeme za platbu. Dárkový poukaz si stáhnete a vytisknete zde:\n" . add_query_arg(['poukaz' => $v['number'], 'k' => $v['token']], harmony_voucher_page_url())
        . "\n\nKód poukazu: {$code}\nPlatnost do: " . wp_date('j. n. Y', strtotime($v['valid_until'])) . "\n\nObdarovaný předloží poukaz (vytištěný nebo v mobilu) na recepci klubu, Gregorova 2599, Písek.\n\nHarmony Sport & Relax Club\n773 994 994");
    harmony_voucher_log($id, 'Poukaz odeslán e-mailem na ' . $v['buyer_email']);
}

function harmony_voucher_button(int $id, string $do, string $label, string $class = 'button'): string
{
    return '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="display:inline">'
        . wp_nonce_field('harmony_voucher_action', '_wpnonce', true, false)
        . '<input type="hidden" name="action" value="harmony_voucher_action"><input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="do" value="' . esc_attr($do) . '">'
        . '<button class="' . esc_attr($class) . '">' . esc_html($label) . '</button></form> ';
}

function harmony_render_vouchers_page(): void
{
    $s = harmony_voucher_settings();
    $msgs = [
        'nastaveni' => 'Nastavení uloženo.', 'nenalezen' => 'Poukaz s tímto kódem neexistuje.', 'preklep' => 'Kód poukazu má 8 číslic – zkontrolujte ho.',
        'request' => 'Platební údaje odeslány znovu.', 'paid' => 'Zaplaceno – poukaz platí a odešel zákazníkovi e-mailem.', 'send' => 'Poukaz odeslán znovu.',
        'redeem' => 'Poukaz uplatněn.', 'cancel' => 'Objednávka zrušena.', 'nelze' => 'Uplatnit jde jen zaplacený a dosud neuplatněný poukaz.',
    ];
    $msg = sanitize_key($_GET['msg'] ?? '');
    $vid = (int) ($_GET['v'] ?? 0);
    $all = get_posts(['post_type' => 'harmony_voucher', 'post_status' => 'any', 'numberposts' => 200, 'orderby' => 'date', 'order' => 'DESC']);
    $nonce = wp_nonce_field('harmony_voucher_action', '_wpnonce', true, false);
    ?>
    <div class="wrap harmony-admin">
        <h1>Dárkové poukazy <span style="font-size:13px;color:#b32d2e;font-weight:600;vertical-align:middle;margin-left:8px">PROTOTYP</span></h1>
        <?php if (isset($msgs[$msg])) : ?><div class="notice notice-<?php echo in_array($msg, ['nenalezen', 'preklep', 'nelze'], true) ? 'error' : 'success'; ?>"><p><?php echo esc_html($msgs[$msg]); ?></p></div><?php endif; ?>

        <div style="display:flex;gap:20px;flex-wrap:wrap;align-items:flex-start;margin:16px 0">
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="background:#fff;border:1px solid #dcdcde;padding:16px 18px">
                <?php echo $nonce; ?><input type="hidden" name="action" value="harmony_voucher_action"><input type="hidden" name="do" value="verify">
                <h2 style="margin-top:0">Ověřit poukaz</h2>
                <input name="code" placeholder="4820 7395" maxlength="12" inputmode="numeric" style="font-size:22px;width:170px;letter-spacing:.08em;text-transform:uppercase;font-family:monospace" autofocus>
                <button class="button button-primary button-large">Ověřit</button>
                <p class="description">8 číslic z poukazu (= variabilní symbol platby), nebo načtěte QR.</p>
            </form>
            <details style="background:#fff;border:1px solid #dcdcde;padding:12px 18px;max-width:520px">
                <summary style="cursor:pointer;font-weight:600">Nastavení</summary>
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <?php echo $nonce; ?><input type="hidden" name="action" value="harmony_voucher_action"><input type="hidden" name="do" value="settings">
                    <p><label>Číslo účtu (zobrazí se v e-mailu)<br><input name="account" value="<?php echo esc_attr($s['account']); ?>" class="regular-text" placeholder="123456789/0100"></label></p>
                    <p><label>IBAN (pro QR Platbu)<br><input name="iban" value="<?php echo esc_attr($s['iban']); ?>" class="regular-text" placeholder="CZ65 0800 0000 1920 0014 5399"></label></p>
                    <p><label>Platnost poukazu (měsíců)<br><input type="number" name="valid_months" value="<?php echo (int) $s['valid_months']; ?>" min="1" max="36" class="small-text"></label></p>
                    <p><label>Objednávky chodí na e-mail<br><input type="email" name="notify" value="<?php echo esc_attr($s['notify']); ?>" class="regular-text"></label></p>
                    <button class="button button-primary">Uložit</button>
                </form>
            </details>
            <p style="margin:0;align-self:center"><a href="<?php echo esc_url(harmony_voucher_page_url()); ?>" target="_blank">Stránka s objednávkou poukazu ↗</a> <span class="description">(není v menu ani ve vyhledávačích)</span></p>
        </div>

        <?php if ($vid && get_post_type($vid) === 'harmony_voucher') :
            $v = harmony_voucher($vid);
            $expired = $v['valid_until'] && $v['valid_until'] < wp_date('Y-m-d'); ?>
            <div style="background:#fff;border:1px solid #dcdcde;border-left:4px solid <?php echo $v['status'] === 'paid' && !$expired ? '#00a32a' : ($v['status'] === 'redeemed' || $expired ? '#d63638' : '#dba617'); ?>;padding:16px 20px;margin-bottom:20px">
                <h2 style="margin-top:0">Objednávka <?php echo (int) $v['number']; ?> – <?php echo esc_html(HARMONY_VOUCHER_STATUSES[$v['status']] ?? $v['status']); ?><?php echo $expired && $v['status'] === 'paid' ? ' – PROŠLÁ PLATNOST' : ''; ?></h2>
                <table class="form-table" style="margin:0"><tbody>
                    <tr><th>Poukaz</th><td><strong><?php echo esc_html($v['label']); ?></strong> · <?php echo esc_html(harmony_voucher_money($v['value'])); ?> · design <?php echo esc_html(HARMONY_VOUCHER_DESIGNS[$v['design']] ?? ''); ?></td></tr>
                    <tr><th>Kód</th><td><?php echo $v['code'] ? '<code style="font-size:18px;letter-spacing:.08em">' . esc_html(harmony_voucher_code_display($v['code'])) . '</code> = variabilní symbol' . ($v['valid_until'] ? ' · platí do ' . esc_html(wp_date('j. n. Y', strtotime($v['valid_until']))) : ' · <strong>neplatí, dokud nepřijde platba</strong>') : '–'; ?></td></tr>
                    <tr><th>Na poukazu</th><td>Pro: <?php echo esc_html($v['to'] ?: '–'); ?> · Od: <?php echo esc_html($v['from'] ?: '–'); ?><br><?php echo nl2br(esc_html($v['message'])); ?></td></tr>
                    <tr><th>Objednal(a)</th><td><?php echo esc_html($v['buyer_name']); ?> · <a href="mailto:<?php echo esc_attr($v['buyer_email']); ?>"><?php echo esc_html($v['buyer_email']); ?></a> · <?php echo esc_html($v['buyer_phone']); ?><br>Platba: <?php echo $v['payment'] === 'transfer' ? 'QR Platba / převod' : 'na recepci'; ?></td></tr>
                    <?php if ($v['redeemed_at']) : ?><tr><th>Uplatněno</th><td><?php echo esc_html(wp_date('j. n. Y H:i', strtotime($v['redeemed_at']))); ?></td></tr><?php endif; ?>
                </tbody></table>
                <p>
                    <?php if (in_array($v['status'], ['new', 'awaiting'], true)) {
                        echo harmony_voucher_button($vid, 'request', 'Poslat platební údaje znovu');
                        echo harmony_voucher_button($vid, 'paid', 'Platba přišla – vydat a poslat poukaz', 'button button-primary');
                    }
                    if ($v['status'] === 'paid') {
                        echo '<a class="button" target="_blank" href="' . esc_url(add_query_arg(['poukaz' => $v['number'], 'k' => $v['token']], harmony_voucher_page_url())) . '">Tisk / PDF</a> ';
                        echo harmony_voucher_button($vid, 'send', 'Poslat poukaz znovu');
                        if (!$expired) {
                            echo harmony_voucher_button($vid, 'redeem', 'Uplatnit poukaz', 'button button-primary');
                        }
                    }
                    if (!in_array($v['status'], ['redeemed', 'cancelled'], true)) {
                        echo harmony_voucher_button($vid, 'cancel', 'Zrušit', 'button-link-delete button-link');
                    } ?>
                </p>
                <?php if ($v['log']) : ?><p class="description"><?php echo implode('<br>', array_map('esc_html', array_reverse($v['log']))); ?></p><?php endif; ?>
                <?php if ($v['mails']) : ?>
                    <details style="margin-top:10px"><summary style="cursor:pointer">E-maily (<?php echo count($v['mails']); ?>)<?php echo function_exists('harmony_is_staging') && harmony_is_staging() ? ' – na stagingu se neodesílají' : ''; ?></summary>
                        <?php foreach (array_reverse($v['mails']) as $m) : ?>
                            <div style="border-top:1px solid #eee;padding:8px 0"><strong><?php echo esc_html($m['subject']); ?></strong><br><span class="description"><?php echo esc_html($m['at'] . ' → ' . $m['to']); ?></span><pre style="white-space:pre-wrap;font-size:12px;margin:6px 0 0"><?php echo esc_html($m['body']); ?></pre></div>
                        <?php endforeach; ?>
                    </details>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <table class="widefat striped">
            <thead><tr><th>Číslo</th><th>Vytvořeno</th><th>Poukaz</th><th>Hodnota</th><th>Objednal(a)</th><th>Platba</th><th>Stav</th><th>Kód / VS</th></tr></thead>
            <tbody>
            <?php if (!$all) : ?><tr><td colspan="8">Zatím žádné objednávky.</td></tr><?php endif; ?>
            <?php foreach ($all as $p) :
                $v = harmony_voucher($p->ID); ?>
                <tr<?php echo $p->ID === $vid ? ' style="outline:2px solid #2271b1"' : ''; ?>>
                    <td><a href="<?php echo esc_url(admin_url('admin.php?page=harmony-vouchers&v=' . $p->ID)); ?>"><strong><?php echo (int) $v['number']; ?></strong></a></td>
                    <td><?php echo esc_html(get_post_time('j. n. Y H:i', false, $p->ID)); ?></td>
                    <td><?php echo esc_html($v['label']); ?></td>
                    <td><?php echo esc_html(harmony_voucher_money($v['value'])); ?></td>
                    <td><?php echo esc_html($v['buyer_name']); ?></td>
                    <td><?php echo $v['payment'] === 'transfer' ? 'převod' : 'recepce'; ?></td>
                    <td><?php echo esc_html(HARMONY_VOUCHER_STATUSES[$v['status']] ?? $v['status']); ?></td>
                    <td><code><?php echo esc_html($v['code']); ?></code></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

/* Stránka s poukazy nepatří do vyhledávačů ani do sitemapy (zatím prototyp). */
add_filter('wp_robots', function ($r) {
    if (is_page('poukazy')) {
        $r['noindex'] = true;
        $r['nofollow'] = true;
    }
    return $r;
});
add_filter('rank_math/frontend/robots', function ($r) {
    if (is_page('poukazy')) {
        $r['index'] = 'noindex';
        $r['follow'] = 'nofollow';
    }
    return $r;
});
add_filter('rank_math/sitemap/exclude_post_type', fn($e, $t) => $t === 'harmony_voucher' ? true : $e, 10, 2);
