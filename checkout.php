<?php
session_start();
require_once __DIR__ . '/config/database.php';

$products = [
    1 => ["name" => "منتج العناية بالبشرة", "price" => 2500],
    2 => ["name" => "زيت طبيعي للشعر", "price" => 3000],
    3 => ["name" => "كريم العناية بالجسم", "price" => 2000],
    4 => ["name" => "مجموعة أدوات تجميل", "price" => 4000]
];

if (empty($_SESSION['cart'])) {
    header("Location: products.php");
    exit;
}

$total = 0;

foreach ($_SESSION['cart'] as $id => $quantity) {
    if (isset($products[$id])) {
        $total += $products[$id]['price'] * $quantity;
    }
}

$success = false;
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '' || $phone === '' || $address === '') {
        $error = "يرجى تعبئة جميع البيانات.";
    } else {
        $user_id = $_SESSION['user_id'] ?? null;

        $stmt = $conn->prepare(
            "INSERT INTO orders (user_id, customer_name, phone, address, total)
     VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "isssd",
            $user_id,
            $name,
            $phone,
            $address,
            $total
        );

        if ($stmt->execute()) {
            $_SESSION['cart'] = [];
            $success = true;
        } else {
            $error = "تعذر حفظ الطلب، حاول مرة أخرى.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إتمام الشراء | FLOW</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

        <?php include __DIR__ . '/includes/header.php'; ?>

    <main class="container section">
        <h1>إتمام الشراء</h1>

            <?php if ($success): ?>

            <h2>تم استلام طلبك بنجاح!</h2>
            <p>شكرًا لثقتك بمتجر FLOW.</p>
            <a href="products.php" class="main-btn">العودة إلى المنتجات</a>

            <?php else: ?>

            <h2>إجمالي الطلب: <?php echo number_format($total); ?> ريال</h2>

                <?php if ($error !== ''): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>

            <form method="POST" action="checkout.php">
                <label>الاسم الكامل</label>
                <input type="text" name="name" required>

                <label>رقم الهاتف</label>
                <input type="tel" name="phone" required>

                <label>عنوان التوصيل</label>
                <textarea name="address" required></textarea>

                <button type="submit" class="main-btn">
                    تأكيد الطلب
                </button>
            </form>

            <?php endif; ?>
    </main>

</body>

</html>