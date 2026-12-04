# Arhitektura

## Granice dodataka

`plugins.json` određuje koji direktorijumi mogu da se zapakuju. Verzija svakog dodatka ostaje u njegovom WordPress zaglavlju i odgovarajućoj konstanti; graditelj proverava da se poklapaju. Zajedničko izdanje repozitorijuma povezuje tačne verzije svih dodataka.

`dnevne-igrice` održava katalog (`di_game`), privatni admin panel **Naše igre**, obrazac, statuse, analitiku, izgled mejlova i agregatne rezultate. Obavezna veza ka katalogu (stiker) dodavaće se jednim globalnim code snippetom na nivou sajta; zaseban dodatak za to je uklonjen. Zajednički snippet je pripremljen u tools/site-snippets, uz neaktivan Code Snippets uvoz; nije automatski instaliran na produkciju. Dodatak igre održava svoja pitanja, pravila bodovanja, dnevnu partiju, šablon, API i vizuelni identitet. Geografske igre ostaju zajedno jer dele veliki deo tih funkcija.

## Registracija i vidljivost

Igre se registruju filterom `dnevne_igre_native_games`; hub odvaja Srbiju na dlanu u pet igara. Proveri postojeći unos u `trag-krune/trag-krune.php` za primer metapodataka, REST namespace-a i `page_id`.

**Neaktivna**, **U testiranju** i **Aktivna** su statusi igre u hub-u i razlikuju se od aktivacije WordPress dodatka. Nova igra mora da počne kao neaktivna. Test režim služi administratoru i ne sme ulaziti u javnu analitiku. Postojeće instalacije imaju kompatibilnost sa starim podešavanjima i zadržavaju prethodni status; zato posle prve instalacije ili selidbe obavezno pregledaj sve statuse u panelu.

## Podaci i sadržaj

| Dodatak | Izvorni početni sadržaj | Uređivanje i trajno stanje |
|---|---|---|
| Trag krune | `data/`, portreti u `assets/portreti/` | `includes/content.php`, admin `includes/admin-content.php`; vladari, pitanja i dnevne partije u WP bazi |
| Vukov vez | `data/words.php` | uredničke reči, zaključani dnevni izbor i partije u tabelama dodatka |
| Oko kustosa | podaci u `game.php`, lokalne umetnine | definicije u izvoru, zaključani snimci i odgovori u `oko_rounds`, nalozi u zajedničkoj evidenciji; zaseban editor pitanja još nije uveden |
| Srbija na dlanu | `data/`, geografski fond i izvori | podešavanja i rezultati u WP bazi; sam geografski fond se održava alatima i izvorom |

Unosi iz živog editora ne ažuriraju Git automatski. U repozitorijum se mogu preneti samo pregledani izvozi pitanja bez korisnika, rezultata i pristupnih podataka. Automatski sadržaj svih igara kroz isti editor je sledeća faza, a ne završena funkcionalnost ovog izdanja.

Aktivacija treba da bude idempotentna. Deaktivacija čuva trajne podatke. Promenu šeme baze verzionisati i testirati na kopiji baze. Povratak starog ZIP-a sam po sebi ne vraća staru šemu baze.

## Analitika i rezultati

Hub prikuplja početke i završetke, a `daily-scores.php` sastavlja dnevna poređenja iz potvrđenih rezultata. Histogram ima deset grupa: 0–9, 10–19, …, 80–89 i 90–100. Udeo grupe je broj završenih partija u grupi / ukupan broj završenih partija × 100. Korisnikova grupa ima naglašenu boju igre. Poređenje izuzima sopstveni rezultat i računa strogo manji broj poena, pa izjednačenje nije pobeda nad drugim igračem. Kada nema dovoljno drugih rezultata, prikazuje se odgovarajuća poruka.

Admin dashboard ne sme biti javan. Javna dnevna statistika prikazuje zbirne podatke bez mejlova i drugih privatnih identifikatora. Probne partije i buduće demo podatke držati odvojeno od stvarnih rezultata.

## Nalozi i spoljne usluge

Portal 3.0.0 održava zajednički WordPress nalog, popup, privatni profil, omiljene i potvrđenu evidenciju dnevnih rezultata. Svaka naša igra ima posebnu rang-listu; igranje bez prijave ostaje dostupno. Detalji šeme i toka su u [PLAYER-ACCOUNTS.md](PLAYER-ACCOUNTS.md). Od verzije 4.3.0 Srbija na dlanu može koristiti **Google Identity Services** sa slanjem ID tokena kroz same-origin POST i serverskom proverom potpisa, issuer-a, audience-a, isteka i jednokratnog nonce-a. Podešava se u **Srbija na dlanu → Google prijava**. Potreban je PHP 8.0+ sa OpenSSL-om; regularne funkcije dodatka zadržavaju postojeći minimum. Za prethodni Nextend način zadržan je adapter, ali GIS ne zavisi od Nextend dodatka ni Client Secret-a. [Uputstvo i povezivanje naloga](GOOGLE-IDENTITY.md).

Mejlovi koriste WordPress slanje i zajednički izgled u `mail-layout.php` i `mail.php`. SMTP kredencijali se unose u privatna podešavanja servera/dodatka. CI ne šalje stvarne korisničke mejlove i ne objavljuje na produkcioni WordPress.


## Pod ključem (test izdanje 0.1.0)

Nova igra koristi sopstvene immutable JSON konfiguracije, snapshot partije i potvrde zahteva u transakcionim tabelama, uz postojeći nalog/rangiranje. Detalji su u [uputstvu dodatka](../plugins/pod-kljucem/README.md) i [planu](pod-kljucem/PLAN.md). Zajednički dodatak 3.1.4 dodaje kompatibilan `di_player_native_row` filter, `dnevne_igre_sync_players`/`dnevne_igre_erase_player` akcije i `DI_Game_Hub::can_test`. Privatni pristup zahteva manage_options i eksplicitnu test/preview dozvolu. Javna igra ostaje neaktivna pri instalaciji.
