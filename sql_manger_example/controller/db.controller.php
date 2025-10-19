<?php
class Database{
    private $dsn = "mysql:host=localhost;dbname=product_filter";
    private $username = "root";
    private $pass = "12345";
    public $conn;

    public function connection() {
        try {
            $this->conn = new PDO($this->dsn, $this->username, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch(PDOException $e){
            die("Lỗi kết nối PDO: " . $e->getMessage());
        }
    }
}

// $dsn="mysql:host=localhost;dbname=product_filter";
// $username="root";
// $pass="12345";
// $db=new Database();
// $db->connection($dsn,$username,$pass);

?>

