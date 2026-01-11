<?php
$base = '/baitap/lab06_12345678';
$items = [
  'Bài 1 — Đăng ký thẻ thư viện' => [
    ['Form đăng ký', "$base/bai1/register_member.php"],
    ['Danh sách thành viên', "$base/bai1/list_members.php"],
  ],
  'Bài 2 — Quản lý sách' => [
    ['Thêm sách', "$base/bai2/add_book.php"],
    ['Danh sách sách', "$base/bai2/list_books.php"],
  ],
  'Bài 3 — Mượn / Trả sách' => [
    ['Form mượn', "$base/bai3/borrow_form.php"],
    ['Form trả', "$base/bai3/return_form.php"],
    ['Danh sách phiếu mượn', "$base/bai3/list_borrows.php"],
  ],
  'Bài 4 — Hóa đơn mini' => [
    ['Tạo hóa đơn', "$base/bai4/invoice_form.php"],
  ],
  'Bài 5 — Search & Lọc' => [
    ['Tìm kiếm sách', "$base/bai5/search.php"],
  ],
];
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>LAB 06 - Quản lý thư viện</title>
<style>
body{
  margin:0;
  font-family:'Segoe UI',sans-serif;
  background:linear-gradient(120deg,#667eea,#764ba2);
  min-height:100vh;
}
.container{
  max-width:1100px;
  margin:auto;
  padding:40px 20px;
}
.header{
  text-align:center;
  color:white;
  margin-bottom:30px;
}
.header h1{font-size:34px;margin:0}
.header p{opacity:.9}

.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:20px;
}
.card{
  background:white;
  border-radius:18px;
  padding:20px;
  box-shadow:0 20px 40px rgba(0,0,0,.15);
  transition:.3s;
}
.card:hover{transform:translateY(-6px)}
.card h2{margin-top:0;color:#4b3c9a}
.card a{
  display:block;
  padding:10px;
  border-radius:10px;
  color:#4b3c9a;
  text-decoration:none;
  font-weight:500;
  margin:6px 0;
}
.card a:hover{
  background:#edeaff;
}
.footer{
  text-align:center;
  color:white;
  margin-top:40px;
  opacity:.8;
}
</style>
</head>
<body>
<div class="container">
  <div class="header">
    <h1>📚 LAB 06 – QUẢN LÝ THƯ VIỆN</h1>
    <p>HTML FORM – GET / POST – VALIDATE – CSV – JSON</p>
  </div>

  <div class="grid">
    <?php foreach($items as $title=>$links): ?>
    <div class="card">
      <h2><?= $title ?></h2>
      <?php foreach($links as $l): ?>
        <a href="<?= $l[1] ?>">▶ <?= $l[0] ?></a>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="footer">
  Phạm Đức Tâm – EAUT • Lab 06
</div>

</div>
</body>
</html>
