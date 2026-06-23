# マンガ知識クイズアプリ

企画書（企画書テンプレート.md）の内容をもとに、実際に動くアプリを作りました。
フロント：HTML / CSS（Tailwind） / JavaScript
バックエンド：PHP（PDO）
データベース：MySQL
AI：Claude API

---

## 1. 必要なもの

- PHP 8.0以上が動く環境（XAMPP・MAMP・学校のサーバーなど）
- MySQL（XAMPP・MAMPに入っているものでOK）
- Claude APIキー（[console.anthropic.com](https://console.anthropic.com/)で取得）

---

## 2. フォルダの置き方

このフォルダ（`manga_quiz_app`）を、PHPが動く場所に置いてください。

- XAMPPの場合：`htdocs/manga_quiz_app/`
- MAMPの場合：`htdocs/manga_quiz_app/`
- 学校のサーバーの場合：先生の指示にしたがってください

---

## 3. データベースを作る

1. phpMyAdminを開く（XAMPP/MAMPなら `http://localhost/phpmyadmin`）
2. 「SQL」タブを開いて、`sql/schema.sql` の中身を全部コピーして実行する
   - これで `manga_quiz_app` というデータベースと、4つのテーブルができます
   - サンプルデータ（キャラ1人・クイズ1問）も一緒に入ります

---

## 4. 設定ファイルを書きかえる

`config/config.php` を開いて、自分の環境に合わせて書きかえてください。

```php
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'manga_quiz_app');
define('DB_USER', getenv('DB_USER') ?: 'root');       // 自分のMySQLのユーザー名
define('DB_PASS', getenv('DB_PASS') ?: '');           // 自分のMySQLのパスワード

define('ANTHROPIC_API_KEY', getenv('ANTHROPIC_API_KEY') ?: 'ここに自分のAPIキーを書く');
```

⚠️ **注意：** `ANTHROPIC_API_KEY` は大事な情報です。GitHubなど、他の人が見られる場所にアップロードしないでください。

---

## 5. 動作確認

ブラウザで以下を開いてください。

```
http://localhost/manga_quiz_app/
```

ホーム画面が表示されたら成功です。

- 「クイズを はじめる」→ サンプルのクイズが出る
- 「クイズを つくる」→ AIで新しいクイズを作る
- 下のメニューの「いちらん」「にがて」「ずかん」も、それぞれの画面に移動する

---

## 6. フォルダ構成

```
manga_quiz_app/
├── index.html                 ホーム画面
├── pages/
│   ├── quiz_play.html         クイズを はじめる（ランダム出題）
│   ├── quiz_create.html       クイズを つくる（AI生成・編集）
│   ├── quiz_manage.html       クイズ いちらん（CRUD）
│   ├── weak_questions.html    にがて問題（AIの覚え方のコツ）
│   └── character_book.html    推しキャラ図鑑
├── js/
│   └── api.js                 APIを呼ぶための共通JS
├── api/                       PHPのAPI（バックエンド）
│   ├── db.php                 DB接続・共通関数
│   ├── categories.php         カテゴリ（作品）のCRUD
│   ├── quizzes.php            クイズのCRUD・ランダム取得
│   ├── answer.php             解答結果（正解/まちがい）の記録
│   ├── weak_list.php          にがて問題の一覧
│   ├── characters.php         推しキャラ図鑑の一覧
│   ├── ai_generate.php        AIによる問題文・解説の自動生成
│   ├── ai_tips.php            AIによる「覚え方のコツ」生成
│   └── ai_reflection.php      AIによる週間ふりかえりコメント生成
├── lib/
│   └── claude_client.php      Claude APIを呼ぶ共通関数
├── config/
│   └── config.php             DB・APIキーの設定（★要編集）
└── sql/
    └── schema.sql             データベースの設計（テーブル作成SQL）
```

---

## 7. 企画書とのつながり

| 企画書の項目 | 実装した場所 |
|---|---|
| クイズの登録・一覧・編集・削除（CRUD） | `api/quizzes.php`、`pages/quiz_manage.html`、`pages/quiz_create.html` |
| ランダムクイズ出題ページ | `pages/quiz_play.html`、`api/quizzes.php`（`?random=1`） |
| 「正解」「まちがい」の記録 | `api/answer.php` |
| 苦手問題リスト | `pages/weak_questions.html`、`api/weak_list.php` |
| カテゴリタグ機能 | `categories`テーブル、`api/categories.php` |
| AIによる問題文・解説の自動生成 | `api/ai_generate.php` |
| AIによる「覚え方のコツ」 | `api/ai_tips.php` |
| AIによる週間ふりかえりコメント | `api/ai_reflection.php` |
| 推しキャラ図鑑モード | `characters`テーブル、`api/characters.php`、`pages/character_book.html` |

---

## 8. 今後、改良できそうなところ

- ログイン機能（今は1人分のデータとして動く、シンプルな構成です）
- クイズの画像・キャラクターの画像を登録できる機能
- カテゴリ（作品）を、画面から新しく作れるフォーム
- AIの回答が遅いときの、より分かりやすい読みこみ表示
