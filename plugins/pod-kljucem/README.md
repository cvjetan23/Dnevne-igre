# Pod ključem · 0.7.0

Dnevna 3D mehanička zagonetka za Dnevne igre sa 13 originalnih kutija i tri stalne vežbe. Podržava srpsku latinicu, ćirilicu i engleski, svetlu i tamnu temu, miš, dodir i tastaturu.

**Test izdanje. Aktivacija dodatka ostavlja igru neaktivnom.** Potreban je zajednički dodatak **Dnevne igre 3.1.4+**. Ne aktivirati igru javno bez uredničkog pregleda i izričitog odobrenja vlasnika.

## Instalacija i pregled

1. Na izdvojenoj WordPress instalaciji instaliraj zajednički ZIP 3.1.4, zatim `pod-kljucem-0.7.0.zip`.
2. Aktiviraj oba dodatka. Stranica `/pod-kljucem/` nastaje jednom; status igre ostaje **Neaktivna**.
3. U admin meniju **Pod ključem** otvori **3D pregled** odabrane zagonetke. Taj pristup zahteva prijavljenog administratora; partija ima test scope i ne ulazi u javne rezultate.
4. Alternativno u **Naše igre** izaberi **U testiranju**. Tada direktnu stranicu i API može koristiti administrator, dok gost dobija 404.
5. Prođi svih 13 kutija i 3 vežbe na telefonu i računaru. Tek posle pregleda i odobrenja status može postati **Aktivna**.

Deaktivacija čuva tabele, raspored i partije, a svoju stranicu privremeno postavlja kao nacrt. Reaktivacija je vraća. Postojeća tuđa stranica sa istim slugom nikada se ne prepisuje. Ažuriranje ne briše status ni objavljene verzije. Pre migracije praviti privatnu rezervu baze; stari ZIP ne vraća šemu baze.

## Struktura

- `pod-kljucem.php`: životni ciklus, registracija, dostupnost, nalog i zajednička navigacija.
- `includes/engine.php`: čista diskretna logika, validator, BFS i bodovanje.
- `includes/store.php`: migracije, potpisani gost, partije, CAS/transakcije/potvrde zahteva, trajni sync flagovi i održavanje.
- `includes/api.php`: same-origin REST, vlasništvo, dnevni/test/vežbovni/arhivski režim i prijave.
- `includes/content.php`, `admin.php`: nepromenljive verzije, raspored, JSON uvoz/izvoz i pregled.
- `includes/privacy.php`, `seo.php`: izvoz/brisanje, dodatak politici, postojeći SEO sistemi i originalna OG slika.
- `data/*.php`: početne **JSON** konfiguracije u PHP omotaču; direktan HTTP pristup ne otkriva sadržaj. Ne menjati ih u javno dostupne `.json` fajlove.
- `schema.json`: dokumentovana JSON šema 1; dodatni semantički uslovi i BFS sprovode se u PHP validatoru.
- `src/`: TypeScript interfejs, lokalizacija, Three.js prikaz i paritetna implementacija pravila za testove.
- `assets/dist/`: izgrađeni lokalni ES moduli; Three.js se učitava za pregled predmeta; sam pregled ne započinje partiju. Nema CDN-a.

## Konstrukcije i fizički povezani mehanizmi

Sve kutije i vežbe imaju kućišta sa diskretnim početnim tragovima. Profil `enclosure: concealed` uvodi obloge, vođene proreze i uvučene hvatove u 15 novih revizija. Signalna škrinja ima osigurač poklopca duž hoda klizača. Geometrov instrument zadržava položaj klinova i bajoneta tokom izvlačenja. Reset u povezanim sklopovima vraća potvrđene položaje u nizu, pa poklopac, zasuni i delovi prenosa imaju zasebne hodove.

Kolosečni blok u reviziji 2 dobija orahovo kućište. Intarzirana letvica otkriva pločicu koja povlači zaklopku sa staze. Fioka ima udubljen hvat uz ivicu kućišta. Revizija 2 dostupna je kroz **3D pregled** i za novo zakazivanje.

Kolosečni blok, Merna stega i Filmski magazin dodaju pokretni most sa zarobljenim žetonom, čeljust vođenu vretenom i breg sa ravnim početkom i rampom. Sve tri kutije koriste postojeći red animacija i fizički povratni hod. [Novi sklopovi i provere](../../docs/pod-kljucem/WORKBENCH-RECIPES.md#kolosečni-blok-merna-stega-i-filmski-magazin)

Slovoslagačeva kaseta, Signalna škrinja i Geometrov instrument koriste profil `workbench-v1`. Dodati su zglobovi i vođice sa deljenim merama za model i proveru zazora. Red animacije završava jedan hod pre sledećeg, a za reset server vraća legalan niz zatvaranja. [Mehanizmi i postupak za sledeću kutiju](../../docs/pod-kljucem/WORKBENCH-RECIPES.md).

Revizija 4 povezuje delove u konkretne sklopove: fiksne šine i čaure, zaporne jezičke, bregove, sajlu i kotur, ogradu sefa i krutu spojnicu, profilisane proreze blende i teleskopske nosače. Svaka kutija i svaka vežba imaju pregled razloga za pojedinačne pokrete i dorade povratnih hodova. [Mehanički pregled po predmetu](../../docs/pod-kljucem/MECHANICAL-AUDIT.md).

Delovi ispod maske ili ploče fizički postoje od početka, a njihove akcije su uslovljene na serveru. Artefakt ostaje u ležištu i otvaranje ga otkriva. Nova revizija ne menja započete partije revizija 1–3, postojeći dnevni raspored ili rezultate. Profil `linked-v1` opisuje ove konkretne konstrukcije; drugačiji raspored zahteva usklađivanje modela i novu reviziju.

Revizija 3 donosi deset originalnih konstrukcija: lastine spojeve, komodu, astrolab sa zupčastom letvom i blendom, otvoreni lavirint, metalni sef, šestougaoni relikvijar, ukrštene fioke, knjigu, radionički kovčežić i valjak sa obručima. `interlocks` proverava međusobni zahvat delova, a `channels` dozvoljene položaje kočije/fioka. Provera svih dostupnih stanja otkriva blokirane položaje iz kojih nema rešenja.

Detalji: [konstrukcije i održavanje](../../docs/pod-kljucem/CRAFTSMANSHIP.md), [izvori/licence](../../docs/pod-kljucem/SOURCES.md). Ovo su originalni proceduralni digitalni modeli, a ne proizvodni CAD nacrti. Revizije 1 i 2 i njihove započete partije ostaju sačuvane.

Prikaz koristi sopstvene teksture, gravure, refleksije, senke, stvarne zatvarače i unutrašnja ležišta. Statična geometrija se spaja po materijalu. Dodir gravure ima komentar i tekstualni ekvivalent u odeljku o predmetu. Zvuk je sintetizovan lokalno, opcion i podrazumevano isključen; izbor se pamti samo na uređaju.

## Direktno istraživanje

Alati su sa strane, odnosno iznad predmeta na telefonu. Prevlačenje tela/pozadine okreće kutiju; tap ili prevlačenje mehanizma izvodi jedan potez izabranim alatom. Za povratak koristi suprotan smer ili Shift + klik na računaru. Pogrešan alat i blokiran deo daju kratak oblačić bez kazne. Podaci o priči, pravila, vežbe i numeričke kontrole su sklopljeni. Bez WebGL-a pomoćne kontrole se otvaraju automatski.

Verzija 2 početnih konfiguracija je dodala šrafove, vezice i klinove. Stare verzije, raspored i započete partije ostaju sačuvani; stari delovi bez `tool` koriste ruku. Administratorski pregled prikazuje izabranu najnoviju konfiguraciju. Nadogradnja sadržaja je idempotentna i ne uključuje igru javno.

## Dodavanje nove zagonetke

1. U **Pod ključem** klikni **Nova verzija / dupliraj** ili nalepi izvezeni JSON.
2. Za novu kutiju promeni `id`, naziv, priču, natpis, artefakt i raspored delova. Za izmenu postojeće povećaj `version`.
3. Definiši mehanizme: `id`, `type`, lokalizovani `label`, `position`, `size`, `initial`, `max`, `actions`; po potrebi `reveal`, `appearance` i `tool`. Izgled `screw` koristi šrafciger, `cord` makaze, `peg` čekić; ostali delovi ruku. `tool` na delu ili akciji može izričito promeniti zahtev; akcija ima prednost.
4. Akcija ima `id`, `from`, `to`, opcioni `requires` i `effects`. Uslovi su jednakosti svih navedenih stanja. `effects` menja povezane delove u istom potezu. Opcioni `interlocks` i `channels` ograničavaju ceo naredni položaj; `visual.motion` prikazuje tu istu mehaniku. Ista kombinacija from/to po delu mora biti jednoznačna.
5. `win` navodi uslove pobede. `hint` je prvi tekstualni trag; drugi se izvodi iz sledećeg rešivog mehanizma, treći iz jedne konkretne sledeće akcije.
6. Navedi autora, licencu, izvore i datum provere. Potvrdi ručni pregled. **Proveri rešivost i sačuvaj** odbija neispravan/neproveren sadržaj. BFS dokazuje najkraći put do 50000 stanja; prekoračenje ograničenja nije dokaz optimalnosti i sprečava snimanje.
7. Otvori 3Dpregled, proveri obe teme, sve strane, vidljivost delova, natpise i fizički smisao zavisnosti. Validator geometrije proverava veličine/granice; ne zamenjuje uredničku proveru kolizija.
8. Zakaži budući datum. Današnji izbor je zaključan čim neko započne zvaničnu ili današnju test partiju.

Izvoz sadrži samo konfiguraciju. Ne izvozi korisnike, tokene, rezultate ili prijave. Postojeća id/verzija nikada se ne prepisuje; započeta partija čuva ceo privatni snapshot. Za novi tip mehanizma treba dopuniti renderer, oba pravila, šemu i testove. Nasumičan GLB/JavaScript/URL se ne izvršava iz konfiguracije.

## Pravila i rezultat

Jedna zvanična dnevna partija po identitetu; novi dan po `Europe/Belgrade`, uključujući DST. Učitavanje nije početak: prvi dodir/povlačenje mehanizma potvrđuje početak na serveru. Opcioni **Započni igru** je rezervna kontrola. Kamera/zoom i blokirani potezi su besplatni. Prijava je opciona. Gost koji se prijavi zadržava postojeći identitet partije, a rezultat se odmah prenosi na zajednički nalog.

`max(10,100 − 2×max(0,moves−optimal−2) − hintPenalty − 5×resets)`

Kazne za 0/1/2/3 otkrivena nagoveštaja su 0/5/15/30. Dva poteza preko optimalnog su prostor za istraživanje. Undo je novi potez. Reset dodaje samo zasebnu kaznu i čuva brojače. Čuva se poslednjih 128 stanja za Undo. Tri nivoa pomoći se otkrivaju jednom; njihov tekst se posle ponovo čita besplatno. Odustajanje potvrđuje 0 poena. Nezavršene dnevne partije se zaključavaju u ponoć; arhiva je odvojena. Zvaničan završetak se ne resetuje. Vežba, arhiva i test mogu se resetovati i nakon završetka.

Vreme je približna statistika zasnovana na serverskim intervalima do 40 sekundi i heartbeat-u pri vidljivoj/aktivnoj stranici. Ne utiče na poene ni plasman. Zajednička rang-lista koristi poene i deli jednaka mesta. Niz na završnom ekranu je **zajednički niz naloga**, prema postojećem portalu, a ne novi paralelni sistem.

## API i pouzdanost

Namespace `pod-kljucem/v 1`:

| Putanja | Metod | Namena |
|---|---|---|
| `/bootstrap` | GET | današnji opis i read-only scena bez rešenja, sopstveni potvrđeni rezultat, vežbe/arhiva, lični rang i agregati |
| `/start` | POST | mode=daily/practice/archive/test; serverski izbor ili autorizovan test |
| `/state?id=…` | GET | samo vlasnik partije |
| `/action` | POST | id, requestId, revision, command; za move još part, target i tool (hand/screwdriver/scissors/hammer) |
| `/report` | POST | id, category, description; dijagnostiku dodaje server |

Sve rute imaju server-side status/dozvole. Zahtevi koriste `X-PK-Token`, vezan za potpisani HttpOnly gostujući kolačić ili WP sesiju. Prijavljeni šalju i `X-WP-Nonce`. POST zahteva isti Origin i JSON. Privatni odgovori su no-store. `X-PK-Preview:1` radi samo uz pravi administratorski nalog i njegov nonce; nije javna prečica.

Svaka promena koristi očekivanu reviziju. CAS promena stanja i jedinstvena potvrda requestId upisuju se u jednoj transakciji. Ponavljanje vraća prethodni rezultat; ista oznaka sa drugim zahtevom se odbija. Dva taba dobijaju konflikt umesto dvostrukog poteza. Ne šalju se proizvoljne transformacije, skor ni trajanje. Neuspešna mreža zaustavlja logičke poteze; ponovno povezivanje ponavlja isti zahtev. Osvežavanje dnevne stranice vraća potvrđeno stanje.

Koristiti transakcione tabele (InnoDB na MySQL-u). Centralna analitika ima proverenu idempotentnost. U redu ostaju `started_synced`/`finished_synced` flagovi, pa prekid između čuvanja i centralnog poziva može bezbedno da se popravi sledećim čitanjem ili satnim održavanjem. Datum i roundId dolaze iz sačuvane partije. Test/praksa/arhiva se ne šalju. Odustajanje ne predstavlja uspešno otključavanje u stopi završavanja.

## Build i provere

```sh
npm --prefix plugins/pod-kljucem ci --ignore-scripts
npm --prefix plugins/pod-kljucem run build
npm --prefix plugins/pod-kljucem test
php tests/pod-kljucem/logic.php
php tests/pod-kljucem/mechanics.php
WP_ROOT=/putanja/do/izdvojenog-wordpressa php tests/pod-kljucem/integration.php
python3 tools/build.py pod-kljucem dnevne-igrice
```

`PHP_BIN` bira PHP za test pariteta. Node 22+, PHP 8.0+, WP 6.4+. `node_modules` se ne pakuje. U CI-u je dodat build i test prelaza PHP/TypeScript. `PLAYWRIGHT_MODULE=/putanja/playwright-core AXE_PATH=/putanja/axe.min.js node tests/pod-kljucem/ui.cjs` očekuje izdvojeni aktivni lokalni sajt na 127.0.0.1:8788. Za pregled svih 16 konfiguracija dodaj `PK_ADMIN_JSON` sa privatnim lokalnim nalogom i `PK_VECTORS` sa izlazom `logic.php --vectors`. `PK_ARTIFACTS` bira folder za snimke. Za proveru bez WebGL-a pokreni `node tests/pod-kljucem/fallback.cjs` uz isti `PLAYWRIGHT_MODULE`. Integracioni testovi koriste izdvojenu lokalnu bazu.

## Privatnost i licence

Neophodni gostujući kolačić 31 dan; tema/jezik/zvuk u localStorage. Gostujuće partije, vežbe, testovi i prijave brišu se nakon 90 dana bez ažuriranja; zvanična lična istorija ostaje do brisanja. WP izvoz i brisanje uključuju partije. Centralna agregatna evidencija ima sopstveni rok 90 dana. Aktivna politika dobija dodatni odeljak i WP predlog teksta. Za tačne rokove videti kod održavanja i politiku.

Kod/sadržaj: GPL-2.0-or-later prema repozitorijumu. Three.js MIT obaveštenje je u `assets/LICENSE-three.txt`. Kutije, SVG znak, OG i priče su originalni proceduralni sadržaj; priče su fikcija. Autorska ikonica je postojeći resurs platforme.

## Svesna ograničenja test izdanja

- Predmeti koriste proceduralne kutije i sedam diskretnih tipova. Nema fizike, GLB uvoza, generatora, vizuelnog buildera ni muzeja artefakata.
- Natpisi i slobodni blokirani pokušaji podržavaju istraživanje. Težinu i bodovanje treba proveriti sa stvarnim igračima. Trinaest kutija čini osnovni krug dnevnih izazova.
- Arhiva prikazuje do 30 prethodnih datuma koji su zaista dobili izazov; nema izmišljenih prethodnih rezultata.
- Globalni stiker nije kopiran u ovaj dodatak: prema dokumentaciji repozitorijuma njime upravlja zajednički site snippet. Zajednički PHP i Code Snippets JSON pripremljeni su u tools/site-snippets; zahtevaju jednu globalnu instalaciju i proveru pre javne aktivacije.
- Zajednički popup/nalog koriste postojeći jezik portala. Sama igra ima sva tri tražena jezička prikaza.
- Automatski testovi u browseru koriste mobilne dimenzije; nisu zamena za fizički iPhone/Android i urednički pregled modela.

Provera direktnih 3D poteza, međupoložaja i zatvaranja novih kutija: `node tests/pod-kljucem/workbench-browser.cjs` uz iste lokalne promenljive.

Dodatni pregled svih modela i ograničenja broja poziva crtanja: `node tests/pod-kljucem/models.cjs`, uz `PK_ADMIN_JSON`, `PK_VECTORS`, `PK_ARTIFACTS` i `PLAYWRIGHT_MODULE`. Namenski test nalog mora imati prazne lokalne test scope-ove.
