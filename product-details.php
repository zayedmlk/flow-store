<?php
$products = [
    1 => [
        "name" => "منتج العناية بالبشرة",
        "price" => 2500,
        "description" => "منتج للعناية بالبشرة والمحافظة على نعومتها."
    ],
    2 => [
        "name" => "زيت طبيعي للشعر",
        "price" => 3000,
        "description" => "زيت طبيعي للعناية بالشعر وترطيبه."
    ],
    3 => [
        "name" => "كريم العناية بالجسم",
        "price" => 2000,
        "description" => "كريم للعناية بالجسم والمحافظة على ترطيبه."
    ],
    4 => [
        "name" => "مجموعة أدوات تجميل",
        "price" => 4000,
        "description" => "مجموعة من أدوات التجميل والعناية الشخصية."
    ]
];

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$product = $products[$id] ?? null;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل المنتج | FLOW</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container section">

    <?php if ($product): ?>

        <div class="product-info">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>

            <p><?php echo htmlspecialchars($product['description']); ?></p>

            <p class="price">
                <?php echo number_format($product['price']); ?> ريال
            </p>
            <form action="cart.php" method="POST">
    <input type="hidden" name="product_id"
           value="<?php echo $id; ?>">

    <button type="submit" name="add_to_cart"
            class="main-btn">
        أضف إلى السلة 🛒
    </button>
</form>

            <a href="products.php" class="main-btn">
                العودة إلى المنتجات
            </a>
        </div>

    <?php else: ?>

        <h2>المنتج غير موجود</h2>

        <a href="products.php" class="main-btn">
            العودة إلى المنتجات
        </a>

    <?php endif; ?>

</main>

</body>
</html>