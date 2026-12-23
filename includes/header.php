<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
    <div class="container navbar">

        <div class="logo">FLOW 🌿</div>

        <ul class="nav-links">
            <li><a href="index.php">الرئيسية</a></li>
            <li><a href="products.php">المنتجات</a></li>
            <li><a href="cart.php">السلة</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li>
                    <span>مرحبًا،
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </span>
                </li>
                <li><a href="logout.php">تسجيل الخروج</a></li>
            <?php else: ?>
                <li><a href="login.php">تسجيل الدخول</a></li>
            <?php endif; ?>
        </ul>

        <a href="cart.php" class="cart">سلة المشتريات 🛒</a>

    </div>
</header>