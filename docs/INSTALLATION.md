# Instalacija i ažuriranje

## Pre instalacije

Potrebni su WordPress 6.4+ i PHP najmanje prema zaglavlju izabranog dodatka (igre navode PHP 7.4+). Za novu instalaciju koristi podržanu PHP granu; CI ovog repozitorijuma radi na PHP 8.3. Pre ažuriranja napravi privatnu rezervnu kopiju fajlova i baze, i prvo proveri na test sajtu. ZIP-ovi ne uključuju WordPress, temu, naloge, tajne ni stanje produkcione baze.

## Paketi

Otvori [najnovije izdanje](https://github.com/cvjetan23/Dnevne-igre/releases/latest), preuzmi potrebne ZIP-ove i `SHA256SUMS`. Po potrebi proveri integritet iz direktorijuma sa svim preuzetim paketima:

```sh
sha256sum --check SHA256SUMS
```

Ako preuzimaš samo jedan ZIP, poredi njegov `sha256sum` sa odgovarajućim redom u datoteci. Kod delimičnog preuzimanja `--check` prijavljuje nedostajuće ostale pakete.

## Redosled

1. **Dodaci → Dodaj novi → Otpremi dodatak**: instaliraj i aktiviraj `dnevne-igrice`.
2. Instaliraj potrebne dodatke igara. Svaki se otprema kao zaseban ZIP.
3. U **Dnevne igre → Naše igre** pregledaj statuse. Za novu igru izaberi **U testiranju**, pregledaj je administratorskim nalogom i tek nakon provere postavi **Aktivna**. Proveri da neaktivna igra nije javno igriva direktnim linkom ili API-jem.
4. Proveri katalog, redosled i kategorije. Unosi za tuđe igre vode na njihov originalni sajt.
5. Proveri postojeće WordPress stranice i njihove putanje. Ne briši stranice da bi rešio konflikt; sačuvaj sadržaj i pregledaj poruku dodatka.
6. Isprazni keš nakon ažuriranja statičkih fajlova. Dnevne partije, prijava i privatni odgovori API-ja ne smeju biti keširani za druge posetioce.

Trag krune kreira `/trag-krune/`, Vukov vez `/vukov-vez/`, Oko kustosa `/oko-kustosa/`. Geografske putanje i stranice su pod kontrolom Srbije na dlanu; početni sajt i prefiks proveri u njenim podešavanjima, naročito na zajedničkom domenu.

## Stiker na nivou sajta

Prečica se više ne instalira kao zaseban dodatak. Postojeću instalaciju `Dnevne igre – prečica` administrator može deaktivirati kada pripremi i uključi budući globalni snippet, da se ne prikažu dve prečice. Ova izmena repozitorijuma sama ne menja dodatke na živom sajtu. Snippet će biti pripremljen naknadno prema [planu](SITE-SNIPPETS.md).

## Pitanja i podešavanja

Za Krunu koristi **Dnevne igre → Trag krune – pitanja**. Pregledaj vladara, portret, četiri dodatna pitanja, tragove, zanimljivost i izvore. Dnevni izbor već započete partije treba da ostane sačuvan. Vukov vez ima sopstveni urednički meni za reči i dnevne partije. Ostale banke još nemaju jednak editor; detalji su u [arhitekturi](ARCHITECTURE.md).

Google Identity Services se uključuje u **Srbija na dlanu → Google prijava**. Koristi postojeći Web application Client ID i JavaScript origin bez putanje/završne kose crte. Nextend nije potreban za novi način. Prati [uputstvo](GOOGLE-IDENTITY.md) i proveri stvarnu Google prijavu pre potvrde produkcionog rada.

## Selidba i povratak

`dnevne-igre-prenos` i `dnevne-igre-preusmerenja` su opcioni administrativni alati. Ne instaliraju se rutinski. Pročitaj [uputstvo za selidbu](../tools/migration/README.md); oni ne sadrže izvoz korisnika niti pristupne podatke.

Ako ažuriranje zakaže, vrati prethodni poznati ZIP i proceni da li migracija zahteva vraćanje baze. Ne vraćaj bazu preko novih stvarnih partija bez plana za očuvanje tih podataka. Čuvaj privatne rezervne kopije van javnog Git repozitorijuma.

## Zajednički nalozi

Od portala 3.0.0 koristi se jedan popup i privatni Moj nalog za naše igre. Ažurirati zajednički dodatak i instalirane dodatke igara zajedno i otvoriti admin za migracije. Podešavanja: **Dnevne igre → Nalozi**. Postojeći korisnici i Google veze ostaju isti. [Tokovi, podaci i povratak](PLAYER-ACCOUNTS.md).

## Pod ključem

Pod ključem zahteva portal 3.1.4 ili noviji. Instalacioni ZIP igre dostupan je u [test izdanjima](https://github.com/cvjetan23/Dnevne-igre/releases). Prva aktivacija kreira stranicu i postavlja status **Neaktivna**. Nadogradnja zadržava postojeći status i raspored. U meniju **Pod ključem → 3D pregled** možeš otvoriti svaku kutiju izvan dnevnog izazova. [Detalji instalacije i sadržaja](../plugins/pod-kljucem/README.md)
