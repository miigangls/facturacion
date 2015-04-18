<?php
$clients = Client::all();
$products = Product::all();
?>

<div class="page-header">
	<h1>Nueva factura</h1>
</div>

<?php if(empty($clients) || empty($products)): ?>
	<div class="alert alert-warning">
		Necesitas al menos un cliente y un producto para facturar.
	</div>
<?php else: ?>

<form method="POST" action="index.php?page=save_invoice">

	<div class="panel panel-default">
		<div class="panel-body">
			<div class="form-group">
				<label>Cliente *</label>
				<select class="form-control" name="client_id" required>
					<?php foreach($clients as $client): ?>
						<option value="<?php echo $client['id'] ?>"><?php echo e($client['name']) ?></option>
					<?php endforeach ?>
				</select>
			</div>
		</div>
	</div>

	<div class="panel panel-default">
		<div class="panel-heading">Ítems de la factura</div>
		<table class="table">
			<thead>
				<tr>
					<th>Producto</th>
					<th style="width:120px">Cantidad</th>
				</tr>
			</thead>
			<tbody>
				<?php for($i = 0; $i < 5; $i++): ?>
					<tr>
						<td>
							<select class="form-control" name="product_id[]">
								<option value="">— Sin ítem —</option>
								<?php foreach($products as $product): ?>
									<option value="<?php echo $product['id'] ?>">
										<?php echo e($product['name']) ?> (<?php echo money($product['price']) ?> — stock <?php echo $product['stock'] ?>)
									</option>
								<?php endforeach ?>
							</select>
						</td>
						<td>
							<input type="number" class="form-control" name="quantity[]" min="0" value="0">
						</td>
					</tr>
				<?php endfor ?>
			</tbody>
		</table>
	</div>

	<button type="submit" class="btn btn-success btn-lg">
		<i class="fa fa-check"></i> Emitir factura
	</button>
	<a href="index.php?page=invoices" class="btn btn-default btn-lg">Cancelar</a>

</form>

<?php endif ?>
