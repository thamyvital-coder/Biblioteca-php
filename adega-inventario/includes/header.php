<?php
$pageTitle = $pageTitle ?? 'Adega Inventário';
$notice = take_flash();
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#57202c">
<meta name="description" content="Sistema de controle de estoque, produtos e vendas da adega.">
<link rel="manifest" href="manifest.webmanifest">
<link rel="icon" href="assets/icons/adega.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="assets/icons/adega.svg">
<title><?= e($pageTitle) ?> | Adega Inventário</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container-fluid"><a class="navbar-brand fw-bold" href="index.php">🍷 Adega Inventário</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Abrir menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="menu"><ul class="navbar-nav me-auto">
<?php foreach (['index.php'=>'Painel','products.php'=>'Produtos','categories.php'=>'Categorias','suppliers.php'=>'Fornecedores','stock.php'=>'Estoque','sales.php'=>'Vendas','reports.php'=>'Relatórios'] as $url=>$label): ?>
<li class="nav-item"><a class="nav-link <?= $currentPage === $url ? 'active' : '' ?>" href="<?= e($url) ?>"><?= e($label) ?></a></li>
<?php endforeach; ?></ul><span class="navbar-text me-3"><?= e($_SESSION['user_name'] ?? '') ?></span><button class="btn btn-outline-light btn-sm me-2 d-none" id="installApp">Instalar app</button><a class="btn btn-outline-light btn-sm" href="logout.php">Sair</a></div></div>
</nav>
<main class="container py-4">
<?php if ($notice): ?><div class="alert alert-<?= e($notice['type']) ?>"><?= e($notice['message']) ?></div><?php endif; ?>
