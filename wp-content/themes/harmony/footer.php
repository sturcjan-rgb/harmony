<?php
// Kontakt a otevírací doba nad patičkou na všech stránkách (kromě stránky Kontakt, ta je má sama)
if (!is_page('kontakty') && !isset($_GET['poukaz'])) {
    get_template_part('template-parts/contact');
}
?>
</main>

<footer class="site-footer">
    <div class="wrap fcols">
        <div><h4>Cvičení</h4><ul>
            <li><a href="<?php echo esc_url(harmony_link('posilovna')); ?>">Posilovna</a></li>
            <li><a href="<?php echo esc_url(harmony_link('cviceni') . '#lekce'); ?>">Skupinové lekce</a></li>
            <li><a href="<?php echo esc_url(harmony_link('treneri')); ?>">Osobní trénink</a></li>
            <li><a href="<?php echo esc_url(harmony_link('jiu-jitsu')); ?>">Brazilské jiu-jitsu</a></li>
        </ul></div>
        <div><h4>Wellness a děti</h4><ul>
            <li><a href="<?php echo esc_url(harmony_link('wellness')); ?>">Sauna a bazének</a></li>
            <li><a href="<?php echo esc_url(harmony_link('wellness') . '#masaze'); ?>">Masáže</a></li>
            <li><a href="<?php echo esc_url(harmony_link('wellness')); ?>">Solárium</a></li>
            <li><a href="<?php echo esc_url(harmony_link('deti')); ?>">Programy pro děti</a></li>
        </ul></div>
        <div><h4>Klub</h4><ul>
            <li><a href="<?php echo esc_url(harmony_link('novinky')); ?>">Novinky</a></li>
            <li><a href="<?php echo esc_url(harmony_link('treneri')); ?>">Trenéři a lektoři</a></li>
            <li><a href="<?php echo esc_url(harmony_link('galerie')); ?>">Galerie</a></li>
            <li><a href="<?php echo esc_url(harmony_link('partneri')); ?>">Partneři</a></li>
        </ul></div>
        <div><h4>Rezervace</h4><ul>
            <li><a href="<?php echo esc_url(harmony_link('#rozvrh')); ?>">Rozvrh</a></li>
            <li><a href="<?php echo esc_url(harmony_link('online-rezervace')); ?>">Jak rezervovat</a></li>
            <li><a href="<?php echo esc_url(harmony_site('account')); ?>">Můj účet a rezervace</a></li>
            <li><a href="<?php echo esc_url(harmony_link('#cenik')); ?>">Ceník</a></li>
        </ul></div>
        <div><h4>Kontakt</h4><ul>
            <li><a href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a></li>
            <li><a href="mailto:<?php echo esc_attr(harmony_site('email')); ?>"><?php echo esc_html(harmony_site('email')); ?></a></li>
            <li><?php echo esc_html(harmony_site('street')); ?>, Písek</li>
            <li><a href="<?php echo esc_url(harmony_link('kontakty')); ?>">Kontakt a otevírací doba</a></li>
        </ul></div>
    </div>
    <div class="wrap fbot">
        <span class="flegal">
            <a href="<?php echo esc_url(harmony_link('vop')); ?>">Obchodní podmínky a provozní řád</a>
            <a href="<?php echo esc_url(harmony_link('obchodni-podminky-poukazy')); ?>">Podmínky dárkových poukazů</a>
            <a href="<?php echo esc_url(harmony_link('ochrana-osobnich-udaju')); ?>">Ochrana osobních údajů</a>
            <a href="#cookies" class="js-consent">Nastavení cookies</a>
        </span>
        <span class="fop">© <?php echo esc_html(wp_date('Y')); ?> Harmony Sport &amp; Relax Club Písek. <?php echo esc_html(harmony_site('operator_full')); ?>.</span>
    </div>
</footer>

<nav class="tabbar" aria-label="Rychlé akce">
    <a class="main" href="<?php echo esc_url(harmony_link('#rozvrh')); ?>"><?php echo harmony_icon('calendar'); ?>Rozvrh lekcí</a>
    <a href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo harmony_icon('phone'); ?>Zavolat</a>
    <a class="acc" href="<?php echo esc_url(harmony_site('account')); ?>"><?php echo harmony_icon('user'); ?><span>Můj účet<b>Rezervovat</b></span></a>
</nav>

<?php wp_footer(); ?>
</body>
</html>
