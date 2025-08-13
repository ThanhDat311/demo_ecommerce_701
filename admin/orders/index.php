<?php
require_once __DIR__ . '/../../config/database.php';
include __DIR__ . '/../admin_header.php';
// Lấy trạng thái lọc nếu có
$status = isset($_GET['status']) ? $_GET['status'] : '';
$where = $status ? "WHERE status = '" . addslashes($status) . "'" : '';
$sql = "SELECT o.*, u.name as customer FROM orders o LEFT JOIN users u ON o.user_id = u.id $where ORDER BY o.created_at DESC";
$stmt = $pdo->query($sql);
$orders = $stmt->fetchAll();
?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Quản lý đơn hàng</h1>
    <form class="mb-3" method="get">
        <div class="row g-2 align-items-center">
            <div class="col-auto">
                <select name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" <?= $status=='pending'? 'selected':'' ?>>Chờ duyệt</option>
                    <option value="approved" <?= $status=='approved'? 'selected':'' ?>>Đã duyệt</option>
                    <option value="cancelled" <?= $status=='cancelled'? 'selected':'' ?>>Đã huỷ</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Lọc</button>
            </div>
        </div>
    </form>
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Ngày đặt</th>
                <th>Trạng thái</th>
                <th>Tổng tiền</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= htmlspecialchars($order['order_code']) ?></td>
                <td><?= htmlspecialchars($order['customer']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                <td><span
                        class="badge bg-<?= $order['status']=='approved'?'success':($order['status']=='cancelled'?'danger':'warning') ?>"><?= htmlspecialchars($order['status']) ?></span>
                </td>
                <td><?= number_format($order['total'], 0, ',', '.') ?>₫</td>
                <td>
                    <a href="detail.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-info">Xem</a>
                    <a href="update_status.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-warning">Cập nhật</a>
                    <a href="delete.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-danger"
                        onclick="return confirm('Xoá đơn hàng?')">Xoá</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../admin_footer.php'; ?>