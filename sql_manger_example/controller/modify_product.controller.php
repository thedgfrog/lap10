<?php
// session_start();
require_once("../controller/db.controller.php");
require_once("../model/product.model.php");
require_once("../model/category.model.php");
class Controller{
   private $conn;

   public function __construct() {
        $db=new Database();
        $this->conn=$db->connection();
        }
        public function getAll(){
    $stmt = $this->conn->prepare("SELECT * FROM product");
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $product = [];
    foreach ($data as $row){
        $product[] = new Product(
            $row['product_id'],
            $row['product_name'],
            $row['category_id'],
            $row['price']
        );
    }
    return $product;
}
        public function search($name="", $cat="", $min=0, $max=9999999){
    $sql = "SELECT * FROM product WHERE 1=1";
    if(!empty($name)) $sql .= " AND product_name LIKE :name";
    if(!empty($cat)) $sql .= " AND category_id = :cat";
    $sql .= " AND price BETWEEN :min AND :max";

    $stmt = $this->conn->prepare($sql);

    if(!empty($name)) $stmt->bindValue(':name', "%$name%");
    if(!empty($cat)) $stmt->bindValue(':cat', $cat);
    $stmt->bindValue(':min', $min, PDO::PARAM_INT);
    $stmt->bindValue(':max', $max, PDO::PARAM_INT);

    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $products = [];
    foreach ($data as $row) {
        $products[] = new Product(
            $row['product_id'],
            $row['product_name'],
            $row['category_name'],
            $row['price']
        );
    }
    return $products;
}

       












   }




?>