<?php
function page_header(string $title = '') { ?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title><?= $title ?></title>
<style>
body{
  margin:0;
  font-family:'Segoe UI',sans-serif;
  background:linear-gradient(120deg,#667eea,#764ba2);
  min-height:100vh;
}
.container{
  max-width:1000px;
  margin:auto;
  padding:40px 20px;
}
.card{
  background:white;
  border-radius:18px;
  padding:24px;
  box-shadow:0 20px 40px rgba(0,0,0,.15);
}
a.btn{
  display:inline-block;
  background:#6c5ce7;
  color:white;
  padding:10px 18px;
  border-radius:10px;
  text-decoration:none;
  margin-right:8px;
}
a.btn:hover{opacity:.85}
input,select,textarea{
  padding:10px;
  border-radius:8px;
  border:1px solid #ccc;
  width:100%;
  margin:6px 0 14px;
}
button{
  background:#6c5ce7;
  color:white;
  border:none;
  padding:10px 20px;
  border-radius:10px;
}
button:hover{opacity:.85}
</style>
</head>
<body>
<div class="container">
<div class="card">
<a class="btn" href="/baitap/lab06_12345678/index.php">⬅ Về Menu</a>
<?php }

function page_footer() { ?>
</div></div>
</body></html>
<?php } ?>
