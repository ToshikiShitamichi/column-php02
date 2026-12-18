CREATE DATABASE IF NOT EXISTS p2p_sample CHARACTER SET utf8mb4;
USE p2p_sample;

DROP TABLE IF EXISTS tasks;
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  priority INT NOT NULL,
  created_at DATE NOT NULL
);

INSERT INTO tasks (title, priority, created_at) VALUES
('資料作成',     3, '2026-06-09'),
('会議準備',     1, '2026-06-02'),
('メール返信',   2, '2026-06-11'),
('請求書送付',   1, '2026-06-05'),
('定例会議',     2, '2026-06-01'),
('見積書作成',   3, '2026-06-08'),
('電話対応',     2, '2026-06-12'),
('資料レビュー', 1, '2026-06-04'),
('会議室予約',   2, '2026-06-07'),
('日報提出',     3, '2026-06-03'),
('備品発注',     1, '2026-06-10'),
('議事録作成',   2, '2026-06-06');
