<?php
$mysqli = new mysqli("localhost", "root", "", "thoitrang");
$mysqli->set_charset("utf8mb4");

if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}

// Lấy danh sách danh mục
$sql = "SELECT * FROM danhmuc";
$result = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>

    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 5px;
        }

        h2 {
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .btn-add {
            background: orange;
            color: white;
            width: 100%;
        }

        .btn-reset {
            background: gray;
            color: white;
            width: 100%;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Thêm sản phẩm</h2>

    <form action="productadd_back.php"
          method="POST"
          enctype="multipart/form-data">

        <div class="form-group">
            <label>Tên sản phẩm</label>
            <input type="text"
                   name="ten_sanpham"
                   class="form-control"
                   placeholder="Nhập tên sản phẩm"
                   required>
        </div>

        <div class="form-group">
            <label>Danh mục sản phẩm</label>

            <select name="id_danhmuc" class="form-control" required>
                <option value="">-- Chọn danh mục --</option>

                <?php while ($row = $result->fetch_assoc()) { ?>
                    <option value="<?php echo $row['id_danhmuc']; ?>">
                        <?php echo htmlspecialchars($row['ten_danhmuc']); ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <div class="row">

            <div class="col-md-6 form-group">
                <label>Giá sản phẩm</label>
                <input type="number"
                       name="gia_sanpham"
                       class="form-control"
                       placeholder="Nhập giá sản phẩm"
                       min="0"
                       required>
            </div>

            <div class="col-md-6 form-group">
                <label>Phần trăm giảm (nếu có)</label>
                <input type="number"
                       name="phantram_giam"
                       class="form-control"
                       value="0"
                       min="0"
                       max="100">
            </div>

        </div>

        <div class="form-group">
            <label>Số lượng sản phẩm</label>
<input type="number"
                   name="soluong"
                   class="form-control"
                   placeholder="Nhập số lượng sản phẩm"
                   min="0"
                   required>
        </div>

        <div class="form-group">
            <label>Chọn hình ảnh sản phẩm</label>
            <input type="file"
                   name="hinhanh"
                   class="form-control"
                   accept="image/jpeg,image/png,image/webp"
                   required>
        </div>

        <div class="form-group">
            <label>Nhập từ khóa cho khách hàng tìm kiếm</label>
            <input type="text"
                   name="tukhoa"
                   class="form-control"
                   placeholder="Nhập từ khóa tìm kiếm">
        </div>

        <div class="form-group">
            <label>Mô tả sản phẩm</label>
            <textarea name="mota"
                      class="form-control"
                      rows="4"></textarea>
        </div>

        <div class="row">

            <div class="col-md-6">
                <button type="submit"
                        name="them"
                        class="btn btn-add">
                    Thêm
                </button>
            </div>

            <div class="col-md-6">
                <button type="reset"
                        class="btn btn-reset">
                    Thiết lập lại
                </button>
            </div>

        </div>

    </form>

</div>

</body>
</html>

<?php
$mysqli->close();
?>