# Pod ključem 0.3.0 — konstrukcije i mehanizmi

Datum: 7. decembar 2026. Lokalni WordPress 6.7.4 / PHP 8.4, izdvojena SQLite baza, Chromium 156. Produkcioni nalozi, rezultati i tajne nisu korišćeni u testovima. GitHub Actions dodatno proverava ceo skup WordPress regresija na MySQL-u 8 / PHP-u 8.3.

## Rezultati

| Oblast | Provera i nalaz |
|---|---|
| Sačuvani sadržaj | 83 PHP provere; svih 30 konfiguracija revizija 1–3 rešivo i validno po JSON šemi |
| Pravila PHP / TypeScript | 433 upoređena prelaza, 3 provere gestova i 3 negativne provere fizičkih veza |
| Mehanička ograničenja | 353 tvrdnje nad svih 335 dostižnih stanja deset novih konstrukcija; iz svakog nezavršenog stanja postoji put do otvaranja |
| Negativni slučajevi | Nezavisno pomeranje letve, prolazak kroz zid kanala, pomeranje brojčanika pod zahvatom ograde i nevažeće deklaracije odbijeni |
| WordPress / REST | 59 provera; prethodni snapshot, ponovljeni zahtevi, vlasništvo, alati, rezultat, prenos gostujućeg rezultata i centralna analitika |
| Deset konstrukcija | 125 tvrdnji u administratorskom pregledu; svih deset rešeno sa po 100 poena kroz stvarne pomoćne HTML kontrole i REST. Poseban direktan klik na 3D zupčanik istovremeno pomera letvu |
| Završna dorada | Ponovljena otvaranja sefa, knjige i valjkaste kutije posle dorade brojčanika, otvora između listova i naleganja poklopca; dodatnih 29 tvrdnji i dva otvaranja za unutrašnje zasune vrata |
| Mobilni prikaz i tema | 320/390/768/1360 px, svetla/tamna tema; pregledani srpska latinica, ćirilica i engleski; bez horizontalnog prelivanja |
| Pristupačnost | axe WCAG A/AA i 2.1 AA bez prijavljenih povreda na osam pregleda; čitljive pomoćne kontrole i natpisi gravura |
| Direktna interakcija | 17 tvrdnji: kamera i izbor alata ne pokreću partiju, prvi dodir je pokreće jednom, pogrešan alat/blokada ne dodaju potez; makaze, šrafciger i ruka završavaju vežbu; oblačić ostaje unutar mobilne scene |
| Tastatura / bez WebGL-a | Automatske pomoćne kontrole, četiri poteza isključivo tastaturom, rezultat 100; bez ponovljenog stvaranja neuspelog WebGL konteksta; lokalni izbor zvuka ostaje posle osvežavanja |
| Render budžet | Statična geometrija spojena po materijalu; 19–76 draw poziva za zatvorene konstrukcije u prvom kompletnom prolazu, posle završne dorade vrata najviše 79; sve ispod test granice 220. Ovo nije merenje FPS-a fizičkog telefona |
| Nadogradnja stvarnog ZIP-a | 0.2.0 → 0.3.0 na zasebnom WordPressu: započete partije revizija 1 i 2 zadržavaju snapshot i potez; stranica, neaktivan status i dnevni raspored sačuvani; deset novih revizija i idempotentna nadogradnja |
| Ostale regresije | PHP/JS sintaksa i 23 + 45 + 8 + 64 postojeće frontend tvrdnje; determinističko pakovanje i kontrolne sume u CI-u |

Scenariji su u `tests/pod-kljucem/{logic.php,engine.ts,mechanics.php,integration.php,ui.cjs,models.cjs,fallback.cjs}`. Browser testovi zahtevaju izdvojeno lokalno okruženje. `models.cjs` koristi privatni lokalni probni administratorski nalog; njegov JSON i kolačići nisu deo repozitorijuma. Snimci za pregled sadrže samo canvas, bez administratorskih podataka. Puni prolaz svih konstrukcija i naknadne ciljane vizuelne provere ne treba sabirati kao različite zagonetke.

## Istraživanje i originalnost

Pregledano je svih osam predloženih izvora, uključujući javne PDF nacrte, opise tolerancija i licence. Nacrti sa zabranom prerade, fotografije i STL/SCAD modeli nisu ugrađeni. Geometrija, rasporedi, teksture, zvuk i pravila su originalni; Three.js zadržava MIT obaveštenje. [Izvori i odluke po licenci](../pod-kljucem/SOURCES.md). [Opis konstrukcija i engine-a](../pod-kljucem/CRAFTSMANSHIP.md).

## Granice i produkcija

- Ovo su stilizovane proceduralne konstrukcije sa diskretnim stanjima. Nisu proizvodni CAD nacrti niti dokaz fizičkih tolerancija i svih kolizija. Ne postoji slobodna simulacija mase, trenja ili razbijanja.
- Testirani su Chromium i emulirane mobilne veličine/dodiri. Fizički iPhone/Android, Safari i Firefox nisu ponovo provereni za ovo izdanje. Zvuk je funkcionalno proveren kroz Web Audio i dugme, bez tvrdnje o slušnom kvalitetu na svim uređajima.
- Stari dnevni izbori ostaju na svojoj reviziji. Nova revizija se vidi u admin pregledu i pri narednom izboru; ne menja završene ili započete partije.
- Produkciona nadogradnja nije izvršena. HTTPS klijent sa proverom TLS-a dobija CAPTCHA (201) na prijavi, 404 javne stranice i `di_game_unavailable` za bootstrap; novi `workshop.css` nije dostupan. Chromium i posle odobrene dopune NSS store-a odbija sertifikat. Provera TLS-a nije isključivana i nije nastala produkciona sesija.
- GitHub Actions rezultat i SHA256SUMS pripadaju konkretnom commitu/tagu. Paket je test izdanje; lokalni test nije dokaz da je igra aktivirana na živom sajtu.
