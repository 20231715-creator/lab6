<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo 'Không thể truy cập trực tiếp. <a href="add_book.php">Quay lại form</a>';
  exit;
}

$code = trim((string)($_POST['code'] ?? ''));
$title = trim((string)($_POST['title'] ?? ''));
$author = trim((string)($_POST['author'] ?? ''));
$yearRaw = trim((string)($_POST['year'] ?? ''));
$category = (string)($_POST['category'] ?? 'Khác');
$qtyRaw = trim((string)($_POST['quantity'] ?? ''));

$old = compact('code','title','author','yearRaw','category','qtyRaw');

$errors = [];
if ($code === '') $errors[] = 'Mã sách là bắt buộc.';
if ($title === '') $errors[] = 'Tên sách là bắt buộc.';
if ($author === '') $errors[] = 'Tác giả là bắt buộc.';

$year = filter_var($yearRaw, FILTER_VALIDATE_INT);
if ($year === false) {
  $errors[] = 'Năm xuất bản phải là số nguyên.';
} else {
  if ($year < 1900 || $year > current_year()) $errors[] = 'Năm xuất bản không hợp lệ.';
}

$qty = filter_var($qtyRaw, FILTER_VALIDATE_INT);
if ($qty === false) {
  $errors[] = 'Số lượng phải là số nguyên.';
} else {
  if ($qty < 0) $errors[] = 'Số lượng phải >= 0.';
}

$cats = ['Giáo trình', 'Kỹ năng', 'Văn học', 'Khoa học', 'Khác'];
if (!in_array($category, $cats, true)) $category = 'Khác';

$booksPath = __DIR__ . '/../data/books.json';
$books = read_json($booksPath, []);

// check trùng mã
foreach ($books as $b) {
  if ((string)($b['code'] ?? '') === $code && $code !== '') {
    $errors[] = 'Mã sách đã tồn tại, vui lòng chọn mã khác.';
    break;
  }
}

if ($errors) {
  $_SESSION['book_errors'] = $errors;
  $_SESSION['book_old'] = [
    'code' => $code,
    'title' => $title,
    'author' => $author,
    'year' => $yearRaw,
    'category' => $category,
    'quantity' => $qtyRaw,
  ];
  header('Location: add_book.php');
  exit;
}

$books[] = [
  'code' => $code,
  'title' => $title,
  'author' => $author,
  'year' => $year,
  'category' => $category,
  'quantity' => $qty,
  'created_at' => date('c'),
];

write_json($booksPath, $books);
header('Location: list_books.php');
exit;
