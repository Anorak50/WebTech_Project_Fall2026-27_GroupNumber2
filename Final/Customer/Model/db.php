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

    public function userExist($username, $email)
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

    public function createuser($name, $phone, $email, $username, $gender, $address, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, phone, email, username, gender, password_hash, role) VALUES (?, ?, ?, ?, ?, ?, 'customer')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $name, $phone, $email, $username, $gender, $hashpassword);
        $success = $stmt->execute();
        $userId = $this->conn->insert_id;
        $stmt->close();

        if($success)
            {
                $sql = "INSERT INTO customers (user_id, address) VALUES (?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("is", $userId, $address);
                $success = $stmt->execute();
                $stmt->close();
            }
        return $success;
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT user_id, name, username, password_hash FROM users WHERE username = ? AND role = 'customer'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        if($user && password_verify($Password, $user["password_hash"]))
            {
                return $user;
            }
        return null;
    }

    public function getCustomer($userId)
    {
        $sql = "SELECT u.name, u.username, u.email, u.phone, u.gender, c.address
                FROM users u JOIN customers c ON u.user_id = c.user_id
                WHERE u.user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $customer = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $customer;
    }

    // is the username or email used by someone else?
    public function userTaken($username, $email, $userId)
    {
        $sql = "SELECT user_id FROM users WHERE (username = ? OR email = ?) AND user_id != ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $username, $email, $userId);
        $stmt->execute();
        $stmt->store_result();
        $taken = $stmt->num_rows > 0;
        $stmt->close();
        return $taken;
    }

    public function updateCustomer($userId, $name, $phone, $email, $username, $gender, $address, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET name = ?, phone = ?, email = ?, username = ?, gender = ?, password_hash = ? WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssi", $name, $phone, $email, $username, $gender, $hashpassword, $userId);
        $success = $stmt->execute();
        $stmt->close();

        if($success)
            {
                $sql = "UPDATE customers SET address = ? WHERE user_id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $address, $userId);
                $success = $stmt->execute();
                $stmt->close();
            }
        return $success;
    }

    public function getCars()
    {
        $sql = "SELECT * FROM cars ORDER BY car_id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getCar($carId)
    {
        $sql = "SELECT * FROM cars WHERE car_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $carId);
        $stmt->execute();
        $car = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $car;
    }

    public function createBooking($customerId, $carId, $startDate, $endDate, $total)
    {
        $sql = "INSERT INTO bookings (customer_id, car_id, booking_date, start_date, end_date, total_amount) VALUES (?, ?, CURDATE(), ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iissd", $customerId, $carId, $startDate, $endDate, $total);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getBookings($customerId)
    {
        $sql = "SELECT c.name, b.start_date, b.end_date, b.total_amount, b.status
                FROM bookings b JOIN cars c ON b.car_id = c.car_id
                WHERE b.customer_id = ? ORDER BY b.booking_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $customerId);
        $stmt->execute();
        $bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $bookings;
    }
}
?>
