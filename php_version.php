<?php
$dbn  = 'mysql:dbname=p2p_sample;charset=utf8mb4;port=3306;host=localhost';
$user = 'root';
$pwd  = '';
$pdo  = new PDO($dbn, $user, $pwd);

// まず全件取得（初期表示）
$sql = 'SELECT id, title, priority, created_at FROM tasks';
$stmt = $pdo->prepare($sql);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 並び替え
$sortType = $_GET['sortType'] ?? '';
if ($sortType !== '') {
  if ($sortType == 'priority') {
    // --------------------------------------------------
    // ① 優先度の小さい順に並び替えるSQLにする
    // --------------------------------------------------
    $sql = 'SELECT id, title, priority, created_at FROM tasks';
  }
  if ($sortType == 'created_at') {
    // --------------------------------------------------
    // ② 作成日の古い順に並び替えるSQLにする
    // --------------------------------------------------
    $sql = 'SELECT id, title, priority, created_at FROM tasks';
  }
  $stmt = $pdo->prepare($sql);
  $stmt->execute();
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 絞り込み
$keyword = $_GET['keyword'] ?? '';
if ($keyword !== '') {
  // --------------------------------------------------
  // ③ タイトルにキーワードを含むものだけを取り出すSQLにし、:keyword に値を入れる
  // --------------------------------------------------
  $sql = 'SELECT id, title, priority, created_at FROM tasks';
  $stmt = $pdo->prepare($sql);
  // $stmt->bindValue(':keyword', '%' . $keyword . '%', PDO::PARAM_STR);
  $stmt->execute();
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<meta charset="utf-8">

<form method="get">
  <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="タイトルで絞り込み">
  <button type="submit">絞り込み</button>
  <button type="submit" name="sortType" value="priority">優先度で並び替え</button>
  <button type="submit" name="sortType" value="created_at">作成日で並び替え</button>
</form>

<table border="1">
  <tr>
    <th>ID</th>
    <th>タイトル</th>
    <th>優先度</th>
    <th>作成日</th>
  </tr>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['id']) ?></td>
      <td><?= htmlspecialchars($r['title']) ?></td>
      <td><?= htmlspecialchars($r['priority']) ?></td>
      <td><?= htmlspecialchars($r['created_at']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>
