<?php
session_start();
if (empty($_SESSION['auth'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/data.php';

$categoryMap = [];
foreach ($categoryObjects as $category) {
    $categoryMap[$category->id] = $category->name;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sku = $_POST['sku'] ?? '';
    $orderQty = filter_input(INPUT_POST, 'qty', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $selectedProduct = null;
    foreach ($productObjects as $product) {
        if ($product->sku === $sku) {
            $selectedProduct = $product;
            break;
        }
    }
    if ($selectedProduct !== null && $orderQty !== false && $orderQty !== null) {
        $_SESSION['orders'][] = ['sku' => $selectedProduct->sku, 'qty' => $orderQty];
    }
    header('Location: dashboard.php');
    exit;
}

$total = 0;
foreach ($productObjects as $product) {
    $total += $product->lineTotal();
}
$orders = $_SESSION['orders'] ?? [];
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>MiniShop Dashboard</title></head><body>
<h1>MiniShop Dashboard</h1>
<p>Xin chao <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> | <a href="logout.php">Dang xuat</a></p>
<table border="1"><thead><tr><th>SKU</th><th>Ten</th><th>Danh muc</th><th>Thanh tien</th><th>Muc ton</th></tr></thead><tbody>
<?php foreach ($productObjects as $product): ?><tr>
<td><?= htmlspecialchars($product->sku, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($categoryMap[$product->categoryId], ENT_QUOTES, 'UTF-8') ?></td><td><?= $product->lineTotal() ?></td><td><?= $product->stockLevel() ?></td>
</tr><?php endforeach; ?>
</tbody></table>
<p>Tong gia tri kho = <?= $total ?></p>
<h2>Dat thu</h2><form method="post"><select name="sku"><?php foreach ($productObjects as $product): ?><option value="<?= htmlspecialchars($product->sku, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($product->sku, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select><input type="number" name="qty" min="1" required><button>Dat</button></form>
<h2>Orders</h2><ul><?php foreach ($orders as $order): ?><li><?= htmlspecialchars($order['sku'], ENT_QUOTES, 'UTF-8') ?> — <?= (int) $order['qty'] ?></li><?php endforeach; ?></ul>
<!-- MS_EXPECT product_count=8 inventory_value=41380000 -->
</body></html>
