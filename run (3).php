<?php
// Replace with your actual details from CPanel
$servername = "localhost";
$username   = "a30084639_Gurman";
$password   = "Thandal2005@";
$database   = "a30084639_db"; // <-- you never gave me this, fill it in

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to create table (table name wrapped in backticks since it has a space)
$sql = "CREATE TABLE `SCP_Foundation` (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    scp_number VARCHAR(20) NOT NULL,
    object_class VARCHAR(50),
    image VARCHAR(255),
    containment_procedures TEXT,
    description TEXT,
    reference TEXT,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ Success!</h2>";
    echo "<p>Table 'SCP_Foundation' created successfully.</p>";
} else {
    echo "<h2>❌ Error</h2>";
    echo "<p>Error creating table: " . $conn->error . "</p>";
}

$conn->close();
?>
    