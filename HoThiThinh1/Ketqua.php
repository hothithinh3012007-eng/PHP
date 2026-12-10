<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kết quả thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container mt-5">
        <div class="card p-4 shadow-lg">
            <h2 class="text-success">Thanh toán thành công</h2>
            <p>Bạn đã thanh toán <?= $paymentMessage ?>.</p>
            <a class="btn btn-primary" href="Giaodien.php">Quay lại biểu mẫu</a>
        </div>
    </main>
</body>
</html>