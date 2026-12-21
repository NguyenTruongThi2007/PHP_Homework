
<?php
require_once '../Model/connect.php';

// Lấy ID sản phẩm
if (!isset($_GET['idProduct']) || !is_numeric($_GET['idProduct'])) {
    die("ID sản phẩm không hợp lệ!");
}

$idProduct = (int)$_GET['idProduct'];

// Lấy thông tin sản phẩm
$sql = "SELECT * FROM sanpham WHERE id_sanpham = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $idProduct);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Không tìm thấy sản phẩm!");
}

// Lấy danh sách danh mục
$sqlCategory = "SELECT * FROM danhmuc";
$resultCategory = mysqli_query($conn, $sqlCategory);

function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Ảnh hiện tại
$image = $product['hinhanh'] ?? '';
$imagePath = "../" . ltrim($image, '/');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chỉnh sửa sản phẩm</title>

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

        .btn-edit {
            background: orange;
            color: white;
            width: 100%;
        }

        .btn-reset {
            background: gray;
            color: white;
            width: 100%;
        }

        .btn-edit:hover {
            background: #e69500;
            color: white;
        }

        .btn-reset:hover {
            background: #666;
            color: white;
        }

        .preview-image {
            width: 150px;
            height: 150px;
            object-fit: contain;
            border: 1px solid #ddd;
            padding: 5px;
            margin-top: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Chỉnh sửa sản phẩm</h2>

    <form action="productedit_back.php?idProduct=<?php echo $idProduct; ?>"
          method="POST"
          enctype="multipart/form-data">

        <div class="form-group">
            <label>Tên sản phẩm</label>
            <input type="text"
                   name="txtName"
                   class="form-control"
                   value="<?php echo e($product['ten_sanpham']); ?>"
                   placeholder="Nhập tên sản phẩm"
                   required>
        </div>

        <div class="form-group">
            <label>Danh mục sản phẩm</label>

            <select name="category" class="form-control" required>
                <option value="">-- Chọn danh mục --</option>

                <?php while ($row = mysqli_fetch_assoc($resultCategory)) { ?>
                    <option value="<?php echo e($row['id_danhmuc']); ?>"
                        <?php echo ($row['id_danhmuc'] == $product['id_danhmuc']) ? 'selected' : ''; ?>>
                        <?php echo e($row['ten_danhmuc']); ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <div class="row">

            <div class="col-md-6 form-group">
                <label>Giá sản phẩm</label>
                <input type="number"
                       name="txtPrice"
                       class="form-control"
                       value="<?php echo e($product['gia_sanpham']); ?>"
                       min="0"
                       required>
            </div>

            <div class="col-md-6 form-group">
                <label>Phần trăm giảm (%)</label>
                <input type="number"
                       name="txtSalePrice"
                       class="form-control"
                       value="<?php echo e($product['phantram_giam']); ?>"
                       min="0"
                       max="100">
            </div>

        </div>

        <div class="form-group">
            <label>Số lượng sản phẩm</label>
            <input type="number"
                   name="txtNumber"
                   class="form-control"
                   value="<?php echo e($product['soluong']); ?>"
                   min="0"
                   required>
        </div>

        <div class="form-group">
            <label>Chọn hình ảnh sản phẩm</label>

            <input type="file"
                   name="FileImage"
                   class="form-control"
                   accept="image/jpeg,image/png,image/webp">

            <input type="hidden"
                   name="image"
                   value="<?php echo e($image); ?>">

            <div>
                <p style="margin-top: 10px; font-weight: bold;">
                    Hình ảnh hiện tại:
                </p>

                <?php if (!empty($image)) { ?>
                    <img src="<?php echo e($imagePath); ?>"
                         class="preview-image"
                         alt="Ảnh sản phẩm">
                <?php } else { ?>
                    <p>Chưa có hình ảnh.</p>
                <?php } ?>
            </div>
        </div>

        <div class="form-group">
            <label>Nhập từ khóa cho khách hàng tìm kiếm</label>
            <input type="text"
                   name="txtKeyword"
                   class="form-control"
                   value="<?php echo e($product['tukhoa']); ?>"
                   placeholder="Nhập từ khóa tìm kiếm">
        </div>

        <div class="form-group">
            <label>Mô tả sản phẩm</label>
            <textarea name="txtDescript"
                      class="form-control"
                      rows="4"><?php echo e($product['mota']); ?></textarea>
        </div>

        <div class="row">

            <div class="col-md-6">
                <button type="submit"
                        name="editProduct"
                        class="btn btn-edit">
                    Cập nhật sản phẩm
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
