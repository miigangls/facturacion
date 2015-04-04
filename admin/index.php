<?php

/*=============================================
Front controller del sistema de facturación
=============================================*/

session_start();

require_once __DIR__.'/../app/config.php';
require_once __DIR__.'/../app/helpers.php';
require_once __DIR__.'/../app/models/User.php';
require_once __DIR__.'/../app/models/Client.php';
require_once __DIR__.'/../app/models/Product.php';
require_once __DIR__.'/../app/models/Invoice.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

/* Cierre de sesión */
if($page === 'logout'){
	session_destroy();
	redirect('index.php?page=login');
}

/* Procesar login */
$error = '';

if($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST'){

	$user = User::login(
		isset($_POST['email']) ? $_POST['email'] : '',
		isset($_POST['password']) ? $_POST['password'] : ''
	);

	if($user){

		$_SESSION['user_id'] = $user['id'];
		$_SESSION['user_name'] = $user['name'];

		redirect('index.php');

	}

	$error = 'Correo o contraseña incorrectos';

}

/* Login si no hay sesión */
if(empty($_SESSION['user_id'])){
	require __DIR__.'/views/login.php';
	exit;
}

/*--------- Acciones POST ---------*/

if($page === 'save_client' && $_SERVER['REQUEST_METHOD'] === 'POST'){

	Client::save($_POST, !empty($_POST['id']) ? $_POST['id'] : null);

	flash('ok', 'Cliente guardado');
	redirect('index.php?page=clients');

}

if($page === 'delete_client'){

	Client::delete($_GET['id']);

	flash('ok', 'Cliente eliminado');
	redirect('index.php?page=clients');

}

if($page === 'save_product' && $_SERVER['REQUEST_METHOD'] === 'POST'){

	Product::save($_POST, !empty($_POST['id']) ? $_POST['id'] : null);

	flash('ok', 'Producto guardado');
	redirect('index.php?page=products');

}

if($page === 'delete_product'){

	Product::delete($_GET['id']);

	flash('ok', 'Producto eliminado');
	redirect('index.php?page=products');

}

if($page === 'save_invoice' && $_SERVER['REQUEST_METHOD'] === 'POST'){

	$items = array();

	foreach($_POST['product_id'] as $i => $productId){

		$items[] = array(
			'product_id' => $productId,
			'quantity' => isset($_POST['quantity'][$i]) ? $_POST['quantity'][$i] : 0
		);

	}

	$invoiceId = Invoice::create($_POST['client_id'], $items);

	if(!$invoiceId){

		flash('error', 'No se pudo crear la factura: revisa el stock de los productos');
		redirect('index.php?page=new_invoice');

	}

	flash('ok', 'Factura creada');
	redirect('index.php?page=view_invoice&id='.$invoiceId);

}

if($page === 'delete_invoice'){

	Invoice::delete($_GET['id']);

	flash('ok', 'Factura eliminada');
	redirect('index.php?page=invoices');

}

/*--------- Vistas ---------*/

$pages = array('dashboard', 'clients', 'products', 'invoices', 'new_invoice', 'view_invoice');

if(!in_array($page, $pages)){
	$page = 'dashboard';
}

$ok = flash('ok');
$flashError = flash('error');

require __DIR__.'/views/header.php';
require __DIR__.'/views/'.$page.'.php';
require __DIR__.'/views/footer.php';
