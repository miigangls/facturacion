<?php $invoices = Invoice::all(); ?>

<div class="page-header clearfix">
	<h1 class="pull-left">Facturas</h1>
	<a href="index.php?page=new_invoice" class="btn btn-success pull-right" style="margin-top:25px">
		<i class="fa fa-plus"></i> Nueva factura
	</a>
</div>

<table class="table table-striped table-hover">
	<thead>
		<tr>
			<th>Número</th>
			<th>Cliente</th>
			<th>Fecha</th>
			<th>Total</th>
			<th class="text-right">Acciones</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach($invoices as $invoice): ?>
			<tr>
				<td><strong><?php echo e($invoice['number']) ?></strong></td>
				<td><?php echo e($invoice['client_name']) ?></td>
				<td><?php echo date('d/m/Y', strtotime($invoice['date'])) ?></td>
				<td><?php echo money($invoice['total']) ?></td>
				<td class="text-right">
					<a href="index.php?page=view_invoice&id=<?php echo $invoice['id'] ?>" class="btn btn-info btn-xs">
						<i class="fa fa-eye"></i>
					</a>
					<a href="index.php?page=delete_invoice&id=<?php echo $invoice['id'] ?>"
					   class="btn btn-danger btn-xs"
					   onclick="return confirm('¿Eliminar esta factura?')">
						<i class="fa fa-trash"></i>
					</a>
				</td>
			</tr>
		<?php endforeach ?>
	</tbody>
</table>
