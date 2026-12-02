# Objavljivanje izdanja

## Verzije

Svaki dodatak zadržava nezavisnu SemVer verziju u zaglavlju i svojoj konstanti. Ako postoji `readme.txt`, uskladi i `Stable tag`. Za popravku povećaj patch, za kompatibilnu funkcionalnost minor, za nekompatibilnu promenu major. Dokumentacione izmene repozitorijuma same po sebi ne menjaju verziju svake igre.

Zajedničko izdanje označava se tagom `suite-GGGG.MM.DD`, po potrebi sa nastavkom `.1`. Tag sadrži tačan commit svih dodataka. Verzije samih dodataka ostaju u imenima ZIP-ova. Starija izdanja i istorija ostaju dostupni.

## Postupak

1. Napravi radnu granu, izmenu i pull request ka `main`.
2. Ažuriraj relevantno uputstvo i belešku u `CHANGELOG.md`. Opiši promenu šeme, bodovanja ili API-ja i način povratka kada postoji.
3. Sačekaj **Checks / check**, pregledaj diff i završi ručne provere iz obrasca za promene toka/UI-ja. CI proverava kod i test bazu; ne garantuje dostupnost produkcionog hostinga ili OAuth servisa.
4. Spoji pregledani PR, preuzmi novu `main` granu i napravi tag na provereni commit:

```sh
git switch main
git pull --ff-only
git tag -a suite-2026.12.02 -m 'Zajedničko izdanje Dnevnih igara'
git push origin suite-2026.12.02
```

5. Tag pokreće iste provere i determinističku izgradnju. Posle uspeha, workflow objavljuje GitHub Release sa sedam zasebnih ZIP-ova (pet osnovnih dodataka i dva opciona alata za selidbu) i `SHA256SUMS`. U beleške dodaj funkcionalne promene i poznata ograničenja.
6. Instalacija na WordPress je zaseban, ručni postupak. Ovaj repozitorijum nema automatski deploy niti produkcione kredencijale.

Za probno izdanje koristi tag `suite-test-*`; workflow ga objavljuje kao **prerelease**. Ne pomeraj objavljen tag i ne menjaj sadržaj postojećeg ZIP-a. Napravi novu verziju/tag za ispravku.

## Proverljivost

`tools/build.py` koristi samo odobrene putanje iz manifesta, proverava verzije, isključuje privatne tipove fajlova, ujednačava ZIP metapodatke i poredi svaki zapakovan fajl sa izvorom. Fotografije imaju proverene ulazne pakete. Jednaka verzija Python/zlib alata i jednak izvor daju jednak ZIP; CI fiksira okruženje na Ubuntu 24.04, Python 3.12. Kontrolne sume iz Release-a su merodavne za objavljene bajtove.

GitHub Actions artefakti služe proveri PR-a i imaju ograničen rok čuvanja. Za trajna preuzimanja koristi **Releases**. Opcionim alatima za selidbu nije potrebna rutinska instalacija.
