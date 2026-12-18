<?php
$dbn  = 'mysql:dbname=p2p_sample;charset=utf8mb4;port=3306;host=localhost';
$user = 'root';
$pwd  = '';
$pdo  = new PDO($dbn, $user, $pwd);

// ここでは「全件」だけ取得する（並び替え・絞り込みは SQL では行わない）
$sql = 'SELECT id, title, priority, created_at FROM tasks';
$stmt = $pdo->prepare($sql);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="utf-8">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

  <!-- PHPで取得した「全件データ」を JavaScript に渡す -->
  <script>
    const data = <?= json_encode($rows) ?>;
  </script>

  <!-- 画面上のボタン。クリックで実行（ページは再読み込みされない） -->
  <input type="text" id="keyword" placeholder="タイトルで絞り込み">
  <button id="filterBtn">絞り込み</button>
  <button id="sortPriority">優先度で並び替え</button>
  <button id="sortCreated">作成日で並び替え</button>

  <table border="1">
    <thead>
      <tr>
        <th>ID</th>
        <th>タイトル</th>
        <th>優先度</th>
        <th>作成日</th>
      </tr>
    </thead>
    <tbody id="list"></tbody>
  </table>

  <script>
    $(function() {

      // 最初に全件表示
      let html = '';
      data.forEach(row => {
        html += `<tr><td>${row.id}</td><td>${row.title}</td><td>${row.priority}</td><td>${row.created_at}</td></tr>`;
      });
      $('#list').html(html);

      // 絞り込み（ボタンで実行）
      $('#filterBtn').on('click', function() {
        const keyword = $('#keyword').val();
        // --------------------------------------------------
        // ① タイトルにキーワードを含むものだけを集める
        // --------------------------------------------------
        const list = data;

        let html = '';
        list.forEach(row => {
          html += `<tr><td>${row.id}</td><td>${row.title}</td><td>${row.priority}</td><td>${row.created_at}</td></tr>`;
        });
        $('#list').html(html);
      });

      // 優先度で並び替え（ボタンで実行）
      $('#sortPriority').on('click', function() {
        // --------------------------------------------------
        // ② 優先度の小さい順に並び替える
        // --------------------------------------------------
        const list = [...data];

        let html = '';
        list.forEach(row => {
          html += `<tr><td>${row.id}</td><td>${row.title}</td><td>${row.priority}</td><td>${row.created_at}</td></tr>`;
        });
        $('#list').html(html);
      });

      // 作成日で並び替え（ボタンで実行）
      $('#sortCreated').on('click', function() {
        // --------------------------------------------------
        // ③ 作成日の古い順に並び替える
        // --------------------------------------------------
        const list = [...data];

        let html = '';
        list.forEach(row => {
          html += `<tr><td>${row.id}</td><td>${row.title}</td><td>${row.priority}</td><td>${row.created_at}</td></tr>`;
        });
        $('#list').html(html);
      });

    });
  </script>

</body>

</html>
