<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="/laptrinh/">
    <title>Ao dai Viet Nam</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px 5px;
            background: #ffffff;
            color: #111111;
            font-family: "Times New Roman", serif;
        }

        .products {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start;
            gap: 15px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .product {
            flex: 0 0 200px;
            min-width: 0;
        }

        .product img {
            width: 100%;
            height: 390px;
            display: block;
            object-fit: cover;
            border: 1px solid #777777;
        }

        .product h3 {
            margin: 16px 0 12px;
            font-size: 20px;
            line-height: 1.15;
        }

        .product p {
            margin: 0;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <?php
    session_start();

    if (!isset($_SESSION['products'])) {
        $_SESSION['products'] = array(
            array('id' => 1, 'img' => '/laptrinh/image/images.png', 'name' => 'Áo dài Việt Nam', 'price' => 200),
            array('id' => 2, 'img' => '/laptrinh/image/images.png', 'name' => 'Áo dài cách tân', 'price' => 1000),
            array('id' => 3, 'img' => '/laptrinh/image/images.png', 'name' => 'Áo dài truyền thống', 'price' => 1000),
            array('id' => 4, 'img' => '/laptrinh/image/images.png', 'name' => 'Áo dài lễ hội', 'price' => 1000)
        );
    }

    echo '<div class="products">';
    foreach ($_SESSION['products'] as $value) {
        $image = $value['img'];
        echo '<div class="product">';
        echo '<img src="' . $image . '" alt="Ảnh sản phẩm" onerror="this.src=\'image/images.png\'">';
        echo '<h3>' . $value['name'] . '</h3>';
        echo '<p>Giá: ' . $value['price'] . ' đ</p>';
        echo '</div>';
    }
    echo '</div>';
    ?>
</body>
</html>