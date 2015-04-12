<?php
$products = Product::all();
$editProduct = isset($_GET['edit']) ? Product::find($_GET['edit']) : null;
?>

<div class="page-header">
	<h1>Productos</h1>
</div>

<div class="row">
	<div class="col-md-4">
		<div class="panel panel-default">
			<div class="panel-heading">
				<?php echo $editProduct ? 'Editar producto' : 'Nuevo producto' ?>
			</div>
			<div class="panel-body">
				<form method="POST" action="index.php?page=save_product">
					<input type="hidden" name="id" value="<?php echo $editProduct ? $editProduct['id'] : '' ?>">
					<div class="form-group">
						<label>Código *</label>
						<input type="text" class="form-control" name="code" required
							   value="<?php echo $editProduct ? e($editProduct['code']) : '' ?>">
					</div>
					<div class="form-group">
						<label>Nombre *</label>
						<input type="text" class="form-control" name="name" required
							   value="<?php echo $editProduct ? e($editProduct['name']) : '' ?>">
					</div>
					<div class="form-group">
						<label>Precio *</label>
						<input type="number" class="form-control" name="price" min="0" step="0.01" required
							   value="<?php echo $editProduct ? $editProduct['price'] : '' ?>">
					</div>
					<div class="form-group">
						<label>Stock *</label>
						<input type="number" class="form-control" name="stock" min="0" required
							   value="<?php echo $editProduct ? $editProduct['stock'] : '' ?>">
					</div>
					<button type="submit" class="btn btn-primary btn-block">
						<i class="fa fa-save"></i> Guardar
					</button>
					<?php if($editProduct): ?>
						<a href="index.php?page=products" class="btn btn-default btn-block">Cancelar</a>
					<?php endif ?>
				</form>
			</div>
		</div>
	</div>
	<div class="col-md-8">
		<table class="table table-striped table-hover">
			<thead>
				<tr>
					<th>Código</th>
					<th>Producto</th>
					<th>Precio</th>
					<th>Stock</th>
					<th class="text-right">Acciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach($products as $product): ?>
					<tr class="<?php echo $product['stock'] <= 5 ? 'warning' : '' ?>">
						<td><?php echo e($product['code']) ?></td>
						<td><?php echo e($product['name']) ?></td>
						<td><?php echo money($product['price']) ?></td>
						<td><?php echo $product['stock'] ?></td>
						<td class="text-right">
							<a href="index.php?page=products&edit=<?php echo $product['id'] ?>" class="btn btn-primary btn-xs">
								<i class="fa fa-pencil"></i>
							</a>
							<a href="index.php?page=delete_product&id=<?php echo $product['id'] ?>"
							   class="btn btn-danger btn-xs"
							   onclick="return confirm('¿Eliminar este producto?')">
								<i class="fa fa-trash"></i>
							</a>
						</td>
					</tr>
				<?php endforeach ?>
			</tbody>
		</table>
	</div>
</div>
