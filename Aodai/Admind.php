<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quan ly san pham</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 20px;
        }
        .box {
            background: white;
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 20px;
        }
        input {
            padding: 8px;
            margin: 5px;
        }
        button, a {
            padding: 7px 10px;
            border: none;
            text-decoration: none;
            color: white;
            margin: 2px;
        }
        button {
            background: green;
        }
        .sua {
            background: blue;
        }
        .xoa {
            background: red;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 8px;
        }
        img {
            width: 60px;
        }
    </style>
</head>
<body>

<?php
session_start();

// Tao danh sach san pham neu chua co
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = array(
        array('id' => 1, 'name' => 'Ao dai Viet Nam', 'price' => 200, 'img' => '/laptrinh/image/images.png'),
        array('id' => 2, 'name' => 'Ao dai cach tan', 'price' => 1000, 'img' => '/laptrinh/image/images.png')
    );
}
$ten = '';
$gia = '';
$anh = '';
$id_sua = '';
$dang_sua = false;

// Them hoac sua san pham
if (isset($_POST['luu'])) {
    $ten = $_POST['ten'];
    $gia = $_POST['gia'];
    $anh = $_POST['anh'];
    $id_sua = $_POST['id'];

    if ($ten != '' && $gia != '' && $anh != '') {
        if ($id_sua == '') {
            // Them san pham
            $id_moi = 1;

            foreach ($_SESSION['products'] as $san_pham) {
                if ($san_pham['id'] >= $id_moi) {
                    $id_moi = $san_pham['id'] + 1;
                }
            }

            $_SESSION['products'][] = array(
                'id' => $id_moi,
                'name' => $ten,
                'price' => $gia,
                'img' => $anh
            );
        } else {
            // Sua san pham
            for ($i = 0; $i < count($_SESSION['products']); $i++) {
                if ($_SESSION['products'][$i]['id'] == $id_sua) {
                    $_SESSION['products'][$i]['name'] = $ten;
                    $_SESSION['products'][$i]['price'] = $gia;
                    $_SESSION['products'][$i]['img'] = $anh;
                }
            }
        }

        header('Location: Admind.php');
        exit;
    }
}

// Xoa san pham
if (isset($_GET['xoa'])) {
    $id_xoa = $_GET['xoa'];
    $danh_sach_moi = array();

    foreach ($_SESSION['products'] as $san_pham) {
        if ($san_pham['id'] != $id_xoa) {
            $danh_sach_moi[] = $san_pham;
        }
    }

    $_SESSION['products'] = $danh_sach_moi;
    header('Location: Admind.php');
    exit;
}

// Lay thong tin san pham de sua
if (isset($_GET['sua'])) {
    $id_sua = $_GET['sua'];

    foreach ($_SESSION['products'] as $san_pham) {
        if ($san_pham['id'] == $id_sua) {
            $ten = $san_pham['name'];
            $gia = $san_pham['price'];
            $anh = $san_pham['img'];
            $dang_sua = true;
        }
    }
}
?>

<h1>Quan ly san pham ao dai</h1>

<div class="box">
    <h2><?php if ($dang_sua) { echo 'Sua san pham'; } else { echo 'Them san pham'; } ?></h2>

    <form method="post">
        <input type="hidden" name="id" value="<?php echo $id_sua; ?>">

        Ten san pham:<br>
        <input type="text" name="ten" value="<?php echo $ten; ?>"><br>

        Gia:<br>
        <input type="number" name="gia" value="<?php echo $gia; ?>"><br>

        Duong dan anh:<br>
        <input type="text" name="anh" value="<?php echo $anh; ?>"><br>

        <button type="submit" name="luu">
            <?php if ($dang_sua) { echo 'Luu sua'; } else { echo 'Them'; } ?>
        </button>

        <?php if ($dang_sua) { ?>
            <a href="Admind.php" class="xoa">Huy</a>
        <?php } ?>
    </form>
</div>

<div class="box">
    <h2>Danh sach san pham</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Hinh anh</th>
            <th>Ten</th>
            <th>Gia</th>
            <th>Thao tac</th>
        </tr>

        <?php foreach ($_SESSION['products'] as $san_pham) { ?>
            <tr>
                <td><?php echo $san_pham['id']; ?></td>
                <td><img src="<?php echo $san_pham['img']; ?>" alt="Anh san pham"></td>
                <td><?php echo $san_pham['name']; ?></td>
                <td><?php echo $san_pham['price']; ?> đ</td>
                <td>
                    <a class="sua" href="Admind.php?sua=<?php echo $san_pham['id']; ?>">Sua</a>
                    <a class="xoa"
                       href="Admind.php?xoa=<?php echo $san_pham['id']; ?>"
                       onclick="return confirm('Xoa san pham nay?');">Xoa</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
