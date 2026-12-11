<?php

require_once "db_connect.php";

// Only process submitted forms
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

// Retrieve form information
$visitor_name = trim($_POST["visitor_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$destination = trim($_POST["destination"] ?? "");
$visit_date = trim($_POST["visit_date"] ?? "");
$rating = trim($_POST["rating"] ?? "");
$experience = trim($_POST["experience"] ?? "");
$comments = trim($_POST["comments"] ?? "");

// Validate the submitted information
$errors = [];

if (strlen($visitor_name) < 2 || strlen($visitor_name) > 100) {
    $errors[] = "Please enter a valid name.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    $errors[] = "Please enter a valid email address.";
}

$allowed_destinations = [
    "Maasai Mara National Reserve",
    "Amboseli National Park",
    "Diani Beach",
    "Lake Naivasha",
    "Hell's Gate National Park",
    "Karura Forest",
    "Tsavo National Park",
    "Mount Kenya National Park"
];

if (!in_array($destination, $allowed_destinations, true)) {
    $errors[] = "Please select a valid destination.";
}

$date = DateTime::createFromFormat("!Y-m-d", $visit_date);

if (
    !$date ||
    $date->format("Y-m-d") !== $visit_date ||
    $visit_date > date("Y-m-d")
) {
    $errors[] = "Please enter a valid visit date that is not in the future.";
}

if (!in_array($rating, ["1", "2", "3", "4", "5"], true)) {
    $errors[] = "Please select a valid rating.";
}

$allowed_experiences = ["Excellent", "Good", "Average", "Poor"];

if (!in_array($experience, $allowed_experiences, true)) {
    $errors[] = "Please select a valid experience.";
}

if (strlen($comments) < 10 || strlen($comments) > 500) {
    $errors[] = "Comments must contain between 10 and 500 characters.";
}

// Display errors if validation fails
if (!empty($errors)) {
    echo "<h2>Please correct the following errors:</h2>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }

    echo '<p><a href="../feedback.php">Return to feedback form</a></p>';

    exit;
}

// Insert feedback using a prepared statement
$sql = "INSERT INTO visitor_feedback
        (visitor_name, email, destination, visit_date, rating, experience, comments)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Unable to prepare the database query.");
}

$rating = (int) $rating;

$stmt->bind_param(
    "ssssiss",
    $visitor_name,
    $email,
    $destination,
    $visit_date,
    $rating,
    $experience,
    $comments
);

// Save feedback
if ($stmt->execute()) {
    header("Location: ../success.html");
    exit;
} else {
    echo "<h2>Something went wrong.</h2>";
    echo "<p>We could not save your feedback. Please try again.</p>";
}

$stmt->close();
$conn->close();

?>
