# Licence i izvori sadržaja

Izvorni kod koji pripada ovom projektu prati postojeću GPL licencu iz [LICENSE](../LICENSE). Tuđe biblioteke, fontovi, fotografije, portreti, mape i podaci zadržavaju svoje licence i obaveze navođenja izvora. Licenca koda ne daje automatski prava na sav umetnički sadržaj.

- **Srbija na dlanu:** `plugins/srbija-na-dlanu/DATA-LICENSE.md`, `SOURCES.md`, `FLAGS.md` i `EXPLORE-SOURCES.md`. Fotografski paketi i manifest u `tools/srbija-na-dlanu/` čuvaju izvore, atribucije i kontrolne sume. Sačuvati pripadajuće prikaze autorstva i OpenStreetMap/ODbL obaveštenja.
- **Trag krune:** podaci u `plugins/trag-krune/data/` sadrže izvor portreta, objašnjenja i zanimljivosti. Izvor i oznaku javnog domena/licence proveriti za svaki nov portret pre dodavanja. Pripremljeni tekst zanimljivosti ne zamenjuje istorijski izvor.
- **Vukov vez:** reči imaju urednički status i navedene rečničke izvore. Lokalni Three.js zadržava MIT obaveštenje u `assets/three.LICENSE.txt`. Ne tretirati neodobrene kandidate kao proverene definicije.
- **Oko kustosa:** svako delo u `game.php` ima pripadajuće podatke i izvore, a lokalne slike su u `slike/`. Pre proširenja fonda proveriti autorska prava dela i konkretnog snimka.
- **Google Identity Services:** serverska provera koristi `googleapis/php-jwt` v7.2.2 (BSD-3-Clause), sa izdvojenim namespace-om u `plugins/srbija-na-dlanu/includes/lib/google-jwt/`. Izvorni checksum-i i opis jedine izmene nalaze se u `UPSTREAM.json`, a licenca uz kod. Google GIS klijentska skripta učitava se sa zvanične Google adrese samo na stranicama prijave/naloga.
- **Zajednički resursi:** postojeći fajlovi licenci fontova i biblioteka ostaju uz njih. Originalne logotipe i share slike održavati zajedno sa izvornim dodatkom.

Tuđe igre u katalogu predstavljaju se opisom i linkom. Njihov kod i brending ne preuzimaju se u ovaj repo bez odgovarajućeg prava. Za svaki nov resurs navedi URL izvora, autora, licencu, način izmene i datum provere kada je bitan. Korisničke fotografije i privatni WP uploads nisu građa za javni Git.

Zajednički nalozi portala uključuju istu izdvojenu biblioteku `googleapis/php-jwt` v7.2.2 u `accounts/lib/google-jwt`, sa sopstvenom licencom i provenance zapisom, kako Google prijava ne bi zavisila od igre. Namespace je zajednički i učitavanje proverava postojeću klasu; samostalna Srbija zadržava svoju kompatibilnu kopiju.
