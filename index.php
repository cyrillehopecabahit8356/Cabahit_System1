<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

// Join with supplier name for display. Supplier names still come from
// our own DB copy here (shared with System 2), but the dropdown on
// create/update pulls live from the microservice API.
$stmt = $pdo->query("
    SELECT p.*, s.name AS supplier_name
    FROM products p
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    ORDER BY p.id DESC
");
$products = $stmt->fetchAll();
?>

<h1>Product Inventory</h1>
<a href="create.php" class="btn add">+ Add Product</a>

<table>
    <tr><th>ID</th><th>Name</th><th>Qty</th><th>Price</th><th>Supplier</th><th>Actions</th></tr>
    <?php foreach ($products as $p): ?>
    <tr>
        <td><?= htmlspecialchars($p['id']) ?></td>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td><?= htmlspecialchars($p['quantity']) ?></td>
        <td>&#8369;<?= number_format($p['price'], 2) ?></td>
        <td><?= htmlspecialchars($p['supplier_name'] ?? '—') ?></td>
        <td>
            <a class="btn" href="update.php?id=<?= $p['id'] ?>">Edit</a>
            <a class="btn delete" href="delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete this product?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
