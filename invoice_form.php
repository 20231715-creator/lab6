<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';
session_start();

$errors = $_SESSION['inv_errors'] ?? [];
$old = $_SESSION['inv_old'] ?? [
  'customer_name' => '',
  'customer_email' => '',
  'customer_phone' => '',
  'items' => [
    ['name'=>'','qty'=>'','price'=>''],
    ['name'=>'','qty'=>'','price'=>''],
    ['name'=>'','qty'=>'','price'=>''],
  ],
  'discount' => '0',
  'vat' => '0',
  'payment' => 'Tiền mặt',
];

unset($_SESSION['inv_errors'], $_SESSION['inv_old']);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Bài 4 - Hóa đơn</title>
  <style>
    body{font-family:Arial,sans-serif;max-width:980px;margin:24px auto}
    input{padding:8px;width:100%}
    table{width:100%;border-collapse:collapse;margin-top:10px}
    th,td{border:1px solid #ddd;padding:10px}
    th{background:#f5f5f5}
    .errors{background:#ffecec;border:1px solid #ffb3b3;padding:12px}
    .row{display:flex;gap:12px}
    .col{flex:1}
  </style>
</head>
<body>
  <h2>Bài 4 — Tạo hóa đơn bán hàng</h2>

  <?php if ($errors): ?>
    <div class="errors">
      <b>Lỗi:</b>
      <ul><?php foreach ($errors as $msg): ?><li><?= e($msg) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <form method="post" action="invoice_process.php">
    <h3>Thông tin khách</h3>
    <div class="row">
      <div class="col">
        <label>Họ tên</label>
        <input name="customer_name" value="<?= e($old['customer_name']) ?>">
      </div>
      <div class="col">
        <label>Email (tùy chọn)</label>
        <input type="email" name="customer_email" value="<?= e($old['customer_email']) ?>">
      </div>
      <div class="col">
        <label>SĐT *</label>
        <input name="customer_phone" value="<?= e($old['customer_phone']) ?>">
      </div>
    </div>

    <h3>Danh sách hàng hóa (3 dòng)</h3>
    <table>
      <thead>
        <tr><th>Mặt hàng</th><th>SL</th><th>Đơn giá</th></tr>
      </thead>
      <tbody>
        <?php for ($i=0; $i<3; $i++): ?>
          <tr>
            <td><input name="items[<?= $i ?>][name]" value="<?= e((string)$old['items'][$i]['name']) ?>"></td>
            <td><input type="number" min="0" name="items[<?= $i ?>][qty]" value="<?= e((string)$old['items'][$i]['qty']) ?>"></td>
            <td><input type="number" min="0" name="items[<?= $i ?>][price]" value="<?= e((string)$old['items'][$i]['price']) ?>"></td>
          </tr>
        <?php endfor; ?>
      </tbody>
    </table>

    <div class="row" style="margin-top:12px;">
      <div class="col">
        <label>Giảm giá (%) 0–30</label>
        <input type="number" min="0" max="30" name="discount" value="<?= e($old['discount']) ?>">
      </div>
      <div class="col">
        <label>VAT (%) 0–15</label>
        <input type="number" min="0" max="15" name="vat" value="<?= e($old['vat']) ?>">
      </div>
      <div class="col">
        <label>Thanh toán</label><br>
        <?php foreach (['Tiền mặt','Chuyển khoản'] as $p): ?>
          <label style="margin-right:12px;">
            <input type="radio" name="payment" value="<?= e($p) ?>" <?= ($old['payment']===$p)?'checked':'' ?>>
            <?= e($p) ?>
          </label>
        <?php endforeach; ?>
      </div>
    </div>

    <p style="margin-top:14px;">
      <button type="submit">Tạo hóa đơn</button>
    </p>
  </form>
</body>
</html>
