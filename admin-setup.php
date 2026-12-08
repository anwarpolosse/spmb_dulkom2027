<?php
require __DIR__ . '/config.php';
$count=(int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if($count>0){http_response_code(403);exit('Admin sudah dibuat. Hapus file admin-setup.php dari server.');}
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$u=trim($_POST['username']??'');$p=$_POST['password']??'';if(strlen($u)<4||strlen($p)<12){$msg='Username minimal 4 karakter dan password minimal 12 karakter.';}else{$q=$pdo->prepare('INSERT INTO admins(username,password_hash) VALUES(?,?)');$q->execute([$u,password_hash($p,PASSWORD_DEFAULT)]);$msg='Admin berhasil dibuat. Hapus file admin-setup.php dari server, lalu login.';}}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Setup Admin</title><link rel="stylesheet" href="assets/style.css"></head><body class="login-page"><div class="login-card"><div class="eyebrow">ONE-TIME SETUP</div><h1>Buat akun<br><em>admin.</em></h1><?php if($msg):?><div class="alert"><?=e($msg)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Username<input name="username" required minlength="4"></label><label>Password (min. 12 karakter)<input type="password" name="password" required minlength="12"></label><button class="btn">Buat Admin ↗</button></form></div></body></html>
