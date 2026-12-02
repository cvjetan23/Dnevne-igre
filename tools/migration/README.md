# Opcioni alati za selidbu

Ovi dodaci su odvojeni od redovne instalacije igara i nemaju upisane podatke za pristup.

- `dnevne-igre-prenos` daje administrativne funkcije za proveru i prenos podešavanja, igrača i njihovog napretka između instalacija. Izlaz izvoza može sadržati mejlove, hash-eve lozinki i stanje sesija, pa se tretira kao privatna rezervna kopija i nikada ne objavljuje. Njegove REST rute proveravaju korisnička ovlašćenja. Pre upotrebe pregledaj konkretne rute u izvoru i radi sa privatnom rezervnom kopijom.
- `dnevne-igre-preusmerenja` čuva podršku za preusmeravanje starih putanja. Proveri odredišni domen i svaku putanju na test instalaciji pre uključivanja.

```sh
python3 tools/build.py --include-migration
```

Napravljeni ZIP-ovi se po potrebi nalaze i u zajedničkom Release-u. Ne aktivirati ih samo zato što su preuzeti uz igre. Selidba korisnika i produkcionih baza nije deo ovog izdanja; eksporti, privremene prijave i rezultujući privatni fajlovi ne dodaju se u javni Git. Posle završetka selidbe ukloni alat koji više nije potreban.
