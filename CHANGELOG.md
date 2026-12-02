# Beleške repozitorijuma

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
