<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo 'Không thể truy cập trực tiếp. <a href="return_form.php">Quay lại form</a>';
  exit;
}

$borrowId = trim((string)($_POST['borrow_id'] ?? ''));
$returnDate = trim((string)($_POST['return_date'] ?? ''));

$errors = [];
if ($borrowId === '') $errors[] = 'Mã phiếu là bắt buộc.';
if ($returnDate === '') $errors[] = 'Ngày trả là bắt buộc.';

$borrowsPath = __DIR__ . '/../data/borrows.json';
$borrows = read_json($borrowsPath, []);

$idx = -1;
for ($i=0; $i<count($borrows); $i++) {
  if ((string)($borrows[$i]['borrow_id'] ?? '') === $borrowId) { $idx = $i; break; }
}

if ($borrowId !== '' && $idx === -1) $errors[] = 'Không tìm thấy phiếu mượn.';
if ($idx !== -1 && (string)($borrows[$idx]['status'] ?? '') !== 'Đang mượn') {
  $errors[] = 'Phiếu không ở trạng thái Đang mượn.';
}

if ($errors) {
  $_SESSION['return_errors'] = $errors;
  $_SESSION['return_old'] = ['borrow_id' => $borrowId, 'return_date' => $returnDate];
  header('Location: return_form.php');
  exit;
}

// cập nhật phiếu
$borrows[$idx]['status'] = 'Đã trả';
$borrows[$idx]['return_date'] = $returnDate;
$borrows[$idx]['updated_at'] = date('c');
write_json($borrowsPath, $borrows);

// tăng tồn kho
$bookCode = (string)($borrows[$idx]['book_code'] ?? '');
$booksPath = __DIR__ . '/../data/books.json';
$books = read_json($booksPath, []);
for ($j=0; $j<count($books); $j++) {
  if ((string)($books[$j]['code'] ?? '') === $bookCode) {
    $books[$j]['quantity'] = (int)($books[$j]['quantity'] ?? 0) + 1;
    break;
  }
}
write_json($booksPath, $books);

$record = $borrows[$idx];
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Trả sách thành công</title>
  <style>
    body{font-family:Arial,sans-serif;max-width:860px;margin:24px auto}
    .box{border:1px solid #ddd;padding:14px;border-radius:8px}
  </style>
</head>
<body>
  <h2>Trả sách thành công</h2>
  <div class="box">
    <p><b>Mã phiếu:</b> <?= e($record['borrow_id']) ?></p>
    <p><b>Mã TV:</b> <?= e($record['member_id']) ?></p>
    <p><b>Mã sách:</b> <?= e($record['book_code']) ?></p>
    <p><b>Ngày mượn:</b> <?= e($record['borrow_date']) ?></p>
    <p><b>Hạn trả:</b> <?= e($record['due_date']) ?></p>
    <p><b>Ngày trả:</b> <?= e((string)$record['return_date']) ?></p>
    <p><b>Trạng thái:</b> <?= e($record['status']) ?></p>
  </div>

  <p style="margin-top:12px;">
    <a href="return_form.php">Trả phiếu khác</a> |
    <a href="../bai2/list_books.php">Xem kho</a>
  </p>
</body>
</html>
