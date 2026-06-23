<?php
// =====================================================
// にがて問題をまとめて、AIに「覚え方のコツ」を聞く API
// POST （bodyは不要）
// =====================================================
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../lib/claude_client.php';
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_error('このHTTPメソッドは使えません。', 405);
}

// weak_list.php と同じ考え方で、にがて問題を集める
$sql = "
  SELECT DISTINCT q.question, q.answer
  FROM quizzes q
  INNER JOIN attempts a ON a.quiz_id = q.id
  INNER JOIN (
      SELECT quiz_id, MAX(answered_at) AS max_time
      FROM attempts
      GROUP BY quiz_id
  ) latest ON latest.quiz_id = a.quiz_id AND latest.max_time = a.answered_at
  WHERE a.is_correct = 0
  LIMIT 20
";
$stmt = $pdo->query($sql);
$weak = $stmt->fetchAll();

if (count($weak) === 0) {
    send_json(['tips' => 'にがてな問題は、今のところありません。とても良いペースです！', 'count' => 0]);
}

$list_text = '';
foreach ($weak as $i => $row) {
    $n = $i + 1;
    $list_text .= "{$n}. 問題：{$row['question']} ／ 答え：{$row['answer']}\n";
}

$prompt = "あなたは、やさしい勉強コーチです。次は、ユーザーが間違えやすい問題のリストです。\n\n"
        . $list_text
        . "\nこれらをまとめて、覚え方のコツを1つの文章で教えてください。\n"
        . "条件：\n"
        . "・やさしい日本語で書いてください。\n"
        . "・150文字くらいで、短くまとめてください。\n"
        . "・励ますような、やさしい言い方にしてください。\n"
        . "・JSONや記号は使わず、ふつうの文章だけで答えてください。";

try {
    $tips = call_claude_api($prompt);
} catch (RuntimeException $e) {
    send_error($e->getMessage(), 502);
}

send_json(['tips' => $tips, 'count' => count($weak)]);
