# Úklid spamu na ostrém webu harmonypisek.cz – 10. 12. 2026

Napadení webu (pravděpodobně 2018–2020) vložilo do textů skryté odkazy (`color:inherit;text-decoration:inherit`) na farmaceutické weby.
Odkaz se vždy nahradil slovem, které tam podle kontextu původně bylo. Původní HTML odkazů je níže (záloha pro případ vrácení).

| ID | Kde | Původní odkaz | Náhrada |
|---|---|---|---|
| 4579 | článek Iontové nápoje | `<a href="http://no-cholesterol-info.com/" style="color:inherit;text-decoration:inherit;">buy ezetimibe online</a>` | „všechno, co ztrácíte.“ |
| 4528 | článek Kineziotaping | `<a href="https://stop-depression-meds.com/" style="color:inherit;text-decoration:inherit;">stop depression meds</a>` | „bolesti svalů a kloubů“ |
| 4497 | článek Detoxikace | `<a href="http://myfastweightloss.net/" style="color:inherit;text-decoration:inherit;">my fast weight loss</a>` | „abyste se pak“ |
| 4393 | článek Správný pitný režim | `<li><a href="https://no-anxiety-meds.net/" style="color:inherit;text-decoration:inherit;">no anxiety meds</a></li>` | odrážka odstraněna |
| 3577 | trenér Martin Mikšíček | `<a style="color: inherit; text-decoration: inherit;" href="https://adhd-drugs.net/">adhd drugs</a>` | „výživy“ |
| 2888 | trenérka Anna Zástěrová (2×) | `<a style="color: inherit; text-decoration: inherit;" href="http://ed-pills24.com/">ed-pills24.com</a>` | „sportovcem“ / „sportovce“ |
| 165 | lekce Solárium | `<a style="color: inherit; text-decoration: inherit;" href="https://menimpotency.com/">brand viagra</a>` | „zdravěji“ |
| 3226 | lekce Alpinning | `<a style="color: inherit; text-decoration: inherit;" href="https://stop-headaches-now.com/">Imitrex pill online</a>` | „kondice“ |
| 164 | lekce Masáže | `<a style="color: inherit; text-decoration: inherit;" href="https://your-cancer-medication.com/">buy capecitabine</a>` | „relaxaci“ |
| 2865 | lekce Pilates | `<a style="color: inherit; text-decoration: inherit;" href="https://no-premature-ejaculations.com/">dapoxetine 60 mg</a>` | „k relaxaci“ |

Kontrola: všechny externí odkazy v článcích, stránkách, lekcích a profilech trenérů (sitemapy Rank Math). Ostatní externí odkazy (CarTec, Google Forms, mapy) jsou legitimní.

Doporučení: změnit hesla administrátorů, aktualizovat WordPress a pluginy (WP 6.1.1, staré verze pluginů) – způsob napadení se nezjišťoval.
