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
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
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
}

$products = &$_SESSION['products'];

// Khởi tạo giỏ hàng
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Xử lý thêm sản phẩm
if (isset($_POST['add'])) {
    $newProduct = [
        "id" => empty($products) ? 1 : max(array_column($products, 'id')) + 1,
        "name" => $_POST['name'],
        "price" => $_POST['price'],
        "image" => $_POST['image']
    ];

    $products[] = $newProduct;
}

// Xử lý sửa sản phẩm
if (isset($_POST['update'])) {
    foreach ($products as &$product) {
        if ($product['id'] == $_POST['id']) {
            $product['name'] = $_POST['name'];
            $product['price'] = $_POST['price'];
            $product['image'] = $_POST['image'];
            break;
        }
    }
    unset($product);
}

// Xử lý xóa sản phẩm
if (isset($_POST['delete'])) {
    foreach ($products as $key => $product) {
        if ($product['id'] == $_POST['id']) {
            unset($products[$key]);
            break;
        }
    }
    $products = array_values($products);
}

// Xử lý giỏ hàng
if (isset($_POST['add_cart'])) {
    $id = $_POST['product_id'];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
}

$cart_count = array_sum($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý sản phẩm</title>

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
    margin-bottom: 25px;
}

.admin {
    width: 450px;
    margin: 30px auto;
    padding: 20px;
    border: 1px solid #ddd;
}

.admin h3 {
    text-align: center;
}

.admin input {
    width: 100%;
    padding: 10px;
    margin-bottom: 12px;
    border: 1px solid #ccc;
}

button {
    background-color: white;
    border: 1px solid #d4c45a;
    padding: 7px 12px;
    cursor: pointer;
}

button:hover {
    background-color: #f5edc5;
}

.container {
    display: flex;
    justify-content: center;
    align-items: stretch;
    gap: 25px;
    flex-wrap: wrap;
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

.actions {
    display: flex;
    justify-content: center;
    gap: 5px;
    margin-top: 8px;
}

.edit {
    border-color: #3498db;
}

.delete {
    border-color: #e74c3c;
}

</style>
</head>

<body>

<!-- FORM THÊM / SỬA -->
<div class="admin">

    <h3>Quản lý sản phẩm</h3>

    <form method="POST">

        <input type="hidden" name="id" id="id">

        <input type="text" name="name" id="name"
               placeholder="Tên sản phẩm" required>

        <input type="number" name="price" id="price"
               placeholder="Giá sản phẩm" required>

        <input type="text" name="image" id="image"
               placeholder="Link hình ảnh" required>

        <button type="submit" name="add" id="btnAdd">
            Thêm sản phẩm
        </button>

        <button type="submit" name="update" id="btnUpdate"
                style="display:none">
            Lưu chỉnh sửa
        </button>

    </form>

</div>

<h3>Sản phẩm bán chạy</h3>

<div class="container">

<?php foreach ($products as $product) { ?>

    <div class="product">

        <img src="<?php echo htmlspecialchars($product['image']); ?>"
             alt="<?php echo htmlspecialchars($product['name']); ?>">

        <div class="product-name">
            <?php echo htmlspecialchars($product['name']); ?>
        </div>

        <div class="price">
            <?php echo number_format($product['price'], 0, ',', '.') . 'đ'; ?>
        </div>

        <!-- Thêm giỏ hàng -->
        <form method="POST">
            <input type="hidden" name="product_id"
                   value="<?php echo $product['id']; ?>">

            <button type="submit" name="add_cart">
                🛒 Thêm giỏ hàng
            </button>
        </form>

        <div class="actions">

            <!-- Nút sửa -->
            <button class="edit"
                onclick="editProduct(
                    '<?php echo $product['id']; ?>',
                    '<?php echo htmlspecialchars(addslashes($product['name'])); ?>',
                    '<?php echo $product['price']; ?>',
                    '<?php echo htmlspecialchars(addslashes($product['image'])); ?>'
                )">
                Sửa
            </button>

            <!-- Nút xóa -->
            <form method="POST"
                  onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">

                <input type="hidden" name="id"
                       value="<?php echo $product['id']; ?>">

                <button type="submit" name="delete" class="delete">
                    Xóa
                </button>

            </form>

        </div>

    </div>

<?php } ?>

</div>

<script>

function editProduct(id, name, price, image) {

    document.getElementById("id").value = id;
    document.getElementById("name").value = name;
    document.getElementById("price").value = price;
    document.getElementById("image").value = image;

    document.getElementById("btnAdd").style.display = "none";
    document.getElementById("btnUpdate").style.display = "inline-block";

    window.scrollTo(0, 0);
}

</script>

</body>
</html>