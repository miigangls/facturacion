<?php
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$clients = $search !== '' ? Client::search($search) : Client::all();
$editClient = isset($_GET['edit']) ? Client::find($_GET['edit']) : null;
?>

<div class="page-header">
	<h1>Clientes</h1>
</div>

<div class="row">
	<div class="col-md-4">
		<div class="panel panel-default">
			<div class="panel-heading">
				<?php echo $editClient ? 'Editar cliente' : 'Nuevo cliente' ?>
			</div>
			<div class="panel-body">
				<form method="POST" action="index.php?page=save_client">
					<input type="hidden" name="id" value="<?php echo $editClient ? $editClient['id'] : '' ?>">
					<div class="form-group">
						<label>Nombre *</label>
						<input type="text" class="form-control" name="name" required
							   value="<?php echo $editClient ? e($editClient['name']) : '' ?>">
					</div>
					<div class="form-group">
						<label>Documento</label>
						<input type="text" class="form-control" name="document"
							   value="<?php echo $editClient ? e($editClient['document']) : '' ?>">
					</div>
					<div class="form-group">
						<label>Correo</label>
						<input type="email" class="form-control" name="email"
							   value="<?php echo $editClient ? e($editClient['email']) : '' ?>">
					</div>
					<div class="form-group">
						<label>Teléfono</label>
						<input type="text" class="form-control" name="phone"
							   value="<?php echo $editClient ? e($editClient['phone']) : '' ?>">
					</div>
					<button type="submit" class="btn btn-primary btn-block">
						<i class="fa fa-save"></i> Guardar
					</button>
					<?php if($editClient): ?>
						<a href="index.php?page=clients" class="btn btn-default btn-block">Cancelar</a>
					<?php endif ?>
				</form>
			</div>
		</div>
	</div>
	<div class="col-md-8">
		<form method="GET" action="index.php" class="form-inline" style="margin-bottom: 15px">
			<input type="hidden" name="page" value="clients">
			<div class="input-group">
				<input type="text" class="form-control" name="q" placeholder="Buscar por nombre"
					   value="<?php echo e($search) ?>">
				<span class="input-group-btn">
					<button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
				</span>
			</div>
			<?php if($search !== ''): ?>
				<a href="index.php?page=clients" class="btn btn-link">Quitar filtro</a>
			<?php endif ?>
		</form>
		<table class="table table-striped table-hover">
			<thead>
				<tr>
					<th>Nombre</th>
					<th>Documento</th>
					<th>Correo</th>
					<th>Teléfono</th>
					<th class="text-right">Acciones</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach($clients as $client): ?>
					<tr>
						<td><?php echo e($client['name']) ?></td>
						<td><?php echo e($client['document']) ?></td>
						<td><?php echo e($client['email']) ?></td>
						<td><?php echo e($client['phone']) ?></td>
						<td class="text-right">
							<a href="index.php?page=clients&edit=<?php echo $client['id'] ?>" class="btn btn-primary btn-xs">
								<i class="fa fa-pencil"></i>
							</a>
							<a href="index.php?page=delete_client&id=<?php echo $client['id'] ?>"
							   class="btn btn-danger btn-xs"
							   onclick="return confirm('¿Eliminar este cliente?')">
								<i class="fa fa-trash"></i>
							</a>
						</td>
					</tr>
				<?php endforeach ?>
			</tbody>
		</table>
	</div>
</div>
