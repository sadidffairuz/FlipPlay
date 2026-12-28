const API_BASE = 'https://api.tenrai.org/v1';
const FALLBACK_ANIME = [
  { mal_id: 52991, title: 'Sousou no Frieren', title_english: 'Frieren: Beyond Journey’s End', episodes: 28, score: 9.3, year: 2023, genres: [{name:'Adventure'},{name:'Drama'},{name:'Fantasy'}], studios:[{name:'Madhouse'}], images:{webp:{large_image_url:'https://cdn.myanimelist.net/images/anime/1015/138006l.webp'}}, url:'https://myanimelist.net/anime/52991' },
  { mal_id: 20583, title: 'Haikyuu!!', title_english: 'Haikyu!!', episodes: 25, score: 8.4, year: 2014, genres: [{name:'Sports'},{name:'Comedy'}], studios:[{name:'Production I.G'}], images:{webp:{large_image_url:'https://cdn.myanimelist.net/images/anime/7/76014l.webp'}}, url:'https://myanimelist.net/anime/20583' },
  { mal_id: 33352, title: 'Violet Evergarden', title_english: 'Violet Evergarden', episodes: 13, score: 8.6, year: 2018, genres: [{name:'Drama'},{name:'Fantasy'}], studios:[{name:'Kyoto Animation'}], images:{webp:{large_image_url:'https://cdn.myanimelist.net/images/anime/1795/95088l.webp'}}, url:'https://myanimelist.net/anime/33352' },
  { mal_id: 50265, title: 'Spy x Family', title_english: 'SPY x FAMILY', episodes: 12, score: 8.5, year: 2022, genres: [{name:'Action'},{name:'Comedy'}], studios:[{name:'Wit Studio'},{name:'CloverWorks'}], images:{webp:{large_image_url:'https://cdn.myanimelist.net/images/anime/1441/122795l.webp'}}, url:'https://myanimelist.net/anime/50265' },
  { mal_id: 35839, title: 'Sora yori mo Tooi Basho', title_english: 'A Place Further Than the Universe', episodes: 13, score: 8.5, year: 2018, genres: [{name:'Adventure'},{name:'Drama'}], studios:[{name:'Madhouse'}], images:{webp:{large_image_url:'https://cdn.myanimelist.net/images/anime/ერმ/1001l.webp'}}, url:'https://myanimelist.net/anime/35839' },
  { mal_id: 9253, title: 'Steins;Gate', title_english: 'Steins;Gate', episodes: 24, score: 9.1, year: 2011, genres: [{name:'Drama'},{name:'Sci-Fi'},{name:'Suspense'}], studios:[{name:'White Fox'}], images:{webp:{large_image_url:'https://cdn.myanimelist.net/images/anime/5/73199l.webp'}}, url:'https://myanimelist.net/anime/9253' },
  { mal_id: 1, title: 'Cowboy Bebop', title_english: 'Cowboy Bebop', episodes: 26, score: 8.8, year: 1998, genres: [{name:'Action'},{name:'Sci-Fi'}], studios:[{name:'Sunrise'}], images:{webp:{large_image_url:'https://cdn.myanimelist.net/images/anime/4/19644l.webp'}}, url:'https://myanimelist.net/anime/1' },
  { mal_id: 16498, title: 'Shingeki no Kyojin', title_english: 'Attack on Titan', episodes: 25, score: 8.5, year: 2013, genres: [{name:'Action'},{name:'Drama'}], studios:[{name:'Wit Studio'}], images:{webp:{large_image_url:'https://cdn.myanimelist.net/images/anime/10/47347l.webp'}}, url:'https://myanimelist.net/anime/16498' }
];

const state = { anime: [], query: '', aura: 'all', watchlist: [] };
const $ = (selector) => document.querySelector(selector);
const grid = $('#anime-grid');
const statusArea = $('#status-area');
const emptyState = $('#empty-state');
const searchInput = $('#search-input');
const clearSearch = $('#clear-search');
const apiNote = $('#api-note');
let toastTimer;

const escapeHTML = (value = '') => String(value).replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
const getTitle = anime => anime.title_english || anime.title || 'Untitled anime';
const getGenres = anime => (anime.genres || []).map(genre => genre.name);
const getImage = anime => anime.images?.webp?.large_image_url || anime.images?.jpg?.large_image_url || anime.images?.webp?.image_url || '';
const getStudio = anime => (anime.studios || []).map(studio => studio.name).slice(0, 2).join(' · ') || 'Studio not listed';
const getYear = anime => anime.year || (anime.aired?.from ? new Date(anime.aired.from).getFullYear() : '—');
const animeId = anime => String(anime.mal_id ?? anime.id ?? '');

function showToast(message) {
  const toast = $('#toast');
  toast.textContent = message;
  toast.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove('show'), 2600);
}

function setLoading(message = 'Finding stories for you...') {
  statusArea.hidden = false;
  statusArea.innerHTML = `<div class="loader"></div><p>${escapeHTML(message)}</p>`;
  grid.innerHTML = '';
  emptyState.hidden = true;
}

function setError(message) {
  statusArea.hidden = false;
  statusArea.innerHTML = `<div class="error-mark">!</div><p>${escapeHTML(message)}</p><button id="retry-load" class="text-button">Try again ↗</button>`;
  $('#retry-load').addEventListener('click', loadAnime);
}

async function loadAnime() {
  setLoading();
  apiNote.hidden = true;
  try {
    const response = await fetch(`${API_BASE}/top/anime?limit=24&sfw=true`, { headers: { 'Accept': 'application/json' } });
    if (!response.ok) throw new Error(`API merespons HTTP ${response.status}`);
    const payload = await response.json();
    if (!Array.isArray(payload.data) || payload.data.length === 0) throw new Error('API tidak mengirim daftar anime.');
    state.anime = payload.data;
    apiNote.hidden = false;
    apiNote.textContent = 'LIVE DATA · Katalog berhasil dimuat dari Tenrai API.';
  } catch (error) {
    console.warn('Tenrai API tidak dapat diakses:', error);
    state.anime = FALLBACK_ANIME;
    apiNote.hidden = false;
    apiNote.textContent = 'DEMO FALLBACK · API sedang tidak dapat diakses. Data contoh ditampilkan agar fitur tetap bisa dicoba.';
  }
  statusArea.hidden = true;
  $('#catalog-count').textContent = String(state.anime.length).padStart(2, '0');
  renderAnime();
}

function matchesAura(anime) {
  const genres = getGenres(anime).join(' ').toLowerCase();
  const title = getTitle(anime).toLowerCase();
  const episodes = Number(anime.episodes || 0);
  if (state.aura === 'energy') return /action|adventure|sports|martial arts|super power/.test(genres);
  if (state.aura === 'melancholy') return /drama|romance|slice of life|music/.test(genres) || /violet|clannad|your lie|silent voice|frieren/.test(title);
  if (state.aura === 'binge') return episodes > 0 && episodes <= 26;
  return true;
}

function getFilteredAnime() {
  return state.anime.filter(anime => {
    const title = `${anime.title || ''} ${anime.title_english || ''} ${anime.title_japanese || ''}`.toLowerCase();
    return title.includes(state.query.toLowerCase()) && matchesAura(anime);
  });
}

function renderAnime() {
  const filtered = getFilteredAnime();
  $('#results-label').textContent = `${filtered.length} STORIES TO EXPLORE`;
  $('#active-filter').textContent = ({all:'ALL VIBES', energy:'HIGH ENERGY', melancholy:'MELANCHOLY', binge:'BINGE MODE'})[state.aura];
  clearSearch.hidden = !state.query;
  emptyState.hidden = filtered.length !== 0;
  grid.innerHTML = filtered.map((anime, index) => {
    const title = getTitle(anime);
    const image = getImage(anime);
    const genres = getGenres(anime).slice(0, 2).join(' / ') || 'Anime';
    const score = Number(anime.score || 0);
    const saved = state.watchlist.some(item => String(item.id) === animeId(anime));
    return `<article class="anime-card" style="--card-index:${index}">
      <div class="poster-wrap"><img class="poster" src="${escapeHTML(image)}" alt="Poster ${escapeHTML(title)}" loading="lazy" onerror="this.src='https://placehold.co/420x600/242333/f4edf8?text=FLIPPLAY'"><span class="poster-score">★ ${score ? score.toFixed(1) : '—'}</span><span class="poster-year">${escapeHTML(String(getYear(anime)))}</span></div>
      <div class="card-info"><div class="card-genre">${escapeHTML(genres)}</div><h3>${escapeHTML(title)}</h3><p class="card-studio">${escapeHTML(getStudio(anime))}</p><div class="card-actions"><a class="detail-link" href="${escapeHTML(anime.url || `https://myanimelist.net/anime/${animeId(anime)}`)}" target="_blank" rel="noopener">DETAILS ↗</a><button class="save-btn ${saved ? 'saved' : ''}" data-save="${escapeHTML(animeId(anime))}" aria-label="${saved ? 'Remove from' : 'Add to'} watchlist">${saved ? '✓ SAVED' : '+ MY LIST'}</button></div></div>
    </article>`;
  }).join('');
  grid.querySelectorAll('[data-save]').forEach(button => button.addEventListener('click', () => toggleWatchlist(button.dataset.save)));
}

async function fetchWatchlist() {
  try {
    const response = await fetch('api.php?action=collection');
    if (!response.ok) throw new Error('Backend tidak merespons.');
    const payload = await response.json();
    state.watchlist = payload.data || [];
    renderWatchlist();
  } catch (error) {
    console.warn(error);
    $('#watchlist').innerHTML = '<p class="watchlist-empty">Jalankan project melalui PHP built-in server untuk mengaktifkan watchlist.</p>';
  }
}

async function toggleWatchlist(id) {
  const anime = state.anime.find(item => animeId(item) === String(id));
  if (!anime) return;
  const saved = state.watchlist.some(item => String(item.id) === String(id));
  const body = saved ? { id: String(id) } : {
    id: String(id), title: getTitle(anime), creator: getStudio(anime),
    episodes: Number(anime.episodes || 0), genre: getGenres(anime).join(', '), score: Number(anime.score || 0)
  };
  try {
    const response = await fetch(`api.php?action=${saved ? 'remove' : 'add'}`, {
      method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body)
    });
    const payload = await response.json();
    if (!response.ok) throw new Error(payload.message || 'Gagal memperbarui watchlist.');
    showToast(payload.message);
    await fetchWatchlist();
    renderAnime();
  } catch (error) { showToast(error.message); }
}

function renderWatchlist() {
  $('#nav-count').textContent = state.watchlist.length;
  const container = $('#watchlist');
  if (!state.watchlist.length) {
    container.innerHTML = '<p class="watchlist-empty">Your list is waiting for its first story. ✦</p>';
    return;
  }
  container.innerHTML = state.watchlist.map(item => `<div class="watchlist-item"><div class="watchlist-symbol">✦</div><div class="watchlist-copy"><strong>${escapeHTML(item.title)}</strong><span>${escapeHTML(item.genre || 'Anime')} · ${item.episodes ? `${item.episodes} eps` : 'Episodes TBA'}</span></div><button class="remove-btn" data-remove="${escapeHTML(item.id)}" aria-label="Remove ${escapeHTML(item.title)}">×</button></div>`).join('');
  container.querySelectorAll('[data-remove]').forEach(button => button.addEventListener('click', () => toggleWatchlist(button.dataset.remove)));
}

searchInput.addEventListener('input', event => {
  state.query = event.target.value.trim();
  renderAnime();
});
clearSearch.addEventListener('click', () => { searchInput.value = ''; state.query = ''; renderAnime(); searchInput.focus(); });
$('#aura-list').addEventListener('click', event => {
  const button = event.target.closest('[data-aura]');
  if (!button) return;
  state.aura = button.dataset.aura;
  document.querySelectorAll('.aura-btn').forEach(item => item.classList.toggle('active', item === button));
  renderAnime();
});
$('#reset-filters').addEventListener('click', () => {
  state.query = ''; state.aura = 'all'; searchInput.value = '';
  document.querySelectorAll('.aura-btn').forEach(item => item.classList.toggle('active', item.dataset.aura === 'all'));
  renderAnime();
});

loadAnime();
fetchWatchlist();
