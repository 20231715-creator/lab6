<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';

$csvPath = __DIR__ . '/../data/members.csv';
$rows = [];
$header = [];

if (file_exists($csvPath) && ($fh = fopen($csvPath, 'r')) !== false) {
  $header = fgetcsv($fh) ?: [];
  while (($row = fgetcsv($fh)) !== false) {
    $rows[] = $row;
  }
  fclose($fh);
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Danh sách thành viên</title>
  <style>
    body{font-family:Arial,sans-serif;max-width:1100px;margin:24px auto}
    table{border-collapse:collapse;width:100%;margin-top:10px}
    th,td{border:1px solid #ddd;padding:10px;vertical-align:top}
    th{background:#f5f5f5;text-align:left}
    .top{display:flex;justify-content:space-between;align-items:center;gap:10px}
    a{color:#0b57d0;text-decoration:none}
    a:hover{text-decoration:underline}
    .empty{padding:12px;border:1px solid #ddd;border-radius:10px;background:#fafafa}
  </style>
</head>
<body>
  <div class="top">
    <h2>Danh sách thành viên (members.csv)</h2>
    <div>
      <a href="../index.php">← Menu</a> |
      <a href="register_member.php">+ Đăng ký mới</a>
    </div>
  </div>

  <?php if (!file_exists($csvPath) || !$rows): ?>
    <div class="empty">
      Chưa có dữ liệu thành viên. Hãy đăng ký ở Bài 1 để tạo <b>members.csv</b>.
    </div>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <?php foreach ($header as $h): ?>
            <th><?= e((string)$h) ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <?php foreach ($r as $cell): ?>
              <td><?= e((string)$cell) ?></td>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>
