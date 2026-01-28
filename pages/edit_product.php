<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit();
}

if ($_SESSION['role'] !== 'manager') {
    header("Location: dashboard.php?error=Access denied. Only managers can edit products");
    exit();
}

require_once '../config/database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_products.php?error=Product ID not specified");
    exit();
}

$product_id = (int)$_GET['id'];

$conn = getDBConnection();

$query = "SELECT * FROM products WHERE product_id = '$product_id'";
$result = $conn->query($query);

if (!$result || $result->num_rows == 0) {
    closeDBConnection($conn);
    header("Location: manage_products.php?error=Product not found");
    exit();
}

$product = $result->fetch_assoc();
closeDBConnection($conn);

include '../includes/header.php';
?>

<div class="sale-container">
    <h2>✏️ Edit Product</h2>
    
    <?php
    if (isset($_GET['error'])) {
        echo '<div class="alert alert-error">' . htmlspecialchars($_GET['error']) . '</div>';
    }
    ?>
    
    <form action="../actions/product_action.php" method="POST">
        <input type="hidden" name="action" value="update_product">
        <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
        
        <div class="form-group">
            <label for="product_name">Product Name: *</label>
            <input type="text" id="product_name" name="product_name" required 
                   value="<?php echo htmlspecialchars($product['product_name']); ?>"
                   maxlength="100">
        </div>
        
        <div class="form-group">
            <label for="product_price">Product Price ($): *</label>
            <input type="number" id="product_price" name="product_price" 
                   step="0.01" min="0.01" required 
                   value="<?php echo $product['product_price']; ?>">
        </div>
        
        <div class="form-group">
            <label for="quantity">Current Quantity: *</label>
            <input type="number" id="quantity" name="quantity" 
                   min="0" required 
                   value="<?php echo $product['quantity']; ?>">
        </div>
        
        <div class="form-group">
            <label for="low_stock_alert">Low Stock Alert Level:</label>
            <input type="number" id="low_stock_alert" name="low_stock_alert" 
                   min="1" 
                   value="<?php echo $product['low_stock_alert']; ?>">
        </div>
        
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="submit" class="btn btn-success">Update Product</button>
            <a href="manage_products.php" class="btn btn-secondary" 
               style="text-align: center; text-decoration: none; line-height: 38px;">Cancel</a>
        </div>
    </form>
    
    <div style="margin-top: 20px;">
        <a href="manage_products.php" style="color: #667eea; text-decoration: none;">← Back to Products</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>