<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php?error=Please login first");
    exit();
}

require_once '../config/database.php';

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

switch ($action) {
    
    case 'add_product':
        addProduct();
        break;
        
    case 'update_product':
        updateProduct();
        break;
        
    case 'delete':
        deleteProduct();
        break;
        
    default:
        header("Location: ../pages/manage_products.php?error=Invalid action");
        exit();
}


function addProduct() {
    if ($_SESSION['role'] !== 'manager') {
        header("Location: ../pages/dashboard.php?error=Access denied. Only managers can add products");
        exit();
    }
    
    $conn = getDBConnection();
    
    $product_name = sanitizeInput($conn, $_POST['product_name']);
    $product_price = (float)$_POST['product_price'];
    $quantity = (int)$_POST['quantity'];
    $low_stock_alert = isset($_POST['low_stock_alert']) ? (int)$_POST['low_stock_alert'] : 10;
    
    if (empty($product_name)) {
        closeDBConnection($conn);
        header("Location: ../pages/add_product.php?error=Product name is required");
        exit();
    }
    
    if ($product_price <= 0) {
        closeDBConnection($conn);
        header("Location: ../pages/add_product.php?error=Product price must be greater than zero");
        exit();
    }
    
    if ($quantity < 0) {
        closeDBConnection($conn);
        header("Location: ../pages/add_product.php?error=Quantity cannot be negative");
        exit();
    }
    
    $check_query = "SELECT product_id FROM products WHERE product_name = '$product_name'";
    $result = $conn->query($check_query);
    
    if ($result && $result->num_rows > 0) {
        closeDBConnection($conn);
        header("Location: ../pages/add_product.php?error=Product with this name already exists");
        exit();
    }
    
    $insert_query = "INSERT INTO products (product_name, product_price, quantity, low_stock_alert) 
                     VALUES ('$product_name', '$product_price', '$quantity', '$low_stock_alert')";
    
    if ($conn->query($insert_query)) {
        $product_id = $conn->insert_id;
        closeDBConnection($conn);
        header("Location: ../pages/manage_products.php?success=Product added successfully (ID: $product_id)");
        exit();
    } else {
        $error = $conn->error;
        closeDBConnection($conn);
        header("Location: ../pages/add_product.php?error=Failed to add product: " . urlencode($error));
        exit();
    }
}


function updateProduct() {
    if ($_SESSION['role'] !== 'manager') {
        header("Location: ../pages/dashboard.php?error=Access denied");
        exit();
    }
    
    $conn = getDBConnection();
    
    $product_id = (int)$_POST['product_id'];
    $product_name = sanitizeInput($conn, $_POST['product_name']);
    $product_price = (float)$_POST['product_price'];
    $quantity = (int)$_POST['quantity'];
    $low_stock_alert = (int)$_POST['low_stock_alert'];
    
    if (empty($product_name) || $product_price <= 0 || $quantity < 0) {
        closeDBConnection($conn);
        header("Location: ../pages/edit_product.php?id=$product_id&error=Invalid input data");
        exit();
    }
    
    $update_query = "UPDATE products 
                     SET product_name = '$product_name',
                         product_price = '$product_price',
                         quantity = '$quantity',
                         low_stock_alert = '$low_stock_alert'
                     WHERE product_id = '$product_id'";
    
    if ($conn->query($update_query)) {
        closeDBConnection($conn);
        header("Location: ../pages/manage_products.php?success=Product updated successfully");
        exit();
    } else {
        $error = $conn->error;
        closeDBConnection($conn);
        header("Location: ../pages/edit_product.php?id=$product_id&error=Failed to update: " . urlencode($error));
        exit();
    }
}


function deleteProduct() {
    if ($_SESSION['role'] !== 'manager') {
        header("Location: ../pages/dashboard.php?error=Access denied");
        exit();
    }
    
    $conn = getDBConnection();
    
    $product_id = (int)$_GET['id'];
    
    $check_sales = "SELECT COUNT(*) as count FROM sale_items WHERE product_id = '$product_id'";
    $result = $conn->query($check_sales);
    $count = $result->fetch_assoc()['count'];
    
    if ($count > 0) {
        closeDBConnection($conn);
        header("Location: ../pages/manage_products.php?error=Cannot delete product. It has been used in sales transactions");
        exit();
    }
    
    $delete_query = "DELETE FROM products WHERE product_id = '$product_id'";
    
    if ($conn->query($delete_query)) {
        closeDBConnection($conn);
        header("Location: ../pages/manage_products.php?success=Product deleted successfully");
        exit();
    } else {
        $error = $conn->error;
        closeDBConnection($conn);
        header("Location: ../pages/manage_products.php?error=Failed to delete: " . urlencode($error));
        exit();
    }
}
?>