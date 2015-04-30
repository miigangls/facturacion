<?php

require_once __DIR__.'/../db.php';

/*=============================================
Modelo de clientes
=============================================*/

class Client{

	public static function all(){

		return DB::pdo()->query("SELECT * FROM clients ORDER BY name ASC")->fetchAll();

	}

	public static function search($q){

		$stmt = DB::pdo()->prepare(
			"SELECT * FROM clients WHERE name LIKE :q ORDER BY name ASC"
		);
		$stmt->execute(array('q' => '%'.$q.'%'));

		return $stmt->fetchAll();

	}

	public static function count(){

		return (int) DB::pdo()->query("SELECT COUNT(*) FROM clients")->fetchColumn();

	}

	public static function find($id){

		$stmt = DB::pdo()->prepare("SELECT * FROM clients WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->fetch();

	}

	public static function save($data, $id = null){

		if($id){

			$stmt = DB::pdo()->prepare(
				"UPDATE clients SET name = :name, document = :document, email = :email, phone = :phone
				 WHERE id = :id"
			);
			$stmt->execute(array(
				'name' => trim($data['name']),
				'document' => trim($data['document']),
				'email' => trim($data['email']),
				'phone' => trim($data['phone']),
				'id' => $id
			));

			return $id;

		}

		$stmt = DB::pdo()->prepare(
			"INSERT INTO clients (name, document, email, phone)
			 VALUES (:name, :document, :email, :phone)"
		);
		$stmt->execute(array(
			'name' => trim($data['name']),
			'document' => trim($data['document']),
			'email' => trim($data['email']),
			'phone' => trim($data['phone'])
		));

		return DB::pdo()->lastInsertId();

	}

	public static function delete($id){

		$stmt = DB::pdo()->prepare("DELETE FROM clients WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->rowCount() > 0;

	}

}
