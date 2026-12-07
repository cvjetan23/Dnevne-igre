var fe = Object.defineProperty;
var ge = (e, t, o) => t in e ? fe(e, t, { enumerable: !0, configurable: !0, writable: !0, value: o }) : e[t] = o;
var B = (e, t, o) => ge(e, typeof t != "symbol" ? t + "" : t, o);
const N = { inscription: "Natpis na predmetu", results: "Rezultati dana", distribution: "Raspodela poena", range: "Raspon poena", ownRange: "Tvoj raspon", early: "Još se prikupljaju rezultati za poređenje.", better: "Osvojio si više poena od {percent}% ostalih igrača.", name: "Pod ključem", tagline: "SVAKOG DANA NOVA TAJNA", lead: "Istraži predmet. Pronađi mehanizam. Otključaj tajnu.", rules: "Pravila", loading: "Učitavamo izazov…", mystery: "Misteriozna kutija", test: "Privatni pregled — bez javnog rezultata i statistike.", retry: "Poveži se ponovo", welcome: "Jedan dnevni izazov. Bez vremenskog ograničenja.", start: "Započni igru", moves: "Potezi", potential: "Mogući poeni", time: "Aktivno vreme", help: "Pomoć", camera: "Vrati pogled", soundOff: "Zvuk isključen", soundOn: "Zvuk uključen", gesture: "Prevuci pozadinu da okreneš predmet. Dodirni deo da ga izabereš.", explore: "ISTRAŽI MEHANIZME", choose: "Izaberi deo", part: "Vidljivi delovi", undo: "Vrati potez", reset: "Resetuj", hint: "Nagoveštaj", keyboard: "Kontrole i tastatura", keyboardText: "Izaberi deo i njegov sledeći položaj pomoću Tab i Enter. U 3D prikazu strelice rotiraju kameru, a + i − menjaju zum.", abandon: "Odustani od izazova", report: "Prijavi problem", daily: "Današnji izazov", how: "KAKO SE IGRA", oneSecret: "Jedan predmet. Mnogo tragova.", rulesText: "Rotiraj predmet i istraži sve strane. Izaberi deo, pa probaj da ga pomeriš. Blokirani potezi, kamera i zum ne troše poene.", scoreText: "Do 100 poena. Dva poteza preko optimalnog su besplatna; zatim −2 poena po potezu. Nagoveštaji ukupno −5/−15/−30, reset −5. Vraćanje poteza računa se kao potez. Uspešno otključavanje donosi najmanje 10 poena.", midnight: "Novi izazov stiže u ponoć po vremenu u Srbiji. Nedovršeni izazov zatim možeš igrati u arhivi, bez zvaničnih poena.", ranking: "Rang-lista", practiceLabel: "BEZ TAKMIČENJA", practice: "Vežbaonica", practiceText: "Upoznaj kontrole i osnovne mehanizme. Vežbanje ne menja dnevni rezultat.", archive: "Arhiva izazova", next: "Novi izazov za", contact: "Kontakt", privacy: "Politika privatnosti", cancel: "Otkaži", confirm: "Potvrdi", category: "Vrsta problema", description: "Opis problema", diagnostic: "Šaljemo opis, verziju zagonetke i stanje mehanizama. Ne unosi lične ili osetljive podatke.", send: "Pošalji", easy: "Laka", medium: "Srednja", hard: "Teška", day: "Dnevna zagonetka", position: "Položaj", to: "Pomeri na", hintCost: "Otkrij nagoveštaj", resetCopy: "Predmet se vraća na početak. Kazna je 5 poena; dosadašnji potezi i pomoć ostaju.", abandonCopy: "Današnji rezultat biće 0 poena. Vežba i arhiva ostaju dostupne.", hintCopy: "Otkriva se jedan novi trag. Ukupno umanjenje za pomoć:", allHints: "Svi nagoveštaji su otkriveni", done: "Tajna je otključana.", artifact: "Pronađeni artefakt", points: "poena", optimal: "Optimalno", resets: "Resetovanja", share: "Podeli rezultat", more: "Zaigraj još igara", copied: "Rezultat je kopiran.", copyFail: "Kopiranje nije uspelo. Pokušaj ponovo.", saved: "Prijava je sačuvana. Hvala!", emptyArchive: "Ovde će se pojaviti prethodni objavljeni izazovi.", practiceMode: "Vežba — bez zvaničnog rezultata", archiveMode: "Arhiva — bez zvaničnog rezultata", expired: "Današnji izazov je istekao. Nastavi ga u arhivi.", abandoned: "Partija je završena odustajanjem.", sync: "Učitano je potvrđeno stanje.", offline: "Veza je prekinuta. Potvrdi isti zahtev dugmetom za ponovno povezivanje.", blocked: "Mehanizam je blokiran. Istraži druge delove.", conflict: "Partija je promenjena u drugom tabu. Učitavamo sačuvano stanje.", webgl: "3D prikaz nije dostupan. Možeš koristiti tekstualne kontrole mehanizama.", contextLost: "3D prikaz je prekinut. Napredak je sačuvan; osveži stranicu da obnoviš prikaz.", switchCopy: "Trenutni napredak ostaje sačuvan. Želiš li da promeniš zagonetku?", resume: "Nastavi izazov", restartPractice: "Ponovo istraži", roundMode: "Režim", streak: "Niz", signed: "Za mesto na rang-listi koristi zajednički nalog.", fresh: "Stigao je novi dnevni izazov. Osveži stranicu kada završiš pregled.", reportError: "Prijava nije poslata. Proveri opis i pokušaj ponovo.", renderLoading: "Pripremamo 3D predmet…", renderReady: "Predmet je spreman. Izaberi deo ili rotiraj pogled.", gate: "Svaka strana može kriti trag.", hintPenalty: "poena za pomoć", render: "3D prikaz", mechanism: "Mehanizam", unsolvable: "Rešivost", progress: "Napredak", translation: "Prevod", other: "Drugo", score: "Bodovanje", theme: "Promeni temu", stageLabel: "3D predmet. Strelice rotiraju pogled; + i − menjaju zum. Delove možeš birati tekstualnim kontrolama.", imageAlt: "Zatvorena mehanička kutija", busy: "Čuvamo potez…", error: "Zahtev nije potvrđen. Pokušaj ponovo.", pk_session: "Sesija je istekla. Osveži stranicu.", pk_rate: "Previše zahteva. Sačekaj minut.", pk_owner: "Partija nije dostupna na ovoj sesiji.", pk_unavailable: "Igra trenutno nije dostupna." }, ne = { inscription: "Inscription on the object", results: "Daily results", distribution: "Score distribution", range: "Score range", ownRange: "Your range", early: "More results are needed for a comparison.", better: "You scored higher than {percent}% of the other players.", name: "Under Lock & Key", tagline: "A NEW SECRET EVERY DAY", lead: "Explore the object. Find the mechanism. Unlock the secret.", rules: "How to play", loading: "Loading today’s puzzle…", mystery: "A mysterious box", test: "Private preview — excluded from public results and statistics.", retry: "Reconnect", welcome: "One daily puzzle. No time limit.", start: "Start puzzle", moves: "Moves", potential: "Potential score", time: "Active time", help: "Hints", camera: "Reset view", soundOff: "Sound off", soundOn: "Sound on", gesture: "Drag the background to rotate. Tap a part to select it.", explore: "EXPLORE THE MECHANISMS", choose: "Select a part", part: "Visible parts", undo: "Undo move", reset: "Reset", hint: "Hint", keyboard: "Controls and keyboard", keyboardText: "Use Tab and Enter to select a part and its next position. In the 3D view, arrow keys rotate the camera; + and − zoom.", abandon: "Give up this puzzle", report: "Report a problem", daily: "Today’s puzzle", how: "HOW TO PLAY", oneSecret: "One object. Many clues.", rulesText: "Rotate the object and inspect every side. Select a part, then try moving it. Blocked moves, camera movement and zoom carry no penalty.", scoreText: "Up to 100 points. Two moves above optimal are free, then −2 per move. Hints cost a total of −5/−15/−30; reset costs −5. Undo counts as a move. Solving earns at least 10 points.", midnight: "A new puzzle arrives at midnight in Serbia. Continue expired puzzles in the archive without official points.", ranking: "Leaderboard", practiceLabel: "NO COMPETITION", practice: "Practice room", practiceText: "Learn the controls and mechanisms. Practice does not affect your daily result.", archive: "Puzzle archive", next: "Next puzzle in", contact: "Contact", privacy: "Privacy policy", cancel: "Cancel", confirm: "Confirm", category: "Problem category", description: "Describe the problem", diagnostic: "We send your description, puzzle version and mechanism state. Do not include personal or sensitive information.", send: "Send report", easy: "Easy", medium: "Medium", hard: "Hard", day: "Daily puzzle", position: "Position", to: "Move to", hintCost: "Reveal hint", resetCopy: "The object returns to its initial state. This costs 5 points; previous moves and hints remain.", abandonCopy: "Your official result will be 0 points. Practice and the archive remain available.", hintCopy: "One new clue will be revealed. Total hint penalty:", allHints: "All hints revealed", done: "The secret is unlocked.", artifact: "Discovered artifact", points: "points", optimal: "Optimal", resets: "Resets", share: "Share result", more: "Play more games", copied: "Result copied.", copyFail: "Could not copy. Please try again.", saved: "Report saved. Thank you!", emptyArchive: "Previous published puzzles will appear here.", practiceMode: "Practice — no official result", archiveMode: "Archive — no official result", expired: "This daily puzzle has expired. Continue in the archive.", abandoned: "You gave up this puzzle.", sync: "Confirmed state loaded.", offline: "Connection lost. Use Reconnect to retry the same request.", blocked: "This mechanism is blocked. Explore other parts.", conflict: "Another tab changed this puzzle. Loading the saved state.", webgl: "3D is unavailable. You can use the text controls for the mechanisms.", contextLost: "The 3D context was lost. Progress is saved; reload to restore the view.", switchCopy: "Your current progress stays saved. Switch puzzles?", resume: "Continue puzzle", restartPractice: "Explore again", roundMode: "Mode", streak: "Streak", signed: "Use your shared account to appear on the leaderboard.", fresh: "A new daily puzzle is available. Reload when you finish reviewing.", reportError: "Report not sent. Check the description and try again.", renderLoading: "Preparing the 3D object…", renderReady: "The object is ready. Select a part or rotate the view.", gate: "Every side may hold a clue.", hintPenalty: "point hint penalty", render: "3D view", mechanism: "Mechanism", unsolvable: "Solvability", progress: "Progress", translation: "Translation", other: "Other", score: "Scoring", theme: "Change theme", stageLabel: "3D object. Arrow keys rotate; + and − zoom. Parts can also be selected with text controls.", imageAlt: "A closed mechanical puzzle box", busy: "Saving move…", error: "Request not confirmed. Please try again.", pk_session: "Session expired. Reload this page.", pk_rate: "Too many requests. Wait a minute.", pk_owner: "This puzzle is unavailable in this session.", pk_unavailable: "The game is currently unavailable." };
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
Object.assign(ne, {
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
const ye = { Dž: "Џ", dž: "џ", Lj: "Љ", lj: "љ", Nj: "Њ", nj: "њ", A: "А", a: "а", B: "Б", b: "б", C: "Ц", c: "ц", Č: "Ч", č: "ч", Ć: "Ћ", ć: "ћ", D: "Д", d: "д", Đ: "Ђ", đ: "ђ", E: "Е", e: "е", F: "Ф", f: "ф", G: "Г", g: "г", H: "Х", h: "х", I: "И", i: "и", J: "Ј", j: "ј", K: "К", k: "к", L: "Л", l: "л", M: "М", m: "м", N: "Н", n: "н", O: "О", o: "о", P: "П", p: "п", R: "Р", r: "р", S: "С", s: "с", Š: "Ш", š: "ш", T: "Т", t: "т", U: "У", u: "у", V: "В", v: "в", Z: "З", z: "з", Ž: "Ж", ž: "ж" }, ie = (e) => e.replace(/Dž|dž|Lj|lj|Nj|nj|./gu, (t) => ye[t] ?? t), be = (e, t) => t === "en" ? ne[e] ?? N[e] ?? e : t === "cy" ? ie(N[e] ?? e) : N[e] ?? e, ke = (e, t) => t === "en" ? e.en ?? e.sr : t === "cy" ? ie(e.sr ?? "") : e.sr ?? "";
class ze {
  constructor() {
    B(this, "context", new AudioContext());
    B(this, "noise");
    const t = this.context;
    this.noise = t.createBuffer(1, Math.ceil(t.sampleRate * 0.6), t.sampleRate);
    const o = this.noise.getChannelData(0);
    let r = 31;
    for (let s = 0; s < o.length; s++)
      r = r * 16807 % 2147483647, o[s] = r / 10737418235e-1 - 1;
  }
  tone(t, o, r, s) {
    const u = this.context, l = u.currentTime + o, p = u.createOscillator(), f = u.createGain();
    p.type = "sine", p.frequency.setValueAtTime(t, l), p.frequency.exponentialRampToValueAtTime(t * 0.9, l + r), f.gain.setValueAtTime(1e-3, l), f.gain.exponentialRampToValueAtTime(s, l + 8e-3), f.gain.exponentialRampToValueAtTime(1e-3, l + r), p.connect(f).connect(u.destination), p.start(l), p.stop(l + r + 0.01);
  }
  scrape(t, o, r, s = 0) {
    const u = this.context, l = u.currentTime + s, p = u.createBufferSource(), f = u.createBiquadFilter(), S = u.createGain();
    p.buffer = this.noise, f.type = "bandpass", f.frequency.value = t, f.Q.value = 1.4, S.gain.setValueAtTime(1e-3, l), S.gain.linearRampToValueAtTime(r, l + 0.012), S.gain.exponentialRampToValueAtTime(1e-3, l + o), p.connect(f).connect(S).connect(u.destination), p.start(l), p.stop(l + o);
  }
  play(t, o = !1) {
    if (this.context.resume(), t === "blocked") {
      this.tone(130, 0, 0.12, 0.045);
      return;
    }
    if (t === "gear" || t === "rack" || t === "ring")
      for (let r = 0; r < 3; r++)
        this.scrape(1700, 0.035, 0.026, r * 0.04), this.tone(420, r * 0.04, 0.06, 0.012);
    else t === "screw" ? (this.scrape(2300, 0.18, 0.04), this.tone(980, 0.1, 0.08, 0.016)) : t === "cord" ? this.scrape(3200, 0.08, 0.06) : t === "peg" ? (this.tone(160, 0, 0.14, 0.07), this.scrape(500, 0.065, 0.045)) : t === "drawer" || t === "slider" || t === "panel" ? (this.scrape(550, 0.28, 0.04), this.tone(210, 0.2, 0.07, 0.028)) : (this.scrape(900, 0.07, 0.035), this.tone(320, 0, 0.09, 0.025));
    if (o) {
      this.scrape(350, 0.5, 0.035, 0.12);
      for (const [r, s] of [392, 588, 784].entries()) this.tone(s, 0.45 + r * 0.12, 0.45, 0.028);
    }
  }
  close() {
    return this.context.close();
  }
}
const je = ["hand", "screwdriver", "scissors", "hammer"], we = {
  hand: "M8 13V6a2 2 0 0 1 4 0v6-8a2 2 0 0 1 4 0v8-5a2 2 0 0 1 4 0v8c0 5-3 8-7 8h-1c-3 0-4-2-6-5l-3-5a2 2 0 0 1 3-2l2 2",
  screwdriver: "m14 4 6 6-8 8-6-6 8-8Zm-5 11-6 6m11-17 3-3 6 6-3 3",
  scissors: "M7 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm0 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm-1-8 15 11M6 16 21 2M10 13h.01",
  hammer: "m13 3 8 5-3 5-4-3-8 12-4-3 9-12-4-3 3-4 3 3Z"
};
function Z(e) {
  return `<svg viewBox="0 0 24 26" width="26" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${we[e].split(/(?=M)/).map((t) => `<path d="${t}"/>`).join("")}</svg>`;
}
function te(e, t, o) {
  return t.filter((s) => o < 0 ? s < e : s > e).sort((s, u) => Math.abs(s - e) - Math.abs(u - e))[0];
}
const y = document.querySelector("#pk-app"), a = (e) => document.getElementById("pk-" + e), i = (e) => be(e, w), k = (e) => ke(e, w);
let w = "sr", n = null, d = null, c = null, j = "", x = !1, m = null, b = !1, O = null, re = !0, K = !1, ae = !1, Y = Date.now(), L = "hand", se = null, W = 0, R = null;
const z = () => n ?? se, ce = () => n;
let G = !1;
try {
  const e = localStorage.getItem("pk-language");
  (e === "sr" || e === "cy" || e === "en") && (w = e), b = localStorage.getItem("pk-sound") === "on", G = ["dark", "light"].includes(localStorage.getItem("dnevne-igrice-tema") ?? "");
} catch {
}
const C = "BroadcastChannel" in window ? new BroadcastChannel("pod-kljucem") : null;
class V extends Error {
  constructor(t, o) {
    super(t), this.code = t, this.status = o;
  }
}
function xe(e) {
  const t = new URL(y.dataset.api);
  if (t.searchParams.has("rest_route")) {
    const [o, r] = e.split("?");
    return t.searchParams.set("rest_route", t.searchParams.get("rest_route").replace(/\/?$/, "/") + o), new URLSearchParams(r).forEach((s, u) => t.searchParams.set(u, s)), t;
  }
  return new URL(e, t);
}
async function A(e, t) {
  const o = { "X-PK-Token": y.dataset.token };
  y.dataset.nonce && (o["X-WP-Nonce"] = y.dataset.nonce), y.dataset.preview && (o["X-PK-Preview"] = "1"), t && (o["Content-Type"] = "application/json");
  const r = await fetch(xe(e), { method: t ? "POST" : "GET", credentials: "same-origin", headers: o, body: t ? JSON.stringify(t) : void 0, cache: "no-store" });
  let s;
  try {
    s = await r.json();
  } catch {
    throw new V("error", r.status);
  }
  if (!r.ok) throw new V(s.code ?? "error", r.status);
  return s;
}
function v(e) {
  a("message").classList.toggle("pk-message-info", ["gate", "renderReady", "busy", "sync"].includes(e)), a("message").textContent = i(e);
}
function M(e) {
  x = e, y.setAttribute("aria-busy", String(e)), c == null || c.lock(e || !!m);
  for (const t of document.querySelectorAll("#pk-targets button,#pk-start,#pk-undo,#pk-reset,#pk-hint,#pk-abandon")) t.disabled = e || !!m;
  !e && z() && H();
}
function F(e = "tap", t = (n == null ? void 0 : n.status) === "completed") {
  if (b)
    try {
      O ?? (O = new ze()), O.play(e, t);
    } catch {
    }
}
function g(e, t) {
  const o = document.createElement(e);
  return t && (o.textContent = t), o;
}
function D(e, t) {
  const o = document.createElement("button");
  return o.type = "button", o.textContent = e, o.addEventListener("click", t), o;
}
function le() {
  document.documentElement.lang = w === "en" ? "en" : w === "cy" ? "sr-Cyrl" : "sr-Latn", document.querySelectorAll("[data-i18n]").forEach((e) => e.textContent = i(e.dataset.i18n)), a("theme").setAttribute("aria-label", i("theme")), a("sound").textContent = i(b ? "soundOn" : "soundOff"), a("sound").setAttribute("aria-label", i(b ? "soundOn" : "soundOff")), a("sound").setAttribute("title", i(b ? "soundOn" : "soundOff")), a("sound").setAttribute("aria-pressed", String(b)), a("stage").setAttribute("aria-label", i("stageLabel")), a("bubble-close").setAttribute("aria-label", i("close")), me(), document.querySelectorAll("#pk-category option").forEach((e) => e.textContent = i(e.value)), a("language").setAttribute("aria-label", "Jezik / Language"), a("language").value = w, d && de(), z() && _(!1);
}
function de() {
  if (!d) return;
  const e = Math.max(0, Math.floor((Date.parse(d.next) - Date.now()) / 1e3));
  a("next").textContent = String(Math.floor(e / 3600)).padStart(2, "0") + ":" + I(e % 3600), a("day").textContent = i("day") + " #" + String(d.number).padStart(3, "0") + " · " + d.day, n || (a("title").textContent = k(d.title), a("story").textContent = k(d.story), a("difficulty").textContent = i(d.difficulty)), a("practice").replaceChildren(...d.practice.map((t) => D(k(t.title), () => J({ mode: "practice", puzzle: t.id })))), a("archive").replaceChildren(...d.archive.length ? d.archive.map((t) => D(t.day + " · " + k(t.title), () => J({ mode: "archive", day: t.day }))) : [g("p", i("emptyArchive"))]);
}
async function ue() {
  M(!0);
  try {
    d = await A("bootstrap" + (y.dataset.preview ? "?preview=" + encodeURIComponent(y.dataset.preview) : "")), se = d.preview, de(), d.round && !y.dataset.preview && (n = d.round), _(!1), v("gate"), a("retry").hidden = !0, a("start").disabled = !1;
  } catch (e) {
    X(e);
  } finally {
    M(!1);
  }
}
async function $(e = { mode: y.dataset.preview ? "test" : "daily", ...y.dataset.preview ? { puzzle: y.dataset.preview } : {} }) {
  if (!(x || m)) {
    M(!0);
    try {
      if (n = await A("start", e), (n == null ? void 0 : n.scope) === "daily" && (d == null ? void 0 : d.day) !== n.day)
        try {
          d = await A("bootstrap");
        } catch {
        }
      j = "", _(!1), a("retry").hidden = !0, v("gate"), pe();
    } catch (t) {
      X(t);
    } finally {
      M(!1);
    }
  }
}
async function pe() {
  if (!(c || K || ae || !z())) {
    K = !0, a("render-loading").hidden = !1;
    try {
      const e = await import("./renderer-Cln5roWy.js");
      if (!re || !z()) return;
      c = new e.PuzzleRenderer(a("stage"), (t) => void Te(t), (t) => {
        v(t), t === "contextLost" && oe();
      }), c.theme(document.documentElement.dataset.pkTheme === "dark"), c.toolCursor(Z(L)), c.update(z()), j && c.select(j), a("render-loading").hidden = !0;
    } catch {
      ae = !0, oe();
    } finally {
      K = !1;
    }
  }
}
function oe() {
  a("render-loading").textContent = i("webgl"), a("accessible").open = !0, v("webgl");
}
function me() {
  var t, o;
  const e = (t = document.activeElement) == null ? void 0 : t.dataset.tool;
  a("tools").replaceChildren(...je.map((r) => {
    const s = D("", () => {
      L = r, me();
    });
    return s.innerHTML = Z(r), s.append(g("span", i("tool_" + r))), s.dataset.tool = r, s.setAttribute("aria-pressed", String(L === r)), s.title = i("tool_" + r), s;
  })), a("stage").dataset.tool = L, c == null || c.toolCursor(Z(L)), e && ((o = a("tools").querySelector(`[data-tool="${e}"]`)) == null || o.focus());
}
function P(e, t = R) {
  clearTimeout(W);
  const o = a("bubble"), r = a("stage").getBoundingClientRect();
  a("bubble-text").textContent = e, o.hidden = !1;
  const s = t ? t.x - r.left : r.width / 2, u = t ? t.y - r.top : r.height * 0.55;
  o.style.left = Math.max(12, Math.min(s - 110, r.width - o.offsetWidth - 12)) + "px", o.style.top = Math.max(12, Math.min(u - o.offsetHeight - 20, r.height - o.offsetHeight - 12)) + "px", W = window.setTimeout(() => o.hidden = !0, 6500);
}
async function Te(e) {
  if (x || m || !z()) return;
  if (R = e, !e.id) {
    if (e.inscription) {
      P(i("engraved") + ": " + e.inscription);
      return;
    }
    const u = z().inscription;
    P(z().construction ? i("inspect") : u ? k(u) : i("inspect"));
    return;
  }
  const t = L;
  if (j = e.id, c == null || c.select(j), H(), n && n.status !== "in_progress") {
    P(i("finished"));
    return;
  }
  const o = z(), r = o.parts.find((u) => u.id === e.id);
  if (!r) return;
  let s = te(r.value, r.targets, e.direction);
  if (s === void 0 && !e.drag && r.type !== "rotator" && !["screw", "cord", "peg"].includes(r.appearance ?? "") && (s = te(r.value, r.targets, -e.direction)), s === void 0) {
    P(i("endStop"));
    return;
  }
  if (!n) {
    await $();
    const u = ce();
    if (!u) return;
    if (u.puzzle !== o.puzzle || u.puzzleVersion !== o.puzzleVersion) {
      P(i("changedPuzzle"));
      return;
    }
  }
  await E("move", { part: e.id, target: s, tool: t });
}
function H() {
  var S, Q, ee;
  const e = z();
  if (!e) return;
  const t = e, o = (S = document.activeElement) != null && S.closest("#pk-targets") ? document.activeElement.dataset.target ?? null : null, r = a("part"), s = t.parts.map((h) => {
    const T = document.createElement("option");
    return T.value = h.id, T.textContent = k(h.label), T;
  });
  t.parts.some((h) => h.id === j) || (j = ((Q = t.parts[0]) == null ? void 0 : Q.id) ?? "");
  const u = document.activeElement === r;
  r.replaceChildren(...s), r.value = j, u && r.focus();
  const l = t.parts.find((h) => h.id === j);
  a("control-title").textContent = l ? k(l.label) : i("choose"), a("position").textContent = l ? i("position") + " " + l.value + " / " + l.max : "";
  const p = x || !!m || !["in_progress", "not_started"].includes(t.status);
  a("targets").replaceChildren(...((l == null ? void 0 : l.targets) ?? []).map((h) => {
    const T = D(i("to") + " " + h, () => void Ee(l.id, h));
    return T.disabled = p, T.dataset.target = String(h), T;
  })), a("undo").disabled = p || t.status === "not_started" || !t.canUndo, a("reset").disabled = x || !!m || t.status === "not_started" || t.scope === "daily" && t.status !== "in_progress", a("hint").disabled = p || t.status === "not_started" || t.hints.length >= 3, a("abandon").disabled = p || t.status === "not_started";
  const f = [5, 15, 30];
  if (a("hint").textContent = t.hints.length >= 3 ? i("allHints") : i("hintCost") + " " + (t.hints.length + 1) + " · −" + f[t.hints.length], a("inscription-details").hidden = !t.inscription, a("inscription").textContent = (t.inscription ? k(t.inscription) : "") + ((ee = t.construction) != null && ee.marks.length ? " " + i("engraved") + ": " + t.construction.marks.join(" · ") : ""), a("hint-text").replaceChildren(...t.hints.map((h, T) => g("p", T + 1 + ". " + k(h)))), c == null || c.select(j), o !== null) {
    const h = a("targets").querySelector(`button[data-target="${o}"]`);
    h && !h.disabled ? h.focus() : r.focus();
  }
}
function _(e = !0) {
  const t = z();
  if (!t) return;
  const o = t;
  y.classList.add("pk-playing"), y.classList.toggle("pk-crafted", !!o.construction), a("welcome").hidden = o.status !== "not_started", a("play").hidden = !1, a("title").textContent = k(o.title), a("story").textContent = k(o.story), a("difficulty").textContent = i(o.difficulty), a("moves").textContent = String(o.moves), a("score").textContent = String(o.score ?? o.potential), a("time").textContent = I(o.active), a("hint-count").textContent = o.hints.length + " / 3", a("daily").hidden = ["daily", "test-daily", "preview"].includes(o.scope), o.scope.startsWith("practice") ? a("day").textContent = i("practiceMode") : o.scope.startsWith("archive") ? a("day").textContent = o.day + " · " + i("archiveMode") : o.scope.startsWith("test") && (a("day").textContent = i("test")), o.scope === "daily" && (a("day").textContent = i("day") + ((d == null ? void 0 : d.day) === o.day ? " #" + String(d.number).padStart(3, "0") : "") + " · " + o.day), H(), c == null || c.update(o), c || pe(), o.status !== "not_started" ? Ce(e) : a("result").hidden = !0;
}
function Ce(e) {
  if (!n) return;
  const t = a("result");
  if (t.hidden = n.status === "in_progress", t.hidden) {
    t.replaceChildren();
    return;
  }
  t.replaceChildren();
  const o = n.status === "completed" ? "done" : n.status === "expired" ? "expired" : "abandoned";
  if (t.append(g("h2", i(o))), n.status === "completed") {
    t.append(g("p", i("artifact") + ": " + k(n.artifact)));
    const l = g("p");
    l.append(g("strong", n.score + " / 100 " + i("points"))), t.append(l, g("p", `${i("moves")}: ${n.moves} · ${i("optimal")}: ${n.optimal} · ${i("time")}: ${I(n.active)}`), g("p", `${i("help")}: ${n.hints.length} · ${i("resets")}: ${n.resets}`));
  }
  const r = g("div");
  if (r.className = "pk-result-actions", n.scope === "daily") {
    const l = g("a", i("ranking"));
    l.href = y.dataset.ranking, r.append(l), t.append(g("p", i("signed")));
  } else n.status !== "expired" && r.append(D(i("restartPractice"), () => void E("reset")));
  n.status === "completed" && r.append(D(i("share"), () => void Se()));
  const s = g("a", i("more"));
  s.href = new URL("/#katalog", location.href).href, r.append(s), t.append(r), n.scope === "daily" && n.status === "completed" && (d != null && d.account) && t.append(g("p", `${i("streak")}: ${d.account.streak}${d.account.rank ? " · " + i("ranking") + ": " + d.account.rank + "." : ""}`));
  const u = window.diRenderDailyScores;
  if (n.scope === "daily" && n.status === "completed" && (d != null && d.statistics) && u) {
    const l = g("section");
    l.className = "di-score-card", t.append(l), u(l, n.score, d.statistics, { language: w === "cy" ? "sr-Cyrl" : w === "en" ? "en" : "sr", labels: { title: i("results"), distribution: i("distribution"), points: i("points"), range: i("range"), ownRange: i("ownRange"), early: i("early"), better: i("better") } });
  }
  document.dispatchEvent(new CustomEvent("dnevneigre:completed", { detail: { game: "pod-kljucem", mode: n.scope, date: n.day, score: n.score, animate: e } })), e && !n.construction && (t.focus({ preventScroll: !0 }), t.scrollIntoView({ block: "nearest", behavior: matchMedia("(prefers-reduced-motion:reduce)").matches ? "instant" : "smooth" }));
}
async function E(e, t = {}) {
  x || m || !n || (m = { id: n.id, revision: n.revision, requestId: crypto.randomUUID(), command: e, ...t }, await he());
}
async function he() {
  if (!(!m || x)) {
    M(!0);
    try {
      const e = m.command, t = m.part, o = n == null ? void 0 : n.parts.find((u) => u.id === t), r = await A("action", m);
      m = null;
      const s = (n == null ? void 0 : n.status) === "in_progress" && r.status !== "in_progress";
      if (n = r, s && (n == null ? void 0 : n.scope) === "daily")
        try {
          d = await A("bootstrap");
        } catch {
        }
      _(s), a("retry").hidden = !0, v("gate"), e === "move" && P(i((n == null ? void 0 : n.status) === "completed" ? "unlocked" : (o == null ? void 0 : o.appearance) === "cord" ? "cut" : (o == null ? void 0 : o.appearance) === "peg" ? "tapped" : (o == null ? void 0 : o.appearance) === "screw" ? "unscrewed" : "moved")), e !== "heartbeat" && F((o == null ? void 0 : o.appearance) ?? (o == null ? void 0 : o.type) ?? String(e), (n == null ? void 0 : n.status) === "completed"), C == null || C.postMessage({ id: n.id, revision: n.revision });
    } catch (e) {
      e instanceof V && e.status < 500 ? (m = null, e.code === "pk_conflict" ? (v("conflict"), await U()) : e.code === "pk_expired" ? (await U(), v("expired")) : e.code === "pk_blocked" || e.code === "pk_tool" ? (c == null || c.feedback(String((R == null ? void 0 : R.id) ?? "")), F("blocked", !1), P(i(e.code === "pk_tool" ? "wrongTool" : "blocked")), v("gate")) : v(e.code in { pk_session: 1, pk_rate: 1, pk_owner: 1, pk_unavailable: 1 } ? e.code : "error")) : (v("offline"), a("retry").hidden = !1);
    } finally {
      M(!1);
    }
  }
}
async function U() {
  if (n)
    try {
      n = await A("state?id=" + encodeURIComponent(n.id)), _(!1), a("retry").hidden = !0, v("sync");
    } catch (e) {
      X(e);
    }
}
async function Ee(e, t) {
  R = null;
  const o = z();
  if (!n) {
    await $();
    const r = ce();
    if (!r || !o || r.puzzle !== o.puzzle || r.puzzleVersion !== o.puzzleVersion) return;
  }
  await E("move", { part: e, target: t, tool: L });
}
function X(e) {
  v(e instanceof V && ["pk_session", "pk_rate", "pk_owner", "pk_unavailable"].includes(e.code) ? e.code : "error"), a("retry").hidden = !1;
}
function q(e, t) {
  const o = a("confirm");
  return a("confirm-title").textContent = e, a("confirm-copy").textContent = t, new Promise((r) => {
    const s = (f) => {
      o.close(), a("confirm-yes").removeEventListener("click", u), a("confirm-no").removeEventListener("click", l), o.removeEventListener("cancel", p), r(f);
    }, u = () => s(!0), l = () => s(!1), p = (f) => {
      f.preventDefault(), s(!1);
    };
    a("confirm-yes").addEventListener("click", u), a("confirm-no").addEventListener("click", l), o.addEventListener("cancel", p), o.showModal(), a("confirm-no").focus();
  });
}
async function J(e) {
  x || m || (n == null ? void 0 : n.status) === "in_progress" && !await q(i("confirm"), i("switchCopy")) || (await $(e), a("title").scrollIntoView({ block: "start" }));
}
async function Se() {
  if (!n || n.status !== "completed") return;
  const e = `🔐 ${i("name")} · ${n.day}
${k(n.title)}
${n.score}/100 ${i("points")}
🧩 ${n.moves} ${i("moves").toLowerCase()}
⏱️ ${I(n.active)}
💡 ${n.hints.length}
${new URL("/pod-kljucem/", location.href)}`;
  try {
    navigator.share ? await navigator.share({ text: e }) : (await navigator.clipboard.writeText(e), v("copied"));
  } catch (t) {
    t instanceof DOMException && t.name === "AbortError" || v("copyFail");
  }
}
function I(e) {
  return String(Math.floor(e / 60)).padStart(2, "0") + ":" + String(e % 60).padStart(2, "0");
}
document.addEventListener("keydown", (e) => {
  e.key === "Escape" && (a("bubble").hidden = !0);
});
a("bubble-close").addEventListener("click", () => {
  a("bubble").hidden = !0;
});
a("start").addEventListener("click", () => void $());
a("part").addEventListener("change", () => {
  j = a("part").value, H();
});
a("undo").addEventListener("click", () => void E("undo"));
a("reset").addEventListener("click", async () => {
  await q(i("reset"), i("resetCopy")) && E("reset");
});
a("abandon").addEventListener("click", async () => {
  await q(i("abandon"), i("abandonCopy")) && E("abandon");
});
a("hint").addEventListener("click", async () => {
  if (!n) return;
  const e = [5, 15, 30][n.hints.length];
  await q(i("hint"), i("hintCopy") + " −" + e) && E("hint");
});
a("camera").addEventListener("click", () => c == null ? void 0 : c.reset());
a("daily").addEventListener("click", () => void J({ mode: "daily" }));
a("sound").addEventListener("click", () => {
  b = !b, a("sound").setAttribute("aria-pressed", String(b)), a("sound").textContent = i(b ? "soundOn" : "soundOff"), a("sound").setAttribute("aria-label", i(b ? "soundOn" : "soundOff")), a("sound").setAttribute("title", i(b ? "soundOn" : "soundOff"));
  try {
    localStorage.setItem("pk-sound", b ? "on" : "off");
  } catch {
  }
  F();
});
a("retry").addEventListener("click", () => {
  m ? he() : n ? U() : ue();
});
a("language").addEventListener("change", () => {
  w = a("language").value;
  try {
    localStorage.setItem("pk-language", w);
  } catch {
  }
  le();
});
a("theme").addEventListener("click", () => {
  document.documentElement.dataset.pkTheme = document.documentElement.dataset.pkTheme === "dark" ? "light" : "dark", G = !0;
  try {
    localStorage.setItem("dnevne-igrice-tema", document.documentElement.dataset.pkTheme);
  } catch {
  }
  c == null || c.theme(document.documentElement.dataset.pkTheme === "dark");
});
matchMedia("(prefers-color-scheme:dark)").addEventListener("change", (e) => {
  G || (document.documentElement.dataset.pkTheme = e.matches ? "dark" : "light", c == null || c.theme(e.matches));
});
a("report-open").addEventListener("click", () => {
  a("report").showModal();
});
a("report-close").addEventListener("click", () => a("report").close());
a("report-form").addEventListener("submit", async (e) => {
  if (e.preventDefault(), !n) return;
  const t = a("report-form").querySelector("[type=submit]");
  t.disabled = !0;
  try {
    await A("report", { id: n.id, category: a("category").value, description: a("description").value }), a("report-status").textContent = i("saved");
  } catch {
    a("report-status").textContent = i("reportError");
  } finally {
    t.disabled = !1;
  }
});
C == null || C.addEventListener("message", (e) => {
  (n == null ? void 0 : n.id) === e.data.id && n.revision < e.data.revision && !x && !m && U();
});
const ve = () => Y = Date.now();
document.addEventListener("pointerdown", ve, { passive: !0 });
document.addEventListener("keydown", ve);
const Pe = setInterval(() => {
  if (d) {
    const e = Math.max(0, Math.floor((Date.parse(d.next) - Date.now()) / 1e3));
    a("next").textContent = String(Math.floor(e / 3600)).padStart(2, "0") + ":" + I(e % 3600), e === 0 && (n == null ? void 0 : n.scope) === "daily" && n.status === "in_progress" && v("fresh");
  }
  (n == null ? void 0 : n.status) === "in_progress" && !document.hidden && Date.now() - Y < 6e4 && Date.now() - Y > 4e3 && !x && !m && E("heartbeat");
}, 2e4);
window.addEventListener("resize", () => {
  a("bubble").hidden = !0;
});
window.addEventListener("offline", () => {
  v("offline"), a("retry").hidden = !1;
});
window.addEventListener("online", () => {
  a("retry").hidden = !1;
});
window.addEventListener("pagehide", () => {
  re = !1, c == null || c.dispose(), clearInterval(Pe), clearTimeout(W), C == null || C.close(), O == null || O.close();
}, { once: !0 });
le();
ue();
