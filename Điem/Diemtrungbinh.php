
<?php
$diem1 = trim($_GET["diem_hk1"] ?? "");
$diem2 = trim($_GET["diem_hk2"] ?? "");

if ($diem1 == "" || $diem2 == "") {
    $loi = "Vui lòng nhập đủ điểm!";
} elseif (!is_numeric($diem1) || !is_numeric($diem2)) {
    $loi = "Điểm phải là số!";
} elseif ($diem1 < 0 || $diem1 > 10 || $diem2 < 0 || $diem2 > 10) {
    $loi = "Điểm phải từ 0 đến 10!";
} else {
    $dtb = ($diem1 + $diem2) / 2;

    if ($dtb >= 8) {
        $xet = "Giỏi";
    } elseif ($dtb >= 6.5) {
        $xet = "Khá";
    } elseif ($dtb >= 5) {
        $xet = "Trung bình";
    } else {
        $xet = "Yếu";
    }
}
?>
