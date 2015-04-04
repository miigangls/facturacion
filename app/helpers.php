<?php

/*=============================================
Helpers varios
=============================================*/

function e($text){
	return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function redirect($url){
	header('Location: '.$url);
	exit;
}

function flash($key, $value = null){

	if($value === null){
		$message = isset($_SESSION['flash'][$key]) ? $_SESSION['flash'][$key] : '';
		unset($_SESSION['flash'][$key]);
		return $message;
	}

	$_SESSION['flash'][$key] = $value;

}

/* Formato de moneda colombiana estilo 2015 */
function money($value){
	return '$ '.number_format($value, 0, ',', '.');
}
