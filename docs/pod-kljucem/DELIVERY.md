# Pod ključem 0.1.0 — izveštaj test izdanja

Datum: 4. decembar 2026. Implementacija je u `plugins/pod-kljucem`, sa dopunom zajedničkog dodatka 3.1.4. Produkciona instalacija i javna aktivacija **nisu izvršene**. WordPress prijava sa Cloud okruženja vraća HTTP 201 sa Anti-Bot/CAPTCHA stranicom umesto WP forme. Zato su pripremljeni proverljivi ZIP-ovi; igra se pri instalaciji postavlja kao neaktivna.

## Implementirano

- Tri poznate porodice materijala; 7 dnevnih zagonetki i 3 vežbe sa originalnim proceduralnim predmetima, pričama, natpisima i artefaktima.
- Sedam tipova mehanizama, privatna diskretna pravila i BFS dokaz optimalnosti, uključujući povezane promene i alternativni redosled.
- Three.js prikaz svih strana, raycast izbor, ograničen zum/kamera, snap animacije, HTML/tastatura/touch, zvuk po izboru i WebGL fallback.
- Latinica, ćirilica i engleski; svetla/tamna tema, reduced motion, mobilni meni preko sadržaja i zaglavlje koje se smanjuje pri skrolu.
- Server-side početak, stanje, bodovanje, pomoć, Undo/Reset, odustajanje, ponoćni istek, vežba/arhiva/test, verzija stanja, transakcione potvrde i oporavak mreže.
- Postojeći gost/nalog, prenos rezultata pri prijavi, zasebna rang-lista kroz centralni sistem, zajednički histogram i lični rang/niz na rezultatu.
- Administracija: JSON unos/uvoz/izvoz, nove nepromenljive verzije, dupliranje, validacija, optimalno rešenje, raspored, privatni pregled, prijave i pregled broja partija.
- Politika/izvoz/brisanje podataka, periodično održavanje, SEO adapteri, server-renderovan opis, originalna OG slika 1200×630 i favicon.
- Jedan zajednički Code Snippets stiker, iz postojećeg komponenta u istoriji; nema kopije stikera u pojedinačnoj igri. Uvoz je neaktivan.

## Dorade inicijalnog predloga

Dokumentovane su u PLAN.md i README.md: dva slobodna poteza iznad optimalnog; tri jednokratna otkrivanja pomoći; vreme informativno, rangiranje u skladu sa portalom. Undo čuva poslednjih 128 stanja. Bez fizike, GLB uvoza, generatora i vizuelnog buildera u test izdanju. Validator veličina/granica ne zamenjuje ručni pregled fizičkog smisla mehanizama.

## Izvršene provere

- 34 čiste PHP provere pravila/bodovanja i 158 PHP/TypeScript paritetnih provera tranzicija, uključujući povezane mehanizme.
- 49 WordPress/REST provera: instalacija, očuvanje stranice/statusa, privatna pravila, blokiran potez, Undo/Reset/pomoć, ponavljanje zahteva, konflikt revizije, zaključan rezultat, vlasništvo, prenos gosta na nalog, istek dana, DST i centralna evidencija.
- Dva izolovana igrača: **2 početka,1 završetak,50%**, stabilno nakon ponavljanja; provereno stvarnim redovima centralne tabele.
- Stvarni paralelni HTTP zahtevi kroz više PHP procesa: isti requestId vraća 200/200 uz jedan potez; različiti zahtevi iste revizije daju 200/409 i samo jednu promenu.
- 56 browser tvrdnji u Chromium-u:320/390/768/1360 px, svetla/tamna tema, meni bez pomeranja sadržaja, Escape, jezici, WebGL, vežba, rezultat, pomoć, vraćanje, reset i prijava. U osam tih prikaza axe WCAG 2 A/AA i 2.1 AA nije prijavio nalaze. To nije potvrda potpune usaglašenosti.
- Svih 7 dnevnih i 3 vežbovne kutije rešene kroz stvarne HTML kontrole i 3D prikaz u administratorskom pregledu. Urednički unos/provera/izvoz izvršeni kroz pravi admin obrazac.
- Simuliran izgubljen odgovor posle serverskog upisa: isti requestId ponovljen, potez ostaje jedan. Povratak u vežbu učitava sačuvano stanje. Simulirano odsustvo WebGL-a zadržava tekstualne kontrole.
- Neaktivna javna stranica i API blokirani; pravi administratorski pregled radi. Direktan PHP seed ne vraća sadržaj; javni JSON sa rešenjem ne postoji.
- 153 zajedničke integracione provere,46 provera naloga/vlasništva/privatnosti/rangiranja i 63 postojeće Google Identity regresije prolaze.
- Prolaze PHP/JS sintaksa i postojeće frontend regresije; Vite/TypeScript build; ZIP integritet i kontrolne sume; Gitleaks skeniranje novog dodatka bez nalaza.

## Nije još potvrđeno

- Fizički Android/iPhone, slabiji GPU i stvarni mobilni uslovi mreže.
- Izvršavanje nove MySQL CI matrice na GitHub-u: lokalni WordPress koristi SQLite. MySQL tabele su deklarisane kao InnoDB; konkurentnost je lokalno stvarno proverena na SQLite-u.
- Produkciona instalacija, postojeći aktivni globalni snippet i ponašanje kroz hosting/CDN/WAF.
- Dnevna urednička zaliha za kontinualno izdavanje. Sedam kutija je početni sadržaj, a ne višemesečni fond.
- Prihvatljivost težine, bodovanja i trajanja treba proveriti sa stvarnim igračima pre javnog izdanja.

## Datoteke i zajedničke komponente

Novi izvorni dodatak i njegovo uputstvo: `plugins/pod-kljucem/`. Testovi: `tests/pod-kljucem/`. Plan/izveštaj: `docs/pod-kljucem/`. Globalni snippet: `tools/site-snippets/`.

Dopunjeni su `plugins.json`, `tools/build.py`, `tools/check.py`, workflow, glavni README/CHANGELOG i dokumentacija. Portal dobija samo kompatibilne hookove naloga, provereni administratorski test pristup i novu verziju. Postojeće radne izmene footera portala/Srbije sačuvane su; nisu uklonjene niti zamenjene.

Ponovo su iskorišćeni DI_Game_Hub, DI_Players, DI_Accounts, DI_Account_Rate/Lock, dnevne_igrice_record_round, DI_Daily_Scores, zajednički account popup, navigacija, pravila za sitemap i prethodni vizuelni komponent stikera.

## Paketi i instalacija

Instalirati najpre `dnevne-igrice-3.1.4.zip`, zatim `pod-kljucem-0.1.0.zip`. PHP/snippet JSON je zaseban globalni uvoz, jednom na nivou sajta; ne aktivirati ga ako već postoji odgovarajući globalni prikaz. Kontrolne sume su u SHA256SUMS. Izvori, zavisnosti i razvojne komande su u README.md dodatka.

Posle instalacije ući u **Pod ključem → 3D pregled**. Sačuvati neaktivan status. Pre javnog puštanja: privatna rezerva baze, pregled svih kutija i licenci, fizički uređaji, provera naloga/analitike na ciljnom hostingu, snippet, SEO/sitemap i izričito odobrenje vlasnika.

Na svežoj izdvojenoj WordPress bazi izvršena je instalacija upravo iz raspakovanih ZIP-ova: šema, jedna stranica, neaktivan status, 7+3 sadržaj, ponovna aktivacija i raspored održavanja prolaze. Produkcioni podaci nisu korišćeni.

Globalni stiker je dodatno proveren na pet položaja skrola: nema prekrivanja interaktivnih kontrola. ZIP-ovi koriste postojeću repo Gitleaks konfiguraciju, koja usko prepoznaje javnu SHA-256 sumu upstream Key.php kao metapodatak porekla.

Dodatno su provereni telefonski landscape prikazi 667×375 i 844×375: bez horizontalnog prelivanja, sa menijem unutar visine ekrana.
