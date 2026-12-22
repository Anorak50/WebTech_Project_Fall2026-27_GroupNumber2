<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "wayfare";
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("Database connection failed: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    // Seed default branches once if the branches table is empty
    public function ensureDefaultBranches(): void
    {
        $res = $this->conn->query("SELECT COUNT(*) AS total FROM branches");
        if ($res) {
            $row = $res->fetch_assoc();
            $res->free();
            if ((int)($row["total"] ?? 0) === 0) {
                $this->conn->query(
                    "INSERT INTO branches (name, city) VALUES
                     ('Airport Branch', 'Dhaka'),
                     ('Downtown Branch', 'Chattogram'),
                     ('Lake Branch', 'Sylhet')"
                );
            }
        }
    }

    public function getAllBranches(): array
    {
        $this->ensureDefaultBranches();
        $branches = [];
        $res = $this->conn->query("SELECT branch_id, name, city FROM branches ORDER BY branch_id ASC");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $branches[] = $row;
            }
            $res->free();
        }
        return $branches;
    }

    public function branchExists(int $branchId): bool
    {
        $sql = "SELECT branch_id FROM branches WHERE branch_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $branchId);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function emailExists(string $email, ?int $excludeUserId = null): bool
    {
        if ($excludeUserId !== null) {
            $sql = "SELECT user_id FROM users WHERE email = ? AND user_id != ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $email, $excludeUserId);
        } else {
            $sql = "SELECT user_id FROM users WHERE email = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $email);
        }
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function createManager(
        string $name,
        string $email,
        string $phone,
        int $age,
        string $gender,
        int $branchId,
        int $experienceYears,
        string $password
    ): bool {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $role = "manager";
        $status = "active";

        $this->conn->begin_transaction();
        try {
            // username is NULL for managers so UNIQUE allows multiple non-customer rows
            $sqlUser = "INSERT INTO users (name, username, email, phone, age, gender, password_hash, role, status)
                        VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?)";
            $stmtUser = $this->conn->prepare($sqlUser);
            $stmtUser->bind_param(
                "sssissss",
                $name,
                $email,
                $phone,
                $age,
                $gender,
                $passwordHash,
                $role,
                $status
            );
            $stmtUser->execute();
            $userId = (int)$this->conn->insert_id;
            $stmtUser->close();

            $sqlMgr = "INSERT INTO managers (user_id, branch_id, experience_years) VALUES (?, ?, ?)";
            $stmtMgr = $this->conn->prepare($sqlMgr);
            $stmtMgr->bind_param("iii", $userId, $branchId, $experienceYears);
            $stmtMgr->execute();
            $stmtMgr->close();

            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            $this->conn->rollback();
            return false;
        }
    }

    public function loginManager(string $email, string $password): array
    {
        $sql = "SELECT u.user_id, u.name, u.email, u.password_hash, u.role, u.status, m.branch_id
                FROM users u
                LEFT JOIN managers m ON u.user_id = m.user_id
                WHERE u.email = ?
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$user || !password_verify($password, $user["password_hash"])) {
            return ["ok" => false, "error" => "Invalid email or password"];
        }
        if ($user["role"] !== "manager") {
            return ["ok" => false, "error" => "This account is not a manager account"];
        }
        if ($user["status"] !== "active") {
            return ["ok" => false, "error" => "This account is not active"];
        }

        unset($user["password_hash"]);
        return ["ok" => true, "user" => $user];
    }

    public function getManagerProfile(int $userId): ?array
    {
        $sql = "SELECT u.user_id, u.name, u.email, u.phone, u.age, u.gender, u.role, u.status,
                       m.branch_id, m.experience_years, b.name AS branch_name, b.city AS branch_city
                FROM users u
                LEFT JOIN managers m ON u.user_id = m.user_id
                LEFT JOIN branches b ON m.branch_id = b.branch_id
                WHERE u.user_id = ? AND u.role = 'manager'
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function updateManagerProfile(
        int $userId,
        string $name,
        string $email,
        string $phone,
        int $age,
        string $gender,
        int $branchId,
        int $experienceYears,
        ?string $newPassword = null
    ): bool {
        $this->conn->begin_transaction();
        try {
            if ($newPassword !== null && $newPassword !== "") {
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                $sqlUser = "UPDATE users
                            SET name = ?, email = ?, phone = ?, age = ?, gender = ?, password_hash = ?
                            WHERE user_id = ? AND role = 'manager'";
                $stmtUser = $this->conn->prepare($sqlUser);
                $stmtUser->bind_param("sssissi", $name, $email, $phone, $age, $gender, $hash, $userId);
            } else {
                $sqlUser = "UPDATE users
                            SET name = ?, email = ?, phone = ?, age = ?, gender = ?
                            WHERE user_id = ? AND role = 'manager'";
                $stmtUser = $this->conn->prepare($sqlUser);
                $stmtUser->bind_param("sssisi", $name, $email, $phone, $age, $gender, $userId);
            }
            $stmtUser->execute();
            $stmtUser->close();

            $sqlMgr = "INSERT INTO managers (user_id, branch_id, experience_years)
                       VALUES (?, ?, ?)
                       ON DUPLICATE KEY UPDATE
                         branch_id = VALUES(branch_id),
                         experience_years = VALUES(experience_years)";
            $stmtMgr = $this->conn->prepare($sqlMgr);
            $stmtMgr->bind_param("iii", $userId, $branchId, $experienceYears);
            $stmtMgr->execute();
            $stmtMgr->close();

            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            $this->conn->rollback();
            return false;
        }
    }

    // ================= Fleet Management =================

    public function getFleetStats(): array
    {
        $stats = [
            "total" => 0,
            "available" => 0,
            "booked" => 0,
            "maintenance" => 0
        ];
        $sql = "SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN status = 'Available' THEN 1 ELSE 0 END) AS available,
                    SUM(CASE WHEN status = 'Booked' THEN 1 ELSE 0 END) AS booked,
                    SUM(CASE WHEN status = 'Maintenance' THEN 1 ELSE 0 END) AS maintenance
                FROM cars";
        $res = $this->conn->query($sql);
        if ($res) {
            $row = $res->fetch_assoc();
            $res->free();
            if ($row) {
                $stats["total"] = (int)($row["total"] ?? 0);
                $stats["available"] = (int)($row["available"] ?? 0);
                $stats["booked"] = (int)($row["booked"] ?? 0);
                $stats["maintenance"] = (int)($row["maintenance"] ?? 0);
            }
        }
        return $stats;
    }

    public function getCars(string $search = ""): array
    {
        $cars = [];
        if ($search !== "") {
            $like = "%" . $search . "%";
            $sql = "SELECT c.car_id, c.branch_id, c.name, c.type, c.seats, c.price_per_day, c.status, c.image_path,
                           b.name AS branch_name, b.city AS branch_city
                    FROM cars c
                    LEFT JOIN branches b ON c.branch_id = b.branch_id
                    WHERE c.name LIKE ?
                    ORDER BY c.car_id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $like);
        } else {
            $sql = "SELECT c.car_id, c.branch_id, c.name, c.type, c.seats, c.price_per_day, c.status, c.image_path,
                           b.name AS branch_name, b.city AS branch_city
                    FROM cars c
                    LEFT JOIN branches b ON c.branch_id = b.branch_id
                    ORDER BY c.car_id DESC";
            $stmt = $this->conn->prepare($sql);
        }
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $cars[] = $row;
        }
        $stmt->close();
        return $cars;
    }

    public function getCarById(int $carId): ?array
    {
        $sql = "SELECT car_id, branch_id, name, type, seats, price_per_day, status, image_path
                FROM cars WHERE car_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $carId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function addCar(
        string $name,
        string $type,
        int $seats,
        float $pricePerDay,
        int $branchId,
        string $status
    ): bool {
        $sql = "INSERT INTO cars (branch_id, name, type, seats, price_per_day, status)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issids", $branchId, $name, $type, $seats, $pricePerDay, $status);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function updateCar(
        int $carId,
        string $name,
        string $type,
        int $seats,
        float $pricePerDay,
        int $branchId,
        string $status
    ): bool {
        $sql = "UPDATE cars
                SET branch_id = ?, name = ?, type = ?, seats = ?, price_per_day = ?, status = ?
                WHERE car_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issidsi", $branchId, $name, $type, $seats, $pricePerDay, $status, $carId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function carHasAnyBooking(int $carId): bool
    {
        $sql = "SELECT booking_id FROM bookings WHERE car_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $carId);
        $stmt->execute();
        $stmt->store_result();
        $has = $stmt->num_rows > 0;
        $stmt->close();
        return $has;
    }

    public function carHasActiveBooking(int $carId): bool
    {
        $sql = "SELECT booking_id FROM bookings
                WHERE car_id = ? AND status IN ('Pending', 'Approved', 'Started')
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $carId);
        $stmt->execute();
        $stmt->store_result();
        $has = $stmt->num_rows > 0;
        $stmt->close();
        return $has;
    }

    public function deleteCar(int $carId): bool
    {
        $sql = "DELETE FROM cars WHERE car_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $carId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // ================= Booking Approvals =================

    public function getBookings(string $statusFilter = ""): array
    {
        $bookings = [];
        if ($statusFilter !== "") {
            $sql = "SELECT b.booking_id, b.customer_id, b.car_id, b.driver_id,
                           b.booking_date, b.start_date, b.end_date, b.total_amount, b.status,
                           cu.name AS customer_name,
                           c.name AS car_name,
                           du.name AS driver_name
                    FROM bookings b
                    INNER JOIN users cu ON b.customer_id = cu.user_id
                    INNER JOIN cars c ON b.car_id = c.car_id
                    LEFT JOIN users du ON b.driver_id = du.user_id
                    WHERE b.status = ?
                    ORDER BY b.booking_id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $statusFilter);
        } else {
            $sql = "SELECT b.booking_id, b.customer_id, b.car_id, b.driver_id,
                           b.booking_date, b.start_date, b.end_date, b.total_amount, b.status,
                           cu.name AS customer_name,
                           c.name AS car_name,
                           du.name AS driver_name
                    FROM bookings b
                    INNER JOIN users cu ON b.customer_id = cu.user_id
                    INNER JOIN cars c ON b.car_id = c.car_id
                    LEFT JOIN users du ON b.driver_id = du.user_id
                    ORDER BY b.booking_id DESC";
            $stmt = $this->conn->prepare($sql);
        }
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $bookings[] = $row;
        }
        $stmt->close();
        return $bookings;
    }

    public function getBookingById(int $bookingId): ?array
    {
        $sql = "SELECT booking_id, customer_id, car_id, driver_id, booking_date, start_date, end_date, total_amount, status
                FROM bookings WHERE booking_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $bookingId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function getAvailableDriversForBooking(string $startDate, string $endDate, int $excludeBookingId = 0): array
    {
        $drivers = [];
        $sql = "SELECT u.user_id, u.name
                FROM drivers d
                INNER JOIN users u ON d.user_id = u.user_id
                WHERE u.role = 'driver'
                  AND u.status = 'active'
                  AND NOT EXISTS (
                      SELECT 1 FROM leaves l
                      WHERE l.driver_id = d.user_id
                        AND l.status = 'Approved'
                        AND l.leave_date BETWEEN ? AND ?
                  )
                  AND NOT EXISTS (
                      SELECT 1 FROM bookings ob
                      WHERE ob.driver_id = d.user_id
                        AND ob.booking_id != ?
                        AND ob.status IN ('Approved', 'Started')
                        AND NOT (ob.end_date < ? OR ob.start_date > ?)
                  )
                ORDER BY u.name ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssiss", $startDate, $endDate, $excludeBookingId, $startDate, $endDate);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $drivers[] = $row;
        }
        $stmt->close();
        return $drivers;
    }

    public function isDriverAvailable(int $driverId, string $startDate, string $endDate, int $excludeBookingId = 0): bool
    {
        $sql = "SELECT u.user_id
                FROM drivers d
                INNER JOIN users u ON d.user_id = u.user_id
                WHERE d.user_id = ?
                  AND u.role = 'driver'
                  AND u.status = 'active'
                  AND NOT EXISTS (
                      SELECT 1 FROM leaves l
                      WHERE l.driver_id = d.user_id
                        AND l.status = 'Approved'
                        AND l.leave_date BETWEEN ? AND ?
                  )
                  AND NOT EXISTS (
                      SELECT 1 FROM bookings ob
                      WHERE ob.driver_id = d.user_id
                        AND ob.booking_id != ?
                        AND ob.status IN ('Approved', 'Started')
                        AND NOT (ob.end_date < ? OR ob.start_date > ?)
                  )
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ississ", $driverId, $startDate, $endDate, $excludeBookingId, $startDate, $endDate);
        $stmt->execute();
        $stmt->store_result();
        $ok = $stmt->num_rows > 0;
        $stmt->close();
        return $ok;
    }

    public function carHasOverlappingBooking(int $carId, string $startDate, string $endDate, int $excludeBookingId): bool
    {
        $sql = "SELECT booking_id FROM bookings
                WHERE car_id = ?
                  AND booking_id != ?
                  AND status IN ('Approved', 'Started')
                  AND NOT (end_date < ? OR start_date > ?)
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiss", $carId, $excludeBookingId, $startDate, $endDate);
        $stmt->execute();
        $stmt->store_result();
        $overlap = $stmt->num_rows > 0;
        $stmt->close();
        return $overlap;
    }

    public function approveBooking(int $bookingId, ?int $driverId): array
    {
        $booking = $this->getBookingById($bookingId);
        if (!$booking || $booking["status"] !== "Pending") {
            return ["ok" => false, "error" => "This booking is no longer pending."];
        }

        $car = $this->getCarById((int)$booking["car_id"]);
        if (!$car) {
            return ["ok" => false, "error" => "The car for this booking could not be found."];
        }
        if ($car["status"] === "Maintenance") {
            return ["ok" => false, "error" => "This car is under maintenance and cannot be approved."];
        }
        if ($this->carHasOverlappingBooking((int)$booking["car_id"], $booking["start_date"], $booking["end_date"], $bookingId)) {
            return ["ok" => false, "error" => "This car already has an approved booking for those dates."];
        }
        if ($driverId !== null && !$this->isDriverAvailable($driverId, $booking["start_date"], $booking["end_date"], $bookingId)) {
            return ["ok" => false, "error" => "Selected driver is inactive, on leave, or booked on those dates."];
        }

        $this->conn->begin_transaction();
        try {
            if ($driverId === null) {
                $sqlB = "UPDATE bookings SET status = 'Approved', driver_id = NULL WHERE booking_id = ? AND status = 'Pending'";
                $stmtB = $this->conn->prepare($sqlB);
                $stmtB->bind_param("i", $bookingId);
            } else {
                $sqlB = "UPDATE bookings SET status = 'Approved', driver_id = ? WHERE booking_id = ? AND status = 'Pending'";
                $stmtB = $this->conn->prepare($sqlB);
                $stmtB->bind_param("ii", $driverId, $bookingId);
            }
            $stmtB->execute();
            $stmtB->close();

            $sqlC = "UPDATE cars SET status = 'Booked' WHERE car_id = ?";
            $stmtC = $this->conn->prepare($sqlC);
            $carId = (int)$booking["car_id"];
            $stmtC->bind_param("i", $carId);
            $stmtC->execute();
            $stmtC->close();

            $this->conn->commit();
            return ["ok" => true, "message" => "Booking approved successfully."];
        } catch (Throwable $e) {
            $this->conn->rollback();
            return ["ok" => false, "error" => "Failed to approve booking."];
        }
    }

    public function rejectBooking(int $bookingId): array
    {
        $booking = $this->getBookingById($bookingId);
        if (!$booking || $booking["status"] !== "Pending") {
            return ["ok" => false, "error" => "This booking is no longer pending."];
        }

        $sql = "UPDATE bookings SET status = 'Rejected', driver_id = NULL WHERE booking_id = ? AND status = 'Pending'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $bookingId);
        $ok = $stmt->execute();
        $stmt->close();

        if ($ok) {
            return ["ok" => true, "message" => "Booking rejected."];
        }
        return ["ok" => false, "error" => "Failed to reject booking."];
    }

    public function assignDriverToBooking(int $bookingId, ?int $driverId): array
    {
        $booking = $this->getBookingById($bookingId);
        if (!$booking || $booking["status"] !== "Approved") {
            return ["ok" => false, "error" => "A driver can only be assigned to an approved booking."];
        }

        if ($driverId !== null && !$this->isDriverAvailable($driverId, $booking["start_date"], $booking["end_date"], $bookingId)) {
            return ["ok" => false, "error" => "Selected driver is inactive, on leave, or booked on those dates."];
        }

        if ($driverId === null) {
            $sql = "UPDATE bookings SET driver_id = NULL WHERE booking_id = ? AND status = 'Approved'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $bookingId);
        } else {
            $sql = "UPDATE bookings SET driver_id = ? WHERE booking_id = ? AND status = 'Approved'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ii", $driverId, $bookingId);
        }
        $ok = $stmt->execute();
        $stmt->close();

        if ($ok) {
            return ["ok" => true, "message" => "Driver assignment updated."];
        }
        return ["ok" => false, "error" => "Failed to update driver assignment."];
    }

    // ================= Maintenance Log =================

    public function getMaintenanceRecords(): array
    {
        $records = [];
        $sql = "SELECT m.maintenance_id, m.car_id, m.note, m.maintenance_date,
                       c.name AS car_name, c.status AS car_status
                FROM maintenance m
                INNER JOIN cars c ON m.car_id = c.car_id
                ORDER BY m.maintenance_id DESC";
        $res = $this->conn->query($sql);
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $records[] = $row;
            }
            $res->free();
        }
        return $records;
    }

    public function addMaintenance(int $carId, string $note, string $date): array
    {
        $car = $this->getCarById($carId);
        if (!$car) {
            return ["ok" => false, "error" => "Selected car could not be found."];
        }
        if ($car["status"] === "Booked" || $this->carHasActiveBooking($carId)) {
            return ["ok" => false, "error" => "Cannot move a car with active bookings into maintenance."];
        }

        $this->conn->begin_transaction();
        try {
            $sqlIns = "INSERT INTO maintenance (car_id, note, maintenance_date) VALUES (?, ?, ?)";
            $stmtIns = $this->conn->prepare($sqlIns);
            $stmtIns->bind_param("iss", $carId, $note, $date);
            $stmtIns->execute();
            $stmtIns->close();

            $sqlCar = "UPDATE cars SET status = 'Maintenance' WHERE car_id = ?";
            $stmtCar = $this->conn->prepare($sqlCar);
            $stmtCar->bind_param("i", $carId);
            $stmtCar->execute();
            $stmtCar->close();

            $this->conn->commit();
            return ["ok" => true, "message" => "Maintenance record added. Car status changed to Maintenance."];
        } catch (Throwable $e) {
            $this->conn->rollback();
            return ["ok" => false, "error" => "Failed to save maintenance record."];
        }
    }

    public function deleteMaintenance(int $maintenanceId): array
    {
        $sqlFind = "SELECT maintenance_id, car_id FROM maintenance WHERE maintenance_id = ? LIMIT 1";
        $stmtFind = $this->conn->prepare($sqlFind);
        $stmtFind->bind_param("i", $maintenanceId);
        $stmtFind->execute();
        $record = $stmtFind->get_result()->fetch_assoc();
        $stmtFind->close();

        if (!$record) {
            return ["ok" => false, "error" => "Maintenance record could not be found."];
        }

        $carId = (int)$record["car_id"];

        $this->conn->begin_transaction();
        try {
            $sqlDel = "DELETE FROM maintenance WHERE maintenance_id = ?";
            $stmtDel = $this->conn->prepare($sqlDel);
            $stmtDel->bind_param("i", $maintenanceId);
            $stmtDel->execute();
            $stmtDel->close();

            $sqlCnt = "SELECT COUNT(*) AS remaining FROM maintenance WHERE car_id = ?";
            $stmtCnt = $this->conn->prepare($sqlCnt);
            $stmtCnt->bind_param("i", $carId);
            $stmtCnt->execute();
            $cntRow = $stmtCnt->get_result()->fetch_assoc();
            $stmtCnt->close();

            if ((int)($cntRow["remaining"] ?? 0) === 0) {
                $sqlUpd = "UPDATE cars SET status = 'Available' WHERE car_id = ? AND status = 'Maintenance'";
                $stmtUpd = $this->conn->prepare($sqlUpd);
                $stmtUpd->bind_param("i", $carId);
                $stmtUpd->execute();
                $stmtUpd->close();
            }

            $this->conn->commit();
            return ["ok" => true, "message" => "Maintenance record deleted."];
        } catch (Throwable $e) {
            $this->conn->rollback();
            return ["ok" => false, "error" => "Failed to delete maintenance record."];
        }
    }
}
?>
