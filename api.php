<?php
// JSON API: ?action=list|login|logout|create|update|delete
require 'db.php';
header('Content-Type: application/json');

function out($data, $code = 200) { http_response_code($code); echo json_encode($data); exit; }

function require_admin() {
    if (empty($_SESSION['admin'])) out(['error' => 'Please log in as admin.'], 401);
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $sent)) out(['error' => 'Invalid security token. Reload the page.'], 403);
}

function clean_book(array $in) {
    $title  = trim($in['title'] ?? '');
    $author = trim($in['author'] ?? '');
    if ($title === '' || $author === '') out(['error' => 'Title and author are required.'], 422);
    $price = is_numeric($in['price'] ?? null) ? round((float)$in['price'], 2) : 0;
    if ($price < 0) out(['error' => 'Price cannot be negative.'], 422);
    $year = ($in['year'] ?? '') === '' ? null : (int)$in['year'];
    return [
        mb_substr($title, 0, 150), mb_substr($author, 0, 100),
        mb_substr(trim($in['genre'] ?? ''), 0, 50) ?: null,
        $price, $year,
        mb_substr(trim($in['cover_url'] ?? ''), 0, 500) ?: null,
        trim($in['description'] ?? '') ?: null,
    ];
}

$action = $_GET['action'] ?? '';
$in = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($action) {
    case 'list':
        out($pdo->query('SELECT * FROM books ORDER BY id DESC')->fetchAll());

    case 'login':
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ?');
        $stmt->execute([trim($in['username'] ?? '')]);
        $u = $stmt->fetch();
        if (!$u || !password_verify($in['password'] ?? '', $u['password_hash'])) {
            out(['error' => 'Wrong username or password.'], 401);
        }
        session_regenerate_id(true);
        $_SESSION['admin'] = $u['username'];
        $_SESSION['csrf']  = bin2hex(random_bytes(16));
        out(['ok' => true]);

    case 'logout':
        $_SESSION = [];
        session_destroy();
        out(['ok' => true]);

    case 'create':
        require_admin();
        $v = clean_book($in);
        $pdo->prepare('INSERT INTO books (title,author,genre,price,year,cover_url,description) VALUES (?,?,?,?,?,?,?)')->execute($v);
        $id = $pdo->lastInsertId();
        $row = $pdo->prepare('SELECT * FROM books WHERE id = ?'); $row->execute([$id]);
        out($row->fetch(), 201);

    case 'update':
        require_admin();
        $id = (int)($in['id'] ?? 0);
        $v = clean_book($in); $v[] = $id;
        $pdo->prepare('UPDATE books SET title=?,author=?,genre=?,price=?,year=?,cover_url=?,description=? WHERE id=?')->execute($v);
        out(['ok' => true]);

    case 'delete':
        require_admin();
        $pdo->prepare('DELETE FROM books WHERE id = ?')->execute([(int)($in['id'] ?? 0)]);
        out(['ok' => true]);

    default:
        out(['error' => 'Unknown action.'], 400);
}
