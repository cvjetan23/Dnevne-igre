# Zajednički nalozi i privatni profili

Dnevne igre 3.1.0 koristi jedan WordPress nalog za osam naših igara. Prijava je opciona. Ne kreiraju se javni profili niti posebni nalozi po dodatku. Spoljne igre ostaju u katalogu i omiljenima; njihov napredak se ne izmišlja niti preuzima bez integracije autora.

## Korisnički tok

- Isti pristupačan `dialog` za prijavu, registraciju i obnovu lozinke otvara se iz zaglavlja portala, geografskih igara, Krune, Veza i Oka kustosa. Escape zatvara prozor i vraća fokus; mobilni prozor može da se skroluje. Lozinka se ne čuva u localStorage-u.
- WordPress čuva identitet, lozinku, sesije i korisničke uloge. Novi nalozi su isključivo `subscriber`. Registracija šalje jednokratni WordPress link za postavljanje lozinke; odgovori ne otkrivaju da li nalog postoji.
- Google Identity Services koristi provereni POST tok, iste Client ID/postavke i sačuvane Google subject veze. Zajednički deo je u portalu i ne zavisi od aktivacije Srbije na dlanu. Samostalna Srbija zadržava prethodni adapter.
- Posle prijave igra se osvežava na istoj adresi. Gostujuće partije iz ovog pregledača povezuju se pre osvežavanja; postojeći zvanični pokušaj ima prednost. Prazno rezervisano mesto bez stvarno započete partije može prihvatiti potvrđenu gostujuću partiju.
- Stranica **Moj nalog** prikazuje omiljene, status današnjih izazova, statistiku, istoriju sa filterom i paginacijom po deset partija, nadimak i skrivanje sa rang-lista. Uvek koristi trenutno prijavljenog korisnika; argument `user_id` ne bira profil.
- Omiljene gosta ostaju lokalne. Prenos na nalog se nudi jednom i zahteva izbor korisnika; kasnije nalog određuje stanje na svim uređajima. Odjava vraća gostujući izbor, a drugi nalog ne nasleđuje prethodni izbor.

## Podešavanje i postojeća instalacija

1. Ažurirati portal 3.0.0, Srbiju 4.4.0, Krunu 1.4.0, Vez 1.3.0 i Oko 1.3.0 zajedno, uz privatnu rezervnu kopiju.
2. Otvoriti WordPress admin da se izvrše verzionisane instalacije tabela i stranica. Aktivacija portala takođe postavlja zajedničke tabele/stranice; instalacija je ponovljiva.
3. **Dnevne igre → Nalozi** podešava registraciju i Google prijavu. Postojeći Google Client ID i uključena opcija ostaju sačuvani. Origin je isti kao ranije, bez završnog `/`.
4. Kreiraju se označene stranice `moj-dan`, `prijava`, `rang-lista`. Zauzeta neoznačena stranica se ne prepisuje; zajednička stranica dobija prefiks `dnevne-igre-` ili slobodan WordPress slug. Linkovi koriste stvarne ID-eve stranica, uključujući obične permalinkove.
5. Stari linkovi za nalog/prijavu Srbije vode na zajednički deo, uključujući postojeće linkove za postavljanje lozinke. Nepovezani nalozi sa istim imejlom se ne spajaju automatski.
6. Pozadinski zadatak prenosi potvrđene dnevne rezultate Srbije u serijama od 200. Ne kreira korisnike i ne šalje mejlove. Prijavljeni korisnik dodatno osvežava svoju evidenciju pri otvaranju profila i posle završetka igre.
7. Očistiti keš statičkih fajlova. Privatne stranice, sesije i autentikacija imaju no-cache/no-store zaglavlja. Nikada ne keširati prijavljeni profil kao javnu stranicu.

## Podaci i pravila

`di_player_days` čuva jedinstveni par korisnik/igra/dan, originalni identitet partije, napredak, potvrđen skor i sezonu. Originalni actor se zadržava pri prenosu gostujuće partije, pa se ne menjaju već potpisani tokeni niti duplira analitika. `di_player_claims` sprečava da drugi nalog preuzme isti gostujući identitet. Odjava uklanja gostujuće kolačiće; istekla sesija ne može anonimno otvoriti već povezanu partiju.

Igre ostaju izvor istine za pitanja, napredak i bodovanje. Zajednička evidencija ne prihvata klijentski skor. Oko kustosa dobija tabelu `oko_rounds`, nepromenljiv dnevni snimak, redosled pitanja i potvrdu svakog odgovora. Ponovljen isti zahtev je bezbedan; promena već datog odgovora i slanje proizvoljnog završnog niza se odbijaju.

Rang-lista je posebna za svaku aktivnu igru. Periodi su danas, tekući mesec i ukupno u sezoni. Važi prvi potvrđeni dnevni rezultat; vežbanje i pregled administratora nisu deo liste. Jednaki poeni dele mesto. Javno se prikazuju samo nadimak i takmičarski podaci; nema veze ka privatnom profilu ili imejla. Podešavanje skrivanja usklađuje se sa postojećom listom Srbije.

Rezultati naloga čuvaju se do brisanja; sirovi tokovi partija imaju zasebne rokove (Kruna i Oko 30 dana, postojeći rokovi Veza/Srbije). Istorija ne zavisi od 90-dnevne analitike. Stariji anonimni podaci bez dokaza vlasništva i već obrisane partije se ne mogu rekonstruisati. Stariji lokalni odgovori Oka nisu dokaz za novi takmičarski rezultat.

WordPress alati za izvoz i brisanje ličnih podataka uključuju profil, omiljene, rezultate i dostupne odgovore. Brisanje uklanja i pripadajuće izvorne partije, kako sledeća sinhronizacija ne bi vratila podatke.

## Provera i povratak

`tools/check.py --wordpress` uključuje odvojene Google sigurnosne provere za oba adaptera i `tests/player-accounts.php`: vlasništvo, prenos, drugi uređaj, drugi nalog, zaključan skor, privatnost, izjednačenje i redosled odgovora Oka. Testovi zahtevaju izolovani local/development WordPress.

Dodatno su na lokalnoj kopiji provereni popup, tastatura, registracija/mejl/reset, omiljene, dva pregledača, dva naloga, svih osam zaglavlja na 320 px i tamna tema. Google odgovori u browser proverama su simulirani; stvarna Google autorizacija proverava se korisnikovim nalogom.

Za povratak vratiti prethodne pakete zajedno. Nove tabele i profile ne brisati pri deaktivaciji. Povratak izvora ne vraća šemu baze niti već primljene nove partije; rezervnu kopiju baze ne vraćati preko novih stvarnih rezultata bez plana očuvanja podataka.

## Dorada naloga 3.1.0

- Podešavanja nadimka, javnog prikaza i Google veze nalaze se odmah ispod naslova. Istraživanje Srbije i oznaka „Privatni nalog“ uklonjeni su samo iz ovog prikaza; postojeći podaci nisu obrisani.
- Migracija koristi postojeći označeni ID stranice i menja naslov u „Moj nalog“. Putanja je `/moj-nalog/` kada je slobodna; `/moj-dan/` ostaje kompatibilno preusmerenje. Ako novu putanju koristi tuđa stranica, ostaje postojeća putanja.
- Firefox uz privatnu stranicu sa `Referrer-Policy: no-referrer` može poslati `Origin: null` za POST u režimu `same-origin`. Google transport zato izričito postavlja `referrerPolicy: 'same-origin'`. Adresa odredišta prethodno mora imati isti origin kao stranica. Zahtev sa `Origin: null`, bez Origin-a ili sa tuđim Origin-om server i dalje odbija. Obe Google skripte koriste istu ispravku.
- Politika privatnosti iz `accounts/privacy.php` prenosi se jednom u postojeću WordPress privacy stranicu pri administratorskoj migraciji (`di_privacy_version=2026-12-03`). Pre upisa se čuva WP revizija. Posle toga sadržaj se uređuje kroz WordPress; dodatak ga ne prepisuje pri narednim zahtevima. Stariji automatski dodatak teksta o analitici ne duplira kompletan novi sadržaj.
- Politika obuhvata stvarno uključeni Google Analytics, servisne poruke, interne rezultate i rokove, Google vezu, javne rang-liste, prava i kontakt. Izmena teksta ne menja podešavanja analitike ili uvodi novi mehanizam saglasnosti.

### Browser regresija Google toka

`tests/player-google-browser.cjs` koristi loopback WordPress i privatni fixture JSON (`DI_GOOGLE_BROWSER_CONFIG`). Potrebni su Chromium i Firefox iz Playwright-a. SDK se zamenjuje lokalnim dugmetom, a potpisani JWT proverava stvarni WordPress backend; javni sertifikat probnog ključa mora biti unapred ubačen samo u izolovanu bazu. Probni privatni ključ, lozinke i fixture JSON ne ulaze u Git. Test ne koristi pravi Google nalog.

Proveravaju se prijava sa anonimne stranice naloga, prijava sa stranice prijave, povezivanje postojećeg naloga, ponovna Google prijava na isti ID, tri strane istorije bez ponavljanja, svetla/tamna tema na 320/390/768/1360 px, katalog, razmak hero bloka i očuvanje naknadnih izmena politike. U okviru PHP testova potvrđeni su strogi Origin i izolacija vlasnika istorije.

U 3.1.1 podešavanja koriste jedan panel, bez dve izjednačene visoke kartice. Google povezivanje je kompaktan red sa opisom i zvaničnim dugmetom; na mobilnom prelazi u kolonu. Posle povezivanja prikazuje se kratak status. Širina Google dugmeta meri se iz njegove akcione oblasti, uključujući početno prazno/loading stanje.
