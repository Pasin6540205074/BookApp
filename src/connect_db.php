<?php
$servername = "db";       // ใช้ชื่อ service ของ mysql
$username   = "bookuser"; // user ที่สร้างใน test.sql
$password   = "bookpass"; // password ของ bookuser
$dbname     = "bookdb";   // database ที่สร้างไว้

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
