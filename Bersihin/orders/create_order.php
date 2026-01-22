<?php
require_once '../helpers.php';
require_once '../config.php';

$user = current_user();
if (!$user) {
    header("Location: ../login.php");
    exit;
}

$provider_id = $_GET['provider_id'] ?? 0;

// Ambil data provider
$stmt = $pdo->prepare("SELECT p.*, u.name as owner_name, u.id as owner_id 
                       FROM providers p 
                       JOIN users u ON p.user_id = u.id 
                       WHERE p.id = ?");
$stmt->execute([$provider_id]);
$provider = $stmt->fetch();

// Jika provider tidak ditemukan
if (!$provider) {
    echo "Provider tidak ditemukan";
    exit;
}

// Cegah penyedia memesan usahanya sendiri
if ($user['role'] == 'provider' && $user['id'] == $provider['owner_id']) {
    header("Location: ../providers/list_providers.php");
    exit;
}

// Tangani proses pemesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $weight = $_POST['weight_kg'] ?? 0;
    $address = $_POST['address_pickup'] ?? '';
    $payment = $_POST['payment_method'] ?? 'e-wallet';
    $total = $weight * $provider['price_per_kg'];

    $stmt = $pdo->prepare("INSERT INTO orders (customer_id, provider_id, weight_kg, price_total, address_pickup, payment_method)
                           VALUES (?,?,?,?,?,?)");
    $stmt->execute([$user['id'], $provider['id'], $weight, $total, $address, $payment]);

    header("Location: my_orders.php");
    exit;
}
?>

<!doctype html>
<html>
<head>
  <title>Pemesanan - <?=htmlspecialchars($provider['business_name'])?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2>Pesan di <?=htmlspecialchars($provider['business_name'])?></h2>
<p><?=htmlspecialchars($provider['address'])?></p>
<p>Harga: Rp <?=number_format($provider['price_per_kg'], 0, ',', '.') ?> /kg</p>

<form method="post" class="mt-3">
  <div class="mb-2">
    <label>Berat Cucian (kg)</label>
    <input type="number" step="0.1" min="1" name="weight_kg" class="form-control" required>
  </div>
  <div class="mb-2">
    <label>Alamat Penjemputan</label>
    <textarea name="address_pickup" class="form-control" required></textarea>
  </div>
  <div class="mb-3">
    <label>Metode Pembayaran</label>
    <select name="payment_method" class="form-select">
      <option value="e-wallet">E-Wallet</option>
      <option value="cod">Cash on Delivery</option>
    </select>
  </div>
  <button class="btn btn-primary">Buat Pesanan</button>
</form>

</body>
</html>
