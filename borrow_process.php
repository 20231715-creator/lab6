<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo 'Không thể truy cập trực tiếp. <a href="borrow_form.php">Quay lại form</a>';
  exit;
}

$memberId = trim((string)($_POST['member_id'] ?? ''));
$bookCode = trim((string)($_POST['book_code'] ?? ''));
$borrowDate = trim((string)($_POST['borrow_date'] ?? ''));
$daysRaw = trim((string)($_POST['days'] ?? ''));

$errors = [];
if ($memberId === '') $errors[] = 'Mã thành viên là bắt buộc.';
if ($bookCode === '') $errors[] = 'Mã sách là bắt buộc.';
if ($borrowDate === '') $errors[] = 'Ngày mượn là bắt buộc.';

$days = filter_var($daysRaw, FILTER_VALIDATE_INT);
if ($days === false || $days < 1 || $days > 30) $errors[] = 'Số ngày mượn phải từ 1 đến 30.';

// 1) Check member tồn tại trong CSV
$membersCsv = __DIR__ . '/../data/members.csv';
$memberExists = false;
if (file_exists($membersCsv) && ($fh = fopen($membersCsv, 'r')) !== false) {
  $header = fgetcsv($fh);
  while (($row = fgetcsv($fh)) !== false) {
    // header: member_id,full_name,...
    if (isset($row[0]) && $row[0] === $memberId) { $memberExists = true; break; }
  }
  fclose($fh);
}
if ($memberId !== '' && !$memberExists) $errors[] = 'Mã thành viên không tồn tại trong members.csv.';

// 2) Check book tồn tại + quantity > 0
$booksPath = __DIR__ . '/../data/books.json';
$books = read_json($booksPath, []);
$bookIndex = -1;
for ($i=0; $i<count($books); $i++) {
  if ((string)($books[$i]['code'] ?? '') === $bookCode) { $bookIndex = $i; break; }
}
if ($bookCode !== '' && $bookIndex === -1) {
  $errors[] = 'Mã sách không tồn tại trong books.json.';
} elseif ($bookIndex !== -1) {
  $q = (int)($books[$bookIndex]['quantity'] ?? 0);
  if ($q <= 0) $errors[] = 'Sách đã hết, không thể mượn.';
}

if ($errors) {
  $_SESSION['borrow_errors'] = $errors;
  $_SESSION['borrow_old'] = [
    'member_id' => $memberId,
    'book_code' => $bookCode,
    'borrow_date' => $borrowDate,
    'days' => $daysRaw,
  ];
  header('Location: borrow_form.php');
  exit;
}

// Tính hạn trả
$dueDate = date('Y-m-d', strtotime($borrowDate . " +{$days} days"));

// Ghi borrows.json
$borrowsPath = __DIR__ . '/../data/borrows.json';
$borrows = read_json($borrowsPath, []);

$borrowId = make_borrow_id();
$record = [
  'borrow_id' => $borrowId,
  'member_id' => $memberId,
  'book_code' => $bookCode,
  'borrow_date' => $borrowDate,
  'due_date' => $dueDate,
  'return_date' => null,
  'status' => 'Đang mượn',
  'created_at' => date('c'),
];
$borrows[] = $record;
write_json($borrowsPath, $borrows);

// Giảm quantity
$books[$bookIndex]['quantity'] = (int)$books[$bookIndex]['quantity'] - 1;
write_json($booksPath, $books);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Tạo phiếu mượn</title>
  <style>
    body{font-family:Arial,sans-serif;max-width:860px;margin:24px auto}
    .box{border:1px solid #ddd;padding:14px;border-radius:8px}
  </style>
</head>
<body>
  <h2>Tạo phiếu mượn thành công</h2>
  <div class="box">
    <p><b>Mã phiếu:</b> <?= e($record['borrow_id']) ?></p>
    <p><b>Mã thành viên:</b> <?= e($record['member_id']) ?></p>
    <p><b>Mã sách:</b> <?= e($record['book_code']) ?></p>
    <p><b>Ngày mượn:</b> <?= e($record['borrow_date']) ?></p>
    <p><b>Hạn trả:</b> <?= e($record['due_date']) ?></p>
    <p><b>Trạng thái:</b> <?= e($record['status']) ?></p>
  </div>

  <p style="margin-top:12px;">
    <a href="borrow_form.php">Mượn tiếp</a> |
    <a href="return_form.php">Trả sách</a> |
    <a href="../bai2/list_books.php">Xem kho</a>
  </p>
</body>
</html>
