<?php
// Create database script
$host = 'localhost';
$user = 'root';
$pass = '';

// Connect without database
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to MySQL\n";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS kapitanph_revamped CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "✅ Database 'kapitanph_revamped' created successfully!\n";
} else {
    echo "❌ Error creating database: " . $conn->error . "\n";
}

$conn->close();
