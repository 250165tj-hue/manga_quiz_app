<?php
// =====================================================
// 「にがて問題」一覧 API
// 「一番新しい解答」が「まちがい」だったクイズだけを返す
// （あとで正解したら、にがてリストから自然に外れる）
// =====================================================
require_once __DIR__ . '/db.php';
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_error('このHTTPメソッドは使えません。', 405);
}

$sql = "
  SELECT DISTINCT q.*, c.name AS category_name
  FROM quizzes q
  LEFT JOIN categories c ON c.id = q.category_id
  INNER JOIN attempts a ON a.quiz_id = q.id
  INNER JOIN (
      SELECT quiz_id, MAX(answered_at) AS max_time
      FROM attempts
      GROUP BY quiz_id
  ) latest ON latest.quiz_id = a.quiz_id AND latest.max_time = a.answered_at
  WHERE a.is_correct = 0
  ORDER BY q.created_at DESC
";

$stmt = $pdo->query($sql);
send_json($stmt->fetchAll());
