# Bezbednost

Lozinke, OAuth tajne, FTP/SSH pristup, SMTP konfiguracija, WP salt-ovi i lični podaci ne pripadaju ovom javnom repozitorijumu. Unose se u privatna WordPress/server podešavanja ili lokalno okruženje. `.gitignore`, kontrola ulaza za pakete i Gitleaks u CI-ju smanjuju rizik; pre commita obavezno pregledaj `git diff --cached`.

Provere tajni rade nad sadržajem i istorijom, uključujući arhive do drugog nivoa. Automatika ne može da prepozna svaku tajnu. Ne unositi ni privremene stvarne tokene u primer, test ili dokumentaciju. Za GitHub Actions koristi kratkotrajni ugrađeni `GITHUB_TOKEN` sa najmanjim potrebnim pravima; produkcioni pristup nije potreban.

Propust prijavi kroz privatni GitHub kanal ako je omogućen: [Report a vulnerability](https://github.com/cvjetan23/Dnevne-igre/security/advisories/new). Ako kanal nije dostupan, dogovori privatnu prijavu sa vlasnikom repozitorijuma. Ne objavljuj pristupne podatke u javnom issue-u.

Ako se stvarna tajna ipak objavi, prvo je opozvati/promeni, utvrditi gde je korišćena i tek zatim očistiti sadržaj i po potrebi koordinisano istoriju, tagove, izdanja i kopije. Brisanje fajla u novom commitu ne briše raniju verziju iz javne istorije.
