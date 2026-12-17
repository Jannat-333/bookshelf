<?php
require 'db.php';
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | Bookshelf</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid px-4">
    <span class="navbar-brand fw-bold"><i class="bi bi-speedometer2 text-warning me-2"></i>Bookshelf dashboard</span>
    <div class="d-flex align-items-center gap-2">
      <span class="text-white-50 small d-none d-md-inline">Signed in as <?= htmlspecialchars($_SESSION['admin']) ?></span>
      <a href="index.php" target="_blank" class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-up-right me-1"></i>View site</a>
      <button id="logout" class="btn btn-sm btn-warning">Log out</button>
    </div>
  </div>
</nav>

<div class="container-fluid px-4 py-4">
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-secondary small">Total books</div><div class="fs-2 fw-bold" id="sBooks">0</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-secondary small">Genres</div><div class="fs-2 fw-bold" id="sGenres">0</div></div></div></div>
    <div class="col-12 col-md-6"><div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center text-secondary">
      <i class="bi bi-info-circle fs-4 me-3 text-warning"></i>
      <span>Edit any cell and press <b>Save</b> on that row. Use the top row to add a book. Changes show on the landing page right away.</span></div></div></div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-dark">
          <tr><th style="width:60px">ID</th><th>Title</th><th>Author</th><th style="width:150px">Genre</th>
              <th style="width:100px">Price</th><th style="width:90px">Year</th><th>Cover URL</th><th>Description</th><th style="width:130px">Actions</th></tr>
        </thead>
        <tbody id="rows"></tbody>
      </table>
    </div>
  </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="toast" class="toast align-items-center border-0" role="alert">
    <div class="d-flex"><div class="toast-body" id="toastMsg"></div>
    <button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const CSRF = <?= json_encode($_SESSION['csrf'] ?? '') ?>;
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const fields = ['title','author','genre','price','year','cover_url','description'];
const toast = new bootstrap.Toast(document.getElementById('toast'), {delay: 2500});

function notify(msg, ok = true) {
  const t = document.getElementById('toast');
  t.className = 'toast align-items-center border-0 text-bg-' + (ok ? 'success' : 'danger');
  document.getElementById('toastMsg').textContent = msg; toast.show();
}

async function api(action, body) {
  const r = await fetch('api.php?action=' + action, {method: body ? 'POST' : 'GET',
    headers: {'Content-Type':'application/json', 'X-CSRF-Token': CSRF}, body: body ? JSON.stringify(body) : undefined});
  const d = await r.json();
  if (r.status === 401) { location.href = 'login.php'; throw new Error(d.error); }
  if (!r.ok) throw new Error(d.error || 'Request failed');
  return d;
}

function rowHtml(b) {
  const isNew = !b;
  b = b || {};
  const inp = (f, extra = '') => `<input class="form-control form-control-sm" data-f="${f}" value="${esc(b[f])}" ${extra}>`;
  return `<tr data-id="${isNew ? '' : b.id}" class="${isNew ? 'table-warning' : ''}">
    <td class="text-secondary">${isNew ? '<i class="bi bi-plus-lg"></i>' : b.id}</td>
    <td>${inp('title', isNew ? 'placeholder="New book title"' : '')}</td>
    <td>${inp('author', isNew ? 'placeholder="Author"' : '')}</td>
    <td>${inp('genre')}</td>
    <td>${inp('price', 'type="number" step="0.01" min="0"')}</td>
    <td>${inp('year', 'type="number"')}</td>
    <td>${inp('cover_url', 'placeholder="https://..."')}</td>
    <td><textarea class="form-control form-control-sm" rows="1" data-f="description">${esc(b.description)}</textarea></td>
    <td class="text-nowrap">
      ${isNew
        ? '<button class="btn btn-sm btn-dark" data-act="add"><i class="bi bi-plus-circle me-1"></i>Add</button>'
        : '<button class="btn btn-sm btn-success" data-act="save"><i class="bi bi-check2"></i> Save</button> <button class="btn btn-sm btn-outline-danger" data-act="del"><i class="bi bi-trash"></i></button>'}
    </td></tr>`;
}

async function load() {
  const books = await api('list');
  document.getElementById('sBooks').textContent = books.length;
  document.getElementById('sGenres').textContent = new Set(books.map(b => b.genre).filter(Boolean)).size;
  document.getElementById('rows').innerHTML = rowHtml(null) + books.map(rowHtml).join('');
}

function readRow(tr) {
  const o = {}; fields.forEach(f => o[f] = tr.querySelector(`[data-f="${f}"]`).value);
  if (tr.dataset.id) o.id = tr.dataset.id;
  return o;
}

document.getElementById('rows').addEventListener('input', e => {
  const tr = e.target.closest('tr');
  if (tr.dataset.id) tr.classList.add('table-info');   // mark edited rows
});

document.getElementById('rows').addEventListener('click', async e => {
  const btn = e.target.closest('[data-act]'); if (!btn) return;
  const tr = btn.closest('tr'), act = btn.dataset.act;
  try {
    if (act === 'add')  { await api('create', readRow(tr)); notify('Book added'); await load(); }
    if (act === 'save') { await api('update', readRow(tr)); notify('Changes saved'); tr.classList.remove('table-info'); await load(); }
    if (act === 'del')  {
      if (!confirm('Delete this book? This cannot be undone.')) return;
      await api('delete', {id: tr.dataset.id}); notify('Book deleted'); await load();
    }
  } catch (err) { notify(err.message, false); }
});

document.getElementById('logout').addEventListener('click', async () => {
  await fetch('api.php?action=logout'); location.href = 'login.php';
});
load().catch(err => notify(err.message, false));
</script>
</body>
</html>
