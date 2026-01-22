<?php
require_once 'helpers.php';
require_login();
$user = current_user();
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 30");
$stmt->execute([$user['id']]);
$notes = $stmt->fetchAll();
?>
<!doctype html><html><head><title>Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container py-4">
<h3>Profile: <?=htmlspecialchars($user['name'])?></h3>
<p>Email: <?=htmlspecialchars($user['email'])?></p>
<p>Role: <?=htmlspecialchars($user['role'])?></p>
<h5>Notifikasi</h5>
<?php foreach($notes as $n): ?>
  <div class="card mb-2 p-2">
    <small class="text-muted"><?= $n['created_at'] ?></small>
    <p><?= htmlspecialchars($n['message']) ?></p>
  </div>
<?php endforeach; ?>
</body></html>
