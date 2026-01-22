<?php
require_once '../helpers.php';
require_login();
$user = current_user();
if($user['role'] === 'provider'){
    header('Location: ../providers/provider_orders.php'); exit;
}

$stmt = $pdo->prepare("SELECT o.*, p.business_name, p.user_id as provider_user FROM orders o JOIN providers p ON o.provider_id = p.id WHERE o.customer_id = ? ORDER BY o.created_at DESC");
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();
?>
<!doctype html><html><head><title>My Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container py-4">
<h3>My Orders</h3>
<?php if($m=get_flash()): ?><div class="alert alert-info"><?=$m?></div><?php endif; ?>
<?php foreach($orders as $o): ?>
  <div class="card p-3 mb-2">
    <p>Order #<?=$o['id']?> — <?=htmlspecialchars($o['business_name'])?> — Rp <?=number_format($o['price_total'],0,',','.')?></p>
    <p>Status: <strong><?=htmlspecialchars($o['status'])?></strong></p>
    <a href="view_order.php?id=<?=$o['id']?>" class="btn btn-sm btn-outline-primary">Lihat</a>
  </div>
<?php endforeach; ?>
</body></html>
