<?php
session_start();

require_once __DIR__ . '/config/database.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT id, name, password FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            $message = "تم تسجيل الدخول بنجاح";

        } else {
            $message = "كلمة المرور غير صحيحة";
        }

    } else {
        $message = "البريد الإلكتروني غير مسجل";
    }

    $stmt->close();
}
?>






<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - FLOW</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container section">
    <h1 class="section-title">تسجيل الدخول</h1>

    <div class="product">
        <div class="product-info">
               <?php if($message !== " "): ?>
                <p>
                    <?php echo htmlspecialchars($message); ?>
                </p>
                <?php endif; ?>

            <form method="POST" action="">

                <label>البريد الإلكتروني</label>
                <input type="email" name="email" required>

                <label>كلمة المرور</label>
                <input type="password" name="password" required>

                <button type="submit" class="main-btn">
                    دخول
                </button>

            </form>

            <p>
                ليس لديك حساب؟
                <a href="register.php">إنشاء حساب جديد</a>
            </p>

        </div>
    </div>
</main>

</body>
</html>