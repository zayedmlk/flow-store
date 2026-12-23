<?php
session_start();


if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../config/database.php';


$allowed_statuses = [
    'pending',
    'processing',
    'shipped',
    'completed',
    'cancelled'
];

if (isset($_POST['update_status'])) {
    $order_id = (int) $_POST['order_id'];
    $status = $_POST['status'];

    if (in_array($status, $allowed_statuses, true)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $order_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");

$status_names = [
    'pending' => 'قيد الانتظار',
    'processing' => 'قيد التجهيز',
    'shipped' => 'تم الشحن',
    'completed' => 'مكتمل',
    'cancelled' => 'ملغي'
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم FLOW</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            padding: 25px;
        }
        h1 {
            color: #28745c;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #28745c;
            color: white;
        }
        button {
            background: #28745c;
            color: white;
            border: 0;
            padding: 8px 12px;
            cursor: pointer;
        }
        select {
            padding: 7px;
        }
    </style>
</head>
<body>

<h1>لوحة تحكم متجر FLOW 🌿</h1>
<a href="logout.php" class="main-btn">تسجيل الخروج</a>
<h2>طلبات العملاء</h2>

<table>
    <tr>
        <th>رقم الطلب</th>
        <th>اسم العميل</th>
        <th>الهاتف</th>
        <th>العنوان</th>
        <th>الإجمالي</th>
        <th>الحالة</th>
        <th>تاريخ الطلب</th>
        <th>تحديث الحالة</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($order = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $order['id']; ?></td>
                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                <td><?php echo htmlspecialchars($order['phone']); ?></td>
                <td><?php echo htmlspecialchars($order['address']); ?></td>
                <td><?php echo number_format($order['total']); ?> ريال</td>
                <td>
                    <?php echo $status_names[$order['status']] ?? htmlspecialchars($order['status']); ?>
                </td>
                <td><?php echo $order['created_at']; ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="order_id"
                               value="<?php echo $order['id']; ?>">

                        <select name="status">
                            <?php foreach ($status_names as $value => $label): ?>
                                <option value="<?php echo $value; ?>"
                                    <?php echo $order['status'] === $value ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit" name="update_status">
                            تحديث
                        </button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="8">لا توجد طلبات حتى الآن</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>