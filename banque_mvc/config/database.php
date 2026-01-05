<?php
class database {
private $host = "localhost";
private $db_name = "bank";
private $username = "root";
private $password = "";
private $conn;

//constructor

public function __construct(){
    $this->conn = null;
    try{
        $dsn = "mysql:host=" . $this->host . ";db_name=" . $this->db_name;
        $this->conn = new PDO($dsn, $this->username, $this->password);
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
    } catch(PDOException $e) {
        echo "Connection error: " . $e->getMessage();
    }
}

public function getConnection(){
    return $this->conn;
}
public function closeConnection(){
    $this->conn = null;
}
}


?>








<?php
class DB{
    private static $instance = null;
    private PDO $conn;

    private function __construct(){
        this->conn = new PDO("mysql:host=localhost;dbname=livecode;charset=utf8","root","");
        this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    }

    public static function getInstance(){
        if(self::$instance === null){
            self::$instance =  new DB;
        }
        return self::$instance;
    }

    public function getConnection() :PDO {
        return this->conn;
    }
}
$conn = DB::getInstance()->getConnection();
?>

























<?php
class DB {
  private static $instance = null;
  private PDO $conn;


  private function __construct(){
    $this->conn = new PDO("mysql:host=localhost;dbname=liveccode;charset=utf8","root","");
    $this->conn->setAtrribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
  }

  public static function getInstance(){
    if(self::$instance === null){
        self::$instance = new DB;
    }
    return self::$instance;
  }

  public function getConnection() :PDO {
    return this->conn;
  }

}

$pdo = DB::getInstance()->getConnection();
?>



class db{
private static $instance = null ;
private PDO $conn;

private function __construct(){
    $this->conn = new PDO("mysql:host=localhost;dbname=livecode;charset=utf8","root","");
    $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}

public static function getInstance (){
    if(self::$instance === null){
        self::instance = new db();
    }
    return self::$instance;
}

public function getConnection(){
    return $this->conn;
}





}


$pdo = db::getInstance->getConnction;
$pdo2 = db::getInstance->getConnection();
var_dump($pdo === $pdo2);
$conn = $pdo->getConnection;






























