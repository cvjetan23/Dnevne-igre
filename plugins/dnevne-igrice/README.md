# Dnevne igre — zajednički portal

Zajednički katalog, admin panel **Naše igre**, statusi, analitika, kontakt forma i mejlovi. Povezuje domaće igre filterom `dnevne_igre_native_games` i održava zbirne dnevne rezultate. Pitanja i rezultati produkcije nisu deo izvornog koda.

Instalacija, testovi i objavljivanje: [glavno uputstvo](../../README.md). Verzija paketa uzima se iz zaglavlja glavnog PHP fajla i proverava kroz `plugins.json`. Ne unositi privatnu konfiguraciju ili izvoz korisnika u ovaj direktorijum.

Zajednički nalozi: [podešavanje i tokovi](../../docs/PLAYER-ACCOUNTS.md).

U WordPressu otvori **Dnevne igre → Naše igre → Klikovi iz kataloga** za pregled po igri i autoru. Izaberi današnji dan, poslednjih 7 ili 30 dana. Izveštaj obuhvata otvaranje kartica i dugme „Zaigraj nasumično“. Isti pregledač se broji jednom po igri u izabranom periodu, a svaki klik se dodaje zbiru. Beleženje počinje instalacijom 3.1.5. Zbirni izveštaj o započetim i završenim partijama naših igara dostupan je u „Igre i analitika“.
