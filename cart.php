<?php
session_start();

$products = [
    1 => ["name" => "منتج العناية بالبشرة", "price" => 2500],
    2 => ["name" => "زيت طبيعي للشعر", "price" => 3000],
    3 => ["name" => "كريم العناية بالجسم", "price" => 2000],
    4 => ["name" => "مجموعة أدوات تجميل", "price" => 4000]
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['add_to_cart'])) {
    $id = (int) $_POST['product_id'];

    if (isset($products[$id])) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    }

    header("Location: cart.php");
    exit;
}

if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $quantity) {
        $id = (int) $id;
        $quantity = (int) $quantity;

        if (isset($products[$id])) {
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id] = min($quantity, 99);
            }
        }
    }

    header("Location: cart.php");
    exit;
}

if (isset($_GET['remove'])) {
    $id = (int) $_GET['remove'];
    unset($_SESSION['cart'][$id]);

    header("Location: cart.php");
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سلة المشتريات | FLOW</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container section">
    <h1>سلة المشتريات 🛒</h1>

    <?php if (empty($_SESSION['cart'])): ?>

        <p>السلة فارغة حاليًا.</p>
        <a href="products.php" class="main-btn">تصفح المنتجات</a>

    <?php else: ?>

        <form method="POST" action="cart.php">
            <?php foreach ($_SESSION['cart'] as $id => $quantity): ?>
                <?php if (isset($products[$id])): ?>
                    <?php
                    $subtotal = $products[$id]['price'] * $quantity;
                    $total += $subtotal;
                    ?>

                    <div class="product">
                        <div class="product-info">
                            <h3>
                                <?php echo htmlspecialchars($products[$id]['name']); ?>
                            </h3>

                            <p>
                                السعر:
                                <?php echo number_format($products[$id]['price']); ?>
                                ريال
                            </p>

                            <label>الكمية:</label>
                            <input
                                type="number"
                                name="quantity[<?php echo $id; ?>]"
                                value="<?php echo $quantity; ?>"
                                min="0"
                                max="99"
                            >

                            <p>
                                المجموع:
                                <?php echo number_format($subtotal); ?>
                                ريال
                            </p>

                            <a href="cart.php?remove=<?php echo $id; ?>">
                                حذف المنتج
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

            <h2>
                الإجمالي:
                <?php echo number_format($total); ?> ريال
            </h2>

            <button type="submit" name="update_cart" class="main-btn">
                تحديث السلة
            </button>

            <a href="checkout.php" class="main-btn">
                إتمام الشراء
            </a>
        </form>

    <?php endif; ?>
</main>

</body>
</html>