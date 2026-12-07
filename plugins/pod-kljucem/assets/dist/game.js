var ye = Object.defineProperty;
var be = (t, e, o) => e in t ? ye(t, e, { enumerable: !0, configurable: !0, writable: !0, value: o }) : t[e] = o;
var B = (t, e, o) => be(t, typeof e != "symbol" ? e + "" : e, o);
const N = { inscription: "Natpis na predmetu", results: "Rezultati dana", distribution: "Raspodela poena", range: "Raspon poena", ownRange: "Tvoj raspon", early: "Još se prikupljaju rezultati za poređenje.", better: "Osvojio si više poena od {percent}% ostalih igrača.", name: "Pod ključem", tagline: "SVAKOG DANA NOVA TAJNA", lead: "Istraži predmet. Pronađi mehanizam. Otključaj tajnu.", rules: "Pravila", loading: "Učitavamo izazov…", mystery: "Misteriozna kutija", test: "Privatni pregled — bez javnog rezultata i statistike.", retry: "Poveži se ponovo", welcome: "Jedan dnevni izazov. Bez vremenskog ograničenja.", start: "Započni igru", moves: "Potezi", potential: "Mogući poeni", time: "Aktivno vreme", help: "Pomoć", camera: "Vrati pogled", soundOff: "Zvuk isključen", soundOn: "Zvuk uključen", gesture: "Prevuci pozadinu da okreneš predmet. Dodirni deo da ga izabereš.", explore: "ISTRAŽI MEHANIZME", choose: "Izaberi deo", part: "Vidljivi delovi", undo: "Vrati potez", reset: "Resetuj", hint: "Nagoveštaj", keyboard: "Kontrole i tastatura", keyboardText: "Izaberi deo i njegov sledeći položaj pomoću Tab i Enter. U 3D prikazu strelice rotiraju kameru, a + i − menjaju zum.", abandon: "Odustani od izazova", report: "Prijavi problem", daily: "Današnji izazov", how: "KAKO SE IGRA", oneSecret: "Jedan predmet. Mnogo tragova.", rulesText: "Rotiraj predmet i istraži sve strane. Izaberi deo, pa probaj da ga pomeriš. Blokirani potezi, kamera i zum ne troše poene.", scoreText: "Do 100 poena. Dva poteza preko optimalnog su besplatna; zatim −2 poena po potezu. Nagoveštaji ukupno −5/−15/−30, reset −5. Vraćanje poteza računa se kao potez. Uspešno otključavanje donosi najmanje 10 poena.", midnight: "Novi izazov stiže u ponoć po vremenu u Srbiji. Nedovršeni izazov zatim možeš igrati u arhivi, bez zvaničnih poena.", ranking: "Rang-lista", practiceLabel: "BEZ TAKMIČENJA", practice: "Vežbaonica", practiceText: "Upoznaj kontrole i osnovne mehanizme. Vežbanje ne menja dnevni rezultat.", archive: "Arhiva izazova", next: "Novi izazov za", contact: "Kontakt", privacy: "Politika privatnosti", cancel: "Otkaži", confirm: "Potvrdi", category: "Vrsta problema", description: "Opis problema", diagnostic: "Šaljemo opis, verziju zagonetke i stanje mehanizama. Ne unosi lične ili osetljive podatke.", send: "Pošalji", easy: "Laka", medium: "Srednja", hard: "Teška", day: "Dnevna zagonetka", position: "Položaj", to: "Pomeri na", hintCost: "Otkrij nagoveštaj", resetCopy: "Predmet se vraća na početak. Kazna je 5 poena; dosadašnji potezi i pomoć ostaju.", abandonCopy: "Današnji rezultat biće 0 poena. Vežba i arhiva ostaju dostupne.", hintCopy: "Otkriva se jedan novi trag. Ukupno umanjenje za pomoć:", allHints: "Svi nagoveštaji su otkriveni", done: "Tajna je otključana.", artifact: "Pronađeni artefakt", points: "poena", optimal: "Optimalno", resets: "Resetovanja", share: "Podeli rezultat", more: "Zaigraj još igara", copied: "Rezultat je kopiran.", copyFail: "Kopiranje nije uspelo. Pokušaj ponovo.", saved: "Prijava je sačuvana. Hvala!", emptyArchive: "Ovde će se pojaviti prethodni objavljeni izazovi.", practiceMode: "Vežba — bez zvaničnog rezultata", archiveMode: "Arhiva — bez zvaničnog rezultata", expired: "Današnji izazov je istekao. Nastavi ga u arhivi.", abandoned: "Partija je završena odustajanjem.", sync: "Učitano je potvrđeno stanje.", offline: "Veza je prekinuta. Potvrdi isti zahtev dugmetom za ponovno povezivanje.", blocked: "Mehanizam je blokiran. Istraži druge delove.", conflict: "Partija je promenjena u drugom tabu. Učitavamo sačuvano stanje.", webgl: "3D prikaz nije dostupan. Možeš koristiti tekstualne kontrole mehanizama.", contextLost: "3D prikaz je prekinut. Napredak je sačuvan; osveži stranicu da obnoviš prikaz.", switchCopy: "Trenutni napredak ostaje sačuvan. Želiš li da promeniš zagonetku?", resume: "Nastavi izazov", restartPractice: "Ponovo istraži", roundMode: "Režim", streak: "Niz", signed: "Za mesto na rang-listi koristi zajednički nalog.", fresh: "Stigao je novi dnevni izazov. Osveži stranicu kada završiš pregled.", reportError: "Prijava nije poslata. Proveri opis i pokušaj ponovo.", renderLoading: "Pripremamo 3D predmet…", renderReady: "Predmet je spreman. Izaberi deo ili rotiraj pogled.", gate: "Svaka strana može kriti trag.", hintPenalty: "poena za pomoć", render: "3D prikaz", mechanism: "Mehanizam", unsolvable: "Rešivost", progress: "Napredak", translation: "Prevod", other: "Drugo", score: "Bodovanje", theme: "Promeni temu", stageLabel: "3D predmet. Strelice rotiraju pogled; + i − menjaju zum. Delove možeš birati tekstualnim kontrolama.", imageAlt: "Zatvorena mehanička kutija", busy: "Čuvamo potez…", error: "Zahtev nije potvrđen. Pokušaj ponovo.", pk_session: "Sesija je istekla. Osveži stranicu.", pk_rate: "Previše zahteva. Sačekaj minut.", pk_owner: "Partija nije dostupna na ovoj sesiji.", pk_unavailable: "Igra trenutno nije dostupna." }, ie = { inscription: "Inscription on the object", results: "Daily results", distribution: "Score distribution", range: "Score range", ownRange: "Your range", early: "More results are needed for a comparison.", better: "You scored higher than {percent}% of the other players.", name: "Under Lock & Key", tagline: "A NEW SECRET EVERY DAY", lead: "Explore the object. Find the mechanism. Unlock the secret.", rules: "How to play", loading: "Loading today’s puzzle…", mystery: "A mysterious box", test: "Private preview — excluded from public results and statistics.", retry: "Reconnect", welcome: "One daily puzzle. No time limit.", start: "Start puzzle", moves: "Moves", potential: "Potential score", time: "Active time", help: "Hints", camera: "Reset view", soundOff: "Sound off", soundOn: "Sound on", gesture: "Drag the background to rotate. Tap a part to select it.", explore: "EXPLORE THE MECHANISMS", choose: "Select a part", part: "Visible parts", undo: "Undo move", reset: "Reset", hint: "Hint", keyboard: "Controls and keyboard", keyboardText: "Use Tab and Enter to select a part and its next position. In the 3D view, arrow keys rotate the camera; + and − zoom.", abandon: "Give up this puzzle", report: "Report a problem", daily: "Today’s puzzle", how: "HOW TO PLAY", oneSecret: "One object. Many clues.", rulesText: "Rotate the object and inspect every side. Select a part, then try moving it. Blocked moves, camera movement and zoom carry no penalty.", scoreText: "Up to 100 points. Two moves above optimal are free, then −2 per move. Hints cost a total of −5/−15/−30; reset costs −5. Undo counts as a move. Solving earns at least 10 points.", midnight: "A new puzzle arrives at midnight in Serbia. Continue expired puzzles in the archive without official points.", ranking: "Leaderboard", practiceLabel: "NO COMPETITION", practice: "Practice room", practiceText: "Learn the controls and mechanisms. Practice does not affect your daily result.", archive: "Puzzle archive", next: "Next puzzle in", contact: "Contact", privacy: "Privacy policy", cancel: "Cancel", confirm: "Confirm", category: "Problem category", description: "Describe the problem", diagnostic: "We send your description, puzzle version and mechanism state. Do not include personal or sensitive information.", send: "Send report", easy: "Easy", medium: "Medium", hard: "Hard", day: "Daily puzzle", position: "Position", to: "Move to", hintCost: "Reveal hint", resetCopy: "The object returns to its initial state. This costs 5 points; previous moves and hints remain.", abandonCopy: "Your official result will be 0 points. Practice and the archive remain available.", hintCopy: "One new clue will be revealed. Total hint penalty:", allHints: "All hints revealed", done: "The secret is unlocked.", artifact: "Discovered artifact", points: "points", optimal: "Optimal", resets: "Resets", share: "Share result", more: "Play more games", copied: "Result copied.", copyFail: "Could not copy. Please try again.", saved: "Report saved. Thank you!", emptyArchive: "Previous published puzzles will appear here.", practiceMode: "Practice — no official result", archiveMode: "Archive — no official result", expired: "This daily puzzle has expired. Continue in the archive.", abandoned: "You gave up this puzzle.", sync: "Confirmed state loaded.", offline: "Connection lost. Use Reconnect to retry the same request.", blocked: "This mechanism is blocked. Explore other parts.", conflict: "Another tab changed this puzzle. Loading the saved state.", webgl: "3D is unavailable. You can use the text controls for the mechanisms.", contextLost: "The 3D context was lost. Progress is saved; reload to restore the view.", switchCopy: "Your current progress stays saved. Switch puzzles?", resume: "Continue puzzle", restartPractice: "Explore again", roundMode: "Mode", streak: "Streak", signed: "Use your shared account to appear on the leaderboard.", fresh: "A new daily puzzle is available. Reload when you finish reviewing.", reportError: "Report not sent. Check the description and try again.", renderLoading: "Preparing the 3D object…", renderReady: "The object is ready. Select a part or rotate the view.", gate: "Every side may hold a clue.", hintPenalty: "point hint penalty", render: "3D view", mechanism: "Mechanism", unsolvable: "Solvability", progress: "Progress", translation: "Translation", other: "Other", score: "Scoring", theme: "Change theme", stageLabel: "3D object. Arrow keys rotate; + and − zoom. Parts can also be selected with text controls.", imageAlt: "A closed mechanical puzzle box", busy: "Saving move…", error: "Request not confirmed. Please try again.", pk_session: "Session expired. Reload this page.", pk_rate: "Too many requests. Wait a minute.", pk_owner: "This puzzle is unavailable in this session.", pk_unavailable: "The game is currently unavailable." };
Object.assign(N, {
  engraved: "Urezane oznake",
  tools: "ALATI",
  tool_hand: "Ruka",
  tool_screwdriver: "Šrafciger",
  tool_scissors: "Makaze",
  tool_hammer: "Čekić",
  gesture: "Prevuci kutiju da je okreneš. Dodirni deo da upotrebiš alat.",
  firstTouch: "Prvi dodir mehanizma započinje partiju.",
  aboutObject: "O predmetu",
  close: "Zatvori komentar",
  inspect: "Istraži i drugu stranu kutije.",
  endStop: "Dalje ne ide. Probaj suprotan smer ili drugi deo.",
  wrongTool: "Ovaj alat ne odgovara. Probaj neki drugi.",
  blocked: "Nešto ga drži. Potraži drugi mehanizam.",
  cut: "Vezica je presečena.",
  tapped: "Klin je utisnut.",
  unscrewed: "Šraf se pomerio.",
  moved: "Mehanizam se pomerio.",
  unlocked: "Otključano! Pogledaj šta je unutra.",
  finished: "Ova partija je završena.",
  changedPuzzle: "Stigla je druga zagonetka. Pogledaj predmet pre sledećeg poteza.",
  keyboardText: "Prvo izaberi alat, zatim deo i položaj. Tab i Enter rade na svim kontrolama. U 3D prikazu strelice okreću kutiju, + i − menjaju zum. Prevuci deo ulevo za povratak; na računaru može i Shift + klik.",
  rulesText: "Okreći kutiju prevlačenjem po njenom telu ili pozadini. Izaberi alat i dodirni mehanizam da ga upotrebiš. Delove možeš i prevlačiti u smeru kretanja. Kamera, pregled i neuspešni pokušaji ne troše poene.",
  stageLabel: "Interaktivna kutija. Prevuci telo za okretanje, dodirni ili prevuci mehanizam za potez izabranim alatom. Strelice okreću pogled, + i − menjaju zum. Dostupne su i kontrole za tastaturu."
});
Object.assign(ie, {
  engraved: "Engraved marks",
  tools: "TOOLS",
  tool_hand: "Hand",
  tool_screwdriver: "Screwdriver",
  tool_scissors: "Scissors",
  tool_hammer: "Hammer",
  gesture: "Drag the box to turn it. Tap a part to use your tool.",
  firstTouch: "Your first mechanism interaction starts the round.",
  aboutObject: "About the object",
  close: "Dismiss comment",
  inspect: "Explore the other sides of the box.",
  endStop: "It won’t go further. Try the opposite direction or another part.",
  wrongTool: "This tool doesn’t fit. Try another one.",
  blocked: "Something is holding it. Look for another mechanism.",
  cut: "The cord is cut.",
  tapped: "The peg is pressed in.",
  unscrewed: "The screw has moved.",
  moved: "The mechanism has moved.",
  unlocked: "Unlocked! See what’s inside.",
  finished: "This round is finished.",
  changedPuzzle: "A different puzzle has arrived. Inspect it before your next move.",
  keyboardText: "Choose a tool, then a part and position. All controls support Tab and Enter. In the 3D view, arrow keys turn the box; + and − zoom. Drag a part left to reverse; on desktop you can also Shift-click.",
  rulesText: "Drag the body or background to turn the box. Choose a tool and tap a mechanism to use it. You can also drag a part in its direction of movement. Camera movement, inspection and unsuccessful attempts cost no points.",
  stageLabel: "Interactive box. Drag the body to rotate, tap or drag a mechanism to act with the selected tool. Arrow keys rotate, + and − zoom. Keyboard controls are also available."
});
const ke = { Dž: "Џ", dž: "џ", Lj: "Љ", lj: "љ", Nj: "Њ", nj: "њ", A: "А", a: "а", B: "Б", b: "б", C: "Ц", c: "ц", Č: "Ч", č: "ч", Ć: "Ћ", ć: "ћ", D: "Д", d: "д", Đ: "Ђ", đ: "ђ", E: "Е", e: "е", F: "Ф", f: "ф", G: "Г", g: "г", H: "Х", h: "х", I: "И", i: "и", J: "Ј", j: "ј", K: "К", k: "к", L: "Л", l: "л", M: "М", m: "м", N: "Н", n: "н", O: "О", o: "о", P: "П", p: "п", R: "Р", r: "р", S: "С", s: "с", Š: "Ш", š: "ш", T: "Т", t: "т", U: "У", u: "у", V: "В", v: "в", Z: "З", z: "з", Ž: "Ж", ž: "ж" }, re = (t) => t.replace(/Dž|dž|Lj|lj|Nj|nj|./gu, (e) => ke[e] ?? e), ze = (t, e) => e === "en" ? ie[t] ?? N[t] ?? t : e === "cy" ? re(N[t] ?? t) : N[t] ?? t, je = (t, e) => e === "en" ? t.en ?? t.sr : e === "cy" ? re(t.sr ?? "") : t.sr ?? "";
class we {
  constructor() {
    B(this, "context", new AudioContext());
    B(this, "noise");
    const e = this.context;
    this.noise = e.createBuffer(1, Math.ceil(e.sampleRate * 0.6), e.sampleRate);
    const o = this.noise.getChannelData(0);
    let r = 31;
    for (let s = 0; s < o.length; s++)
      r = r * 16807 % 2147483647, o[s] = r / 10737418235e-1 - 1;
  }
  tone(e, o, r, s) {
    const d = this.context, c = d.currentTime + o, p = d.createOscillator(), h = d.createGain();
    p.type = "sine", p.frequency.setValueAtTime(e, c), p.frequency.exponentialRampToValueAtTime(e * 0.9, c + r), h.gain.setValueAtTime(1e-3, c), h.gain.exponentialRampToValueAtTime(s, c + 8e-3), h.gain.exponentialRampToValueAtTime(1e-3, c + r), p.connect(h).connect(d.destination), p.start(c), p.stop(c + r + 0.01);
  }
  scrape(e, o, r, s = 0) {
    const d = this.context, c = d.currentTime + s, p = d.createBufferSource(), h = d.createBiquadFilter(), P = d.createGain();
    p.buffer = this.noise, h.type = "bandpass", h.frequency.value = e, h.Q.value = 1.4, P.gain.setValueAtTime(1e-3, c), P.gain.linearRampToValueAtTime(r, c + 0.012), P.gain.exponentialRampToValueAtTime(1e-3, c + o), p.connect(h).connect(P).connect(d.destination), p.start(c), p.stop(c + o);
  }
  play(e, o = !1) {
    if (this.context.resume(), e === "blocked") {
      this.tone(130, 0, 0.12, 0.045);
      return;
    }
    if (e === "gear" || e === "rack" || e === "ring")
      for (let r = 0; r < 3; r++)
        this.scrape(1700, 0.035, 0.026, r * 0.04), this.tone(420, r * 0.04, 0.06, 0.012);
    else e === "screw" ? (this.scrape(2300, 0.18, 0.04), this.tone(980, 0.1, 0.08, 0.016)) : e === "cord" ? this.scrape(3200, 0.08, 0.06) : e === "peg" ? (this.tone(160, 0, 0.14, 0.07), this.scrape(500, 0.065, 0.045)) : e === "drawer" || e === "slider" || e === "panel" ? (this.scrape(550, 0.28, 0.04), this.tone(210, 0.2, 0.07, 0.028)) : (this.scrape(900, 0.07, 0.035), this.tone(320, 0, 0.09, 0.025));
    if (o) {
      this.scrape(350, 0.5, 0.035, 0.12);
      for (const [r, s] of [392, 588, 784].entries())
        this.tone(s, 0.45 + r * 0.12, 0.45, 0.028);
    }
  }
  close() {
    return this.context.close();
  }
}
const xe = ["hand", "screwdriver", "scissors", "hammer"], Te = {
  hand: "M8 13V6a2 2 0 0 1 4 0v6-8a2 2 0 0 1 4 0v8-5a2 2 0 0 1 4 0v8c0 5-3 8-7 8h-1c-3 0-4-2-6-5l-3-5a2 2 0 0 1 3-2l2 2",
  screwdriver: "m14 4 6 6-8 8-6-6 8-8Zm-5 11-6 6m11-17 3-3 6 6-3 3",
  scissors: "M7 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm0 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm-1-8 15 11M6 16 21 2M10 13h.01",
  hammer: "m13 3 8 5-3 5-4-3-8 12-4-3 9-12-4-3 3-4 3 3Z"
};
function Z(t) {
  return `<svg viewBox="0 0 24 26" width="26" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${Te[t].split(/(?=M)/).map((e) => `<path d="${e}"/>`).join("")}</svg>`;
}
function ae(t, e, o) {
  return e.filter((s) => o < 0 ? s < t : s > t).sort((s, d) => Math.abs(s - t) - Math.abs(d - t))[0];
}
const y = document.querySelector("#pk-app"), a = (t) => document.getElementById("pk-" + t), i = (t) => ze(t, x), b = (t) => je(t, x);
let x = "sr", n = null, u = null, l = null, j = "", w = !1, m = null, k = !1, O = null, se = !0, K = !1, oe = !1, Y = Date.now(), L = "hand", ce = null, W = 0, R = null, F = null;
const z = () => n ?? ce, le = () => n;
let X = !1;
try {
  const t = localStorage.getItem("pk-language");
  (t === "sr" || t === "cy" || t === "en") && (x = t), k = localStorage.getItem("pk-sound") === "on", X = ["dark", "light"].includes(localStorage.getItem("dnevne-igrice-tema") ?? "");
} catch {
}
const C = "BroadcastChannel" in window ? new BroadcastChannel("pod-kljucem") : null;
class V extends Error {
  constructor(e, o) {
    super(e), this.code = e, this.status = o;
  }
}
function Ce(t) {
  const e = new URL(y.dataset.api);
  if (e.searchParams.has("rest_route")) {
    const [o, r] = t.split("?");
    return e.searchParams.set("rest_route", e.searchParams.get("rest_route").replace(/\/?$/, "/") + o), new URLSearchParams(r).forEach((s, d) => e.searchParams.set(d, s)), e;
  }
  return new URL(t, e);
}
async function A(t, e) {
  const o = { "X-PK-Token": y.dataset.token };
  y.dataset.nonce && (o["X-WP-Nonce"] = y.dataset.nonce), y.dataset.preview && (o["X-PK-Preview"] = "1"), e && (o["Content-Type"] = "application/json");
  const r = await fetch(Ce(t), { method: e ? "POST" : "GET", credentials: "same-origin", headers: o, body: e ? JSON.stringify(e) : void 0, cache: "no-store" });
  let s;
  try {
    s = await r.json();
  } catch {
    throw new V("error", r.status);
  }
  if (!r.ok) throw new V(s.code ?? "error", r.status);
  return s;
}
function f(t) {
  a("message").classList.toggle("pk-message-info", ["gate", "renderReady", "busy", "sync"].includes(t)), a("message").textContent = i(t);
}
function M(t) {
  w = t, y.setAttribute("aria-busy", String(t)), l == null || l.lock(t ? (m == null ? void 0 : m.command) !== "heartbeat" : !!m);
  for (const e of document.querySelectorAll("#pk-targets button,#pk-start,#pk-undo,#pk-reset,#pk-hint,#pk-abandon")) e.disabled = t || !!m;
  !t && z() && H();
}
function J(t = "tap", e = (n == null ? void 0 : n.status) === "completed") {
  if (k)
    try {
      O ?? (O = new we()), O.play(t, e);
    } catch {
    }
}
function g(t, e) {
  const o = document.createElement(t);
  return e && (o.textContent = e), o;
}
function D(t, e) {
  const o = document.createElement("button");
  return o.type = "button", o.textContent = t, o.addEventListener("click", e), o;
}
function de() {
  document.documentElement.lang = x === "en" ? "en" : x === "cy" ? "sr-Cyrl" : "sr-Latn", document.querySelectorAll("[data-i18n]").forEach((t) => t.textContent = i(t.dataset.i18n)), a("theme").setAttribute("aria-label", i("theme")), a("sound").textContent = i(k ? "soundOn" : "soundOff"), a("sound").setAttribute("aria-label", i(k ? "soundOn" : "soundOff")), a("sound").setAttribute("title", i(k ? "soundOn" : "soundOff")), a("sound").setAttribute("aria-pressed", String(k)), a("stage").setAttribute("aria-label", i("stageLabel")), a("bubble-close").setAttribute("aria-label", i("close")), he(), document.querySelectorAll("#pk-category option").forEach((t) => t.textContent = i(t.value)), a("language").setAttribute("aria-label", "Jezik / Language"), a("language").value = x, u && ue(), z() && _(!1);
}
function ue() {
  if (!u) return;
  const t = Math.max(0, Math.floor((Date.parse(u.next) - Date.now()) / 1e3));
  a("next").textContent = String(Math.floor(t / 3600)).padStart(2, "0") + ":" + I(t % 3600), a("day").textContent = i("day") + " #" + String(u.number).padStart(3, "0") + " · " + u.day, n || (a("title").textContent = b(u.title), a("story").textContent = b(u.story), a("difficulty").textContent = i(u.difficulty)), a("practice").replaceChildren(...u.practice.map((e) => D(b(e.title), () => G({ mode: "practice", puzzle: e.id })))), a("archive").replaceChildren(...u.archive.length ? u.archive.map((e) => D(e.day + " · " + b(e.title), () => G({ mode: "archive", day: e.day }))) : [g("p", i("emptyArchive"))]);
}
async function pe() {
  M(!0);
  try {
    u = await A("bootstrap" + (y.dataset.preview ? "?preview=" + encodeURIComponent(y.dataset.preview) : "")), ce = u.preview, ue(), u.round && !y.dataset.preview && (n = u.round), _(!1), f("gate"), a("retry").hidden = !0, a("start").disabled = !1;
  } catch (t) {
    Q(t);
  } finally {
    M(!1);
  }
}
async function $(t = { mode: y.dataset.preview ? "test" : "daily", ...y.dataset.preview ? { puzzle: y.dataset.preview } : {} }) {
  if (!(w || m)) {
    M(!0);
    try {
      if (n = await A("start", t), (n == null ? void 0 : n.scope) === "daily" && (u == null ? void 0 : u.day) !== n.day)
        try {
          u = await A("bootstrap");
        } catch {
        }
      j = "", _(!1), a("retry").hidden = !0, f("gate"), me();
    } catch (e) {
      Q(e);
    } finally {
      M(!1);
    }
  }
}
async function me() {
  if (!(l || K || oe || !z())) {
    K = !0, a("render-loading").hidden = !1;
    try {
      const t = await import("./renderer-DES7vvwE.js");
      if (!se || !z()) return;
      l = new t.PuzzleRenderer(a("stage"), (e) => void ve(e), (e) => {
        f(e), e === "contextLost" && ne();
      }), l.theme(document.documentElement.dataset.pkTheme === "dark"), l.toolCursor(Z(L)), l.update(z()), j && l.select(j), a("render-loading").hidden = !0;
    } catch {
      oe = !0, ne();
    } finally {
      K = !1;
    }
  }
}
function ne() {
  a("render-loading").textContent = i("webgl"), a("accessible").open = !0, f("webgl");
}
function he() {
  var e, o;
  const t = (e = document.activeElement) == null ? void 0 : e.dataset.tool;
  a("tools").replaceChildren(...xe.map((r) => {
    const s = D("", () => {
      L = r, he();
    });
    return s.innerHTML = Z(r), s.append(g("span", i("tool_" + r))), s.dataset.tool = r, s.setAttribute("aria-pressed", String(L === r)), s.title = i("tool_" + r), s;
  })), a("stage").dataset.tool = L, l == null || l.toolCursor(Z(L)), t && ((o = a("tools").querySelector(`[data-tool="${t}"]`)) == null || o.focus());
}
function E(t, e = R) {
  clearTimeout(W);
  const o = a("bubble"), r = a("stage").getBoundingClientRect();
  a("bubble-text").textContent = t, o.hidden = !1;
  const s = e ? e.x - r.left : r.width / 2, d = e ? e.y - r.top : r.height * 0.55;
  o.style.left = Math.max(12, Math.min(s - 110, r.width - o.offsetWidth - 12)) + "px", o.style.top = Math.max(12, Math.min(d - o.offsetHeight - 20, r.height - o.offsetHeight - 12)) + "px", W = window.setTimeout(() => o.hidden = !0, 6500);
}
async function ve(t, e = L) {
  if (w && (m == null ? void 0 : m.command) === "heartbeat") {
    F = { contact: t, tool: e };
    return;
  }
  if (w || m || !z()) return;
  if (R = t, !t.id) {
    if (t.inscription) {
      E(i("engraved") + ": " + t.inscription);
      return;
    }
    const d = z().inscription;
    E(z().construction ? i("inspect") : d ? b(d) : i("inspect"));
    return;
  }
  if (j = t.id, l == null || l.select(j), H(), n && n.status !== "in_progress") {
    E(i("finished"));
    return;
  }
  const o = z(), r = o.parts.find((d) => d.id === t.id);
  if (!r) return;
  let s = ae(r.value, r.targets, t.direction);
  if (s === void 0 && !t.drag && r.type !== "rotator" && !["screw", "cord", "peg"].includes(r.appearance ?? "") && (s = ae(r.value, r.targets, -t.direction)), s === void 0) {
    E(i("endStop"));
    return;
  }
  if (!n) {
    await $();
    const d = le();
    if (!d) return;
    if (d.puzzle !== o.puzzle || d.puzzleVersion !== o.puzzleVersion) {
      E(i("changedPuzzle"));
      return;
    }
  }
  await S("move", { part: t.id, target: s, tool: e });
}
function H() {
  var P, ee, te;
  const t = z();
  if (!t) return;
  const e = t, o = (P = document.activeElement) != null && P.closest("#pk-targets") ? document.activeElement.dataset.target ?? null : null, r = a("part"), s = e.parts.map((v) => {
    const T = document.createElement("option");
    return T.value = v.id, T.textContent = b(v.label), T;
  });
  e.parts.some((v) => v.id === j) || (j = ((ee = e.parts[0]) == null ? void 0 : ee.id) ?? "");
  const d = document.activeElement === r;
  r.replaceChildren(...s), r.value = j, d && r.focus();
  const c = e.parts.find((v) => v.id === j);
  a("control-title").textContent = c ? b(c.label) : i("choose"), a("position").textContent = c ? i("position") + " " + c.value + " / " + c.max : "";
  const p = w || !!m || !["in_progress", "not_started"].includes(e.status);
  a("targets").replaceChildren(...((c == null ? void 0 : c.targets) ?? []).map((v) => {
    const T = D(i("to") + " " + v, () => void Se(c.id, v));
    return T.disabled = p, T.dataset.target = String(v), T;
  })), a("undo").disabled = p || e.status === "not_started" || !e.canUndo, a("reset").disabled = w || !!m || e.status === "not_started" || e.scope === "daily" && e.status !== "in_progress", a("hint").disabled = p || e.status === "not_started" || e.hints.length >= 3, a("abandon").disabled = p || e.status === "not_started";
  const h = [5, 15, 30];
  if (a("hint").textContent = e.hints.length >= 3 ? i("allHints") : i("hintCost") + " " + (e.hints.length + 1) + " · −" + h[e.hints.length], a("inscription-details").hidden = !e.inscription, a("inscription").textContent = (e.inscription ? b(e.inscription) : "") + ((te = e.construction) != null && te.marks.length ? " " + i("engraved") + ": " + e.construction.marks.join(" · ") : ""), a("hint-text").replaceChildren(...e.hints.map((v, T) => g("p", T + 1 + ". " + b(v)))), l == null || l.select(j), o !== null) {
    const v = a("targets").querySelector(`button[data-target="${o}"]`);
    v && !v.disabled ? v.focus() : r.focus();
  }
}
function _(t = !0) {
  const e = z();
  if (!e) return;
  const o = e;
  y.classList.add("pk-playing"), y.classList.toggle("pk-crafted", !!o.construction), a("welcome").hidden = o.status !== "not_started", a("play").hidden = !1, a("title").textContent = b(o.title), a("story").textContent = b(o.story), a("difficulty").textContent = i(o.difficulty), a("moves").textContent = String(o.moves), a("score").textContent = String(o.score ?? o.potential), a("time").textContent = I(o.active), a("hint-count").textContent = o.hints.length + " / 3", a("daily").hidden = ["daily", "test-daily", "preview"].includes(o.scope), o.scope.startsWith("practice") ? a("day").textContent = i("practiceMode") : o.scope.startsWith("archive") ? a("day").textContent = o.day + " · " + i("archiveMode") : o.scope.startsWith("test") && (a("day").textContent = i("test")), o.scope === "daily" && (a("day").textContent = i("day") + ((u == null ? void 0 : u.day) === o.day ? " #" + String(u.number).padStart(3, "0") : "") + " · " + o.day), H(), l == null || l.update(o), l || me(), o.status !== "not_started" ? Ee(t) : a("result").hidden = !0;
}
function Ee(t) {
  if (!n) return;
  const e = a("result");
  if (e.hidden = n.status === "in_progress", e.hidden) {
    e.replaceChildren();
    return;
  }
  e.replaceChildren();
  const o = n.status === "completed" ? "done" : n.status === "expired" ? "expired" : "abandoned";
  if (e.append(g("h2", i(o))), n.status === "completed") {
    e.append(g("p", i("artifact") + ": " + b(n.artifact)));
    const c = g("p");
    c.append(g("strong", n.score + " / 100 " + i("points"))), e.append(c, g("p", `${i("moves")}: ${n.moves} · ${i("optimal")}: ${n.optimal} · ${i("time")}: ${I(n.active)}`), g("p", `${i("help")}: ${n.hints.length} · ${i("resets")}: ${n.resets}`));
  }
  const r = g("div");
  if (r.className = "pk-result-actions", n.scope === "daily") {
    const c = g("a", i("ranking"));
    c.href = y.dataset.ranking, r.append(c), e.append(g("p", i("signed")));
  } else n.status !== "expired" && r.append(D(i("restartPractice"), () => void S("reset")));
  n.status === "completed" && r.append(D(i("share"), () => void Pe()));
  const s = g("a", i("more"));
  s.href = new URL("/#katalog", location.href).href, r.append(s), e.append(r), n.scope === "daily" && n.status === "completed" && (u != null && u.account) && e.append(g("p", `${i("streak")}: ${u.account.streak}${u.account.rank ? " · " + i("ranking") + ": " + u.account.rank + "." : ""}`));
  const d = window.diRenderDailyScores;
  if (n.scope === "daily" && n.status === "completed" && (u != null && u.statistics) && d) {
    const c = g("section");
    c.className = "di-score-card", e.append(c), d(c, n.score, u.statistics, { language: x === "cy" ? "sr-Cyrl" : x === "en" ? "en" : "sr", labels: { title: i("results"), distribution: i("distribution"), points: i("points"), range: i("range"), ownRange: i("ownRange"), early: i("early"), better: i("better") } });
  }
  document.dispatchEvent(new CustomEvent("dnevneigre:completed", { detail: { game: "pod-kljucem", mode: n.scope, date: n.day, score: n.score, animate: t } })), t && !n.construction && (e.focus({ preventScroll: !0 }), e.scrollIntoView({ block: "nearest", behavior: matchMedia("(prefers-reduced-motion:reduce)").matches ? "instant" : "smooth" }));
}
async function S(t, e = {}) {
  w || m || !n || (m = { id: n.id, revision: n.revision, requestId: crypto.randomUUID(), command: t, ...e }, await fe());
}
async function fe() {
  var e;
  if (!m || w) return;
  M(!0);
  let t = !1;
  try {
    const { command: o, part: r } = m, s = n == null ? void 0 : n.parts.find((p) => p.id === r), d = await A("action", m);
    m = null;
    const c = (n == null ? void 0 : n.status) === "in_progress" && d.status !== "in_progress";
    if (n = d, c && (n == null ? void 0 : n.scope) === "daily")
      try {
        u = await A("bootstrap");
      } catch {
      }
    if (_(c), a("retry").hidden = !0, f("gate"), o === "move") {
      const p = n == null ? void 0 : n.parts.find((h) => h.id === r);
      (n == null ? void 0 : n.status) !== "completed" && (s == null ? void 0 : s.appearance) === "ring" && ((e = s.visual) == null ? void 0 : e.face) !== "top" && p ? E(b(p.label) + " · " + p.value) : E(i((n == null ? void 0 : n.status) === "completed" ? "unlocked" : (s == null ? void 0 : s.appearance) === "cord" ? "cut" : (s == null ? void 0 : s.appearance) === "peg" ? "tapped" : (s == null ? void 0 : s.appearance) === "screw" ? "unscrewed" : "moved"));
    }
    o !== "heartbeat" && J((s == null ? void 0 : s.appearance) ?? (s == null ? void 0 : s.type) ?? String(o), (n == null ? void 0 : n.status) === "completed"), C == null || C.postMessage({ id: n.id, revision: n.revision }), t = !0;
  } catch (o) {
    o instanceof V && o.status < 500 ? (m = null, o.code === "pk_conflict" ? (f("conflict"), await U()) : o.code === "pk_expired" ? (await U(), f("expired")) : o.code === "pk_blocked" || o.code === "pk_tool" ? (l == null || l.feedback(String((R == null ? void 0 : R.id) ?? "")), J("blocked", !1), E(i(o.code === "pk_tool" ? "wrongTool" : "blocked")), f("gate")) : f(o.code in { pk_session: 1, pk_rate: 1, pk_owner: 1, pk_unavailable: 1 } ? o.code : "error")) : (f("offline"), a("retry").hidden = !1);
  } finally {
    const o = F;
    F = null, M(!1), t && o && ve(o.contact, o.tool);
  }
}
async function U() {
  if (n)
    try {
      n = await A("state?id=" + encodeURIComponent(n.id)), _(!1), a("retry").hidden = !0, f("sync");
    } catch (t) {
      Q(t);
    }
}
async function Se(t, e) {
  R = null;
  const o = z();
  if (!n) {
    await $();
    const r = le();
    if (!r || !o || r.puzzle !== o.puzzle || r.puzzleVersion !== o.puzzleVersion) return;
  }
  await S("move", { part: t, target: e, tool: L });
}
function Q(t) {
  f(t instanceof V && ["pk_session", "pk_rate", "pk_owner", "pk_unavailable"].includes(t.code) ? t.code : "error"), a("retry").hidden = !1;
}
function q(t, e) {
  const o = a("confirm");
  return a("confirm-title").textContent = t, a("confirm-copy").textContent = e, new Promise((r) => {
    const s = (h) => {
      o.close(), a("confirm-yes").removeEventListener("click", d), a("confirm-no").removeEventListener("click", c), o.removeEventListener("cancel", p), r(h);
    }, d = () => s(!0), c = () => s(!1), p = (h) => {
      h.preventDefault(), s(!1);
    };
    a("confirm-yes").addEventListener("click", d), a("confirm-no").addEventListener("click", c), o.addEventListener("cancel", p), o.showModal(), a("confirm-no").focus();
  });
}
async function G(t) {
  w || m || (n == null ? void 0 : n.status) === "in_progress" && !await q(i("confirm"), i("switchCopy")) || (await $(t), a("title").scrollIntoView({ block: "start" }));
}
async function Pe() {
  if (!n || n.status !== "completed") return;
  const t = `🔐 ${i("name")} · ${n.day}
${b(n.title)}
${n.score}/100 ${i("points")}
🧩 ${n.moves} ${i("moves").toLowerCase()}
⏱️ ${I(n.active)}
💡 ${n.hints.length}
${new URL("/pod-kljucem/", location.href)}`;
  try {
    navigator.share ? await navigator.share({ text: t }) : (await navigator.clipboard.writeText(t), f("copied"));
  } catch (e) {
    e instanceof DOMException && e.name === "AbortError" || f("copyFail");
  }
}
function I(t) {
  return String(Math.floor(t / 60)).padStart(2, "0") + ":" + String(t % 60).padStart(2, "0");
}
document.addEventListener("keydown", (t) => {
  t.key === "Escape" && (a("bubble").hidden = !0);
});
a("bubble-close").addEventListener("click", () => {
  a("bubble").hidden = !0;
});
a("start").addEventListener("click", () => void $());
a("part").addEventListener("change", () => {
  j = a("part").value, H();
});
a("undo").addEventListener("click", () => void S("undo"));
a("reset").addEventListener("click", async () => {
  await q(i("reset"), i("resetCopy")) && S("reset");
});
a("abandon").addEventListener("click", async () => {
  await q(i("abandon"), i("abandonCopy")) && S("abandon");
});
a("hint").addEventListener("click", async () => {
  if (!n) return;
  const t = [5, 15, 30][n.hints.length];
  await q(i("hint"), i("hintCopy") + " −" + t) && S("hint");
});
a("camera").addEventListener("click", () => l == null ? void 0 : l.reset());
a("daily").addEventListener("click", () => void G({ mode: "daily" }));
a("sound").addEventListener("click", () => {
  k = !k, a("sound").setAttribute("aria-pressed", String(k)), a("sound").textContent = i(k ? "soundOn" : "soundOff"), a("sound").setAttribute("aria-label", i(k ? "soundOn" : "soundOff")), a("sound").setAttribute("title", i(k ? "soundOn" : "soundOff"));
  try {
    localStorage.setItem("pk-sound", k ? "on" : "off");
  } catch {
  }
  J();
});
a("retry").addEventListener("click", () => {
  m ? fe() : n ? U() : pe();
});
a("language").addEventListener("change", () => {
  x = a("language").value;
  try {
    localStorage.setItem("pk-language", x);
  } catch {
  }
  de();
});
a("theme").addEventListener("click", () => {
  document.documentElement.dataset.pkTheme = document.documentElement.dataset.pkTheme === "dark" ? "light" : "dark", X = !0;
  try {
    localStorage.setItem("dnevne-igrice-tema", document.documentElement.dataset.pkTheme);
  } catch {
  }
  l == null || l.theme(document.documentElement.dataset.pkTheme === "dark");
});
matchMedia("(prefers-color-scheme:dark)").addEventListener("change", (t) => {
  X || (document.documentElement.dataset.pkTheme = t.matches ? "dark" : "light", l == null || l.theme(t.matches));
});
a("report-open").addEventListener("click", () => {
  a("report").showModal();
});
a("report-close").addEventListener("click", () => a("report").close());
a("report-form").addEventListener("submit", async (t) => {
  if (t.preventDefault(), !n) return;
  const e = a("report-form").querySelector("[type=submit]");
  e.disabled = !0;
  try {
    await A("report", { id: n.id, category: a("category").value, description: a("description").value }), a("report-status").textContent = i("saved");
  } catch {
    a("report-status").textContent = i("reportError");
  } finally {
    e.disabled = !1;
  }
});
C == null || C.addEventListener("message", (t) => {
  (n == null ? void 0 : n.id) === t.data.id && n.revision < t.data.revision && !w && !m && U();
});
const ge = () => Y = Date.now();
document.addEventListener("pointerdown", ge, { passive: !0 });
document.addEventListener("keydown", ge);
const Le = setInterval(() => {
  if (u) {
    const t = Math.max(0, Math.floor((Date.parse(u.next) - Date.now()) / 1e3));
    a("next").textContent = String(Math.floor(t / 3600)).padStart(2, "0") + ":" + I(t % 3600), t === 0 && (n == null ? void 0 : n.scope) === "daily" && n.status === "in_progress" && f("fresh");
  }
  (n == null ? void 0 : n.status) === "in_progress" && !document.hidden && Date.now() - Y < 6e4 && Date.now() - Y > 4e3 && !w && !m && S("heartbeat");
}, 2e4);
window.addEventListener("resize", () => {
  a("bubble").hidden = !0;
});
window.addEventListener("offline", () => {
  f("offline"), a("retry").hidden = !1;
});
window.addEventListener("online", () => {
  a("retry").hidden = !1;
});
window.addEventListener("pagehide", () => {
  se = !1, l == null || l.dispose(), clearInterval(Le), clearTimeout(W), C == null || C.close(), O == null || O.close();
}, { once: !0 });
de();
pe();
