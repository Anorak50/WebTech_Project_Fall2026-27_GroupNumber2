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
        $sql = "SELECT user_id, name, username, password_hash FROM users WHERE username = ? AND role =? AND status = 'active'";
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

    public function getProfile($userId)
    {
        $sql = "SELECT name, email, phone, age, gender FROM users WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $profile = $result->fetch_assoc();
        $stmt->close();

        $sql = "SELECT license_type FROM drivers WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $driver = $result->fetch_assoc();
        $stmt->close();

        $profile["license_type"] = $driver["license_type"];

        return $profile;
    }

    public function getLeaves($driverId)
    {
        $sql = "SELECT leave_date, leave_type, duration, reason, status FROM leaves WHERE driver_id = ? ORDER BY leave_date DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $driverId);
        $stmt->execute();
        $result = $stmt->get_result();
        $leaves = [];
        while($row = $result->fetch_assoc())
        {
            $leaves[] = $row;
        }
        $stmt->close();

        return $leaves;
    }

    public function getCarName($carId)
    {
        $sql = "SELECT name FROM cars WHERE car_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $carId);
        $stmt->execute();
        $result = $stmt->get_result();
        $car = $result->fetch_assoc();
        $stmt->close();

        return $car["name"];
    }

    public function getUserName($userId)
    {
        $sql = "SELECT name FROM users WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        return $user["name"];
    }

    public function getTrips($driverId)
    {
        $sql = "SELECT booking_id, car_id, customer_id, start_date, end_date, total_amount, status FROM bookings WHERE driver_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $driverId);
        $stmt->execute();
        $result = $stmt->get_result();
        $trips = [];
        while($row = $result->fetch_assoc())
        {
            $trips[] = $row;
        }
        $stmt->close();

        for($i = 0; $i < count($trips); $i++)
        {
            $trips[$i]["car_name"] = $this->getCarName($trips[$i]["car_id"]);
            $trips[$i]["customer_name"] = $this->getUserName($trips[$i]["customer_id"]);
        }

        return $trips;
    }
    
    public function startTrip($bookingId, $driverId)
    {
        $sql = "UPDATE bookings SET status='Started' where booking_id=? AND driver_id=? AND status='Approved'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $bookingId, $driverId);
        $stmt->execute();
        $success = $stmt->affected_rows > 0;
        $stmt->close();

        return $success;
    }

    public function completeTrip($bookingId, $driverId)
    {
        $sql = "UPDATE bookings SET status='Completed' where booking_id=? AND driver_id=? AND status='Started'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $bookingId, $driverId);
        $stmt->execute();
        $success = $stmt->affected_rows > 0;
        $stmt->close();

        return $success;
    }

    public function declineTrip($bookingId, $driverId)
    {
        $sql = "UPDATE bookings SET driver_id=NULL where booking_id=? AND driver_id=? AND status='Approved'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $bookingId, $driverId);
        $stmt->execute();
        $success = $stmt->affected_rows > 0;
        $stmt->close();

        return $success;
    }


}
?>