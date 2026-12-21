<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../Model/connect.php';

// Kiểm tra ID sản phẩm
if (!isset($_GET['idProduct']) || !is_numeric($_GET['idProduct'])) {
    die("Mã sản phẩm không hợp lệ!");
}

$idProduct = (int)$_GET['idProduct'];

// Chỉ xử lý khi nhấn nút chỉnh sửa
if (!isset($_POST['editProduct'])) {
    die("Không nhận được yêu cầu chỉnh sửa!");
}

// Lấy hình ảnh hiện tại
$sqlOld = "SELECT hinhanh FROM sanpham WHERE id_sanpham = ?";
$stmtOld = mysqli_prepare($conn, $sqlOld);

mysqli_stmt_bind_param($stmtOld, "i", $idProduct);
mysqli_stmt_execute($stmtOld);

$resultOld = mysqli_stmt_get_result($stmtOld);
$oldProduct = mysqli_fetch_assoc($resultOld);

mysqli_stmt_close($stmtOld);

if (!$oldProduct) {
    die("Không tìm thấy sản phẩm!");
}

// Lấy dữ liệu từ form
$namePr = trim($_POST['txtName'] ?? '');
$categoryPr = (int)($_POST['category'] ?? 0);
$pricePr = (float)($_POST['txtPrice'] ?? 0);
$salePricePr = (float)($_POST['txtSalePrice'] ?? 0);
$quantityPr = (int)($_POST['txtNumber'] ?? 0);
$keywordPr = trim($_POST['txtKeyword'] ?? '');
$descriptPr = trim($_POST['txtDescript'] ?? '');

// Giữ hình ảnh cũ nếu không chọn ảnh mới
$image = $oldProduct['hinhanh'];

// Kiểm tra dữ liệu
if ($namePr == '' || $categoryPr <= 0 || $pricePr < 0 ||
    $salePricePr < 0 || $salePricePr > 100 || $quantityPr < 0) {
    die("Dữ liệu nhập không hợp lệ!");
}

// Xử lý upload hình ảnh mới
if (isset($_FILES['FileImage']) &&
    $_FILES['FileImage']['error'] != UPLOAD_ERR_NO_FILE) {

    if ($_FILES['FileImage']['error'] != UPLOAD_ERR_OK) {
        die("Lỗi tải hình ảnh lên!");
    }

    // Kiểm tra định dạng ảnh
    $check = getimagesize($_FILES['FileImage']['tmp_name']);

    if ($check === false) {
        die("File tải lên không phải hình ảnh!");
    }

    // Kiểm tra dung lượng tối đa 5MB
    if ($_FILES['FileImage']['size'] > 5 * 1024 * 1024) {
        die("Hình ảnh không được vượt quá 5MB!");
    }

    // Tạo tên ảnh mới
    $extension = image_type_to_extension($check[2], false);

    $allowed = ['jpeg', 'png', 'gif', 'webp'];

    if (!in_array($extension, $allowed)) {
        die("Định dạng hình ảnh không được hỗ trợ!");
    }

    $newImage = uniqid('product_', true) . '.' . $extension;

    // Thư mục lưu ảnh
    $uploadDir = __DIR__ . '/../images/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $targetFile = $uploadDir . $newImage;

    if (!move_uploaded_file($_FILES['FileImage']['tmp_name'], $targetFile)) {
        die("Không thể tải hình ảnh lên!");
    }

    // Lưu đường dẫn ảnh vào database
    $image = 'images/' . $newImage;
}

// Cập nhật sản phẩm
$sql = "UPDATE sanpham SET
        ten_sanpham = ?,
        id_danhmuc = ?,
        hinhanh = ?,
        mota = ?,
        gia_sanpham = ?,
        phantram_giam = ?,
        soluong = ?,
        tukhoa = ?
        WHERE id_sanpham = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Lỗi SQL: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "sissddisi",
    $namePr,
    $categoryPr,
    $image,
    $descriptPr,
    $pricePr,
    $salePricePr,
    $quantityPr,
    $keywordPr,
    $idProduct
);

// Thực hiện cập nhật
if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: productlist.php?es=success&idProduct=" . $idProduct);
    exit();

} else {

    $error = mysqli_stmt_error($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    die("Cập nhật thất bại: " . $error);
}
?>
