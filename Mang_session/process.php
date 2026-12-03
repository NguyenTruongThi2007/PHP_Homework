
<?php
session_start(); // Bắt đầu session

// Kiểm tra nếu có thông tin sản phẩm được gửi từ form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Lấy thông tin từ form
    $productName = $_POST['productName'];
    $productPrice = $_POST['productPrice'];

    // Thêm sản phẩm vào mảng trong session
    if (!isset($_SESSION['products'])) {
        $_SESSION['products'] = []; // Khởi tạo mảng nếu chưa tồn tại
    }

    // Thêm sản phẩm mới vào mảng
    array_push($_SESSION['products'], [
        'name' => $productName,
        'price' => $productPrice
    ]);

    // Chuyển hướng trở lại trang chính
    header("Location: index.php");
    exit;
}
?>
