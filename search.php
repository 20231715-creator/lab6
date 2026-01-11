<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';

$booksPath = __DIR__ . '/../data/books.json';
$books = read_json($booksPath, []);

$kw = '';
$category = 'all';
$yearFrom = '';
$yearTo = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $kw = trim((string)($_GET['kw'] ?? ''));
  $category = (string)($_GET['category'] ?? 'all');
  $yearFrom = trim((string)($_GET['year_from'] ?? ''));
  $yearTo = trim((string)($_GET['year_to'] ?? ''));
}

$cats = ['all', 'Giáo trình', 'Kỹ năng', 'Văn học', 'Khoa học', 'Khác'];

$yf = ($yearFrom === '') ? null : filter_var($yearFrom, FILTER_VALIDATE_INT);
$yt = ($yearTo === '') ? null : filter_var($yearTo, FILTER_VALIDATE_INT);

$results = array_filter($books, function(array $b) use ($kw, $category, $yf, $yt): bool {
  $code = (string)($b['code'] ?? '');
  $title = (string)($b['title'] ?? '');
  $author = (string)($b['author'] ?? '');
  $cat = (string)($b['category'] ?? '');
  $year = (int)($b['year'] ?? 0);

  if ($kw !== '') {
    $hay = mb_strtolower($code.' '.$title.' '.$author);
    if (mb_strpos($hay, mb_strtolower($kw)) === false) return false;
  }

  if ($category !== 'all' && $cat !== $category) return false;

  if ($yf !== null && $year < $yf) return false;
  if ($yt !== null && $year > $yt) return false;

  return true;
});
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Bài 5 - Search (GET)</title>
  <style>
    body{font-family:Arial,sans-serif;max-width:980px;margin:24px auto}
    input,select{padding:8px;width:100%}
    .row{display:flex;gap:12px}
    .col{flex:1}
    table{width:100%;border-collapse:collapse;margin-top:12px}
    th,td{border:1px solid #ddd;padding:10px}
    th{background:#f5f5f5}
  </style>
</head>
<body>
  <h2>Bài 5 — Tìm kiếm & lọc sách (GET)</h2>
  <form method="get" action="search.php">
    <div class="row">
      <div class="col">
        <label>Từ khóa (kw)</label>
        <input name="kw" value="<?= e($kw) ?>" placeholder="Nhập mã/tên/tác giả...">
      </div>
      <div class="col">
        <label>Thể loại</label>
        <select name="category">
          <?php foreach ($cats as $c): ?>
            <option value="<?= e($c) ?>" <?= $category === $c ? 'selected' : '' ?>>
              <?= e($c === 'all' ? 'Tất cả' : $c) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col">
        <label>Năm từ</label>
        <input type="number" name="year_from" value="<?= e($yearFrom) ?>">
      </div>
      <div class="col">
        <label>Năm đến</label>
        <input type="number" name="year_to" value="<?= e($yearTo) ?>">
      </div>
    </div>

    <p style="margin-top:12px;">
      <button type="submit">Search</button>
      <a href="../bai2/list_books.php">Danh sách sách</a>
    </p>
  </form>

  <p><b>URL có thể bookmark:</b> <code>?kw=...&category=...&year_from=...&year_to=...</code></p>

  <?php if (!$results): ?>
    <p>Không có kết quả phù hợp.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr><th>Mã</th><th>Tên</th><th>Tác giả</th><th>Năm</th><th>Thể loại</th><th>Số lượng</th></tr>
      </thead>
      <tbody>
        <?php foreach ($results as $b): ?>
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
