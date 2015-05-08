<?php

require_once __DIR__.'/../db.php';

/*=============================================
Modelo de productos
=============================================*/

class Product{

	public static function all(){

		return DB::pdo()->query("SELECT * FROM products ORDER BY name ASC")->fetchAll();

	}

	public static function count(){

		return (int) DB::pdo()->query("SELECT COUNT(*) FROM products")->fetchColumn();

	}

	public static function find($id){

		$stmt = DB::pdo()->prepare("SELECT * FROM products WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->fetch();

	}

	public static function save($data, $id = null){

		$params = array(
			'code' => trim($data['code']),
			'name' => trim($data['name']),
			'price' => (float) $data['price'],
			'stock' => (int) $data['stock']
		);

		if($id){

			$params['id'] = $id;

			$stmt = DB::pdo()->prepare(
				"UPDATE products SET code = :code, name = :name, price = :price, stock = :stock
				 WHERE id = :id"
			);
			$stmt->execute($params);

			return $id;

		}

		$stmt = DB::pdo()->prepare(
			"INSERT INTO products (code, name, price, stock)
			 VALUES (:code, :name, :price, :stock)"
		);
		$stmt->execute($params);

		return DB::pdo()->lastInsertId();

	}

	/* Descuenta stock al facturar */
	public static function decreaseStock($id, $quantity){

		$stmt = DB::pdo()->prepare(
			"UPDATE products SET stock = stock - :qty WHERE id = :id AND stock >= :qty2"
		);
		$stmt->execute(array('qty' => $quantity, 'qty2' => $quantity, 'id' => $id));

		return $stmt->rowCount() > 0;

	}

	public static function delete($id){

		$stmt = DB::pdo()->prepare("DELETE FROM products WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->rowCount() > 0;

	}

}
