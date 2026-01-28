<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit();
}

if ($_SESSION['role'] !== 'manager') {
    header("Location: dashboard.php?error=Access denied. Only managers can add products");
    exit();
}

require_once '../config/database.php';
include '../includes/header.php';
?>

<div class="sale-container">
    <h2>📦 Add New Product</h2>
    
    <?php
    if (isset($_GET['error'])) {
        echo '<div class="alert alert-error">' . htmlspecialchars($_GET['error']) . '</div>';
    }
    if (isset($_GET['success'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_GET['success']) . '</div>';
    }
    ?>
    
    <form action="../actions/product_action.php" method="POST">
        <input type="hidden" name="action" value="add_product">
        
        <div class="form-group">
            <label for="product_name">Product Name: *</label>
            <input type="text" id="product_name" name="product_name" required 
                   placeholder="Enter product name" maxlength="100">
        </div>
        
        <div class="form-group">
            <label for="product_price">Product Price ($): *</label>
            <input type="number" id="product_price" name="product_price" 
                   step="0.01" min="0.01" required 
                   placeholder="0.00">
        </div>
        
        <div class="form-group">
            <label for="quantity">Initial Quantity: *</label>
            <input type="number" id="quantity" name="quantity" 
                   min="0" required 
                   placeholder="Enter initial stock quantity">
        </div>
        
        <div class="form-group">
            <label for="low_stock_alert">Low Stock Alert Level:</label>
            <input type="number" id="low_stock_alert" name="low_stock_alert" 
                   min="1" value="10" 
                   placeholder="Alert when stock reaches this level">
            <small style="color: #666; display: block; margin-top: 5px;">
                System will alert you when stock reaches or falls below this level
            </small>
        </div>
        
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="submit" class="btn btn-success">Add Product</button>
            <a href="manage_products.php" class="btn btn-secondary" 
               style="text-align: center; text-decoration: none; line-height: 38px;">Cancel</a>
        </div>
    </form>
    
    <div style="margin-top: 20px;">
        <a href="dashboard.php" style="color: #667eea; text-decoration: none;">← Back to Dashboard</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>