<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_login(); verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $ids=$_POST['product_id']??[]; $qtys=$_POST['quantity']??[];
    if(!is_array($ids)||!is_array($qtys)||count($ids)!==count($qtys)||!count($ids)){ flash('Adicione ao menos um item.','danger'); redirect('sales.php'); }
    try {
        $pdo->beginTransaction(); $total=0.0; $items=[];
        foreach($ids as $i=>$id){ $id=(int)$id; $qty=(int)$qtys[$i]; if($qty<1) throw new RuntimeException('Quantidade inválida.'); $st=$pdo->prepare('SELECT id,name,sale_price,stock_quantity FROM products WHERE id=? AND active=1 FOR UPDATE'); $st->execute([$id]); $p=$st->fetch(); if(!$p || $p['stock_quantity']<$qty) throw new RuntimeException('Produto indisponível ou estoque insuficiente.'); $subtotal=(float)$p['sale_price']*$qty; $total+=$subtotal; $items[]=[$p,$qty,$subtotal]; }
        $pdo->prepare('INSERT INTO sales(user_id,total) VALUES(?,?)')->execute([$_SESSION['user_id'],$total]); $saleId=(int)$pdo->lastInsertId();
        foreach($items as [$p,$qty,$subtotal]){ $pdo->prepare('INSERT INTO sale_items(sale_id,product_id,quantity,unit_price,subtotal) VALUES(?,?,?,?,?)')->execute([$saleId,$p['id'],$qty,$p['sale_price'],$subtotal]); $pdo->prepare('UPDATE products SET stock_quantity=stock_quantity-? WHERE id=?')->execute([$qty,$p['id']]); $pdo->prepare("INSERT INTO stock_movements(product_id,user_id,type,quantity,note) VALUES(?,?,'out',?,?)")->execute([$p['id'],$_SESSION['user_id'],$qty,'Venda #'.$saleId]); }
        $pdo->commit(); flash('Venda #'.$saleId.' registrada: '.money($total));
    } catch(Throwable $e){ if($pdo->inTransaction())$pdo->rollBack(); flash($e->getMessage(),'danger'); } redirect('sales.php');
}
$products=$pdo->query('SELECT id,name,sale_price,stock_quantity FROM products WHERE active=1 AND stock_quantity>0 ORDER BY name')->fetchAll();
$recent=$pdo->query('SELECT s.*,u.name user_name FROM sales s JOIN users u ON u.id=s.user_id ORDER BY s.id DESC LIMIT 30')->fetchAll();
$pageTitle='Vendas'; require __DIR__.'/includes/header.php';
?>
<h1 class="h2 mb-3">Vendas</h1><div class="card mb-4"><div class="card-header bg-white fw-semibold">Registrar venda</div><div class="card-body"><form method="post" id="saleForm"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div id="saleItems"><div class="row g-2 mb-2 sale-row"><div class="col-md-8"><select class="form-select" name="product_id[]" required><?php foreach($products as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['name']) ?> — <?= money($p['sale_price']) ?> (<?= (int)$p['stock_quantity'] ?> un.)</option><?php endforeach; ?></select></div><div class="col-md-3"><input class="form-control" type="number" name="quantity[]" min="1" value="1" required></div><div class="col-md-1"><button type="button" class="btn btn-outline-danger remove-row">×</button></div></div></div><button type="button" class="btn btn-outline-secondary btn-sm" id="addRow">＋ Adicionar item</button> <button class="btn btn-wine">Finalizar venda</button></form></div></div>
<div class="card"><div class="card-header bg-white fw-semibold">Últimas vendas</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Número</th><th>Data</th><th>Operador</th><th class="text-end">Total</th></tr></thead><tbody><?php foreach($recent as $s): ?><tr><td>#<?= (int)$s['id'] ?></td><td><?= e($s['created_at']) ?></td><td><?= e($s['user_name']) ?></td><td class="text-end"><?= money($s['total']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<script>
document.getElementById('addRow').addEventListener('click',()=>{const row=document.querySelector('.sale-row').cloneNode(true);row.querySelector('input').value=1;document.getElementById('saleItems').appendChild(row);});
document.getElementById('saleItems').addEventListener('click',e=>{if(e.target.classList.contains('remove-row')&&document.querySelectorAll('.sale-row').length>1)e.target.closest('.sale-row').remove();});
</script>
<?php require __DIR__.'/includes/footer.php'; ?>
