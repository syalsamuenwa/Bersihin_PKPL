<?php
require_once '../helpers.php';
require_login();
$user = current_user();
if($user['role'] !== 'admin'){ header('Location: ../index.php'); exit; }

$stmt = $pdo->query("SELECT id,name,email,role,created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>
<!doctype html><html><head><title>Manage Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container py-4">
<h3>Manage Users</h3>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
  <tbody>
  <?php foreach($users as $u): ?>
    <tr><td><?=$u['id']?></td><td><?=htmlspecialchars($u['name'])?></td><td><?=htmlspecialchars($u['email'])?></td><td><?=$u['role']?></td><td><?=$u['created_at']?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
</body></html>
