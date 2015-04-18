<?php

require_once __DIR__.'/../db.php';
require_once __DIR__.'/Product.php';

/*=============================================
Modelo de facturas y sus ítems
=============================================*/

class Invoice{

	public static function all(){

		return DB::pdo()->query(
			"SELECT i.*, c.name AS client_name
			 FROM invoices i
			 INNER JOIN clients c ON c.id = i.client_id
			 ORDER BY i.id DESC"
		)->fetchAll();

	}

	public static function find($id){

		$stmt = DB::pdo()->prepare(
			"SELECT i.*, c.name AS client_name, c.document AS client_document,
			        c.email AS client_email, c.phone AS client_phone
			 FROM invoices i
			 INNER JOIN clients c ON c.id = i.client_id
			 WHERE i.id = :id"
		);
		$stmt->execute(array('id' => $id));

		return $stmt->fetch();

	}

	public static function items($id){

		$stmt = DB::pdo()->prepare(
			"SELECT it.*, p.name AS product_name, p.code AS product_code
			 FROM invoice_items it
			 INNER JOIN products p ON p.id = it.product_id
			 WHERE it.invoice_id = :id"
		);
		$stmt->execute(array('id' => $id));

		return $stmt->fetchAll();

	}

	public static function nextNumber(){

		$count = (int) DB::pdo()->query("SELECT COUNT(*) FROM invoices")->fetchColumn();

		return 'FAC-'.str_pad($count + 1, 5, '0', STR_PAD_LEFT);

	}

	/* Crea la factura con sus ítems y descuenta el stock */
	public static function create($clientId, $items){

		$pdo = DB::pdo();

		$total = 0;
		$valid = array();

		foreach($items as $item){

			if(empty($item['product_id']) || (int) $item['quantity'] <= 0){
				continue;
			}

			$product = Product::find($item['product_id']);

			if(!$product || (int) $product['stock'] < (int) $item['quantity']){
				return false;
			}

			$subtotal = $product['price'] * (int) $item['quantity'];

			$valid[] = array(
				'product_id' => $product['id'],
				'quantity' => (int) $item['quantity'],
				'price' => $product['price'],
				'subtotal' => $subtotal
			);

			$total += $subtotal;

		}

		if(empty($valid)){
			return false;
		}

		$pdo->beginTransaction();

		$stmt = $pdo->prepare(
			"INSERT INTO invoices (number, client_id, date, total)
			 VALUES (:number, :client_id, :date, :total)"
		);
		$stmt->execute(array(
			'number' => self::nextNumber(),
			'client_id' => $clientId,
			'date' => date('Y-m-d'),
			'total' => $total
		));

		$invoiceId = $pdo->lastInsertId();

		foreach($valid as $item){

			$stmt = $pdo->prepare(
				"INSERT INTO invoice_items (invoice_id, product_id, quantity, price, subtotal)
				 VALUES (:invoice_id, :product_id, :quantity, :price, :subtotal)"
			);
			$stmt->execute(array(
				'invoice_id' => $invoiceId,
				'product_id' => $item['product_id'],
				'quantity' => $item['quantity'],
				'price' => $item['price'],
				'subtotal' => $item['subtotal']
			));

			Product::decreaseStock($item['product_id'], $item['quantity']);

		}

		$pdo->commit();

		return $invoiceId;

	}

	public static function delete($id){

		$pdo = DB::pdo();

		$pdo->prepare("DELETE FROM invoice_items WHERE invoice_id = :id")->execute(array('id' => $id));

		$stmt = $pdo->prepare("DELETE FROM invoices WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->rowCount() > 0;

	}

	/* Totales para el dashboard */
	public static function stats(){

		$pdo = DB::pdo();

		return array(
			'total_invoices' => (int) $pdo->query("SELECT COUNT(*) FROM invoices")->fetchColumn(),
			'total_sales' => (float) $pdo->query("SELECT COALESCE(SUM(total), 0) FROM invoices")->fetchColumn(),
			'low_stock' => $pdo->query("SELECT * FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 5")->fetchAll()
		);

	}

}
