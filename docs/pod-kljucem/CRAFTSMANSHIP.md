# Kutije i mehanizmi 0.3.0

Ovo je nadogradnja postojećeg Pod ključem dodatka. Rute, identitet gostiju/naloga, rang-lista, admin editor, CAS/potvrde zahteva, bodovanje, tri jezika i WebGL fallback ostaju isti. Nova nepromenljiva revizija 3 dodaje originalnu geometriju i jasnije fizičke zavisnosti. Započete revizije 1 i 2 i već izabrani datumi ostaju sačuvani.

## Deset konstrukcija

| Konfiguracija | Konstrukcija i trag | Fizička veza / otvaranje |
|---|---|---|
| Stolarev zavet | Drveni sanduk sa lastinim spojevima, vođicama i oznakama I/II | Prvi deo hoda prednje letvice otvara bočnu vođicu; bočni panel dozvoljava drugi hod, koji otkriva graničnik; izvlačenje graničnika oslobađa šarke |
| Arhivarova komoda | Dvospratna komoda, transportna vezica, šraf zadnje vođice | Makaze i šrafciger oslobađaju fioku; njen skriveni točak preko letve povlači zasun donjih vrata |
| Astrolab časovničara | Okruglo bakarno kućište, zupčasti pogon i šestolisna blenda | Zupčanik povlači letvu u istom serverskom potezu; njen usek oslobađa pločicu osigurača; osigurač dozvoljava prstenu da razmakne listove blende |
| Put kroz godove | Drvena konstrukcija sa otvorenim mesinganim kanalom | Dve ose pomeraju istu kočiju; puna mesta ploče zabranjuju prelaz, a izlazna ćelija oslobađa klin poklopca |
| Sef sa tri ograde | Metalno kućište, tri brojčanika, ograda i povezani klinovi | Gravura na poleđini daje odnos točkova; poravnanje dopušta povlačenje klinova; točkovi se ne pomeraju dok je ograda u zahvatu; vrata nose svoje točkove i ručicu |
| Relikvijar dva neba | Šestougaono kućište, dva koncentrična prstena i vođena komora | Poravnati useci dozvoljavaju klizanje pločice; skriveni osigurač oslobađa podizanje komore na tri teleskopska nosača |
| Majstorove ukrštene fioke | Stepenasta drvena komoda sa poprečnim fiokama i vođicama | Dozvoljeni zajednički položaji opisuju naizmenični hod; gornji klin postaje dostupan na kraju hoda obe fioke; otvara se zasebna gornja komora |
| Vežba: ruka | Knjiga sa drvenim povezom, slojevima listova i kopčom | Stara kratka vežba ostaje ista; korica se sada zaista otvara uz levu stranu poveza |
| Vežba: šrafciger i makaze | Radionički kovčežić, metalne trake, ručka i šarke | Ista proverena vežba sečenja vezice i odvrtanja šrafa, sa novom konstrukcijom i vidljivim detaljima |
| Vežba: čekić | Valjkasta kutija od dužica sa obručima | Utiskivanje klina oslobađa okrugli poklopac, koji se okreće oko zadnje šarke |

Ovo su diskretne digitalne konstrukcije. Geometrija i vođice objašnjavaju princip, ali nisu proizvodni CAD nacrti ili dokaz tolerancija, elastičnosti i kolizija u fizičkom prototipu. Nema slobodnog uništavanja predmeta niti simulacije mase/trenja.

## Podaci i pravila

Opcioni `construction` bira poznati oblik, završnu obradu, predmet u unutrašnjosti i urezane oznake. `visual` na delu opisuje površinu, oznaku i ograničen pomak ili rotaciju sa stvarnim pivotom. Nijedno polje ne učitava spoljni model, skriptu ili URL. `visual.cross` omogućava da vertikalno prevlačenje kočije koristi drugu osu lavirinta.

`interlocks` su implikacije `when → requires`. Proveravaju se nad **celim narednim stanjem**, nakon glavnog pomeranja i svih spojenih `effects`. Zato se letva ne može odvojeno pomeriti od zupčanika, niti brojčanik izvući iz zahvata podignute ograde. Solver i PHP/TypeScript pravila koriste iste uslove.

`channels` navodi dve ili tri ose i dozvoljene zajedničke ćelije. Koristi se za putanju lavirinta i ukrštene fioke. Ne menja značenje starih `requires`/`effects`. Validator proverava reference, početno stanje, granice kretanja i dokaz rešivosti. Poseban test obilazi sva dostupna stanja novih konstrukcija i proverava da iz svakog nezavršenog stanja postoji put do otvaranja.

API prikazuje samo bezbednu vizuelnu deklaraciju i potvrđene vrednosti. Privatni `interlocks`, `channels`, `requires`, rešenje i ciljno stanje ne dodaju se u javni prikaz. Vidljive gravure imaju i tekstualni ekvivalent u sklopljenom odeljku o predmetu; dodir pločice otvara komentar sa njenim oznakama.

## Prikaz i zvuk

- `src/craft.ts` dodaje proceduralne konstrukcije, prave otvore, slojevite materijale, nosače, šarke, letve, zupce, gravure i unutrašnja ležišta. Nema preuzetih fotografija/tekstura ili GLB/STL modela.
- Sopstvene teksture drveta, brušenog metala i postave koriste lokalni Canvas. Three.js RoomEnvironment daje refleksije; jedna senčena svetlost i kontakt sa podlogom čuvaju čitljivost predmeta.
- Statični delovi sa istim materijalom se spajaju. Sitni detalji ne bacaju posebnu senku. Otkrivanje jednog dela ne obnavlja celo kućište i sve materijale; skriveni delovi se isključuju i iz raycast-a.
- Završna animacija otvara stvarni zatvarač, otkriva obloženu unutrašnjost i podiže artefakt na postolju. Kamera blago menja ugao da pokaže komoru; korisnički unos prekida automatsko kretanje. Rezultat više ne odvodi pogled sa otvaranja.
- Kratko odbijanje blokiranog dela vraća se na potvrđeno stanje. Ne predstavlja logički potez. Reduced motion isključuje ljuljanje i trajanje animacije.
- Web Audio sintetiše drvo/metal, zupce, sečenje, udar i završni zvuk. Zvuk je opcion i podrazumevano isključen. `pk-sound` pamti samo lokalni izbor; nema snimanja mikrofona ili audio zahteva ka trećoj strani.

## Održavanje

Povećati `version` pri promeni geometrije ili pravila objavljene konfiguracije. Za sasvim novu konstrukciju dopuniti validator/JSON šemu, `Construction` tip i renderer, uz provere stanja i vizuelni pregled zatvorene/otvorene komore. Ne prepisivati postojeću reviziju i ne menjati započete snapshot-e.

Provere: `logic.php`, `engine.ts`, `mechanics.php`, `integration.php`, `ui.cjs`, `fallback.cjs`, `models.cjs`. Browser provere su namenjene samo izdvojenom lokalnom WordPressu. `models.cjs` traži privatni `PK_ADMIN_JSON`, `PK_VECTORS` iz `logic.php --vectors` i opciono `PK_ARTIFACTS` za slike. Koristiti nov probni nalog ili obrisati samo njegove lokalne test scope-ove; ne menjati produkcione rezultate.

[Istraženi izvori i odluke o licencama](SOURCES.md).
