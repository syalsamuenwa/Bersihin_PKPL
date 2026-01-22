<?php
require_once '../helpers.php';
require_login();
$user = current_user();
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT o.*, p.business_name, p.id AS provider_id, p.user_id as provider_user FROM orders o JOIN providers p ON o.provider_id = p.id WHERE o.id = ?");
$stmt->execute([$id]);
$o = $stmt->fetch();
if(!$o) die('Order tidak ditemukan');

// allow customer to submit review if completed and not yet reviewed
$can_review = ($user['role']=='customer' && $o['customer_id']==$user['id'] && $o['status']=='completed');

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rating']) && $can_review){
    $rating = intval($_POST['rating']);
    $comment = $_POST['comment'] ?? '';
    $s = $pdo->prepare("INSERT INTO reviews (order_id, customer_id, provider_id, rating, comment) VALUES (?,?,?,?,?)");
    $s->execute([$o['id'],$user['id'],$o['provider_id'],$rating,$comment]);
    // update aggregate
    $avgq = $pdo->prepare("SELECT AVG(rating) AS avg, COUNT(*) AS cnt FROM reviews WHERE provider_id = ?");
    $avgq->execute([$o['provider_id']]); $res = $avgq->fetch();
    $upd = $pdo->prepare("UPDATE providers SET rating=?, total_reviews=? WHERE id = ?");
    $upd->execute([round($res['avg'],2), $res['cnt'], $o['provider_id']]);
    flash('Terima kasih atas ulasan Anda');
    header('Location: my_orders.php'); exit;
}
?>
<!doctype html><html><head><title>Order #<?=$o['id']?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container py-4">
<h3>Order #<?=$o['id']?></h3>
<p>Penyedia: <?=htmlspecialchars($o['business_name'])?></p>
<p>Berat: <?=$o['weight_kg']?> kg • Total: Rp <?=number_format($o['price_total'],0,',','.')?></p>
<p>Status: <strong><?=htmlspecialchars($o['status'])?></strong></p>

<?php if($can_review): ?>
  <hr>
  <h5>Tinggalkan Ulasan</h5>
  <form method="post">
    <div class="mb-3"><label>Rating (1-5)</label><input class="form-control" name="rating" type="number" min="1" max="5" required></div>
    <div class="mb-3"><label>Komentar</label><textarea class="form-control" name="comment"></textarea></div>
    <button class="btn btn-success">Kirim Ulasan</button>
  </form>
<?php endif; ?>

</body></html>
