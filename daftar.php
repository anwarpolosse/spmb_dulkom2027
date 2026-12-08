<?php
require __DIR__ . '/config.php';
$errors=[]; $success=false; $reg='';
$open=setting($pdo,'registration_open','1')==='1';
$pref=$_GET['jurusan']??'';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 if (!$open) $errors[]='Pendaftaran sedang ditutup.';
 if (!empty($_POST['website'])) $errors[]='Permintaan tidak valid.';
 $fields=['full_name','nisn','nik','gender','birth_place','birth_date','religion','phone','address','origin_school','parent_name','parent_phone','major'];
 foreach($fields as $f) if(trim((string)($_POST[$f]??''))==='') $errors[]='Semua kolom bertanda wajib harus diisi.';
 $name=trim($_POST['full_name']??''); $nisn=trim($_POST['nisn']??''); $nik=trim($_POST['nik']??'');
 if(strlen($nisn)>20 || !preg_match('/^[0-9]+$/',$nisn)) $errors[]='NISN harus berupa angka (maksimal 20 digit).';
 if(!preg_match('/^[0-9]{10,20}$/',$nik)) $errors[]='NIK harus terdiri dari 10–20 angka.';
 if(!in_array($_POST['gender']??'', ['Laki-laki','Perempuan'],true)) $errors[]='Jenis kelamin tidak valid.';
 if(!in_array($_POST['major']??'', ['Teknik Jaringan Komputer dan Telekomunikasi','Teknik Sepeda Motor'],true)) $errors[]='Pilihan jurusan tidak valid.';
 $uploads=[];
 foreach(['photo'=>'photo_path','kk'=>'kk_path','birth_cert'=>'birth_cert_path','diploma'=>'diploma_path'] as $input=>$column) {
   $uploads[$column]=null;
   if(isset($_FILES[$input]) && $_FILES[$input]['error']!==UPLOAD_ERR_NO_FILE) {
     $f=$_FILES[$input];
     if($f['error']!==UPLOAD_ERR_OK || $f['size']>MAX_UPLOAD){$errors[]="File $input maksimal 2 MB.";continue;}
     $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
     $allowed=['image/jpeg'=>'jpg','image/png'=>'png','application/pdf'=>'pdf'];
     if(!isset($allowed[$mime])){$errors[]="Format file $input harus JPG, PNG, atau PDF.";continue;}
     $new=bin2hex(random_bytes(16)).'.'.$allowed[$mime];
     if(move_uploaded_file($f['tmp_name'],UPLOAD_DIR.'/'.$new)) $uploads[$column]='uploads/'.$new;
   }
 }
 if(!$errors) {
   try {
    $reg=make_registration_no($pdo);
    $sql='INSERT INTO applicants (registration_no,full_name,nisn,nik,gender,birth_place,birth_date,religion,phone,email,address,origin_school,parent_name,parent_phone,major,photo_path,kk_path,birth_cert_path,diploma_path) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
    $q=$pdo->prepare($sql);
    $q->execute([$reg,$name,$nisn,$nik,$_POST['gender'],trim($_POST['birth_place']),$_POST['birth_date'],$_POST['religion'],trim($_POST['phone']),trim($_POST['email']??''),trim($_POST['address']),trim($_POST['origin_school']),trim($_POST['parent_name']),trim($_POST['parent_phone']),$_POST['major'],$uploads['photo_path'],$uploads['kk_path'],$uploads['birth_cert_path'],$uploads['diploma_path']]);
    $success=true;
   } catch(Throwable $ex) {$errors[]='Pendaftaran belum berhasil disimpan. Periksa data dan coba kembali.';}
 }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Formulir Pendaftaran • SPMB Digital</title><link rel="stylesheet" href="assets/style.css"></head><body class="form-page"><nav class="nav"><a class="brand" href="index.php"><span class="brand-mark">M</span><span>MA’ARIF NU 2<small>KARANGLEWAS</small></span></a><a class="text-link" href="index.php">← Kembali ke beranda</a></nav>
<main class="form-wrap"><div class="form-heading"><div class="eyebrow">SPMB DIGITAL • <?=e(APP_YEAR)?></div><h1>Let’s start your<br><em>next chapter.</em></h1><p>Isi formulir dengan data yang benar. Kolom bertanda * wajib diisi.</p></div>
<?php if($success): ?><div class="success-panel"><div class="success-icon">✓</div><h2>Pendaftaran berhasil!</h2><p>Catat nomor pendaftaran berikut untuk mengecek status pendaftaran.</p><div class="reg-number"><?=e($reg)?></div><button class="btn" onclick="window.print()">Cetak halaman ↗</button> <a class="btn btn-ghost" href="cek-status.php">Cek Status</a></div>
<?php else: ?>
<?php if($errors): ?><div class="alert alert-error"><b>Periksa kembali:</b><ul><?php foreach(array_unique($errors) as $er):?><li><?=e($er)?></li><?php endforeach;?></ul></div><?php endif;?>
<?php if(!$open):?><div class="alert alert-error">Pendaftaran sedang ditutup oleh administrator.</div><?php endif;?>
<form class="application-form" method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="hp-field"><label>Website</label><input name="website" tabindex="-1" autocomplete="off"></div>
<div class="form-section"><div class="form-section-title"><span>01</span><div><h2>Data calon siswa</h2><p>Tell us about yourself.</p></div></div><div class="fields">
<label>Nama lengkap *<input name="full_name" required maxlength="120" value="<?=e($_POST['full_name']??'')?>"></label>
<label>NISN *<input name="nisn" required inputmode="numeric" maxlength="20" value="<?=e($_POST['nisn']??'')?>"></label>
<label>NIK *<input name="nik" required inputmode="numeric" maxlength="20" value="<?=e($_POST['nik']??'')?>"></label>
<label>Jenis kelamin *<select name="gender" required><option value="">Pilih</option><option>Laki-laki</option><option>Perempuan</option></select></label>
<label>Tempat lahir *<input name="birth_place" required value="<?=e($_POST['birth_place']??'')?>"></label>
<label>Tanggal lahir *<input type="date" name="birth_date" required value="<?=e($_POST['birth_date']??'')?>"></label>
<label>Agama *<select name="religion" required><option value="">Pilih</option><?php foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu','Lainnya'] as $v):?><option><?=e($v)?></option><?php endforeach;?></select></label>
<label>Nomor WhatsApp siswa *<input name="phone" required inputmode="tel" value="<?=e($_POST['phone']??'')?>"></label>
<label class="full">Email (opsional)<input type="email" name="email" value="<?=e($_POST['email']??'')?>"></label>
<label class="full">Alamat lengkap *<textarea name="address" rows="3" required><?=e($_POST['address']??'')?></textarea></label>
</div></div>
<div class="form-section"><div class="form-section-title"><span>02</span><div><h2>Data pendidikan & keluarga</h2><p>Your support system.</p></div></div><div class="fields">
<label>Asal SMP/MTs *<input name="origin_school" required value="<?=e($_POST['origin_school']??'')?>"></label>
<label>Nama orang tua/wali *<input name="parent_name" required value="<?=e($_POST['parent_name']??'')?>"></label>
<label>Nomor WhatsApp orang tua *<input name="parent_phone" required inputmode="tel" value="<?=e($_POST['parent_phone']??'')?>"></label>
<label>Pilihan program keahlian *<select name="major" required><option value="">Pilih jurusan</option><option value="Teknik Jaringan Komputer dan Telekomunikasi" <?=($pref==='tkj'?'selected':'')?>>Teknik Jaringan Komputer dan Telekomunikasi</option><option value="Teknik Sepeda Motor" <?=($pref==='tsm'?'selected':'')?>>Teknik Sepeda Motor</option></select></label>
</div></div>
<div class="form-section"><div class="form-section-title"><span>03</span><div><h2>Upload dokumen</h2><p>JPG, PNG, atau PDF • Maksimal 2 MB per file.</p></div></div><div class="fields">
<label>Pas foto (opsional)<input type="file" name="photo" accept=".jpg,.jpeg,.png,.pdf"></label>
<label>Kartu Keluarga (opsional)<input type="file" name="kk" accept=".jpg,.jpeg,.png,.pdf"></label>
<label>Akta kelahiran (opsional)<input type="file" name="birth_cert" accept=".jpg,.jpeg,.png,.pdf"></label>
<label>Ijazah / SKL (opsional)<input type="file" name="diploma" accept=".jpg,.jpeg,.png,.pdf"></label>
</div><p class="privacy-note">Data digunakan untuk keperluan proses SPMB sekolah dan hanya dapat diakses oleh petugas berwenang. Dokumen dapat dilengkapi sesuai arahan panitia.</p></div>
<label class="consent"><input type="checkbox" required> Saya menyatakan data yang diisi benar dan menyetujui pemrosesan data untuk keperluan pendaftaran.</label>
<button class="btn submit-btn" type="submit" <?=!$open?'disabled':''?>>Kirim Pendaftaran <span>↗</span></button></form><?php endif;?></main><script src="assets/app.js"></script></body></html>
