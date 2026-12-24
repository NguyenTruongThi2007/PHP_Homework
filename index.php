<?php
$modelDir = is_dir(__DIR__.'/Model') ? __DIR__.'/Model' : __DIR__.'/model';
require_once $modelDir.'/connect.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$prd = is_array($_SESSION['cart'] ?? null) ? count($_SESSION['cart']) : 0;

function shopEscape($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function shopQuery($db, $sql) {
    $rows = mysqli_query($db, $sql);
    if (!$rows) throw new RuntimeException(mysqli_error($db));
    return $rows;
}

// Chỉ dùng tên bảng và cột lấy từ MySQL.
function shopField($names, $options) {
    foreach ($options as $name) {
        if (isset($names[$name])) return '`'.str_replace('`','``',$names[$name]).'`';
    }
    return null;
}

function shopProducts($db) {
    $rows = shopQuery($db, 'SHOW TABLES');
    $tables = [];
    while ($row = mysqli_fetch_row($rows)) $tables[strtolower($row[0])] = $row[0];
    $table = shopField($tables, ['products','sanpham','product','san_pham']);
    if (!$table) return 'Không tìm thấy bảng sản phẩm. Kiểm tra tên database trong Model/connect.php và tên bảng trong phpMyAdmin.';

    $rows = shopQuery($db, "SHOW COLUMNS FROM $table");
    $fields = [];
    while ($row = mysqli_fetch_assoc($rows)) {
        $fields[strtolower(str_replace('_','',$row['Field']))] = $row['Field'];
    }
    $id = shopField($fields, ['id','idproduct','productid','masp','masanpham','idsp','idsanpham']);
    $name = shopField($fields, ['name','productname','nameproduct','tensp','tensanpham','ten']);
    $price = shopField($fields, ['price','gia','giasp','giasanpham','dongia','giaban']);
    $image = shopField($fields, ['image','hinhanh','anh','hinh','anhsp','img']) ?? 'NULL';
    $category = shopField($fields, ['categoryid','idcategory','iddanhmuc','danhmucid','madm','madanhmuc','iddm','idloai','maloai']);
    $status = shopField($fields, ['status','trangthai']);
    if (!$id || !$name || !$price) return "Kiểm tra các cột mã, tên và giá trong bảng $table.";

    // Giữ điều kiện lọc của trang cũ. Nếu không có cột danh mục, dùng một danh sách chung.
    $groups = $category ? [
        'Sản phẩm mới' => "WHERE $category = 3".($status ? " AND $status = 0" : ''),
        'Thời Trang Nam' => "WHERE $category = 1 LIMIT 8",
        'Thời Trang Nữ' => "WHERE $category = 2 LIMIT 8"
    ] : ['Sản phẩm' => "ORDER BY $id DESC LIMIT 24"];
    $products = [];
    foreach ($groups as $title => $filter) {
        $sql = "SELECT $id AS id, $name AS name, $price AS price, $image AS image FROM $table $filter";
        $products[$title] = shopQuery($db, $sql);
    }
    return $products;
}

function shopImage($value) {
    $path = trim(str_replace(chr(92), '/', (string)$value));
    if (preg_match('~^https?://~i', $path)) return $path;
    $path = preg_replace('~^(?:[./]+|Database/)+~i', '', $path);
    if (!$path || strpos($path, '..') !== false) return '';
    foreach (['','images/','uploads/','images/products/','Admin/uploads/'] as $dir) {
        if (is_file(__DIR__.'/'.$dir.$path)) return implode('/', array_map('rawurlencode', explode('/', $dir.$path)));
    }
    return '';
}
try {
    $shopGroups = shopProducts($conn);
} catch (Throwable $error) {
    error_log($error->getMessage());
    $shopGroups = 'Không đọc được sản phẩm. Kiểm tra kết nối MySQL và nhật ký lỗi PHP.';
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Fashion MyLiShop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <meta name="title" content="Fashion MyLiShop - fashion mylishop" />
    <meta name="description" content="Fashion MyLiShop - fashion mylishop" />
    <meta name="keywords" content="Fashion MyLiShop - fashion mylishop" />
    <meta name="author" content="Hôih My" />
    <meta name="author" content="Y Blir" /> -->
    <link rel="icon" type="image/png" href="images/logohong.png">

    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> -->
    <link rel="stylesheet" type="text/css" href="admin/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
    <!-- <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js" charset="utf-8"></script> -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <!-- <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css'> -->

    <!-- customer js -->
    <script src='js/wow.js'></script>
    <script type="text/javascript" src="js/mylishop.js"></script>
    <!-- customer css -->
    <link rel="stylesheet" type="text/css" href="css/animate.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">

</head>

<body>
    <!-- button top -->
    <a href="#" class="back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- background -->
    <!-- <div class="container-fluid">
    </div> -->
    <!-- /background -->

    <!-- Header -->
    <?php include($modelDir."/header.php"); ?>
    <!-- /header -->

    <div class="main">
        <!-- slide -->
        <script>
        // Slide cũ có thể dùng đường dẫn ../images/ tính từ thư mục Admin.
        document.addEventListener('error', function(event) {
            var img = event.target;
            if (!(img instanceof HTMLImageElement) || !img.closest('.carousel') || img.dataset.retried) return;
            var src = img.getAttribute('src') || '';
            if (src.startsWith('../')) {
                img.dataset.retried = '1';
                img.src = src.replace(/^(?:[.][.]\/)+/, '');
            }
        }, true);
        </script>
        <?php include($modelDir."/slide.php"); ?>
        <!-- class="clearfix" -->

        <!-- Banner -->
        <?php include($modelDir."/banner.php"); ?>
        <!-- /banner -->

        <!-- Content -->
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="product-main">
                        <?php if (is_string($shopGroups)): ?>
                            <p class="alert alert-warning"><?= shopEscape($shopGroups) ?></p>
                        <?php else: foreach ($shopGroups as $title => $items): ?>
                            <div class="title-product-main">
                                <h3 class="section-title"><?= shopEscape($title) ?></h3>
                            </div>
                            <div class="content-product-main">
                                <div class="row">
                                    <?php if (!mysqli_num_rows($items)): ?>
                                        <p class="col-xs-12 text-center">Chưa có sản phẩm trong mục này.</p>
                                    <?php endif; ?>
                                    <?php while ($item = mysqli_fetch_assoc($items)):
                                        $src = shopImage($item['image']);
                                        $key = rawurlencode($item['id']);
                                    ?>
                                    <div class="col-md-3 col-sm-6 text-center">
                                        <div class="thumbnail">
                                            <div class="hoverimage1">
                                                <?php if ($src): ?>
                                                    <img src="<?= shopEscape($src) ?>" alt="<?= shopEscape($item['name']) ?>" style="width:100%;height:300px;object-fit:contain">
                                                <?php else: ?>
                                                    <p>Chưa có ảnh</p>
                                                <?php endif; ?>
                                            </div>
                                            <div class="name-product"><?= shopEscape($item['name']) ?></div>
                                            <div class="price">Giá: <?= shopEscape($item['price']) ?><sup> đ</sup></div>
                                            <div class="product-info">
                                                <a class="btn btn-primary" href="addcart.php?id=<?= $key ?>">♥ Mua hàng ♥</a>
                                                <a class="btn btn-primary" href="detail.php?id=<?= $key ?>">♥ Chi Tiết ♥</a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        <?php endforeach; endif; ?>
                    </div> <!-- /product-main -->
                </div> <!-- /col -->

            </div><!-- /row -->
        </div><!-- /container -->
    </div>
    <!-- /main -->
    <!-- partner -->
    <div class="container">
        <div class="title-product-main">
            <h3 class="section-title">Hãng Thời Trang Nổi Tiếng</h3>
        </div>
        <?php include($modelDir."/partner.php"); ?>
    </div>
    <!-- /partner -->

    <!-- footer -->
    <div class="container">
        <?php include($modelDir."/footer.php"); ?>
    </div>
    <!-- /footer -->

    <script>
    if (window.WOW) new WOW().init();
    </script>
    <script type="text/javascript" src="https://forum.vietdesigner.net/data/codes/snowstorm.js"></script>
</body>

</html>