<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';
session_start();

$errors = $_SESSION['return_errors'] ?? [];
$old = $_SESSION['return_old'] ?? [
  'borrow_id' => '',
  'return_date' => date('Y-m-d'),
];

unset($_SESSION['return_errors'], $_SESSION['return_old']);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Trả sách</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 860px; margin: 24px auto; }
    label { display:block; margin-top: 10px; }
    input { width: 100%; padding: 8px; margin-top: 4px; }
    .errors { background:#ffecec; border:1px solid #ffb3b3; padding:12px; }
    .btns { margin-top: 14px; display:flex; gap:10px; }
  </style>
</head>
<body>
  <h2>Bài 3 — Trả sách</h2>

  <?php if ($errors): ?>
    <div class="errors">
      <b>Lỗi:</b>
      <ul><?php foreach ($errors as $msg): ?><li><?= e($msg) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <form method="post" action="return_process.php">
    <label>Mã phiếu mượn *</label>
    <input type="text" name="borrow_id" value="<?= e($old['borrow_id']) ?>" placeholder="VD: BR20260101123456123">

    <label>Ngày trả *</label>
    <input type="date" name="return_date" value="<?= e($old['return_date']) ?>">

    <div class="btns">
      <button type="submit">Xác nhận trả</button>
      <a href="borrow_form.php">Quay lại Mượn</a>
    </div>
  </form>
</body>
</html>
