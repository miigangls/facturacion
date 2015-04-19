<?php
$invoice = Invoice::find($_GET['id']);

if(!$invoice){
	echo '<div class="alert alert-danger">Factura no encontrada</div>';
	return;
}

$items = Invoice::items($invoice['id']);
?>

<div class="page-header clearfix">
	<h1 class="pull-left">Factura <?php echo e($invoice['number']) ?></h1>
	<button class="btn btn-default pull-right" style="margin-top:25px" onclick="window.print()">
		<i class="fa fa-print"></i> Imprimir
	</button>
</div>

<div class="panel panel-default">
	<div class="panel-body">
		<div class="row">
			<div class="col-sm-6">
				<h4>Cliente</h4>
				<p>
					<strong><?php echo e($invoice['client_name']) ?></strong><br>
					<?php echo e($invoice['client_document']) ?><br>
					<?php echo e($invoice['client_email']) ?><br>
					<?php echo e($invoice['client_phone']) ?>
				</p>
			</div>
			<div class="col-sm-6 text-right">
				<h4>Fecha</h4>
				<p><?php echo $invoice['date'] ?></p>
			</div>
		</div>
	</div>
	<table class="table">
		<thead>
			<tr>
				<th>Código</th>
				<th>Producto</th>
				<th class="text-right">Precio</th>
				<th class="text-right">Cantidad</th>
				<th class="text-right">Subtotal</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach($items as $item): ?>
				<tr>
					<td><?php echo e($item['product_code']) ?></td>
					<td><?php echo e($item['product_name']) ?></td>
					<td class="text-right"><?php echo money($item['price']) ?></td>
					<td class="text-right"><?php echo $item['quantity'] ?></td>
					<td class="text-right"><?php echo money($item['subtotal']) ?></td>
				</tr>
			<?php endforeach ?>
		</tbody>
		<tfoot>
			<tr>
				<th colspan="4" class="text-right">TOTAL</th>
				<th class="text-right"><?php echo money($invoice['total']) ?></th>
			</tr>
		</tfoot>
	</table>
</div>

<a href="index.php?page=invoices" class="btn btn-default">Volver a facturas</a>
