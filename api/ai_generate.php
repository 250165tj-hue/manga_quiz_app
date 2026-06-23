<?php
// =====================================================
// AIでクイズを自動生成する API
// キャラ名・用語を入力すると、AIが「問題文」と「解説」を作る
//
// POST body: { "term": "キャラ名・用語", "work_title": "作品名（省略可）" }
// =====================================================
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../lib/claude_client.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_error('このHTTPメソッドは使えません。', 405);
}

$body = get_json_body();
$term = trim($body['term'] ?? '');
$work_title = trim($body['work_title'] ?? '');

if ($term === '') {
    send_error('キャラクター名か用語を入れてください。');
}

$prompt = "あなたはクイズ作成のアシスタントです。\n"
        . "次の言葉について、クイズの「問題文」と「解説」を1つだけ作ってください。\n"
        . "言葉：{$term}\n"
        . ($work_title !== '' ? "作品名（ヒント）：{$work_title}\n" : '')
        . "条件：\n"
        . "・問題文は、この言葉が答えになるような質問にしてください。\n"
        . "・問題文と解説は、やさしい日本語で書いてください（中学生にも分かるように）。\n"
        . "・出力は、次のJSON形式だけで返してください。説明や前置きの文章は書かないでください。\n"
        . '{"question": "問題文", "explanation": "解説"}';

try {
    $result = call_claude_api($prompt);
} catch (RuntimeException $e) {
    send_error($e->getMessage(), 502);
}

$json = json_decode($result, true);

if (!is_array($json) || empty($json['question'])) {
    send_error('AIの回答を読み取れませんでした。もう一度試してください。', 502);
}

send_json([
    'question'    => $json['question'],
    'explanation' => $json['explanation'] ?? '',
    'answer'      => $term,
]);
