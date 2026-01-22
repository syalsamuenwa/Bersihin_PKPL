<?php
require_once '../helpers.php';
require_once '../config.php';

$user = current_user();
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT p.*, u.name as owner_name, u.id as owner_id 
                       FROM providers p 
                       JOIN users u ON p.user_id = u.id 
                       WHERE p.id = ?");
$stmt->execute([$id]);
$provider = $stmt->fetch();

if (!$provider) {
    echo "<p>Data laundry tidak ditemukan.</p>";
    exit;
}

// Cek apakah ini usaha milik sendiri
$isOwner = ($user && $user['role'] == 'provider' && $user['id'] == $provider['owner_id']);
?>
<!doctype html>
<html>
<head>
  <title><?=htmlspecialchars($provider['business_name'])?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<!-- Tombol Kembali -->
<button onclick="history.back()" class="btn btn-outline-secondary mb-3">← Kembali</button>

<h2><?=htmlspecialchars($provider['business_name'])?></h2>
<p><?=htmlspecialchars($provider['address'])?></p>
<p>Rp <?=number_format($provider['price_per_kg'], 0, ',', '.') ?> /kg • Est <?=intval($provider['est_days'])?> hari</p>

<?php if ($user): ?>
  <?php if ($isOwner): ?>
    <div class="alert alert-info mt-3">Ini adalah tampilan publik usaha Anda.</div>
  <?php else: ?>
    <a href="../orders/create_order.php?provider_id=<?=$provider['id']?>" class="btn btn-primary">Pesan Sekarang</a>
  <?php endif; ?>
<?php else: ?>
  <a href="../login.php" class="btn btn-outline-secondary">Login untuk memesan</a>
<?php endif; ?>

</body>
</html>
