<?php
/**
 * Plugin Name: Harmony – převod profilů trenérů
 * Description: Jednorázově rozdělí současný obsah profilů trenérů do jednotné struktury (O mně, Certifikace, Služby, Úspěchy, Cena, Citát…). Původní obsah zálohuje do _harmony_old_content. Duplicitní profily převede do konceptu. Po aktivaci se sám vypne.
 * Version: 1.0
 * Author: Tiptop Studio
 */

defined('ABSPATH') || exit;

function harmony_seed_trainers_data(): array
{
    $p = fn(string ...$paras) => implode("\n\n", array_map(fn($x) => '<p>' . $x . '</p>', $paras));

    return [
        2740 => [ // Jana Dubovská
            'focus' => 'Pilates, Zdravá záda, Břicho a hýždě · cvičení s dětmi v šátku',
            'about' => $p(
                'Už více než před 10 lety jsem propadla skupinovým cvičením. Začalo to bodystylingem, potom fitbox, alpinning, jumping, vibro plate a další. Postupem času jsem měla příležitost sama vést hodinu jako instruktorka a zjistila jsem, že mě to nabíjí ještě větší energií a radost z pohybu se násobí. Jsem ráda, že pracuji v kolektivu se stejnými zájmy, práce je tak zároveň můj koníček.',
                'Jako maminka jsem se snažila najít způsob, jak skloubit cvičení bez hlídání nebo odložení mého syna. Objevila jsem cvičení s dětmi v šátku, což je ideální řešení, jak si po porodu dát opět tělo dohromady a přitom mít dítě přímo na srdci.'
            ),
            'certs' => "Fitness instruktor\nFitbox instruktor\nAlpinning a Indoorwalking instruktor\nVibro Plate instruktor\nCvičení s dětmi v šátku nebo nosítku",
            'quote' => 'Neříkej, že nemůžeš, když nechceš, protože přijdou velmi brzy dny, kdy to bude daleko horší: budeš pro změnu chtít a pak už nebudeš moct.',
            'quote_author' => 'Jan Werich',
        ],
        3309 => [ // Jitka Dupalová (sloučeno s 2833)
            'focus' => 'Spinning, Power jóga · sportovní a rekondiční masáže',
            'maser' => 1,
            'about' => $p(
                'Sport je pro mě lékem na stres, únavu a špatnou náladu. Sport je také radost a radost je třeba předávat dál. Radost je pro mě setkávat se s vámi na lekcích Spinningu.',
                'Masáže jsou vhodným doplňkem sportovní a fyzické činnosti. Uleví od bolesti, únavy a stresu. Potěšením a radostí pro maséra je nejen bezprostřední, ale i dlouhodobá úleva klienta. Ráda se vám budu věnovat i jako masérka.'
            ),
            'certs' => "Spinning® instruktor\nMasér sportovní a rekondiční masáže (Dexter Academy)\nCvičitel předškolních dětí a rodičů a dětí III. třídy",
            'services' => "Relaxační masáže\nSportovní masáže\nRekondiční masáže",
            'quote' => 'Sport mám rád proto, že nezvykle chutná a nejde ničím nahradit podobně jako pivo.',
            'quote_author' => 'Ota Pavel',
        ],
        2888 => [ // Anna Zástěrová
            'focus' => 'Sjezd na divoké vodě · reprezentantka ČR',
            'athlete' => 1,
            'about' => $p(
                'Absolventka píseckého gymnázia, studentka Právnické fakulty UK. Závodí ve sjezdu na divoké vodě. Od 16 do 18 let byla členkou juniorské reprezentace ČR, od 17 let je členkou seniorské reprezentace.',
                'V 16 letech jako nováček v reprezentaci excelovala na juniorském mistrovství světa v Itálii, když ze všech tří startů na dravé dolomitské řece Noce vylovila 3 zlaté medaile a 3 tituly juniorské mistryně světa. V Písku byla tehdy vyhlášena nejlepším sportovcem roku a na předních místech ankety se od té doby objevuje trvale.',
                'Zejména v rámci zimní přípravy využívá nabídky Harmony: trénink v posilovně, lekce TRX a pilates přispívají ke zlepšení a udržení kondice. Všeobecnou vytrvalost rozvíjí na lekcích Spinning® a nordic walkingu. Samozřejmostí je regenerace ve wellness zóně.'
            ),
            'achievements' => "3× zlato ze 3 startů na juniorském mistrovství světa v Itálii (2005)\nMedailová umístění na ME a MS juniorů 2006 a 2007\n14. místo MS v Karlových Varech (2006) – debut v seniorské reprezentaci\n8. místo ve sprintu a 3. místo v závodě družstev, MS v Itálii (2008)\n9. místo ve sprintu a 3. místo v závodě družstev, ME v Itálii (2009)\n7. a 8. místo, ME v Srbsku (2011)\n10. místo ve sprintu a 3. místo v závodě družstev, MS v Německu (2011)\n12. a 13. místo, MS ve Francii (2012)\n7. místo ve sprintu, ME ve Slovinsku (2013)",
        ],
        2900 => [ // Dušan Michl
            'focus' => 'Spinning, TRX',
            'certs' => "Spinning® instruktor\nTRX instruktor",
        ],
        3033 => [ // David Belšan
            'focus' => 'Osobní trénink, SM systém, diagnostika pohybového aparátu',
            'personal' => 1,
            'about' => $p(
                'Sportu se věnuji již od dětství. Začínal jsem s fotbalem a florbalem, zaujalo mě také skalní lezení. Ze zdravotních důvodů jsem však musel tyto sporty přestat provozovat a přejít k jiným formám. Věnuji se Capoeiře. V souvislosti s tím mě začala zajímat strava a oslovuje mě také cvičení na posilovacích strojích a fitness obecně.',
                'Ve volném čase se věnuji hudbě, práci se dřevem, vikingské mytologii a posezení s přáteli.'
            ),
            'certs' => "Fitness instruktor a osobní trenér\nSM systém – stabilizace a mobilizace páteře\nTriggerPoint Performance Therapy – Foam Rolling\nPoradce pro doplňky stravy",
            'services' => "Konzultace\nOsobní tréninky\nJídelníčky\nDiagnostika pohybového aparátu",
            'prices' => "Konzultace (60 min) | 350\nOsobní trénink (60 min) | 350\nOsobní trénink – student (60 min) | 200\nDiagnostika pohybového aparátu | 250",
            'phone' => '774 456 442',
            'quote' => 'Myšlenka bez činu je zločin a čin bez myšlenky je šílenství.',
        ],
        3035 => [ // Vendula Novotná
            'focus' => 'Spinning, Jumping, Alpinning',
            'about' => $p(
                'Spinning® se věnuji od roku 2005, certifikaci JGSI jsem získala v roce 2006. Od té doby se s vámi setkávám jako instruktorka. Snažím se hodiny dělat stále něčím zajímavé, proto hodně času trávím přípravou hudby a videoprojekcí. Odměnou je mi vaše spokojenost a účast na mých hodinách. Občas se vídáme i na Spinning® akcích o víkendech nebo v sezoně na cyklovýletech.',
                'Pracuji jako speciální pedagog. V létě ráda jezdím na kole a v zimě lyžuji (sjezdovky i běžky). Učím se hrát tenis, občas si zahraji na kytaru a na housle a ráda cestuji.'
            ),
            'certs' => "Spinning® instruktor (JGSI, 2006)\nJumping instruktor\nAlpinning instruktor",
            'quote' => 'Pojeďme společně k jednomu cíli – dobrá kondice, pevné zdraví.',
        ],
        3125 => [ // Jana Bláhová
            'focus' => 'Celostní masáže, lymfodrenáž, reflexologie',
            'maser' => 1,
            'about' => $p(
                'Jako zdravotní sestru mě v rámci celoživotního vzdělávání vždy nejvíce lákala témata syndrom vyhoření, umění relaxace a psychosomatika. Mimo zdravotnictví to byly kurzy a semináře mozkově kompatibilního vzdělávání, především program Respektovat a být respektován.',
                'Praktické zkušenosti s bazální stimulací jsem uplatnila v písecké nemocnici. Získávání nových zkušeností v alternativních přístupech ke zdraví je pro mě stále velkou motivací.',
                'Celostní masáže jsem si zvolila proto, že v nich nacházím uplatnění všeho, co jsem se do této chvíle naučila, a ještě mnohem více. Mým přáním je nabídnout své zkušenosti i radost s tím spojenou každému, koho tato nabídka zaujme.'
            ),
            'certs' => "Institut aromaterapie (dvouleté studium: jemné masážní techniky, masáže dětí a kojenců, sportovní a rekondiční masáže, reflexologie, lymfodrenáž, holistické masáže)\nKvalifikační kurz Masér ve zdravotnictví\nTradiční čínská medicína (rok studia, Brno)\nDornova metoda a Breussova masáž\nINFINITY method (Rehabilitační ústav Brandýs nad Orlicí)\nManuální lymfodrenáž (akreditace MZ ČR)\nCvičitel jógy 2. třídy (akreditace MŠMT)\nInstitut bazální stimulace",
            'services' => "Celostní (holistické) masáže\nSportovní a rekondiční masáže\nReflexologie\nManuální lymfodrenáž\nBreussova masáž",
        ],
        3135 => [ // Anička Žáčková
            'focus' => 'Jumping',
            'about' => $p(
                'Ke sportu mě vedli rodiče již od malička, především k běhu na lyžích a cyklistice. 11 let jsem se věnovala mažoretkovému sportu a tanec je mým koníčkem dodnes. Protože jsem kolem sebe měla vždy tým skvělých holek, raději cvičím na skupinových lekcích.',
                'Studuji Fakultu financí a účetnictví na VŠE v Praze. Spoustu času prosedím nad učením a nejlepší odreagování je pro mě Jumping, který mi dodává energii. Díky kombinaci skákání a motivační hudby zapomenete na všechny starosti. Zároveň je to cvičení, které formuje postavu a zvyšuje fyzickou kondici. Těším se na naše společné hodiny!'
            ),
            'certs' => 'Jumping instruktor',
            'quote' => 'Každý den je nový začátek.',
        ],
        3443 => [ // Kateřina Sedláková
            'focus' => 'Pilates',
            'about' => $p(
                'Jmenuji se Katka Sedláková a můžeme se potkat při lekcích Pilates. K Pilates jsem se dostala v době, kdy jsem ze zdravotních důvodů musela omezit mnohé sportovní aktivity. Při návratu k pohybu jsem si na vlastním těle vyzkoušela, jak při přesném provedení rychle funguje. Baví mě jeho komplexní přístup k lidskému tělu.',
                'Při cvičení společně vracíme části těla do optimálních pozic a trénujeme svaly tak, aby byly zpevněné a štíhlé. Každý si může individuálně nastavit intenzitu podle aktuálního zdraví, kondice i nálady. I při relativně pomalejším rytmu dosáhne vaše tepová frekvence optimální aerobní zóny. Máte-li pocit, že vaše tělo při Pilates lenoší, je třeba individuální úprava některých cviků – neváhejte se ozvat.'
            ),
            'certs' => 'Instruktor Pilates',
        ],
        3573 => [ // Lenka Mikšíčková
            'focus' => 'IFBB Bikini Fitness PRO',
            'athlete' => 1,
            'about' => $p(
                'Do posilovny jsem se poprvé dostala na střední škole, kde jsem začala jako většina holek u kardia. Pochopila jsem, že tak to nikam nevede. Mít pevné tělo, ale zachovat si ženské tvary, nebo je spíš vybudovat – nabrat svaly byl můj nový cíl. Přešla jsem z pásu na železo a silové tréninky, na které teď nedám dopustit.',
                'Začala jsem řešit stravu a společně s dobře sestaveným tréninkem se tělo začalo měnit. Objevila jsem tak svůj životní styl. S přítelem jsme se pod vedením trenéra Fandy Stehlíka začali připravovat na závody. Závody nejsou můj cíl, ale tahle cesta mě prostě baví – příprava mi pomáhá překonávat své možnosti.'
            ),
        ],
        3577 => [ // Martin Mikšíček
            'focus' => "IFBB Men's Physique",
            'athlete' => 1,
            'about' => $p(
                'Fitko navštěvuji od 15 let, sportům se věnuji od dětství. K soutěžení mě navedla přítelkyně Lenka – neměl jsem nikdy touhu se ukazovat, ale řekl jsem si, proč to nezkusit. Výsledkem pravidelných tréninků a předzávodní diety byla skvělá forma a pár medailí.',
                'Mimo dřinu ve fitku rád vařím a moc rád jím. Skloubit práci, fitko, přípravu jídla podle dietního plánu, rybaření, bojové sporty, včelaření a cyklistiku je náročné, ale když máte motivaci posunout se dál, nepoznal jsem překážku, která by mě zastavila. Připravujeme se pod vedením trenéra Fandy Stehlíka.'
            ),
            'achievements' => "3. místo – Mistrovství Čech (2016)\n4. místo – Mistrovství ČR (2016)",
        ],
        4513 => [ // Bc. Iva Kroupová (sloučeno s 10605)
            'focus' => 'Osobní trénink, výživa, masáže a kineziotaping',
            'personal' => 1,
            'maser' => 1,
            'about' => $p(
                'Jmenuji se Iva a jsem průvodkyní pro ty, kteří chtějí formovat postavu a změnit svou životosprávu. Mým posláním je pomoci najít harmonii mezi zdravím a radostí. Ukazuji, že ani cesta k vysněné postavě není o přísné dietě. Zaměřuji se na klíčové body při změně životosprávy – fitness trenérství, výživu i masáže.',
                'Jsem aktivní, cílevědomý a veselý člověk s pozitivním přístupem. Od dětství jsem se věnovala mnoha sportům a kreativním činnostem – od aerobních tanců až po trojité vítězství na MČR a dvojité na ME s taneční skupinou Illknees. Dlouhodobě jsem se věnovala i bojovým sportům (judo, thajský box). Mou vášní jsou jízda na koních, motokros a sportovní kynologie.'
            ),
            'certs' => "Osobní trenér / fitness instruktor\nInstruktor kruhového tréninku (IFAT)\nInstruktor Tabaty, Total Body, Jumpingu a FitBoxu\nInstitut moderní výživy: Moderní výživa, Efektivní trénink\nVýživa: regenerace ve sportu, vytrvalostní sporty, těhotenství a kojení, sportující děti, suplementace\nRekondiční a sportovní masáže\nBaňkování v regeneraci\nTrigger points\nBreussova masáž",
            'services' => "Redukce tuku a budování svalové hmoty\nFormování postavy a zlepšení kondice\nAktivace core pro správné držení těla\nPoradenství při změně životosprávy\nFunkční kruhové i silové tréninky\nSportovní a rekondiční masáže, Breussova masáž, baňkování\nKineziotaping",
            'prices' => "Trénink – 1 osoba | 350\nTrénink – 2 osoby | 500\nTrénink – student | 300\nSportovní a rekondiční masáž, částečná 45 min (vč. trigger points) | 800\nBreussova masáž 50 min | 850\nBaňky v regeneraci vč. masáže 45 min | 950\nTejpování | 1 Kč/cm + 150 Kč",
            'phone' => '608 406 395',
            'quote' => 'Síla nepochází z fyzických schopností, ale z nezlomné vůle.',
        ],
        5065 => [ // Klárka Handrejchová (sloučeno s 9564)
            'focus' => 'Jumping, Pilates, Bodyform · sportovní masáže',
            'maser' => 1,
            'about' => $p(
                'Sport mě provází již od mala. Od pěti let jsem se věnovala sportovnímu aerobiku, ve kterém jsem s týmem získala titul mistra ČR v ATS (2015) a vicemistra ČR ve sportovních týmech (2018). Celkem jsem v soutěžích aerobiku získala 116 medailí.',
                'Jumping a Alpinning jsou hodiny nabité energií, a proto je mám nejraději. Doufám, že na vás přenesu jen pozitivní energii a že si hodiny společně užijeme!',
                'Jako sportovní masérka vám pomůžu zbavit se únavy po tréninku, zregenerovat svaly nebo se připravit na sportovní výkon. Sportovní masáž je určená pro zdravé osoby – není vhodná při onemocnění nebo oslabení srdce, lymfatického systému, sleziny, ledvin nebo močového měchýře.'
            ),
            'certs' => "Jumping instruktor\nProfesní kvalifikace sportovní masér\nBc. Tělesná výchova a sport – biologie (PedF UK)",
            'services' => "Sportovní masáž\nRekondiční masáž\nPohotovostní masáž",
            'prices' => "Masáž 30 min | 390\nMasáž 45 min | 590\nMasáž 60 min | 690",
            'phone' => '604 457 992',
            'quote' => 'Kam míří vaše pozornost, tam směřuje vaše energie a tam se objeví i výsledky.',
        ],
        6376 => [ // Eliška Grecman
            'focus' => 'Zdravá záda, Pilates · power jóga, tae-bo, kruhové tréninky',
            'about' => $p(
                'Jmenuji se Eliška. Od dětství jsem inklinovala k bojovým sportům – ve třinácti jsem začala s Taekwon-do ITF a dělala ho bezmála šest let, závodila jsem v přerážení desek i v boji. V roce 2002 jsem si udělala licenci na předcvičování Tae-bo a naprosto tomu propadla. Později jsem se začala věnovat kruhovým tréninkům, které mě baví pro jejich mnohostrannost a možnost cvičení pro všechny věkové kategorie.',
                'Na jógu jsem dřív pohlížela jako na něco nudného – dokud jsem nepotkala svoji mentorku Ditu Fuchsovou a její Power jógu. Po první hodině mě bolely svaly, o kterých jsem ani netušila. Pak jsem propadla i Bikram, Aero a Acro józe a několikrát ročně jezdím na jógové akce.',
                'Ve volném čase se věnuji svým koním, zahradničím, vařím a renovuji nábytek. Budu se těšit, že se spolu na nějaké hodině potkáme.'
            ),
            'certs' => "Power Yoga akademie\nTae-Bo (licence 2002)",
            'services' => "Lekce jógy\nKruhové tréninky\nTae-bo\nIndividuální lekce",
        ],
        6662 => [ // Lenka Skalová
            'focus' => 'Jumping',
            'about' => $p(
                'Pozitivní přístup ke sportu jsem si budovala už od dětství v tanečních kroužcích. V dospělosti jsem začala chodit na skupinové lekce a právě Jumping byla láska na první skok.',
                'Mám sedavé zaměstnání, které jde ruku v ruce s bolavými zády, proto je pro mě důležité posílení core (hlubokého stabilizačního systému) – a to je jedním z mnoha přínosů Jumpingu. Navíc je to skvělý způsob, jak vybít energii a zformovat postavu. Už se moc těším na naše společné hodiny!'
            ),
            'certs' => 'Jumping instruktor',
        ],
        7557 => [ // Edita Bendová
            'focus' => 'Problémové partie, Břicho a hýždě, Bosu',
            'about' => $p(
                'Vystudovala jsem Pedagogickou fakultu v Plzni, obor tělesná výchova a zeměpis. Několik let jsem působila jako cvičitelka ve fitness klubu Hanky Kynychové v Praze.',
                'V Harmony vedu lekce břišní pekáč (břicho a hýždě), problémové zóny – cvičení zaměřené na posílení problémových partií těla (břicho, hýždě, záda) – a Bosu.'
            ),
            'certs' => "PF Plzeň – tělesná výchova\nAerobic škola K. Bímanové (2005)\nKurz Pilates (2015)",
            'quote' => 'Když cvičíš, vidíš pozitiva ve všem.',
        ],
        8165 => [ // Kačka Králová
            'focus' => 'Silový trénink, fitness, cvičení po porodu',
            'personal' => 1,
            'about' => $p(
                'Jsem Kačka a pohyb je součástí mého života odmala. Od závodní atletiky přes gymnastiku až po silový trénink, který dnes tvoří základ mé práce. Pomůžu vám zesílit, zlepšit kondici i cítit se ve vlastním těle lépe. Tréninky stavím na míru vašim cílům a možnostem – pro sportovce, začátečníky i ty, kteří chtějí kompenzovat sedavé zaměstnání.',
                'Na skupinových lekcích vás čeká efektivní, pestrý trénink, který si přizpůsobíte podle sebe. Jako maminka vím, že návrat k pohybu po porodu není o odmakání hodin v posilovně, ale o každodenní praxi. Naučím vás vnímat své tělo a používat ho správně během celého dne.'
            ),
            'certs' => "Certifikovaný kurz instruktora fitness\nCvičení po porodu s garancí UNIPA\nFitness institut: trénink začátečníka, sestavování tréninku, silový trénink žen, výživa těhotných a maminek\nFitNut akademie (fitness a nutrice)\nFTVS UK: Core trénink a balanční pomůcky\nFSpS MU: Základy trupové stabilizace a opory končetin",
            'services' => "Osobní tréninky v posilovně a open gymu\nSkupinové lekce\nCvičení po porodu",
        ],
        8740 => [ // Pavla Křivancová
            'focus' => 'Zumba',
            'about' => $p(
                'Jsem Pája a zumbu jsem začala cvičit za kredity z tělocviku na vysoké škole. Hned po první lekci jsem věděla, že je to moje „krevní skupina“.',
                'Díky specifické hudbě a tanečním kombinacím je na lekci party atmosféra, která mě fakt baví. Zumbu bych nazvala takovým zamaskovaným cvičením: hýbeme se do rytmu, zaměstnáváme mozek tanečními kroky, a než si stačíme všimnout, už jsme se hezky zapotili.'
            ),
        ],
        9437 => [ // Martina Salátová
            'focus' => 'Osobní trénink, silový trénink žen, výživa',
            'personal' => 1,
            'about' => $p(
                'Mým hlavním cílem je, abyste našli v pohybu svou novou zálibu a z tréninků odcházeli s úsměvem na tváři.',
                'Nemám v lásce mluvení sama o sobě, proto jsem se zeptala klientů, co by o mně řekli oni: „Jsi inspirativní, dokážeš lidi nakazit pozitivním přístupem ke sportu, na každé cvičení s tebou se těším, protože se k nám chováš lidsky, vše probíhá v kamarádském duchu a vím, že cvičím pod perfektním dohledem.“',
                'Pokud na sobě chceš zapracovat, neváhej mě oslovit přímo v Harmony nebo přes telefon. Budu se těšit na tréninku.'
            ),
            'certs' => "Osobní trenér/trenérka ve fitness a fitness instruktor\nIMV – Dosáhni naturálního maxima (trénink, výživa a suplementace)\nFitness institut – Silový trénink žen",
            'services' => "Osobní tréninky\nSilový trénink\nPoradenství ve výživě",
            'quote' => 'Ráda podporuješ ostatní v jejich fyzickém progresu a baví tě zapojovat při tréninku nejen tělo, ale i hlavu!',
            'quote_author' => 'klientka o Martině',
        ],
        10201 => [ // Jakub Žlábek
            'focus' => 'Karate kata · reprezentant ČR',
            'athlete' => 1,
            'about' => $p(
                'Jsem písecký karatista a v Harmony mě potkáte především v posilovně nebo open gymu, kde se připravuji po fyzické stránce. Poprvé jsem do Harmony přišel v roce 2019 a od té doby tu trénuji sám nebo s trenérem Davidem Belšanem, který mi pomáhá s kondiční přípravou.',
                'Karate se věnuje od šesti let ve Sportovním klubu policie v Písku u trenéra Davida Krejči, později se zaměřil výhradně na kata. Jako člen státní reprezentace se účastní turnajů světové série Karate 1. Dlouhodobým cílem, vyhlášeným i v rámci Českého svazu karate, je účast na olympijských hrách 2032 v Brisbane.'
            ),
            'achievements' => "Bronz na mistrovství Evropy juniorů U18, Gruzie (2024) – první medaile ČR v mládežnických kata po devíti letech\n5. místo na mistrovství Evropy dorostu, Praha – jako nejmladší závodník\n7. místo na mistrovství Evropy, Larnaka (Kypr)\n2. místo Karate 1 Youth League, Mérida (Mexiko)\n5. místo ve světovém žebříčku U16 (podzim 2023)\nVítěz turnajů v Budapešti (2017), Berlíně, Zell am See, Basileji, Sofii a Bielsku-Białé",
        ],
        10207 => [ // Štěpán Kroupa Ski
            'focus' => 'Alpské lyžování · Skiklub Písek',
            'athlete' => 1,
            'about' => $p(
                'Když nejsem na svahu, připravuji se v Harmony v open gymu, kde mám dostatek prostoru a vybavení na silovou i fyzickou přípravu.'
            ),
            'achievements' => "2021 – závody FIS Slovinsko: 2. místo mezi dospělými (50,4 FIS bodů)\n2020 – mistr ČR v alpské kombinaci a 2. místo v Super-G (mladší junioři)\n2019 – závody RKZ v Koutech: 3× 1. místo (slalom, obří slalom, Super-G)\n2019 – MČR žáků: zlato v Super-G i ve vyřazovacím závodě\n2017 – MČR: 3× vítězství (SL, GS, VZ), celkový vítěz Českého poháru",
        ],
        11330 => [ // Štěpán Kroupa (BJJ)
            'focus' => 'Brazilské jiu-jitsu',
            'athlete' => 1,
            'about' => $p('Štěpán u nás cvičí, regeneruje a chodí na tréninky brazilského jiu-jitsu.'),
            'achievements' => "ADCC Czech National Championship – 1. místo nogi (23. 11. 2025)\nGrappling Rivals – 1. místo gi (18. 10. 2025)\nTatamy 18 kids – 1. místo gi (6. 12. 2025)\nTatamy 16 kids – 1. místo gi (20. 7. 2025)\nTatamy 17 kids – 2. místo gi (1. 11. 2025)\nGrind 10 – 2. místo (28. 6. 2025)\nGrind 9 a Grind 11 – 3. místo (2025)",
        ],
        11333 => [ // Jakub Oudes
            'focus' => 'Ice cross, triatlon · hokejový sudí',
            'athlete' => 1,
            'about' => $p(
                'Jakub patří mezi úzkou světovou špičku v extrémním zimním sportu Ice Cross – čtyři závodníci se najednou řítí po ledové dráze plné vln, ostrých zatáček a skoků rychlostí až 80 km/h. Českou republiku reprezentuje na závodech Světového poháru po celém světě.',
                'V Harmony ho potkáte hlavně v open gymu, kde se zaměřuje na silovou a kondiční přípravu. Nedílnou součástí jeho režimu je regenerace, zejména pravidelné saunování. Nově zařadil do letní přípravy i triatlon.'
            ),
            'achievements' => "Od sezony 2020/2021 stabilně v elitním světovém žebříčku TOP 32\nVíce než 32 startů ve Světovém poháru Ice Cross\nVítěz Austrian Championship Ice Cross (2018/2019)\nOlympijský triatlon Hamburg 2025 – 2:35:37",
        ],
        10607 => [ // Lucka Počtová
            'focus' => 'Skupinové lekce i osobní tréninky',
            'personal' => 1,
            'about' => $p(
                'V Harmony působím jako lektorka skupinových lekcí i osobní trenérka. Od mých lekcí a tréninků můžete očekávat pestrost, zábavu, propocené tričko a zaručeně budete odcházet se skvělou náladou.',
                'Pokud máš rád/a pohyb, chceš si zpevnit postavu nebo na sobě zkrátka zapracovat, navštiv mé lekce nebo mě kontaktuj přes recepci Harmony.'
            ),
            'certs' => "Instruktor fitness (Fitness institut)\nTrénink začátečníka (Fitness institut)\nInstruktor snowboardingu\nPedF – Tělesná výchova a sport (posilování a kondiční trénink, anatomie, fyziologie, regenerace ve sportu)",
            'services' => "Skupinové lekce\nOsobní tréninky",
            'instagram' => '@lucypoctova',
        ],
        10610 => [ // Míša Segečová
            'focus' => 'Jumping, Total Body',
            'personal' => 1,
            'about' => $p(
                'Pojď se mnou objevit zdravou závislost z pohybu. Vidíme se na lekcích Jumpingu a Total Body. Mé lekce jsou kombinací dynamické hudby, motivace a efektivního cvičení, které tě rozhýbe a zároveň posílí celé tělo.',
                'S Jumpingem si nejen zlepšíš kondici a spálíš kalorie, ale také si užiješ skvělou atmosféru a odreaguješ se od stresu. Kombinace hudby a pohybu na trampolíně ve mně vyvolává pocit štěstí. Přijď si se mnou užít radost na trampolíně!'
            ),
            'certs' => 'Jumping® instruktor',
            'quote' => 'Kde je vůle, tam je cesta.',
        ],
        10622 => [ // Jirka Hladík
            'focus' => 'Kickbox a box',
            'personal' => 1,
            'about' => $p(
                'Sportům, hlavně těm bojovým, se věnuji od dětství. Prošel jsem cestu od závodníka a reprezentanta až po trenéra. Jako bývalý zápasník kickboxu (K1) a thaiboxu jsem v 19 letech získal titul amatérského vicemistra světa WTKA v K1 a 3. místo na World Cupu WAKO v kategorii dospělých. Kvůli zdravotním problémům jsem musel aktivní kariéru ukončit.',
                'Svou vášeň jsem přenesl do trenérské práce. Na podzim 2024 jsem založil vlastní klub, kde trénuji zápasníky i úplné začátečníky. Neustále se vzdělávám v oblasti sportovní psychologie, anatomie a tréninkových metod. Se svěřenci pracuji komplexně – nejen na kondici a technice, ale i na psychické odolnosti a správné životosprávě.',
                'Pokud jsi nováček nebo chceš pilovat techniku, neváhej se mi ozvat.'
            ),
            'certs' => 'Trenér III. třídy České asociace kickboxu',
            'services' => "Skupinové tréninky kickboxu\nSoukromé tréninky kickboxu a boxu",
            'achievements' => "Amatérský vicemistr světa WTKA v K1\n3. místo World Cup WAKO (dospělí)",
        ],
        11511 => [ // Vojtěch Šanda
            'focus' => 'Kondiční příprava, síla, výživa',
            'personal' => 1,
            'about' => $p(
                'Jsem aktivní sportovec a trenér. Díky florbalové přípravě jsem si oblíbil silovou a kondiční přípravu v posilovně a absolvoval potřebné trenérské kurzy. Aktivně se věnuji i požárnímu sportu. Mojí největší motivací je zažehnout v tobě plamen, který nastartuje tvůj zápal do pohybu.',
                'Nemám jednu vyhraněnou cílovou skupinu, jsem tu pro všechny – pro ty, kdo v posilovně nikdy nebyli a bojí se začít, pro ty, kdo cvičí jen občas a chybí jim řád, i pro zkušené sportovce, kteří potřebují poladit techniku nebo zvednout výkon. S každým trénuju v klidu a podle jeho tempa, protože malé kroky dělají velké věci.'
            ),
            'certs' => "Osobní trenér kondiční přípravy individuálních sportů (Real Life Services, akreditace MŠMT)\nVýživový poradce (Real Life Services, akreditace MŠMT)",
            'services' => "Základy cvičení a správná technika\nRozvoj síly a růst svalové hmoty\nFunkční trénink a kondiční příprava\nPřekonání stagnace ve výkonu\nIndividuální úprava stravy a jídelníčky na míru",
            'quote' => 'Jedno malé rozhodnutí dokáže změnit všechno. Ozvi se a pojďme do toho šlápnout ještě dnes.',
        ],
        // Profily s placeholderem: jen vyčistit text a doplnit zaměření podle rozvrhu
        11626 => ['focus' => 'Barre', 'about' => ''],
        11627 => ['focus' => 'Total Body, Barre, Ranní ball pilates', 'about' => ''],
        11628 => ['focus' => 'Total Body', 'about' => ''],
        11629 => ['focus' => 'Total Body, Power Pilates', 'about' => ''],
        11630 => ['focus' => 'Jumping', 'about' => ''],
    ];
}

register_activation_hook(__FILE__, function () {
    if (!function_exists('harmony_trainer_fields')) {
        wp_die('Nejdřív aktualizujte plugin Harmony Core.');
    }
    $log = [];
    foreach (harmony_seed_trainers_data() as $id => $d) {
        $post = get_post($id);
        if (!$post || $post->post_type !== 'gym_trainer') {
            $log[] = "chybí $id";
            continue;
        }
        if (!get_post_meta($id, '_harmony_old_content', true)) {
            update_post_meta($id, '_harmony_old_content', $post->post_content);
        }
        if (array_key_exists('about', $d)) {
            wp_update_post(['ID' => $id, 'post_content' => $d['about'], 'post_excerpt' => '']);
        }
        foreach (harmony_trainer_fields() as $k => $def) {
            update_post_meta($id, '_harmony_' . $k, $d[$k] ?? '');
        }
        foreach (['personal', 'maser', 'athlete'] as $f) {
            update_post_meta($id, '_harmony_' . $f, empty($d[$f]) ? 0 : 1);
        }
    }

    // Duplicitní profily → koncept (obsah sloučen výše)
    foreach ([2833 => 3309, 9564 => 5065, 10605 => 4513] as $dup => $main) {
        if (get_post($dup)) {
            update_post_meta($dup, '_harmony_merged_into', $main);
            wp_update_post(['ID' => $dup, 'post_status' => 'draft']);
            $log[] = "profil $dup sloučen do $main";
        }
    }

    // Rozvrh: napojit lektory na profily
    $map = ['Eliška G.' => 6376, 'Jana D.' => 2740, 'Jitka D.' => 3309, 'Klárka H.' => 5065];
    $remap = [9564 => 5065, 2833 => 3309, 10605 => 4513];
    $rows = get_option('harmony_schedule', []);
    foreach ($rows as &$r) {
        if (!empty($r['trainer_name']) && isset($map[$r['trainer_name']])) {
            $r['trainer_id'] = $map[$r['trainer_name']];
            $r['trainer_name'] = '';
        }
        if (isset($remap[(int) ($r['trainer_id'] ?? 0)])) {
            $r['trainer_id'] = $remap[(int) $r['trainer_id']];
        }
    }
    update_option('harmony_schedule', $rows, false);
    $log[] = 'rozvrh napojen na profily';

    update_option('harmony_seed_trainers_log', $log, false);
    add_option('harmony_seed_trainers_deactivate', 1);
});

add_action('admin_init', function () {
    if (get_option('harmony_seed_trainers_deactivate')) {
        delete_option('harmony_seed_trainers_deactivate');
        deactivate_plugins(plugin_basename(__FILE__));
    }
});

add_action('admin_notices', function () {
    if ($log = get_option('harmony_seed_trainers_log')) {
        echo '<div class="notice notice-success"><p><strong>Profily převedeny:</strong> ' . esc_html(implode(' · ', $log)) . '</p></div>';
        delete_option('harmony_seed_trainers_log');
    }
});
