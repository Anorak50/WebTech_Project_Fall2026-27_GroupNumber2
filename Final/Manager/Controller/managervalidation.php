<?php

function startManagerSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function requireManagerSession(): void
{
    startManagerSession();
    if (empty($_SESSION["logged_in"]) || ($_SESSION["role"] ?? "") !== "manager") {
        header("Location: managerlogin.php");
        exit();
    }
}

function validateManagerName(string $name): string
{
    if ($name === "") {
        return "Full name is required.";
    }
    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $name)) {
        return "Name must start with a letter and use 3-50 letters, spaces, or dots.";
    }
    return "";
}

function validateManagerEmail(string $email): string
{
    if ($email === "") {
        return "Email address is required.";
    }
    if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a valid email address (max 150 characters).";
    }
    return "";
}

function validateManagerPhone(string $phone): string
{
    if ($phone === "") {
        return "Phone number is required.";
    }
    if (!preg_match("/^01[3-9]\d{8}$/", $phone)) {
        return "Enter a valid 11-digit Bangladeshi mobile number (013-019 prefix).";
    }
    return "";
}

function validateStrongPassword(string $password, bool $required = true): string
{
    if ($password === "") {
        return $required ? "Password is required." : "";
    }
    if (preg_match("/\s/", $password)) {
        return "Password must not contain spaces.";
    }
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,72}$/", $password)) {
        return "Password must be 8-72 characters with uppercase, lowercase, number, and special character.";
    }
    return "";
}

function validatePasswordConfirm(string $password, string $confirm, bool $passwordRequired = true): string
{
    if ($password === "" && !$passwordRequired && $confirm === "") {
        return "";
    }
    if ($confirm === "") {
        return "Please confirm your password.";
    }
    if (!hash_equals($password, $confirm)) {
        return "Passwords do not match.";
    }
    return "";
}

function validateAgeAndExperience(string $ageRaw, string $expRaw): array
{
    $ageError = "";
    $expError = "";
    $ageVal = null;
    $expVal = null;

    if ($ageRaw === "") {
        $ageError = "Age is required.";
    } else {
        $ageVal = filter_var($ageRaw, FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 22, "max_range" => 65]
        ]);
        if ($ageVal === false) {
            $ageError = "Age must be a whole number between 22 and 65.";
            $ageVal = null;
        }
    }

    if ($expRaw === "") {
        $expError = "Years of experience is required.";
    } else {
        $expVal = filter_var($expRaw, FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 0, "max_range" => 43]
        ]);
        if ($expVal === false) {
            $expError = "Experience must be a whole number between 0 and 43.";
            $expVal = null;
        }
    }

    if ($ageVal !== null && $expVal !== null && $expVal > ($ageVal - 18)) {
        $expError = "Experience cannot exceed adult working years (Age - 18).";
    }

    return [
        "ageError" => $ageError,
        "expError" => $expError,
        "age" => $ageVal,
        "experience" => $expVal
    ];
}

function validateAllowlist(string $value, array $allowed, string $emptyMsg, string $invalidMsg): string
{
    if ($value === "") {
        return $emptyMsg;
    }
    if (!in_array($value, $allowed, true)) {
        return $invalidMsg;
    }
    return "";
}

function validateCarName(string $name): string
{
    if ($name === "") {
        return "Car name is required.";
    }
    if (!preg_match("/^[A-Za-z0-9][A-Za-z0-9 .\-()]{1,99}$/", $name)) {
        return "Car name must be 2-100 characters starting with a letter or number.";
    }
    return "";
}

function validateCarSeats(string $seatsRaw): array
{
    if ($seatsRaw === "") {
        return ["error" => "Seat count is required.", "value" => null];
    }
    $seats = filter_var($seatsRaw, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1, "max_range" => 60]
    ]);
    if ($seats === false) {
        return ["error" => "Seats must be a whole number between 1 and 60.", "value" => null];
    }
    return ["error" => "", "value" => $seats];
}

function validateCarPrice(string $priceRaw): array
{
    if ($priceRaw === "") {
        return ["error" => "Daily price is required.", "value" => null];
    }
    $price = filter_var($priceRaw, FILTER_VALIDATE_FLOAT);
    if ($price === false || !is_finite($price) || $price < 10.0 || $price > 50000.0) {
        return ["error" => "Daily price must be between $10.00 and $50,000.00.", "value" => null];
    }
    return ["error" => "", "value" => round((float)$price, 2)];
}

function validateMaintenanceNote(string $note): string
{
    if ($note === "") {
        return "Maintenance note is required.";
    }
    $len = strlen($note);
    if ($len < 5 || $len > 500) {
        return "Maintenance note must be between 5 and 500 characters.";
    }
    return "";
}

function validateMaintenanceDate(string $dateStr): string
{
    if ($dateStr === "") {
        return "Maintenance date is required.";
    }
    $dt = DateTime::createFromFormat("Y-m-d", $dateStr);
    if (!$dt || $dt->format("Y-m-d") !== $dateStr) {
        return "Enter a valid calendar date in YYYY-MM-DD format.";
    }
    $minDate = new DateTime("2020-01-01");
    $maxDate = (new DateTime("today"))->modify("+1 year");
    if ($dt < $minDate || $dt > $maxDate) {
        return "Maintenance date must be between 2020-01-01 and 1 year from today.";
    }
    return "";
}

function renderStatusBadge(string $status): string
{
    $className = preg_replace("/[^a-z]/", "", strtolower($status));
    return '<span class="badge st-' . htmlspecialchars($className) . '">' . htmlspecialchars($status) . '</span>';
}

function renderBannerMessage(string $message, bool $isError): string
{
    if ($message === "") {
        return "";
    }
    $cls = $isError ? "bad" : "ok";
    return '<span class="' . $cls . '">' . htmlspecialchars($message) . '</span>';
}
?>
