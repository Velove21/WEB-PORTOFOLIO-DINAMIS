<?php
$host = "localhost";
$user = "root";
$pass = "";

// Initial connection to create database
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create Database
$conn->query("CREATE DATABASE IF NOT EXISTS velo_portfolio");
$conn->select_db("velo_portfolio");

// Create Table
$table_sql = "CREATE TABLE IF NOT EXISTS biodata (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE,
    umur INT,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan'),
    pendidikan_1 TEXT,
    pendidikan_2 TEXT,
    pendidikan_3 TEXT,
    hobi TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
$conn->query($table_sql);

// Check if record ID 1 exists
$check = $conn->query("SELECT id FROM biodata WHERE id = 1");
if ($check->num_rows == 0) {
    $conn->query("INSERT INTO biodata (id, nama, tempat_lahir, tanggal_lahir, umur, jenis_kelamin, pendidikan_1, pendidikan_2, pendidikan_3, hobi) 
                  VALUES (1, '', '', '2000-01-01', 0, 'Laki-laki', '', '', '', '')");
}
?>
