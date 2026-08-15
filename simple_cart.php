<?php
// Simple file-based cart storage for Docker environment
// This bypasses PHP session issues in Docker

class SimpleCart {
    private $cartFile;
    
    public function __construct() {
        $sessionId = $this->getSessionId();
        $this->cartFile = '/tmp/cart_' . $sessionId . '.json';
        error_log("Cart file path: " . $this->cartFile);
    }
    
    private function getSessionId() {
        // Debug all cookies
        error_log("All cookies: " . print_r($_COOKIE, true));
        
        // Try to get session ID from cookie first
        if (isset($_COOKIE['cart_session']) && !empty($_COOKIE['cart_session'])) {
            error_log("Found existing session ID: " . $_COOKIE['cart_session']);
            return $_COOKIE['cart_session'];
        }
        
        // Try to get from HTTP headers (for AJAX requests)
        if (isset($_SERVER['HTTP_X_CART_SESSION']) && !empty($_SERVER['HTTP_X_CART_SESSION'])) {
            error_log("Found session ID in header: " . $_SERVER['HTTP_X_CART_SESSION']);
            return $_SERVER['HTTP_X_CART_SESSION'];
        }
        
        // Try to get from URL parameter
        if (isset($_GET['cart_session']) && !empty($_GET['cart_session'])) {
            error_log("Found session ID in URL: " . $_GET['cart_session']);
            return $_GET['cart_session'];
        }
        
        // Generate new session ID and set cookie
        $sessionId = uniqid('cart_', true);
        error_log("Generated new session ID: " . $sessionId);
        
        // Don't set cookie from PHP as headers might already be sent
        // Cookie will be set from JavaScript
        
        // Send as response header
        header('X-Cart-Session: ' . $sessionId);
        
        return $sessionId;
    }
    
    public function getCurrentSessionId() {
        return $this->getSessionId();
    }
    
    public function getCart() {
        error_log("Getting cart from: " . $this->cartFile);
        if (file_exists($this->cartFile)) {
            $content = file_get_contents($this->cartFile);
            $cart = json_decode($content, true) ?: [];
            error_log("Cart loaded: " . count($cart) . " items");
            return $cart;
        }
        error_log("Cart file does not exist, returning empty cart");
        return [];
    }
    
    public function saveCart($cart) {
        error_log("Saving cart to: " . $this->cartFile . " with " . count($cart) . " items");
        $jsonData = json_encode($cart);
        error_log("JSON data: " . $jsonData);
        $result = file_put_contents($this->cartFile, $jsonData);
        error_log("Save result: " . ($result !== false ? "SUCCESS ($result bytes)" : "FAILED"));
        
        // Verify file was created
        if (file_exists($this->cartFile)) {
            error_log("File verification: EXISTS");
            $size = filesize($this->cartFile);
            error_log("File size: $size bytes");
        } else {
            error_log("File verification: NOT EXISTS");
        }
    }
    
    public function addItem($product_id, $variation_id, $color, $size, $price, $quantity) {
        $cart = $this->getCart();
        
        // Check if item exists
        $found = false;
        foreach ($cart as &$item) {
            if ($item['product_id'] == $product_id && $item['color'] == $color && $item['size'] == $size) {
                $item['quantity'] += $quantity;
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $cart[] = [
                'product_id' => $product_id,
                'variation_id' => $variation_id,
                'color' => $color,
                'size' => $size,
                'price' => $price,
                'quantity' => $quantity
            ];
        }
        
        $this->saveCart($cart);
        return $cart;
    }
    
    public function getCount() {
        return count($this->getCart());
    }
    
    public function clear() {
        if (file_exists($this->cartFile)) {
            unlink($this->cartFile);
        }
    }
}
?>