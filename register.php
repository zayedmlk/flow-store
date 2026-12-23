<?php
require_once __DIR__ . '/config/database.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $message = "كلمتا المرور غير متطابقتين";
    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "البريد الإلكتروني مسجل مسبقًا";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, phone, password)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $name,
                $email,
                $phone,
                $hashed_password
            );

            if ($stmt->execute()) {
                $message = "تم إنشاء الحساب بنجاح";
            } else {
                $message = "حدث خطأ أثناء إنشاء الحساب";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - FLOW</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container section">
    <h1 class="section-title">إنشاء حساب جديد</h1>

    <div class="product">
        <div class="product-info">
            <?php if($message !== " "): ?>
                <p>
                    <?php echo htmlspecialchars($message); ?>
                </p>
                <?php endif; ?>

            <form method="POST" action="">

                <label>الاسم الكامل</label>
                <input type="text" name="name" required>

                <label>البريد الإلكتروني</label>
                <input type="email" name="email" required>

                <label>رقم الهاتف</label>
                <input type="tel" name="phone" required>

                <label>كلمة المرور</label>
                <input type="password" name="password" required>

                <label>تأكيد كلمة المرور</label>
                <input type="password" name="confirm_password" required>

                <button type="submit" class="main-btn">
                    إنشاء الحساب
                </button>

            </form>

            <p>
                لديك حساب بالفعل؟
                <a href="login.php">تسجيل الدخول</a>
            </p>

        </div>
    </div>
</main>

</body>
</html>