# Lokalni razvoj

## Alati

- Python 3.10+ za proverljivo pakovanje i offline obnovu fotografija.
- Node.js 22 za sintaksu i postojeće frontend regresije; postojeće igre nemaju obavezan npm korak. Pod ključem ima zaseban TypeScript/Vite build.
- PHP 8.3, WordPress 6.4+ i MySQL/MariaDB za integraciju. Lokalno je proveren i PHP 8.4 sa SQLite test instalacijom. Minimalne verzije u zaglavljima dodataka nisu zasebno potvrđene ovom CI matricom.
- Git i WP-CLI za lokalno povezivanje dodataka.

```sh
git clone https://github.com/cvjetan23/Dnevne-igre.git
cd Dnevne-igre
python3 tools/build.py
```

U zasebnom WordPressu postavi `WP_ENVIRONMENT_TYPE` na `local` ili `development`. Poveži šest direktorijuma iz `plugins/` sa njegovim `wp-content/plugins/` (simbolički link za svaki dodatak ili kopiranje). Aktiviraj zajednički dodatak `dnevne-igrice` i pet dodataka igara. Na Windows-u možeš koristiti izgrađene ZIP-ove umesto linkova. Ne povezuj testove sa produkcionom bazom.

Podesi test domen, lepe stalne veze i vremensku zonu **Europe/Belgrade**. SMTP i OAuth ostavi isključene za običan razvoj. Test korisnike napravi u lokalnoj bazi sa izmišljenim adresama pod `example.invalid`.

## Provere

```sh
# PHP i JavaScript sintaksa i četiri frontend regresiona testa
python3 tools/check.py
# Zajednička integracija svih šest dodataka i server regresije
WP_ROOT=/putanja/do/test-wordpressa python3 tools/check.py --wordpress
# Jedan integracioni test
WP_ROOT=/putanja/do/test-wordpressa php tests/integration.php
# Paketi, provera svih fajlova i kontrolne sume
python3 tools/build.py --include-migration
```

`PHP_BIN` može da izabere drugi PHP izvršni fajl. Testovi koriste lokalnu bazu, kreiraju probne partije i korisnike i nisu namenjeni živom sajtu. Zajednička integracija odbija instalaciju čiji tip nije `local`/`development`. Google Identity testovi u `tests/google-identity.php` generišu sopstvene RSA ključeve i simuliraju samo odgovor zvaničnog cert endpointa; nema pravih Google kredencijala niti test prečice u produkcionoj proveri.

`tests/srbija-na-dlanu/` sadrži i ranije Chromium scenarije za pojedinačne verzije. Oni su sačuvani kao regresiona građa; aktuelni spisak automatski pokretanih provera je u `tools/check.py` i GitHub workflow-u. Potpun pregled u browseru po [obrascu](NEW-GAME.md) radi se pre puštanja igre; sintaksna provera ne potvrđuje svaki ekran.

## Fotografije i zavisnosti

Srbija na dlanu koristi originalne, kontrolnim sumama proverene fotografske pakete u `tools/srbija-na-dlanu/explore-photo-bundles/`. Graditelj ih offline raspakuje u ignorisani `assets/photos/v4/`; izvor i licence ostaju uz podatke. Uvoznici iz istog direktorijuma mogu zahtevati mrežu kada se izričito pokrenu. Ne pokretati ih kao rutinski deo izmene UI-ja.

Lokalne third-party biblioteke zadržavaju svoja obaveštenja o licenci. Ne kopirati čitav produkcioni `wp-content`, `uploads`, dodatke za prijavu ili servisne skripte u ovaj repozitorijum.

## Vizuelna regresija profila

`tests/player-design.cjs` proverava automatsku svetlu/tamnu temu, ručni izbor suprotan sistemu, stvarni kontrast teksta i prikaz profila/rang-liste na 320/390 px. Zahteva lokalni WordPress, Playwright i Chromium. Privatni `DI_BROWSER_CONFIG` JSON sadrži `routes` (`login`, `account`, `ranking`) i `users.one` (`login`, `password`) za isključivo test nalog. Ne stavljati ga u Git. Pokretanje: `DI_BROWSER_CONFIG=/tmp/private-fixture.json PLAYWRIGHT_MODULE=/path/to/playwright-core node tests/player-design.cjs`. Test odbija adrese van localhost/127.0.0.1. Google dugme je simulirano.

`tests/player-navigation.cjs` koristi isti privatni `DI_BROWSER_CONFIG`, uz `routes.catalogue` i `routes.games` (mapa igre sa `url`). Proverava stvarnu geometriju naloga/teme/rang-linka na 1360/768/390/320 px, otvaranje bez pomeranja sadržaja, apsolutno pozicioniranje/slojeve i skrol na niskim ekranima, Escape/fokus menija i prijave, širine/radius polja, promenu tema, podnožje i navigaciju bez JavaScript-a. Pokreće se istim Playwright/Chromium podešavanjima kao dizajn test.

`tests/player-sticky.cjs` koristi isti privatni loopback `DI_BROWSER_CONFIG` sa `routes`. Proverava zaglavlje pri vrhu posle skrolovanja, neprozirnu pozadinu, pomeraj sidara i apsolutni meni bez promene položaja sadržaja na 320/390/768/1360 px. Opcioni `DI_STICKY_TARGET` sužava proveru na jedan ključ igre. Produkcioni generički template vezan je za domen dnevneigre.rs, pa lokalna 404 stranica aktivne WP teme nije predstavljena kao portalov template.

Za Pod ključem: `npm --prefix plugins/pod-kljucem ci --ignore-scripts`, zatim `npm --prefix plugins/pod-kljucem run build` i `npm --prefix plugins/pod-kljucem test`. Izgrađeni lokalni moduli su u assets/dist; node_modules nije deo WordPress ZIP-a. [Uputstvo](../plugins/pod-kljucem/README.md).
