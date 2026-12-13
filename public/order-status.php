<?php
/*
 * order-status.php
 * US-02 Place Order: confirmation of a saved order.
 * US-04 (Track Order Status) will add the status to this page.
 */
require_once __DIR__ . '/../includes/bootstrap.php';

if (!currentTableId()) {
    flash('Please scan the QR code on your table', 'warning');
    redirect('/index.php');
}

// The id comes from the address bar, so the order must also belong to this table
$orderId = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$orderModel = new Order($db);
$order = $orderModel->findForTable($orderId, currentTableId());

if (!$order) {
    flash('Order not found', 'danger');
    redirect('/index.php');
}

$items = $orderModel->getItems($orderId);

$pageTitle = 'Order #' . $order['id'];
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mb-1">Order #<?= e($order['id']) ?></h1>
<p class="text-muted">
    Table <?= e($order['table_number']) ?> &middot; placed at <?= e(date('H:i', strtotime($order['created_at']))) ?>
</p>

<div class="card">
    <ul class="list-group list-group-flush">
        <?php foreach ($items as $item): ?>
            <li class="list-group-item d-flex justify-content-between">
                <span><?= e($item['quantity']) ?> &times; <?= e($item['name']) ?></span>
                <span class="text-nowrap"><?= e(money($item['quantity'] * $item['unit_price'])) ?></span>
            </li>
        <?php endforeach; ?>
        <li class="list-group-item d-flex justify-content-between fw-bold">
            <span>Total</span>
            <span class="text-nowrap"><?= e(money($order['total_amount'])) ?></span>
        </li>
    </ul>
</div>

<?php if ($order['notes'] !== ''): ?>
    <p class="mt-3"><strong>Notes for the kitchen:</strong> <?= e($order['notes']) ?></p>
<?php endif; ?>

<a href="/index.php" class="btn btn-outline-secondary mt-3">Back to the menu</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
