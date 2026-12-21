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

    public function getBranches()
    {
        $sql = "SELECT branch_id, name, city FROM branches";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while($row = $result->fetch_assoc())
        {
            $rows[] = $row;
        }
        $stmt->close();

        return $rows;
    }

    public function getBranchName($branchId)
    {
        $sql = "SELECT name, city FROM branches WHERE branch_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $branchId);
        $stmt->execute();
        $result = $stmt->get_result();
        $branch = $result->fetch_assoc();
        $stmt->close();

        if($branch)
        {
            return $branch["name"] . ", " . $branch["city"];
        }
        return "";
    }

    public function getCars()
    {
        $sql = "SELECT car_id, branch_id, name, type, seats, price_per_day, status, image_path FROM cars";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while($row = $result->fetch_assoc())
        {
            $rows[] = $row;
        }
        $stmt->close();

        return $rows;
    }

    public function getCarsByBranch($branchId)
    {
        $sql = "SELECT car_id, branch_id, name, type, seats, price_per_day, status, image_path FROM cars WHERE branch_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $branchId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while($row = $result->fetch_assoc())
        {
            $rows[] = $row;
        }
        $stmt->close();

        return $rows;
    }

    public function isCarBooked($carId, $pickupDate, $returnDate)
    {
        $sql = "SELECT booking_id FROM bookings WHERE car_id = ? AND status IN ('Approved', 'Started') AND start_date <= ? AND end_date >= ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iss", $carId, $returnDate, $pickupDate);
        $stmt->execute();
        $stmt->store_result();
        $booked = $stmt->num_rows > 0;
        $stmt->close();

        return $booked;
    }


}
?>