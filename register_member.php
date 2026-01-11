<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';

$errors = [];
$old = [
  'full_name' => '',
  'email' => '',
  'phone' => '',
  'dob' => '',
  'gender' => 'Nam',
  'address' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $old['full_name'] = trim((string)($_POST['full_name'] ?? ''));
  $old['email']     = trim((string)($_POST['email'] ?? ''));
  $old['phone']     = trim((string)($_POST['phone'] ?? ''));
  $old['dob']       = trim((string)($_POST['dob'] ?? ''));
  $old['gender']    = (string)($_POST['gender'] ?? 'Nam');
  $old['address']   = trim((string)($_POST['address'] ?? ''));

  if ($old['full_name'] === '') $errors['full_name'] = 'Họ tên là bắt buộc.';
  if ($old['email'] === '') $errors['email'] = 'Email là bắt buộc.';
  if ($old['phone'] === '') $errors['phone'] = 'Số điện thoại là bắt buộc.';
  if ($old['dob'] === '') $errors['dob'] = 'Ngày sinh là bắt buộc.';

  if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Email không đúng định dạng.';
  }
  if ($old['phone'] !== '' && !validate_phone($old['phone'])) {
    $errors['phone'] = 'SĐT chỉ gồm số và dài 9–11 ký tự.';
  }

  $allowedGender = ['Nam', 'Nữ', 'Khác'];
  if (!in_array($old['gender'], $allowedGender, true)) {
    $old['gender'] = 'Nam';
  }

  // Nếu hợp lệ -> chuyển sang trang result bằng POST (PRG có thể làm sau)
  if (!$errors) {
    // Đẩy dữ liệu qua session hoặc POST trực tiếp sang result
    session_start();
    $_SESSION['member_post'] = $old;
    header('Location: member_result.php');
    exit;
  }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Bài 1 - Đăng ký thẻ thư viện</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 860px; margin: 24px auto; }
    label { display:block; margin-top: 10px; }
    input, textarea, select { width: 100%; padding: 8px; margin-top: 4px; }
    .row { display:flex; gap: 12px; }
    .col { flex:1; }
    .errors { background:#ffecec; border:1px solid #ffb3b3; padding:12px; }
    .field-error { color:#b00020; font-size: 13px; }
    .btns { margin-top: 14px; display:flex; gap: 10px; }
  </style>
</head>
<body>
  <h2>Bài 1 — Đăng ký thẻ thư viện</h2>

  <?php if ($errors): ?>
    <div class="errors">
      <b>Vui lòng sửa các lỗi sau:</b>
      <ul>
        <?php foreach ($errors as $msg): ?>
          <li><?= e($msg) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="register_member.php" autocomplete="off">
    <label>Họ tên *</label>
    <input type="text" name="full_name" value="<?= e($old['full_name']) ?>">
    <?php if (isset($errors['full_name'])): ?><div class="field-error"><?= e($errors['full_name']) ?></div><?php endif; ?>

    <div class="row">
      <div class="col">
        <label>Email *</label>
        <input type="email" name="email" value="<?= e($old['email']) ?>">
        <?php if (isset($errors['email'])): ?><div class="field-error"><?= e($errors['email']) ?></div><?php endif; ?>
      </div>
      <div class="col">
        <label>Số điện thoại *</label>
        <input type="text" name="phone" value="<?= e($old['phone']) ?>">
        <?php if (isset($errors['phone'])): ?><div class="field-error"><?= e($errors['phone']) ?></div><?php endif; ?>
      </div>
    </div>

    <div class="row">
      <div class="col">
        <label>Ngày sinh *</label>
        <input type="date" name="dob" value="<?= e($old['dob']) ?>">
        <?php if (isset($errors['dob'])): ?><div class="field-error"><?= e($errors['dob']) ?></div><?php endif; ?>
      </div>
      <div class="col">
        <label>Giới tính</label>
        <div style="margin-top:6px;">
          <?php foreach (['Nam','Nữ','Khác'] as $g): ?>
            <label style="display:inline-block; margin-right:12px;">
              <input type="radio" name="gender" value="<?= e($g) ?>" <?= $old['gender']===$g?'checked':'' ?>>
              <?= e($g) ?>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <label>Địa chỉ</label>
    <textarea name="address" rows="3"><?= e($old['address']) ?></textarea>

    <div class="btns">
      <button type="submit">Đăng ký</button>
      <button type="reset">Reset</button>
    </div>
  </form>
</body>
</html>

