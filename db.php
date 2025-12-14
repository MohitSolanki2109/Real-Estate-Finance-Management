<?php
$host = "localhost";
$user = "root"; // change if needed
$pass = "";     // add your DB password if any
$dbname = "new_db";

// First connect without selecting DB
$conn = new mysqli($host, $user, $pass);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
else
{
echo "✅ Connected to MySQL server.<br>";
}
$dbname2 = "ar_db";
// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname2";
if ($conn->query($sql) === TRUE) {
    echo "✅ Database '$dbname2' created or already exists.<br>";
} else {
    die("❌ Error creating database: " . $conn->error);
}

// Now connect to the created database
$conn->select_db($dbname2);

// Create table if not exists
$table_sql = "CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    service_type VARCHAR(100) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($table_sql) === TRUE) {
    echo "✅ Table 'clients' is ready.<br>";
} else {
    echo "❌ Error creating table: " . $conn->error;
}
?>
