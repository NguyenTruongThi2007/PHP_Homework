<?php

// 1. Kết nối database
$mysqli = new mysqli("localhost", "root", "", "thoitrang");
$mysqli->set_charset("utf8mb4");

if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}

// 2. Kiểm tra nút Thêm
if (isset($_POST['them'])) {

    // 3. Lấy dữ liệu từ form
    $ten_sanpham = trim($_POST['ten_sanpham']);
    $id_danhmuc = (int)$_POST['id_danhmuc'];
    $gia_sanpham = (float)$_POST['gia_sanpham'];
    $phantram_giam = (int)$_POST['phantram_giam'];
    $soluong = (int)$_POST['soluong'];
    $tukhoa = trim($_POST['tukhoa']);
    $mota = trim($_POST['mota']);

    // 4. Kiểm tra dữ liệu
    if (
        $ten_sanpham == "" ||
        $id_danhmuc <= 0 ||
        $gia_sanpham < 0 ||
        $phantram_giam < 0 ||
        $phantram_giam > 100 ||
        $soluong < 0
    ) {
        die("Dữ liệu không hợp lệ!");
    }

    // 5. Kiểm tra hình ảnh
    if (!isset($_FILES['hinhanh']) ||
        $_FILES['hinhanh']['error'] != 0) {
        die("Vui lòng chọn hình ảnh!");
    }

    $file = $_FILES['hinhanh'];

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    $extension = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    if (!in_array($extension, $allowed)) {
        die("Định dạng hình ảnh không hợp lệ!");
    }

    // 6. Tạo tên hình ảnh
    $hinhanh = uniqid("product_") . "." . $extension;

    // 7. Upload hình ảnh
    $upload_dir = "../images/";

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $duongdan = $upload_dir . $hinhanh;

    if (!move_uploaded_file($file['tmp_name'], $duongdan)) {
        die("Upload hình ảnh thất bại!");
    }

    // 8. Thêm sản phẩm vào database
    $sql = "INSERT INTO sanpham
            (ten_sanpham, id_danhmuc, gia_sanpham,
             phantram_giam, soluong, hinhanh, tukhoa, mota)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $mysqli->prepare($sql);

    if (!$stmt) {
        die("Lỗi SQL: " . $mysqli->error);
    }

    $stmt->bind_param(
        "sidiisss",
        $ten_sanpham,
        $id_danhmuc,
        $gia_sanpham,
        $phantram_giam,
        $soluong,
        $hinhanh,
        $tukhoa,
        $mota
    );

    // 9. Thực hiện thêm
    if ($stmt->execute()) {

        echo "<script>
            alert('Thêm sản phẩm thành công!');
            window.location.href='productadd.php';
        </script>";

    } else {

        echo "Lỗi thêm sản phẩm: " . $stmt->error;

    }

    $stmt->close();
}

$mysqli->close();

?>