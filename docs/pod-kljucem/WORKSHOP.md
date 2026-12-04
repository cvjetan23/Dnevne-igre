# Radionica — izmena toka igranja 0.2.0

Zahtev: direktno istraživanje predmeta, rotacija, kratki komentari uz predmet i izbor ruke/šrafcigera/makaza/čekića. Panel numeričkih poteza ostaje samo kao dostupna pomoć za tastaturu.

- Kamera: povlačenje pozadine/tela kutije. Mehanizam: klik/tap ili povlačenje u smeru dozvoljene ose, uz izabran alat. Blokirana/pogrešna interakcija ne troši potez.
- Alati su server-side zahtev akcije. Vizuelni oblici screw/cord/peg razlikuju šraf, vezicu i zatik. Čekić ne služi nasumičnom uništavanju kutije.
- Pomoćni HTML panel je sklopljen, čitljiv čitaču ekrana i otvara se za WebGL fallback. Isti server i pravila važe za sve ulaze.
- Učitavanje/rotacija/izbor alata ne počinju partiju. Prvi namerni dodir mehanizma (ili opcioni Započni) potvrđuje početak na serveru.
- Nove konfiguracije su verzija 2. Stare verzije i već započete/zakačene dnevne partije ostaju nepromenjene. Nadogradnja čuva status igre i podatke.
- Oblačići ostaju unutar viewporta; na dodiru nema hover zavisnosti. Poštuju se reduced motion i odvojeni zoom/kamera gestovi.
- Verzija 0.2.0 zahteva samo postojeći portal 3.1.4; nije potreban drugi sistem naloga niti stiker.
