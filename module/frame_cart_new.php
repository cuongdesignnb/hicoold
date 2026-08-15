<div class="modern-cart-container">
    <!-- Header -->
    <div class="cart-header">
        <h1 class="cart-title">
            <i class="fas fa-shopping-cart"></i>
            Giỏ hàng của bạn
        </h1>
        <p class="cart-subtitle">Xem lại và cập nhật các sản phẩm trong giỏ hàng</p>
    </div>

    <?php
    // Use SimpleCart instead of session
    require_once("simple_cart.php");
    
    // Check if there's a session ID in URL parameter
    if (isset($_GET['cart_session'])) {
        $_SERVER['HTTP_X_CART_SESSION'] = $_GET['cart_session'];
    }
    
    $cart = new SimpleCart();
    $cartItems = $cart->getCart();
    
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
                            <input type="number" class="qty-input quantitysa" value="<?php echo $item['quantity'];?>" min="1" max="<?php echo $get_image_qr; ?>">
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
                    
                    <div class="cart-actions">
                        <a href="/" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i>
                            Tiếp tục mua sắm
                        </a>
                        <a href="/?frame=thanh_toan" class="btn btn-primary">
                            Thanh toán
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<style>
.modern-cart-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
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
    grid-template-columns: 1fr 350px;
    gap: 40px;
    align-items: start;
}

@media (max-width: 768px) {
    .cart-content {
        grid-template-columns: 1fr;
        gap: 30px;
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
    border: 2px solid #ecf0f1;
    border-radius: 8px;
    overflow: hidden;
    background: white;
}

.qty-btn {
    background: #f8f9fa;
    border: none;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #2c3e50;
}

.qty-btn:hover {
    background: #3498db;
    color: white;
}

.qty-input {
    border: none;
    width: 50px;
    text-align: center;
    font-weight: 600;
    font-size: 1rem;
    padding: 8px 0;
    background: white;
}

.qty-input:focus {
    outline: none;
    background: #f8f9fa;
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
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    position: sticky;
    top: 20px;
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
    gap: 8px;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    cursor: pointer;
}

.btn-primary {
    background: #3498db;
    color: white;
}

.btn-primary:hover {
    background: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
}

.btn-outline {
    background: transparent;
    color: #3498db;
    border-color: #3498db;
}

.btn-outline:hover {
    background: #3498db;
    color: white;
}

.cart-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-top: 25px;
}

@media (max-width: 768px) {
    .cart-actions {
        grid-template-columns: 1fr;
    }
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .item-quantity,
    .item-total,
    .item-remove {
        grid-column: 1 / -1;
        margin-top: 15px;
    }
    
    .item-quantity {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .item-quantity label {
        margin-bottom: 0;
        min-width: 70px;
    }
    
    .item-total {
        text-align: left;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .item-remove {
        text-align: center;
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
</style>

<script>
$(document).ready(function() {
    // Initialize cart session from global variable or localStorage
    window.cartSession = window.cartSession || localStorage.getItem('cart_session_id') || null;
    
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
                if (response.success) {
                    updateCartTotals();
                } else {
                    alert('Cập nhật số lượng thất bại');
                }
            },
            error: function() {
                $item.removeClass('updating');
                alert('Có lỗi xảy ra');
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
            data: {
                action: 'delete',
                product_id: product_id,
                variation_id: variation_id,
                color: color,
                size: size
            },
            success: function(response) {
                if (response.success) {
                    $item.fadeOut(300, function() {
                        $(this).remove();
                        if ($('.cart-item').length === 0) {
                            location.reload();
                        } else {
                            updateCartTotals();
                        }
                    });
                } else {
                    $item.removeClass('updating');
                    alert('Xóa sản phẩm thất bại');
                }
            },
            error: function() {
                $item.removeClass('updating');
                alert('Có lỗi xảy ra');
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
</script>