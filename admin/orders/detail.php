<?php
require_once '../config/database.php';
include '../admin_header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT o.*, u.name as customer FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = ?');
$stmt->execute([$id]);
$order = $stmt->fetch();
$stmt2 = $pdo->prepare('SELECT od.*, p.name as product_name FROM order_details od LEFT JOIN products p ON od.product_id = p.id WHERE od.order_id = ?');
$stmt2->execute([$id]);
$details = $stmt2->fetchAll();
?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Chi tiết đơn hàng</h1>
    <?php if ($order): ?>
    <div class="mb-3">
        <strong>Mã đơn:</strong> <?= htmlspecialchars($order['order_code']) ?><br>
        <strong>Khách hàng:</strong> <?= htmlspecialchars($order['customer']) ?><br>
        <strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?><br>
        <strong>Trạng thái:</strong> <span class="badge bg-<?= $order['status']=='approved'?'success':($order['status']=='cancelled'?'danger':'warning') ?>"><?= htmlspecialchars($order['status']) ?></span><br>
        <strong>Tổng tiền:</strong> <?= number_format($order['total'], 0, ',', '.') ?>₫
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Thuộc tính</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Tổng</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($details as $d): ?>
            <tr>
                <td><?= htmlspecialchars($d['product_name']) ?></td>
                <td><?= $d['product_attribute_id'] ?></td>
                <td><?= $d['quantity'] ?></td>
                <td><?= number_format($d['price'], 0, ',', '.') ?>₫</td>
                <td><?= number_format($d['subtotal'], 0, ',', '.') ?>₫</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="alert alert-danger">Không tìm thấy đơn hàng.</div>
    <?php endif; ?>
    <a href="index.php" class="btn btn-secondary">Quay lại</a>
</div>
<?php include '../admin_footer.php'; ?>
