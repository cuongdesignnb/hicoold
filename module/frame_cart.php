<?php
file_put_contents('/tmp/frame_debug.log', date('Y-m-d H:i:s') . " - FRAME_CART.PHP LOADED\n", FILE_APPEND);
?>
<div class="modern-cart-container">
    <!-- Header -->
    <div class="cart-header">
        <h1 class="cart-title">
            <i class="fas fa-<?php echo $isCheckout ? 'credit-card' : 'shopping-cart'; ?>"></i>
            <?php echo $isCheckout ? 'Thanh toán' : 'Giỏ hàng của bạn'; ?>
        </h1>
        <p class="cart-subtitle"><?php echo $isCheckout ? 'Điền thông tin để hoàn tất đơn hàng' : 'Xem lại và cập nhật các sản phẩm trong giỏ hàng'; ?></p>
    </div>

    <?php
    // Check if this is thanh_toan (checkout) page
    $isCheckout = (isset($_GET['frame']) && $_GET['frame'] == 'thanh_toan');
    
    // Use SimpleCart instead of session
    require_once("simple_cart.php");
    
    // Check if there's a session ID in URL parameter
    if (isset($_GET['cart_session'])) {
        $_SERVER['HTTP_X_CART_SESSION'] = $_GET['cart_session'];
    }
    
    $cart = new SimpleCart();
    $cartItems = $cart->getCart();
    
    // Debug cart session for JavaScript
    $phpCartSession = $cart->getCurrentSessionId();
    file_put_contents('/tmp/frame_debug.log', date('Y-m-d H:i:s') . " - PHP Cart Session: " . $phpCartSession . " - Items: " . count($cartItems) . "\n", FILE_APPEND);
    
    $is_user_si = 0;
    if($_COOKIE['sessuid']){
        $user = $db->where ('user_id',$_COOKIE['sessuid'])->getOne("user");
        
        if($user && $user['user_si'] == 1){
            $is_user_si = 1;
        }
    }

    if(empty($cartItems)){ ?>
        <!-- Empty Cart -->
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h2>Giỏ hàng trống</h2>
            <p>Bạn chưa có sản phẩm nào trong giỏ hàng</p>
            <a href="/" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i>
                Tiếp tục mua sắm
            </a>
        </div>
    <?php } else { ?>
        <!-- Cart Content -->
        <div class="cart-content">
            <!-- Cart Items -->
            <div class="cart-items">
                <?php
                $tong = 0;
                $tong_aff = 0;
                foreach ($cartItems as $index => $item){
                    $products = $db->where('product_id',$item['product_id'])->getone('products');
                    $variation = $db->where('id',$item['variation_id'])->getone('product_variations');
                    
                    if($db->count > 0){
                        if($products['product_sanphamso'] ==1){
                            $get_image_qr = $db->where('donhang_code','0')->where('unique_id',$variation['unique_id'])->getValue("product_variation_images", "count(*)"); 
                        }
                        if($products['product_sanphamso'] == 0){
                            $get_image_qr = $variation['quantity']; 
                        }
                        if($products['product_sanphamso'] == 2){
                            $get_image_qr = $variation['quantity']; 
                        }
                        if($item['quantity'] > $get_image_qr) $item['quantity'] = $get_image_qr;
                    } else {
                        if($item['quantity'] > $products['product_quantity']) $item['quantity'] = $products['product_quantity'];
                        $variation['id'] = 0;
                    }
                    
                    $item_total = $item['price'] * $item['quantity'];
                    $tong += $item_total;
                ?>
                
                <!-- Cart Item -->
                <div class="cart-item" data-variation_id="<?php echo $variation['id']; ?>" data-product-id="<?php echo $item['product_id']; ?>" data-color="<?php echo $item['color']; ?>" data-size="<?php echo $item['size']; ?>">
                    <!-- Product Image -->
                    <div class="item-image">
                        <a href="<?php echo $products['product_url'];?>">
                            <img src="<?php echo $products['product_thumb'];?>" alt="<?php echo $products['product_name'];?>" loading="lazy">
                        </a>
                    </div>
                    
                    <!-- Product Info -->
                    <div class="item-info">
                        <h3 class="item-name">
                            <a href="<?php echo $products['product_url'];?>"><?php echo $products['product_name'];?></a>
                        </h3>
                        
                        <div class="item-variants">
                            <?php if($item['color']) { ?>
                                <span class="variant">
                                    <i class="fas fa-palette"></i>
                                    <?php echo $item['color']; ?>
                                </span>
                            <?php } ?>
                            <?php if($item['size']) { ?>
                                <span class="variant">
                                    <i class="fas fa-rulers"></i>
                                    <?php echo $item['size']; ?>
                                </span>
                            <?php } ?>
                        </div>
                        
                        <div class="item-price">
                            <span class="price"><?php echo number_format($item['price'],0,",","."); ?>₫</span>
                        </div>
                    </div>
                    
                    <!-- Quantity Controls -->
                    <div class="item-quantity">
                        <label>Số lượng</label>
                        <div class="quantity-controls">
                            <button type="button" class="qty-btn minus" data-action="decrease">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" 
                                   class="qty-input quantitysa" 
                                   value="<?php echo intval($item['quantity']); ?>" 
                                   min="1" 
                                   max="<?php echo $get_image_qr; ?>" 
                                   data-original-quantity="<?php echo htmlspecialchars($item['quantity']); ?>" 
                                   autocomplete="off"
                                   style="border: 1px solid #ddd !important; width: 50px !important; height: 34px !important; text-align: center !important; font-weight: 500 !important; font-size: 0.95rem !important; padding: 0 4px !important; margin: 0 !important; background: #ffffff !important; color: #2c3e50 !important; line-height: 32px !important; font-family: inherit !important; display: block !important; visibility: visible !important; opacity: 1 !important; border-radius: 0 !important;">
                            <button type="button" class="qty-btn plus" data-action="increase">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <small class="stock-info">Còn <?php echo $get_image_qr; ?> sản phẩm</small>
                    </div>
                    
                    <!-- Item Total -->
                    <div class="item-total">
                        <span class="total-label">Thành tiền</span>
                        <span class="total-price"><?php echo number_format($item_total,0,",","."); ?>₫</span>
                    </div>
                    
                    <!-- Remove Button -->
                    <div class="item-remove">
                        <button type="button" class="remove-btn delete" title="Xóa sản phẩm">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
                
                <?php } ?>
            </div>
            
            <!-- Cart Summary -->
            <div class="cart-summary">
                <div class="summary-card">
                    <h3>Tóm tắt đơn hàng</h3>
                    
                    <div class="summary-row">
                        <span>Tạm tính</span>
                        <span class="cart-subtotal"><?php echo number_format($tong,0,",","."); ?>₫</span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Phí vận chuyển</span>
                        <span class="shipping-fee">Miễn phí</span>
                    </div>
                    
                    <div class="summary-divider"></div>
                    
                    <div class="summary-row total">
                        <span>Tổng cộng</span>
                        <span class="cart-total"><?php echo number_format($tong,0,",","."); ?>₫</span>
                    </div>
                    
                    <?php if (!$isCheckout): ?>
                    <div class="cart-actions">
                        <a href="/" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i>
                            Tiếp tục mua sắm
                        </a>
                        <button onclick="openCheckoutModal()" class="btn btn-primary">
                            Thanh toán
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                    <?php else: ?>
                    <div class="cart-actions">
                        <a href="/?frame=cart" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i>
                            Quay lại giỏ hàng
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php } ?>
    
    <!-- Checkout Modal -->
    <div id="checkoutModal" class="checkout-modal" style="display: none;">
        <div class="checkout-modal-overlay" onclick="closeCheckoutModal()"></div>
        <div class="checkout-modal-content">
            <div class="checkout-modal-header">
                <h2>
                    <i class="fas fa-credit-card"></i>
                    Thông tin thanh toán
                </h2>
                <button class="modal-close" onclick="closeCheckoutModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="checkout-modal-body">
                <div class="checkout-form-container">
                    <form name="checkout" method="post" class="checkout-form" action="" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group half">
                                <label>Họ và tên *</label>
                                <input type="text" name="billing_first_name" required class="form-control">
                            </div>
                            <div class="form-group half">
                                <label>Số điện thoại *</label>
                                <input type="tel" name="billing_phone" required class="form-control">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="billing_email" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label>Địa chỉ *</label>
                            <textarea name="billing_address" required class="form-control" rows="3"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Ghi chú đơn hàng</label>
                            <textarea name="order_note" class="form-control" rows="2" placeholder="Ghi chú về đơn hàng, ví dụ: thời gian hay chỉ dẫn địa điểm giao hàng chi tiết hơn."></textarea>
                        </div>
                    </form>
                </div>
                
                <div class="order-summary">
                    <h3>Đơn hàng của bạn</h3>
                    <div class="order-items" id="modalOrderItems">
                        <!-- Will be populated by JavaScript -->
                    </div>
                    
                    <div class="order-total">
                        <strong>Tổng: <span id="modalTotal"></span></strong>
                    </div>
                </div>
            </div>
            
            <div class="checkout-modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeCheckoutModal()">
                    <i class="fas fa-arrow-left"></i>
                    Quay lại
                </button>
                <button type="submit" form="checkout" class="btn btn-primary btn-lg" name="place_order">
                    <i class="fas fa-check"></i>
                    Đặt hàng ngay
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.modern-cart-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    box-sizing: border-box;
    width: 100%;
    overflow-x: hidden;
}

/* Header */
.cart-header {
    text-align: center;
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
}

.cart-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.cart-title i {
    color: #3498db;
}

.cart-subtitle {
    color: #7f8c8d;
    font-size: 1.1rem;
    margin: 0;
}

/* Empty Cart */
.empty-cart {
    text-align: center;
    padding: 80px 20px;
    background: #f8f9fa;
    border-radius: 15px;
}

.empty-cart-icon {
    font-size: 4rem;
    color: #bdc3c7;
    margin-bottom: 20px;
}

.empty-cart h2 {
    font-size: 1.8rem;
    color: #2c3e50;
    margin-bottom: 10px;
}

.empty-cart p {
    color: #7f8c8d;
    font-size: 1.1rem;
    margin-bottom: 30px;
}

/* Cart Content */
.cart-content {
    display: grid;
    grid-template-columns: 1fr minmax(320px, 350px);
    gap: 40px;
    align-items: start;
    max-width: 100%;
    box-sizing: border-box;
}

@media (max-width: 1024px) {
    .cart-content {
        grid-template-columns: 1fr 300px;
        gap: 30px;
    }
}

@media (max-width: 768px) {
    .cart-content {
        grid-template-columns: 1fr;
        gap: 25px;
    }
}

/* Cart Items */
.cart-items {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.cart-item {
    display: grid;
    grid-template-columns: 100px 1fr 120px 100px 60px;
    gap: 20px;
    padding: 25px;
    border-bottom: 1px solid #f0f0f0;
    align-items: center;
    transition: background-color 0.3s ease;
}

.cart-item:hover {
    background-color: #f8f9fa;
}

.cart-item:last-child {
    border-bottom: none;
}

@media (max-width: 768px) {
    .cart-item {
        grid-template-columns: 80px 1fr;
        gap: 15px;
    }
}

/* Product Image */
.item-image {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.item-image img {
    width: 100%;
    height: 100px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.item-image:hover img {
    transform: scale(1.05);
}

/* Product Info */
.item-info {
    min-width: 0;
}

.item-name a {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2c3e50;
    text-decoration: none;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.item-name a:hover {
    color: #3498db;
}

.item-variants {
    margin: 8px 0;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.variant {
    background: #ecf0f1;
    padding: 4px 8px;
    border-radius: 5px;
    font-size: 0.85rem;
    color: #2c3e50;
    display: flex;
    align-items: center;
    gap: 5px;
}

.variant i {
    font-size: 0.75rem;
}

.item-price .price {
    font-size: 1.1rem;
    font-weight: 600;
    color: #e74c3c;
}

/* Quantity Controls */
.item-quantity label {
    display: block;
    font-size: 0.9rem;
    color: #7f8c8d;
    margin-bottom: 8px;
}

.quantity-controls {
    display: flex;
    align-items: center;
    border: 1px solid #ddd;
    border-radius: 6px;
    overflow: hidden;
    background: white;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    width: fit-content;
    margin: 0 auto;
}

.qty-btn {
    background: #f8f9fa;
    border: none;
    width: 32px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    color: #2c3e50;
    font-size: 12px;
    flex-shrink: 0;
}

.qty-btn:hover {
    background: #3498db;
    color: white;
}

.qty-btn:active {
    background: #2980b9;
    transform: scale(0.95);
}

/* Optimized quantity input with balanced design */
.modern-cart-container .cart-content .cart-items .cart-item .item-quantity .quantity-controls .qty-input,
.qty-input.quantitysa,
input.qty-input.quantitysa[type="number"] {
    border: none !important;
    width: 50px !important;
    height: 34px !important;
    text-align: center !important;
    font-weight: 500 !important;
    font-size: 0.95rem !important;
    padding: 0 4px !important;
    margin: 0 !important;
    background: #ffffff !important;
    color: #2c3e50 !important;
    line-height: 32px !important;
    box-shadow: none !important;
    outline: none !important;
    -webkit-appearance: none !important;
    -moz-appearance: textfield !important;
    font-family: inherit !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    z-index: 999 !important;
    border-radius: 0 !important;
}

.qty-input::-webkit-outer-spin-button,
.qty-input::-webkit-inner-spin-button {
    -webkit-appearance: none !important;
    margin: 0 !important;
    display: none !important;
}

.qty-input:focus {
    background: #f8f9fa !important;
    color: #2c3e50 !important;
    outline: 2px solid #3498db !important;
    outline-offset: -1px !important;
}

.stock-info {
    color: #27ae60;
    font-size: 0.8rem;
    margin-top: 5px;
    display: block;
}

/* Item Total */
.item-total {
    text-align: right;
}

.total-label {
    display: block;
    font-size: 0.9rem;
    color: #7f8c8d;
    margin-bottom: 5px;
}

.total-price {
    font-size: 1.2rem;
    font-weight: 700;
    color: #2c3e50;
}

/* Remove Button */
.remove-btn {
    background: #e74c3c;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.remove-btn:hover {
    background: #c0392b;
    transform: scale(1.1);
}

/* Cart Summary */
.summary-card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    position: sticky;
    top: 20px;
    box-sizing: border-box;
    width: 100%;
    max-width: 100%;
}

.summary-card h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 25px;
    text-align: center;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    font-size: 1rem;
}

.summary-row.total {
    font-size: 1.2rem;
    font-weight: 700;
    color: #2c3e50;
    margin-top: 15px;
}

.summary-divider {
    height: 2px;
    background: #ecf0f1;
    margin: 20px 0;
}

.shipping-fee {
    color: #27ae60;
    font-weight: 600;
}

/* Buttons */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    cursor: pointer;
    box-sizing: border-box;
    white-space: nowrap;
    text-align: center;
    min-height: 44px;
}

.btn-primary {
    background: linear-gradient(135deg, #ff6b35 0%, #ff4500 100%);
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #ff4500 0%, #e03e00 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
}

.btn-outline {
    background: transparent;
    color: #ff6b35;
    border-color: #ff6b35;
}

.btn-outline:hover {
    background: #ff6b35;
    color: white;
}

.cart-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 25px;
    width: 100%;
    box-sizing: border-box;
}

@media (max-width: 768px) {
    .cart-actions {
        grid-template-columns: 1fr;
        gap: 10px;
    }
}

@media (max-width: 480px) {
    .summary-card {
        padding: 20px;
    }
    
    .cart-actions {
        gap: 8px;
        margin-top: 20px;
    }
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .cart-content {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .cart-item {
        grid-template-columns: 80px 1fr;
        gap: 15px;
        padding: 20px;
    }
    
    .item-quantity,
    .item-total,
    .item-remove {
        grid-column: 1 / -1;
        margin-top: 12px;
    }
    
    .item-quantity {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .item-quantity label {
        margin-bottom: 0;
        min-width: 65px;
        font-size: 0.9rem;
    }
    
    .quantity-controls {
        scale: 0.9;
    }
    
    .qty-btn {
        width: 30px;
        height: 32px;
        font-size: 11px;
    }
    
    .qty-input {
        width: 45px !important;
        height: 32px !important;
        font-size: 0.9rem !important;
        line-height: 30px !important;
    }
    
    .item-total {
        text-align: left;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .item-remove {
        text-align: center;
    }
    
    .remove-btn {
        width: 36px;
        height: 36px;
    }
}

@media (max-width: 480px) {
    .modern-cart-container {
        padding: 15px;
    }
    
    .cart-item {
        padding: 15px;
    }
    
    .quantity-controls {
        scale: 0.85;
    }
    
    .qty-btn {
        width: 28px;
        height: 30px;
    }
    
    .qty-input {
        width: 42px !important;
        height: 30px !important;
        font-size: 0.85rem !important;
        line-height: 28px !important;
    }
}

/* Loading States */
.cart-item.updating {
    opacity: 0.6;
    pointer-events: none;
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.cart-item {
    animation: fadeIn 0.5s ease;
}

/* Checkout Styles */
.checkout-section {
    margin-top: 40px;
    padding: 30px;
    background: #f8f9fa;
    border-radius: 12px;
}

.checkout-section .row {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
}

.checkout-section .col-md-8 {
    flex: 2;
    min-width: 300px;
}

.checkout-section .col-md-4 {
    flex: 1;
    min-width: 250px;
}

.checkout-form .form-group {
    margin-bottom: 20px;
}

.checkout-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2c3e50;
}

.checkout-form .form-control {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e1e1e1;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s;
}

.checkout-form .form-control:focus {
    outline: none;
    border-color: #007cba;
    box-shadow: 0 0 0 3px rgba(0, 124, 186, 0.1);
}

.checkout-form .row {
    display: flex;
    gap: 15px;
    margin-bottom: 0;
}

.checkout-form .col-md-6 {
    flex: 1;
}

.order-review {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.order-review h3 {
    margin-bottom: 20px;
    color: #2c3e50;
    font-size: 1.3rem;
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}

.order-item:last-child {
    border-bottom: none;
}

.item-name {
    flex: 1;
    margin: 0 15px;
    color: #555;
}

.order-total {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 2px solid #eee;
    text-align: right;
    font-size: 1.2rem;
    color: #2c3e50;
}

/* Checkout Modal Styles */
.checkout-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: modalFadeIn 0.3s ease;
}

.checkout-modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(3px);
}

.checkout-modal-content {
    position: relative;
    background: white;
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    max-width: 900px;
    width: 90%;
    max-height: 90vh;
    overflow: hidden;
    animation: modalSlideIn 0.3s ease;
}

.checkout-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 25px 30px;
    background: linear-gradient(135deg, #ff6b35 0%, #ff4500 100%);
    color: white;
}

.checkout-modal-header h2 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
}

.modal-close {
    background: none;
    border: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 5px;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.2s;
}

.modal-close:hover {
    background: rgba(255, 255, 255, 0.2);
}

.checkout-modal-body {
    padding: 30px;
    display: flex;
    gap: 30px;
    max-height: 60vh;
    overflow-y: auto;
}

.checkout-form-container {
    flex: 2;
    min-width: 0;
}

.order-summary {
    flex: 1;
    min-width: 280px;
    background: #f8f9fa;
    padding: 25px;
    border-radius: 12px;
    height: fit-content;
}

.order-summary h3 {
    margin: 0 0 20px 0;
    color: #2c3e50;
    font-size: 1.2rem;
}

.checkout-modal-footer {
    padding: 20px 30px;
    background: #f8f9fa;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #e9ecef;
}

.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 0;
}

.form-group.half {
    flex: 1;
}

.checkout-form .form-group {
    margin-bottom: 20px;
}

.checkout-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.9rem;
}

.checkout-form .form-control {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e1e1e1;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s;
    box-sizing: border-box;
}

.checkout-form .form-control:focus {
    outline: none;
    border-color: #ff6b35;
    box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
}

/* Modal Order Items */
.order-items .order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #e9ecef;
    font-size: 0.9rem;
}

.order-items .order-item:last-child {
    border-bottom: none;
}

.order-items .item-name {
    flex: 1;
    margin: 0 15px;
    color: #666;
}

.order-total {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 2px solid #dee2e6;
    text-align: right;
    font-size: 1.1rem;
    color: #2c3e50;
}

/* Animations */
@keyframes modalFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes modalSlideIn {
    from { 
        opacity: 0; 
        transform: translateY(-50px) scale(0.95);
    }
    to { 
        opacity: 1; 
        transform: translateY(0) scale(1);
    }
}

/* Mobile Responsive for Modal */
@media (max-width: 768px) {
    .checkout-modal-content {
        width: 95%;
        max-height: 95vh;
        margin: 20px;
    }
    
    .checkout-modal-header {
        padding: 20px;
    }
    
    .checkout-modal-header h2 {
        font-size: 1.3rem;
    }
    
    .checkout-modal-body {
        flex-direction: column;
        padding: 20px;
        gap: 20px;
    }
    
    .form-row {
        flex-direction: column;
        gap: 0;
    }
    
    .checkout-modal-footer {
        flex-direction: column;
        gap: 10px;
        padding: 15px 20px;
    }
    
    .checkout-modal-footer .btn {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .checkout-modal-content {
        width: 100%;
        height: 100%;
        max-height: 100vh;
        border-radius: 0;
        margin: 0;
    }
    
    .checkout-modal-body {
        max-height: calc(100vh - 180px);
    }
}
</style>

<script>
$(document).ready(function() {
    // Use PHP cart session to ensure consistency
    var phpCartSession = '<?php echo $phpCartSession; ?>';
    console.log('PHP Cart Session:', phpCartSession);
    
    // Initialize cart session from PHP or fallback to localStorage  
    window.cartSession = phpCartSession || localStorage.getItem('cart_session_id') || null;
    console.log('Cart session initialized:', window.cartSession);
    
    // If no session exists, create one
    if (!window.cartSession) {
        window.cartSession = 'cart_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        console.log('Created new cart session:', window.cartSession);
    } else {
        console.log('Using cart session from PHP:', window.cartSession);
    }
    
    // Always sync with localStorage and cookie
    localStorage.setItem('cart_session_id', window.cartSession);
    document.cookie = 'cart_session=' + window.cartSession + '; path=/; max-age=86400';
    
    // Initialize quantity values
    $('.qty-input').each(function(index) {
        var val = $(this).val();
        var $this = $(this);
        
        console.log('Quantity input #' + index + ' initialized with value:', val);
        
        if (!val || val === '0' || val === '') {
            console.warn('Empty quantity detected, setting to 1');
            $this.val('1');
        }
        
        // Ensure value is properly set
        setTimeout(function() {
            if (!$this.val()) {
                $this.val($this.data('original-quantity') || '1');
            }
        }, 100);
    });
    
    // Quantity controls
    $('.qty-btn').on('click', function() {
        var $input = $(this).siblings('.qty-input');
        var currentVal = parseInt($input.val()) || 1;
        var max = parseInt($input.attr('max')) || 999;
        var min = parseInt($input.attr('min')) || 1;
        
        if ($(this).hasClass('plus')) {
            if (currentVal < max) {
                $input.val(currentVal + 1).trigger('change');
            }
        } else {
            if (currentVal > min) {
                $input.val(currentVal - 1).trigger('change');
            }
        }
    });
    
    // Handle direct input changes with debounce
    var inputTimeout;
    $('.quantitysa').on('input', function() {
        var $this = $(this);
        clearTimeout(inputTimeout);
        
        inputTimeout = setTimeout(function() {
            var val = parseInt($this.val());
            var max = parseInt($this.attr('max')) || 999;
            var min = parseInt($this.attr('min')) || 1;
            
            // Validate and correct value
            if (isNaN(val) || val < min) {
                $this.val(min);
            } else if (val > max) {
                $this.val(max);
            }
            
            $this.trigger('change');
        }, 500); // 500ms delay after user stops typing
    });
    
    // Quantity input change
    $('.quantitysa').on('change', function() {
        var $item = $(this).closest('.cart-item');
        var product_id = $item.data('product-id');
        var variation_id = $item.data('variation_id');
        var color = $item.data('color');
        var size = $item.data('size');
        var quantity = $(this).val();
        
        $item.addClass('updating');
        
        var headers = {};
        if (window.cartSession) {
            headers['X-Cart-Session'] = window.cartSession;
        }
        
        $.ajax({
            url: '/ajax/cart.php',
            method: 'POST',
            headers: headers,
            dataType: 'json',
            data: {
                action: 'update',
                product_id: product_id,
                variation_id: variation_id,
                color: color,
                size: size,
                quantity: quantity
            },
            success: function(response) {
                $item.removeClass('updating');
                console.log('Update response:', response);
                if (response.success && response.updated_item) {
                    // Update price from server response
                    var updatedItem = response.updated_item;
                    var newPrice = parseInt(updatedItem.price);
                    var newQuantity = parseInt(updatedItem.quantity);
                    var itemTotal = newPrice * newQuantity;
                    
                    // Update UI with fresh data from server
                    $item.find('.price').text(newPrice.toLocaleString('vi-VN') + '₫');
                    $item.find('.total-price').text(itemTotal.toLocaleString('vi-VN') + '₫');
                    $item.find('.qty-input').val(newQuantity);
                    
                    // Update cart totals
                    if (response.cart_total) {
                        var cartTotal = parseInt(response.cart_total);
                        $('.cart-subtotal, .cart-total').text(cartTotal.toLocaleString('vi-VN') + '₫');
                    }
                } else {
                    alert('Cập nhật số lượng thất bại: ' + (response.error || response.message || 'Unknown error'));
                    location.reload();
                }
            },
            error: function(xhr, status, error) {
                $item.removeClass('updating');
                console.error('Update error:', xhr.responseText);
                alert('Có lỗi xảy ra khi cập nhật');
                location.reload();
            }
        });
    });
    
    // Remove item
    $('.delete').on('click', function() {
        if (!confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
            return;
        }
        
        var $item = $(this).closest('.cart-item');
        var product_id = $item.data('product-id');
        var variation_id = $item.data('variation_id');
        var color = $item.data('color');
        var size = $item.data('size');
        
        $item.addClass('updating');
        
        var headers = {};
        if (window.cartSession) {
            headers['X-Cart-Session'] = window.cartSession;
        }
        
        $.ajax({
            url: '/ajax/cart.php',
            method: 'POST',
            headers: headers,
            dataType: 'json',
            data: {
                action: 'delete',
                product_id: product_id,
                variation_id: variation_id,
                color: color,
                size: size
            },
            success: function(response) {
                $item.removeClass('updating');
                if (response.success) {
                    $item.fadeOut(300, function() {
                        $(this).remove();
                        // Check if any cart items are left after removal
                        var remainingItems = $('.cart-item:visible').length;
                        console.log('Remaining items after delete:', remainingItems);
                        if (remainingItems === 0) {
                            // Reload to show empty cart
                            setTimeout(function() {
                                location.reload();
                            }, 500);
                        } else {
                            updateCartTotals();
                        }
                    });
                } else {
                    alert('Xóa sản phẩm thất bại: ' + (response.error || response.message));
                }
            },
            error: function(xhr, status, error) {
                $item.removeClass('updating');
                console.error('Delete error:', xhr.responseText);
                alert('Có lỗi xảy ra khi xóa sản phẩm');
            }
        });
    });
    
    // Update cart totals
    function updateCartTotals() {
        var total = 0;
        $('.cart-item').each(function() {
            var price = parseInt($(this).find('.price').text().replace(/[^\d]/g, ''));
            var quantity = parseInt($(this).find('.qty-input').val());
            var itemTotal = price * quantity;
            
            $(this).find('.total-price').text(itemTotal.toLocaleString('vi-VN') + '₫');
            total += itemTotal;
        });
        
        $('.cart-subtotal, .cart-total').text(total.toLocaleString('vi-VN') + '₫');
    }
});

// Checkout Modal Functions
function openCheckoutModal() {
    // Populate modal with current cart items
    var orderItems = '';
    var total = 0;
    
    $('.cart-item').each(function() {
        var productName = $(this).find('.item-name').text().trim();
        var price = parseInt($(this).find('.price').text().replace(/[^\d]/g, ''));
        var quantity = parseInt($(this).find('.qty-input').val());
        var itemTotal = price * quantity;
        
        orderItems += `
            <div class="order-item">
                <span>${quantity}x</span>
                <span class="item-name">${productName}</span>
                <span class="item-total">${itemTotal.toLocaleString('vi-VN')}₫</span>
            </div>
        `;
        
        total += itemTotal;
    });
    
    $('#modalOrderItems').html(orderItems);
    $('#modalTotal').text(total.toLocaleString('vi-VN') + '₫');
    
    // Show modal with animation
    $('#checkoutModal').fadeIn(300);
    $('body').addClass('modal-open');
    
    // Focus first input
    setTimeout(function() {
        $('input[name="billing_first_name"]').focus();
    }, 350);
}

function closeCheckoutModal() {
    $('#checkoutModal').fadeOut(300);
    $('body').removeClass('modal-open');
}

// Close modal on Esc key
$(document).keydown(function(e) {
    if (e.keyCode === 27 && $('#checkoutModal').is(':visible')) {
        closeCheckoutModal();
    }
});

// Prevent body scroll when modal is open
$(document).ready(function() {
    $('<style>body.modal-open { overflow: hidden; }</style>').appendTo('head');
});
</script>