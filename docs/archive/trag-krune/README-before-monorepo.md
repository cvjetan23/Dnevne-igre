# Trag krune

Dnevna WordPress igra o srpskim vladarima. Prvo pitanje prikazuje istorijski portret, a naredna četiri se odnose na vladara sa njega.

## Instalacija

1. Instaliraj ili ažuriraj dodatak iz ZIP-a preko **Dodaci → Dodaj novi → Otpremi dodatak**. Prva instalacija kreira stranicu na adresi `/trag-krune/` i postavlja igru na **Neaktivna**. Ažuriranje koristi istu stranicu i zadržava izabrani status.
2. U **Dnevne igre → Trag krune – pregled** otvori administratorsku partiju. Pregled ima istog vladara kao javna igra tog dana i čuva partiju odvojeno. Dugme **Pokreni probnu partiju iz početka** resetuje današnji pregled za tvoj administratorski nalog.
3. Javna adresa i API postaju dostupni kad u **Dnevne igre → Naše igre** izabereš **Aktivna**. Zajednički dodaci Dnevne igre (2.1.2 ili noviji) i Dnevne igre – prečica obezbeđuju panel, analitiku, dnevni grafikon i stiker.

## Popunjen obrazac

| Stavka | Trag krune |
|---|---|
| Tok igre | Stranica odmah otvara pitanje sa portretom. Zatim slede četiri pitanja o istom vladaru. Svako pitanje ima četiri opcije, trag i kratko objašnjenje posle izbora. |
| Rezultat | Jedan izbor po pitanju. Tačan odgovor vredi 20 poena, pogrešan 0. Prvo otvaranje traga na pitanju oduzima 5 poena. Skrivanje i ponovno otvaranje istog traga je besplatno. Ukupan rezultat je od 0 do 100 poena. |
| Dnevni izazov | Jedna partija po pregledaču sa kolačićem. U ponoć po vremenu u Beogradu stiže novi vladar. Trenutni fond se rotira kroz 16 vladara. |
| Prekinuta partija | Server vraća poslednje pitanje, prihvaćeni odgovor ili konačan rezultat. Tabovi dele stanje. Ako u otvorenoj partiji prođe ponoć, prikazuje se veza za osvežavanje i novi izazov. |
| Igrač | Pristup javnoj igri je bez naloga. Završetak prikazuje lični rezultat, dnevni prosek, raspodelu stvarnih rezultata i poređenje sa ostalim završenim partijama. Deljenje izostavlja rešenje. |
| Pisma i tema | Srpski na latinici i ćirilici, svetla i tamna tema. Originalni dvoglavi orao u heraldskom stilu, obavezna oznaka cvjetan.dev desno u podnožju i kružna promena teme. |
| Povratak u katalog | Obavezan zajednički stiker Dnevne igre uz desnu ivicu na računaru, kao ikonica dole desno na telefonu i sa pozivom „Zaigraj još igara“ na završetku. |
| SEO i deljenje | Kanonska adresa igre, naslov i meta opis za dnevni kviz o srpskim vladarima, zaseban favicon i slika za deljenje 1200 × 630 px. |
| Analitika | Partija počinje prvim prihvaćenim odgovorom ili prvim otvorenim tragom. Završetak koristi isti identifikator i beleži konačne poene za poređenje. Sama poseta stranici ne ulazi u statistiku. |
| Privatnost | Izbor teme i pisma čuva se lokalno. Potpisani kolačić razlikuje pregledače, a baza igre čuva datum, korak, odgovore i otvorene tragove do 30 dana. Administratorska partija je odvojena i izuzeta iz analitike. |
| Sadržaj i ispravke | Pitanja i izvori portreta su u `includes/rulers.php`, a zanimljivosti sa izvorima u `includes/ruler-facts.php`. Veza „Kontakt“ vodi na zajedničku formu za prijavu greške. Sačuvani dnevni izazov ostaje dosledan tokom tog dana. |

## Portreti

Datoteke su sa Wikimedia Commons i na stranicama izvora označene kao javni domen. Igra isporučuje optimizovan WebP i vezu do izvora na ekranu sa rezultatom.

| Vladar | Izvor |
|---|---|
| Stefan Dušan | [Freska iz Lesnova](https://commons.wikimedia.org/wiki/File:Serbian_Emperor_Stefan_Du%C5%A1an.jpg) |
| Stefan Nemanja | [Kraljeva crkva u Studenici](https://commons.wikimedia.org/wiki/File:Svsimeon.jpg) |
| Kralj Milutin | [Ktitorski portret, Gračanica](https://commons.wikimedia.org/wiki/File:Milutin_Gracanica_ktitor_lik.jpg) |
| Stefan Dečanski | [Ktitorski portret, Visoki Dečani](https://commons.wikimedia.org/wiki/File:Stefan_Decanski_ktitor.jpg) |
| Stefan Uroš V | [Freska iz Psače](https://commons.wikimedia.org/wiki/File:UrosV.jpg) |
| Lazar Hrebeljanović | [Freska iz Ljubostinje](https://commons.wikimedia.org/wiki/File:Lazar_Hrebeljanovic.jpg) |
| Stefan Lazarević | [Freska iz Manasije](https://commons.wikimedia.org/wiki/File:Despot_Stefan_Lazarevi%C4%87,_Manasija.jpg) |
| Đurađ Branković | [Esfigmenska povelja iz 1429.](https://commons.wikimedia.org/wiki/File:%C4%90ura%C4%91_Brankovi%C4%87,_Esphigmenou_charter_(1429).jpg) |
| Stefan Prvovenčani | [Freska iz Mileševe](https://commons.wikimedia.org/wiki/File:Stefan_the_First-Crowned,_fresco_from_Mile%C5%A1eva.jpg) |
| Stefan Vladislav | [Detalj ktitorske freske iz Mileševe](https://commons.wikimedia.org/wiki/File:Fresco_of_Stefan_Vladislav,_Mile%C5%A1eva,_edited_%28cropped%29.jpg) |
| Stefan Uroš I | [Freska iz Sopoćana](https://commons.wikimedia.org/wiki/File:Stefan_Uro%C5%A1_I,_Sopo%C4%87ani.jpg) |
| Stefan Dragutin | [Ktitorska freska iz Arilja](https://commons.wikimedia.org/wiki/File:Stefan_Dragutin,_Arilje_%28cropped%29.jpg) |
| Vukašin Mrnjavčević | [Freska iz Psače](https://commons.wikimedia.org/wiki/File:King_Vuka%C5%A1in,_Psa%C4%8Da.jpg) |
| Marko Mrnjavčević | [Freska iz Markovog manastira](https://commons.wikimedia.org/wiki/File:Marko_Mrnjavcevic.JPG) |
| Stefan Branković | [Detalj Esfigmenske povelje](https://commons.wikimedia.org/wiki/File:Stefan_Brankovi%C4%87,_Esphigmenou_charter_%281429%29.jpg) |
| Lazar Branković | [Detalj Esfigmenske povelje](https://commons.wikimedia.org/wiki/File:Lazar_Brankovi%C4%87,_Esphigmenou_charter_%281429%29.jpg) |

Za pitanja su korišćeni pregledi vladavina, podaci o zadužbinama i opisi istorijskih izvora. [Na čelu Srbije](https://www.predsednik.rs/lat/predsednik/na-celu-srbije) · [Srpsko zadužbinarstvo](https://www.srpskozaduzbinarstvo.rs/lat/zaduzbinari/stefan-nemanja.html) · [Manastir Manasija](https://manastirmanasija.rs/en/despot-stefan) · [Smederevska tvrđava](https://srpskispomenici.rs/lat/spomenik/smederevska-tvrdjava/)

## Integracija

- `trag-krune.php` koristi postojeću stranicu, filter `dnevne_igre_native_games` i stanja objave u kontrolnoj tabli.
- `includes/daily.php` određuje datum, čuva dnevni izazov, proverava odgovore i izračunava bodove. Jedinstveni ključ sprečava ponovni početak iste partije, a ažuriranje sa brojem revizije sprečava dvostruke odgovore i naplatu traga u dva taba.
- `includes/rulers.php` sadrži fond vladara i pitanja. Prvi odgovor u svakom unosu označava rešenje, a server meša opcije kada sačuva dnevni izazov.
- `includes/ruler-facts.php` povezuje portrete sa zanimljivostima i izvorima. Zanimljivost je dostupna i za sačuvane izazove iz ranijih verzija.
- `templates/page.php` i `assets/game.{css,js}` prikazuju postojeći dizajn i zajedničku prečicu Dnevne igre. API vraća trenutno pitanje, otkriva trag kada je naplaćen i daje tačan odgovor posle potvrde izbora.

## Izvršene provere

- Lokalni WordPress potvrdio je svih 16 dnevnih izdanja, 80 pitanja, četiri različite opcije po pitanju i zanimljivost sa izvorom za svakog vladara.
- U Chromiumu su provereni administratorski pregled, javna partija, nastavak posle osvežavanja, odbijanje zahteva prethodnog dana i otvaranja pitanja mimo redosleda.
- Dva istovremena početka vratila su istu partiju. Dva istovremena različita odgovora na isto pitanje vratila su jedan prihvaćen odgovor. Ponovni početak posle rezultata vratio je sačuvani rezultat.
- Zajednički panel je posle dve započete i jedne završene javne partije prikazao tačno te brojeve. Administratorska partija izuzeta je iz analitike.
- Provereni su tastatura, tema, stiker i raspored na širinama 320, 390, 820 i 1400 px, kao i deljenje rezultata bez imena vladara.
- U verziji 1.1.0 provereni su automatsko otvaranje pitanja, jedna naplata traga u dva taba, rezultat 90/100 posle dva traga, dnevni prosek 75/100 za rezultate 60 i 90 i čuvanje starih partija pri nadogradnji.
- U verziji 1.2.0 provereni su dugme za trag, poravnanje sledećeg pitanja, prikaz sa i bez proseka, novi favicon, jednake nijanse kod oba orla u obe teme i prikaz zanimljivosti na već sačuvanoj partiji.
