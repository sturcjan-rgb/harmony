<?php
/**
 * Online rezervace – jak funguje rezervace v memberzone, storno podmínky, náhradníci.
 * Podmínky převzaté beze změny z původní stránky (12/2026). Text „Proč storno poplatky“ je obsah stránky (editovatelný).
 */
get_header();
the_post();
$mz = 'https://memberzone.cz/HARMONYpisek/';
$account = harmony_site('account') ?: $mz;
harmony_sub_hero('Online rezervace', 'Rezervujte si lekce z telefonu nebo počítače, odkudkoli. Stačí online účet a kredit na zálohu.', [
    ['170 Kč', 'záloha za 1 rezervaci, vrací se'],
    ['14 h', 'předem zrušíte zdarma'],
    ['Zdarma', 'pozice náhradníka'],
]);
$storno = [
    ['víc než 14 h před začátkem', '0 %'],
    ['víc než 6 h před začátkem', '50 %'],
    ['méně než 6 h před začátkem', '70 %'],
    ['méně než 1 h před začátkem', '85 %'],
    ['neomluvená neúčast', '100 %'],
];
?>
<div class="wrap">
    <div class="rz-paths">
        <article class="prog">
            <span class="age">už k nám chodíte</span>
            <h2>Máte permanentku nebo členství?</h2>
            <p><strong>Nevytvářejte novou registraci.</strong> Aktivujte si svůj profil: zvolte <em>Již navštěvuji – přihlásit se</em> a pak <em>Zapomenuté heslo / aktivovat profil</em>. Zadejte e-mail, který u nás máte vyplněný – profil se tak propojí s vaší permanentkou nebo členstvím. E-mail si případně ověřte na recepci.</p>
            <a class="btn" href="<?php echo esc_url($account); ?>">Přihlásit / aktivovat profil</a>
        </article>
        <article class="prog">
            <span class="age">jste tu poprvé</span>
            <h2>Ještě u nás nemáte účet?</h2>
            <p>Proveďte novou registraci – je snadná. Když si nebudete vědět rady, zavolejte nám na <a href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a>, rádi poradíme.</p>
            <a class="btn" href="<?php echo esc_url($mz); ?>">Nová registrace</a>
        </article>
    </div>

    <section class="steps-sec">
        <h2 class="sec-h">Jak rezervace funguje</h2>
        <ol class="steps">
            <li><b>Účet</b><span>Přihlaste se nebo se zaregistrujte v online systému.</span></li>
            <li><b>Kredit</b><span>Na každou rezervaci se zablokuje záloha 170 Kč (není to platba za lekci). Na 3 lekce potřebujete 510 Kč.</span></li>
            <li><b>Lekce</b><span>Vyberte si lekci z <a href="<?php echo esc_url(harmony_link('#rozvrh')); ?>">rozvrhu</a> a rezervujte.</span></li>
            <li><b>Přijďte</b><span>Po potvrzení vstupu na recepci se kredit hned odblokuje a můžete ho použít na další rezervaci.</span></li>
        </ol>
        <p class="tnote" style="margin-top:14px">Jednorázová cena lekce je 199 Kč. Záloha a cena mimořádných lekcí může být jiná – vždy je uvedená u lekce.</p>
    </section>

    <div class="lbody">
        <div>
            <h2>Storno poplatky</h2>
            <table class="hweek rz-storno">
                <?php foreach ($storno as [$when, $fee]) : ?>
                    <tr><th><?php echo esc_html($when); ?></th><td><?php echo esc_html($fee); ?></td></tr>
                <?php endforeach; ?>
            </table>
            <div class="lbody-text" style="margin-top:20px">
                <p>Procento se počítá z ceny lekce. Výše poplatku i možnost bezplatného storna je vždy uvedená u každé lekce. Storno poplatkem se rozumí smluvní pokuta v dohodnuté výši podle času zrušení rezervace.</p>
                <p><strong>Překlikli jste se?</strong> Víc než 14 h před lekcí můžete rezervaci kdykoli zdarma změnit. Když rezervujete méně než 14 h před lekcí, máte na bezplatné zrušení 15 minut.</p>
                <p>Rezervaci zrušíte online z telefonu i počítače. Když to nejde, zavolejte na <a href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a> – recepce vám ji zruší. Při telefonickém rušení ale neručíme za stihnutí storno intervalu (recepce může být vytížená), online to zvládnete vždy hned.</p>
                <p>Pokud na lekci nepřijdete nebo rezervaci včas nezrušíte, storno poplatek se vyúčtuje v den lekce a definitivně strhne z kreditu.</p>

                <h3>Náhradníci</h3>
                <p>Je lekce plná? Přihlaste se na pozici náhradníka – bez poplatku. Když se místo uvolní, přijde vám e-mail a místo získá ten, kdo si ho zarezervuje jako první. Záloha se náhradníkovi počítá až po potvrzení uvolněného místa.</p>

                <h3>Zrušení lekce kvůli nízké obsazenosti</h3>
                <p>Na ranní a dopolední lekce se prosím rezervujte do 20:00 předchozího dne, na odpolední a večerní nejpozději 2 hodiny před začátkem. Když v tu dobu nebude přihlášený dostatečný počet klientů (5), lekce se konat nebude – dáme vám vědět telefonicky nebo SMS. Kredit se vám v tom případě nestrhne.</p>
                <p>Pokud je lekce s nižší účastí vidět v online systému ještě hodinu před začátkem, udělali jsme výjimku a lekce se koná.</p>

                <h3>Kredit</h3>
                <p>Kredit si dobijete online ve svém profilu nebo na recepci klubu.</p>

                <?php the_content(); ?>
            </div>
        </div>
        <aside class="side">
            <h3>Rezervovat</h3>
            <p class="side-p">Rezervace, kredit a storno najdete ve svém profilu v memberzone.</p>
            <a class="btn" href="<?php echo esc_url($account); ?>">Můj účet</a>
            <a class="btn line" href="<?php echo esc_url(harmony_link('#rozvrh')); ?>">Rozvrh lekcí</a>
            <h3 class="mt">Potřebujete poradit?</h3>
            <p class="side-p">Recepce: <a href="tel:<?php echo esc_attr(harmony_site('phone_href')); ?>"><?php echo esc_html(harmony_site('phone')); ?></a><br><a href="mailto:<?php echo esc_attr(harmony_site('email')); ?>"><?php echo esc_html(harmony_site('email')); ?></a></p>
        </aside>
    </div>
</div>
<?php get_footer();
