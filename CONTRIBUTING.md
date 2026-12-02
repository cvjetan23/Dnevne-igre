# Doprinosi i održavanje

1. Otvori granu `feat/kratak-opis`, `fix/kratak-opis` ili `docs/kratak-opis` od aktuelnog `main`.
2. Menjaj odgovarajući dodatak; zajedničko ponašanje održavaj u zajedničkim dodacima. Prati postojeći stil i izbegni nepotrebno preformatiranje velikih podataka.
3. Za novu igru popuni [obrazac](docs/NEW-GAME.md). Za promenu pravila navedi primere bodovanja i uticaj na stare partije.
4. Pokreni [provere](docs/DEVELOPMENT.md), uskladi verziju i dokumentaciju i napravi PR. Opiši stvarno proverene tokove i poznate nedostatke.
5. CI mora proći pre spajanja. ZIP-ove preuzimaj iz proverenih artefakata ili Releases; ne dodaj nove generisane ZIP-ove u commit.

U PR ne stavljati kredencijale, OAuth callback URL sa kodom, izvoz baze, korisničke mejlove, screenshot tajni ili kopiju produkcione konfiguracije. Test podatke praviti lokalno. Za bezbednosne propuste koristi [privatnu prijavu](SECURITY.md).

Pojedinačne WordPress verzije i tag zajedničkog izdanja opisani su u [RELEASING.md](docs/RELEASING.md).
