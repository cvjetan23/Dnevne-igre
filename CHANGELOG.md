# Beleške repozitorijuma

## Portal 3.2.1 — opis početne strane

- Početna koristi opis upisan u SEO podešavanjima za javne metapodatke i vidljiv uvod. Ceo katalog ima oznaku data-nosnippet za rezultate pretrage.

## Portal 3.2.0 — objedinjena analitika i administracija igara

- Zajedničko merenje otvaranja, prihvaćenih poteza i završetaka dnevnih partija. Pregled po igri, dnevni grafikon i CSV nalaze se u „Naše igre“.
- Statusi i postojeći urednički alati dostupni su iz istog WordPress menija. Prethodni izveštaji ostaju dostupni.
- Događaje igre šalju Srbija na dlanu 4.4.5, Vukov vez 1.3.3, Oko kustosa 1.3.2, Trag krune 1.4.2 i Pod ključem 0.7.1.

## Pod ključem 0.7.0 — skriveni mehanizmi

- Dvanaest dnevnih kutija i tri vežbe dobile su nove revizije sa oblogama, uvučenim hvatovima i tragovima u fugama, intarzijama i prorezima. Pokretni delovi postaju čitljivi dok igrač oslobađa sledeći sklop.
- Signalna škrinja i Geometrov instrument imaju fizičke graničnike za sve blokirane poteze. Poklopac instrumenta prolazi oko vođice kroz usek, a uložak drži bajonet poravnat tokom izvlačenja.
- Povezani mehanizmi pri resetu vraćaju se kroz potvrđene položaje. Ranije konfiguracije, partije i zaključani datumi ostaju sačuvani.

## Pod ključem 0.6.0 — Kolosečni blok, Merna stega i Filmski magazin

- Pokretni most prenosi zadržani žeton do proreza za zasun bočne fioke. Navoj u stezi podiže čeljust, pa merna letva oslobađa uložak sa zasebnom koricom. Filmski magazin koristi obodni breg sa ravnim početkom i pokretnim pratiocem.
- Svaka kutija ima pet neophodnih kontrola, redosled od 10 ili 11 poteza i fizički povratak u početni položaj. Izvlačenje otkriva predmet koji je već u svom ležištu.
- Tri nove konfiguracije dostupne su u administratorskom 3D pregledu i krugu od 13 izazova za još nezakazane datume. [Sklopovi i provere](docs/pod-kljucem/WORKBENCH-RECIPES.md#kolosečni-blok-merna-stega-i-filmski-magazin)

## Pod ključem 0.5.0 — tri nove zagonetke

- Slovoslagačeva kaseta ima poprečne slogove sa usecima i klizni zasun. Signalna škrinja koristi ekscentre i spojnice u zasečenoj izbornoj gredi. Geometrov instrument spaja dva zarobljena klina, bajonet i unutrašnji poklopac.
- Novi recepti dele mere delova i vođica sa proverom zazora. Zatvaranje prati legalan redosled, a potvrđeni pokreti čekaju da prethodni hod stigne do kraja.
- Tri nova zapisa stižu u administratorski pregled i krug od deset dnevnih izazova za još neodabrane datume. [Konstrukcije i uređivanje](docs/pod-kljucem/WORKBENCH-RECIPES.md).

## Pod ključem 0.4.0 — povezani sklopovi

- Mehanički pregled svih sedam kutija i tri vežbe. Nova nepromenljiva revizija 4 ima fiksne vođice, zarobljene klinove, stvarne prihvate i poravnate šarke. Pokretni zatvarač nosi svoje delove, a kućište zadržava svoje nosače.
- Vidljivi prenos: usek i bočni jezičak prve kutije, sajla/kotur i opružni zasun komode, profilisani prorezi blende, pravi kanali lavirinta, spojnica sefa stalne dužine, prorezani obruči i preklopljene teleskopske cevi, bregovi fioka, zglob kopče knjige i kosi klin za čekić.
- Zaklonjeni delovi postoje od početka, a server zadržava uslove njihovog korišćenja. Povratak bočnog panela prve kutije traži poravnanje istog useka. Stare revizije se ne prepisuju.
- Artefakti ostaju u svojim ležištima; završni ugao kamere otkriva unutrašnjost bez iznenadnog pojavljivanja ili podizanja predmeta.
- Dodati testovi stvarne geometrije i kontakata u međupoložajima, uz postojeće pravila/API/UI provere. Nema promene naloga, bodovanja, šeme partija ili javnog statusa. [Pregled po kutiji](docs/pod-kljucem/MECHANICAL-AUDIT.md).

## Pod ključem 0.3.0 — konstrukcije i povezani mehanizmi

- Deset originalnih konstrukcija u novoj reviziji 3: različiti spojevi, materijali, kućišta, zatvarači i unutrašnje komore. Vidljivi zupci/letve, šarke, vođice, gravure, fioke i višeslojno otvaranje zamenjuju generički izgled.
- Novi opcioni fizički interlock-i i kanali proveravaju celo naredno stanje, uključujući spojene efekte. Zupčanik zaista pomera letvu, klinovi zadržavaju brojčanike u zahvatu, a lavirint i fioke prate dozvoljene hodove. Sve postojeće revizije ostaju podržane.
- PBR materijali sa sopstvenim teksturama, refleksije, senke, završno otvaranje i postolje artefakta. Kamera pokazuje unutrašnjost bez odvođenja na rezultat; korisnički unos prekida automatsko kretanje.
- Statična geometrija se spaja po materijalu, otkrivanje dela čuva ostatak modela, skrivena geometrija ne prima dodir. Nova automatska provera obilazi dostupna stanja i traži pozicije bez rešenja.
- Lokalno sintetizovani opcioni zvuci za različite materijale i radnje. Gravure imaju komentar na dodir i dostupan tekstualni ekvivalent. Dokumentovani izvori i licence; tuđi modeli/nacrti/zvuci nisu uključeni.
- Nema promene šeme partija, naloga ili bodovanja. Stari snapshot-i, raspored i status javne dostupnosti ostaju sačuvani. Izdanje ostaje test izdanje.

## Pod ključem 0.2.0 — direktno istraživanje kutije

- Radni sto sa izborom ruke, šrafcigera, makaza i čekića. Dodir i prevlačenje mehanizma izvode potez; telo/pozadina okreću predmet. Kratki komentari ostaju unutar scene.
- Pregled kutije je read-only. Prvi namerni potez potvrđuje početak; jezik, kamera i alat ne stvaraju partiju. Numeričke kontrole i duži sadržaj su sklopljeni, uz dostupan WebGL fallback.
- Server proverava alat kao deo akcije. Pogrešan alat ne menja stanje, reviziju ili rezultat. Potvrđene radnje zadržavaju replay/CAS zaštitu.
- Verzija 2 sedam kutija i tri vežbe dodaje šrafove, vezice i klinove. Stari snapshot-i, raspored i status dostupnosti ostaju sačuvani; nema migracije šeme partija.
- CSS nove radionice dolazi kao `workshop.css`, znak je ugrađen iz proverenog SVG-a. Pakovanje ne zavisi od starih putanja koje su na živom sajtu vraćale 404.
- I dalje test izdanje uz portal 3.1.4+. GitHub paket nije dokaz instalacije ili stvarne provere na produkciji.

## Srbija na dlanu 4.4.3

- Mobilno podnožje ima manje praznog prostora i linkove van zone plutajuće prečice. Oznaka autora ostaje unutar širine podnožja.

## Portal 3.1.3

- Ispravljeno poravnanje oznake cvjetan.dev u podnožju: eksplicitna širina ikonice ulazi u širinu linka, pa tekst više ne prelazi desni kraj linije.

## Portal 3.1.2

- Uklonjen link „Srbija na dlanu“ iz zajedničkog zaglavlja portala, na računaru i u mobilnom meniju.

## suite-2026.12.03.4 — Moj nalog i Google prijava u Firefoxu

- Portal 3.1.1: „Moj nalog“, podešavanja odmah ispod uvoda, istorija po deset partija sa filterom i paginacijom; uklonjeni istraživanje Srbije i oznaka privatnog naloga. Profil ostaje privatan.
- Postojeća stranica zadržava ID, novu putanju dobija ako je slobodna, a `/moj-dan/` preusmerava na nalog. Tuđe stranice se ne prepisuju.
- Ispravljen Firefox Google POST pod `Referrer-Policy: no-referrer` eksplicitnom politikom `same-origin` samo za zahteve prema našem serveru. Stroga provera Origin-a, potpis i jednokratni nonce ostaju obavezni. Ista ispravka u samostalnoj Srbiji 4.4.2.
- Podešavanja su dodatno sabijena u jedan panel: nadimak/vidljivost/čuvanje, pa nizak red za Google povezivanje. Zvanično Google dugme prilagođava se stvarnoj širini akcije; povezano stanje ima jasan status bez prazne kartice.
- Katalog nema okvir oko celog regiona pri navigaciji na sidro; fokus kontrola ostaje vidljiv. Hero dobija razmak od zaglavlja.
- Proširena politika privatnosti objavljuje se jednom u WordPress stranici uz reviziju starog sadržaja; kasnije ručne izmene ostaju sačuvane.
- Dodate regresije za paginaciju i dve stvarne implementacije pregledača uz lokalno potpisane Google probne potvrde. Google ekran saglasnosti ne automatizuje se.

## suite-2026.12.03.3 — UX provera i zaglavlje pri vrhu

- Portal 3.0.5: postojeće zaglavlje ostaje pri vrhu na portalu i svim našim igrama; mobilni panel ostaje preko sadržaja.
- Zaglavlje se pri skrolovanju blago spušta na 64–80 px, vraća punu visinu na vrhu i zadržava kontrole visine 44 px.
- Sidra prate stvarnu visinu zaglavlja, a logotip Srbije na dlanu zadržava mesto uz Meni i na 320 px.
- Dodat pregled UX/UI scenarija, nalaza i granica provere u `docs/qa/2026-12-03-ux-ui.md`; osam nalaza ostaje otvoreno.

## suite-2026.12.03.2 — mobilni meni preko sadržaja

- Portal 3.0.3: zajednički mobilni meni svih naših igara otvara se apsolutno preko sadržaja, bez promene visine zaglavlja ili pomeranja stranice.
- Puna pozadina u bojama igre, ograničena visina i skrol unutar menija; zadržani Escape, fokus i postojeće kontrole.
- Browser regresije proveravaju nepomeranje sadržaja, slojeve i uske/niske ekrane.

## suite-2026.12.03.1 — zajednički nalozi

- Jedan WordPress popup za prijavu/registraciju/reset i privatni Moj dan za osam naših igara.
- Omiljene na nalogu, današnji napredak, trajna istorija i posebne dnevne/mesečne/sezonske rang-liste.
- Prenos potvrđenih gostujućih partija, odvojeni nalozi i uređaji, očuvanje postojećih Google veza i bodovanja Srbije.
- Oko kustosa dobija serverski tok sa nepromenljivim dnevnim pitanjima i zaključavanjem odgovora.
- Ispravljena automatska tamna tema; profil i rang-lista imaju ujednačene panele, ikone, mobilni raspored i browser provere kontrasta.
- Ujednačeni meni, mobilno otvaranje sa tastaturom, kontrole 44 px / razmak 12 px, forme i poravnanje podnožja na svim našim igrama. Administrativna traka ostaje u WordPress adminu.
- Portal 3.0.2, Srbija 4.4.1, Kruna 1.4.1, Vukov vez 1.3.1 i Oko kustosa 1.3.1. Podešavanje: [zajednički nalozi](docs/PLAYER-ACCOUNTS.md).

## suite-2026.12.03 — Srbija na dlanu 4.3.0

- Google Identity Services prijava preko same-origin POST-a, bez query callback-a na wp-login.php.
- Provera Google RS256 potpisa, audience-a, issuer-a, isteka, potvrđene e-pošte i jednokratnog nonce-a vezanog za pregledač.
- Posebna admin podešavanja, povezivanje već postojećih naloga nakon prijave lozinkom i očuvanje Nextend subject veza.
- Bez automatskog spajanja po e-pošti; novi nalozi imaju ulogu subscriber. Prijava lozinkom i prenos gostujućih rezultata ostaju dostupni.

## suite-2026.12.02.1

- Uklonjen zaseban dodatak Dnevne igre – prečica iz izvora, manifesta i novih instalacionih paketa. Stiker je planiran kao jedan globalni snippet za ceo sajt.
- Usklađeni instalacija, CI i obrazac u adminu. Trag krune 1.3.1 koristi standardni footer hook bez zavisnosti od dodatka za prečicu; zajednički portal 2.1.7 ima dopunjeno pravilo.

- GitHub Actions ažurirani na aktuelne stabilne verzije, uz pinovane commit-e i proveru u CI-ju.

## suite-2026.12.02

- Prelazak sa pojedinačnog repozitorijuma Srbije na dlanu na zajednički izvor Dnevnih igara uz očuvanu istoriju.
- Osam naših igara kroz četiri dodatka, dva zajednička dodatka i dva odvojena opciona alata za selidbu.
- Manifest za izgradnju, deterministički ZIP-ovi, kontrolne sume i GitHub Releases umesto novih binarnih paketa u Git istoriji.
- Uputstva za instalaciju, razvoj, strukturu, pitanja, bezbednost i objavljivanje; proširen obrazac za nove igre.
- Automatske provere tajni, sintakse, regresija i integracije u izolovanom WordPressu.
- Usklađen stable tag Srbije na dlanu; javno raspoloživi produkcioni UI fajlovi Vukovog veza vraćeni uz lokalni backend.

Ovo izdanje organizuje postojeći kod. Ne prenosi produkcione korisnike/pitanja i ne rešava otvoreni Google OAuth callback. Detalji i granice provere su u [STATUS.md](docs/STATUS.md).


## Pod ključem 0.1.0 / portal 3.1.4 — 2026-12-04

- Nova neaktivna dnevna 3D igra: deterministički engine, 7 kutija / 3 vežbe, BFS, 3 jezika/pisma, obe teme, Three.js, tastatura/touch, admin verzije/JSON/raspored/pregled/prijave.
- Serverske partije, CAS i idempotentne potvrde, čuvanje stanja, gost→nalog, centralna analitika i rang-lista, privatnost/SEO/OG.
- Kompatibilni extension hookovi naloga i autorizovani test pristup u hub-u; build/CI prošireni za TypeScript i novi ZIP.
- Jedan pripremljen globalni Code Snippets stiker koristi postojeći vizuelni komponent; nema zasebnog stikera u igri.
- Produkciona instalacija i javna aktivacija nisu izvršene; test izdanje i ograničenja dokumentovani.
