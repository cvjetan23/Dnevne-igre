# Pod ključem — plan i odluke pre implementacije

2026-12-04. Instalacija ostaje **neaktivna**. Sačuvati postojeće izmene i statuse drugih igara.

## Provereni ugovori

- `dnevne_igre_native_games`: slug => name, description, url, page_id, category, rest_namespace; koristiti kategoriju logika.
- `dnevne_igrice_record_round($slug, $round_id, $date, $finished=false, $points=null)`: idempotentan INSERT IGNORE + monotona dopuna istog ključa. Samo aktivne igre source=hub, centralni rok 90 dana.
- `DI_Players::identity/record`: postojeći identitet/nalog. Native tabele su hardkodovane; dodati extension filter i sync/erase akcije, bez drugog sistema naloga.
- Hub već filtrira katalog, REST, sitemap, pretragu. Test trenutno blokira i administratore; dopuniti `can_test` sa manage_options proverom.
- Stiker je prema SITE-SNIPPETS.md globalni snippet, bez zajedničkog izvršnog koda u repo-u. Ne kopirati ga u igru.
- Ista samostalna template/account/navigation integracija kao ostale igre.

## Faze

1. PHP/TS diskretna logika, JSON šema, BFS, prva kutija, zajednički scenariji.
2. WP tabele, immutable snapshot, CAS+receipts u transakciji, identitet, REST, trajni sync flagovi.
3. Three.js proceduralni predmeti, izbor dela pre manipulacije, HTML/tastatura, teme/jezici.
4.7 dnevnih i 3 vežbovne zagonetke, admin JSON, verzije, validacija, raspored, arhiva, prijave, SEO/privatnost.
5. Testiranje, dokumentacija, ZIP. Bez javne aktivacije.

## Prihvaćene dorade predloga

- `max(10,100-2*max(0,moves-optimal-2)-[0,5,15,30][hints]-5*resets)`; dva poteza za istraživanje. Undo+1, reset zasebna kazna bez brisanja brojača.
- Tri jednokratna nagoveštaja. Treći daje jednu konkretnu akciju iz trenutnog stanja, ne neograničen vodič.
- Aktivno vreme približno/informativno; centralna rang-lista ostaje po poenima, jednaki poeni dele mesto. Ne praviti paralelnu listu.
- Test/praksa/arhiva odvojeni od zvaničnih događaja. Istek u ponoć; potvrđeni request ostaje ponovljiv.
- Pravila privatna na serveru; javni payload samo vidljivi delovi/stanja/interakcije. Zajednički DSL se proverava paritetnim testovima.
- Novi rasporedi poznatih mehanizama kroz JSON; novi tip zahteva kod/testove. Bez physics-a/generatora/buildera.
- BFS dokazuje diskretnu optimalnost; validator granica ne zamenjuje ručni pregled geometrije.

## Konflikti

Hub kešira igre u zahtevu: kreirati stranicu pre registracije. REST login traži X-WP-Nonce; gosti poseban signed-cookie CSRF + origin. Svaki potez server potvrđuje; kamera/izbor odmah reaguju, zavisna akcija čeka odgovor. Reconnect koristi isti request ID. Privatne konfiguracije/izvozi baze nikad u Git/paket.
