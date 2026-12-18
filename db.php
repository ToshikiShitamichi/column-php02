<?php
if ($_SERVER['SERVER_NAME'] === 'localhost') {
  // ローカル（XAMPP）
  $dbn  = 'mysql:dbname=p2p_sample;charset=utf8mb4;port=3306;host=localhost';
  $user = 'root';
  $pwd  = '';
} else {
  // 本番（さくらのレンタルサーバ）
  $dbn  = 'mysql:dbname=【データベース名】;charset=utf8mb4;port=3306;host=【データベースサーバ】';
  $user = '【ユーザー名】';
  $pwd  = '【パスワード】';
}
$pdo = new PDO($dbn, $user, $pwd);
