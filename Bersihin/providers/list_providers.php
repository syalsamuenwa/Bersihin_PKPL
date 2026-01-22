<?php
require_once '../helpers.php';
require_once '../config.php';

$user = current_user();
if (!$user || $user['role'] != 'provider') {
    header("Location: ../login.php");
    exit;
}

// Ambil semua usaha milik user ini
$stmt = $pdo->prepare("SELECT * FROM providers WHERE user_id = ?");
$stmt->execute([$user['id']]);
$providers = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <title>My Business</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2>My Business</h2>

<a href="add_provider.php" class="btn btn-primary mb-3">Tambah Usaha</a>

<?php if ($providers): ?>
  <div class="row">
    <?php foreach ($providers as $p): ?>
      <div class="col-md-6 mb-3">
        <div class="card p-3">
          <h5><?=htmlspecialchars($p['business_name'])?></h5>
          <p><?=htmlspecialchars($p['address'])?></p>
          <p>Rp <?=number_format($p['price_per_kg'], 0, ',', '.') ?> /kg • Est <?=intval($p['est_days'])?> hari</p>
          <div class="d-flex justify-content-between">
            <a href="edit_provider.php?id=<?=$p['id']?>" class="btn btn-outline-secondary w-50 me-2">Edit</a>
            <a href="view_provider.php?id=<?=$p['id']?>" class="btn btn-primary w-50">Lihat Publik</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="alert alert-info">Anda belum memiliki usaha laundry.</div>
<?php endif; ?>

</body>
</html>
