<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit();
}

require_once '../config/database.php';
include '../includes/header.php';

if (!isset($_SESSION['sale_items'])) {
    $_SESSION['sale_items'] = array();
}

$conn = getDBConnection();

$products_query = "SELECT product_id, product_name, product_price, quantity 
                   FROM products 
                   WHERE quantity > 0
                   ORDER BY product_name";
$products = executeQuery($conn, $products_query);

closeDBConnection($conn);

$total = 0;
foreach ($_SESSION['sale_items'] as $item) {
    $total += $item['item_total'];
}
?>

<div class="sale-container">
    <h2>🛒 Record New Sale</h2>
    
    <?php
    if (isset($_GET['error'])) {
        echo '<div class="alert alert-error">' . htmlspecialchars($_GET['error']) . '</div>';
    }
    if (isset($_GET['success'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_GET['success']) . '</div>';
    }
    ?>
    
    <form action="../actions/sale_action.php" method="POST">
        <input type="hidden" name="action" value="add_item">
        
        <div class="product-search">
            <div class="form-group">
                <label for="product_id">Select Product:</label>
                <select id="product_id" name="product_id" required>
                    <option value="">-- Choose a product --</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?php echo $product['product_id']; ?>" 
                                data-price="<?php echo $product['product_price']; ?>"
                                data-stock="<?php echo $product['quantity']; ?>">
                            <?php echo htmlspecialchars($product['product_name']); ?> 
                            - $<?php echo number_format($product['product_price'], 2); ?> 
                            (Stock: <?php echo $product['quantity']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" min="1" value="1" required>
            </div>
            
            <div class="form-group">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-success">Add to Sale</button>
            </div>
        </div>
    </form>
    
    <?php if (!empty($_SESSION['sale_items'])): ?>
        <h3 style="margin-top: 30px; color: #667eea;">Current Sale Items:</h3>
        
        <table class="sale-items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['sale_items'] as $index => $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                        <td>$<?php echo number_format($item['unit_price'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>$<?php echo number_format($item['item_total'], 2); ?></td>
                        <td>
                            <form action="../actions/sale_action.php" method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="remove_item">
                                <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                                <button type="submit" class="btn-remove" 
                                        onclick="return confirm('Remove this item?')">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="total-section">
            Total Amount: $<?php echo number_format($total, 2); ?>
        </div>
        
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <form action="../actions/sale_action.php" method="POST" style="flex: 1;">
                <input type="hidden" name="action" value="complete_sale">
                <button type="submit" class="btn btn-success">Complete Sale & Generate Invoice</button>
            </form>
            
            <form action="../actions/sale_action.php" method="POST" style="flex: 1;">
                <input type="hidden" name="action" value="cancel_sale">
                <button type="submit" class="btn btn-secondary" 
                        onclick="return confirm('Cancel this sale?')">Cancel Sale</button>
            </form>
        </div>
    <?php else: ?>
        <p style="text-align: center; padding: 40px; color: #999; font-style: italic;">
            No items in current sale. Please add products to start.
        </p>
    <?php endif; ?>
    
    <div style="margin-top: 20px;">
        <a href="dashboard.php" style="color: #667eea; text-decoration: none;">← Back to Dashboard</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>