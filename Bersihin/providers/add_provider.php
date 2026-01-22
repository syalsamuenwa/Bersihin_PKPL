<?php
require_once '../helpers.php';
require_login();
$user = current_user();
if($user['role'] != 'provider'){
    flash('Hanya penyedia jasa yang dapat mendaftarkan usaha');
    header('Location: ../index.php'); exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $business_name = $_POST['business_name'];
    $address = $_POST['address'];
    $price = $_POST['price'];
    $est_days = $_POST['est_days'];
    $contact = $_POST['contact'];
    $promo = $_POST['promo'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO providers (user_id,business_name,address,price_per_kg,est_days,contact,promo_text) VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([$user['id'],$business_name,$address,$price,$est_days,$contact,$promo]);

    flash('Usaha berhasil didaftarkan. Menunggu verifikasi admin.');
    header('Location: ../index.php'); exit;
}
?>
<!doctype html><html><head><title>Tambah Usaha</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container py-4">
<h3>Tambah Usaha Laundry</h3>
<form method="post">
  <div class="mb-3"><label>Nama Usaha</label><input class="form-control" name="business_name" required></div>
  <div class="mb-3"><label>Alamat</label><textarea class="form-control" name="address"></textarea></div>
  <div class="mb-3"><label>Harga per kg</label><input class="form-control" name="price" type="number" step="0.01" required></div>
  <div class="mb-3"><label>Estimasi hari</label><input class="form-control" name="est_days" type="number" required></div>
  <div class="mb-3"><label>Kontak</label><input class="form-control" name="contact"></div>
  <div class="mb-3"><label>Promo (opsional)</label><input class="form-control" name="promo"></div>
  <button class="btn btn-success">Simpan</button>
</form>
</body></html>
