# Dnevne igre

Izvorni kod naših WordPress igara i zajedničkih dodataka za [dnevneigre.rs](https://dnevneigre.rs/). Jedan repozitorijum čuva povezane dodatke zajedno; svaki dodatak dobija zaseban instalacioni ZIP i svoju verziju.

[Preuzmi instalacione pakete](https://github.com/cvjetan23/Dnevne-igre/releases/latest) · [Instalacija](docs/INSTALLATION.md) · [Razvoj](docs/DEVELOPMENT.md) · [Obrazac za novu igru](docs/NEW-GAME.md)

## Igre

| Igra | Izvorni kod | Dodatak |
|---|---|---|
| Pod ključem (test izdanje) | [plugins/pod-kljucem](plugins/pod-kljucem) | `pod-kljucem` |
| Trag krune | [plugins/trag-krune](plugins/trag-krune) | `trag-krune` |
| Vukov vez | [plugins/vukov-vez](plugins/vukov-vez) | `vukov-vez` |
| Oko kustosa | [plugins/oko-kustosa](plugins/oko-kustosa) | `oko-kustosa` |
| Okruzi Srbije | [plugins/srbija-na-dlanu](plugins/srbija-na-dlanu) | `srbija-na-dlanu` |
| Opštine Srbije | isti dodatak | `srbija-na-dlanu` |
| Gradovi i naselja | isti dodatak | `srbija-na-dlanu` |
| Reke Srbije | isti dodatak | `srbija-na-dlanu` |
| Planine Srbije | isti dodatak | `srbija-na-dlanu` |

Pet geografskih igara deli podatke, naloge i rang-listu, pa ostaje u jednom dodatku. Igre drugih autora, poput **Grad dana**, imaju link u katalogu; njihov izvorni kod nije deo ovog repozitorijuma.

## Raspored

```text
plugins/                         šest dodataka za instalaciju
  dnevne-igrice/                 katalog, admin panel, analitika, mejlovi, grafikoni
  srbija-na-dlanu/                pet geografskih igara i nalozi
  trag-krune/                    portreti vladara i pitanja
  pod-kljucem/                   dnevne 3D mehaničke zagonetke (neaktivno test izdanje)
  vukov-vez/                     spajanje reči i značenja
  oko-kustosa/                   kviz o slikarstvu
plugins.json                     jedinstven spisak dodataka za pakovanje
tools/                          izgradnja i pomoćni alati
  migration/plugins/             dva opciona alata za selidbu
tests/                          integracione i regresione provere
docs/                           održavanje, objavljivanje i pravila
.github/workflows/              automatske provere i izdavanje ZIP-ova
```

Stiker Dnevnih igara ostaje obavezan deo svih igara. Pripremljen je jedan globalni Code Snippets uvoz na nivou sajta, bez zasebnog dodatka ili kopija u igrama. Produkciona instalacija snippeta je odvojena. [Instalacija i provera](docs/SITE-SNIPPETS.md).

## Brzi početak

```sh
python3 tools/build.py
# Jedan dodatak
python3 tools/build.py trag-krune
# Sa opcionim alatima za selidbu
python3 tools/build.py --include-migration
```

Potrebni su Python 3.10+ i lokalna kopija repozitorijuma. Paketi nastaju u `dist/`, uz `SHA256SUMS`. Svaki ZIP sadrži tačno jedan WordPress dodatak. GitHub dugme **Code → Download ZIP** preuzima ceo razvojni repozitorijum i nije instalacioni paket za WordPress.

Za rad na PHP-u i proveru ponašanja potrebni su WordPress, PHP, Node.js i izdvojena test baza. Pogledaj [razvojno uputstvo](docs/DEVELOPMENT.md).

## Održavanje

- Izmene prolaze kroz granu i pull request; istorija prethodnog repozitorijuma je sačuvana.
- CI proverava sintaksu, tajne, regresije, integraciju dodataka i instalacione pakete.
- ZIP-ovi i kontrolne sume objavljuju se u **Releases**; generisani paketi se ne dodaju u nove Git commit-e.
- Pitanja, rezultati, korisnici i podešavanja iz žive WordPress baze nisu automatski deo Git-a. [Šta je provereno i šta čeka](docs/STATUS.md).
- Pristupni podaci ostaju u WordPress podešavanjima ili privatnom okruženju. [Bezbednost](SECURITY.md).

Dokumentacija: [arhitektura](docs/ARCHITECTURE.md), [instalacija](docs/INSTALLATION.md), [izdanja](docs/RELEASING.md), [doprinosi](CONTRIBUTING.md), [izvori i licence](docs/ASSETS.md). Stara pojedinačna uputstva sačuvana su u [arhivi](docs/archive/srbija-na-dlanu) i mogu opisivati ranije verzije.
