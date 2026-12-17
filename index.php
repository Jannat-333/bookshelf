<?php /* Landing page. Books load live from api.php, so admin edits appear here instantly. */ ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bookshelf | Find your next read</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary" style="font-family: Georgia, 'Times New Roman', serif;">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="#top"><i class="bi bi-book-half text-warning me-2"></i>Bookshelf</a>
    <div class="ms-auto d-flex gap-2">
      <a href="#books" class="btn btn-sm btn-outline-light">Browse</a>
      <a href="login.php" class="btn btn-sm btn-warning fw-semibold"><i class="bi bi-person-lock me-1"></i>Admin login</a>
    </div>
  </div>
</nav>

<header id="top" class="text-white py-5" style="background: linear-gradient(135deg,#1b2a41 0%,#324a5f 55%,#0c1821 100%);">
  <div class="container py-4">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <h1 class="display-3 fw-bold">Books worth staying up for.</h1>
        <p class="lead text-white-50 mt-3 mb-4">A hand-kept shelf of classics, fantasy and science fiction. Search the collection and find what to read next.</p>
        <div class="input-group input-group-lg shadow" style="max-width:520px">
          <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
          <input id="search" type="search" class="form-control border-0" placeholder="Search title, author or genre">
        </div>
      </div>
      <div class="col-lg-5 text-lg-end">
        <div class="d-inline-flex gap-3">
          <div class="bg-white bg-opacity-10 rounded-4 px-4 py-3 text-center"><div class="fs-1 fw-bold text-warning" id="statBooks">0</div><div class="small">Books</div></div>
          <div class="bg-white bg-opacity-10 rounded-4 px-4 py-3 text-center"><div class="fs-1 fw-bold text-warning" id="statGenres">0</div><div class="small">Genres</div></div>
        </div>
      </div>
    </div>
  </div>
</header>

<main id="books" class="container py-5">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <h2 class="fw-bold m-0">The collection</h2>
    <div id="genreFilters" class="d-flex flex-wrap gap-2"></div>
  </div>
  <div id="grid" class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4"></div>
  <p id="empty" class="text-center text-secondary py-5 d-none">No books match your search. Try another title or genre.</p>
</main>

<div class="modal fade" id="bookModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-body p-0">
        <div class="row g-0">
          <div class="col-md-5 bg-dark d-flex align-items-center justify-content-center" id="mCover" style="min-height:320px"></div>
          <div class="col-md-7 p-4">
            <button type="button" class="btn-close float-end" data-bs-dismiss="modal"></button>
            <span id="mGenre" class="badge text-bg-warning mb-2"></span>
            <h3 id="mTitle" class="fw-bold"></h3>
            <p id="mAuthor" class="text-secondary"></p>
            <p id="mDesc"></p>
            <div class="d-flex justify-content-between align-items-center mt-4">
              <span id="mPrice" class="fs-3 fw-bold"></span>
              <span id="mYear" class="text-secondary"></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="bg-dark text-white-50 py-4 text-center small">
  &copy; <span id="yr"></span> Bookshelf. Web Technologies assignment.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
let books = [], genre = 'All';
const modal = new bootstrap.Modal(document.getElementById('bookModal'));
document.getElementById('yr').textContent = new Date().getFullYear();

const palette = ['#1b2a41','#6d597a','#355070','#b56576','#2a6f5f','#8a5a44'];
function cover(b, h) {
  const bg = palette[b.id % palette.length];
  const fallback = `<div class='d-flex align-items-center justify-content-center text-white text-center p-3 w-100 h-100' style='background:${bg};min-height:${h}px'><div><i class='bi bi-book fs-1 d-block mb-2'></i><span class='fw-bold'>${esc(b.title)}</span></div></div>`;
  if (!b.cover_url) return fallback;
  return `<img src="${esc(b.cover_url)}" alt="Cover of ${esc(b.title)}" class="w-100 object-fit-cover" style="height:${h}px" onerror="this.outerHTML=this.dataset.fb" data-fb="${esc(fallback)}">`;
}

async function load() {
  try {
    const r = await fetch('api.php?action=list');
    books = await r.json();
    if (!Array.isArray(books)) throw new Error(books.error || 'Could not load books');
  } catch (e) {
    document.getElementById('grid').innerHTML = `<div class="col-12"><div class="alert alert-danger">${esc(e.message)}. Check db.php and import database.sql.</div></div>`;
    return;
  }
  const genres = [...new Set(books.map(b => b.genre).filter(Boolean))];
  document.getElementById('statBooks').textContent = books.length;
  document.getElementById('statGenres').textContent = genres.length;
  document.getElementById('genreFilters').innerHTML = ['All', ...genres].map(g =>
    `<button class="btn btn-sm ${g === genre ? 'btn-dark' : 'btn-outline-dark'} rounded-pill" data-g="${esc(g)}">${esc(g)}</button>`).join('');
  render();
}

function render() {
  const q = document.getElementById('search').value.toLowerCase().trim();
  const list = books.filter(b => (genre === 'All' || b.genre === genre) &&
    [b.title, b.author, b.genre].join(' ').toLowerCase().includes(q));
  document.getElementById('empty').classList.toggle('d-none', list.length > 0);
  document.getElementById('grid').innerHTML = list.map(b => `
    <div class="col"><div class="card h-100 border-0 shadow-sm overflow-hidden" role="button" data-id="${b.id}">
      <div class="bg-dark">${cover(b, 280)}</div>
      <div class="card-body">
        ${b.genre ? `<span class="badge text-bg-warning mb-2">${esc(b.genre)}</span>` : ''}
        <h3 class="h6 fw-bold mb-1">${esc(b.title)}</h3>
        <div class="text-secondary small">${esc(b.author)}</div>
      </div>
      <div class="card-footer bg-white border-0 pb-3 fw-bold">$${Number(b.price).toFixed(2)}</div>
    </div></div>`).join('');
}

document.getElementById('search').addEventListener('input', render);
document.getElementById('genreFilters').addEventListener('click', e => {
  const g = e.target.closest('[data-g]'); if (!g) return;
  genre = g.dataset.g;
  document.querySelectorAll('#genreFilters button').forEach(b => {
    const on = b.dataset.g === genre;
    b.classList.toggle('btn-dark', on); b.classList.toggle('btn-outline-dark', !on);
  });
  render();
});
document.getElementById('grid').addEventListener('click', e => {
  const c = e.target.closest('[data-id]'); if (!c) return;
  const b = books.find(x => x.id == c.dataset.id);
  document.getElementById('mCover').innerHTML = cover(b, 380);
  document.getElementById('mGenre').textContent = b.genre || 'Book';
  document.getElementById('mTitle').textContent = b.title;
  document.getElementById('mAuthor').textContent = 'by ' + b.author;
  document.getElementById('mDesc').textContent = b.description || 'No description yet.';
  document.getElementById('mPrice').textContent = '$' + Number(b.price).toFixed(2);
  document.getElementById('mYear').textContent = b.year ? 'First published ' + b.year : '';
  modal.show();
});
load();
</script>
</body>
</html>
