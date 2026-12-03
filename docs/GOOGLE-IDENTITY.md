# Google Identity Services — Srbija na dlanu 4.3.0

Novi način koristi zvanično Google dugme i ID token koji se šalje WordPressu kroz **POST JSON**. Ne koristi `wp-login.php?loginSocial=google` niti URL argument `iss` na povratku. Client Secret nije potreban za ovaj tok. Prijava lozinkom ostaje dostupna.

## Podešavanje

1. U Google Cloud projektu otvori postojeći OAuth Client tipa **Web application**.
2. U **Authorized JavaScript origins** upiši tačno `https://dnevneigre.rs`, bez završnog `/` i bez putanje. Postojeće redirect URI adrese mogu da ostanu radi prethodne integracije.
3. U WordPressu otvori **Srbija na dlanu → Google prijava**. Unesi Client ID ili koristi unapred popunjen ID iz Nextend podešavanja, ako postoje.
4. Uključi Google Identity Services i sačuvaj. Potrebni su HTTPS, PHP 8.0+ i OpenSSL. Nextend nije potreban za novi način.
5. U privatnom prozoru otvori prijavu Srbije na dlanu i odaberi Google nalog. Promene Google origin podešavanja mogu zahtevati nekoliko minuta da postanu dostupne.

## Nalozi

- Već povezani GIS Google `sub` identitet prijavljuje postojećeg WordPress korisnika.
- Prethodne Nextend Google veze iz `social_users` čuvaju isti nalog; ne koriste se Nextend pristupni tokeni.
- Ako postoji samo nalog sa istom e-poštom, automatsko spajanje se ne radi. Korisnik se jednom prijavljuje postojećom lozinkom, zatim u **Moj nalog** bira povezivanje Google naloga. Ako nema lozinku, koristi postojeći tok za njeno postavljanje/reset.
- Novi korisnik se kreira samo ako je registracija omogućena i uvek dobija ulogu **subscriber**.
- Povezani Google identifikator uključen je u WordPress privatni izvoz/brisanje ličnih podataka. Brisanje uklanja i prethodnu Google vezu iz Nextend tabele, da se ne vrati pri narednoj prijavi.
- Postojeći podaci, rezultati i rang-lista ostaju na istom WordPress user ID-u. Posle prijave koristi se postojeći prenos gostujućih partija.

## Serverske provere

Endpointi su `POST /wp-json/srbija-na-dlanu/v1/google-identity/challenge` i `POST /wp-json/srbija-na-dlanu/v1/google-identity`. Zahtev mora imati tačan same-origin Origin i JSON Content-Type. Nema tokena u URL-u ili localStorage-u.

Challenge koristi kratkotrajan HttpOnly, SameSite cookie, Secure `__Host-` varijantu na HTTPS-u i jednokratni nonce. Server proverava RS256 potpis zvaničnim Google sertifikatima, `iss`, tačan `aud`/`azp`, `iat`/`exp`, potvrđenu e-poštu, stabilni `sub` i nonce. Sertifikati se preuzimaju samo sa fiksne Google HTTPS adrese uz uključenu proveru sertifikata i ograničen refresh. Paralelni pokušaji se serijalizuju; uspešan challenge se troši.

Kriptografija koristi izdvojeni `googleapis/php-jwt` v7.2.2, uz sačuvanu BSD licencu i upstream checksum-e. Nema produkcionog mock moda ni prihvatanja nepotpisanog tokena. Google tokeni i detalji bibliotečkih grešaka ne upisuju se u log ili korisničke poruke.

## Provera i povratak

Automatski testovi koriste lokalno generisane RSA sertifikate i test korisnike. Proveravaju potpis, issuer, audience, rok, nonce, pogrešan Origin, ponovno korišćenje, registraciju, uloge, postojeću e-poštu, eksplicitno povezivanje i prethodne Nextend veze. To nije dokaz stvarne Google autorizacije.

Za produkcionu potvrdu proveriti novi i postojeći Google nalog, povezivanje postojećeg WordPress naloga, prijavu lozinkom i očuvanje gostujućeg rezultata. U slučaju problema isključi GIS opciju; prijava lozinkom ostaje dostupna, a sačuvane veze i rezultati se ne brišu. Prethodni Nextend adapter je sačuvan kao kompatibilni način kada je GIS isključen.
