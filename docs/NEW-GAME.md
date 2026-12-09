# Obrazac za novu igru i provera pre objave

Kopiraj ovaj obrazac u issue/PR nove igre. Uz svaku stavku upiši odgovor, link ili razlog zašto nije primenljiva. Igra se prvo instalira kao **Neaktivna**, zatim proverava u administratorskom test režimu i tek posle toga pušta javno.

## Ideja i pravila

- [ ] Naziv, stabilan slug, kategorija i kratko objašnjenje u jednoj rečenici.
- [ ] Kome je namenjena i šta igrač treba da uradi? Koliko traje jedna partija?
- [ ] Broj pitanja/pokušaja, kriterijum tačnosti i ponašanje za prazan/neispravan unos.
- [ ] Formula bodovanja na skali 0–100. Koliko vredi tačan odgovor, greška i trag? Objasniti granice i zaokruživanje.
- [ ] Jedan dnevni izazov, isti za sve, datum po Europe/Belgrade. Šta se događa sa otvorenom partijom u ponoć i tokom promene letnjeg vremena?
- [ ] Jasno odvojen režim vežbe ako postoji; vežba i admin test ne ulaze u dnevnu statistiku.
- [ ] Posle čuvanja prihvaćenog poteza javne dnevne partije pozvati WordPress akciju `dnevne_igre_daily_round_activity` sa ključem igre, stabilnim ID-jem partije, datumom izazova, indikatorom završetka i potvrđenim poenima. Pregled i inicijalizacija bez poteza ne emituju ovaj događaj. Postojeće administratorske alate navesti kroz `admin_pages` u registraciji igre.
- [ ] Rezultat posle osvežavanja, zatvaranja taba i ponovne posete. Nema druge dnevne partije za isti identitet običnim osvežavanjem.

## Pitanja i izvori

- [ ] Dovoljno urednički pregledanih izazova. Koji je period bez ponavljanja?
- [ ] Za svaki izazov: pitanje, tačan odgovor, različite netačne opcije, trag, objašnjenje, izvor i datum provere.
- [ ] Zanimljivost na kraju, kada odgovara igri. Jasno objašnjen odgovor umesto samo „tačno/netačno“.
- [ ] Prava na slike, portrete, fontove i podatke; lokalni fajlovi, autorstvo i licence.
- [ ] Privatna administracija za dodavanje i uređivanje, nacrt/odobreno, validacija i pregled.
- [ ] Već započeta dnevna partija koristi sačuvan sadržaj. Šta ako nema dovoljno odobrenih pitanja?

## Identitet i navigacija

- [ ] Logo u headeru i footeru, favicon, zasebna share slika i čitljive varijante za obe teme.
- [ ] Meni sa potrebnim stavkama; na Vukovom vezu, Oku kustosa i Tragu krune bez dodatne stavke „Dnevne igre“ gore.
- [ ] Obavezan zajednički **stiker sa linkom ka Dnevnim igrama** na svakom ekranu. Dodaje se jednim globalnim code snippetom na nivou sajta, bez zasebnog dodatka ili kopiranja u pojedinačne igre; globalni uvoz i provera su opisani u [uputstvu](SITE-SNIPPETS.md). Desktop varijanta sa tekstom, mobilna kompaktna; ne sme prekriti odgovor, dugme ili fokus.
- [ ] U footeru kontakt, politika privatnosti i potpis **cvjetan.dev** sa linkom. Na mobilnom potpis levo, u toku footera; stiker ostaje zaseban element.
- [ ] Uvod kratak i smislen; igrač odmah vidi igru kada je to dogovoreni tok.

## Tok i izgled

- [ ] Jasno šta je trenutno pitanje, šta je izabrano i da li je odgovor prihvaćen.
- [ ] „Sledeće pitanje“ odmah ispod odgovora i desno kada raspored dopušta. Bez udaljene fiksirane akcije preko sadržaja.
- [ ] Trag je sekundarno dugme sa vidljivom cenom pre otvaranja. Cena se naplaćuje jednom; otvoren trag ostaje čitljiv.
- [ ] Nema duplih brojača napretka ni nepotrebnih start ekrana.
- [ ] Zanimljiv loader, prikaz greške i ponovni pokušaj bez gubitka partije. Kod ćilima smer učitavanja sleva nadesno.
- [ ] Mobilni prikaz 320, 360, 390 i 430 px; zatim tablet i desktop. Bez horizontalnog skrola, odsečenih opisa i preklapanja stikera.
- [ ] Tastatura, vidljiv fokus, čitljiv kontrast, čitač ekrana i `prefers-reduced-motion`.
- [ ] Tamna i svetla tema; prelazak teme ne kvari fokus, sadržaj ili bodove.

## Rezultat, analitika i nalozi

- [ ] Završni ekran: poeni, objašnjenje, deljenje bez spojlera, sledeći dnevni izazov i sačuvan rezultat.
- [ ] Histogram u procentima po deseticama 0–9 … 90–100, naglašena korisnikova grupa, boje konkretne igre. Bez linija proseka/ličnog skora i bez brojača završenih partija u javnoj kartici.
- [ ] Poređenje smislenim tekstom „Osvojio si više poena od X% ostalih igrača.“ Bez sopstvenog rezultata u poređenju; poruka kada još nema podataka.
- [ ] Admin analitika: započeto, završeno, stopa završetka i zbirni rezultati. Jedna partija se ne broji više puta pri osvežavanju, paralelnim zahtevima ili prijavi gosta.
- [ ] Prijava i rang-lista samo gde su potrebne. Za Srbiju na dlanu: završiti kao gost, prijaviti se i odmah videti prenet rezultat bez ponovnog ulaska u igru.
- [ ] Test podaci jasno odvojeni; stvarna analitika i rang-lista bez izmišljenih igrača.

## Tehnika i bezbednost

- [ ] Zaseban dodatak u `plugins/`, unos u `plugins.json`, verzija i dokumentovano povezivanje sa hub-om.
- [ ] Server proverava odgovor, cenu traga, redosled, identitet i datum. Tačni odgovori ne stižu prerano klijentu.
- [ ] Zaštita od duplog zahteva, dva taba, paralelnog početka, dvostrukog traga i tuđe partije.
- [ ] Administrativne izmene zahtevaju odgovarajuća ovlašćenja i nonce; validacija ulaza i escape izlaza.
- [ ] Privatni API i nalozi bez deljenog keširanja. Tajne van Git-a, logova i ZIP-ova; bez izvoda korisničke baze.
- [ ] Aktivacija/ažuriranje ne dupliraju stranice, čuvaju partije i imaju plan migracije/povratka.
- [ ] Statusi neaktivna/test/aktivna štite i direktnu stranicu i API, sa proverom odjavljenog posetioca.

## SEO i puštanje

- [ ] Naslov, jedinstven prirodan SEO opis, canonical, Open Graph/Twitter oznake i share slika za igru.
- [ ] Relevantne ključne reči koriste se prirodno u naslovu, objašnjenju i tekstu; bez nabrajanja i pretrpavanja. `meta keywords` nije cilj sam za sebe.
- [ ] Probne/admin stranice ne indeksiraju se. Google može sam izabrati drugačiji snippet i promena opisa nije trenutna.
- [ ] Katalog: opis, kategorija, podrazumevani redosled, izdvojene igre, link i status.
- [ ] Prošli CI, instalacija iz objavljenog ZIP-a na test sajtu i ručni pregled svih tokova. Navesti uređaje i stvarne rezultate.
- [ ] Verzija, beleške izdanja, kontrolne sume, privatna rezerva i plan povratka pre produkcionog ažuriranja.
