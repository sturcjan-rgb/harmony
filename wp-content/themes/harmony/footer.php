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
        </ul>
        <p class="fsoc-h">Sleduj nás</p>
        <div class="fsoc">
            <a href="<?php echo esc_url(harmony_site('instagram')); ?>" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".6" fill="currentColor" stroke="none"/></svg>Instagram</a>
            <a href="<?php echo esc_url(harmony_site('facebook')); ?>" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21h3.1z"/></svg>Facebook</a>
        </div></div>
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
