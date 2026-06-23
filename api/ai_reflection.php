<?php
// =====================================================
// 直近7日間の結果をもとに、AIがふりかえりコメントを作る API
// GET （パラメータ不要）
// =====================================================
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../lib/claude_client.php';
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_error('このHTTPメソッドは使えません。', 405);
}

$stmt = $pdo->prepare("
  SELECT is_correct, COUNT(*) AS cnt
  FROM attempts
  WHERE answered_at >= (NOW() - INTERVAL 7 DAY)
  GROUP BY is_correct
");
$stmt->execute();
$rows = $stmt->fetchAll();

$correct = 0;
$wrong = 0;
foreach ($rows as $row) {
    if ((int)$row['is_correct'] === 1) {
        $correct = (int)$row['cnt'];
    } else {
        $wrong = (int)$row['cnt'];
    }
}
$total = $correct + $wrong;

if ($total === 0) {
    send_json([
        'reflection' => 'この1週間は、まだクイズに答えていません。今日から少しずつ始めましょう！',
        'correct' => 0,
        'wrong' => 0,
        'rate' => null,
    ]);
}

$rate = round($correct / $total * 100);

$prompt = "あなたは、やさしい先生です。生徒の直近1週間のクイズ結果は、次の通りです。\n"
        . "正解数：{$correct}問\n"
        . "まちがい数：{$wrong}問\n"
        . "正解率：{$rate}%\n\n"
        . "この結果について、短いコメント（ふりかえり）を1つだけ書いてください。\n"
        . "条件：\n"
        . "・やさしい日本語で、2〜3文くらいにしてください。\n"
        . "・励ますような、やさしい言い方にしてください。\n"
        . "・JSONや記号は使わず、ふつうの文章だけで答えてください。";

try {
    $reflection = call_claude_api($prompt);
} catch (RuntimeException $e) {
    send_error($e->getMessage(), 502);
}

send_json([
    'reflection' => $reflection,
    'correct' => $correct,
    'wrong' => $wrong,
    'rate' => $rate,
]);
