<?php
// =====================================================
// Claude API（AI）を 呼ぶための、共通の関数
// AI機能を使うファイル（ai_generate.php など）から呼ばれます。
// =====================================================
require_once __DIR__ . '/../config/config.php';

/**
 * Claude APIに質問（プロンプト）を送って、返事の文章をもらう。
 * うまくいかなかったときは、RuntimeException を投げる。
 */
function call_claude_api(string $prompt): string {
    $ch = curl_init('https://api.anthropic.com/v1/messages');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'x-api-key: ' . ANTHROPIC_API_KEY,
            'anthropic-version: 2023-06-01',
        ],
        CURLOPT_POSTFIELDS => json_encode([
            'model' => ANTHROPIC_MODEL,
            'max_tokens' => 800,
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ], JSON_UNESCAPED_UNICODE),
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($ch);
    $curl_error = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        throw new RuntimeException('AIに つながりませんでした：' . $curl_error);
    }

    $data = json_decode($response, true);

    if (isset($data['error'])) {
        $msg = $data['error']['message'] ?? '不明なエラー';
        throw new RuntimeException('AIからエラーが返りました：' . $msg);
    }

    $text = $data['content'][0]['text'] ?? '';

    // AIが ```json ... ``` のように コードブロックで返すことがあるので、取りのぞく
    $text = preg_replace('/^```json\s*|^```\s*|\s*```$/m', '', trim($text));

    return trim($text);
}
