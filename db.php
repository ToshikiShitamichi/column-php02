<?php
if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1') {
  // ローカル（XAMPP）
  $dbn  = 'mysql:dbname=p2p_sample;charset=utf8mb4;port=3306;host=localhost';
  $user = 'root';
  $pwd  = '';
} else {
  // 本番（さくらのレンタルサーバ）
  $dbn  = 'mysql:dbname=【データベース名】;charset=utf8mb4;port=3306;host=【データベースサーバー】';
  $user = '【ユーザー名】';
  $pwd  = '【パスワード】';
}
$pdo = new PDO($dbn, $user, $pwd);
