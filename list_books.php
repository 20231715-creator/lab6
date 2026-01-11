<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';

$booksPath = __DIR__ . '/../data/books.json';
$books = read_json($booksPath, []);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Danh sách sách</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 980px; margin: 24px auto; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border:1px solid #ddd; padding:10px; }
    th { background:#f5f5f5; }
    .top { display:flex; justify-content:space-between; align-items:center; }
  </style>
</head>
<body>
  <div class="top">
    <h2>Danh sách sách</h2>
    <div>
      <a href="add_book.php">+ Thêm sách</a> |
      <a href="../bai5/search.php">Tìm kiếm (Bài 5)</a>
    </div>
  </div>

  <?php if (!$books): ?>
    <p>Chưa có sách nào trong kho.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Mã</th><th>Tên</th><th>Tác giả</th><th>Năm</th><th>Thể loại</th><th>Số lượng</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($books as $b): ?>
          <tr>
            <td><?= e((string)($b['code'] ?? '')) ?></td>
            <td><?= e((string)($b['title'] ?? '')) ?></td>
            <td><?= e((string)($b['author'] ?? '')) ?></td>
            <td><?= e((string)($b['year'] ?? '')) ?></td>
            <td><?= e((string)($b['category'] ?? '')) ?></td>
            <td><?= e((string)($b['quantity'] ?? '0')) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>
