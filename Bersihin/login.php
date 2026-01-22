<?php
require_once 'helpers.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $user = find_user_by_email($email);
    if(!$user || !password_verify($password, $user['password'])){
        flash("Email atau password salah");
        header('Location: login.php'); exit;
    }
    $_SESSION['user'] = [
        'id'=>$user['id'],
        'name'=>$user['name'],
        'email'=>$user['email'],
        'role'=>$user['role']
    ];
    header('Location: index.php'); exit;
}
?>
<!doctype html><html><head><title>Login - Bersih.in</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container py-4">
<h2>Login</h2>
<?php if($m=get_flash()): ?><div class="alert alert-danger"><?=htmlspecialchars($m)?></div><?php endif; ?>
<form method="post">
  <div class="mb-3"><label>Email</label><input class="form-control" name="email" type="email" required></div>
  <div class="mb-3"><label>Password</label><input class="form-control" name="password" type="password" required></div>
  <button class="btn btn-primary">Login</button>
</form>
<p class="mt-2">Belum punya akun? <a href="register.php">Register</a></p>
</body></html>
