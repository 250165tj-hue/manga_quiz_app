-- =====================================================
-- マンガ知識クイズアプリ：データベース設計
-- =====================================================
-- 使い方：
-- 1) MySQL（phpMyAdminなど）でこのファイルをそのまま実行してください。
-- 2) データベース「manga_quiz_app」と、4つのテーブルができます。
-- 3) サンプルデータも1件だけ入っているので、動作確認に使えます。

CREATE DATABASE IF NOT EXISTS manga_quiz_app
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE manga_quiz_app;

-- ---------------------------------------------------
-- カテゴリ（作品）テーブル
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------
-- キャラクター（推しキャラ図鑑用）テーブル
-- 正解した回数（correct_count）によって、見える情報が増えていく
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS characters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NULL,
  name VARCHAR(100) NOT NULL,
  image_url VARCHAR(255) NULL,
  info_stage1 TEXT NULL,   -- 1回正解すると見える情報
  info_stage2 TEXT NULL,   -- 3回正解すると見える情報
  info_stage3 TEXT NULL,   -- 5回正解すると見える情報
  correct_count INT NOT NULL DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------
-- クイズ（問題）テーブル
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS quizzes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NULL,
  character_id INT NULL,
  question TEXT NOT NULL,        -- 問題文
  answer VARCHAR(255) NOT NULL,  -- 正解（キャラ名・用語など）
  explanation TEXT NULL,         -- 解説
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  FOREIGN KEY (character_id) REFERENCES characters(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------
-- 解答記録テーブル（正解／まちがいの履歴）
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS attempts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  quiz_id INT NOT NULL,
  is_correct TINYINT(1) NOT NULL,  -- 1=正解 / 0=まちがい
  answered_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------
-- サンプルデータ（動作確認用。不要なら消してOK）
-- ---------------------------------------------------
INSERT INTO categories (name) VALUES ('サンプル作品');

INSERT INTO characters (category_id, name, info_stage1, info_stage2, info_stage3)
VALUES (1, 'サンプル主人公',
        'やさしい性格で、みんなに親切。',
        '実は剣の達人で、誰にも負けたことがない。',
        '本当は王族の血を引いている、ひみつの王子だった。');

INSERT INTO quizzes (category_id, character_id, question, answer, explanation)
VALUES (1, 1, 'サンプル主人公が、いちばん得意な武器は何？', '剣',
        '主人公は、小さいころからずっと剣の練習をしてきた。');
