<?php
// Thông tin kết nối database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "thoitrang";

// Kết nối MySQL
$conn = mysqli_connect(
    $servername,
    $username,
    $password,
    $dbname
);

// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối database thất bại: " . mysqli_connect_error());
}

// Thiết lập tiếng Việt UTF-8
mysqli_set_charset($conn, "utf8mb4");
?>
