<?php
    // Simple cart implementation bypassing PHP session issues
    require_once("../simple_cart.php");
    
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    $cart = new SimpleCart();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['action'])) {
            $action = $_POST['action'];
            
            if ($action === 'check') {
                echo json_encode(['success' => true, 'message' => $cart->getCount()]);
                exit;
            }
            
            if ($action === 'add') {
                $product_id = $_POST['product_id'];
                $variation_id = $_POST['variation_id'] ?? '';
                $color = $_POST['color'] ?? '';
                $size = $_POST['size'] ?? '';
                $price = intval($_POST['price']);
                $quantity = intval($_POST['quantity']);
                
                $cartItems = $cart->addItem($product_id, $variation_id, $color, $size, $price, $quantity);
                
                // Calculate total and HTML
                $cart_total = 0;
                $cart_html = '';
                foreach ($cartItems as $item) {
                    $cart_total += $item['price'] * $item['quantity'];
                    $product_name = "Product #" . $item['product_id'];
                    $cart_html .= '<div class="cart-item">' . $product_name . ' - ' . number_format($item['price']) . 'đ x ' . $item['quantity'] . '</div>';
                }
                
                $response = [
                    'success' => true, 
                    'message' => count($cartItems) . ' sản phẩm',
                    'tamtinh' => number_format($cart_total) . 'đ',
                    'html' => $cart_html
                ];
                
                echo json_encode($response);
                exit;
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