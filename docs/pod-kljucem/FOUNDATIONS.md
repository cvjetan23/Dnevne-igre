# Osnova za projektovanje zagonetki u Pod ključem

Istraživanje i provera od 7. decembra 2026. Polazište je Pod ključem 0.5.0. Dobra kutija daje igraču priliku da vidi koji deo drži sledeći, da tu pretpostavku proveri i da otvaranjem otkrije novu unutrašnju vezu. Geometrov instrument to radi u dva sloja. Spoljašnji klinovi i prsten najpre oslobađaju uložak. Tek kada izađe iz kućišta, uložak otkriva smisao svog zasebnog poklopca.

## Šta preuzimamo iz izvora

| Izvor | Šta pokazuje | Kako se koristi u Pod ključem |
|---|---|---|
| **DIY Puzzles** | Autor japanske kutije meri delove kao umnoške debljine materijala `T`. Empirijski je otvorio kutiju u osam poteza, iako je očekivao više. U *Puzzler*-u slične površine zaklanjaju jedan panel sa stvarnim držačima. | Veži mere istog spoja za zajedničke parametre i izračunaj najkraći put iz stvarnih pravila. Slične površine mogu da sakriju spoj, uz trag po kome igrač razlikuje funkcionalnu ručicu od ukrasa. Pregledani su članci i javni opisi planova. [Japanska kutija](https://diypuzzles.wordpress.com/2015/04/02/japanese-puzzle-box/) · [Dragon](https://diypuzzles.wordpress.com/2015/04/14/dragon-puzzle-box/) · [Puzzler](https://diypuzzles.wordpress.com/2015/02/28/puzzler-puzzle-box/) |
| **Bruce Viney** | *Brown Slidey* koristi dve ravni međusobno uvučenih blokova, a *Green Slidey* povezuje klinove i žlebove. Katalog za obe ističe da je vraćanje teže od vađenja. Kod *Cubey 2* simetrične strane otežavaju razlikovanje povratnog i naprednog hoda. | Nacrtaj zatvaranje zajedno sa otvaranjem. Daj površinama orijentire poput vidljivog spoja, različitih graničnika ili prirodne oznake, tako da igrač prepozna položaj koji je upravo promenio. [Besplatni katalog, str. 6, 10 i 14](https://brucevineywoodenpuzzles.wordpress.com/wp-content/uploads/2022/01/bruceviney_free-1.pdf) |
| **Craftsmanspace** | Preseci drvene kutije odvajaju lastin spoj koji vodi poklopac od useka i opružnih osigurača koji ga zadržavaju. U kugličnoj kutiji prvi džep je dostupan ranije, a kuglica sprečava pomeranje dela do drugog džepa. | U preseku prikaži čime je deo vođen, gde se vidi zapreka i čime je oslonjen na kraju hoda. Unutrašnju pregradu koristi kad uvodi novu fizičku zavisnost. Kod digitalne kuglice zabeleži nagib predmeta i položaj kuglice kao igračev potez, odvojeno od obilaska kamerom. [Drvena kutija](https://www.craftsmanspace.com/free-projects/wooden-puzzle-box-plan.html) · [Kuglična kutija](https://www.craftsmanspace.com/free-projects/ball-puzzle-box-plan.html) |
| **Karakuri Creation Group** | *Bad Radio* koristi igraču poznatu namenu predmeta kao trag. Na *Small box: gravity* autor navodi da je trag u dizajnu gornje ploče. Zvanični pregled opisuje klizanje, naginjanje i druge radnje koje proizlaze iz samog oblika. | Osnovna radnja treba da liči na upotrebu predmeta. Za novi instrument, igrač prvo prepoznaje skalu, uložak ili oslonac koji može da ispita. Smišljamo sopstvene predmete, oblike i prenose. [Pregled](https://karakuri.gr.jp/en/about-karakuri/) · [Bad Radio](https://karakuri.gr.jp/en/products/p-17-2/) · [Small box: gravity](https://karakuri.gr.jp/en/products/os-26-2/) |
| **Puzzle Box World** | Opis tradicionalnih kutija prikazuje kako mali hod jedne strane delimično oslobađa drugu, a na kraju se oslobađa poklopac. Izrada intarzije i poravnanje njenih linija sa spojevima menjaju koliko se klizač lako primeti. | Kada igra traži da se kutija okrene, sledeća strana treba da otkrije nov dokaz, na primer kraj istog zasuna. Šara može da prikrije ivicu dok je kutija zatvorena, a da nakon pomeranja napravi razumljiv prekid. [Kretanje panela](https://puzzleboxworld.com/pages/about-measurements-of-japanese-puzzle-boxes) · [Izrada intarzije](https://puzzleboxworld.com/pages/making-of-japanese-puzzle-boxes) |
| **Printables** | *Print-in-Place Twisty Puzzle Box* odvaja pokretne površine fizičkim zazorom i prikazuje poravnanje indikatora i prihvata. U *Russian Doll Maze Puzzle Box* spoljna kućišta kriju sledeće rasklopive slojeve. Mere za štampanje pripadaju konkretnim modelima. | Odredi zazor za svaki put kretanja i proveri ga na celoj putanji. Novi sloj treba da promeni vrstu odluke koju igrač donosi. Lepo je da se otvori prostor u kom se sada vidi zašto je prethodni potez bio potreban. [Twisty](https://www.printables.com/model/345982-print-in-place-twisty-puzzle-box) · [Russian Doll Maze](https://www.printables.com/model/12138-russian-doll-maze-puzzle-box) |
| **RevK PuzzleBox** | Izvor na Codebergu prvo formira prolaze na mreži namotanoj oko cilindra. Odvojeni parametri upravljaju složenošću, zidom i zazorom. Generator pre crtanja prolaza bira ulaz na osnovu dosegljive putanje. | Za lavirint je jedna lista prolaza najbolji ulaz i za dozvoljena stanja i za geometriju kanala. Generisane varijante mogu da posluže kao kandidati za urednički izbor. Zaključan dnevni izazov dobija konkretnu sačuvanu konfiguraciju. [Projekat i licenca GPLv3](https://codeberg.org/RevK/PuzzleBox) · [Izvor generatora](https://codeberg.org/RevK/PuzzleBox/src/branch/master/puzzlebox.c) |
| **PuzzleCAD** | U primeru *Half Hour* odvojeni su raspored zapremina, uvučenost površina i obaranje ivica. Uvučenost dve susedne površine se sabira u stvarni zazor. Uvoz iz BurrTools-a pokazuje korist od iste definicije delova za proveru i model. | Vođicu i njen klizač opisujemo zajedničkim merama. Završna obrada menja izgled, dok zapremina za proveru zadržava izračunati oblik. Za nov sklop crtamo sopstvene delove. [Vodič za modelovanje](https://www.puzzlehub.org/tutorials/puzzle-modeling) · [Licence biblioteke i modela](https://github.com/aaron-siegel/puzzlecad/blob/master/LICENSE) |

U poglavlju o šestodelnim slagalicama Stewart Coffin razlikuje broj sastavljanja od zanimljivosti sastavljanja. Posebno je koristan njegov opis slagalica kod kojih se delovi više puta pregrupišu pre prvog vađenja. Za našu igru to znači da uz ukupni optimum beležimo kada se otkriva sledeći sloj, da li postoji veza koju treba razumeti i koliko detenti daju igraču povratnu informaciju. Broj potrebnih poteza meri dužinu, a težinu proveravamo igranjem sa ljudima koji ne znaju rešenje. [The Puzzling World of Polyhedral Dissections, poglavlje 5](https://www.puzzleworld.org/PuzzlingWorld/chap05.htm)

Za DIY Puzzles koristio sam javne članke i opise deljenih datoteka, jer Box ograničava direktno preuzimanje ta dva PDF-a. Pregled tehničkih preseka oslanja se na nacrte Craftsmanspace-a.

Skice, priče i 3D delovi za Dnevne igre nastaju od nule na nivou konstrukcije. Načela prenosa, zahvata i tolerancije koristimo kao tehničke reference. Prava proveravamo po konkretnoj datoteci. Craftsmanspace planovi i modeli uz PuzzleCAD nose `CC BY-NC-ND 3.0`, dok sama biblioteka PuzzleCAD koristi MIT. Na Printables-u licenca može da se razlikuje po modelu i preradi. [Evidencija izvora i licenci](SOURCES.md) · [Obaveštenje Karakuri grupe](https://karakuri.gr.jp/en/notice2609/)

## Šta je pokazala proširena provera 0.5.0

Test sada obilazi graf mogućih poteza koristeći postojeći engine. Za položaje dostupne u toku igre proverava i put do rešenja i put do početka. Prilikom provere povratka uzima u obzir i legalne izlaze iz završenog položaja, koji postoje za reset. Kontrola je nužna ako bez svih poteza te kontrole više ne postoji nijedno rešenje. To je strože od brojanja delova korišćenih u jednoj snimljenoj putanji.

| Kutija | Dostupni položaji | Najmanje poteza | Nužne kontrole | Samostalne opcione kontrole | Provereni legalni hodovi, sa resetom | Blokirani pokušaji sa potvrđenim kontaktom |
|---|---:|---:|---:|---:|---:|---:|
| Slovoslagačeva kaseta | 252 | 9 | 5 | 1 | 693 | 456 / 456 |
| Signalna škrinja | 33 | 11 | 5 | 0 | 37 | 97 / 99 |
| Geometrov instrument | 12 | 10 | 6 | 0 | 12 | 41 / 47 |

Svih 297 dostupnih položaja ima put do rešenja i put do početka. Svaki od 742 legalna hoda, uključujući hodove dozvoljene tek pri povratku iz otvaranja, proveren je u 25 položaja obuhvatnim zapreminama nosivih i zapornih delova. Ovo je uzorkovana provera digitalnog modela. Uski prorezi, sitni okovi, trenje i fizička izrada traže dodatnu vrstu provere. Lista blokiranih pokušaja odvaja prepoznate fizičke prepreke od slučajeva za pregled.

- **Signalna škrinja.** Kada je jedna ručica u položaju 3, a druga u položaju 2, spojnica pri položaju 2 već je iza kratkog zahvata poklopca. Pravila ispravno čekaju položaj 3 prema nameravanom rešenju, ali je model u ta dva slučaja ostavio prazan prolaz. U izdvojenom prototipu produžio sam mesingano uho poklopca u pravcu hoda spone, sa `0.180` na `0.404` jedinice uz pomeranje centra po osi `z` sa `0.755` na `0.885` u koordinatama poklopca. Test je tada našao kontakt u **99/99** blokiranih pokušaja i čist hod svih 37 dozvoljenih putanja. Sledeća revizija može da koristi taj zahvat posle vizuelne provere i provere dodira na otvorenom poklopcu.
- **Geometrov instrument.** Na drugom i trećem položaju izvučenog uloška prsten je odmaknut od prednjih nosača. Pravila zadržavaju oba klina i orijentaciju prstena tokom izlaženja, ali preseljeni prsten fizički je van dohvata postojećih čepova. Tu nastaje šest nepotvrđenih kontakata. Za narednu konstrukciju uz bajonet predvidi zaseban vođeni ključ koji zadržava orijentaciju uloška kroz ceo izlaz i ramena uloška koja pri izvlačenju preuzimaju blokadu povratka klinova. Tu vezu treba proveriti pri oba kraja hoda i u srednjem položaju, pre ukrašavanja kućišta.

Ove provere su izvršene nad izvorom i probnim modelom. Objavljeni WordPress paket 0.5.0 zadržava svoju geometriju i konfiguracije.

## Kako projektujemo sledeću kutiju

1. **Počni od predmeta i unutrašnjosti.** Odredi šta čuva, gde je ležište i koji pokret može da otkrije njegov sadržaj. Kod Geometrovog instrumenta kompas leži u ulošku, pa je prirodno da ga izvučemo i podignemo njegov unutrašnji poklopac.
2. **Nacrtaj lanac uzroka.** Za svaki deo upiši šta ga vodi, šta ga zadržava i šta se oslobađa nakon njegovog hoda. Ucrtaj zatvoren položaj, položaj u kom prihvat tek napušta prepreku i otvoren položaj. Ako neki predmet zaklanja spoj, osmisli kako igrač razume da je taj deo zaklonjen i gde može da vidi drugi kraj.
3. **Spoji stanja sa merljivim kontaktom.** Piši pravilo pored parova delova koji se dodiruju. Za blokadu koja postoji samo između dva zadržana položaja koristi uslov samog prelaza, kao kod proreza kroz koji prolazi sonda kasete. Za blokadu koja traje kroz više položaja čuvaj uslov zauzetog prostora i proveri povratni smer.
4. **Najpre složi jednostavan model.** Prikaži telo, nosače, osovine i zapreke jasnim razlikama u materijalu. Vodi računa da nosač pripada kućištu, a spojnica svom pokretnom delu. U ovoj fazi proveri zazore, krajnji zahvat i redosled povratka. Dovrši obradu, gravure, otpor i zvuk kada je vidljivi prenos stabilan.
5. **Odigraj celu putanju u pregledaču.** Proveri da korisnik može da čita trag i da prstom dohvati kontrolu na stvarnom modelu. Prođi rešavanje od početka, jedan namerni pogrešan pokušaj, nastavak posle njega i ponovno zatvaranje. Pitaj probnog igrača gde je video razlog za sledeći potez. Zapamti mesto na kom je počeo da klika nasumično.

```mermaid
flowchart LR
    A[Viljuška se pomeri u stranu] --> B[Otvara put dvama klinovima]
    B --> C[Klinovi izlaze iz prstena]
    C --> D[Prsten poravnava uha sa uspravnim prolazima]
    D --> E[Uložak na šinama izlazi ispod kućišta]
    E --> F[Poklopac uloška dobija prostor za zamah]
```

Karton konstrukcije može da stane na jednu stranu. Upiši cilj i nagradu, a zatim ponovi tabelu za svaki deo koji nešto pokreće ili zaustavlja. Za primer, unutrašnji poklopac instrumenta ima sledeći karton.

| Na kartonu | Primer dela |
|---|---|
| Deo i namena | Poklopac zatvara ležište kompasa. Njegova šarka putuje sa uloškom. |
| Nosač, osa, hod i krajnji oslonac | Zadnja osovina na ulošku. Luk između zatvorenog i podignutog položaja. Put najviše prednje ivice određuje potreban slobodan prostor. |
| Uslov i fizički par koji zadržava pokret | Uložak pre poslednjeg položaja. Gornja ivica poklopca nailazi na donju stranu kaveza kućišta. |
| Vidljiv trag | Šav male korice i njena ručica ulaze u vidno polje kako uložak izlazi. |
| Povratak | Najpre se spušta mala korica. Tek tada uložak može nazad kroz okvir. |
| Proba | Pokušaj podizanja u pretposlednjem i poslednjem položaju. Provera čistog luka šarke i dostupnosti ručice u uskoj sceni. |

## Delovi koje vredi ponovo koristiti

| Veza | Gde je već proverena | Šta treba zadati u novom sklopu |
|---|---|---|
| Klizač, vođica i graničnik sa zadržanim krajem | Fioka kasete i uložak instrumenta | Osa i dužina hoda, preseci vođice i preostali zahvat na krajnjem položaju. |
| Zasečena prepreka i prolaz sonde | Slogovi Slovoslagačeve kasete | Otvor, trag poravnanja, granice u kojima sonda prelazi prepreku i uslov za povratak kroz isti prorez. |
| Ekscentar sa kliznim prorezom i spojnicom | Dve ručice škrinje | Ekscentričnost, dužina i smer proreza, hod spone iz ugla ručice i položaj u kom zahvat stvarno popušta. |
| Bajonet, zadržani klin i vođeni uložak | Geometrov instrument | Uha, stvarni otvori i zapreka duž punog izvlačenja. Pri projektovanju razmotri i čime prsten zadržava ugao dok se uložak vraća. |
| Kanal i zatvoreni ogranci | Put kroz godove | Jedan opis dozvoljenih ćelija i zidova, debljina sonde, trag za orijentaciju i mogućnost povratka iz pogrešnog kraka. |
| Obrtni deo izvan lanca otvaranja | Brojač kasete | Sopstvena osovina, čitljiv razlog postojanja i fizičko razdvajanje od aktivnih blokada. |

Za novu priču ili završnu obradu na istoj konstrukciji koristi **Nova verzija / dupliraj**. Za novu konstrukciju dodaj recept u `data/`, pa registruj svoj oblik i spoji ga sa postojećim vođicama i sklopovima. `PK_Recipe` generiše susedne položaje, `holds` veže zauzete položaje za uslov, a `crossing` veže uslov za određeni prelaz. `src/workbench.ts` iz istih mera pravi vidljive čvrste delove i zapremine za proveru. Server potvrđuje položaj, a `motionSteps` i renderer od njega prave hod od jednog do sledećeg detenta. Ornamenti i animacije pripadaju sloju prikaza. [Mapa postojećeg koda](WORKBENCH-RECIPES.md)

Ako menjaš stvarni hod, oslonac ili lanac blokada objavljene kutije, planiraj novu nepromenljivu reviziju i sopstvenu verziju hardvera u prikazu. Serverska partija već čuva ceo snapshot pravila. Prikaz mora da ume da izabere i odgovarajući stari sklop kada obnovi takvu partiju. U 0.5.0 geometrija je vezana za oblik i profil, pa samo povećanje broja revizije sadržaja nije dovoljno kad se menja taj hardver.

Za zasebnu igru na Dnevnim igrama ponovo koristi centralnu registraciju `dnevne_igre_native_games`, postojeći nalog, vremensku zonu dnevnog izazova i statistiku prema ugovoru platforme. Odvojeno sačuvaj njen model stanja, validne akcije i prikaz. Provere koje prolaze kroz igračevu putanju primenljive su i na zagonetke bez mehaničke kutije. [Obrazac za novu igru](../NEW-GAME.md) · [Arhitektura platforme](../ARCHITECTURE.md)

## Tri originalna pravca za prototipovanje

**Kolosečni blok.** Stari signalni uređaj sa jednim zarobljenim klizačem između dva ležišta. Poluga poravnava most, klizač putuje do druge strane i fizički zauzima mesto uslovnog osigurača. Druga poluga tada oslobađa poprečnu šipku i prednju fioku. Najvažnija proba je da most fizički blokira prenos dok je jedan kolosek prekinut. Za početak se mogu spojiti postojeći kanal, usek i fioka. Zadrška na mostu daje osnov za težinu bez ponavljanja još jednog brojčanika.

**Merna stega.** Kompaktna kutija čiji ručni točak preko navoja odmiče čeljust. Razmak oslobađa poprečno klizanje merne letve. Njen usek propušta zaporni jezičak, pa se nosač merila zatim izvlači po šini i otvara. Prvi trag je upravo zazor koji igrač vidi između čeljusti i letve. Proveri da letva zaista udara u rame čeljusti dok je stega pritegnuta, kao i da je ostala u vođici kada se otkrije merilo.

**Filmski magazin.** Plitka kaseta sa kontrolnim točkom koji pomera opružni osigurač samo kroz kratku zonu brega. Klizač tada oslobađa nosač kasete i otkriva unutrašnji graničnik. Drugi mali prsten vodi zaštitnu koricu oko tog graničnika. Vidljiva skala i položaj brega treba da objasne zašto prvi deo okreta daje samo zazor, a kasniji stvarno oslobađa osigurač. Prototip proverava hod sa stajanjem između zona i zatvaranje istim mehaničkim redosledom.

Prvi dobar kandidat je **Kolosečni blok**. Ponovo koristi proverene vođice, a glavna odluka je fizički prenos jednog osigurača preko mosta. Prototip može da počne sa tri zapremine i jednim prorezom, pre izrade spoljašnjeg izgleda. Ove skice opisuju početne ideje. Broj poteza i konačne zavisnosti određuju se tek na modelu.

## Provera tokom razvoja

```sh
npm --prefix plugins/pod-kljucem run test:workbench -- geometrov-instrument@1
npm --prefix plugins/pod-kljucem test
```

Bez ID-a provera uzima sve recepte profila `workbench-v1` iz postojećih PHP vektora. Nove konfiguracije ulaze u pregled bez izmene globalnog broja kutija. Rezultat navodi potreban broj poteza, nužne i opcione kontrole, put do rešenja i zatvaranja, uzorkovane hodove i konkretna stanja odbijenih pokušaja bez pronađene prepreke. Dozvoljen hod kroz preklop i stanje koje nema put do rešenja ili zatvaranja obaraju test. Izdvojena lista neproverenih kontakata daje konstruktoru mesta za pregled i sledeće negativne probe.

Za završni pregled koristi **Pod ključem → 3D pregled** u izolovanom WordPressu. Proveri kratke tragove, klik i povlačenje na modelu, dodir na telefonu, dostupnu tastaturnu kontrolu i povratni hod. Za potpuno novu mehaniku dodaj konkretan primer zapreke zajedno sa primerom dozvoljenog prolaza. Sačuvaj ime konstruktora, početne izvore i napomenu o tome koje su zapremine stvarno proverene.
