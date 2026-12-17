<?php
require 'db.php';
if (!empty($_SESSION['admin'])) { header('Location: admin.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin login | Bookshelf</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="min-vh-100 d-flex align-items-center" style="background: linear-gradient(135deg,#1b2a41,#324a5f 55%,#0c1821);">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-11 col-sm-8 col-md-6 col-lg-4">
      <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body p-4 p-md-5">
          <div class="text-center mb-4">
            <i class="bi bi-book-half text-warning display-4"></i>
            <h1 class="h3 fw-bold mt-2">Admin sign in</h1>
            <p class="text-secondary small mb-0">Manage the Bookshelf collection</p>
          </div>
          <div id="err" class="alert alert-danger py-2 d-none"></div>
          <div class="mb-3">
            <label class="form-label" for="u">Username</label>
            <input id="u" class="form-control form-control-lg" autocomplete="username" autofocus>
          </div>
          <div class="mb-4">
            <label class="form-label" for="p">Password</label>
            <input id="p" type="password" class="form-control form-control-lg" autocomplete="current-password">
          </div>
          <button id="go" class="btn btn-warning btn-lg w-100 fw-semibold">Sign in</button>
          <a href="index.php" class="btn btn-link w-100 mt-2 text-secondary">Back to the site</a>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
const go = document.getElementById('go'), err = document.getElementById('err');
async function login() {
  go.disabled = true;
  const r = await fetch('api.php?action=login', {method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({username: u.value, password: p.value})});
  const d = await r.json();
  if (r.ok) { location.href = 'admin.php'; return; }
  err.textContent = d.error || 'Login failed.'; err.classList.remove('d-none'); go.disabled = false;
}
go.addEventListener('click', login);
document.addEventListener('keydown', e => { if (e.key === 'Enter') login(); });
</script>
</body>
</html>
