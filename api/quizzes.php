<?php
// =====================================================
// クイズの一覧・登録・編集・削除 API
//
// GET  ?random=1[&category_id=]  -> ランダムに1問だけ返す
// GET  ?id=数字                  -> 1件だけ返す（編集画面用）
// GET                            -> 一覧を返す
// POST                           -> 新しいクイズを作る
// PUT                            -> クイズを編集する（bodyにidを入れる）
// DELETE ?id=数字                -> クイズを削除する
// =====================================================
require_once __DIR__ . '/db.php';
$pdo = get_db();
$method = $_SERVER['REQUEST_METHOD'];

// ------- ① ランダムに1問だけ取得 -------
if ($method === 'GET' && isset($_GET['random'])) {
    $sql = 'SELECT * FROM quizzes';
    $params = [];
    if (!empty($_GET['category_id'])) {
        $sql .= ' WHERE category_id = :category_id';
        $params['category_id'] = $_GET['category_id'];
    }
    $sql .= ' ORDER BY RAND() LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $quiz = $stmt->fetch();

    if (!$quiz) {
        send_error('クイズが まだ ありません。先に「クイズを つくる」から登録してください。', 404);
    }
    send_json($quiz);
}

// ------- ② 1件だけ取得（編集画面用） -------
if ($method === 'GET' && isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM quizzes WHERE id = :id');
    $stmt->execute(['id' => $_GET['id']]);
    $quiz = $stmt->fetch();
    if (!$quiz) {
        send_error('クイズが見つかりません。', 404);
    }
    send_json($quiz);
}

// ------- ③ 一覧を取得 -------
if ($method === 'GET') {
    $sql = 'SELECT q.*, c.name AS category_name
            FROM quizzes q
            LEFT JOIN categories c ON c.id = q.category_id
            ORDER BY q.created_at DESC';
    $stmt = $pdo->query($sql);
    send_json($stmt->fetchAll());
}

// ------- ④ 新しいクイズを作る -------
if ($method === 'POST') {
    $body = get_json_body();
    $question = trim($body['question'] ?? '');
    $answer = trim($body['answer'] ?? '');
    $explanation = trim($body['explanation'] ?? '');
    $category_id = $body['category_id'] ?? null;
    $character_name = trim($body['character_name'] ?? '');

    if ($question === '' || $answer === '') {
        send_error('問題文と答えの両方を入れてください。');
    }

    // キャラ名が入っていたら、キャラクターを探す（なければ新しく作る）
    $character_id = null;
    if ($character_name !== '') {
        $stmt = $pdo->prepare('SELECT id FROM characters WHERE name = :name LIMIT 1');
        $stmt->execute(['name' => $character_name]);
        $existing = $stmt->fetch();

        if ($existing) {
            $character_id = $existing['id'];
        } else {
            $stmt = $pdo->prepare('INSERT INTO characters (category_id, name) VALUES (:cid, :name)');
            $stmt->execute(['cid' => $category_id ?: null, 'name' => $character_name]);
            $character_id = $pdo->lastInsertId();
        }
    }

    $stmt = $pdo->prepare('INSERT INTO quizzes (category_id, character_id, question, answer, explanation)
                            VALUES (:category_id, :character_id, :question, :answer, :explanation)');
    $stmt->execute([
        'category_id'  => $category_id ?: null,
        'character_id' => $character_id,
        'question'     => $question,
        'answer'       => $answer,
        'explanation'  => $explanation,
    ]);
    send_json(['id' => (int)$pdo->lastInsertId()], 201);
}

// ------- ⑤ クイズを編集する -------
if ($method === 'PUT') {
    $body = get_json_body();
    $id = $body['id'] ?? null;
    if (!$id) {
        send_error('編集するクイズのidがありません。');
    }

    $question = trim($body['question'] ?? '');
    $answer = trim($body['answer'] ?? '');
    $explanation = trim($body['explanation'] ?? '');
    $category_id = $body['category_id'] ?? null;

    if ($question === '' || $answer === '') {
        send_error('問題文と答えの両方を入れてください。');
    }

    $stmt = $pdo->prepare('UPDATE quizzes
                            SET question = :question, answer = :answer,
                                explanation = :explanation, category_id = :category_id
                            WHERE id = :id');
    $stmt->execute([
        'question'    => $question,
        'answer'      => $answer,
        'explanation' => $explanation,
        'category_id' => $category_id ?: null,
        'id'          => $id,
    ]);
    send_json(['ok' => true]);
}

// ------- ⑥ クイズを削除する -------
if ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if (!$id) {
        send_error('削除するクイズのidがありません。');
    }
    $stmt = $pdo->prepare('DELETE FROM quizzes WHERE id = :id');
    $stmt->execute(['id' => $id]);
    send_json(['ok' => true]);
}

send_error('このHTTPメソッドは使えません。', 405);
