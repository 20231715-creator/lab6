<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';
session_start();

$errors = $_SESSION['borrow_errors'] ?? [];
$old = $_SESSION['borrow_old'] ?? [
  'member_id' => '',
  'book_code' => '',
  'borrow_date' => date('Y-m-d'),
  'days' => '7',
];

unset($_SESSION['borrow_errors'], $_SESSION['borrow_old']);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Phiếu mượn sách</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 860px; margin: 24px auto; }
    label { display:block; margin-top: 10px; }
    input { width: 100%; padding: 8px; margin-top: 4px; }
    .errors { background:#ffecec; border:1px solid #ffb3b3; padding:12px; }
    .btns { margin-top: 14px; display:flex; gap:10px; }
  </style>
</head>
<body>
  <h2>Bài 3 — Lập phiếu mượn</h2>

  <?php if ($errors): ?>
    <div class="errors">
      <b>Lỗi:</b>
      <ul>
        <?php foreach ($errors as $msg): ?><li><?= e($msg) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="borrow_process.php">
    <label>Mã thành viên *</label>
    <input type="text" name="member_id" value="<?= e($old['member_id']) ?>" placeholder="VD: MEM20260101123000">

    <label>Mã sách *</label>
    <input type="text" name="book_code" value="<?= e($old['book_code']) ?>" placeholder="VD: ISBN001">

    <label>Ngày mượn *</label>
    <input type="date" name="borrow_date" value="<?= e($old['borrow_date']) ?>">

    <label>Số ngày mượn (1–30) *</label>
    <input type="number" name="days" min="1" max="30" value="<?= e($old['days']) ?>">

    <div class="btns">
      <button type="submit">Tạo phiếu mượn</button>
      <a href="return_form.php">Đi tới Trả sách</a>
      <a href="../bai2/list_books.php">Xem kho sách</a>
    </div>
  </form>
</body>
</html>
