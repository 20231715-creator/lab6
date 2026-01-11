<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo 'Không thể truy cập trực tiếp. <a href="invoice_form.php">Quay lại form</a>';
  exit;
}

$name  = trim((string)($_POST['customer_name'] ?? ''));
$email = trim((string)($_POST['customer_email'] ?? ''));
$phone = trim((string)($_POST['customer_phone'] ?? ''));
$items = $_POST['items'] ?? [];
$discountRaw = trim((string)($_POST['discount'] ?? '0'));
$vatRaw = trim((string)($_POST['vat'] ?? '0'));
$payment = (string)($_POST['payment'] ?? 'Tiền mặt');

$errors = [];
if ($phone === '') $errors[] = 'SĐT khách hàng là bắt buộc.';
if ($phone !== '' && !validate_phone($phone)) $errors[] = 'SĐT không hợp lệ (9–11 số).';

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không đúng định dạng.';

$discount = filter_var($discountRaw, FILTER_VALIDATE_FLOAT);
$vat = filter_var($vatRaw, FILTER_VALIDATE_FLOAT);
if ($discount === false || $discount < 0 || $discount > 30) $errors[] = 'Giảm giá phải trong 0–30%.';
if ($vat === false || $vat < 0 || $vat > 15) $errors[] = 'VAT phải trong 0–15%.';

$paymentAllowed = ['Tiền mặt','Chuyển khoản'];
if (!in_array($payment, $paymentAllowed, true)) $payment = 'Tiền mặt';

// Parse items
$validLines = [];
$subtotal = 0.0;

for ($i=0; $i<3; $i++) {
  $line = $items[$i] ?? [];
  $itemName = trim((string)($line['name'] ?? ''));
  $qty = filter_var($line['qty'] ?? null, FILTER_VALIDATE_FLOAT);
  $price = filter_var($line['price'] ?? null, FILTER_VALIDATE_FLOAT);

  // dòng hợp lệ nếu name không rỗng và qty>0 và price>0
  if ($itemName !== '' || ($qty !== false && $qty > 0) || ($price !== false && $price > 0)) {
    if ($itemName === '') $errors[] = "Dòng ".($i+1).": tên hàng không được rỗng.";
    if ($qty === false || $qty <= 0) $errors[] = "Dòng ".($i+1).": số lượng phải > 0.";
    if ($price === false || $price <= 0) $errors[] = "Dòng ".($i+1).": đơn giá phải > 0.";

    if ($itemName !== '' && $qty !== false && $qty > 0 && $price !== false && $price > 0) {
      $lineTotal = $qty * $price;
      $subtotal += $lineTotal;
      $validLines[] = [
        'name' => $itemName,
        'qty' => $qty,
        'price' => $price,
        'total' => $lineTotal,
      ];
    }
  }
}

if (count($validLines) < 1) $errors[] = 'Cần ít nhất 1 dòng hàng hóa hợp lệ.';

if ($errors) {
  $_SESSION['inv_errors'] = $errors;
  $_SESSION['inv_old'] = [
    'customer_name' => $name,
    'customer_email' => $email,
    'customer_phone' => $phone,
    'items' => [
      ['name'=> (string)($items[0]['name'] ?? ''), 'qty'=> (string)($items[0]['qty'] ?? ''), 'price'=> (string)($items[0]['price'] ?? '')],
      ['name'=> (string)($items[1]['name'] ?? ''), 'qty'=> (string)($items[1]['qty'] ?? ''), 'price'=> (string)($items[1]['price'] ?? '')],
      ['name'=> (string)($items[2]['name'] ?? ''), 'qty'=> (string)($items[2]['qty'] ?? ''), 'price'=> (string)($items[2]['price'] ?? '')],
    ],
    'discount' => (string)$discountRaw,
    'vat' => (string)$vatRaw,
    'payment' => $payment,
  ];
  header('Location: invoice_form.php');
  exit;
}

$discountAmount = $subtotal * ($discount / 100.0);
$afterDiscount = $subtotal - $discountAmount;
$vatAmount = $afterDiscount * ($vat / 100.0);
$grandTotal = $afterDiscount + $vatAmount;

$invoice = [
  'invoice_id' => 'INV' . date('YmdHis'),
  'customer' => [
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
  ],
  'items' => $validLines,
  'discount_percent' => $discount,
  'vat_percent' => $vat,
  'subtotal' => $subtotal,
  'discount_amount' => $discountAmount,
  'vat_amount' => $vatAmount,
  'grand_total' => $grandTotal,
  'payment' => $payment,
  'created_at' => date('c'),
];

$dir = __DIR__ . '/../data/invoices';
ensure_dir($dir);
$path = $dir . '/invoice_' . time() . '.json';
write_json($path, $invoice);

function vnd(float $n): string {
  return number_format($n, 0, ',', '.') . ' ₫';
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Hóa đơn</title>
  <style>
    body{font-family:Arial,sans-serif;max-width:980px;margin:24px auto}
    table{width:100%;border-collapse:collapse}
    th,td{border:1px solid #ddd;padding:10px}
    th{background:#f5f5f5}
    .sum{max-width:420px;margin-left:auto;margin-top:12px}
  </style>
</head>
<body>
  <h2>Hóa đơn bán hàng</h2>
  <p><b>Mã hóa đơn:</b> <?= e($invoice['invoice_id']) ?></p>
  <p><b>Khách:</b> <?= e($invoice['customer']['name']) ?> — <b>SĐT:</b> <?= e($invoice['customer']['phone']) ?></p>

  <table>
    <thead>
      <tr><th>Mặt hàng</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th></tr>
    </thead>
    <tbody>
      <?php foreach ($invoice['items'] as $it): ?>
        <tr>
          <td><?= e($it['name']) ?></td>
          <td><?= e((string)$it['qty']) ?></td>
          <td><?= e(vnd((float)$it['price'])) ?></td>
          <td><?= e(vnd((float)$it['total'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <table class="sum">
    <tr><th>Tạm tính</th><td><?= e(vnd($subtotal)) ?></td></tr>
    <tr><th>Giảm giá (<?= e((string)$discount) ?>%)</th><td>- <?= e(vnd($discountAmount)) ?></td></tr>
    <tr><th>VAT (<?= e((string)$vat) ?>%)</th><td>+ <?= e(vnd($vatAmount)) ?></td></tr>
    <tr><th>Tổng thanh toán</th><td><b><?= e(vnd($grandTotal)) ?></b></td></tr>
    <tr><th>Thanh toán</th><td><?= e($payment) ?></td></tr>
  </table>

  <p style="margin-top:12px;">
    Đã lưu file: <code><?= e(basename($path)) ?></code> trong <code>data/invoices/</code><br>
    <a href="invoice_form.php">Tạo hóa đơn mới</a>
  </p>
</body>
</html>
