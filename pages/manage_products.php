<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit();
}

require_once '../config/database.php';
include '../includes/header.php';

$conn = getDBConnection();

$search = isset($_GET['search']) ? sanitizeInput($conn, $_GET['search']) : '';

if (!empty($search)) {
    $products_query = "SELECT * FROM products 
                      WHERE product_name LIKE '%$search%' 
                      ORDER BY product_name";
} else {
    $products_query = "SELECT * FROM products ORDER BY product_name";
}

$products = executeQuery($conn, $products_query);
closeDBConnection($conn);
?>

<div class="sale-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>📦 Manage Products</h2>
        <?php if ($_SESSION['role'] === 'manager'): ?>
            <a href="add_product.php" class="btn btn-success" 
               style="width: auto; padding: 10px 20px; text-decoration: none;">
                + Add New Product
            </a>
        <?php endif; ?>
    </div>
    
    <?php
    if (isset($_GET['error'])) {
        echo '<div class="alert alert-error">' . htmlspecialchars($_GET['error']) . '</div>';
    }
    if (isset($_GET['success'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_GET['success']) . '</div>';
    }
    ?>
    
    <form method="GET" style="margin-bottom: 20px;">
        <div style="display: flex; gap: 10px;">
            <input type="text" name="search" placeholder="Search products..." 
                   value="<?php echo htmlspecialchars($search); ?>"
                   style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            <button type="submit" class="btn" style="width: auto; padding: 10px 30px;">Search</button>
            <?php if (!empty($search)): ?>
                <a href="manage_products.php" class="btn btn-secondary" 
                   style="width: auto; padding: 10px 20px; text-decoration: none; line-height: 20px;">Clear</a>
            <?php endif; ?>
        </div>
    </form>
    
    <?php if (!empty($products)): ?>
        <table class="sale-items-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Low Stock Alert</th>
                    <th>Status</th>
                    <?php if ($_SESSION['role'] === 'manager'): ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['product_id']; ?></td>
                        <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                        <td>$<?php echo number_format($product['product_price'], 2); ?></td>
                        <td>
                            <span style="font-weight: bold; color: <?php 
                                echo $product['quantity'] <= $product['low_stock_alert'] ? '#e74c3c' : '#27ae60'; 
                            ?>">
                                <?php echo $product['quantity']; ?>
                            </span>
                        </td>
                        <td><?php echo $product['low_stock_alert']; ?></td>
                        <td>
                            <?php if ($product['quantity'] == 0): ?>
                                <span style="background: #e74c3c; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                                    OUT OF STOCK
                                </span>
                            <?php elseif ($product['quantity'] <= $product['low_stock_alert']): ?>
                                <span style="background: #f39c12; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                                    LOW STOCK
                                </span>
                            <?php else: ?>
                                <span style="background: #27ae60; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                                    IN STOCK
                                </span>
                            <?php endif; ?>
                        </td>
                        <?php if ($_SESSION['role'] === 'manager'): ?>
                            <td>
                                <a href="edit_product.php?id=<?php echo $product['product_id']; ?>" 
                                   style="color: #667eea; text-decoration: none; margin-right: 10px;">Edit</a>
                                <a href="../actions/product_action.php?action=delete&id=<?php echo $product['product_id']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this product?')"
                                   style="color: #e74c3c; text-decoration: none;">Delete</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <p style="margin-top: 15px; color: #666;">
            Total Products: <strong><?php echo count($products); ?></strong>
        </p>
    <?php else: ?>
        <p style="text-align: center; padding: 40px; color: #999; font-style: italic;">
            <?php echo !empty($search) ? 'No products found matching your search.' : 'No products available. Add your first product!'; ?>
        </p>
    <?php endif; ?>
    
    <div style="margin-top: 20px;">
        <a href="dashboard.php" style="color: #667eea; text-decoration: none;">← Back to Dashboard</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>