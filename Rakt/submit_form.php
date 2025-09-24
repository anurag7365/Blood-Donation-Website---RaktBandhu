<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $bloodGroup = $_POST['blood_group'];
    $appointmentDate = $_POST['appointment_date'];
    $appointmentTime = $_POST['appointment_time'];
    $address = $_POST['address'];

    // Database connection details
    $servername = "localhost"; // Change this to your database server
    $username = "username"; // Change this to your database username
    $password = "password"; // Change this to your database password
    $dbname = "blood_donation"; // Change this to your database name

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare SQL statement
    $sql = "INSERT INTO donors (name, email, phone, blood_group, appointment_date, appointment_time, address) VALUES ('$name', '$email', '$phone', '$bloodGroup', '$appointmentDate', '$appointmentTime', '$address')";

    // Execute SQL statement
    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close connection
    $conn->close();
}
?>