
<?php
require_once __DIR__ . '/../Model/connect.php';

// Thông báo
if (isset($_GET['ps'])) {
    echo "<script>alert('Bạn đã xóa sản phẩm thành công!');</script>";
}
if (isset($_GET['pf'])) {
    echo "<script>alert('Không thể xóa sản phẩm!');</script>";
}
if (isset($_GET['addps'])) {
    echo "<script>alert('Bạn đã thêm sản phẩm thành công!');</script>";
}
if (isset($_GET['addpf'])) {
    echo "<script>alert('Thêm sản phẩm thất bại!');</script>";
}

// Truy vấn đúng tên bảng và cột
$sql = "SELECT * FROM sanpham ORDER BY id_sanpham DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Lỗi truy vấn: " . mysqli_error($conn));
}

// Chuyển dữ liệu thành chuỗi an toàn
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Tìm đường dẫn hình ảnh
function getProductImage($image) {
    $image = basename((string)$image);

    if ($image == '') {
        return '';
    }

    $paths = [
        [
            'file' => __DIR__ . '/../images/' . $image,
            'url' => '../images/' . $image
        ],
        [
            'file' => __DIR__ . '/images/' . $image,
            'url' => 'images/' . $image
        ]
    ];

    foreach ($paths as $path) {
        if (file_exists($path['file'])) {
            return $path['url'];
        }
    }

    return '';
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Danh sách sản phẩm</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
    body {
        font-family: Arial, sans-serif;
        background: #fff;
        color: #333;
    }

    #page-wrapper {
        padding: 20px 30px;
        background: #fff;
    }

    .page-header {
        font-size: 38px;
        font-weight: 400;
        margin: 0 0 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }

    .product-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 14px;
    }

    .product-table th,
    .product-table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
        vertical-align: middle;
    }

    .product-table th {
        height: 40px;
        font-weight: bold;
        background: #fff;
        text-align: left;
        padding-left: 10px;
    }

    .product-table td {
        height: 112px;
    }

    .product-table tbody tr:nth-child(even) {
        background: #f9f9f9;
    }

    .product-table tbody tr:hover {
        background: #f1f1f1;
    }

    .product-table th:nth-child(1) { width: 5.5%; }
    .product-table th:nth-child(2) { width: 25.5%; }
    .product-table th:nth-child(3) { width: 13.5%; }
    .product-table th:nth-child(4) { width: 14.5%; }
    .product-table th:nth-child(5) { width: 12.5%; }
    .product-table th:nth-child(6) { width: 11.5%; }
    .product-table th:nth-child(7) { width: 10.5%; }
    .product-table th:nth-child(8) { width: 5.5%; }

    .product-img {
        width: 110px;
        height: 110px;
        object-fit: contain;
        display: block;
        margin: auto;
    }

    .action-link {
        display: inline-block;
        text-decoration: none;
        font-size: 21px;
        color: #5145c5;
        transition: 0.2s;
    }

    .action-link:hover {
        color: #292080;
        transform: scale(1.15);
    }

    .empty-row {
        padding: 30px !important;
        color: #999;
    }

    @media(max-width: 900px) {
        #page-wrapper {
            overflow-x: auto;
        }

        .product-table {
            min-width: 900px;
        }
    }
</style>
</head>

<body>

<div id="page-wrapper">

    <h1 class="page-header">Danh sách sản phẩm</h1>

    <table class="product-table">

        <thead>
            <tr>
                <th>STT</th>
                <th>Tên sản phẩm</th>
                <th>Mã danh mục</th>
                <th>Hình ảnh</th>
                <th>Giá</th>
                <th>Giảm giá</th>
                <th>Chỉnh sửa</th>
                <th>Xóa</th>
            </tr>
        </thead>

        <tbody>

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php $stt = 1; ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <?php
                    $imagePath = getProductImage($row['hinhanh']);

                    $discount = (float)$row['phantram_giam'];
                ?>

                <tr>
                    <td><?php echo $stt++; ?></td>

                    <td>
                        <?php echo e($row['ten_sanpham']); ?>
                    </td>

                    <td>
                        <?php echo e($row['id_danhmuc']); ?>
                    </td>

                    <td>
                        <?php if ($imagePath != '') { ?>

                            <img
                                src="<?php echo e($imagePath); ?>"
                                class="product-img"
                                alt="<?php echo e($row['ten_sanpham']); ?>"
                            >

                        <?php } else { ?>

                            <span>Không tìm thấy ảnh</span>

                        <?php } ?>
                    </td>

                    <td>
                        <?php
                            echo number_format(
                                (float)$row['gia_sanpham'],
                                0,
                                ',',
                                '.'
                            );
                        ?> VNĐ
                    </td>

                    <td>
                        <?php
                        echo $discount > 0
                            ? e($discount) . '%'
                            : 'Không giảm';
                        ?>
                    </td>

                    <td>
                        <a
                            class="action-link"
                            href="productedit.php?idProduct=<?php echo urlencode($row['id_sanpham']); ?>"
                            title="Chỉnh sửa"
                        >
                            <i class="fa fa-pencil"></i>
                        </a>
                    </td>

                    <td>
                        <a href="productdelete.php?idProducts=<?php echo $row['id_sanpham']; ?>">
    						<i class="fa fa-trash-o"></i>
						</a>
                    </td>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="8" class="empty-row">
                    Chưa có sản phẩm nào!
                </td>
            </tr>

        <?php } ?>

        </tbody>
    </table>

</div>

</body>
</html>

<?php
mysqli_close($conn);
?>
