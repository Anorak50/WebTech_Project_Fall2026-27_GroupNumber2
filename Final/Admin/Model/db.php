
<?php
class Database {

    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "wayfare";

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
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);  // Enable error reporting for mysqli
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
        $sql = "SELECT user_id FROM users WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();

        return $exist;
    }

    // Register new user
    public function createAdmin($Name, $Email, $Phone, $Age, $Gender, $Department, $Password)
    {
        $hashpassword = password_hash($Password, PASSWORD_DEFAULT);
        $query1complete = $query2complete = "";

        $sql = "INSERT INTO users (name, email, phone, age, gender, password_hash, role)
                VALUES (?, ?, ?, ?, ?, ?, 'admin')";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sssiss",
            $Name,
            $Email,
            $Phone,
            $Age,
            $Gender,
            $hashpassword
        );
        $query1complete = $stmt->execute();
        $userId = $this->conn->insert_id;
        $stmt->close();

        $sql = "INSERT INTO admins (user_id, department) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("is", $userId, $Department);
        $query2complete = $stmt->execute();
        $stmt->close();


        return $query1complete && $query2complete;
    }

    // Login existing user
    public function loginAdmin($Email, $Password)
    {
        $sql = "SELECT u.user_id, u.name, u.password_hash, u.status
                FROM users u
                JOIN admins a ON a.user_id = u.user_id
                WHERE u.email = ? AND u.role = 'admin'";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $Email);

        $stmt->execute();

        $result = $stmt->get_result();

        $admin = $result->fetch_assoc();

        $stmt->close();

        if($admin && password_verify($Password, $admin["password_hash"]))
        {
            return $admin;
        }

        return null;
    }
}
?>
