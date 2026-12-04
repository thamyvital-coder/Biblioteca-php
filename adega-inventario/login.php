<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (!empty($_SESSION['user_id'])) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('SELECT id, name, password_hash FROM users WHERE email = ? AND active = 1 LIMIT 1');
    $stmt->execute([trim($_POST['email'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        redirect('index.php');
    }
    $error = 'E-mail ou senha inválidos.';
}
$pageTitle = 'Entrar';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5 col-lg-4"><div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h3 mb-3">Entrar no sistema</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label">E-mail</label><input class="form-control" type="email" name="email" required></div>
<div class="mb-3"><label class="form-label">Senha</label><input class="form-control" type="password" name="password" required></div>
<button class="btn btn-wine w-100">Acessar</button></form>
</div></div></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
