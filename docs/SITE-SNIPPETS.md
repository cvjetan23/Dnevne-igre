# Zajednički snippet za stiker

Stiker Dnevnih igara ostaje obavezan na svim igrama. Njegov HTML, stilovi i ponašanje dodavaće se **jednim code snippetom na nivou celog WordPress sajta**. Zaseban dodatak i kopije koda unutar pojedinačnih igara nisu deo dogovorene strukture.

## Stanje

Snippet se priprema naknadno. Ovo izdanje uklanja prethodni dodatak iz aktuelnog izvora, redovne instalacije i novih ZIP-ova. Ne instalira snippet i ne deaktivira postojeće dodatke na živom sajtu. Prethodni izvor ostaje dostupan u Git istoriji.

## Uslovi za kasniju implementaciju

- Centralno podešavanje URL-a ka katalogu, desktop prikaz sa tekstom i kompaktna mobilna ikonica.
- Jedan prikaz po stranici; uskladiti prelazak sa prethodnog dodatka da ne nastanu dva stikera.
- Uključiti stiker i na samostalnim šablonima igara preko standardnog `wp_footer` hook-a. Ako se resursi učitavaju preko head-a, proveriti pojedinačne šablone; Kruna ima sopstveni head.
- Bez prekrivanja pitanja, dugmadi, fokusa i mobilnih kontrola. Proveriti obe teme i smanjenu pokretljivost.
- Ne zavisiti od funkcija ranijeg dodatka; jedna izmena snippeta treba da važi za čitav sajt.
- Proveriti katalog i svih osam naših igara, sa i bez zajedničkih grafikona, u javnoj partiji i administratorskom pregledu.
