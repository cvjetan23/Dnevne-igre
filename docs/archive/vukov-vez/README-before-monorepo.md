# Vukov vez

Dnevna WordPress igra spojnica na putanji `/vukov-vez/`. Igra i WordPress administracija su na srpskom. Naziv igre povezuje ideju čuvanja starih reči sa spajanjem niti. Vizuelni motivi su originalni i inspirisani pirotskim ćilimom, koji se tka.

## Instalacija i sadržaj

U WordPressu otvori **Dodaci → Dodaj novi → Otpremi dodatak**, izaberi `vukov-vez.zip` i aktiviraj ga. Aktivacija kreira stranicu sa shortcode-om `[vukov_vez]` ili koristi postojeću stranicu na toj putanji i zadržava njen sadržaj. Ponovljena aktivacija zadržava postojeće reči i rezultate.

U meniju **Vukov vez → Reči** nalazi se 255 kandidata iz priložene baze. Početni fond ima 46 značenja proverenih prema navedenim rečnicima. Preostalih 209 kandidata čeka uredničku proveru. Proveri značenje, regionalnu upotrebu i izvor, upiši eventualnu napomenu i izaberi **Odobreno**. Svaki odobreni unos ima izvor uz značenje. Igra i urednički interfejs su na srpskom.

**Uvoz** prima originalni UTF-8 JSON ili CSV, uključujući CSV sa BOM oznakom. Status iz uvoza je nacrt. Izveštaj prikazuje nove, izmenjene, nepromenjene i odbijene unose. Već odobrene i sakrivene reči čuvaju se tokom ponovnog uvoza. U **Dnevnim partijama** možeš pregledati izazov i planirati budući datum, ručno ili automatski. Potrebno je deset odobrenih reči bez kolizije značenja. Izbor se zaključava početkom dana i čuva značenja koja su tada važila. Kada fond dopušta, algoritam daje prednost rečima koje nisu igrane u poslednjih 14 dana. **Statistika** prikazuje partije, bodove, greške i uredničke statuse.

## Bodovanje i mobilni prikaz

Tačan spoj donosi 10 poena. Svaki novi pogrešan spoj oduzima 5 poena, a ponovljeni zahtev za isti par se računa jednom. Rezultat je između 0 i 100. Partija se završava kada spojiš svih deset parova i pamti bodove posle osvežavanja.

Na telefonu su reči u kratkoj mreži, a značenja u punoj širini. Oznaka para prati obe povezane kartice. Dugme „Do reči“ vraća na mrežu. Originalnih 46 proverenih unosa ima sažete tragove, a naknadno uređeni tekstovi zadržavaju vrednost koju je uneo urednik.

## Arhitektura

- Kao kod Oka kustosa, igra ima samostalni WordPress plugin, PHP šablon, lokalne stilove i JavaScript, REST proveru i SEO uključujući sliku za deljenje. Katalog je povezan postojećim filterom `dnevne_igre_native_games` pod kategorijom Reči i enigmatika.
- Javna igra radi u pregledaču bez prijave. Rezultat partije ostaje dostupan igraču nakon završetka. Dnevni katalog prikazuje se kao animirana prečica na rezultatu preko dodatka Dnevne igre – prečica.
- `includes/store.php` održava tri tabele za uredničke unose, dnevne snimke i partije. `includes/game.php` računa bodove iz potvrđenih parova i atomski upisuje pokušaje. Isti par se računa jednom, uključujući paralelne zahteve. Gost nastavlja sa potpisanim kolačićem. Gostujuće partije pripadaju gostujućoj sesiji. U toku prvih deset minuta posle ponoći postojeći zahtev može dovršiti prethodni izazov.
- `assets/game.js` odvaja igru od renderera niti. Lokalni Three.js daje osvetljenu 3D nit pri spajanju, a SVG crta krivu i čvorove pri nastavku, na užim ekranima, bez WebGL-a ili uz smanjenu pokretljivost. Animacija se zaustavlja kada se nit smiri. Tema koristi postojeću preferenciju portala.
- `includes/admin.php`, `includes/seo.php`, `includes/labels.php`, `templates/` i `data/words.php` sadrže administraciju, metapodatke, tekst, šablone i početne kandidate. Deaktivacija čuva sadržaj i rezultate.

## Provere

Lokalna instalacija je proverena u Chromiumu na 320, 375, 768, 1024 i 1440 px. Prošli su tastatura, pravila i povratak fokusa, obe teme i smanjena pokretljivost, 3D nit i SVG posle gubitka WebGL konteksta, netačni i tačni parovi, maksimalnih 100 poena i obnova partije nakon 1, 5 i 10 parova. Privremena odobrenja u lokalnoj bazi služila su isključivo testiranju. PHP i JavaScript sintaksa su proverene.

REST testovi su obuhvatili isti fond za različite goste, izolaciju sesija, potvrdu identiteta i nonce, paralelne pokušaje i zaštitu od duplog bodovanja, završetak partije i obnavljanje rezultata. Proverene su i dužine dana pri prelasku na letnje i zimsko vreme, zaključavanje aktivnog izazova, ponovna aktivacija i idempotentni uvoz JSON-a i CSV-a. Dodatno je proverena migracija prvih 46 odobrenih kandidata i različit izbor reči za dva uzastopna dana. JavaScript i PHP plugina nemaju CDN zavisnosti.

Za dijagnostiku prvo proveri broj odobrenih reči u WordPress administraciji i stanje `/wp-json/vukov-vez/v1/daily`. Odgovori koji sadrže stanje partije treba da imaju zaglavlje `Cache-Control: private, no-store`. Kada nema urednički potvrđenog skupa, stranica prikazuje „Današnji izazov se priprema“.
