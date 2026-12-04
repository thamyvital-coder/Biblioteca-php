<?php
require_once __DIR__.'/includes/bootstrap.php'; require_login(); verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){ $name=trim($_POST['name']??''); if($name!==''){ $st=$pdo->prepare('INSERT INTO categories(name) VALUES(?)'); $st->execute([$name]); flash('Categoria cadastrada.'); } redirect('categories.php'); }
if(isset($_GET['delete'])){ $st=$pdo->prepare('UPDATE categories SET active=0 WHERE id=?'); $st->execute([(int)$_GET['delete']]); flash('Categoria desativada.'); redirect('categories.php'); }
$list=$pdo->query('SELECT * FROM categories WHERE active=1 ORDER BY name')->fetchAll(); $pageTitle='Categorias'; require __DIR__.'/includes/header.php';
?>
<h1 class="h2 mb-3">Categorias</h1><div class="card mb-3"><div class="card-body"><form method="post" class="d-flex gap-2"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input class="form-control" name="name" placeholder="Ex.: Vinhos, Cervejas, Destilados" required><button class="btn btn-wine">Adicionar</button></form></div></div>
<div class="card"><ul class="list-group list-group-flush"><?php foreach($list as $c): ?><li class="list-group-item d-flex justify-content-between"><?= e($c['name']) ?><a class="text-danger" href="?delete=<?= $c['id'] ?>" onclick="return confirm('Desativar categoria?')">Desativar</a></li><?php endforeach; ?></ul></div>
<?php require __DIR__.'/includes/footer.php'; ?>
