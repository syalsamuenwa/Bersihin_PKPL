<?php
require_once '../helpers.php';
require_login();
$user = current_user();
if($user['role'] !== 'provider'){ header('Location: ../index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM providers WHERE user_id = ?");
$stmt->execute([$user['id']]);
$provider = $stmt->fetch();
if(!$provider){ echo 'Belum mendaftarkan usaha.'; exit; }

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['order_id'], $_POST['status'])){
    $oid = intval($_POST['order_id']);
    $status = $_POST['status'];
    $u = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ? AND provider_id = ?");
    $u->execute([$status,$oid,$provider['id']]);
    $ord = $pdo->prepare("SELECT customer_id FROM orders WHERE id = ?");
    $ord->execute([$oid]); $o=$ord->fetch();
    if($o) add_notification($o['customer_id'], "Status pesanan #$oid berubah menjadi $status");
    flash("Status diperbarui");
    header('Location: provider_orders.php'); exit;
}

$stmt = $pdo->prepare("SELECT o.*, u.name AS customer_name FROM orders o JOIN users u ON o.customer_id = u.id WHERE o.provider_id = ? ORDER BY o.created_at DESC");
$stmt->execute([$provider['id']]);
$orders = $stmt->fetchAll();
?>
<!doctype html><html><head><title>Order Saya</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container py-4">
<h3>Daftar Pesanan untuk <?=htmlspecialchars($provider['business_name'])?></h3>
<?php if($m=get_flash()): ?><div class="alert alert-info"><?=$m?></div><?php endif; ?>
<?php foreach($orders as $o): ?>
  <div class="card p-3 mb-2">
    <p>Order #<?=$o['id']?> — <?=$o['customer_name']?> — Rp <?=number_format($o['price_total'],0,',','.')?></p>
    <p>Status: <strong><?=htmlspecialchars($o['status'])?></strong></p>
    <form method="post" class="d-inline">
      <input type="hidden" name="order_id" value="<?=$o['id']?>">
      <select name="status" class="form-select d-inline w-auto">
        <?php $states = ['pending','accepted','in_process','finished','ready_for_pickup','completed','cancelled'];
          foreach($states as $s): ?>
            <option value="<?=$s?>" <?=($s==$o['status'])?'selected':''?>><?=$s?></option>
          <?php endforeach; ?>
      </select>
      <button class="btn btn-sm btn-primary">Update</button>
    </form>
    <a href="../orders/view_order.php?id=<?=$o['id']?>" class="btn btn-sm btn-outline-secondary">Lihat</a>
  </div>
<?php endforeach; ?>
</body></html>
