
<?php
// Hiển thị lỗi PHP
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ob_start();

require_once '../Model/connect.php';

// Kiểm tra ID
if (!isset($_GET['idProducts'])) {
    die("LỖI: Không nhận được idProducts!");
}

$idProduct = (int)$_GET['idProducts'];

if ($idProduct <= 0) {
    die("LỖI: ID sản phẩm không hợp lệ!");
}

// Kiểm tra sản phẩm tồn tại
$check = mysqli_prepare(
    $conn,
    "SELECT id_sanpham FROM sanpham WHERE id_sanpham = ?"
);

if (!$check) {
    die("Lỗi kiểm tra: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($check, "i", $idProduct);
mysqli_stmt_execute($check);

$result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($result) == 0) {
    die("LỖI: Không tìm thấy sản phẩm có ID: " . $idProduct);
}

mysqli_stmt_close($check);

// Thực hiện xóa
$sql = "DELETE FROM sanpham WHERE id_sanpham = ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Lỗi SQL: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $idProduct);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        header("Location: productlist.php?ps=success");
        exit();
    }

    die("Không có sản phẩm nào được xóa!");

} else {
    die("LỖI KHI XÓA: " . mysqli_stmt_error($stmt));
}
?>
