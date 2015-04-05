<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo APP_NAME ?></title>

	<!-- Bootstrap 3 -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar navbar-inverse">
	<div class="container-fluid">
		<div class="navbar-header">
			<a class="navbar-brand" href="index.php"><i class="fa fa-file-text-o"></i> <?php echo APP_NAME ?></a>
		</div>
		<ul class="nav navbar-nav">
			<li class="<?php echo $page == 'dashboard' ? 'active' : '' ?>"><a href="index.php">Inicio</a></li>
			<li class="<?php echo $page == 'clients' ? 'active' : '' ?>"><a href="index.php?page=clients">Clientes</a></li>
			<li class="<?php echo $page == 'products' ? 'active' : '' ?>"><a href="index.php?page=products">Productos</a></li>
			<li class="<?php echo $page == 'invoices' ? 'active' : '' ?>"><a href="index.php?page=invoices">Facturas</a></li>
		</ul>
		<ul class="nav navbar-nav navbar-right">
			<li><a href="#"><i class="fa fa-user"></i> <?php echo e($_SESSION['user_name']) ?></a></li>
			<li><a href="index.php?page=logout"><i class="fa fa-sign-out"></i> Salir</a></li>
		</ul>
	</div>
</nav>

<div class="container-fluid">

	<?php if($ok != ''): ?>
		<div class="alert alert-success"><?php echo e($ok) ?></div>
	<?php endif ?>

	<?php if($flashError != ''): ?>
		<div class="alert alert-danger"><?php echo e($flashError) ?></div>
	<?php endif ?>
