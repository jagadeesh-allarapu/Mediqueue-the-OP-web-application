
<?php
// Database connection settings
$host = 'localhost';
$dbname = 'mediqueue';  // Replace with your actual database name
$username = 'root';     // Replace with your database username
$password = '';         // Replace with your database password

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$fullName = $_POST['fullName'];
$email = $_POST['email'];
$healthProblem = $_POST['healthProblem'];
$doctor = $_POST['doctor'];
$appointmentDate = $_POST['appointmentDate'];
$appointmentTime = $_POST['appointmentTime'];

// Prepare and bind SQL statement
$stmt = $conn->prepare("INSERT INTO appointments (full_name, email, health_problem, doctor, appointment_date, appointment_time) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $fullName, $email, $healthProblem, $doctor, $appointmentDate, $appointmentTime);

// Execute and check result
if ($stmt->execute()) {
    echo "Appointment booked successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
