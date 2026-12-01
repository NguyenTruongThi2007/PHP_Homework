<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
session_start();

// Danh sách sản phẩm
$products = [
    [
        "id" => 1,
        "name" => "Áo dài thêu họa tiết VTC",
        "price" => 1220000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRV2g25gXqrnNeuKVpxcv7zIhDNgvUP6u_rUnJyjTswBWH3T3x6182LBawx&s=10"
    ],
    [
        "id" => 2,
        "name" => "Áo dài truyền thống",
        "price" => 4000000,
        "image" => "https://aodainhaann.com/wp-content/uploads/2025/05/IMG_7920.jpeg"
    ],
    [
        "id" => 3,
        "name" => "Áo dài",
        "price" => 3500000,
        "image" => "https://format.vn/media/catalog/product/1/0/10000723.jpg"
    ],
    [
        "id" => 4,
        "name" => "Áo dài hiện đại",
        "price" => 5640000,
        "image" => "https://images2.thanhnien.vn/528068263637045248/2023/9/6/anh-7-16939895927281801749490.jpg"
    ]
];

// Khởi tạo giỏ hàng
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Xử lý thêm sản phẩm vào giỏ hàng
if (isset($_POST['add_cart'])) {
    $id = $_POST['product_id'];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
}

// Tính tổng số sản phẩm trong giỏ hàng
$cart_count = array_sum($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm bán chạy</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 25px;
            color: #333;
        }

        h3 {
            font-size: 20px;
            font-weight: normal;
            margin-bottom: 35px;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: stretch;
            gap: 25px;
        }

        .product {
            width: 200px;
            min-height: 410px;
            border: 1px solid #ddd;
            padding: 6px;
            text-align: center;
            display: flex;
            flex-direction: column;
        }

        .product img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .product-name {
            font-size: 16px;
            margin: 8px 0;
            min-height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .price {
            font-size: 13px;
            margin-bottom: 8px;
        }

        button {
            background-color: white;
            border: 1px solid #d4c45a;
            padding: 5px 10px;
            cursor: pointer;
        }

        button:hover {
            background-color: #f5edc5;
        }

        .cart {
            margin-bottom: 20px;
            text-align: right;
        }
    </style>
</head>

<body>

    <h3>Sản phẩm bán chạy</h3>

    <div class="container">

        <?php foreach ($products as $product) { ?>

            <div class="product">

                <img src="<?php echo $product['image']; ?>"
                     alt="<?php echo $product['name']; ?>">

                <div class="product-name">
                    <?php echo $product['name']; ?>
                </div>

                <div class="price">
                    <?php echo number_format($product['price'], 0, ',', '.') . 'đ'; ?>
                </div>

                <form method="POST">

                    <input type="hidden"
                           name="product_id"
                           value="<?php echo $product['id']; ?>">

                    <button type="submit" name="add_cart">
                        🛒
                    </button>

                </form>

            </div>

        <?php } ?>

    </div>

</body>
</html>

</body>
</html>