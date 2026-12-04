<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_login();
$from=$_GET['from']??date('Y-m-01'); $to=$_GET['to']??date('Y-m-d');
$st=$pdo->prepare('SELECT COUNT(*) sales_count,COALESCE(SUM(total),0) revenue FROM sales WHERE DATE(created_at) BETWEEN ? AND ?'); $st->execute([$from,$to]); $summary=$st->fetch();
$st=$pdo->prepare('SELECT p.name,SUM(si.quantity) quantity,SUM(si.subtotal) revenue FROM sale_items si JOIN products p ON p.id=si.product_id JOIN sales s ON s.id=si.sale_id WHERE DATE(s.created_at) BETWEEN ? AND ? GROUP BY p.id,p.name ORDER BY quantity DESC LIMIT 20'); $st->execute([$from,$to]); $best=$st->fetchAll();
$pageTitle='Relatórios'; require __DIR__.'/includes/header.php';
?>
<h1 class="h2 mb-3">Relatórios de vendas</h1><div class="card mb-3"><div class="card-body"><form class="row g-2"><div class="col-md-4"><label class="form-label">De</label><input class="form-control" type="date" name="from" value="<?= e($from) ?>"></div><div class="col-md-4"><label class="form-label">Até</label><input class="form-control" type="date" name="to" value="<?= e($to) ?>"></div><div class="col-md-4 align-self-end"><button class="btn btn-wine">Filtrar</button></div></form></div></div>
<div class="row g-3 mb-3"><div class="col-md-6"><div class="card metric-card"><div class="card-body"><div class="text-secondary">Vendas no período</div><div class="display-6"><?= (int)$summary['sales_count'] ?></div></div></div></div><div class="col-md-6"><div class="card metric-card"><div class="card-body"><div class="text-secondary">Faturamento no período</div><div class="display-6"><?= money($summary['revenue']) ?></div></div></div></div></div>
<div class="card"><div class="card-header bg-white fw-semibold">Produtos mais vendidos</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Produto</th><th>Unidades</th><th>Faturamento</th></tr></thead><tbody><?php foreach($best as $p): ?><tr><td><?= e($p['name']) ?></td><td><?= (int)$p['quantity'] ?></td><td><?= money($p['revenue']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
