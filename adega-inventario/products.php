<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_login(); verify_csrf();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id=(int)($_POST['id']??0); $name=trim($_POST['name']??''); $sku=trim($_POST['sku']??'');
    $price=(float)($_POST['sale_price']??0); $cost=(float)($_POST['cost_price']??0); $qty=(int)($_POST['stock_quantity']??0); $min=(int)($_POST['min_stock']??0);
    if ($name==='' || $price<0 || $cost<0 || $qty<0 || $min<0) { flash('Preencha os campos corretamente.','danger'); redirect('products.php'); }
    try {
        if ($id) $stmt=$pdo->prepare('UPDATE products SET name=?,sku=?,category_id=?,supplier_id=?,cost_price=?,sale_price=?,stock_quantity=?,min_stock=? WHERE id=?');
        else $stmt=$pdo->prepare('INSERT INTO products (name,sku,category_id,supplier_id,cost_price,sale_price,stock_quantity,min_stock) VALUES (?,?,?,?,?,?,?,?)');
        $values=[$name,$sku?:null,($_POST['category_id']??'')?:null,($_POST['supplier_id']??'')?:null,$cost,$price,$qty,$min];
        if ($id) $values[]=$id; $stmt->execute($values); flash('Produto salvo com sucesso.');
    } catch (PDOException $e) { flash('Não foi possível salvar. Verifique se o SKU já está cadastrado.','danger'); }
    redirect('products.php');
}
if (isset($_GET['delete'])) { $stmt=$pdo->prepare('UPDATE products SET active=0 WHERE id=?'); $stmt->execute([(int)$_GET['delete']]); flash('Produto desativado.'); redirect('products.php'); }
$edit=null; if(isset($_GET['edit'])) { $st=$pdo->prepare('SELECT * FROM products WHERE id=?'); $st->execute([(int)$_GET['edit']]); $edit=$st->fetch(); }
$categories=$pdo->query('SELECT id,name FROM categories WHERE active=1 ORDER BY name')->fetchAll();
$suppliers=$pdo->query('SELECT id,name FROM suppliers WHERE active=1 ORDER BY name')->fetchAll();
$list=$pdo->query('SELECT p.*,c.name category FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.active=1 ORDER BY p.name')->fetchAll();
$pageTitle='Produtos'; require __DIR__.'/includes/header.php';
?>
<div class="d-flex justify-content-between mb-3"><h1 class="h2">Produtos</h1><span class="text-secondary"><?= count($list) ?> cadastrados</span></div>
<div class="card mb-4"><div class="card-header bg-white fw-semibold"><?= $edit?'Editar produto':'Novo produto' ?></div><div class="card-body">
<form method="post" class="row g-3"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
<div class="col-md-5"><label class="form-label">Nome *</label><input class="form-control" name="name" required value="<?= e($edit['name']??'') ?>"></div>
<div class="col-md-3"><label class="form-label">SKU / Código</label><input class="form-control" name="sku" value="<?= e($edit['sku']??'') ?>"></div>
<div class="col-md-2"><label class="form-label">Categoria</label><select class="form-select" name="category_id"><option value="">Selecione</option><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (($edit['category_id']??'')==$c['id'])?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><label class="form-label">Fornecedor</label><select class="form-select" name="supplier_id"><option value="">Selecione</option><?php foreach($suppliers as $s): ?><option value="<?= $s['id'] ?>" <?= (($edit['supplier_id']??'')==$s['id'])?'selected':'' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></div>
<?php foreach(['cost_price'=>'Custo (R$)','sale_price'=>'Venda (R$)','stock_quantity'=>'Estoque atual','min_stock'=>'Estoque mínimo'] as $field=>$label): ?><div class="col-md-3"><label class="form-label"><?= e($label) ?></label><input class="form-control" type="number" step="<?= str_contains($field,'price')?'0.01':'1' ?>" min="0" name="<?= e($field) ?>" value="<?= e($edit[$field]??'0') ?>" required></div><?php endforeach; ?>
<div class="col-12"><button class="btn btn-wine">Salvar produto</button> <a class="btn btn-outline-secondary" href="products.php">Limpar</a></div></form></div></div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Produto</th><th>SKU</th><th>Categoria</th><th>Estoque</th><th>Preço</th><th></th></tr></thead><tbody>
<?php foreach($list as $p): ?><tr><td class="fw-semibold"><?= e($p['name']) ?></td><td><?= e($p['sku']??'—') ?></td><td><?= e($p['category']??'—') ?></td><td><?= (int)$p['stock_quantity'] ?></td><td><?= money($p['sale_price']) ?></td><td class="text-end text-nowrap"><a href="?edit=<?= $p['id'] ?>">Editar</a> · <a class="text-danger" href="?delete=<?= $p['id'] ?>" onclick="return confirm('Desativar este produto?')">Desativar</a></td></tr><?php endforeach; ?>
<?php if(!$list): ?><tr><td colspan="6" class="text-center py-4">Cadastre o primeiro produto.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
