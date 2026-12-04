<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$pageTitle = 'Painel';
$products = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE active=1')->fetchColumn();
$low = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE active=1 AND stock_quantity <= min_stock')->fetchColumn();
$stockValue = (float)$pdo->query('SELECT COALESCE(SUM(stock_quantity * cost_price),0) FROM products WHERE active=1')->fetchColumn();
$today = (float)$pdo->query('SELECT COALESCE(SUM(total),0) FROM sales WHERE DATE(created_at)=CURDATE()')->fetchColumn();
$recent = $pdo->query('SELECT s.id,s.total,s.created_at,u.name FROM sales s JOIN users u ON u.id=s.user_id ORDER BY s.id DESC LIMIT 5')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h2 mb-1">Visão geral</h1><p class="text-secondary mb-0">Resumo da operação da sua adega</p></div><a class="btn btn-wine" href="sales.php">＋ Nova venda</a></div>
<div class="row g-3 mb-4">
<?php foreach ([['Produtos ativos',$products,'bi-box'],['Estoque baixo',$low,'bi-exclamation'],['Valor em estoque',money($stockValue),'bi-cash'],['Vendas hoje',money($today),'bi-cart']] as [$label,$value,$icon]): ?>
<div class="col-sm-6 col-xl-3"><div class="card metric-card h-100"><div class="card-body"><div class="text-secondary"><?= e($label) ?></div><div class="display-6 fw-semibold"><?= e($value) ?></div></div></div></div>
<?php endforeach; ?></div>
<?php if ($low): ?><div class="alert alert-warning">Atenção: <?= $low ?> produto(s) no limite ou abaixo do estoque mínimo. <a href="stock.php">Ver estoque</a>.</div><?php endif; ?>
<div class="card"><div class="card-header bg-white fw-semibold">Vendas recentes</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>#</th><th>Data</th><th>Operador</th><th class="text-end">Total</th></tr></thead><tbody>
<?php foreach ($recent as $sale): ?><tr><td><?= (int)$sale['id'] ?></td><td><?= e($sale['created_at']) ?></td><td><?= e($sale['name']) ?></td><td class="text-end"><?= money($sale['total']) ?></td></tr><?php endforeach; ?>
<?php if (!$recent): ?><tr><td colspan="4" class="text-center text-secondary py-4">Nenhuma venda registrada.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
