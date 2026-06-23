<?php
// =====================================================
// 解答結果（正解・まちがい）を記録する API
// POST body: { "quiz_id": 数字, "is_correct": true/false }
//
// 正解だったときは、つながっているキャラクターの
// 「正解した回数」も 1 ふやす（推しキャラ図鑑のため）
// =====================================================
require_once __DIR__ . '/db.php';
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_error('このHTTPメソッドは使えません。', 405);
}

$body = get_json_body();
$quiz_id = $body['quiz_id'] ?? null;
$is_correct = array_key_exists('is_correct', $body) ? (int)(bool)$body['is_correct'] : null;

if (!$quiz_id || $is_correct === null) {
    send_error('quiz_id と is_correct を入れてください。');
}

$stmt = $pdo->prepare('INSERT INTO attempts (quiz_id, is_correct) VALUES (:quiz_id, :is_correct)');
$stmt->execute(['quiz_id' => $quiz_id, 'is_correct' => $is_correct]);

$character_update = null;

if ($is_correct === 1) {
    $stmt = $pdo->prepare('SELECT character_id FROM quizzes WHERE id = :id');
    $stmt->execute(['id' => $quiz_id]);
    $row = $stmt->fetch();

    if ($row && $row['character_id']) {
        $stmt = $pdo->prepare('UPDATE characters SET correct_count = correct_count + 1 WHERE id = :id');
        $stmt->execute(['id' => $row['character_id']]);

        $stmt = $pdo->prepare('SELECT name, correct_count FROM characters WHERE id = :id');
        $stmt->execute(['id' => $row['character_id']]);
        $character_update = $stmt->fetch();
    }
}

send_json(['ok' => true, 'character_update' => $character_update]);
