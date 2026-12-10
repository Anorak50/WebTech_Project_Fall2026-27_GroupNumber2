<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "wayfare";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
        {
            die("database connection failed " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }

    public function driverExists($username, $email, $licenseNumber)
    {
        $sql = "SELECT id FROM driver WHERE username = ? OR email = ? OR license_number = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $licenseNumber);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createDriver($name, $email, $phone, $age, $gender, $licenseType, $licenseNumber, $experience, $city, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO driver(name, email, phone, age, gender, license_type, license_number,experience, preferred_city, username, password)VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssisssisss", $name, $email, $phone, $age, $gender, $licenseType, $licenseNumber, $experience, $city, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginDriver($username, $password)
    {
        $sql = "SELECT id, name, username, password FROM driver WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $driver = $result->fetch_assoc();
        $stmt->close();

        if($driver && password_verify($password, $driver["password"]))
        {
            unset($driver["password"]); 
            return $driver;
        }
        return null;
    }
}
?>