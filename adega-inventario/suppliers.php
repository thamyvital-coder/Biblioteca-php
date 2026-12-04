<?php
require_once __DIR__.'/includes/bootstrap.php'; require_login(); verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){ $st=$pdo->prepare('INSERT INTO suppliers(name,phone,email) VALUES(?,?,?)'); $st->execute([trim($_POST['name']??''),trim($_POST['phone']??''),trim($_POST['email']??'')]); flash('Fornecedor cadastrado.'); redirect('suppliers.php'); }
if(isset($_GET['delete'])){ $st=$pdo->prepare('UPDATE suppliers SET active=0 WHERE id=?'); $st->execute([(int)$_GET['delete']]); flash('Fornecedor desativado.'); redirect('suppliers.php'); }
$list=$pdo->query('SELECT * FROM suppliers WHERE active=1 ORDER BY name')->fetchAll(); $pageTitle='Fornecedores'; require __DIR__.'/includes/header.php';
?>
<h1 class="h2 mb-3">Fornecedores</h1><div class="card mb-3"><div class="card-body"><form method="post" class="row g-2"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="col-md-4"><input class="form-control" name="name" placeholder="Nome *" required></div><div class="col-md-3"><input class="form-control" name="phone" placeholder="Telefone"></div><div class="col-md-3"><input class="form-control" type="email" name="email" placeholder="E-mail"></div><div class="col-md-2"><button class="btn btn-wine w-100">Adicionar</button></div></form></div></div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Nome</th><th>Telefone</th><th>E-mail</th><th></th></tr></thead><tbody><?php foreach($list as $s): ?><tr><td><?= e($s['name']) ?></td><td><?= e($s['phone']) ?></td><td><?= e($s['email']) ?></td><td><a class="text-danger" href="?delete=<?= $s['id'] ?>" onclick="return confirm('Desativar fornecedor?')">Desativar</a></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
