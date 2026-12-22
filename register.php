<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Please submit the registration form.");
}

$first_name = trim($_POST["first_name"] ?? "");
$last_name = trim($_POST["last_name"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$dob = trim($_POST["dob"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone_number = trim($_POST["phone_number"] ?? "");
$course = trim($_POST["course"] ?? "");
$address = trim($_POST["address"] ?? "");

$requiredFields = [
    "first_name",
    "last_name",
    "gender",
    "dob",
    "email",
    "phone_number",
    "course",
    "address"
];

$missing = [];

foreach ($requiredFields as $field) {
    if (trim($_POST[$field] ?? "") === "") {
        $missing[] = $field;
    }
}

if (!empty($missing)) {
    exit(
        "Missing or empty form fields: " .
        htmlspecialchars(implode(", ", $missing))
    );
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Please enter a valid email address.");
}

$sql = "INSERT INTO students
        (first_Name, last_Name, gender, email,
         phone_number, course, dob, address)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$first_name = $first_name . " " . $last_name;

$stmt->bind_param(
    "ssssssss",
    $first_name,
    $last_name,
    $gender,
    $email,
    $phone_number,
    $course,
    $dob,
    $address
);

if ($stmt->execute()) {
    echo "Registration successful!";
} else {
    echo "Registration failed. Please try again.";
}

$stmt->close();
$conn->close();