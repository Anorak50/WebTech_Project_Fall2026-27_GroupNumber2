
<?php
class Database {

    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "admin";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );

        if($this->conn->connect_error)
        {
            die("Database connection failed: " . $this->conn->connect_error);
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

    public function userExist($email)
    {
        $sql = "SELECT UID FROM users WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();

        return $exist;
    }

    // Register new user
    public function createuser($Name, $Email, $Phone, $Age, $Gender, $Department, $Password)
    {
        $hashpassword = password_hash($Password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, phone, age, gender, dept, pass)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sssisss",
            $Name,
            $Email,
            $Phone,
            $Age,
            $Gender,
            $Department,
            $hashpassword
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    // Login existing user
    public function loginUser($Email, $Password)
    {
        $sql = "SELECT UID AS id, name, pass AS password
                FROM users WHERE email = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $Email);

        $stmt->execute();

        $result = $stmt->get_result();

        $user = $result->fetch_assoc();

        $stmt->close();

        if($user && password_verify($Password, $user["password"]))
        {
            return $user;
        }

        return null;
    }
}
?>
