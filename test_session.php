<?php
session_start();
echo "Session save path: " . session_save_path() . "\n";
echo "Session ID: " . session_id() . "\n";
echo "Session name: " . session_name() . "\n";
echo "Session status: " . session_status() . "\n";

// Test thêm item vào session
$_SESSION['test'] = 'test_value';
echo "Session test set successfully\n";
echo "Session test value: " . $_SESSION['test'] . "\n";

// Test cart session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
    echo "Cart session initialized\n";
} else {
    echo "Cart session already exists\n";
}

echo "Cart count: " . count($_SESSION['cart']) . "\n";
?>