<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';
session_start();

$errors = $_SESSION['book_errors'] ?? [];
$old = $_SESSION['book_old'] ?? [
  'code' => '',
  'title' => '',
  'author' => '',
  'year' => '',
  'category' => 'Giáo trình',
  'quantity' => '0',
];

unset($_SESSION['book_errors'], $_SESSION['book_old']);

$cats = ['Giáo trình', 'Kỹ năng', 'Văn học', 'Khoa học', 'Khác'];
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Bài 2 - Thêm sách</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 860px; margin: 24px auto; }
    label { display:block; margin-top: 10px; }
    input, select { width: 100%; padding: 8px; margin-top: 4px; }
    .errors { background:#fff5e6; border:1px solid #ffd699; padding:12px; }
    .field-error { color:#b00020; font-size: 13px; }
    .btns { margin-top: 14px; display:flex; gap:10px; }
  </style>
</head>
<body>
  <h2>Bài 2 — Thêm sách vào kho</h2>

  <?php if ($errors): ?>
    <div class="errors">
      <b>Có lỗi:</b>
      <ul>
        <?php foreach ($errors as $msg): ?>
          <li><?= e($msg) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="add_book_process.php">
    <label>Mã sách *</label>
    <input type="text" name="code" value="<?= e((string)$old['code']) ?>">

    <label>Tên sách *</label>
    <input type="text" name="title" value="<?= e((string)$old['title']) ?>">

    <label>Tác giả *</label>
    <input type="text" name="author" value="<?= e((string)$old['author']) ?>">

    <label>Năm xuất bản * (1900–<?= current_year() ?>)</label>
    <input type="number" name="year" value="<?= e((string)$old['year']) ?>">

    <label>Thể loại</label>
    <select name="category">
      <?php foreach ($cats as $c): ?>
        <option value="<?= e($c) ?>" <?= ($old['category'] ?? '') === $c ? 'selected' : '' ?>>
          <?= e($c) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Số lượng * (>= 0)</label>
    <input type="number" name="quantity" value="<?= e((string)$old['quantity']) ?>" min="0">

    <div class="btns">
      <button type="submit">Lưu sách</button>
      <a href="list_books.php">Xem danh sách sách</a>
    </div>
  </form>
</body>
</html>
