const O = { inscription: "Natpis na predmetu", results: "Rezultati dana", distribution: "Raspodela poena", range: "Raspon poena", ownRange: "Tvoj raspon", early: "Još se prikupljaju rezultati za poređenje.", better: "Osvojio si više poena od {percent}% ostalih igrača.", name: "Pod ključem", tagline: "SVAKOG DANA NOVA TAJNA", lead: "Istraži predmet. Pronađi mehanizam. Otključaj tajnu.", rules: "Pravila", loading: "Učitavamo izazov…", mystery: "Misteriozna kutija", test: "Privatni pregled — bez javnog rezultata i statistike.", retry: "Poveži se ponovo", welcome: "Jedan dnevni izazov. Bez vremenskog ograničenja.", start: "Započni igru", moves: "Potezi", potential: "Mogući poeni", time: "Aktivno vreme", help: "Pomoć", camera: "Vrati pogled", soundOff: "Zvuk isključen", soundOn: "Zvuk uključen", gesture: "Prevuci pozadinu da okreneš predmet. Dodirni deo da ga izabereš.", explore: "ISTRAŽI MEHANIZME", choose: "Izaberi deo", part: "Vidljivi delovi", undo: "Vrati potez", reset: "Resetuj", hint: "Nagoveštaj", keyboard: "Kontrole i tastatura", keyboardText: "Izaberi deo i njegov sledeći položaj pomoću Tab i Enter. U 3D prikazu strelice rotiraju kameru, a + i − menjaju zum.", abandon: "Odustani od izazova", report: "Prijavi problem", daily: "Današnji izazov", how: "KAKO SE IGRA", oneSecret: "Jedan predmet. Mnogo tragova.", rulesText: "Rotiraj predmet i istraži sve strane. Izaberi deo, pa probaj da ga pomeriš. Blokirani potezi, kamera i zum ne troše poene.", scoreText: "Do 100 poena. Dva poteza preko optimalnog su besplatna; zatim −2 poena po potezu. Nagoveštaji ukupno −5/−15/−30, reset −5. Vraćanje poteza računa se kao potez. Uspešno otključavanje donosi najmanje 10 poena.", midnight: "Novi izazov stiže u ponoć po vremenu u Srbiji. Nedovršeni izazov zatim možeš igrati u arhivi, bez zvaničnih poena.", ranking: "Rang-lista", practiceLabel: "BEZ TAKMIČENJA", practice: "Vežbaonica", practiceText: "Upoznaj kontrole i osnovne mehanizme. Vežbanje ne menja dnevni rezultat.", archive: "Arhiva izazova", next: "Novi izazov za", contact: "Kontakt", privacy: "Politika privatnosti", cancel: "Otkaži", confirm: "Potvrdi", category: "Vrsta problema", description: "Opis problema", diagnostic: "Šaljemo opis, verziju zagonetke i stanje mehanizama. Ne unosi lične ili osetljive podatke.", send: "Pošalji", easy: "Laka", medium: "Srednja", hard: "Teška", day: "Dnevna zagonetka", position: "Položaj", to: "Pomeri na", hintCost: "Otkrij nagoveštaj", resetCopy: "Predmet se vraća na početak. Kazna je 5 poena; dosadašnji potezi i pomoć ostaju.", abandonCopy: "Današnji rezultat biće 0 poena. Vežba i arhiva ostaju dostupne.", hintCopy: "Otkriva se jedan novi trag. Ukupno umanjenje za pomoć:", allHints: "Svi nagoveštaji su otkriveni", done: "Tajna je otključana.", artifact: "Pronađeni artefakt", points: "poena", optimal: "Optimalno", resets: "Resetovanja", share: "Podeli rezultat", more: "Zaigraj još igara", copied: "Rezultat je kopiran.", copyFail: "Kopiranje nije uspelo. Pokušaj ponovo.", saved: "Prijava je sačuvana. Hvala!", emptyArchive: "Ovde će se pojaviti prethodni objavljeni izazovi.", practiceMode: "Vežba — bez zvaničnog rezultata", archiveMode: "Arhiva — bez zvaničnog rezultata", expired: "Današnji izazov je istekao. Nastavi ga u arhivi.", abandoned: "Partija je završena odustajanjem.", sync: "Učitano je potvrđeno stanje.", offline: "Veza je prekinuta. Potvrdi isti zahtev dugmetom za ponovno povezivanje.", blocked: "Mehanizam je blokiran. Istraži druge delove.", conflict: "Partija je promenjena u drugom tabu. Učitavamo sačuvano stanje.", webgl: "3D prikaz nije dostupan. Možeš koristiti tekstualne kontrole mehanizama.", contextLost: "3D prikaz je prekinut. Napredak je sačuvan; osveži stranicu da obnoviš prikaz.", switchCopy: "Trenutni napredak ostaje sačuvan. Želiš li da promeniš zagonetku?", resume: "Nastavi izazov", restartPractice: "Ponovo istraži", roundMode: "Režim", streak: "Niz", signed: "Za mesto na rang-listi koristi zajednički nalog.", fresh: "Stigao je novi dnevni izazov. Osveži stranicu kada završiš pregled.", reportError: "Prijava nije poslata. Proveri opis i pokušaj ponovo.", renderLoading: "Pripremamo 3D predmet…", renderReady: "Predmet je spreman. Izaberi deo ili rotiraj pogled.", gate: "Svaka strana može kriti trag.", hintPenalty: "poena za pomoć", render: "3D prikaz", mechanism: "Mehanizam", unsolvable: "Rešivost", progress: "Napredak", translation: "Prevod", other: "Drugo", score: "Bodovanje", theme: "Promeni temu", stageLabel: "3D predmet. Strelice rotiraju pogled; + i − menjaju zum. Delove možeš birati tekstualnim kontrolama.", imageAlt: "Zatvorena mehanička kutija", busy: "Čuvamo potez…", error: "Zahtev nije potvrđen. Pokušaj ponovo.", pk_session: "Sesija je istekla. Osveži stranicu.", pk_rate: "Previše zahteva. Sačekaj minut.", pk_owner: "Partija nije dostupna na ovoj sesiji.", pk_unavailable: "Igra trenutno nije dostupna." }, ee = { inscription: "Inscription on the object", results: "Daily results", distribution: "Score distribution", range: "Score range", ownRange: "Your range", early: "More results are needed for a comparison.", better: "You scored higher than {percent}% of the other players.", name: "Under Lock & Key", tagline: "A NEW SECRET EVERY DAY", lead: "Explore the object. Find the mechanism. Unlock the secret.", rules: "How to play", loading: "Loading today’s puzzle…", mystery: "A mysterious box", test: "Private preview — excluded from public results and statistics.", retry: "Reconnect", welcome: "One daily puzzle. No time limit.", start: "Start puzzle", moves: "Moves", potential: "Potential score", time: "Active time", help: "Hints", camera: "Reset view", soundOff: "Sound off", soundOn: "Sound on", gesture: "Drag the background to rotate. Tap a part to select it.", explore: "EXPLORE THE MECHANISMS", choose: "Select a part", part: "Visible parts", undo: "Undo move", reset: "Reset", hint: "Hint", keyboard: "Controls and keyboard", keyboardText: "Use Tab and Enter to select a part and its next position. In the 3D view, arrow keys rotate the camera; + and − zoom.", abandon: "Give up this puzzle", report: "Report a problem", daily: "Today’s puzzle", how: "HOW TO PLAY", oneSecret: "One object. Many clues.", rulesText: "Rotate the object and inspect every side. Select a part, then try moving it. Blocked moves, camera movement and zoom carry no penalty.", scoreText: "Up to 100 points. Two moves above optimal are free, then −2 per move. Hints cost a total of −5/−15/−30; reset costs −5. Undo counts as a move. Solving earns at least 10 points.", midnight: "A new puzzle arrives at midnight in Serbia. Continue expired puzzles in the archive without official points.", ranking: "Leaderboard", practiceLabel: "NO COMPETITION", practice: "Practice room", practiceText: "Learn the controls and mechanisms. Practice does not affect your daily result.", archive: "Puzzle archive", next: "Next puzzle in", contact: "Contact", privacy: "Privacy policy", cancel: "Cancel", confirm: "Confirm", category: "Problem category", description: "Describe the problem", diagnostic: "We send your description, puzzle version and mechanism state. Do not include personal or sensitive information.", send: "Send report", easy: "Easy", medium: "Medium", hard: "Hard", day: "Daily puzzle", position: "Position", to: "Move to", hintCost: "Reveal hint", resetCopy: "The object returns to its initial state. This costs 5 points; previous moves and hints remain.", abandonCopy: "Your official result will be 0 points. Practice and the archive remain available.", hintCopy: "One new clue will be revealed. Total hint penalty:", allHints: "All hints revealed", done: "The secret is unlocked.", artifact: "Discovered artifact", points: "points", optimal: "Optimal", resets: "Resets", share: "Share result", more: "Play more games", copied: "Result copied.", copyFail: "Could not copy. Please try again.", saved: "Report saved. Thank you!", emptyArchive: "Previous published puzzles will appear here.", practiceMode: "Practice — no official result", archiveMode: "Archive — no official result", expired: "This daily puzzle has expired. Continue in the archive.", abandoned: "You gave up this puzzle.", sync: "Confirmed state loaded.", offline: "Connection lost. Use Reconnect to retry the same request.", blocked: "This mechanism is blocked. Explore other parts.", conflict: "Another tab changed this puzzle. Loading the saved state.", webgl: "3D is unavailable. You can use the text controls for the mechanisms.", contextLost: "The 3D context was lost. Progress is saved; reload to restore the view.", switchCopy: "Your current progress stays saved. Switch puzzles?", resume: "Continue puzzle", restartPractice: "Explore again", roundMode: "Mode", streak: "Streak", signed: "Use your shared account to appear on the leaderboard.", fresh: "A new daily puzzle is available. Reload when you finish reviewing.", reportError: "Report not sent. Check the description and try again.", renderLoading: "Preparing the 3D object…", renderReady: "The object is ready. Select a part or rotate the view.", gate: "Every side may hold a clue.", hintPenalty: "point hint penalty", render: "3D view", mechanism: "Mechanism", unsolvable: "Solvability", progress: "Progress", translation: "Translation", other: "Other", score: "Scoring", theme: "Change theme", stageLabel: "3D object. Arrow keys rotate; + and − zoom. Parts can also be selected with text controls.", imageAlt: "A closed mechanical puzzle box", busy: "Saving move…", error: "Request not confirmed. Please try again.", pk_session: "Session expired. Reload this page.", pk_rate: "Too many requests. Wait a minute.", pk_owner: "This puzzle is unavailable in this session.", pk_unavailable: "The game is currently unavailable." };
Object.assign(O, {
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
Object.assign(ee, {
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
const he = { Dž: "Џ", dž: "џ", Lj: "Љ", lj: "љ", Nj: "Њ", nj: "њ", A: "А", a: "а", B: "Б", b: "б", C: "Ц", c: "ц", Č: "Ч", č: "ч", Ć: "Ћ", ć: "ћ", D: "Д", d: "д", Đ: "Ђ", đ: "ђ", E: "Е", e: "е", F: "Ф", f: "ф", G: "Г", g: "г", H: "Х", h: "х", I: "И", i: "и", J: "Ј", j: "ј", K: "К", k: "к", L: "Л", l: "л", M: "М", m: "м", N: "Н", n: "н", O: "О", o: "о", P: "П", p: "п", R: "Р", r: "р", S: "С", s: "с", Š: "Ш", š: "ш", T: "Т", t: "т", U: "У", u: "у", V: "В", v: "в", Z: "З", z: "з", Ž: "Ж", ž: "ж" }, te = (e) => e.replace(/Dž|dž|Lj|lj|Nj|nj|./gu, (t) => he[t] ?? t), ve = (e, t) => t === "en" ? ee[e] ?? O[e] ?? e : t === "cy" ? te(O[e] ?? e) : O[e] ?? e, fe = (e, t) => t === "en" ? e.en ?? e.sr : t === "cy" ? te(e.sr ?? "") : e.sr ?? "", ge = ["hand", "screwdriver", "scissors", "hammer"], ye = {
  hand: "M8 13V6a2 2 0 0 1 4 0v6-8a2 2 0 0 1 4 0v8-5a2 2 0 0 1 4 0v8c0 5-3 8-7 8h-1c-3 0-4-2-6-5l-3-5a2 2 0 0 1 3-2l2 2",
  screwdriver: "m14 4 6 6-8 8-6-6 8-8Zm-5 11-6 6m11-17 3-3 6 6-3 3",
  scissors: "M7 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm0 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm-1-8 15 11M6 16 21 2M10 13h.01",
  hammer: "m13 3 8 5-3 5-4-3-8 12-4-3 9-12-4-3 3-4 3 3Z"
};
function K(e) {
  return `<svg viewBox="0 0 24 26" width="26" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${ye[e].split(/(?=M)/).map((t) => `<path d="${t}"/>`).join("")}</svg>`;
}
function G(e, t, n) {
  return t.filter((s) => n < 0 ? s < e : s > e).sort((s, l) => Math.abs(s - e) - Math.abs(l - e))[0];
}
const f = document.querySelector("#pk-app"), a = (e) => document.getElementById("pk-" + e), i = (e) => ve(e, z), g = (e) => fe(e, z);
let z = "sr", o = null, c = null, d = null, k = "", j = !1, u = null, D = !1, y = null, ae = !0, H = !1, X = !1, oe = Date.now(), E = "hand", ne = null, Z = 0, B = null;
const b = () => o ?? ne, ie = () => o;
let Y = !1;
try {
  const e = localStorage.getItem("pk-language");
  (e === "sr" || e === "cy" || e === "en") && (z = e), Y = ["dark", "light"].includes(localStorage.getItem("dnevne-igrice-tema") ?? "");
} catch {
}
const x = "BroadcastChannel" in window ? new BroadcastChannel("pod-kljucem") : null;
class I extends Error {
  constructor(t, n) {
    super(t), this.code = t, this.status = n;
  }
}
function ke(e) {
  const t = new URL(f.dataset.api);
  if (t.searchParams.has("rest_route")) {
    const [n, r] = e.split("?");
    return t.searchParams.set("rest_route", t.searchParams.get("rest_route").replace(/\/?$/, "/") + n), new URLSearchParams(r).forEach((s, l) => t.searchParams.set(l, s)), t;
  }
  return new URL(e, t);
}
async function S(e, t) {
  const n = { "X-PK-Token": f.dataset.token };
  f.dataset.nonce && (n["X-WP-Nonce"] = f.dataset.nonce), f.dataset.preview && (n["X-PK-Preview"] = "1"), t && (n["Content-Type"] = "application/json");
  const r = await fetch(ke(e), { method: t ? "POST" : "GET", credentials: "same-origin", headers: n, body: t ? JSON.stringify(t) : void 0, cache: "no-store" });
  let s;
  try {
    s = await r.json();
  } catch {
    throw new I("error", r.status);
  }
  if (!r.ok) throw new I(s.code ?? "error", r.status);
  return s;
}
function h(e) {
  a("message").classList.toggle("pk-message-info", ["gate", "renderReady", "busy", "sync"].includes(e)), a("message").textContent = i(e);
}
function L(e) {
  j = e, f.setAttribute("aria-busy", String(e)), d == null || d.lock(e || !!u);
  for (const t of document.querySelectorAll("#pk-targets button,#pk-start,#pk-undo,#pk-reset,#pk-hint,#pk-abandon")) t.disabled = e || !!u;
  !e && b() && $();
}
function re() {
  if (D)
    try {
      y ?? (y = new AudioContext()), y.resume();
      const e = y.createOscillator(), t = y.createGain();
      e.type = "sine", e.frequency.value = (o == null ? void 0 : o.status) === "completed" ? 740 : 440, t.gain.setValueAtTime(0.035, y.currentTime), t.gain.exponentialRampToValueAtTime(1e-3, y.currentTime + 0.14), e.connect(t).connect(y.destination), e.start(), e.stop(y.currentTime + 0.15);
    } catch {
    }
}
function v(e, t) {
  const n = document.createElement(e);
  return t && (n.textContent = t), n;
}
function A(e, t) {
  const n = document.createElement("button");
  return n.type = "button", n.textContent = e, n.addEventListener("click", t), n;
}
function se() {
  document.documentElement.lang = z === "en" ? "en" : z === "cy" ? "sr-Cyrl" : "sr-Latn", document.querySelectorAll("[data-i18n]").forEach((e) => e.textContent = i(e.dataset.i18n)), a("theme").setAttribute("aria-label", i("theme")), a("stage").setAttribute("aria-label", i("stageLabel")), a("bubble-close").setAttribute("aria-label", i("close")), pe(), document.querySelectorAll("#pk-category option").forEach((e) => e.textContent = i(e.value)), a("language").setAttribute("aria-label", "Jezik / Language"), a("language").value = z, c && ce(), b() && R(!1);
}
function ce() {
  if (!c) return;
  const e = Math.max(0, Math.floor((Date.parse(c.next) - Date.now()) / 1e3));
  a("next").textContent = String(Math.floor(e / 3600)).padStart(2, "0") + ":" + _(e % 3600), a("day").textContent = i("day") + " #" + String(c.number).padStart(3, "0") + " · " + c.day, o || (a("title").textContent = g(c.title), a("story").textContent = g(c.story), a("difficulty").textContent = i(c.difficulty)), a("practice").replaceChildren(...c.practice.map((t) => A(g(t.title), () => q({ mode: "practice", puzzle: t.id })))), a("archive").replaceChildren(...c.archive.length ? c.archive.map((t) => A(t.day + " · " + g(t.title), () => q({ mode: "archive", day: t.day }))) : [v("p", i("emptyArchive"))]);
}
async function de() {
  L(!0);
  try {
    c = await S("bootstrap" + (f.dataset.preview ? "?preview=" + encodeURIComponent(f.dataset.preview) : "")), ne = c.preview, ce(), c.round && !f.dataset.preview && (o = c.round), R(!1), h("gate"), a("retry").hidden = !0, a("start").disabled = !1;
  } catch (e) {
    W(e);
  } finally {
    L(!1);
  }
}
async function U(e = { mode: f.dataset.preview ? "test" : "daily", ...f.dataset.preview ? { puzzle: f.dataset.preview } : {} }) {
  if (!(j || u)) {
    L(!0);
    try {
      if (o = await S("start", e), (o == null ? void 0 : o.scope) === "daily" && (c == null ? void 0 : c.day) !== o.day)
        try {
          c = await S("bootstrap");
        } catch {
        }
      k = "", R(!1), a("retry").hidden = !0, h("gate"), le();
    } catch (t) {
      W(t);
    } finally {
      L(!1);
    }
  }
}
async function le() {
  if (!(d || H || X || !b())) {
    H = !0, a("render-loading").hidden = !1;
    try {
      const e = await import("./renderer-D0kh8mP8.js");
      if (!ae || !b()) return;
      d = new e.PuzzleRenderer(a("stage"), (t) => void be(t), (t) => {
        h(t), t === "contextLost" && Q();
      }), d.theme(document.documentElement.dataset.pkTheme === "dark"), d.toolCursor(K(E)), d.update(b()), k && d.select(k), a("render-loading").hidden = !0;
    } catch {
      X = !0, Q();
    } finally {
      H = !1;
    }
  }
}
function Q() {
  a("render-loading").textContent = i("webgl"), a("accessible").open = !0, h("webgl");
}
function pe() {
  var t, n;
  const e = (t = document.activeElement) == null ? void 0 : t.dataset.tool;
  a("tools").replaceChildren(...ge.map((r) => {
    const s = A("", () => {
      E = r, pe();
    });
    return s.innerHTML = K(r), s.append(v("span", i("tool_" + r))), s.dataset.tool = r, s.setAttribute("aria-pressed", String(E === r)), s.title = i("tool_" + r), s;
  })), a("stage").dataset.tool = E, d == null || d.toolCursor(K(E)), e && ((n = a("tools").querySelector(`[data-tool="${e}"]`)) == null || n.focus());
}
function P(e, t = B) {
  clearTimeout(Z);
  const n = a("bubble"), r = a("stage").getBoundingClientRect();
  a("bubble-text").textContent = e, n.hidden = !1;
  const s = t ? t.x - r.left : r.width / 2, l = t ? t.y - r.top : r.height * 0.55;
  n.style.left = Math.max(12, Math.min(s - 110, r.width - n.offsetWidth - 12)) + "px", n.style.top = Math.max(12, Math.min(l - n.offsetHeight - 20, r.height - n.offsetHeight - 12)) + "px", Z = window.setTimeout(() => n.hidden = !0, 6500);
}
async function be(e) {
  if (j || u || !b()) return;
  if (B = e, !e.id) {
    const l = b().inscription;
    P(l ? g(l) : i("inspect"));
    return;
  }
  const t = E;
  if (k = e.id, d == null || d.select(k), $(), o && o.status !== "in_progress") {
    P(i("finished"));
    return;
  }
  const n = b(), r = n.parts.find((l) => l.id === e.id);
  if (!r) return;
  let s = G(r.value, r.targets, e.direction);
  if (s === void 0 && !e.drag && r.type !== "rotator" && !["screw", "cord", "peg"].includes(r.appearance ?? "") && (s = G(r.value, r.targets, -e.direction)), s === void 0) {
    P(i("endStop"));
    return;
  }
  if (!o) {
    await U();
    const l = ie();
    if (!l) return;
    if (l.puzzle !== n.puzzle || l.puzzleVersion !== n.puzzleVersion) {
      P(i("changedPuzzle"));
      return;
    }
  }
  await C("move", { part: e.id, target: s, tool: t });
}
function $() {
  var J, F;
  const e = b();
  if (!e) return;
  const t = e, n = (J = document.activeElement) != null && J.closest("#pk-targets") ? document.activeElement.dataset.target ?? null : null, r = a("part"), s = t.parts.map((m) => {
    const w = document.createElement("option");
    return w.value = m.id, w.textContent = g(m.label), w;
  });
  t.parts.some((m) => m.id === k) || (k = ((F = t.parts[0]) == null ? void 0 : F.id) ?? "");
  const l = document.activeElement === r;
  r.replaceChildren(...s), r.value = k, l && r.focus();
  const p = t.parts.find((m) => m.id === k);
  a("control-title").textContent = p ? g(p.label) : i("choose"), a("position").textContent = p ? i("position") + " " + p.value + " / " + p.max : "";
  const T = j || !!u || !["in_progress", "not_started"].includes(t.status);
  a("targets").replaceChildren(...((p == null ? void 0 : p.targets) ?? []).map((m) => {
    const w = A(i("to") + " " + m, () => void je(p.id, m));
    return w.disabled = T, w.dataset.target = String(m), w;
  })), a("undo").disabled = T || t.status === "not_started" || !t.canUndo, a("reset").disabled = j || !!u || t.status === "not_started" || t.scope === "daily" && t.status !== "in_progress", a("hint").disabled = T || t.status === "not_started" || t.hints.length >= 3, a("abandon").disabled = T || t.status === "not_started";
  const M = [5, 15, 30];
  if (a("hint").textContent = t.hints.length >= 3 ? i("allHints") : i("hintCost") + " " + (t.hints.length + 1) + " · −" + M[t.hints.length], a("inscription-details").hidden = !t.inscription, a("inscription").textContent = t.inscription ? g(t.inscription) : "", a("hint-text").replaceChildren(...t.hints.map((m, w) => v("p", w + 1 + ". " + g(m)))), d == null || d.select(k), n !== null) {
    const m = a("targets").querySelector(`button[data-target="${n}"]`);
    m && !m.disabled ? m.focus() : r.focus();
  }
}
function R(e = !0) {
  const t = b();
  if (!t) return;
  const n = t;
  f.classList.add("pk-playing"), a("welcome").hidden = n.status !== "not_started", a("play").hidden = !1, a("title").textContent = g(n.title), a("story").textContent = g(n.story), a("difficulty").textContent = i(n.difficulty), a("moves").textContent = String(n.moves), a("score").textContent = String(n.score ?? n.potential), a("time").textContent = _(n.active), a("hint-count").textContent = n.hints.length + " / 3", a("daily").hidden = ["daily", "test-daily", "preview"].includes(n.scope), n.scope.startsWith("practice") ? a("day").textContent = i("practiceMode") : n.scope.startsWith("archive") ? a("day").textContent = n.day + " · " + i("archiveMode") : n.scope.startsWith("test") && (a("day").textContent = i("test")), n.scope === "daily" && (a("day").textContent = i("day") + ((c == null ? void 0 : c.day) === n.day ? " #" + String(c.number).padStart(3, "0") : "") + " · " + n.day), $(), d == null || d.update(n), d || le(), n.status !== "not_started" ? ze(e) : a("result").hidden = !0;
}
function ze(e) {
  if (!o) return;
  const t = a("result");
  if (t.hidden = o.status === "in_progress", t.hidden) {
    t.replaceChildren();
    return;
  }
  t.replaceChildren();
  const n = o.status === "completed" ? "done" : o.status === "expired" ? "expired" : "abandoned";
  if (t.append(v("h2", i(n))), o.status === "completed") {
    t.append(v("p", i("artifact") + ": " + g(o.artifact)));
    const p = v("p");
    p.append(v("strong", o.score + " / 100 " + i("points"))), t.append(p, v("p", `${i("moves")}: ${o.moves} · ${i("optimal")}: ${o.optimal} · ${i("time")}: ${_(o.active)}`), v("p", `${i("help")}: ${o.hints.length} · ${i("resets")}: ${o.resets}`));
  }
  const r = v("div");
  if (r.className = "pk-result-actions", o.scope === "daily") {
    const p = v("a", i("ranking"));
    p.href = f.dataset.ranking, r.append(p), t.append(v("p", i("signed")));
  } else o.status !== "expired" && r.append(A(i("restartPractice"), () => void C("reset")));
  o.status === "completed" && r.append(A(i("share"), () => void we()));
  const s = v("a", i("more"));
  s.href = new URL("/#katalog", location.href).href, r.append(s), t.append(r), o.scope === "daily" && o.status === "completed" && (c != null && c.account) && t.append(v("p", `${i("streak")}: ${c.account.streak}${c.account.rank ? " · " + i("ranking") + ": " + c.account.rank + "." : ""}`));
  const l = window.diRenderDailyScores;
  if (o.scope === "daily" && o.status === "completed" && (c != null && c.statistics) && l) {
    const p = v("section");
    p.className = "di-score-card", t.append(p), l(p, o.score, c.statistics, { language: z === "cy" ? "sr-Cyrl" : z === "en" ? "en" : "sr", labels: { title: i("results"), distribution: i("distribution"), points: i("points"), range: i("range"), ownRange: i("ownRange"), early: i("early"), better: i("better") } });
  }
  document.dispatchEvent(new CustomEvent("dnevneigre:completed", { detail: { game: "pod-kljucem", mode: o.scope, date: o.day, score: o.score, animate: e } })), e && (t.focus({ preventScroll: !0 }), t.scrollIntoView({ block: "nearest", behavior: matchMedia("(prefers-reduced-motion:reduce)").matches ? "instant" : "smooth" }));
}
async function C(e, t = {}) {
  j || u || !o || (u = { id: o.id, revision: o.revision, requestId: crypto.randomUUID(), command: e, ...t }, await ue());
}
async function ue() {
  if (!(!u || j)) {
    L(!0);
    try {
      const e = u.command, t = u.part, n = o == null ? void 0 : o.parts.find((l) => l.id === t), r = await S("action", u);
      u = null;
      const s = (o == null ? void 0 : o.status) === "in_progress" && r.status !== "in_progress";
      if (o = r, s && (o == null ? void 0 : o.scope) === "daily")
        try {
          c = await S("bootstrap");
        } catch {
        }
      R(s), a("retry").hidden = !0, h("gate"), e === "move" && P(i((o == null ? void 0 : o.status) === "completed" ? "unlocked" : (n == null ? void 0 : n.appearance) === "cord" ? "cut" : (n == null ? void 0 : n.appearance) === "peg" ? "tapped" : (n == null ? void 0 : n.appearance) === "screw" ? "unscrewed" : "moved")), e !== "heartbeat" && re(), x == null || x.postMessage({ id: o.id, revision: o.revision });
    } catch (e) {
      e instanceof I && e.status < 500 ? (u = null, e.code === "pk_conflict" ? (h("conflict"), await N()) : e.code === "pk_expired" ? (await N(), h("expired")) : e.code === "pk_blocked" || e.code === "pk_tool" ? (P(i(e.code === "pk_tool" ? "wrongTool" : "blocked")), h("gate")) : h(e.code in { pk_session: 1, pk_rate: 1, pk_owner: 1, pk_unavailable: 1 } ? e.code : "error")) : (h("offline"), a("retry").hidden = !1);
    } finally {
      L(!1);
    }
  }
}
async function N() {
  if (o)
    try {
      o = await S("state?id=" + encodeURIComponent(o.id)), R(!1), a("retry").hidden = !0, h("sync");
    } catch (e) {
      W(e);
    }
}
async function je(e, t) {
  B = null;
  const n = b();
  if (!o) {
    await U();
    const r = ie();
    if (!r || !n || r.puzzle !== n.puzzle || r.puzzleVersion !== n.puzzleVersion) return;
  }
  await C("move", { part: e, target: t, tool: E });
}
function W(e) {
  h(e instanceof I && ["pk_session", "pk_rate", "pk_owner", "pk_unavailable"].includes(e.code) ? e.code : "error"), a("retry").hidden = !1;
}
function V(e, t) {
  const n = a("confirm");
  return a("confirm-title").textContent = e, a("confirm-copy").textContent = t, new Promise((r) => {
    const s = (M) => {
      n.close(), a("confirm-yes").removeEventListener("click", l), a("confirm-no").removeEventListener("click", p), n.removeEventListener("cancel", T), r(M);
    }, l = () => s(!0), p = () => s(!1), T = (M) => {
      M.preventDefault(), s(!1);
    };
    a("confirm-yes").addEventListener("click", l), a("confirm-no").addEventListener("click", p), n.addEventListener("cancel", T), n.showModal(), a("confirm-no").focus();
  });
}
async function q(e) {
  j || u || (o == null ? void 0 : o.status) === "in_progress" && !await V(i("confirm"), i("switchCopy")) || (await U(e), a("title").scrollIntoView({ block: "start" }));
}
async function we() {
  if (!o || o.status !== "completed") return;
  const e = `🔐 ${i("name")} · ${o.day}
${g(o.title)}
${o.score}/100 ${i("points")}
🧩 ${o.moves} ${i("moves").toLowerCase()}
⏱️ ${_(o.active)}
💡 ${o.hints.length}
${new URL("/pod-kljucem/", location.href)}`;
  try {
    navigator.share ? await navigator.share({ text: e }) : (await navigator.clipboard.writeText(e), h("copied"));
  } catch (t) {
    t instanceof DOMException && t.name === "AbortError" || h("copyFail");
  }
}
function _(e) {
  return String(Math.floor(e / 60)).padStart(2, "0") + ":" + String(e % 60).padStart(2, "0");
}
document.addEventListener("keydown", (e) => {
  e.key === "Escape" && (a("bubble").hidden = !0);
});
a("bubble-close").addEventListener("click", () => {
  a("bubble").hidden = !0;
});
a("start").addEventListener("click", () => void U());
a("part").addEventListener("change", () => {
  k = a("part").value, $();
});
a("undo").addEventListener("click", () => void C("undo"));
a("reset").addEventListener("click", async () => {
  await V(i("reset"), i("resetCopy")) && C("reset");
});
a("abandon").addEventListener("click", async () => {
  await V(i("abandon"), i("abandonCopy")) && C("abandon");
});
a("hint").addEventListener("click", async () => {
  if (!o) return;
  const e = [5, 15, 30][o.hints.length];
  await V(i("hint"), i("hintCopy") + " −" + e) && C("hint");
});
a("camera").addEventListener("click", () => d == null ? void 0 : d.reset());
a("daily").addEventListener("click", () => void q({ mode: "daily" }));
a("sound").addEventListener("click", () => {
  D = !D, a("sound").setAttribute("aria-pressed", String(D)), a("sound").textContent = i(D ? "soundOn" : "soundOff"), re();
});
a("retry").addEventListener("click", () => {
  u ? ue() : o ? N() : de();
});
a("language").addEventListener("change", () => {
  z = a("language").value;
  try {
    localStorage.setItem("pk-language", z);
  } catch {
  }
  se();
});
a("theme").addEventListener("click", () => {
  document.documentElement.dataset.pkTheme = document.documentElement.dataset.pkTheme === "dark" ? "light" : "dark", Y = !0;
  try {
    localStorage.setItem("dnevne-igrice-tema", document.documentElement.dataset.pkTheme);
  } catch {
  }
  d == null || d.theme(document.documentElement.dataset.pkTheme === "dark");
});
matchMedia("(prefers-color-scheme:dark)").addEventListener("change", (e) => {
  Y || (document.documentElement.dataset.pkTheme = e.matches ? "dark" : "light", d == null || d.theme(e.matches));
});
a("report-open").addEventListener("click", () => {
  a("report").showModal();
});
a("report-close").addEventListener("click", () => a("report").close());
a("report-form").addEventListener("submit", async (e) => {
  if (e.preventDefault(), !o) return;
  const t = a("report-form").querySelector("[type=submit]");
  t.disabled = !0;
  try {
    await S("report", { id: o.id, category: a("category").value, description: a("description").value }), a("report-status").textContent = i("saved");
  } catch {
    a("report-status").textContent = i("reportError");
  } finally {
    t.disabled = !1;
  }
});
x == null || x.addEventListener("message", (e) => {
  (o == null ? void 0 : o.id) === e.data.id && o.revision < e.data.revision && !j && !u && N();
});
const me = () => oe = Date.now();
document.addEventListener("pointerdown", me, { passive: !0 });
document.addEventListener("keydown", me);
const xe = setInterval(() => {
  if (c) {
    const e = Math.max(0, Math.floor((Date.parse(c.next) - Date.now()) / 1e3));
    a("next").textContent = String(Math.floor(e / 3600)).padStart(2, "0") + ":" + _(e % 3600), e === 0 && (o == null ? void 0 : o.scope) === "daily" && o.status === "in_progress" && h("fresh");
  }
  (o == null ? void 0 : o.status) === "in_progress" && !document.hidden && Date.now() - oe < 6e4 && !j && !u && C("heartbeat");
}, 2e4);
window.addEventListener("resize", () => {
  a("bubble").hidden = !0;
});
window.addEventListener("offline", () => {
  h("offline"), a("retry").hidden = !1;
});
window.addEventListener("online", () => {
  a("retry").hidden = !1;
});
window.addEventListener("pagehide", () => {
  ae = !1, d == null || d.dispose(), clearInterval(xe), clearTimeout(Z), x == null || x.close(), y == null || y.close();
}, { once: !0 });
se();
de();
