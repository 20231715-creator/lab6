<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';

session_start();
$data = $_SESSION['member_post'] ?? null;

if (!$data || !is_array($data)) {
  // Không cho truy cập trực tiếp
  ?>
  <!doctype html>
  <meta charset="utf-8">
  <p>Bạn không thể truy cập trực tiếp trang này khi chưa submit form.</p>
  <p><a href="register_member.php">Quay lại form đăng ký</a></p>
  <?php
  exit;
}

// Lưu CSV: members.csv (mỗi dòng 1 thành viên)
// Có thể tạo mã thành viên (MEM + timestamp)
$memberId = 'MEM' . date('YmdHis');

$csvPath = __DIR__ . '/../data/members.csv';
ensure_dir(dirname($csvPath));

$fp = fopen($csvPath, 'a');
if ($fp !== false) {
  // header nếu file rỗng
  if (filesize($csvPath) === 0) {
    fputcsv($fp, ['member_id', 'full_name', 'email', 'phone', 'dob', 'gender', 'address', 'created_at']);
  }
  fputcsv($fp, [
    $memberId,
    $data['full_name'],
    $data['email'],
    $data['phone'],
    $data['dob'],
    $data['gender'],
    $data['address'],
    date('c'),
  ]);
  fclose($fp);
}

// Xóa session để tránh F5 ghi trùng
unset($_SESSION['member_post']);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Kết quả đăng ký</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 860px; margin: 24px auto; }
    table { border-collapse: collapse; width: 100%; }
    td, th { border:1px solid #ddd; padding:10px; }
    th { background:#f5f5f5; text-align:left; width: 220px; }
  </style>
</head>
<body>
  <h2>Đăng ký thành công</h2>
  <p><b>Mã thành viên:</b> <?= e($memberId) ?></p>

  <table>
    <tr><th>Họ tên</th><td><?= e($data['full_name']) ?></td></tr>
    <tr><th>Email</th><td><?= e($data['email']) ?></td></tr>
    <tr><th>Số điện thoại</th><td><?= e($data['phone']) ?></td></tr>
    <tr><th>Ngày sinh</th><td><?= e($data['dob']) ?></td></tr>
    <tr><th>Giới tính</th><td><?= e($data['gender']) ?></td></tr>
    <tr><th>Địa chỉ</th><td><?= e($data['address']) ?></td></tr>
  </table>

  <p style="margin-top:12px;">
    <a href="register_member.php">Đăng ký người khác</a>
  </p>
</body>
</html>
