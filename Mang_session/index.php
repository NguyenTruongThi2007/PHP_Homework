<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>
</head>

<body>

    <h1>Thêm sản phẩm mới</h1>

    <form action="process.php" method="post">

        <label for="productName">Tên sản phẩm:</label>
        <input type="text" id="productName" name="productName" required>

        <br><br>

        <label for="productPrice">Giá sản phẩm:</label>
        <input type="number" id="productPrice" name="productPrice" required>

        <br><br>

        <button type="submit">Thêm sản phẩm</button>

    </form>

    <div id="productList">
        <h2>Danh sách sản phẩm</h2>

        <ul>
            <?php
                // Bắt đầu phiên làm việc
                session_start();

                // Kiểm tra nếu phiên đã có sản phẩm
                if (isset($_SESSION['products'])) {

                    foreach ($_SESSION['products'] as $product) {
                        echo "<li>{$product['name']} - {$product['price']} VND</li>";
                    }

                } else {
                    echo "<li>Chưa có sản phẩm nào.</li>";
                }
            ?>
        </ul>
    </div>

</body>
</html>
