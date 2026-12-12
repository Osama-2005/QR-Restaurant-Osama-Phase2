<?php
/*
 * index.php
 * US-01 View Menu: the customer scans the table QR code, which opens
 * index.php?table=TOKEN, and sees the available items grouped by category.
 */
require_once __DIR__ . '/../includes/bootstrap.php';

// Step 1: a QR code was scanned, so remember which table the customer sits at
if (isset($_GET['table'])) {
    // ?table[]=x would give an array, which is never a valid token
    $token = is_string($_GET['table']) ? $_GET['table'] : '';
    $table = (new Table($db))->findByToken($token);

    if ($table) {
        // A cart and an order belong to one table, so clear them when the table changes
        if (currentTableId() !== (int) $table['id']) {
            $_SESSION['cart'] = [];
            unset($_SESSION['last_order_id']);
        }

        $_SESSION['table_id'] = (int) $table['id'];
        $_SESSION['table_number'] = (int) $table['table_number'];
    } else {
        flash('QR code is not valid', 'danger');
    }

    // Redirect so the token does not stay in the address bar
    redirect('/index.php');
}

// Step 2: show the menu
$menu = (new MenuItem($db))->getMenuByCategory();

$pageTitle = 'Menu';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Our Menu</h1>
    <?php if (currentTableId()): ?>
        <span class="badge bg-success fs-6">Table <?= e($_SESSION['table_number']) ?></span>
    <?php endif; ?>
</div>

<?php if (!currentTableId()): ?>
    <div class="alert alert-warning">Please scan the QR code on your table</div>
<?php endif; ?>

<?php if (!$menu): ?>
    <p class="text-muted">No items are available at the moment.</p>
<?php endif; ?>

<?php foreach ($menu as $categoryName => $items): ?>
    <h2 class="category-title h4 mt-4 mb-3"><?= e($categoryName) ?></h2>

    <div class="row g-3">
        <?php foreach ($items as $item): ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="card-title h5"><?= e($item['name']) ?></h3>
                        <p class="card-text text-muted"><?= e($item['description']) ?></p>
                        <p class="price mb-0"><?= e(money($item['price'])) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
