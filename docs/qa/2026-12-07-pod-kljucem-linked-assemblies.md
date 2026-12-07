# Pod ključem 0.4.0 — provera povezanih sklopova

Datum: 7. decembar 2026. Izdvojeni WordPress 6.7.4 / PHP 8.4 / SQLite; Chromium 156. Nema produkcionih naloga, rezultata ili tajni u testovima. CI dodatno koristi MySQL 8 / PHP 8.3.

## Obim

Pregledani su svih sedam dnevnih konstrukcija i tri vežbe, uključujući redosled, oslonce, skrivena mesta i zatvoreno/otvoreno stanje. [Nalazi i rešenja po kutiji](../pod-kljucem/MECHANICAL-AUDIT.md).

Izvršene čiste provere: 103 PHP tvrdnje za svih 40 konfiguracija revizija 1–4; 547 PHP/TypeScript prelaza uz provere gestova i fizičkih veza; obilazak dostupnih stanja revizija 3 i 4 bez zaglavljivanja; postojeće frontend regresije; TypeScript/Vite build. Geometrijski testovi prolaze kroz stvarne modele i međupoložaje, a ne samo kroz deklaracije JSON-a. Proveravaju konkretne kontakte, dužine i položaje, uz zasebne testove starih konfiguracija. Granice stvarnih modela proverene su i kroz projekciju kamere u širokom i uskom kadru, za svih deset zatvorenih i otvorenih sklopova.

Posebne regresije proveravaju da odbijen potez ne prekida legalnu animaciju i ne odvaja letvu od zupčanika, da promena scene zaustavlja staru animaciju i da gravura na pokretnom delu ne preuzima njegovu komandu. Provereni su i ostajanje klina u profilu brega i izlazak vrha zarobljenog šrafa iz njegovog prihvata tek posle poslednjeg koraka.

Provere u pregledaču koriste lokalni namenski administratorski nalog i novi test scope; svaki rezultat iz tog pregleda ostaje van zvanične rang-liste. Snimci sadrže samo scenu predmeta. Prikaz kroz pomoćne HTML kontrole i stvarni 3D pointer potezi beleže se odvojeno. Konačni rezultati browser i ZIP provera navedeni su uz izdanje i PR.

## Očuvanje podataka

Nova revizija 4 i identifikator vizuelnog profila ne menjaju šemu partija, bodovanje ili identitet naloga. Uslovi zaklonjenih komandi ostaju na serveru. Stare revizije i snapshot-i imaju svoj prethodni prikaz. Nadogradnja ne uključuje igru javno, ne zamenjuje raspored za već zaključan datum i ne prepisuje ručno uređene konfiguracije.

## Granice

- Trenutna provera javne produkcione stranice i bootstrap-a, uključujući zahtev bez keširanja, i dalje daje 404 / `di_game_unavailable` sa ovog pristupa. Prijava vraća CAPTCHA. To nije tvrdnja da administratorski pregled ili igra sa korisnikovog uređaja ne radi. Živa instalacija nije izmenjena ovim radom.
- Testirani su Chromium i emulirani mobilni prikazi. Fizički Android/iPhone, Safari i Firefox nisu ponovo provereni ovim izdanjem.
- Nema simulacije mase, trenja, slobodnog lomljenja ili automatskog dokaza svih kolizija. Geometrijski testovi potvrđuju navedene veze i kontakte u modelima; nisu potvrda proizvodnih tolerancija fizičkog prototipa.
- Privatni test nalog, kolačići, baze i lokalni izvodi nisu deo Git-a ili ZIP-a.
