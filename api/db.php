<?php
// =====================================================
// データベースに つなぐための、共通ファイル
// すべてのAPI（api/フォルダの中のファイル）が、これを読み込みます。
// =====================================================
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json; charset=utf-8');

// どこからでも開発中にアクセスしやすくするためのCORS設定
// （本番運用するときは、必要に応じて見直してください）
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// データベースに つなぐ（1回だけ つながる）
function get_db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            send_error('データベースに つながりませんでした。config/config.php の設定を確認してください。', 500);
        }
    }
    return $pdo;
}

// リクエストの本文（JSON）を、配列にして取り出す
function get_json_body(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

// エラーを JSON で返して、すぐに終わる
function send_error(string $message, int $code = 400): void {
    http_response_code($code);
    echo json_encode(['error' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

// 成功したデータを JSON で返して、すぐに終わる
function send_json($data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
