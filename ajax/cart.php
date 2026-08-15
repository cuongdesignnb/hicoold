<?php
    // Include session configuration for Docker localhost
    require_once("../session_config.php");
    configure_session_for_localhost();
    
    // Standard cart implementation using PHP session - source gốc
    session_start();
    
    // Enable error reporting and logging
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
    ini_set('error_log', '/tmp/cart_errors.log');
    
    // Log incoming request
    error_log("Cart.php called - Method: " . $_SERVER['REQUEST_METHOD'] . " - POST data: " . print_r($_POST, true));
    
    // Initialize cart session array if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['action'])) {
            $action = $_POST['action'];
            error_log("Action requested: " . $action);
            
            if ($action === 'check') {
                $count = count($_SESSION['cart']);
                error_log("Cart count: " . $count);
                echo json_encode(['success' => true, 'message' => $count]);
                exit;
            }
            
            if ($action === 'add') {
                error_log("Processing add action");
                $product_id = $_POST['product_id'];
                $variation_id = $_POST['variation_id'] ?? '';
                $color = $_POST['color'] ?? '';
                $size = $_POST['size'] ?? '';
                $quantity = intval($_POST['quantity']);
                
                // Get correct price from database
                try {
                    require_once("../dashboard/lib/config.php");
                } catch (Exception $e) {
                    error_log("Config include error in add: " . $e->getMessage());
                }
                
                // Check if user is SI
                $is_user_si = 0;
                if (isset($_COOKIE['sessuid'])) {
                    $user = $db->where('user_id', $_COOKIE['sessuid'])->getOne("user");
                    if ($user && $user['user_si'] == 1) {
                        $is_user_si = 1;
                    }
                }
                
                // Get variation price
                if ($variation_id) {
                    $variation = $db->where('id', $variation_id)->getOne('product_variations');
                    if ($variation) {
                        $price = intval($variation['price']);
                        if ($is_user_si && isset($variation['price_si']) && $variation['price_si'] > 0) {
                            $price = intval($variation['price_si']);
                        }
                    } else {
                        $product = $db->where('product_id', $product_id)->getOne('products');
                        $price = intval($product['product_discount']) ?: intval($product['product_giaban']);
                    }
                } else {
                    $product = $db->where('product_id', $product_id)->getOne('products');
                    $price = intval($product['product_discount']) ?: intval($product['product_giaban']);
                }
                
                error_log("Adding item - Product ID: $product_id, Price: $price (SI: $is_user_si), Quantity: $quantity");
                
                // Add to session cart - source gốc
                $item = array(
                    'product_id' => $product_id,
                    'variation_id' => $variation_id,
                    'color' => $color,
                    'size' => $size,
                    'price' => $price,
                    'quantity' => $quantity
                );
                
                // Check if item already exists in cart
                $found = false;
                foreach ($_SESSION['cart'] as &$existing_item) {
                    if ($existing_item['product_id'] == $product_id && 
                        $existing_item['variation_id'] == $variation_id &&
                        $existing_item['color'] == $color &&
                        $existing_item['size'] == $size) {
                        $existing_item['quantity'] += $quantity;
                        $found = true;
                        break;
                    }
                }
                
                if (!$found) {
                    $_SESSION['cart'][] = $item;
                }
                
                error_log("Item added successfully. Cart items: " . count($_SESSION['cart']));
                error_log("Cart.php - After add - Session cart: " . print_r($_SESSION['cart'], true));
                
                // Calculate total and HTML
                $cart_total = 0;
                $cart_html = '';
                foreach ($_SESSION['cart'] as $cart_item) {
                    $cart_total += $cart_item['price'] * $cart_item['quantity'];
                    $product_name = "Product #" . $cart_item['product_id'];
                    $cart_html .= '<div class="cart-item">' . $product_name . ' - ' . number_format($cart_item['price']) . 'đ x ' . $cart_item['quantity'] . '</div>';
                }
                
                $response = [
                    'success' => true, 
                    'message' => count($_SESSION['cart']) . ' sản phẩm',
                    'tamtinh' => number_format($cart_total) . 'đ',
                    'html' => $cart_html
                ];
                
                echo json_encode($response);
                exit;
            }
            
            if ($action === 'update') {
                error_log("Processing update action");
                
                require_once("../dashboard/lib/config.php");
                
                $product_id = $_POST['product_id'];
                $variation_id = $_POST['variation_id'] ?? '';
                $color = $_POST['color'] ?? '';
                $size = $_POST['size'] ?? '';
                $quantity = intval($_POST['quantity']);
                
                error_log("Current cart items: " . json_encode($_SESSION['cart']));
                error_log("Looking for - product_id: $product_id, variation_id: $variation_id, color: $color, size: $size");
                
                $updated = false;
                $updatedItem = null;
                
                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['product_id'] == $product_id && 
                        $item['variation_id'] == $variation_id &&
                        $item['color'] == $color &&
                        $item['size'] == $size) {
                        $item['quantity'] = $quantity;
                        
                        // Get fresh price from database
                        if ($variation_id) {
                            $variation = $db->where('id', $variation_id)->getone('product_variations');
                            if ($variation) {
                                $item['price'] = intval($variation['price']);
                            }
                        } else {
                            $product = $db->where('product_id', $product_id)->getone('products');
                            if ($product) {
                                $item['price'] = intval($product['product_discount']) ?: intval($product['product_giaban']);
                            }
                        }
                        
                        $updatedItem = $item;
                        $updated = true;
                        break;
                    }
                }
                
                if ($updated) {
                    error_log("Item updated successfully");
                    
                    // Calculate totals
                    $cartTotal = 0;
                    foreach ($_SESSION['cart'] as $cartItem) {
                        $cartTotal += $cartItem['price'] * $cartItem['quantity'];
                    }
                    
                    $response = [
                        'success' => true, 
                        'message' => count($_SESSION['cart']),
                        'updated_item' => $updatedItem,
                        'cart_total' => $cartTotal,
                        'cart_items' => $_SESSION['cart']
                    ];
                    error_log("Update response: " . json_encode($response));
                    echo json_encode($response);
                } else {
                    error_log("Item not found for update");
                    echo json_encode(['success' => false, 'message' => 'Item not found']);
                }
                exit;
            }
            
            if ($action === 'delete') {
                error_log("Processing delete action");
                $product_id = $_POST['product_id'];
                $variation_id = $_POST['variation_id'] ?? '';
                $color = $_POST['color'] ?? '';
                $size = $_POST['size'] ?? '';
                
                error_log("DELETE REQUEST - product_id: '$product_id', variation_id: '$variation_id', color: '$color', size: '$size'");
                error_log("DELETE - Cart items before: " . json_encode($_SESSION['cart']));
                
                $newCart = [];
                $deletedCount = 0;
                
                foreach ($_SESSION['cart'] as $item) {
                    if ($item['product_id'] == $product_id && 
                        $item['variation_id'] == $variation_id &&
                        $item['color'] == $color &&
                        $item['size'] == $size) {
                        error_log("DELETE MATCH FOUND - Deleting item: " . json_encode($item));
                        $deletedCount++;
                    } else {
                        $newCart[] = $item;
                    }
                }
                
                $_SESSION['cart'] = $newCart;
                error_log("DELETE RESULT - Deleted: $deletedCount items, Remaining: " . count($_SESSION['cart']) . " items");
                error_log("DELETE - Cart items after: " . json_encode($_SESSION['cart']));
                
                if ($deletedCount > 0) {
                    echo json_encode(['success' => true, 'message' => 'Sản phẩm đã được xóa khỏi giỏ hàng.', 'remaining_items' => count($_SESSION['cart']), 'deleted_count' => $deletedCount]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Không tìm thấy sản phẩm để xóa.', 'remaining_items' => count($_SESSION['cart'])]);
                }
                exit;
            }

            if ($action === 'clear') {
                $_SESSION['cart'] = array();
                echo json_encode(['success' => true, 'message' => 'Cart cleared']);
                exit;
            }
        }
    }
    
    echo json_encode(['error' => 'Invalid request']);
?>