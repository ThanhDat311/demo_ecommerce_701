<?php
require_once '../config/database.php';
$id = (int)($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? '';
    $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
    $stmt->execute([$status, $id]);
    // TODO: gửi email thông báo nếu cần
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ?');
$stmt->execute([$id]);
$order = $stmt->fetch();
?>
<?php include '../admin_header.php'; ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Cập nhật trạng thái đơn hàng</h1>
    <?php if ($order): ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="pending" <?= $order['status']=='pending'?'selected':'' ?>>Chờ duyệt</option>
                <option value="approved" <?= $order['status']=='approved'?'selected':'' ?>>Đã duyệt</option>
                <option value="cancelled" <?= $order['status']=='cancelled'?'selected':'' ?>>Đã huỷ</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
    <?php else: ?>
    <div class="alert alert-danger">Không tìm thấy đơn hàng.</div>
    <?php endif; ?>
</div>
<?php include '../admin_footer.php'; ?>
