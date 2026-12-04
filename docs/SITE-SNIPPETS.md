# Zajednički snippet za stiker

Stiker Dnevnih igara ostaje obavezan na svim igrama. Njegov HTML, stilovi i ponašanje dodavaće se **jednim code snippetom na nivou celog WordPress sajta**. Zaseban dodatak i kopije koda unutar pojedinačnih igara nisu deo dogovorene strukture.

## Stanje

Pripremljen je jedan zajednički snippet u [tools/site-snippets/dnevne-igre-stiker.php](../tools/site-snippets/dnevne-igre-stiker.php), uz [Code Snippets JSON uvoz](../tools/site-snippets/dnevne-igre-stiker.json). Koristi originalni zajednički vizuelni komponent iz Git istorije, umesto novog stikera u svakoj igri. JSON se uvozi **neaktivan**, da administrator prvo proveri postoji li već zajednički stiker.

Snippet nije instaliran na produkciju ovim izdanjem. Proveren je na izolovanoj kopiji; ne deaktivira druge dodatke. Ako stari dodatak već drži `di-shortcut` handle, novi snippet ne prikazuje drugu kopiju. URL se podešava filterom `dnevne_igre_sticker_catalogue_url`.

## Uslovi za instalaciju i proveru

- Centralno podešavanje URL-a ka katalogu, desktop prikaz sa tekstom i kompaktna mobilna ikonica.
- Jedan prikaz po stranici; uskladiti prelazak sa prethodnog dodatka da ne nastanu dva stikera.
- Uključiti stiker i na samostalnim šablonima igara preko standardnog `wp_footer` hook-a. Ako se resursi učitavaju preko head-a, proveriti pojedinačne šablone; Kruna ima sopstveni head.
- Bez prekrivanja pitanja, dugmadi, fokusa i mobilnih kontrola. Proveriti obe teme i smanjenu pokretljivost.
- Ne zavisiti od funkcija ranijeg dodatka; jedna izmena snippeta treba da važi za čitav sajt.
- Proveriti katalog i svih osam naših igara, sa i bez zajedničkih grafikona, u javnoj partiji i administratorskom pregledu.


## Pod ključem

Novi template koristi standardni `wp_footer`. Završni ekran emituje postojeći `dnevneigre:completed` događaj sa game/mode/date/score/animate podacima, bez rešenja. Zajednički snippet zato radi i na novoj igri bez kopije markup-a u dodatku. Na telefonu je ikonica 44 px, poštuje safe-area, sklanja se pri fokusu polja/modala i pomera ili privremeno skriva kada bi prekrila interaktivnu kontrolu. Poželjno je proveriti i stvarni globalni snippet na živom sajtu pre javnog puštanja.
