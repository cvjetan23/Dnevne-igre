# Pod ključem 0.2.0 — provera radionice

Datum: 4. decembar 2026. Lokalni WordPress 6.7.4 / PHP 8.4, izdvojena SQLite baza, Chromium 156. Produkcioni podaci nisu korišćeni u testovima.

## Provereno

| Provera | Rezultat |
|---|---|
| PHP validator / BFS | 63 provere; svih 20 sačuvanih početnih revizija rešivo |
| PHP / TypeScript | 319 provera istih prelaza + 3 provere smera sledećeg položaja |
| WordPress / REST | 59 provera; blokirani i nepoznati alati, očuvanje celog stanja, validan alat, ponavljanje potvrde, stari snapshot, rezultat i centralna analitika |
| Stvarni interfejs | 261 tvrdnja u Chromiumu; 320/390/768/1360 px, obe teme, latinica/ćirilica/engleski |
| Pristupačnost | axe WCAG A/AA i 2.1 AA bez prijavljenih povreda na osam pregleda; pomoćne kontrole i vidljiv fokus |
| Direktni potezi | Makaze seku vezicu, šrafciger se koristi dodirom i povlačenjem, ruka otvara poklopac; potvrđen završetak sa 100 poena |
| Pregled predmeta | Učitavanje, promena alata i kamera ne započinju partiju; prvi dodir mehanizma započinje jednu partiju; blokiran poklopac ne dodaje potez |
| Gestovi | Povlačenje pozadine okreće kameru; dva dodira ne pretvaraju se u potez; komentar ostaje unutar mobilne scene |
| Urednički pregled | Svih 10 najnovijih zagonetki verzije 2 rešeno kroz pravi administratorski pregled i pomoćne HTML kontrole, po 100 poena |
| Bez WebGL-a | Kontrole se same otvaraju; pregled ne počinje partiju; sva četiri potrebna poteza vežbe mogu se završiti bez canvas prikaza; nema ponovljenog kreiranja neuspelog konteksta ili prelivanja |
| Nadogradnja ZIP-a | Raspakovan stvarni paket 0.2.0 preko izdvojene instalacije 0.1.0: započeta partija ostaje na reviziji 1 sa prethodnim potezom, snapshot/page/status očuvani; svih 10 novih revizija dostupno; ponovno ažuriranje idempotentno |
| Ostale regresije | PHP/JS sintaksa, 23 + 45 + 8 + 64 postojeće frontend tvrdnje; determinističko pakovanje i pregled sadržaja ZIP-a |

Browser scenariji su `tests/pod-kljucem/ui.cjs` i `fallback.cjs`. Administratorski deo zahteva nov lokalni probni nalog i privatni JSON; ne koristi se produkcioni nalog. Testovi na SQLite-u dopunjuju CI na MySQL-u; nisu zamena za dokaz transakcione ispravnosti na svakom hostingu.

## Granice

- Testirana je emulirana mobilna veličina i Chromiumov dodir preko CDP-a. Fizički iPhone/Android, Safari i Firefox nisu ponovo provereni ovim izdanjem.
- Kutije i alati koriste proceduralnu 3D geometriju i diskretna pravila, bez simulacije fizike i slobodnog uništavanja predmeta.
- Zadržan je stari dnevni raspored. Ako je već izabrana revizija 1, ona ostaje za taj datum; nove konfiguracije odmah se vide u administratorskom pregledu i vežbama, a koriste se pri sledećem izboru rasporeda.
- Na živom sajtu običan HTTPS klijent sa uključenom proverom sertifikata dobija CAPTCHA (HTTP 201) na `/wp-login.php`, 404 javne stranice i `di_game_unavailable` za bootstrap. Novi `workshop.css` još nije tamo dostupan. Nije nastala produkciona sesija i 0.2.0 nije postavljena.
- Odobreni sertifikat dodat je u postojeći NSS store, ali Chromium i dalje odbija HTTPS lanac. Automatski pregled nije odobrio dodatno kreiranje novog trajnog NSS store-a; to nije zaobiđeno. TLS provera nije isključivana.

GitHub Actions status i objavljene kontrolne sume merodavni su uz konkretan PR/tag. Lokalni test nije dokaz produkcione instalacije ili javne dostupnosti igre.
