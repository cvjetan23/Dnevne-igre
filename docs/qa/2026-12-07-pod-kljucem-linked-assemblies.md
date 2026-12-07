# Pod ključem 0.4.0 — provera povezanih sklopova

Datum: 7. decembar 2026. Izdvojeni WordPress 6.7.4 / PHP 8.4 / SQLite; Chromium 156. Nema produkcionih naloga, rezultata ili tajni u testovima. CI dodatno koristi MySQL 8 / PHP 8.3.

## Obim

Pregledani su svih sedam dnevnih konstrukcija i tri vežbe, uključujući redosled, oslonce, skrivena mesta i zatvoreno/otvoreno stanje. [Nalazi i rešenja po kutiji](../pod-kljucem/MECHANICAL-AUDIT.md).

Izvršene čiste provere: 103 PHP tvrdnje za svih 40 konfiguracija revizija 1–4; 547 PHP/TypeScript prelaza uz provere gestova i fizičkih veza; obilazak dostupnih stanja revizija 3 i 4 bez zaglavljivanja; postojeće frontend regresije; TypeScript/Vite build. Geometrijski testovi prolaze kroz stvarne modele i međupoložaje, a ne samo kroz deklaracije JSON-a. Proveravaju konkretne kontakte, dužine i položaje, uz zasebne testove starih konfiguracija. Granice stvarnih modela proverene su i kroz projekciju kamere u širokom i uskom kadru, za svih deset zatvorenih i otvorenih sklopova.

Posebne regresije proveravaju da odbijen potez ne prekida legalnu animaciju i ne odvaja letvu od zupčanika, da promena scene zaustavlja staru animaciju i da gravura na pokretnom delu ne preuzima njegovu komandu. Provereni su i ostajanje klina u profilu brega i izlazak vrha zarobljenog šrafa iz njegovog prihvata tek posle poslednjeg koraka.

Provere u pregledaču koriste lokalni namenski administratorski nalog i novi test scope; svaki rezultat iz tog pregleda ostaje van zvanične rang-liste. Snimci sadrže samo scenu predmeta. Prikaz kroz pomoćne HTML kontrole i stvarni 3D pointer potezi beleže se odvojeno. Konačni rezultati browser i ZIP provera navedeni su uz izdanje i PR.

## Završni lokalni rezultati

- Svih deset konstrukcija rešeno je u stvarnom WordPress administratorskom pregledu, sa snimcima početnog, međukoraka i završnog stanja. Direktni 3D klikovi posebno proveravaju zupčanik, osigurač i kopču knjige i klin za čekić. Pregled sadrži 62 snimka.
- Prošle su 83 UX/UI provere: širine 320, 390, 768 i 1360 px, obe teme, tri jezika, meni bez pomeranja sadržaja, pogrešan alat bez kazne, stvarni rez makazama, okretanje šrafcigerom i završno otvaranje. Axe nije prijavio WCAG 2 A/AA ili 2.1 AA povrede u pregledanim stanjima. Chromium koristi softverski GPU; čekanje učitavanja je ujednačeno sa ostalim 3D testovima na 60 sekundi.
- Prošao je zaseban test bez WebGL-a: automatske pomoćne kontrole, četiri poteza preko tastature, rezultat, bez ponavljanja neuspelog kreiranja konteksta, prelivanja ili JS grešaka; podešavanje zvuka ostaje posle ponovnog učitavanja.
- Instalacioni ZIP ima 76 fajlova, svi upoređeni sa izvornim sadržajem. U posebnoj WordPress instalaciji nadogradnja 0.3.0 → 0.4.0 čuva snapshot-e revizija 1, 2 i 3, njihove poteze i prikaz, ID stranice, status i zaključani datum. Svih deset uvezenih konfiguracija revizije 4 tačno odgovara finalnim seed fajlovima; ponovljena nadogradnja je idempotentna.

## Očuvanje podataka

Nova revizija 4 i identifikator vizuelnog profila ne menjaju šemu partija, bodovanje ili identitet naloga. Uslovi zaklonjenih komandi ostaju na serveru. Stare revizije i snapshot-i imaju svoj prethodni prikaz. Nadogradnja ne uključuje igru javno, ne zamenjuje raspored za već zaključan datum i ne prepisuje ručno uređene konfiguracije.

## Granice

- Početna provera produkcije sa ovog pristupa davala je 404 / `di_game_unavailable`, a prijava CAPTCHA. Tokom završne provere pristup administraciji je ponovo proradio; potvrđena je instalirana verzija 0.3.0 i sačuvana kopija izvršnih fajlova pre nadogradnje. Ishod postavljanja i završne provere na sajtu naveden je uz izdanje. Dostupnost administratorskog pregleda i javni status igre proveravaju se zasebno.
- Testirani su Chromium i emulirani mobilni prikazi. Fizički Android/iPhone, Safari i Firefox nisu ponovo provereni ovim izdanjem.
- Nema simulacije mase, trenja, slobodnog lomljenja ili automatskog dokaza svih kolizija. Geometrijski testovi potvrđuju navedene veze i kontakte u modelima; nisu potvrda proizvodnih tolerancija fizičkog prototipa.
- Privatni test nalog, kolačići, baze i lokalni izvodi nisu deo Git-a ili ZIP-a.
