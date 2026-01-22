<?php
require_once 'helpers.php';
require_once 'config.php';
$user = current_user();
?>
<!doctype html>
<html>
<head>
  <title>Bersih.in</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<nav class="mb-4">
  <?php if($user): ?>
    Halo, <?=htmlspecialchars($user['name'])?> |
    <a href="profile.php">Profile</a> |
    <?php if($user['role']=='provider'): ?><a href="providers/list_providers.php">My Business</a> |<?php endif; ?>
    <?php if($user['role']=='admin'): ?><a href="admin/dashboard.php">Admin</a> |<?php endif; ?>
    <a href="orders/my_orders.php">Orders</a> |
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="login.php">Login</a> | <a href="register.php">Register</a>
  <?php endif; ?>
</nav>

<h1>Temukan Laundry Terdekat</h1>

<!-- 🔍 Form Pencarian -->
<form action="search.php" method="get" class="row g-2 mb-3">
  <div class="col-md-4">
    <input name="q" class="form-control" placeholder="Cari nama atau lokasi">
  </div>
  <div class="col-md-2">
    <input name="max_price" type="number" min="0" class="form-control" placeholder="Max harga/kg">
  </div>
  <div class="col-md-2">
    <input name="est_days" type="number" min="1" class="form-control" placeholder="Estimasi hari">
  </div>
  <div class="col-md-2">
    <button class="btn btn-primary">Cari</button>
  </div>
</form>

<?php
// Ambil laundry default (3 teratas) agar halaman tidak kosong
$stmt = $pdo->query("SELECT p.*, u.name as owner 
                     FROM providers p 
                     JOIN users u ON p.user_id = u.id 
                     ORDER BY p.created_at DESC 
                     LIMIT 3");
$locals = $stmt->fetchAll();

if($locals):
?>
<h3>Laundry Lokal Terdekat</h3>
<div class="row">
<?php foreach($locals as $p): ?>
  <div class="col-md-4">
    <div class="card mb-3 p-2">
      <h5><?=htmlspecialchars($p['business_name'])?></h5>
      <p><?=htmlspecialchars($p['address'])?></p>
      <p>Rp <?=number_format($p['price_per_kg'],0,',','.')?> /kg • Est <?=intval($p['est_days'])?> hari</p>
      <a href="providers/view_provider.php?id=<?=$p['id']?>" class="btn btn-sm btn-outline-primary">Lihat</a>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php endif; ?>

</body>
</html>
