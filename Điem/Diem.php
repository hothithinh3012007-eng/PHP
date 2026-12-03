
<?php
$dtb = "";
$loi = "";
$xet = "";

if (isset($_GET['ok'])) {
    include "diemtrungbinh.php";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xét học lực</title>
    <style>
        * {
            box-sizing: border-box;
        }

        

        main {
            width: 100%;
            max-width: 460px;
            margin: 0 auto;
            padding: 30px;
            background: #ffffff;
            border: 1px solid #e3e9f2;
            border-radius: 12px;
           
        }

        h1 {
            margin: 0 0 24px;
            color: #2457a7;
            font-size: 25px;
            text-align: center;
        }

        form p {
            margin: 0 0 16px;
            font-size: 15px;
            font-weight: 600;
        }

        input,
        select {
            width: 100%;
            margin-top: 7px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #243047;
            font: inherit;
        }

        

        button {
            width: 100%;
            margin-top: 4px;
            padding: 11px 16px;
            border: 0;
            border-radius: 6px;
            background: #2864bd;
            color: #ffffff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover {
            background: #1e4f99;
        }

        .result {
            margin: 20px 0 0;
            padding: 12px 14px;
            border-radius: 6px;
            background: #eef5ff;
            color: #2457a7;
            font-size: 16px;
        }

    
    </style>
</head>
<body>
    <main>
        <h1>XÉT HỌC LỰC</h1>
        <form action="" method="get">
            <p>
                HK1: <input type="number" name="diem_hk1" min="0" max="10"
                            value="<?php echo isset($_GET['diem_hk1']) ? $_GET['diem_hk1'] : ''; ?>">
            </p>
            <p>
                HK2: <input type="number" name="diem_hk2" min="0" max="10"
                            value="<?php echo isset($_GET['diem_hk2']) ? $_GET['diem_hk2'] : ''; ?>">
            </p>
            <p>
                Năm:
                <select name="nam">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                </select>
            </p>
            <p>
                ĐTB:
                <input type="text" name="dtb"
                       value="<?php echo isset($dtb) ? $dtb : ''; ?>">
            </p>
            <button type="submit" name="ok" value="1">OK</button>
        </form>

        <?php if ($loi != "") { ?>
            <h2 class="result"><?php echo $loi; ?></h2>
        <?php } elseif ($xet != "") { ?>
            <h2 class="result">Nhận xét: <?php echo $xet; ?></h2>
        <?php } ?>
    </main>
</body>
</html>
