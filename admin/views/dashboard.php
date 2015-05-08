<?php $stats = Invoice::stats(); ?>

<div class="page-header">
	<h1>Resumen</h1>
</div>

<div class="row">
	<div class="col-sm-4">
		<div class="panel panel-primary">
			<div class="panel-heading"><i class="fa fa-file-text-o"></i> Facturas emitidas</div>
			<div class="panel-body text-center">
				<h2><?php echo $stats['total_invoices'] ?></h2>
			</div>
		</div>
	</div>
	<div class="col-sm-4">
		<div class="panel panel-success">
			<div class="panel-heading"><i class="fa fa-money"></i> Ventas totales</div>
			<div class="panel-body text-center">
				<h2><?php echo money($stats['total_sales']) ?></h2>
			</div>
		</div>
	</div>
	<div class="col-sm-4">
		<div class="panel panel-warning">
			<div class="panel-heading"><i class="fa fa-exclamation-triangle"></i> Stock bajo</div>
			<div class="panel-body">
				<?php if(empty($stats['low_stock'])): ?>
					<p class="text-muted text-center">Sin alertas</p>
				<?php endif ?>
				<ul class="list-unstyled">
					<?php foreach($stats['low_stock'] as $product): ?>
						<li><?php echo e($product['name']) ?> — <strong><?php echo $product['stock'] ?></strong> und.</li>
					<?php endforeach ?>
				</ul>
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-sm-6">
		<div class="panel panel-info">
			<div class="panel-heading"><i class="fa fa-users"></i> Clientes registrados</div>
			<div class="panel-body text-center">
				<h2><?php echo Client::count() ?></h2>
			</div>
		</div>
	</div>
	<div class="col-sm-6">
		<div class="panel panel-info">
			<div class="panel-heading"><i class="fa fa-cubes"></i> Productos en inventario</div>
			<div class="panel-body text-center">
				<h2><?php echo Product::count() ?></h2>
			</div>
		</div>
	</div>
</div>

<a href="index.php?page=new_invoice" class="btn btn-success btn-lg">
	<i class="fa fa-plus"></i> Nueva factura
</a>
