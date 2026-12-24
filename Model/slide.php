<?php
require_once __DIR__ . '/connect.php';

$sql = "SELECT image FROM slides WHERE status = 1";
$result = mysqli_query($conn, $sql);

$slides = [];

while ($row = mysqli_fetch_assoc($result)) {
    $slides[] = $row['image'];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Slide thời trang</title>

    <link rel="stylesheet"
          href="../bower_components/bootstrap/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        #myCarousel {
            width: 100%;
            margin: auto;
        }

        .carousel-inner .item img {
            width: 100%;
            height: 650px;
            object-fit: contain;
        }

        .carousel-indicators li {
            width: 12px;
            height: 12px;
        }

        @media (max-width: 768px) {
            .carousel-inner .item img {
                height: 300px;
            }
        }
        .arrow-slide {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 50px;
            font-weight: bold;
            color: white;
            text-shadow: 0 2px 5px black;
            transition: 0.3s;
        }

        .carousel-control:hover .arrow-slide {
            color: #ffdc00;
            font-size: 60px;
        }

        .carousel-control {
            opacity: 1;
        }
    </style>
</head>

<body>

<div class="container">

    <?php if (count($slides) > 0) { ?>

        <div id="myCarousel"
             class="carousel slide"
             data-ride="carousel"
             data-interval="3000">

            <!-- Các nút tròn chọn slide -->
            <ol class="carousel-indicators">

                <?php for ($i = 0; $i < count($slides); $i++) { ?>

                    <li data-target="#myCarousel"
                        data-slide-to="<?php echo $i; ?>"
                        class="<?php echo $i == 0 ? 'active' : ''; ?>">
                    </li>

                <?php } ?>

            </ol>

                    <div class="carousel-inner">

                        <?php foreach ($slides as $i => $image) { ?>

                    <div class="item <?php echo $i == 0 ? 'active' : ''; ?>">

                        <img src="../<?php echo htmlspecialchars($image); ?>"
                            alt="Slide <?php echo $i + 1; ?>">

                    </div>

                <?php } ?>

                </div>
                

                <!-- Nút Previous -->
                <a class="left carousel-control"
                href="#myCarousel"
                data-slide="prev">

                    <span class="arrow-slide">&#10094;</span>
                    <span class="sr-only">Previous</span>

                </a>

                <!-- Nút Next -->
                <a class="right carousel-control"
                href="#myCarousel"
                data-slide="next">

                    <span class="arrow-slide">&#10095;</span>
                    <span class="sr-only">Next</span>

                </a>

        </div>

    <?php } else { ?>

        <div class="alert alert-warning">
            Chưa có hình ảnh slide trong database.
        </div>

    <?php } ?>

</div>

<!-- Thư viện JavaScript -->
<script src="../bower_components/jquery/dist/jquery.min.js"></script>

<script src="../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

</body>
</html>