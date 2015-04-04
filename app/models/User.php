<?php

require_once __DIR__.'/../db.php';

/*=============================================
Modelo de usuarios del sistema
=============================================*/

class User{

	public static function findByEmail($email){

		$stmt = DB::pdo()->prepare("SELECT * FROM users WHERE email = :email");
		$stmt->execute(array('email' => $email));

		return $stmt->fetch();

	}

	public static function login($email, $password){

		$user = self::findByEmail(trim($email));

		if(!$user || !password_verify($password, $user['password'])){
			return false;
		}

		unset($user['password']);

		return $user;

	}

}
