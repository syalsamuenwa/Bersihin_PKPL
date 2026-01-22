<?php
require_once 'helpers.php';
require_once 'config.php';

$q = $_GET['q'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$est_days = $_GET['est_days'] ?? '';

$sql = "SELECT p.*, u.name as owner 
        FROM providers p 
        JOIN users u ON p.user_id = u.id 
        WHERE 1=1";
$params = [];

// Filter nama/lokasi
if (!empty($q)) {
    $sql .= " AND (p.business_name LIKE ? OR p.address LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}

// Filter harga maksimum
if (!empty($max_price) && is_numeric($max_price)) {
    $sql .= " AND p.price_per_kg <= ?";
    $params[] = $max_price;
}

// Filter estimasi hari (harus tepat sama)
if (!empty($est_days) && is_numeric($est_days) && $est_days > 0) {
    $sql .= " AND p.est_days = ?";
    $params[] = $est_days;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$providers = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <title>Hasil Pencarian - Bersih.in</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<!-- Tombol kembali ke halaman utama -->
<a href="index.php" class="btn btn-outline-secondary mb-3">← Kembali</a>

<h2>Hasil Pencarian</h2>

<?php if ($providers): ?>
  <div class="row">
    <?php foreach ($providers as $p): ?>
      <div class="col-md-4">
        <div class="card mb-3 p-3">
          <h5><?=htmlspecialchars($p['business_name'])?></h5>
          <p><?=htmlspecialchars($p['address'])?></p>
          <p>Rp <?=number_format($p['price_per_kg'],0,',','.')?> /kg • Est <?=intval($p['est_days'])?> hari</p>
          <a href="providers/view_provider.php?id=<?=$p['id']?>" class="btn btn-sm btn-primary">Lihat</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="alert alert-warning">Tidak ada laundry yang sesuai dengan pencarian.</div>
<?php endif; ?>

</body>
</html>
