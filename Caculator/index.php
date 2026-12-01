<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính điểm trung bình</title>
</head>
<body>

<h2>BẢNG ĐIỂM CỦA EM</h2>

<form method="POST">

    <label>Chọn năm học:</label>
    <select name="namhoc">
        <option value="1">Năm 1</option>
        <option value="2">Năm 2</option>
    </select>

    <br><br>

    <label>Điểm HK1:</label>
    <input type="number" name="diem1"
           min="0" max="10" step="0.1" required>

    <br><br>

    <label>Điểm HK2:</label>
    <input type="number" name="diem2"
           min="0" max="10" step="0.1" required>

    <br><br>

    <label>Email:</label>
    <input type="text" name="email" required>

    <br><br>

    <button type="submit" name="tinh">
        Tính điểm trung bình
    </button>

</form>

<?php

// 1. Hàm làm sạch dữ liệu đầu vào
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);

    return $data;
}


// 2. Kiểm tra khi submit form
if (isset($_POST['tinh'])) {

    // Validate Integer
    $namhoc = filter_var(
        $_POST['namhoc'],
        FILTER_VALIDATE_INT
    );

    if ($namhoc === false || !in_array($namhoc, [1, 2])) {
        echo "<h3 style='color:red;'>Năm học không hợp lệ!</h3>";
        exit;
    }

    // Lấy dữ liệu điểm
    $diem1 = test_input($_POST['diem1']);
    $diem2 = test_input($_POST['diem2']);

    // Validate điểm số
    if (
        !is_numeric($diem1) ||
        !is_numeric($diem2)
    ) {
        echo "<h3 style='color:red;'>Điểm phải là số hợp lệ!</h3>";
        exit;
    }

    $diem1 = (float)$diem1;
    $diem2 = (float)$diem2;

    // Kiểm tra điểm từ 0 đến 10
    if (
        $diem1 < 0 || $diem1 > 10 ||
        $diem2 < 0 || $diem2 > 10
    ) {
        echo "<h3 style='color:red;'>Điểm phải từ 0 đến 10!</h3>";
        exit;
    }


    // 3. Tính điểm trung bình bằng switch case
    switch ($namhoc) {

        case 1:
            $dtb = ($diem1 + $diem2) / 2;
            break;

        case 2:
            $dtb = ($diem1 + $diem2) / 2;
            break;
    }

    echo "<h3>Điểm trung bình: "
        . round($dtb, 2) . "</h3>";


    // 4. Xếp loại bằng switch true
    switch (true) {

        case ($dtb >= 9):
            $xeploai = "Xuất sắc";
            break;

        case ($dtb >= 8):
            $xeploai = "Giỏi";
            break;

        case ($dtb >= 6.5):
            $xeploai = "Khá";
            break;

        case ($dtb >= 5):
            $xeploai = "Trung bình";
            break;

        default:
            $xeploai = "Yếu";
    }

    echo "<h3>Xếp loại: $xeploai</h3>";


    // 5. Validate Email
    if (empty($_POST["email"])) {

        echo "<h3 style='color:red;'>Vui lòng nhập email!</h3>";

    } else {

        $email = test_input($_POST["email"]);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            echo "<h3 style='color:red;'>Email không hợp lệ!</h3>";

        } else {

            echo "<h3 style='color:green;'>Email hợp lệ!</h3>";

        }
    }

} // Đóng if isset

?>

</body>
</html>