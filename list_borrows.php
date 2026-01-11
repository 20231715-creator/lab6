<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';

$borrowsPath = __DIR__ . '/../data/borrows.json';
$borrows = read_json($borrowsPath, []);

// sort mới nhất lên trước
usort($borrows, function($a, $b) {
  return strcmp((string)($b['created_at'] ?? ''), (string)($a['created_at'] ?? ''));
});
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Danh sách phiếu mượn</title>
  <style>
    body{font-family:Arial,sans-serif;max-width:1100px;margin:24px auto}
    table{border-collapse:collapse;width:100%;margin-top:10px}
    th,td{border:1px solid #ddd;padding:10px;vertical-align:top}
    th{background:#f5f5f5;text-align:left}
    .top{display:flex;justify-content:space-between;align-items:center;gap:10px}
    a{color:#0b57d0;text-decoration:none}
    a:hover{text-decoration:underline}
    .badge{display:inline-block;padding:3px 8px;border-radius:999px;font-size:12px;border:1px solid #ddd}
    .empty{padding:12px;border:1px solid #ddd;border-radius:10px;background:#fafafa}
  </style>
</head>
<body>
  <div class="top">
    <h2>Danh sách phiếu mượn (borrows.json)</h2>
    <div>
      <a href="../index.php">← Menu</a> |
      <a href="borrow_form.php">+ Mượn</a> |
      <a href="return_form.php">Trả</a>
    </div>
  </div>

  <?php if (!file_exists($borrowsPath) || !$borrows): ?>
    <div class="empty">
      Chưa có phiếu mượn. Hãy tạo phiếu ở Bài 3 để sinh file <b>borrows.json</b>.
    </div>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Mã phiếu</th>
          <th>Mã TV</th>
          <th>Mã sách</th>
          <th>Ngày mượn</th>
          <th>Hạn trả</th>
          <th>Ngày trả</th>
          <th>Trạng thái</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($borrows as $b): ?>
          <tr>
            <td><?= e((string)($b['borrow_id'] ?? '')) ?></td>
            <td><?= e((string)($b['member_id'] ?? '')) ?></td>
            <td><?= e((string)($b['book_code'] ?? '')) ?></td>
            <td><?= e((string)($b['borrow_date'] ?? '')) ?></td>
            <td><?= e((string)($b['due_date'] ?? '')) ?></td>
            <td><?= e((string)($b['return_date'] ?? '')) ?></td>
            <td>
              <?php $st = (string)($b['status'] ?? ''); ?>
              <span class="badge"><?= e($st) ?></span>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>
