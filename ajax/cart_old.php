<?php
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
                
                // Get correct price from database instead of frontend
                try {
                    if (!headers_sent()) {
                        ob_start();
                    }
                    require_once("../dashboard/lib/config.php");
                    if (!headers_sent()) {
                        ob_end_clean();
                    }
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
                        // Apply SI price if applicable
                        if ($is_user_si && isset($variation['price_si']) && $variation['price_si'] > 0) {
                            $price = intval($variation['price_si']);
                        }
                    } else {
                        // Fallback to product price
                        $product = $db->where('product_id', $product_id)->getOne('products');
                        $price = intval($product['product_discount']) ?: intval($product['product_giaban']);
                    }
                } else {
                    // No variation, use product price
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
                    $cart_html .= '<div class="cart-item">' . $product_name . ' - ' . number_format($item['price']) . 'đ x ' . $item['quantity'] . '</div>';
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
                
                // Include database connection but avoid session conflicts
                try {
                    // Suppress session warnings
                    if (!headers_sent()) {
                        ob_start();
                    }
                    require_once("../dashboard/lib/config.php");
                    if (!headers_sent()) {
                        ob_end_clean();
                    }
                } catch (Exception $e) {
                    error_log("Config include error: " . $e->getMessage());
                }
                
                $product_id = $_POST['product_id'];
                $variation_id = $_POST['variation_id'] ?? '';
                $color = $_POST['color'] ?? '';
                $size = $_POST['size'] ?? '';
                $quantity = intval($_POST['quantity']);
                
                try {
                    $cartItems = $cart->getCart();
                    error_log("Current cart items: " . json_encode($cartItems));
                    error_log("Looking for - product_id: $product_id, variation_id: $variation_id, color: $color, size: $size");
                    
                    $updated = false;
                    $updatedItem = null;
                    
                    foreach ($cartItems as &$item) {
                        error_log("Checking item: " . json_encode($item));
                        
                        // Convert to string for comparison and normalize empty/0 values
                        $itemProductId = strval($item['product_id']);
                        $itemVariationId = strval($item['variation_id'] ?? '');
                        $itemColor = strval($item['color'] ?? '');
                        $itemSize = strval($item['size'] ?? '');
                        
                        $searchProductId = strval($product_id);
                        $searchVariationId = strval($variation_id);
                        $searchColor = strval($color);
                        $searchSize = strval($size);
                        
                        // Normalize empty variation_id: treat "" and "0" as equivalent
                        if ($itemVariationId === '' || $itemVariationId === '0') {
                            $itemVariationId = '';
                        }
                        if ($searchVariationId === '' || $searchVariationId === '0') {
                            $searchVariationId = '';
                        }
                        
                        error_log("String comparison - Item: [$itemProductId][$itemVariationId][$itemColor][$itemSize] vs Search: [$searchProductId][$searchVariationId][$searchColor][$searchSize]");
                        
                        if ($itemProductId == $searchProductId && $itemColor == $searchColor && $itemSize == $searchSize && $itemVariationId == $searchVariationId) {
                            $item['quantity'] = $quantity;
                            
                            // Get fresh price from database
                            if ($variation_id) {
                                $variation = $db->where('id', $variation_id)->getone('product_variations');
                                if ($variation) {
                                    // Check for SI user pricing
                                    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
                                    if (strpos($user_agent, 'SI') !== false) {
                                        $item['price'] = $variation['price_si'] > 0 ? $variation['price_si'] : $variation['price'];
                                    } else {
                                        $item['price'] = $variation['price'];
                                    }
                                }
                            } else {
                                $product = $db->where('product_id', $product_id)->getone('products');
                                if ($product) {
                                    $item['price'] = $product['product_discount'] > 0 ? $product['product_discount'] : $product['product_giaban'];
                                }
                            }
                            
                            $updatedItem = $item;
                            $updated = true;
                            break;
                        }
                    }
                    
                    if ($updated) {
                        $cart->saveCart($cartItems);
                        error_log("Item updated successfully");
                        
                        // Calculate totals
                        $cartTotal = 0;
                        foreach ($cartItems as $cartItem) {
                            $cartTotal += $cartItem['price'] * $cartItem['quantity'];
                        }
                        
                        header('Content-Type: application/json');
                        $response = [
                            'success' => true, 
                            'message' => count($cartItems),
                            'updated_item' => $updatedItem,
                            'cart_total' => $cartTotal,
                            'cart_items' => $cartItems
                        ];
                        error_log("Update response: " . json_encode($response));
                        echo json_encode($response);
                    } else {
                        header('Content-Type: application/json');
                        error_log("Item not found for update");
                        echo json_encode(['success' => false, 'message' => 'Item not found']);
                    }
                    exit;
                } catch (Exception $e) {
                    error_log("Error updating item: " . $e->getMessage());
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'error' => 'Failed to update item: ' . $e->getMessage()]);
                    exit;
                }
            }
            
            if ($action === 'delete') {
                error_log("Processing delete action");
                $product_id = $_POST['product_id'];
                $variation_id = $_POST['variation_id'] ?? '';
                $color = $_POST['color'] ?? '';
                $size = $_POST['size'] ?? '';
                
                error_log("DELETE REQUEST - product_id: '$product_id', variation_id: '$variation_id', color: '$color', size: '$size'");
                
                try {
                    $cartItems = $cart->getCart();
                    error_log("DELETE - Cart items before: " . json_encode($cartItems));
                    $newCartItems = [];
                    $deletedCount = 0;
                    
                    // Normalize variation_id for comparison  
                    $searchVariationId = strval($variation_id);
                    if ($searchVariationId === '' || $searchVariationId === '0') {
                        $searchVariationId = '';
                    }
                    
                    foreach ($cartItems as $item) {
                        $itemVariationId = strval($item['variation_id'] ?? '');
                        if ($itemVariationId === '' || $itemVariationId === '0') {
                            $itemVariationId = '';
                        }
                        
                        $itemProductId = strval($item['product_id']);
                        $itemColor = strval($item['color'] ?? '');
                        $itemSize = strval($item['size'] ?? '');
                        
                        // Log comparison
                        error_log("DELETE COMPARE - Item: [pid:$itemProductId][vid:$itemVariationId][color:$itemColor][size:$itemSize] vs Search: [pid:$product_id][vid:$searchVariationId][color:$color][size:$size]");
                        
                        // Check if this item should be deleted
                        $shouldDelete = ($itemProductId == $product_id && $itemColor == $color && $itemSize == $size && $itemVariationId == $searchVariationId);
                        
                        if ($shouldDelete) {
                            error_log("DELETE MATCH FOUND - Deleting item: " . json_encode($item));
                            $deletedCount++;
                        } else {
                            $newCartItems[] = $item;
                        }
                    }
                    
                    $cart->saveCart($newCartItems);
                    error_log("DELETE RESULT - Deleted: $deletedCount items, Remaining: " . count($newCartItems) . " items");
                    error_log("DELETE - Cart items after: " . json_encode($newCartItems));
                    
                    header('Content-Type: application/json');
                    if ($deletedCount > 0) {
                        echo json_encode(['success' => true, 'message' => 'Sản phẩm đã được xóa khỏi giỏ hàng.', 'remaining_items' => count($newCartItems), 'deleted_count' => $deletedCount]);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Không tìm thấy sản phẩm để xóa.', 'remaining_items' => count($newCartItems)]);
                    }
                    exit;
                } catch (Exception $e) {
                    error_log("Error deleting item: " . $e->getMessage());
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'error' => 'Failed to delete item: ' . $e->getMessage()]);
                    exit;
                }
            }

            if ($action === 'clear') {
                $cart->clear();
                echo json_encode(['success' => true, 'message' => 'Cart cleared']);
                exit;
            }
        }
    }
    
    echo json_encode(['error' => 'Invalid request']);
?>