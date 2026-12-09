# Stanje izvora i granice provere

Pregled dopunjen 7. decembra 2026. Ovo je paket izvornog koda; Git izdanje ne prenosi produkcione korisnike ili konfiguraciju. Google Identity Services 4.3.0 je zasebno postavljen na živi WordPress 3. decembra, uz proveru i rezervnu kopiju postojećih izmenjenih fajlova.

## Poreklo

| Dodatak | Verzija | Uključeni izvor |
|---|---|---|
| dnevne-igrice | 3.1.6 | portal, podrazumevani redosled kataloga, statistika klikova i atribucija spoljnih igara |
| srbija-na-dlanu | 4.4.4 | ispravka dnevnog izazova Okruzi i pitanja o zastavama |
| vukov-vez | 1.3.2 | zamena jedne reči u dnevnom izazovu i animacija konca između čvorova |
| oko-kustosa | 1.3.1 | lokalni izvor sa tamnom temom i prelazom tema |
| trag-krune | 1.4.1 | lokalni izvor sa bankom vladara i pitanjima u adminu |
| pod-kljucem | 0.6.0 | 13 dnevnih kutija i tri vežbe, provereni hodovi i postepeno zatvaranje |
| dnevne-igre-prenos | 1.0.2 | opciona alatka za selidbu |
| dnevne-igre-preusmerenja | 1.0.4 | opcioni stari preusmerivač |

Prethodna istorija i grane repozitorijuma su očuvane. Stari ZIP-ovi i ranije verzije ostaju u istoriji. Novi paketi dolaze iz manifesta i objavljuju se u Releases.

Zaseban dodatak za prečicu uklonjen je iz aktuelnog izvora i novih paketa. Ostaje u istoriji prethodnog izdanja. Zajednički site-wide snippet za stiker pripremljen je u `tools/site-snippets`; GitHub ZIP igre ga ne instalira automatski. Produkciona ugradnja se proverava zasebno.

Ispravke dnevnog sadržaja važe 8. decembra 2026. po vremenu u Srbiji. Započete partije zadržavaju svoju verziju sadržaja i bodove. Kada u Okruzima nema potvrđene lokalne zastave, postavlja se geografsko pitanje o istom okrugu. U Vukovom vezu konac se iscrtava od izabranog čvora posle potvrde tačnog spoja. Sačuvani spojevi se prikazuju odmah pri nastavku, a smanjeni pokret važi i za nove spojeve.

## Šta proveravamo

Automatske provere u `.github/workflows/checks.yml` obuhvataju tajne, PHP/JavaScript sintaksu, četiri frontend regresije, server regresije Srbije na dlanu, integraciju pet dodataka, fond Krune i pakete sa kontrolnim sumama. Integracija proverava ponovnu aktivaciju bez dupliranja stranica, registraciju osam igara, izvore portreta/zanimljivosti, različite odgovore i osnovnu logiku histograma.

Provere su namenjene izolovanom WordPressu. Aktuelni CI rezultat vidi se uz konkretni commit/PR. Sačuvani stariji browser scenariji nisu dokaz da su ovom reorganizacijom ponovo ručno provereni svi ekrani.

## Otvoreno

- **Google prijava:** raniji Nextend callback sa `iss=https://accounts.google.com` vraćao je 404 na živom okruženju. Verzija 4.3.0 uvodi zaseban Google Identity Services tok kroz POST, sa potpisanim ID tokenom i nonce-om vezanim za pregledač. Provere su prošle: 62 bezbednosne/nalog provere u izolovanoj instalaciji i 13 provera u pregledaču, uključujući prenos gostujućeg rezultata. Google odgovori su simulirani; to nije stvarna Google autorizacija. Modul je uključen na živom sajtu 3. decembra. Potvrđeni su prikaz novog dugmeta i fajlova, uspešan POST challenge sa Secure/HttpOnly kolačićem, odbijanje pogrešnog Origin-a i lažnog RS256 potpisa bez izdavanja prijavne sesije. Privremeni instalacioni dodatak je uklonjen. Stvarnu Google autorizaciju još mora potvrditi korisnik izborom svog Google naloga.
- **Živi sajt i baza:** administrativni pristup hostingu je ograničen. Nije potvrđeno potpuno poklapanje svih produkcionih fajlova sa lokalnim izvorima. Pitanja promenjena direktno u WP editoru, nalozi i konfiguracija nisu izvezeni u Git.
- **Ujednačen editor pitanja:** Kruna i Vukov vez imaju uredničke celine. Oko kustosa i geografski fond još se delom uređuju kroz izvor/podatke. Ne predstavljati zajednički editor svih igara kao gotov.
- **Verzije okruženja:** CI ne testira svaku kombinaciju minimalnog WordPress/PHP-a, teme, optimizatora i dodatka za prijavu. Produkciona provera, isporuka mejlova i stvarni OAuth tok zahtevaju dostupno okruženje i naloge.

Stare potvrde ručnih provera pojedinačnih verzija nalaze se u `docs/archive/`; odvojene su od provera urađenih za ovo izdanje repozitorijuma.

## Zajednički nalozi 3.0.0

Pripremljen je zajednički popup, privatni Moj dan, omiljene na nalogu, trajni rezultati i odvojene rang-liste. Oko kustosa dobija potvrđeni serverski tok. Lokalna provera obuhvata vlasništvo, dva uređaja/naloga i 54 scenarija u pregledaču, sa simuliranim Google dugmetom. Izdanje je postavljeno na živi sajt 3. decembra: potvrđeni su zajednički popup i rang-link na svih osam igara, sinhronizacija postojećeg naloga, privatni profil sa noindex/no-store zaštitom i odbijanje nevažećih Google potpisa. Privremeni instalacioni dodatak je uklonjen. Stvarnu Google autorizaciju u novom popup-u potvrđuje korisnik. [Detalji](PLAYER-ACCOUNTS.md).

## Zajednički prikaz i navigacija

Profil i rang-lista prate automatsku i ručno izabranu temu. Zajednički meni grupiše nalog i temu na razmaku od 12 px; kontrole su visoke 44 px, sa poluprečnikom od 12 px. Na ekranima do 1100 px otvara se kroz dugme Meni, apsolutno preko sadržaja, sa punom pozadinom i skrolom unutar menija. Otvaranje ne menja visinu zaglavlja ili položaj glavnog sadržaja. Isti obrazac važi za portal, Krunu, Oko kustosa, Vukov vez i pet geografskih igara. Bez JavaScript-a navigacija ostaje vidljiva. WordPress administrativna traka prikazuje se u adminu, a uklonjena je sa javnog dela portala/igara i za administratore. Mobilne forme i podnožje su usklađeni. Browser scenariji: `tests/player-design.cjs` i `tests/player-navigation.cjs`; zahtevi za lokalnu privatnu test konfiguraciju su u DEVELOPMENT.md.

Završna provera 3. decembra: prošlo je 479 stvarnih Chromium provera menija, 36 provera tema/kontrasta i ceo skup WordPress/PHP/JS regresija. Dodatno su provereni promena pisma Krune i mobilni meni prijavljenog naloga. Navigacija je postavljena na živi WordPress; potvrđeni su svih osam ekrana igara, sinhronizacija postojećeg naloga, privatni profil i poklapanje preuzetih stilova/skripti sa pregledanim izvorom. Privremeni instalacioni dodatak je uklonjen. Vizuelne provere urađene su na izolovanom lokalnom WordPressu; Chromium ovog okruženja nije prihvatio HTTPS lanac sertifikata produkcije, pa je produkcija proverena zasebnim HTTPS klijentom sa uključenom proverom TLS-a.

Portal 3.0.3: mobilni meni je promenjen u apsolutni sloj preko sadržaja. Prošlo je 560 Chromium provera zajedničke navigacije, uključujući položaj sadržaja i slojeve na sve četiri širine, plus 19 provera na visini od 360 px (skrol menija i izbor teme). PHP/JS sintaksa i postojeće četiri frontend regresije su prošle. Promena je postavljena uz privatnu rezervnu kopiju tri fajla; postojeći nalog, privatni profil i svih osam igara prošli su HTTPS proveru. Granica vizuelne produkcione provere iz prethodnog pasusa i dalje važi.

## Detaljna UX/UI provera i zaglavlje pri vrhu

[Izveštaj od 3. decembra](qa/2026-12-03-ux-ui.md) sadrži 16 uspešnih funkcionalnih scenarija, 54 pregleda pristupačnosti/izgleda, lokalnu registraciju/reset, provere produkcionih resursa i osam otvorenih nalaza. Naknadni zahtev dodaje postojeće zaglavlje koje ostaje pri vrhu, sa apsolutnim mobilnim panelom i pomerajem sidara prilagođenim visini zaglavlja. Izmena ne predstavlja popravku osam nalaza iz audita.

Zaglavlje 3.0.4: prošlo je 266 lokalnih browser provera skrolovanja, preklapanja i sidara. Izmena je postavljena uživo uz proveru fajlova i rezervnu kopiju; potvrđeni su postojeći nalog, osam igara i portalovo zaglavlje na produkcionoj 404 stranici. Privremeni instalator i sopstvena sesija su uklonjeni.


Naknadna dorada po zahtevu korisnika: portal 3.0.5 blago smanjuje visinu zaglavlja posle početka skrolovanja (64–80 px, prema šablonu), vraća punu visinu na vrhu i zadržava kontrole visine 44 px. Prošlo je 390 provera za 12 ekrana i četiri širine, kao i zasebna provera animiranog smanjivanja/povratka u svih pet vizuelnih stilova. Produkcioni fajlovi su postavljeni uz rezervnu kopiju i proveru postojećeg naloga/osam igara.

## Moj nalog i Google transport (3.1.0 / 4.4.2)

Lokalno je reprodukovan Firefox odgovor 403 `snd_google_origin` sa privatne stranice: bez eksplicitne politike referrera Google POST se odbija, a sa `referrerPolicy: same-origin` dobija 200. Chromium nije pokazivao taj problem. Prošle su 64 browser provere u Firefoxu i Chromiumu, koristeći pravi lokalni WordPress, lažni Google SDK i lokalno potpisane RSA potvrde. Prošlo je 46 provera zajedničkih naloga i po 63 bezbednosne provere oba Google adaptera; kompletna WordPress regresija završena je na izolovanoj kopiji baze bez prethodnih probnih rang-lista. Nova politika prenosi se u WP stranicu sa revizijom i dopušta kasnije uređivanje u adminu. Stvarni izbor Google naloga i ekran Google saglasnosti nisu automatizovani.


## Pod ključem 0.1.0 (4. decembar 2026)

Dodat je šesti instalacioni dodatak i deveta naša igra. Nova igra ostaje neaktivno test izdanje:7 dnevnih kutija/3 vežbe, server/3D/admin, povezan nalog i analitika. ZIP-ovi su provereni na izdvojenoj WordPress bazi. Produkciona instalacija nije izvršena zbog Anti-Bot prijavne stranice. [Stvarni nalazi, testovi i ograničenja](pod-kljucem/DELIVERY.md).

## Pod ključem 0.2.0 (4. decembar 2026)

Direktne interakcije na predmetu, četiri stvarna alata, kratki oblačići i sklopljene pomoćne kontrole. Sedam kutija i tri vežbe imaju nove nepromenljive verzije; postojeće partije i raspored ostaju sačuvani. Lokalno su provereni direktni dodiri/povlačenja, 10 rešivih konfiguracija, četiri širine/obe teme/tri jezika, tastatura bez WebGL-a i nadogradnja stvarnog ZIP-a sa 0.1.0. [Detalji i granice provere](qa/2026-12-04-pod-kljucem-workshop.md).

Produkcioni HTTPS pregled i dalje pokazuje CAPTCHA na `/wp-login.php` i `di_game_unavailable` za novu igru. To potvrđuje trenutnu nedostupnost javnog igranja, a ne uspešnu instalaciju 0.2.0. Ovim radom nije promenjen produkcioni status igre.

## Pod ključem 0.3.0 (7. decembar 2026)

Nova revizija 3 dodaje deset različitih konstrukcija, fizički povezane zasune, vođice i zupčanike, originalne proceduralne materijale, obložene komore i opcion sintetički zvuk. Proširen je postojeći engine; stari snapshot-i, rezultati, raspored i status ostaju sačuvani. Provereno je svih 335 dostupnih stanja novih konstrukcija bez zaglavljivanja, svih deset otvaranja kroz interfejs, direktni alati/dodiri i rad tastaturom bez WebGL-a. [Provere i granice](qa/2026-12-07-pod-kljucem-craftsmanship.md), [konstrukcije](pod-kljucem/CRAFTSMANSHIP.md) i [izvori/licence](pod-kljucem/SOURCES.md).

Verzija 0.3.0 nije postavljena uživo. Ponovna provera 7. decembra i dalje dobija CAPTCHA na prijavi, `di_game_unavailable` i nedostupnu javnu stranicu. Odobrena promena NSS store-a nije rešila Chromiumovu grešku sertifikata; TLS provera nije isključivana.

## Pod ključem 0.4.0 — pregled veza

Po prijavi vlasnika da je igra postavljena, pregledani su i dorađeni smisao pokreta i veza na svih deset konstrukcija. [Nalazi i dorade po predmetu](pod-kljucem/MECHANICAL-AUDIT.md) i [granice provere](qa/2026-12-07-pod-kljucem-linked-assemblies.md). Izvor dodaje nepromenljivu reviziju 4; započete partije i zaključani datumi zadržavaju prethodni prikaz. Ovaj rad nije promenio produkcionu instalaciju. Direktni i zahtevi bez keširanja sa ovog pristupa i dalje dobijaju nedostupnu javnu igru; to nije dokaz da vlasnikov administratorski pregled ili pristup sa drugog uređaja ne radi.

## Pod ključem 0.5.0

Tri nove kutije proširuju dnevni krug na deset. Provera 297 dostupnih stanja i 663 hoda obuhvatila je i konkretne blokade na prorezima, ekscentrima i bajonetu. Nadogradnja izolovanog WordPressa sa 0.4.0 sačuvala je svih 40 prethodnih konfiguracija, partije, raspored, stranicu i status igre. [Konstrukcije, izvori i dodavanje sledeće kutije](pod-kljucem/WORKBENCH-RECIPES.md)

## Pod ključem 0.6.0

Kolosečni blok, Merna stega i Filmski magazin dodaju transportni most, navojni prenos čeljusti i obodni breg sa slobodnim početnim hodom. Iz svih 52 dostupna položaja novih kutija potvrđen je put do rešenja i početka. Geometrijska provera proverava 64 legalna hoda i 144 blokirana pokušaja sa stvarnim kontaktom. [Novi sklopovi](pod-kljucem/WORKBENCH-RECIPES.md#kolosečni-blok-merna-stega-i-filmski-magazin)
