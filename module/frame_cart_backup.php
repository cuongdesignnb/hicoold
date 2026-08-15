<div class="cart-container container page-wrapper page-checkout">

	<div class="woocommerce">

		<div class="woocommerce-notices-wrapper"></div>

		<div class="woocommerce row row-large row-divided">

			<div class="col large-12 pb-0 cart-auto-refresh">

				<div class="cart-wrapper sm-touch-scroll">

					<?php
					// Use SimpleCart instead of session
					require_once("simple_cart.php");
					
					// Check if there's a session ID in localStorage via JavaScript
					// This will be handled by JavaScript after page load
					
					// Debug cookies for cart page
					error_log("Frame_cart.php - All cookies: " . print_r($_COOKIE, true));
					
					$cart = new SimpleCart();
					$cartItems = $cart->getCart();
					
					// Debug cart items
					error_log("Frame_cart.php - Cart items count: " . count($cartItems));
					error_log("Frame_cart.php - Cart items: " . print_r($cartItems, true));
					
					$is_user_si = 0;
					if($_COOKIE['sessuid']){
						$user = $db->where ('user_id',$_COOKIE['sessuid'])->getOne("user");
						
						if($user && $user['user_si'] == 1){
							$is_user_si = 1;
						}
					}


						// print_r($cartItems);

						if(empty($cartItems)){

							echo'<tr>

							<td colspan="6" class="actions clear">

							<div class="continue-shopping pull-left text-left">

							<a class="button-continue-shopping button primary is-outline"  href="">

							&#8592;&nbsp; Chưa có sản phẩm nào trong giở hàng Tiếp tục xem sản phẩm</a>

							<div class="continue-shopping pull-left text-left">

							</div>

							</div>

							</td>

							</tr>';

							

							}else{

						?>

						<table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents" cellspacing="0">

							<thead>

								<tr>

									<!-- <th class="product-name" colspan="3"></th> -->

									<!-- <th class="product-price"></th> -->

									<!-- <th class="product-quantity"></th> -->

									<!-- <th class="product-subtotal"></th> -->

								</tr>

							</thead>

							<tbody>

								<tr>

									<td colspan="6" class="actions clear">

										<div class="continue-shopping pull-left text-left">

											<a class="button-continue-shopping button primary is-outline"  href="">

											&#8592;&nbsp;Tiếp tục xem sản phẩm	</a>

										</div>

										<button type="submit" class="button primary mt-0 pull-left small" name="update_cart" value="Cập nhật giỏ hàng">Cập nhật giỏ hàng</button>

										<input type="hidden" id="woocommerce-cart-nonce" name="woocommerce-cart-nonce" value="f02e8976ba" /><input type="hidden" name="_wp_http_referer" value="/gio-hang/" />						

									</td>

								</tr>

								

								<?php

									$tong = 0;

									$tong_aff = 0;

									foreach ($cartItems as $item){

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

										}else{

										if($item['quantity'] > $products['product_quantity']) $item['quantity'] = $products['product_quantity'];

										$variation['id'] = 0;

										}

										

									?>

									<tr class="woocommerce-cart-form__cart-item cart_item" data-variation_id="<?php echo $variation['id']; ?>" data-product-id="<?php echo $item['product_id']; ?>" data-color="<?php echo $item['color']; ?>" data-size="<?php echo $item['size']; ?>">

										<td class="product-thumbnail">

											<a href="<?php echo $products['product_url'];?>"><img width="500" height="500" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20500%20500%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="<?php echo $products['product_thumb'];?>" class="lazy-load attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="" loading="lazy" srcset="" data-srcset="<?php echo $products['product_thumb'];?> 500w, <?php echo $products['product_thumb'];?> 100w, <?php echo $products['product_thumb'];?> 768w, <?php echo $products['product_thumb'];?> 800w" sizes="(max-width: 500px) 100vw, 500px" /></a>								

										</td>

										<td class="product-name" data-title="Sản phẩm">

											<a href="<?php echo $products['product_url'];?>"><?php echo $products['product_name'];?></a>	

											<dl class="variation">

												<dt class="variation-Ngysdng"><?php echo $item['color']; ?></dt>

											</dd>

											<dd class="variation-ui"><p><?php echo $item['size']; ?></p>

											</dd>

										</dl>

										<div class="show-for-small mobile-product-price">

											<span class="mobile-product-price__qty"><?php echo $item['quantity']; ?> x </span>

											<span class="woocommerce-Price-amount amount"><bdi><?php echo number_format($item['price'],0,",","."); ?>&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>									

										</div>

									</td>

									<td class="product-price-quantity">

										<div class="product-price" data-title="Giá">

											<span class="woocommerce-Price-amount amount"><bdi><?php echo number_format($item['price'],0,",","."); ?>&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>									

										</div>

										<div class="product-quantity" data-title="Số lượng">

											<div class="quantity buttons_added">

												<input type="button" value="-" class="minus button is-form">				<label class="screen-reader-text" for="quantity_6697d06003c25">Usb Dcom Phát Wifi Từ Sim 4G - VEMO MF90 Sử Dụng Đa Năng số lượng</label>

												<input

												type="number"

												id="quantity_6697d06003c25"

												class="quantitysa input-text qty text"

												step="1"

												min="1"

												max=""

												name="cart[d6cf4da5ced8580c991e16fb54faa1b6][qty]"

												value="<?php echo $item['quantity'];?>"

												title="SL"

												size="4"

												placeholder=""

												inputmode="numeric" />

												<input type="button" value="+" class="plus button is-form">	

											</div>

										</div>

									</td>

									<td class="product-remove">

										<a href="javascript:;" type="button" class="delete remove">&times;</a>

									</td>

									<!-- <td class="product-subtotal" data-title="Tạm tính">

									</td> -->

								</tr>

								<?php 

									$tong = $tong + ($item['price'] * $item['quantity']);

									// if($products['product_affiliate']==0){

									// $tong_aff = $tong_aff + ($variation['price_aff'] * $item['quantity']);

									// }else{

									// if($products['product_affiliate_type'] == 1){

									// $tong_aff = $tong_aff + (($item['price'] * $item['quantity']) * $products['product_affiliate']) / 100;

									// }else{

									// $tong_aff = $tong_aff + ($products['product_affiliate'] * $item['quantity']);

									// }

									// }

									

									if($products['product_affiliate_type'] == 1){

										$tong_aff = $tong_aff + (($item['price'] * $item['quantity']) * $products['product_affiliate']) / 100;

										}else{

										$tong_aff = $tong_aff + ($products['product_affiliate'] * $item['quantity']);

									}

								}?>

								

								

								

						</tbody>

						<tfoot>
							<!-- start. danng add !-->
							<?php if(! $is_user_si ){?> 

							<tr>

								<td colspan="4">

									<!-- <div class="cart-collaterals"> -->

									<!-- <div class="cart-sidebar col-inner "> -->

									<form class="checkout_coupon mb-0" method="post">

										<div class="coupon">

											<h3 class="coupon-title"><i class="cartnew-discount"></i> Phiếu ưu đãi</h3><input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="Mã ưu đãi" /> <input type="submit" class="is-form" name="apply_coupon" value="Áp dụng" />

										</div>

									</form>

									<div class="cart-sidebar-content"><?php echo $msc; if(!empty($_COOKIE['affiliate'])) echo $_COOKIE['affiliate'];?></div>	

									<!-- </div> -->

									<?php 

										if(!empty($_SESSION['coupon_gia'])){

											$app_v = 0;

											$data_voucher = $db->where("code", $_SESSION['coupon_code'])->getOne ("voucher");

											// Kiểm tra xem người dùng có trong danh sách áp dụng không

											$allowed_members = json_decode($data_voucher['member']);

											if (!in_array($_COOKIE['sessuid'], $allowed_members)) {

												$app_v = 0;

												}else{

												$app_v = 1;

											}

											if (in_array('*', $allowed_members)) $app_v = 1;

											if($app_v){

												$allowed_products = json_decode($data_voucher['product']);

												foreach ($_SESSION['cart'] as $item) {

													if (in_array($item['product_id'], $allowed_products)) {

														$app_v = 1;

														break;

														}else{

														$app_v = 0;

													}

												}

												if (in_array('*', $allowed_products)) $app_v = 1;

											}

											if($tong < $data_voucher['minmoney'])$app_v = 0;

											// if($app_v){

											if(!empty($_SESSION['coupon_gia'])){

												echo '<div class="popup"><div onmouseover="shonoidungvoucher()" onmouseout="hidePopup()" class="cart-sidebar-content">Đã áp dụng giảm giá : <strong style="color:red">'.$_SESSION['coupon_code'].'</strong></div>

												<span class="popuptext" id="myPopup"><p>'.stripslashes($data_voucher['content']).'</p></spaan></div>';

											}

										}

									?>

									<!-- </div> -->

									<!-- </div> -->

								</td>

							</tr>
						<?php } ?> 
						<!-- End. danng add !-->

							<tr class="cart-subtotal">

								<th colspan="2">Tạm tính</th>

								<td colspan="2"><span class=""><bdi><?php echo number_format($tong,0,",",".");?>&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span></td>

							</tr>

							<?php 

								$_SESSION['tong_aff'] = $tong_aff;

								if(!empty($_SESSION['coupon_gia'])){

								if($app_v){

								$_SESSION['coupon_check'] = 1;

								$tong = $tong - $_SESSION['coupon_gia'];

								?>

								<tr class="cart-subtotal">

								<th colspan="2">Tiết kiệm</th>

								<td colspan="2"><span class=""><bdi><?php echo number_format($_SESSION['coupon_gia'],0,",",".");?>&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span></td>

								</tr>

								<?php 

								}else{

								$_SESSION['coupon_check'] = 0;

								}

								}

								?>

								<tr class="order-total">

								<th>Tổng</th>

								<td colspan="3"><strong><span class=""><bdi><?php echo number_format($tong,0,",",".");?>&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span></strong>

								<br><span style="font-size: 12px;">(Đơn giá chưa bao gồm <span  onmouseover="shophiship()" onmouseout="hidePopups()" style="font-weight: 500!important;border-bottom: 1px dotted;"><?php echo '<div class="popup"><span class="popuptext" id="myPopups"><p>'.stripslashes($cauhinh['cauhinh_vanchuyen']).'</p>';?></div><strong style="color:red">PHÍ GIAO HÀNG</strong>)</span></span></td>

								

								</tr>

								</tfoot>

								</table>

								<?php }?>

								</div>

								</div>

								</div>

								<div class="cart-footer-content after-cart-content relative"></div>

								</div>

								<div class="woocommerce">

								<form class="checkout_coupon woocommerce-form-coupon has-border is-dashed" method="post" style="display:none">

								<p>Nếu bạn có mã giảm giá, vui lòng điền vào phía bên dưới.</p>

								<div class="coupon">

								<div class="flex-row medium-flex-wrap">

								<div class="flex-col flex-grow">

								<input type="text" name="coupon_code" class="input-text" placeholder="Mã ưu đãi" id="coupon_code" value="" />

								</div>

								<div class="flex-col">

								<button type="submit" class="button expand" name="apply_coupon" value="Áp dụng">Áp dụng</button>

								</div>

								</div>

								</div>

								</form>

								<?php if (!isset($_COOKIE['username'])) {?>

								<div class="woocommerce-notices-wrapper"></div>

								<div class="woocommerce-form-login-toggle">

								<div class="woocommerce-info message-wrapper">

								<div class="message-container container text-center">

								Đăng nhập để quản lý đơn hàng!<br><br>

								<a href="account?ac=sign-up" class="bflof">Đăng ký</a>

								<a href="account" class="bflof">Đăng nhập</a>	

								</div>

								</div>

								</div>

								

								

								

								

								

								<div class="woocommerce-notices-wrapper"></div>

								<form name="checkout" method="post" class="checkout woocommerce-checkout " action="" enctype="multipart/form-data" onsubmit="return disableSubmitButton()">

								<div class="row pt-0 ">

								<div class="large-12 col">

								<div class="col-inner ">

								<div class="checkout-sidebar sm-touch-scroll">

								<div id="order_review" class="woocommerce-checkout-review-order">

								<div class="form-row place-order" style=" display:none;   margin-top: 18px;">

								<textarea id="note" name="note" class="form-control" style="height:100px;" placeholder="Ghi chú đơn hàng (nếu có)"></textarea>

								</div>

								<div id="customer_details">

								<div class="clear">

								<div class="woocommerce-billing-fields">

								

								<h3>Đặt hàng nhanh không cần đăng ký</h3>

								

								<div class="woocommerce-billing-fields__field-wrapper">

								<div class="customer-gender">

								<label>

								<input type="radio" name="customer-gender" value="1" checked="">

								<span>Anh</span>

								</label>

								<label>

								<input type="radio" name="customer-gender" value="2">

								<span>Chị</span>

								</label>

								</div>

								<p class="form-row hidden validate-required" id="billing_first_name_field" data-priority=""><label for="billing_first_name" class="screen-reader-text">Giới tính&nbsp;<abbr class="required" title="bắt buộc">*</abbr></label><span class="woocommerce-input-wrapper"><input type="text" class="input-text " name="billing_first_name" id="billing_first_name" placeholder="Giới tính" value="" required></span></p>

								<p class="form-row form-row-wide large-6 validate-required" id="billing_last_name_field" data-priority="1"><label for="billing_last_name" class="screen-reader-text">Họ và tên&nbsp;<abbr class="required" title="bắt buộc">*</abbr></label><span class="woocommerce-input-wrapper"><input type="text" class="input-text " name="billingName" id="billing_last_name" placeholder="Họ và tên" value="" required></span></p>

								<p class="form-row form-row-wide large-6 validate-required" id="billing_phone_field" data-priority="2"><label for="billing_phone" class="screen-reader-text">Số điện thoại&nbsp;<abbr class="required" title="bắt buộc">*</abbr></label><span class="woocommerce-input-wrapper"><input type="text" class="input-text " name="billingPhone" id="billing_phone" placeholder="Số điện thoại" value="" required></span></p>

								<p class="form-row form-row-wide large-12 validate-required" id="billing_last_sname_field" data-priority="1"><label for="billing_last_name" class="screen-reader-text">Email&nbsp;<abbr class="required" title="bắt buộc">*</abbr></label><span class="woocommerce-input-wrapper"><input type="text" class="input-text " name="billingEmail" id="billing_email" placeholder="Email" value="" required></span></p>

								<p class="form-row form-row-wide large-12 validate-required" id="billing_address_1_field" data-priority="15"><label for="billing_address_1" class="screen-reader-text">Địa chỉ nhận hàng&nbsp;<abbr class="required" title="bắt buộc">*</abbr></label><span class="woocommerce-input-wrapper"><input type="text" class="input-text " name="billingAddress" id="billing_address_1" placeholder="Địa chỉ nhận hàng" value="" required></span></p>	</div>

								

								</div>

								</div>

								

								<div class="clear">

								<div class="woocommerce-shipping-fields">

								</div>

								<div class="woocommerce-additional-fields">

								

								

								

								<!-- <h3></h3> -->

								

								

								<div class="woocommerce-additional-fields__field-wrapper">

								<p class="form-row form-row-wide large-12" id="order_comments_field" data-priority="11"><label for="order_comments" class="screen-reader-text">Yêu cầu khác (không bắt buộc)&nbsp;<span class="optional">(tuỳ chọn)</span></label><span class="woocommerce-input-wrapper"><input type="text" class="input-text " name="note" id="order_comments" placeholder="Yêu cầu khác (không bắt buộc)" value=""></span></p>					</div>

								

								

								</div>

								</div>

								</div>

								<div class="form-row place-order"><input type="hidden" name="tongtiendonhang" value="<?php echo $tong;?>" />

								<button type="submit" class="button alt" name="woocommerce_checkout_place_order" id="place_order" value="Đặt hàng" data-value="Đặt hàng">Đặt hàng nhanh</button>

								</div>

								</div>

								</div>

								</div>

								</div>

								</div>

								</form>

								

								

								<style>

								.bflof{

								background-color: #288ad6;

								color: #fff;

								margin-right: 0;

								text-shadow: none;

								border-radius: 60px;

								padding: 6px 15px;

								}

								</style>

								<?php }else{

								if(!empty($_SESSION['cart'])){

								?>

								

								<div class="woocommerce-notices-wrapper"></div>

								<form name="checkout" method="post" class="checkout woocommerce-checkout " action="" enctype="multipart/form-data" onsubmit="return disableSubmitButton()">

								<div class="row pt-0 ">

								<div class="large-12 col">

								<div class="col-inner ">

								<div class="checkout-sidebar sm-touch-scroll">

								<div id="order_review" class="woocommerce-checkout-review-order">

								<div class="form-row place-order" style="display:none; margin-top: 18px;">

								<textarea id="note" name="note" class="form-control" style="height:100px;" placeholder="Ghi chú đơn hàng (nếu có)"></textarea>

								</div>

								<div id="customer_details">

								<div class="clear">

								<div class="woocommerce-billing-fields">

								

								<h3>Thông tin thanh toán</h3>

								

								

								

								<div class="woocommerce-billing-fields__field-wrapper">

								<div class="customer-gender">

								<label>

								<input type="radio" name="customer-gender" value="1" checked="">

								<span>Anh</span>

								</label>

								<label>

								<input type="radio" name="customer-gender" value="2">

								<span>Chị</span>

								</label>

								</div>

								<?php 

								$user = $db->where ('user_id',$_COOKIE['sessuid'])->getOne("user");?>

								<p class="form-row hidden validate-required" id="billing_first_name_field" data-priority=""><label for="billing_first_name" class="screen-reader-text">Giới tính&nbsp;<abbr class="required" title="bắt buộc">*</abbr></label><span class="woocommerce-input-wrapper"><input type="text" class="input-text " name="billing_first_name" id="billing_first_name" placeholder="Giới tính" value=""></span></p>

								<p class="form-row form-row-wide large-6 validate-required" id="billing_last_name_field" data-priority="1"><label for="billing_last_name" class="screen-reader-text">Họ và tên&nbsp;<abbr class="required" title="bắt buộc">*</abbr></label><span class="woocommerce-input-wrapper"><input type="text" class="input-text " name="billingName" id="billing_last_name" placeholder="Họ và tên" value="<?php echo $user['user_hoten'];?>" required></span></p>

								<p class="form-row form-row-wide large-6 validate-required" id="billing_phone_field" data-priority="2"><label for="billing_phone" class="screen-reader-text">Số điện thoại&nbsp;<abbr class="required" title="bắt buộc">*</abbr></label><span class="woocommerce-input-wrapper"><input type="text" class="input-text " name="billingPhone" id="billing_phone" placeholder="Số điện thoại" value="<?php echo $user['user_didong'];?>" required></span></p>

								<p class="form-row form-row-wide large-12 validate-required" id="billing_address_1_field" data-priority="15"><label for="billing_address_1" class="screen-reader-text">Địa chỉ nhận hàng&nbsp;<abbr class="required" title="bắt buộc">*</abbr></label><span class="woocommerce-input-wrapper"><input type="text" class="input-text " name="billingAddress" id="billing_address_1" placeholder="Địa chỉ nhận hàng" value="<?php echo $user['user_diachi'];?>" required></span></p>	</div>

								

								</div>

								

								</div>

								

								<div class="clear">

								<div class="woocommerce-shipping-fields">

								</div>

								<div class="woocommerce-additional-fields">

								

								

								

								<!-- <h3></h3> -->

								

								

								<div class="woocommerce-additional-fields__field-wrapper">

								<p class="form-row form-row-wide large-12" id="order_comments_field" data-priority="11"><label for="order_comments" class="screen-reader-text">Yêu cầu khác (không bắt buộc)&nbsp;<span class="optional">(tuỳ chọn)</span></label><span class="woocommerce-input-wrapper"><input type="text" class="input-text " name="note" id="order_comments" placeholder="Yêu cầu khác (không bắt buộc)" value=""></span></p>					</div>

								

								

								</div>

								</div>

								</div>

								<div class="form-row place-order"><input type="hidden" name="tongtiendonhang" value="<?php echo $tong;?>" />

								<button type="submit" class="button alt" name="woocommerce_checkout_place_order" id="place_order" value="Đặt hàng" data-value="Đặt hàng">Đặt hàng</button>

								</div>

								</div>

								</div>

								</div>

								</div>

								</div>

								</form>

								<?php }

								}?>

								</div>

								</div>

								

								<script>

								$(document).ready(function() {
								// Initialize cart session from global variable or localStorage
								window.cartSession = window.cartSession || localStorage.getItem('cart_session_id') || null;
								
								if (window.cartSession) {
									console.log('Found cart session:', window.cartSession);
									// Reload page with proper session data
									loadCartWithSession();
								} else {
									console.log('No cart session found');
								}
								
								function loadCartWithSession() {
									// Make AJAX call to get cart data with session
									$.ajax({
										url: '/ajax/cart.php',
										method: 'POST',
										headers: {'X-Cart-Session': window.cartSession},
										data: {action: 'check'},
										success: function(response) {
											console.log('Cart check result:', response);
											if (response.message > 0) {
												// Reload page to show cart items
												location.reload();
											}
										}
									});
								}

								$('.quantitysa').on('change', function() {

								var row = $(this).closest('tr');

								var product_id = row.data('product-id');

								var variation_id = row.data('variation_id');

								var color = row.data('color');

								var size = row.data('size');

								var quantity = $(this).val();

								

								$.ajax({

								url: 'ajax/cart.php',

								method: 'POST',

								headers: window.cartSession ? {'X-Cart-Session': window.cartSession} : {},

								data: {

								action: 'update',

								product_id: product_id,

								variation_id: variation_id,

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

								location.reload();

								} else {

								alert('Cập nhật số lượng thất bại');

								}

								}

								});

								});

								

								

								$('.delete').on('click', function() {

								var row = $(this).closest('tr');

								var product_id = row.data('product-id');

								var variation_id = row.data('variation_id');

								var color = row.data('color');

								var size = row.data('size');

								

								$.ajax({

								url: 'ajax/cart.php',

								method: 'POST',

								headers: window.cartSession ? {'X-Cart-Session': window.cartSession} : {},

								data: {

								action: 'delete',

								product_id: product_id,

								variation_id: variation_id,

								color: color,

								size: size

								},

								success: function(response) {

								var result = JSON.parse(response);

								if (result.success) {

								row.remove();location.reload();

								} else {

								alert('Xóa sản phẩm thất bại');

								}

								}

								});

								});

								});

								</script>	

								<script>

								function disableSubmitButton() {

								// Lấy phần tử button submit

								var submitButton = document.getElementById("place_order");

								

								// Kiểm tra tính hợp lệ của form

								var form = document.forms['checkout'];

								if (form.checkValidity()) {

								// Nếu form hợp lệ, tiếp tục submit và vô hiệu hóa nút submit

								submitButton.disabled = true; // Disable nút submit

								submitButton.innerHTML = "Vui lòng chờ"; // Thay đổi text thành "Vui lòng chờ"

								return true; // Tiếp tục quá trình submit form

								} else {

								// Nếu form không hợp lệ, giữ nguyên và không vô hiệu hóa

								return false; // Ngăn form submit nếu không hợp lệ

								}

								}

								function shophiship() {

								var popup = document.getElementById("myPopups");

								popup.classList.add("show");

								}

								

								function hidePopups() {

								var popup = document.getElementById("myPopups");

								popup.classList.remove("show");

								}

								function shonoidungvoucher() {

								var popup = document.getElementById("myPopup");

								popup.classList.add("show");

								}

								

								function hidePopup() {

								var popup = document.getElementById("myPopup");

								popup.classList.remove("show");

								}

								</script>

								<style>

								/* Popup container - can be anything you want */

								.popup {

								position: relative;

								display: inline-block;

								cursor: pointer;

								-webkit-user-select: none;

								-moz-user-select: none;

								-ms-user-select: none;

								user-select: none;

								}

								.cart-sidebar-content{cursor: pointer;

								border-bottom: 1px dotted;}

								/* The actual popup */

								.popup .popuptext {

								visibility: hidden;

								width: 408px;

								background-color: #555;

								color: #fff;

								text-align: justify;

								border-radius: 6px;

								padding: 8px;

								position: absolute;

								z-index: 1;

								bottom: 125%;

								left: -200px;

								margin-left: -84px;

								}

								@media (max-width: 849px) {

								.popup .popuptext {

								width: 326px;

								left: -114px;

								margin-left: -135px;

								}

								}

								/* Popup arrow */

								.popup .popuptext::after {

								content: "";

								position: absolute;

								top: 100%;

								left: 50%;

								margin-left: -5px;

								border-width: 5px;

								border-style: solid;

								border-color: #555 transparent transparent transparent;

								}

								

								/* Toggle this class - hide and show the popup */

								.popup .show {

								visibility: visible;

								-webkit-animation: fadeIn 1s;

								animation: fadeIn 1s;

								}

								

								/* Add animation (fade in the popup) */

								@-webkit-keyframes fadeIn {

								from {opacity: 0;} 

								to {opacity: 1;}

								}

								

								@keyframes fadeIn {

								from {opacity: 0;}

								to {opacity:1 ;}

								}

								</style>									