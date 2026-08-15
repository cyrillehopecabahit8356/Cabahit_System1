<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/fetch_suppliers.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $quantity    = (int)($_POST['quantity'] ?? 0);
    $price       = (float)($_POST['price'] ?? 0);
    $supplier_id = (int)($_POST['supplier_id'] ?? 0);

    if ($name === '' || $supplier_id <= 0) {
        $error = 'Product name and supplier are required.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (name, quantity, price, supplier_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $quantity, $price, $supplier_id]);
        header('Location: index.php');
        exit;
    }
}

// KEY REQUIREMENT: dropdown data comes from System 2's microservice API
$suppliers = fetch_suppliers_from_api();

require_once __DIR__ . '/includes/header.php';
?>

<h1>Add Product</h1>
<?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php if (empty($suppliers)): ?>
    <p style="color:#b8860b;">⚠ Could not reach the Microservice API (System 2) to load suppliers.</p>
<?php endif; ?>

<form method="POST">
    <label>Product Name</label>
    <input type="text" name="name" required>

    <label>Quantity</label>
    <input type="number" name="quantity" min="0" value="0" required>

    <label>Price</label>
    <input type="number" name="price" step="0.01" min="0" value="0.00" required>

    <label>Supplier (from Microservice API)</label>
    <select name="supplier_id" required>
        <option value="">-- Select Supplier --</option>
        <?php foreach ($suppliers as $s): ?>
            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn add">Save</button>
    <a href="index.php" class="btn">Cancel</a>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
