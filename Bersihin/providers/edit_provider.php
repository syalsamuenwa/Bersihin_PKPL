<?php
require_once '../helpers.php';
require_login();
$user = current_user();
if($user['role'] !== 'provider'){ header('Location: ../index.php'); exit; }

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM providers WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user['id']]);
$p = $stmt->fetch();
if(!$p){ die('Usaha tidak ditemukan'); }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $business_name = $_POST['business_name'];
    $address = $_POST['address'];
    $price = $_POST['price'];
    $est_days = $_POST['est_days'];
    $contact = $_POST['contact'];
    $promo = $_POST['promo'] ?? '';
    $u = $pdo->prepare("UPDATE providers SET business_name=?, address=?, price_per_kg=?, est_days=?, contact=?, promo_text=? WHERE id=?");
    $u->execute([$business_name,$address,$price,$est_days,$contact,$promo,$id]);
    flash('Usaha diperbarui');
    header('Location: list_providers.php'); exit;
}
?>
<!doctype html><html><head><title>Edit Usaha</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container py-4">
<h3>Edit Usaha</h3>
<form method="post">
  <div class="mb-3"><label>Nama Usaha</label><input class="form-control" name="business_name" value="<?=htmlspecialchars($p['business_name'])?>" required></div>
  <div class="mb-3"><label>Alamat</label><textarea class="form-control" name="address"><?=htmlspecialchars($p['address'])?></textarea></div>
  <div class="mb-3"><label>Harga per kg</label><input class="form-control" name="price" type="number" step="0.01" value="<?=htmlspecialchars($p['price_per_kg'])?>" required></div>
  <div class="mb-3"><label>Estimasi hari</label><input class="form-control" name="est_days" type="number" value="<?=htmlspecialchars($p['est_days'])?>" required></div>
  <div class="mb-3"><label>Kontak</label><input class="form-control" name="contact" value="<?=htmlspecialchars($p['contact'])?>"></div>
  <div class="mb-3"><label>Promo (opsional)</label><input class="form-control" name="promo" value="<?=htmlspecialchars($p['promo_text'])?>"></div>
  <button class="btn btn-success">Simpan</button>
</form>
</body></html>
