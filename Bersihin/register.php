<?php
require_once 'helpers.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'customer';

    if(find_user_by_email($email)){
        flash("Email sudah terdaftar");
        header("Location: register.php");
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
    $stmt->execute([$name,$email,$hash,$role]);

    $uid = $pdo->lastInsertId();
    if($role === 'provider'){
        $_SESSION['user'] = ['id'=>$uid,'name'=>$name,'email'=>$email,'role'=>$role];
        header('Location: providers/add_provider.php');
        exit;
    }

    flash('Registrasi berhasil. Silakan login.');
    header('Location: login.php');
    exit;
}
?>
<!doctype html><html><head><title>Register - Bersih.in</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="container py-4">
<h2>Register</h2>
<?php if($m=get_flash()): ?><div class="alert alert-info"><?=htmlspecialchars($m)?></div><?php endif; ?>
<form method="post">
  <div class="mb-3"><label>Name</label><input class="form-control" name="name" required></div>
  <div class="mb-3"><label>Email</label><input class="form-control" name="email" type="email" required></div>
  <div class="mb-3"><label>Password</label><input class="form-control" name="password" type="password" required></div>
  <div class="mb-3">
    <label>Role</label>
    <select name="role" class="form-control">
      <option value="customer">Pelanggan</option>
      <option value="provider">Penyedia Jasa</option>
    </select>
  </div>
  <button class="btn btn-primary">Register</button>
</form>
<p class="mt-2">Sudah punya akun? <a href="login.php">Login</a></p>
</body></html>
