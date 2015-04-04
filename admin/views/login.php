<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Ingresar | <?php echo APP_NAME ?></title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
</head>
<body style="background:#2c3e50; padding-top:80px">

<div class="container">
	<div class="row">
		<div class="col-md-4 col-md-offset-4">
			<div class="panel panel-default">
				<div class="panel-body">
					<h2 class="text-center"><?php echo APP_NAME ?></h2>

					<?php if($error != ''): ?>
						<div class="alert alert-danger"><?php echo e($error) ?></div>
					<?php endif ?>

					<form method="POST" action="index.php?page=login">
						<div class="form-group">
							<label>Correo</label>
							<input type="email" class="form-control" name="email" required autofocus>
						</div>
						<div class="form-group">
							<label>Contraseña</label>
							<input type="password" class="form-control" name="password" required>
						</div>
						<button type="submit" class="btn btn-primary btn-block">Ingresar</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

</body>
</html>
