# Vukov vez

Dnevno spajanje deset starih reči i njihovih značenja. Tačan spoj donosi 10 poena, novi pogrešan spoj oduzima 5; ponovljeni isti zahtev ne naplaćuje se ponovo. Konačan rezultat je u opsegu 0–100.

Sopstveni admin meni sadrži reči, odobravanje, uvoz i dnevne izbore. Samo odobreni unosi mogu u dnevni fond. Backend i tabele su u `includes/`; početni kandidati u `data/words.php`. Interfejs koristi kartice i lokalni renderer niti; proveri mobilni raspored pre menjanja dužine definicija. Loader i animacije poštuju smanjenu pokretljivost. Proizvodni UI fajlovi usklađeni su prema javno dostupnoj verziji; granice tog poređenja su u statusu repozitorijuma.

Instalacija, testovi i objavljivanje: [glavno uputstvo](../../README.md). Verzija paketa uzima se iz zaglavlja glavnog PHP fajla i proverava kroz `plugins.json`. Ne unositi privatnu konfiguraciju ili izvoz korisnika u ovaj direktorijum.

Zajednički nalozi: [podešavanje i tokovi](../../docs/PLAYER-ACCOUNTS.md).
