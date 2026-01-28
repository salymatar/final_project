<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php?error=Please login first");
    exit();
}

require_once '../config/database.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';

if (!isset($_SESSION['sale_items'])) {
    $_SESSION['sale_items'] = array();
}

switch ($action) {
    
    case 'add_item':
        addItemToSale();
        break;
        
    case 'remove_item':
        removeItemFromSale();
        break;
        
    case 'complete_sale':
        completeSale();
        break;
        
    case 'cancel_sale':
        cancelSale();
        break;
        
    default:
        header("Location: ../pages/record_sale.php?error=Invalid action");
        exit();
}


function addItemToSale() {
    $conn = getDBConnection();
    
    $product_id = sanitizeInput($conn, $_POST['product_id']);
    $quantity = (int)$_POST['quantity'];
    
    if (empty($product_id) || $quantity <= 0) {
        closeDBConnection($conn);
        header("Location: ../pages/record_sale.php?error=Invalid product or quantity");
        exit();
    }
    
    $query = "SELECT product_id, product_name, product_price, quantity as stock 
              FROM products 
              WHERE product_id = '$product_id'";
    
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        if ($product['stock'] < $quantity) {
            closeDBConnection($conn);
            header("Location: ../pages/record_sale.php?error=Not enough stock available. Only " . $product['stock'] . " items in stock");
            exit();
        }
        
        $item_total = $product['product_price'] * $quantity;
        
        $found = false;
        foreach ($_SESSION['sale_items'] as &$item) {
            if ($item['product_id'] == $product_id) {
                $new_quantity = $item['quantity'] + $quantity;
                
                if ($product['stock'] < $new_quantity) {
                    closeDBConnection($conn);
                    header("Location: ../pages/record_sale.php?error=Not enough stock. Only " . $product['stock'] . " items available");
                    exit();
                }
                
                $item['quantity'] = $new_quantity;
                $item['item_total'] = $item['unit_price'] * $new_quantity;
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $_SESSION['sale_items'][] = array(
                'product_id' => $product['product_id'],
                'product_name' => $product['product_name'],
                'unit_price' => $product['product_price'],
                'quantity' => $quantity,
                'item_total' => $item_total
            );
        }
        
        closeDBConnection($conn);
        header("Location: ../pages/record_sale.php?success=Item added to sale");
        exit();
        
    } else {
        closeDBConnection($conn);
        header("Location: ../pages/record_sale.php?error=Product not found");
        exit();
    }
}


function removeItemFromSale() {
    $item_index = (int)$_POST['item_index'];
    
    if (isset($_SESSION['sale_items'][$item_index])) {
        unset($_SESSION['sale_items'][$item_index]);
        $_SESSION['sale_items'] = array_values($_SESSION['sale_items']); // Re-index array
        header("Location: ../pages/record_sale.php?success=Item removed from sale");
    } else {
        header("Location: ../pages/record_sale.php?error=Item not found");
    }
    exit();
}


function completeSale() {
    if (empty($_SESSION['sale_items'])) {
        header("Location: ../pages/record_sale.php?error=No items in sale");
        exit();
    }
    
    $conn = getDBConnection();
    
    $total_amount = 0;
    foreach ($_SESSION['sale_items'] as $item) {
        $total_amount += $item['item_total'];
    }
    
    $conn->begin_transaction();
    
    try {
        $user_id = $_SESSION['user_id'];
        $insert_sale = "INSERT INTO sales (user_id, total_amount) 
                        VALUES ('$user_id', '$total_amount')";
        
        if (!$conn->query($insert_sale)) {
            throw new Exception("Failed to create sale record");
        }
        
        $sale_id = $conn->insert_id;
        
        foreach ($_SESSION['sale_items'] as $item) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $unit_price = $item['unit_price'];
            $item_total = $item['item_total'];
            
            $insert_item = "INSERT INTO sale_items (sale_id, product_id, quantity, unit_price, item_total) 
                           VALUES ('$sale_id', '$product_id', '$quantity', '$unit_price', '$item_total')";
            
            if (!$conn->query($insert_item)) {
                throw new Exception("Failed to add sale item");
            }
            
            $update_inventory = "UPDATE products 
                                SET quantity = quantity - $quantity 
                                WHERE product_id = '$product_id'";
            
            if (!$conn->query($update_inventory)) {
                throw new Exception("Failed to update inventory");
            }
        }
        
        $conn->commit();
        
        $_SESSION['sale_items'] = array();
        
        closeDBConnection($conn);
        
        header("Location: ../pages/record_sale.php?success=Sale completed successfully! Invoice ID: " . $sale_id);
        exit();
        
    } catch (Exception $e) {
        $conn->rollback();
        closeDBConnection($conn);
        header("Location: ../pages/record_sale.php?error=Failed to complete sale: " . $e->getMessage());
        exit();
    }
}


function cancelSale() {
    $_SESSION['sale_items'] = array();
    header("Location: ../pages/record_sale.php?success=Sale cancelled");
    exit();
}
?>