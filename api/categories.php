<?php
// =====================================================
// カテゴリ（作品）の一覧・登録 API
// GET  -> カテゴリの一覧を返す
// POST -> 新しいカテゴリを作る  body: { "name": "作品名" }
// =====================================================
require_once __DIR__ . '/db.php';
$pdo = get_db();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT id, name FROM categories ORDER BY name');
    send_json($stmt->fetchAll());
}

if ($method === 'POST') {
    $body = get_json_body();
    $name = trim($body['name'] ?? '');
    if ($name === '') {
        send_error('カテゴリ（作品名）を入れてください。');
    }
    $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
    $stmt->execute(['name' => $name]);
    send_json(['id' => (int)$pdo->lastInsertId(), 'name' => $name], 201);
}

send_error('このHTTPメソッドは使えません。', 405);
