<?php
$core = harmony_harmony_core_active();
$today = $core ? harmony_today() : wp_date('Y-m-d');
$cats = $core ? harmony_categories() : [];
?>
<?php if ($core) : ?>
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

