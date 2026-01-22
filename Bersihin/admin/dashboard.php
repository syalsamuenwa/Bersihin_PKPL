<?php
require_once '../helpers.php';
require_login();
$user = current_user();
if($user['role'] !== 'admin'){ header('Location: ../index.php'); exit; }

$stmt = $pdo->query("SELECT p.*, u.email, u.name as owner_name FROM providers p JOIN users u ON p.user_id=u.id WHERE u.is_verified = 0");
$pending = $stmt->fetchAll();

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['provider_id'], $_POST['action'])){
    $pid = intval($_POST['provider_id']);
    if($_POST['action'] === 'verify'){
        $pdo->prepare("UPDATE users u JOIN providers p ON p.user_id=u.id SET u.is_verified = 1 WHERE p.id = ?")->execute([$pid]);
        flash('Provider diverifikasi');
    } else {
        $pdo->prepare("DELETE FROM providers WHERE id = ?")->execute([$pid]);
        flash('Provider dibatalkan/dihapus');
    }
    header('Location: dashboard.php'); exit;
}
?>
<!doctype html><html><head><title>Admin - Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container py-4">
<h3>Admin Dashboard</h3>
<?php if($m=get_flash()): ?><div class="alert alert-info"><?=$m?></div><?php endif; ?>
<h5>Provider menunggu verifikasi</h5>
<?php foreach($pending as $p): ?>
  <div class="card p-3 mb-2">
    <p><strong><?=htmlspecialchars($p['business_name'])?></strong> — <?=htmlspecialchars($p['owner_name'])?> (<?=htmlspecialchars($p['email'])?>)</p>
    <form method="post" class="d-inline">
      <input type="hidden" name="provider_id" value="<?=$p['id']?>">
      <button name="action" value="verify" class="btn btn-success btn-sm">Verifikasi</button>
      <button name="action" value="reject" class="btn btn-danger btn-sm">Tolak</button>
    </form>
  </div>
<?php endforeach; ?>
</body></html>
