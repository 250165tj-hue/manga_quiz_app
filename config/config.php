<?php
// =====================================================
// 設定ファイル（データベースと AI の鍵を書くところ）
// =====================================================
// ★ここを、自分の環境に合わせて書きかえてください★
//
// ・ANTHROPIC_API_KEY は、Claude APIを使うための「鍵」です。
//   とても大事な情報なので、GitHubなど他の人が見れる場所に
//   アップロードしないように、気をつけてください。
//
// ・環境変数（サーバーの設定）で値を渡すこともできます。
//   その場合は、下の getenv() の値がそのまま使われます。

// --- データベース（MySQL）の設定 ---
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'manga_quiz_app');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

// --- Claude API（AI機能）の設定 ---
define('ANTHROPIC_API_KEY', getenv('ANTHROPIC_API_KEY') ?: 'ここに自分のAPIキーを書く');
define('ANTHROPIC_MODEL', 'claude-sonnet-4-6');
