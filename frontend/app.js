const $ = (id) => document.getElementById(id);
let token = localStorage.getItem("token");
let user = null, media = [], aura = "", onlyMine = false, mineIds = [], editId = null;
// pesan muncul di dialog yang terbuka, atau sebagai toast
const show = (text) => {
  const note = document.querySelector("dialog[open] .note");
  document.querySelectorAll(".note, #msg").forEach((n) => (n.textContent = ""));
  (note || $("msg")).textContent = text;
};
const HUE = { "High Energy": 18, Melancholy: 212, "Binge Mode": 322 };

// Satu pintu untuk semua request: header token, loading, dan error
async function api(path, { method = "GET", body } = {}) {
  const headers = { Accept: "application/json" };
  if (token) headers.Authorization = `Bearer ${token}`;
  if (body && !(body instanceof FormData)) {
    headers["Content-Type"] = "application/json";
    body = JSON.stringify(body);
  }
  show("Loading...");
  const res = await fetch(API_BASE_URL + path, { method, headers, body });
  const data = await res.json().catch(() => {
    throw new Error("Backend error (bukan JSON). Cek " + API_BASE_URL + "/media");
  });
  if (!res.ok) {
    if (res.status === 401 && token) clearSession();
    const detail = data.errors ? Object.entries(data.errors).map(([f, m]) => `${f}: ${m[0]}`).join("\n") : data.message;
    throw new Error(detail);
  }
  show("");
  return data;
}
const run = (fn) => async (e) => {
  e?.preventDefault();
  try { await fn(e); } catch (err) { show(err.message); }
};

function clearSession() {
  token = null; user = null; mineIds = []; onlyMine = false;
  localStorage.removeItem("token");
  renderAuth(); render();
}
const AURAS = Object.keys(HUE);
const ART = JSON.parse(localStorage.getItem("art") || "{}"); // cache poster dari Jikan
let slide = 0, timer;

function el(tag, text, cls) {
  const node = document.createElement(tag); // textContent, aman dari XSS
  if (text) node.textContent = text;
  if (cls) node.className = cls;
  return node;
}
function button(text, action, cls) {
  const b = el("button", text, cls);
  b.type = "button";
  b.addEventListener("click", run(action));
  return b;
}
const artUrl = (m) => m.file_url || ART[m.title]?.img;
function paint(node, m) {
  const url = artUrl(m);
  if (url) node.style.backgroundImage = `url("${encodeURI(url)}")`;
}
function art(m, tag = "span", cls = "art") {
  const node = el(tag, "", cls);
  node.dataset.art = m.id;
  node.style.setProperty("--c", HUE[m.aura] + ((m.id * 23) % 50) - 25);
  paint(node, m);
  return node;
}
// poster: AniList (satu request untuk semua judul), cadangan Kitsu
function saveArt(m, img, jp) {
  ART[m.title] = { img, jp };
  localStorage.setItem("art", JSON.stringify(ART));
  document.querySelectorAll(`[data-art="${m.id}"]`).forEach((n) => paint(n, m));
}
const needArt = () => media.filter((m) => m.type !== "drama" && !m.file_url && !ART[m.title]);
async function fromAniList(list) {
  const query = "query{" + list.map((m) =>
    `m${m.id}: Media(search:${JSON.stringify(m.title)}, type:${m.type === "manga" ? "MANGA" : "ANIME"}){coverImage{extraLarge} title{native}}`).join(" ") + "}";
  const res = await fetch("https://graphql.anilist.co", {
    method: "POST",
    headers: { "Content-Type": "application/json", Accept: "application/json" },
    body: JSON.stringify({ query }),
  });
  const { data } = await res.json(); // judul yang tidak ketemu bernilai null
  list.forEach((m) => {
    const hit = data?.[`m${m.id}`];
    if (hit) saveArt(m, hit.coverImage.extraLarge, hit.title.native);
  });
}
async function fromKitsu(list) {
  for (const m of list) {
    const res = await fetch(`https://kitsu.io/api/edge/${m.type}?filter[text]=${encodeURIComponent(m.title)}&page[limit]=1`);
    const hit = (await res.json()).data?.[0]?.attributes;
    if (hit?.posterImage) saveArt(m, hit.posterImage.large, hit.titles?.ja_jp);
  }
}
let fetching = false;
async function fetchArt() {
  if (fetching || !needArt().length) return;
  fetching = true;
  for (const source of [fromAniList, fromKitsu]) {
    try {
      if (needArt().length) await source(needArt());
    } catch (err) {
      console.warn(source.name, err); // lanjut ke sumber berikutnya
    }
  }
  fetching = false;
}
function card(m, i) {
  const c = button("", () => openDetail(m), "card");
  c.style.setProperty("--i", Math.min(i, 10));
  c.dataset.n = i + 1;
  c.append(art(m), el("b", m.title), el("small", `${m.type} · ${m.genre}`));
  return c;
}
function renderHero() {
  const picks = ["Solo Leveling", "Frieren", "Demon Slayer", "Jujutsu Kaisen", "Violet Evergarden"]
    .map((t) => media.find((m) => m.title === t)).filter(Boolean);
  const list = picks.length ? picks : media.slice(0, 5);
  if (!list.length) return;
  const stage = el("div", "", "stage"), copy = el("div", "", "copy"), dots = el("div", "", "dots");
  // carousel 3D: elemen dibuat sekali, hanya posisinya yang digeser
  const go = (next) => {
    slide = (next + list.length) % list.length;
    const m = list[slide], half = Math.floor(list.length / 2);
    [...stage.children].forEach((c, i) => {
      const o = ((i - slide + list.length + half) % list.length) - half; // -2..2, 0 = tengah
      c.style.setProperty("--o", o);
      c.style.setProperty("--d", Math.abs(o));
    });
    const actions = el("div", "", "actions");
    actions.append(button("▶ Lihat detail", () => openDetail(m), "solid"), button(saveLabel(m), () => toggleSave(m)));
    copy.replaceChildren(el("span", ART[m.title]?.jp || m.genre, "jp"), el("h1", m.title), el("p", m.description), actions);
    [...dots.children].forEach((d, i) => (d.className = i === slide ? "on" : ""));
    clearTimeout(timer);
    timer = setTimeout(() => go(slide + 1), 4500);
  };
  list.forEach((m, i) => {
    const c = art(m, "button", "art slide");
    c.setAttribute("aria-label", m.title);
    c.addEventListener("click", () => (i === slide ? openDetail(m) : go(i)));
    stage.append(c);
    dots.append(button("", () => go(i)));
  });
  $("hero").replaceChildren(copy, stage, dots);
  go(slide);
}
function section(title, list, cls = "row") {
  const box = el("div", "", cls);
  box.append(...list.map(card));
  return [el("h2", title), box];
}
function render() {
  const key = $("search").value.toLowerCase();
  const home = !key && !aura && !onlyMine;
  document.body.classList.toggle("browsing", !home);
  if (home) {
    const parts = section("10 teratas minggu ini", media.slice(-32).reverse().slice(0, 10), "row ranked");
    AURAS.forEach((a) => parts.push(...section(a, media.filter((m) => m.aura === a))));
    $("content").replaceChildren(...parts);
    return;
  }
  const list = media.filter((m) => m.title.toLowerCase().includes(key)
    && (!aura || m.aura === aura) && (!onlyMine || mineIds.includes(m.id)));
  const title = onlyMine ? "Koleksiku" : aura || "Hasil pencarian";
  $("content").replaceChildren(...section(`${title} (${list.length})`, list, "grid"));
  if (!list.length) $("content").append(el("p", "Belum ada judul di sini.", "empty"));
}
function renderMarquee() {
  const track = el("div", "", "track");
  const list = media.slice(0, 16);
  [...list, ...list].forEach((m) => {
    const b = art(m, "button", "art");
    b.title = m.title;
    b.setAttribute("aria-label", m.title);
    b.addEventListener("click", () => openDetail(m));
    track.append(b);
  });
  $("marquee").replaceChildren(track);
}
const saveLabel = (m) => (mineIds.includes(m.id) ? "♥ Tersimpan" : "♡ Koleksi");
async function toggleSave(m) {
  if (!user) { $("detail").close(); return $("auth").showModal(); }
  await api(`/collection/${m.id}`, { method: mineIds.includes(m.id) ? "DELETE" : "POST" });
  await load();
  if ($("detail").open) openDetail(m);
}
function openDetail(m) {
  const text = el("div"), actions = el("div", "", "actions");
  actions.append(button(saveLabel(m), () => toggleSave(m), "solid"));
  if (user?.role === "creator") {
    actions.append(button("Edit", () => { $("detail").close(); openStudio(m); }), button("Hapus", async () => {
      await api(`/media/${m.id}`, { method: "DELETE" });
      $("detail").close();
      await load();
    }));
  }
  text.append(el("h2", m.title), el("p", `${m.type} · ${m.genre} · ${m.aura}`), el("p", m.description || "Belum ada sinopsis."), actions);
  $("info").replaceChildren(art(m, "div"), text);
  if (!$("detail").open) $("detail").showModal();
}
function openStudio(m) {
  const f = $("mediaForm");
  f.reset();
  editId = m?.id ?? null;
  if (m) ["title", "type", "genre", "aura", "description"].forEach((k) => (f.elements[k].value = m[k] ?? ""));
  $("formTitle").textContent = m ? `Edit ${m.title}` : "Tambah judul";
  $("studio").showModal();
  show("");
}
function renderAuth() {
  $("enter").hidden = !!user;
  $("logout").hidden = !user;
  $("add").hidden = user?.role !== "creator"; // role-based UI
  $("who").textContent = user ? `Hai, ${user.name}` : "";
}
async function load() {
  if (!media.length) $("content").replaceChildren(...[1, 2, 3, 4].map(() => el("div", "", "skel")));
  media = (await api("/media")).data;
  mineIds = user ? (await api("/collection")).data.map((m) => m.id) : [];
  renderHero(); renderMarquee(); render();
  fetchArt();
}

$("login").addEventListener("submit", run(async (e) => {
  const data = await api("/auth/login", { method: "POST", body: Object.fromEntries(new FormData(e.target)) });
  token = data.token; user = data.user;
  localStorage.setItem("token", token);
  e.target.reset(); $("auth").close(); renderAuth(); await load();
}));
$("register").addEventListener("submit", run(async (e) => {
  await api("/auth/register", { method: "POST", body: Object.fromEntries(new FormData(e.target)) });
  e.target.reset(); show("Registrasi berhasil, silakan login.");
}));
$("logout").addEventListener("click", run(async () => {
  await api("/auth/logout", { method: "POST" });
  clearSession();
}));
$("mediaForm").addEventListener("submit", run(async (e) => {
  const body = new FormData(e.target);
  if (!body.get("file").size) body.delete("file");
  if (editId) body.append("_method", "PATCH"); // method spoofing
  await api(editId ? `/media/${editId}` : "/media", { method: "POST", body });
  $("studio").close(); await load();
}));
$("enter").addEventListener("click", () => { $("auth").showModal(); show(""); });
$("add").addEventListener("click", () => openStudio());
document.querySelectorAll("[data-close]").forEach((b) => b.addEventListener("click", () => b.closest("dialog").close()));
document.querySelectorAll("[data-tab]").forEach((b) => b.addEventListener("click", () => {
  document.querySelectorAll("[data-tab]").forEach((t) => t.classList.toggle("on", t === b));
  ["login", "register"].forEach((id) => ($(id).hidden = id !== b.dataset.tab));
  show("");
}));
$("search").addEventListener("input", () => { render(); if ($("search").value) $("filters").scrollIntoView(); });
$("filters").addEventListener("click", (e) => {
  if (e.target.id === "mine") {
    if (!user) return $("auth").showModal();
    onlyMine = !onlyMine;
  } else if ("aura" in e.target.dataset) {
    aura = e.target.dataset.aura;
    onlyMine = false;
  }
  document.documentElement.dataset.aura = aura; // warna halaman ikut aura
  document.querySelectorAll("#filters button").forEach((b) =>
    b.classList.toggle("on", b.id === "mine" ? onlyMine : !onlyMine && b.dataset.aura === aura));
  render();
});

run(async () => {
  if (token) await run(async () => { user = await api("/me"); })();
  renderAuth(); await load();
})();
