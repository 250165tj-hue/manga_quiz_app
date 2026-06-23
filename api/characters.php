<?php
// =====================================================
// 推しキャラ図鑑 一覧 API
// 正解した回数（correct_count）に応じて、見える情報を増やして返す
//   1回正解 -> info_stage1 が見える
//   3回正解 -> info_stage2 も見える
//   5回正解 -> info_stage3 も見える（コンプリート）
// =====================================================
require_once __DIR__ . '/db.php';
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_error('このHTTPメソッドは使えません。', 405);
}

$stmt = $pdo->query('SELECT * FROM characters ORDER BY name');
$rows = $stmt->fetchAll();

$result = [];
foreach ($rows as $row) {
    $count = (int)$row['correct_count'];

    $revealed = [];
    if ($count >= 1 && !empty($row['info_stage1'])) $revealed[] = $row['info_stage1'];
    if ($count >= 3 && !empty($row['info_stage2'])) $revealed[] = $row['info_stage2'];
    if ($count >= 5 && !empty($row['info_stage3'])) $revealed[] = $row['info_stage3'];

    $next_unlock_at = null;
    if ($count < 1) $next_unlock_at = 1;
    elseif ($count < 3) $next_unlock_at = 3;
    elseif ($count < 5) $next_unlock_at = 5;

    $result[] = [
        'id'             => $row['id'],
        'name'           => $row['name'],
        'image_url'      => $row['image_url'],
        'correct_count'  => $count,
        'unlocked'       => $count >= 1,
        'fully_unlocked' => $count >= 5,
        'revealed_info'  => $revealed,
        'next_unlock_at' => $next_unlock_at,
    ];
}

send_json($result);
