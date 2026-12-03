# Srbija na dlanu

Pet geografskih igara deli mapu, fond, naloge, napredak i rang-listu: okruzi, opštine, gradovi i naselja, reke i planine. Svaka ima zaseban unos i status u zajedničkom admin panelu. Izvori i licence su u priloženim `SOURCES.md`, `DATA-LICENSE.md`, `FLAGS.md` i `EXPLORE-SOURCES.md`.

Postojeća pojedinačna uputstva ostaju uz dodatak, a prethodni razvojni zapis je u `docs/archive/srbija-na-dlanu/`. Za aktuelne putanje graditelja i testova koristi dokumentaciju zajedničkog repozitorijuma. Prijava/registracija i rang-lista pripadaju ovom dodatku. Google Identity Services u verziji 4.4.0 koristi POST tok i serversku proveru tokena, uz poseban admin ekran. [Podešavanje](../../docs/GOOGLE-IDENTITY.md). Stvarna Google autorizacija proverava se zasebno od lokalnih simulacija.

Instalacija, testovi i objavljivanje: [glavno uputstvo](../../README.md). Verzija paketa uzima se iz zaglavlja glavnog PHP fajla i proverava kroz `plugins.json`. Ne unositi privatnu konfiguraciju ili izvoz korisnika u ovaj direktorijum.

Zajednički nalozi: [podešavanje i tokovi](../../docs/PLAYER-ACCOUNTS.md).
