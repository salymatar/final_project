<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit();
}

require_once '../config/database.php';
include '../includes/header.php';

$conn = getDBConnection();

$total_products_query = "SELECT COUNT(*) as count FROM products";
$total_products_result = $conn->query($total_products_query);
$total_products = $total_products_result->fetch_assoc()['count'];

$low_stock_query = "SELECT COUNT(*) as count FROM products WHERE quantity <= low_stock_alert";
$low_stock_result = $conn->query($low_stock_query);
$low_stock_count = $low_stock_result->fetch_assoc()['count'];

$today_sales_query = "SELECT COUNT(*) as count, IFNULL(SUM(total_amount), 0) as total 
                      FROM sales 
                      WHERE DATE(sale_date) = CURDATE()";
$today_sales_result = $conn->query($today_sales_query);
$today_sales = $today_sales_result->fetch_assoc();

closeDBConnection($conn);
?>

<div class="dashboard-cards">
    <div class="card">
        <h3>📦 Total Products</h3>
        <p style="font-size: 48px; color: #667eea; font-weight: bold;"><?php echo $total_products; ?></p>
        <p style="color: #666; margin-top: 10px;">Products in inventory</p>
    </div>
    
    <div class="card">
        <h3>⚠️ Low Stock Items</h3>
        <p style="font-size: 48px; color: #e74c3c; font-weight: bold;"><?php echo $low_stock_count; ?></p>
        <p style="color: #666; margin-top: 10px;">Items need restocking</p>
    </div>
    
    <div class="card">
        <h3>💰 Today's Sales</h3>
        <p style="font-size: 36px; color: #27ae60; font-weight: bold;">$<?php echo number_format($today_sales['total'], 2); ?></p>
        <p style="color: #666; margin-top: 10px;"><?php echo $today_sales['count']; ?> transactions today</p>
    </div>
</div>

<div class="dashboard-cards">
    <div class="card">
        <h3>🛒 Record Sale</h3>
        <p style="color: #666; margin: 15px 0;">Process customer purchases and generate invoices</p>
        <a href="record_sale.php">Start New Sale</a>
    </div>
    
    <div class="card">
        <h3>📊 View Reports</h3>
        <p style="color: #666; margin: 15px 0;">View sales reports and analytics</p>
        <a href="#" style="background: #95a5a6;">Coming Soon</a>
    </div>
    
    <div class="card">
        <h3>📦 Manage Products</h3>
        <p style="color: #666; margin: 15px 0;">Add, update, or delete products</p>
        <a href="#" style="background: #95a5a6;">Coming Soon</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>