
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

    // Register new admin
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

    // Login existing admin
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

    //show overall info
    public function getDashboardStats()
    {
        $sql = "SELECT
                (SELECT COUNT(*) FROM users) AS total_users,
                (SELECT COUNT(*) FROM cars) AS total_cars,
                (SELECT COUNT(*) FROM bookings) AS total_bookings,
                (SELECT COALESCE(SUM(total_amount), 0) FROM bookings) AS total_revenue";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }
    //show users 
    public function getAllUsers()
    {
        $sql = "SELECT name, email, phone, role, status
            FROM users
            ORDER BY user_id ASC";
        $result = $this->conn->query($sql);
        $users = [];
        while($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }

    //add new user by admin
    public function addAdminUser($addUserName, $addUserEmail, $addUserPhone, $addUserAge, $addUserGender, $addUserRole, $addUserPassword, $addUserStatus)
    {
        $hashpassword = password_hash($addUserPassword, PASSWORD_DEFAULT);
        $query1complete = $query2complete = "";
        $sql = "INSERT INTO users (name, email, phone, age, gender, password_hash, role, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sssissss",
            $addUserName,
            $addUserEmail,
            $addUserPhone,
            $addUserAge,
            $addUserGender,
            $hashpassword,
            $addUserRole,
            $addUserStatus
        );

        $query1complete = $stmt->execute();
        $userId = $this->conn->insert_id;
        $stmt->close();


        if($addUserRole == "admin")
        {
            $department = "Unassigned";
            $sql = "INSERT INTO admins (user_id, department) VALUES (?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("is", $userId, $department);
            $query2complete = $stmt->execute();
            $stmt->close();
        }
        else if ($addUserRole == "manager")
        {
            $experience = 0;
            $sql = "INSERT INTO managers (user_id, experience_years) VALUES (?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ii", $userId, $experience);
            $query2complete = $stmt->execute();
            $stmt->close();
        }
        else if ($addUserRole == "driver")
        {
            $licenseType = "Pending";
            $licenseNo = "PENDING-" . $userId;
            $experience = 0;
            $city = "Unassigned";
            $sql = "INSERT INTO drivers
                    (user_id, license_type, license_no, experience_years, city)
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("issis", $userId, $licenseType, $licenseNo, $experience, $city);
            $query2complete = $stmt->execute();
            $stmt->close();
        }
        else if ($addUserRole == "customer")
        {
            $address = "Not provided";
            $sql = "INSERT INTO customers (user_id, address) VALUES (?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("is", $userId, $address);
            $query2complete = $stmt->execute();
            $stmt->close();
        }
        
        return $query1complete && $query2complete;
    }

    //get user by id
    public function getUserById($userId)
    {
        $sql = "SELECT user_id, name, email, phone, age, gender, role, status
            FROM users
            WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }

    //get user by email
    public function getUserByEmail($email)
    {
        $sql = "SELECT user_id, name, email, phone, age, gender, role, status
            FROM users
            WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }



    //update user information and role(extended code for edit)
    public function editAdminUser($userId, $name, $email, $phone, $age, $gender, $role, $status, $password)
    {
    $this->conn->begin_transaction();

        try {
        $sql = "SELECT role FROM users WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user) {
            throw new Exception("User not found.");
        }

        $oldRole = strtolower($user["role"]);
        $role = strtolower(trim($role));

        // Check whether the email belongs to another user
        $sql = "SELECT user_id FROM users
                WHERE email = ? AND user_id != ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $email, $userId);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception("Email already exists.");
        }

        $stmt->close();

        // Update users table
        if ($password != "") {
            $hashpassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "UPDATE users
                    SET name=?, email=?, phone=?, age=?,
                        gender=?, role=?, status=?, password_hash=?
                    WHERE user_id=?";

            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param(
                "sssissssi",
                $name,
                $email,
                $phone,
                $age,
                $gender,
                $role,
                $status,
                $hashpassword,
                $userId
            );
        } else {
            $sql = "UPDATE users
                    SET name=?, email=?, phone=?, age=?,
                        gender=?, role=?, status=?
                    WHERE user_id=?";

            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param(
                "sssisssi",
                $name,
                $email,
                $phone,
                $age,
                $gender,
                $role,
                $status,
                $userId
            );
        }

        $stmt->execute();
        $stmt->close();

        // change role-specific when role is changed
        if ($oldRole != $role) {
            // Delete the previous role-specific record
            $oldTables = [
                "admin" => "admins",
                "manager" => "managers",
                "driver" => "drivers",
                "customer" => "customers"
            ];

            $newTables = [
                "admin" => "admins",
                "manager" => "managers",
                "driver" => "drivers",
                "customer" => "customers"
            ];

            if (!isset($oldTables[$oldRole]) || !isset($newTables[$role])) {
                throw new Exception("Invalid user role.");
            }

            $oldTable = $oldTables[$oldRole];

            $sql = "DELETE FROM $oldTable WHERE user_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();

            // Insert the new role-specific record
            if ($role == "admin") {

                $department = "Unassigned";

                $sql = "INSERT INTO admins (user_id, department)
                        VALUES (?, ?)";

                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("is", $userId, $department);
            }

            else if ($role == "manager") {

                $experience = 0;

                $sql = "INSERT INTO managers (user_id, experience_years)
                        VALUES (?, ?)";

                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("ii", $userId, $experience);
            }

            else if ($role == "driver") {

                $licenseType = "Pending";
                $licenseNo = "PENDING-" . $userId;
                $experience = 0;
                $city = "Unassigned";

                $sql = "INSERT INTO drivers
                        (user_id, license_type, license_no,
                         experience_years, city)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param(
                    "issis",
                    $userId,
                    $licenseType,
                    $licenseNo,
                    $experience,
                    $city
                );
            }

            else if ($role == "customer") {

                $address = "Not provided";

                $sql = "INSERT INTO customers (user_id, address)
                        VALUES (?, ?)";

                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("is", $userId, $address);
            }

            $stmt->execute();
            $stmt->close();
        }

        $this->conn->commit();
        return true;

       }
       catch (Exception $e)
       {

        $this->conn->rollback();
        throw $e;
       }
    }



    //branches code

    public function addBranch($branchName, $branchCity)
    {
        $sql = "INSERT INTO branches (name, city) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $branchName, $branchCity);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function getBranchById($branchId)
    {
        $sql = "SELECT branch_id, name, city FROM branches WHERE branch_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $branchId);
        $stmt->execute();
        $result = $stmt->get_result();
        $branch = $result->fetch_assoc();
        $stmt->close();
        return $branch;
    }


    public function updateBranch($branchId, $branchName, $branchCity)
    {
        $sql = "UPDATE branches SET name = ?, city = ? WHERE branch_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $branchName, $branchCity, $branchId);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function getFilteredBookings($status, $fromDate, $toDate)
    {
        $sql = "SELECT
                b.booking_id,
                u.name AS customer_name,
                c.name AS car_name,
                br.name AS branch_name,
                b.booking_date,
                b.total_amount,
                b.status

            FROM bookings b

            JOIN customers cu ON b.customer_id = cu.user_id
            JOIN users u ON cu.user_id = u.user_id
            JOIN cars c ON b.car_id = c.car_id
            LEFT JOIN branches br ON c.branch_id = br.branch_id

            WHERE (? = '' OR b.status = ?)
            AND (? = '' OR b.booking_date >= ?)
            AND (? = '' OR b.booking_date <= ?)

            ORDER BY b.booking_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssss",
            $status,
            $status,
            $fromDate,
            $fromDate,
            $toDate,
            $toDate);

        $stmt->execute();
        $result = $stmt->get_result();
        $bookings = [];
        while ($row = $result->fetch_assoc())
        {
            $bookings[] = $row;
        }
        $stmt->close();
        return $bookings;
    }

    public function getAllBranches()
    {
        $sql = "SELECT
                b.branch_id,
                b.name,
                b.city,
                COUNT(c.car_id) AS total_cars
            FROM branches b
            LEFT JOIN cars c ON b.branch_id = c.branch_id
            GROUP BY b.branch_id, b.name, b.city
            ORDER BY b.branch_id ASC";
        $result = $this->conn->query($sql);
        $branches = [];
        while ($row = $result->fetch_assoc())
        {
            $branches[] = $row;
        }
        return $branches;
    }

}
?>
