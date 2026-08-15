<?php
    // Include config which handles session
    require_once("../dashboard/lib/config.php");
    
    // Clean output buffer AFTER session start
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    // Set JSON header AFTER session
    header('Content-Type: application/json; charset=utf-8');
    
    // Debug session - enable for debugging
    error_log("Cart.php - Session ID: " . session_id());
    error_log("Cart.php - Before operation - Session cart: " . print_r($_SESSION['cart'] ?? [], true));
    
    require_once("../dashboard/lib/config.php");
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['action'])) {
            $action = $_POST['action'];
            
            if ($action === 'check') {
                echo json_encode(['success' => true, 'message' => count($_SESSION['cart'])]);
                exit;
            }
            
            if ($action === 'clear') {
                $_SESSION['cart'] = [];
                echo json_encode(['success' => true, 'message' => 'Cart cleared']);
                exit;
            }
            
            if ($action === 'add') {
                $product_id = $_POST['product_id'];
                $variation_id = $_POST['variation_id'];
                $color = $_POST['color'];
                $size = $_POST['size'];
                $price = $_POST['price'];
                $quantity = $_POST['quantity'];
                
                $item_found = false;
                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['product_id'] == $product_id && $item['color'] == $color && $item['size'] == $size) {
                        $item['quantity'] += $quantity;
                        $item_found = true;
                        break;
                    }
                }
                
                if (!$item_found) {
                    $_SESSION['cart'][] = [
                    'product_id' => $product_id,
                    'variation_id' => $variation_id,
                    'color' => $color,
                    'size' => $size,
                    'price' => $price,
                    'quantity' => $quantity
                    ];
                }
                
                // Debug after adding
                error_log("Cart.php - After add - Session cart: " . print_r($_SESSION['cart'], true));
                
                // Calculate cart total and generate HTML
                $cart_total = 0;
                $cart_html = '';
                foreach ($_SESSION['cart'] as $item) {
                    $cart_total += $item['price'] * $item['quantity'];
                    // Generate product info (you may need to fetch from database)
                    $product_name = "Product #" . $item['product_id']; // Placeholder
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
         
                $product_id = $_POST['product_id'];
                $variation_id = $_POST['variation_id'];
                $color = $_POST['color'];
                $size = $_POST['size'];
                $quantity = $_POST['quantity'];
                
                foreach ($_SESSION['cart'] as &$item) {
                    // Lấy dữ liệu sản phẩm và biến thể từ database
                    $noidung_sanpham = $db->where('product_id', $item['product_id'])->getOne('products');
                    $variation = $db->where('id', $item['variation_id'])->getOne('product_variations');
                    
                    if ($db->count > 0) {
                        // Kiểm tra loại sản phẩm và số lượng còn lại trong kho
                        if ($noidung_sanpham['product_sanphamso'] == 1) {
                            $get_image_qr = $db->where('donhang_code', '0')->where('unique_id', $variation['unique_id'])->getValue("product_variation_images", "count(*)");
                            } elseif ($noidung_sanpham['product_sanphamso'] == 0 || $noidung_sanpham['product_sanphamso'] == 2) {
                            $get_image_qr = $variation['quantity'];
                        }
                        
                        // So sánh số lượng yêu cầu với số lượng tồn kho
                        if ($quantity > $get_image_qr) {
                            $quantity = $get_image_qr;  // Giới hạn số lượng không vượt quá số lượng tồn kho
                        }
                        
                        // Cập nhật số lượng trong giỏ hàng nếu thông tin sản phẩm khớp
                        if ($item['product_id'] == $product_id && $item['color'] == $color && $item['variation_id'] == $variation_id && $item['size'] == $size) {
                            $item['quantity'] = $quantity; // Cập nhật số lượng
                            break;
                        }
                        } else {
                        // Nếu không tìm thấy biến thể, giới hạn số lượng dựa trên sản phẩm
                        if ($item['quantity'] > $noidung_sanpham['product_quantity']) {
                            $item['quantity'] = $noidung_sanpham['product_quantity'];
                        }else{
                        $item['quantity'] = $quantity;
                        }
                    }
                }
                
                // Trả lại kết quả thành công sau khi cập nhật giỏ hàng
                echo json_encode(['success' => true, 'message' => count($_SESSION['cart'])]);
                exit;
            }
            
            
            if ($action === 'delete') {
                $product_id = $_POST['product_id'];
                $color = $_POST['color'];
                $size = $_POST['size'];
                
                foreach ($_SESSION['cart'] as $key => $item) {
                    if ($item['product_id'] == $product_id && $item['color'] == $color && $item['size'] == $size) {
                        unset($_SESSION['cart'][$key]);
                        break;
                    }
                }
                
                $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
                echo json_encode(['success' => true, 'message' => 'Sản phẩm đã được xóa khỏi giỏ hàng.']);
                exit;
            }
        }
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    ?>
    <!DOCTYPE html>
    <html>
        <head>
            <title>Giỏ hàng</title>
            <style>
                table {
                width: 100%;
                border-collapse: collapse;
                }
                table, th, td {
                border: 1px solid black;
                }
                th, td {
                padding: 15px;
                text-align: left;
                }
            </style>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        </head>
        <body>
        <h1>Giỏ hàng của bạn</h1>
        <table>
        <tr>
        <th>Sản phẩm</th>
        <th>Màu sắc</th>
        <th>Kích thước</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Tổng</th>
        <th>Hành động</th>
        </tr>
        <?php foreach ($_SESSION['cart'] as $item): ?>
        <tr data-product-id="<?php echo $item['product_id']; ?>" data-color="<?php echo $item['color']; ?>" data-size="<?php echo $item['size']; ?>">
        <td>Sản phẩm ID: <?php echo $item['product_id']; ?></td>
        <td><?php echo $item['color']; ?></td>
        <td><?php echo $item['size']; ?></td>
        <td>$<?php echo $item['price']; ?></td>
        <td>
        <input type="number" class="quantity" value="<?php echo $item['quantity']; ?>" min="1">
        </td>
        <td class="total">$<?php echo $item['price'] * $item['quantity']; ?></td>
        <td><button class="delete">Xóa</button></td>
        </tr>
        <?php endforeach; ?>
        </table>
        <a href="index.php">Quay lại mua sắm</a>
        
        <script>
        $(document).ready(function() {
        $('.quantity').on('change', function() {
        var row = $(this).closest('tr');
        var product_id = row.data('product-id');
        var color = row.data('color');
        var size = row.data('size');
        var quantity = $(this).val();
        
        $.ajax({
        url: 'cart.php',
        method: 'POST',
        data: {
        action: 'update',
        product_id: product_id,
        color: color,
        size: size,
        quantity: quantity
        },
        success: function(response) {
        var result = JSON.parse(response);
        if (result.success) {
        var price = parseFloat(row.find('td:nth-child(4)').text().substring(1));
        var total = price * quantity;
        row.find('.total').text('$' + total.toFixed(2));
        } else {
        alert('Cập nhật số lượng thất bại');
        }
        }
        });
        });
        
        
        $('.delete').on('click', function() {
        var row = $(this).closest('tr');
        var product_id = row.data('product-id');
        var color = row.data('color');
        var size = row.data('size');
        
        $.ajax({
        url: 'cart.php',
        method: 'POST',
        data: {
        action: 'delete',
        product_id: product_id,
        color: color,
        size: size
        },
        success: function(response) {
        var result = JSON.parse(response);
        if (result.success) {
        row.remove();
        } else {
        alert('Xóa sản phẩm thất bại');
        }
        }
        });
        });
        });
        </script>
        </body>
        </html>
        <?php
        }
        ?>
                