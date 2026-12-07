# Radioničke konstrukcije za Pod ključem

Pod ključem 0.5.0 dodaje Slovoslagačevu kasetu, Signalnu škrinju i Geometrov instrument kao tri nova zapisa revizije 1. Sve tri imaju administratorski 3D pregled i mogu da se zakažu kroz postojeći raspored. Današnji i drugi već odabrani izazovi zadržavaju svoju sačuvanu konfiguraciju. Za dan od 8. decembra 2026. bez zakazane kutije, rezervni izbor koristi krug od deset dnevnih zagonetki.

| Zagonetka | Nužni pokretni delovi | Najkraće rešenje | Fizička veza |
|---|---:|---:|---|
| Slovoslagačeva kaseta | 5 | 9 poteza | Dva sloga klize poprečno. Pravi useci propuštaju sondu kroz srebrnu vođicu. Tek kada njen rep napusti putanju poprečnog zasuna, zasun može da izvuče stablo iz džepa kasete. Kaseta izlazi u dva položaja i ostaje u vođici. Brojač otisaka ima sopstvenu osovinu i četiri položaja. |
| Signalna škrinja | 5 | 11 poteza | Osigurač oslobađa izbornu gredu. Njeni zasečeni kanali puštaju levu i desnu sponu u različitim položajima. Ekscentar svake ručice klizi u prorezu zgloba i povlači sponu stalne dužine. Dva prihvata napuštaju putanju poklopca pre otvaranja na zadnjim šarkama. |
| Geometrov instrument | 6 | 10 poteza | Viljuška oslobađa dva zadržana klina. Klinovi izlaze iz zaseka obrtnog prstena. Četvrt kruga poravnava uha sa uspravnim prolazima bajoneta. Vođeni uložak izlazi u tri položaja. Mala unutrašnja korica može da se podigne tek kada njena putanja izađe iz kaveza kućišta. |

Pravila i raspored dele postojeći engine. Optimum se dokazuje pretragom stanja. Završni prikaz koristi postepeno ubrzanje i usporavanje. Kada je sledeći potez već potvrđen, animacija ga zadržava u redu dok prethodni hod stigne do graničnika. Reset dobija niz legalnih povratnih položaja. Na primer, prvo se zatvara unutrašnji poklopac Geometrovog instrumenta, zatim se uložak uvlači, pa se prsten vraća. Podešavanje smanjenog kretanja prikazuje samo novi položaj. Predmet ostaje pričvršćen za svoje ležište, koje po potrebi putuje sa kasetom.

## Kolosečni blok, Merna stega i Filmski magazin

Pod ključem 0.6.0 dodaje tri revizije 1 prema [osnovi za projektovanje](FOUNDATIONS.md). Postojeći datumi zadržavaju dodeljene konfiguracije. Od 9. decembra 2026. još nedodeljeni datumi koriste krug od 13 kutija. Sve nove kutije mogu se otvoriti ili zakazati u postojećem WordPress adminu.

| Zagonetka | Nužne kontrole | Najkraće rešenje | Fizička veza |
|---|---:|---:|---|
| **Kolosečni blok** | 5 | 10 | Klin drži most dok je poprečen preko koloseka. Vođica se spaja tek u poslednjem položaju mosta, pa žeton prelazi na drugo ležište. Žeton nosi zasečenu letvu. Kada njen otvor dođe do zasuna, zasun izlazi iz proreza bočne fioke, a vrhom ostaje u otvoru letve. |
| **Merna stega** | 5 | 11 | Točak okreće vreteno i diže čeljust bez okretanja nje same. Čeljust napušta prvi prorez letve. Drugi prorez prima poprečni klin uloška. Zatvoreni uložak klizi po šinama i njegova korica dobija pun zamah kada izađe ispod kućišta. |
| **Filmski magazin** | 5 | 10 | Transportni klin ulazi u usek oboda točka. Prvi četvrt okreta je ravan deo brega, pa pratilac miruje. Rampa zatim podiže pratilac iz putanje zapora. Zapor se izvlači poprečno, a bočna šarka zaštite otvara traku tek kad kaseta sasvim izađe. |

Za nova tri sklopa provera obuhvata 52 dostupna položaja, 64 legalna hoda sa po 25 uzoraka i stvaran kontakt pri svih 144 odbijenih pokušaja. Uzorkovane su zapremine nosivih i zapornih delova. Posebni kinematički odnosi u modelima vezuju hod čeljusti za korak navoja, a visinu pratioca za istu krivu od koje se crta breg. [Kod modela](../../plugins/pod-kljucem/src/workshop-models.ts)

## Kako dodati sledeću kutiju

Za istraživanje mehanizama, karton konstrukcije i merljivu proveru zatvaranja koristi [osnovu za projektovanje zagonetki](FOUNDATIONS.md).

1. Izaberi obrazac koji odgovara predmetu. Dve poprečne prepreke u vođici, ekscentar sa prorezom i bajonet već imaju delove za ponovnu upotrebu u `src/workbench.ts`. Uobičajeni niz susednih položaja pravi `PK_Recipe::part`, a `holds` i `crossing` određuju gde prolaz zauzima drugi deo.
2. Za novu priču na postojećoj konstrukciji koristi **Nova verzija / dupliraj**. Promeni ID ili reviziju, naslove, opis, trag, gravure i završnu obradu. Editor proverava da raspored, hodovi, artefakt i uslovi i dalje odgovaraju montiranom sklopu. Za drugačiju geometriju uvedi novu konstrukciju u kodu i uskladi njenu definiciju i model.
3. Za nov sklop definiši položaj, osu, hod, broj položaja i blokade u `data/`. Kreiraj stvarne vođice, graničnike i otvore u modelu. `block` iz istih mera pravi vidljivi deo i zapreminu za proveru zazora. Otvori savladiv blokirani položaj u oba smera. Dodaj što korisnik na modelu može da uoči kao trag.
4. Pokreni `npm --prefix plugins/pod-kljucem test` i proveri novu kutiju kroz **Pod ključem → 3D pregled**. `tests/pod-kljucem/workbench.ts` prolazi kroz dostupna stanja, uzorkuje hodove između položaja i proverava da konkretne zabrane imaju fizičku prepreku. `tests/pod-kljucem/workbench-browser.cjs` proverava stvarne kontakte u sceni i redosled zatvaranja preko izolovanog WordPressa. Posle pregleda upiši željeni datum u **Zakazivanje**.

Geometrijska provera pokriva zapremine za nosive i zaporne delove u uzorkovanim položajima. Sitni ukrasi i učvršćenja na istom delu pregledaju se vizuelno. Nacrt za izradu fizičkog predmeta zahtevao bi dodatne provere tolerancija i materijala.

## Polazišta

- Vineyjev katalog *Brown Slidey* opisuje zadržane blokove koji prolaze jedni uz druge kroz određene položaje. Laste i poseban graničnik iz nacrta za drvenu kutiju dali su ideju da se za kasetu odvoje vođica, prorez i prihvat. [Viney katalog](https://brucevineywoodenpuzzles.wordpress.com/wp-content/uploads/2022/01/bruceviney_free-1.pdf) · [Nacrt drvene kutije](https://www.craftsmanspace.com/free-projects/wooden-puzzle-box-plan.html)
- Karakuri koristi sam predmet i njegovu svrhu kao trag. Signalna škrinja zato vezuje oznake rute za stvarni položaj proreza i koristi geometriju ekscentra i ravnog proreza za hod spone. [Karakuri](https://karakuri.gr.jp/en/about-karakuri/)
- Po odvojenim, parametarskim delovima iz PuzzleCAD-a i rotacionom zahvatu kod Twisty Puzzle Box-a napravljen je naš raspored bajoneta sa dva uha. [PuzzleCAD](https://www.puzzlehub.org/tutorials/puzzle-modeling) · [Twisty Puzzle Box](https://www.printables.com/model/345982-print-in-place-twisty-puzzle-box)

Geometrija, priče i konfiguracije pripadaju ovom dodatku. Upotrebljeni su opšti mehanički principi. [Pregled izvora i licenci](SOURCES.md)
