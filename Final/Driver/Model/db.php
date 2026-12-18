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

    public function driverExists($username, $email)
    {
        $sql = "SELECT user_id FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function emailExists($email, $username)
    {
        $sql = "SELECT user_id FROM users WHERE email = ? AND username != ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();

        $exists = $stmt->num_rows > 0;

        $stmt->close();

        return $exists;

    }

    public function licenseExists($licenseNumber)
    {
        $sql = "SELECT user_id FROM drivers WHERE license_no = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $licenseNumber);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function createDriver($name, $email, $phone, $age, $gender, $licenseType, $licenseNumber, $experience, $city, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $role="driver";
        $sql = "INSERT INTO users(name, username, email, phone, age, gender, password_hash, role)VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssisss", $name, $username, $email, $phone, $age, $gender, $hashpassword, $role);
        $success = $stmt->execute();
        $stmt->close();
        
        if(!$success)
        {
            return false;
        }

        $userid=$this->conn->insert_id;

        $sql = "INSERT INTO drivers(user_id, license_type, license_no, experience_years, city)VALUES (?, ?, ?, ?, ?)";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("issis", $userid, $licenseType, $licenseNumber, $experience, $city);
        $success=$stmt->execute();
        $stmt->close();

        return $success;

    }

    public function loginDriver($username, $password)
    {   
        $role="driver";
        $sql = "SELECT user_id, name, username, password_hash FROM users WHERE username = ? AND role =?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $role);
        $stmt->execute();
        $result = $stmt->get_result();
        $driver = $result->fetch_assoc();
        $stmt->close();

        if($driver && password_verify($password, $driver["password_hash"]))
        {
            unset($driver["password_hash"]); 
            return $driver;
        }
        return null;
    }

    public function editDriver($name, $email, $phone, $age, $gender, $licenseType, $username)
    {
        $sql = "UPDATE users SET name=?, email=?, phone=?, age=?, gender=? where username=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssiss", $name, $email, $phone, $age, $gender, $username);
        $success = $stmt->execute();
        $stmt->close();
        
        if(!$success)
        {
            return false;
        }

        $sql = "UPDATE drivers SET license_type=? where user_id = (SELECT user_id FROM users WHERE username=?)";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param("ss", $licenseType, $username);
        $success=$stmt->execute();
        $stmt->close();

        return $success;
    }

    public function changePass($password, $username)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password_hash=? where username=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $hashpassword, $username);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    public function sendleaveRequest($userId, $leaveType, $leaveDate, $duration, $reason)
    {
        $sql = "INSERT INTO leaves(driver_id, leave_type, leave_date, duration, reason)VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issss", $userId, $leaveType, $leaveDate, $duration, $reason);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


}
?>