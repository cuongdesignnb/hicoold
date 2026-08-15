<div class="single-product">
	<div class="single-product page-title shop-page-title product-page-title">
		
		<div class="page-title-inner flex-row medium-flex-wrap container">
			
			<div class="flex-col flex-grow medium-text-center">
				
				<div class="is-medium">
					
					<nav class="woocommerce-breadcrumb breadcrumbs ">
						
						<a href="/">Trang chủ /</a> <a href="<?php echo $noidung_sanpham['cat_url'];?>"><?php echo $noidung_sanpham['cat_name'];?> /</a> <a href="<?php echo full_path();?>"><?php echo $noidung_sanpham['product_name'];?></a>
						
					</nav>
					
				</div>
				
				<div class="product-title">
					
					<h1 class="product_title entry-title"><?php echo $noidung_sanpham['product_name'];?></h1>
					
					<?php if(1==2){?>
						
						<div class="like-share-box">
							
							<div id="fb-root"></div>
							
							<script async defer crossorigin="anonymous" src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v9.0&appId=651356532450979&autoLogAppEvents=1" nonce="RTC1KPBx"></script>
							
							<div class="fb-like" data-href="<?php echo $noidung_sanpham['product_url'];?>" data-width="" data-layout="button_count" data-action="like" data-size="small" data-share="true"></div>
							
						</div>
						
					<?php }?>
					
				</div>
				
			</div>
			
			<div class="flex-col medium-text-center">
				
			</div>
			
		</div>
		
	</div>
	<style>
		.secondary, .checkout-button, .button.checkout, .button.alt {
		background-color: #ff4200;
		}
		.button, button, input[type=submit], input[type=reset], input[type=button]{
		font-size: 14px;
		}
	</style>
	<?php
		
		
		// danng add
		
		$user = $db->where ('user_id',$_COOKIE['sessuid'])->getOne("user");
		$is_user_si = 0;
		if($user && $user['user_si'] == 1){
			$is_user_si = 1;
		}
		
		
		
		// if($noidung_sanpham['product_giaban'] > 0){
		
		// if($noidung_sanpham['product_discount'] > 0){
		
		// $noidung_sanpham['product_giaban'] = $noidung_sanpham['product_discount'];
		
		// }else{
		
		// }
		
		// $noidung_sanpham['product_giaban'] = $noidung_sanpham['product_giaban'];
		
		// }else{
		
		// $noidung_sanpham['product_giaban'] = '<div class="price">Liên Hệ</div>';
		
		// }
		
		
		
	?>
	
	<?php if(1==2){?>
		
		<div id="fixedPrice">
			
			<div class="sfgd">Giá chỉ còn: <span  style="color: #ffeb00" id="productPrice"></span></div>
			
			<img src="uploads/sale.gif" style="width: 200px;" alt="" class="attachment-woocommerce_thumbnail" />
			
		</div>
		
		<style>#fixedPrice{display:none;    background: transparent;
			
			border: 0;
			
			box-shadow: none;}
			
			.sfgd{background: #e40000;
			
			padding: 10px;
			
			color: white;}
			
		</style>
		
	<?php }?>
	
	<style>
		
		.fhdfssa{width: 100%;}
		
		.cdsfdgdf{width: 50%;
		
		float: left;padding: 0 4px;}
		
		@media screen and (max-width: 640px) {
		
		.fhdfssa{display: flow-root;}
		
		.cdsfdgdf{}
		
		.single-product .product-title h1 {
		
		font-size: 13px;
		
		}
		
		.page-title-inner {
		
		padding-top: 0;
		
		}
		
		}
		
		
		
		.price, .single-product div.product span.price,span.amount {
		
		line-height: 1;
		
		font-size: 15px;
		
		font-weight: 700;
		
		color: #f60;    margin-bottom: 0;
		
		}
		
		.pickup .row .col-x1{width: 75%;}
		
		.pickup .row .col-x2{}
		
		.pickup .row .col-x3{width: 25%;}
		
		.pickup .row > div{padding: 10px 0;}
		
		.pickup .title{}
		
		.sticky {display:none;}
		
		.pickup {
		
		line-height: 14px;
		
		margin: 0;
		
		display:none;
		
		font-size: 12px;
		
		position: fixed;
		
		z-index: 99;
		
		top: 0;
		
		width: 100%;
		
		margin: 0;
		
		left: 0;
		
		border-radius: 0;
		
		background: #fff;
		
		color: #333;
		
		padding: 0 10px;
		
		box-shadow: 1px 0 1px 2px rgba(0, 0, 0, .1);
		
		}
		
		@media screen and (max-width: 640px) {
		
		.pickup {
		
		transition: .3s; 
		
		}
		
		.single-product .product-title h1 {line-height: 20px;}
		
		.product-main > .row,.page-title-inner{display:block}
		
		.product-main .row > div{
		
		width:100%;
		
		}
		
		.sticky {
		
		display: inline;
		
		transition: .3s; 
		
		}
		
		}
		
	</style>
	
	<script>
		
		document.addEventListener("DOMContentLoaded", function() {
			
			// Lấy giá sản phẩm từ trang web WooCommerce của bạn
			
			var productPriceElement = document.querySelector('.woocommerce-Price-amount.amount'); // Thay thế bằng id thực tế của phần tử chứa giá sản phẩm
			
			
			
			// Kiểm tra xem phần tử giá sản phẩm có tồn tại không
			
			if (productPriceElement) {
				
				// Lắng nghe sự kiện lướt trang
				
				window.addEventListener("scroll", function() {
					
					var fixedPrice = document.getElementById("fixedPrice");
					
					var productPrice = document.getElementById("productPrice");
					
					
					
					// Lấy vị trí của phần tử giá sản phẩm
					
					var rect = productPriceElement.getBoundingClientRect();
					
					
					
					// Kiểm tra xem phần tử giá sản phẩm có nằm trong tầm nhìn không
					
					if (rect.top <= 0) {
						if(fixedPrice){
						fixedPrice.style.display = "block";
						
						productPrice.textContent = productPriceElement.textContent;}
						
						} else {
						if(fixedPrice){
						fixedPrice.style.display = "none";
						}
					}
					
				});
				
			}
			
		});
		
		function addStickyClass() {
			
			const pickupElement = document.querySelector('.pickup');
			if(pickupElement)
			if (window.scrollY > 200) {
				
				pickupElement.classList.add('sticky');
				
				} else {
				
				pickupElement.classList.remove('sticky');
				
			}
			
		}
		
		
		
		// Event listener for scroll event
		
		window.addEventListener('scroll', addStickyClass);
		
	</script>
	
	<div class="shop-container" style="background: white;">
		
		<script type="text/javascript">
			
			$(document).ready(function(){$(".menu-filter").append('<a href="javascript:;" class="xem-them col" onclick="$(this).hide();$(this).parent().find(\'.product-category:nth-child(1n+8)\').addClass(\'show\');">Xem thêm</a>'),$('.menu-filter > .col > .col-inner a[href="'+window.location.href.split("?")[0]+'"]').parents(".product-category").addClass("active"),$('.menu-filter-mobile > .col > .col-inner a[href="'+window.location.href.split("?")[0]+'"]').parents(".product-category").addClass("active");var e=$(".menu-filter > .col > .col-inner a");for(let t=0;t<e.length;t++)window.location.href.split("?")[0]==e.eq(t).attr("href")&&($(".menu-filter").find(".product-category:nth-child(1n+8)").addClass("show"),$(".menu-filter a.xem-them").remove());var t="",a='24',o=0,n="",r=new Array,s=0,c='menu_order';function d(){var e=$("div.products.row").find(".featured");for(i=0;i<e.length;i++)e.eq(i).removeClass("featured")}async function m(e=!0,m=!0){try{o=0;var p=new Array,f=$("a.filter-item.chosen"),u="",v="";for(i=0;i<f.length;i++)u+="_"+f.eq(i).data("value"),v+='<li><a class="btn-filtering" href="#" data-remove="'+f.eq(i).data("value")+'">'+f.eq(i).children(".item-text").text()+"</a></li>";for($(".filtering").html(v),$(".filtering").find("li").length>0?$(".filtering").parents(".widget_custom_html").show():$(".filtering").parents(".widget_custom_html").hide(),k=0;k<r.length;k++)p.push(r[k].id_result);if(p.includes(u)){for(l=0;l<r.length;l++)if(r[l].id_result==u){n=r[l].html,s=r[l].count-a,$("div.products.row").html(n),d(),$("a.viewresult").html("Xem "+r[l].count+" sản phẩm"),r[l].count>a?($("a.load-more-btn").html("Xem thêm "+s+" sản phẩm"),$("a.load-more-btn").css("display","block")):$("a.load-more-btn").css("display","none");break}}else{var g=$("a.filter-item.chosen").parents(".woocommerce-widget-layered-nav-list"),b=[];for(j=0;j<g.length;j++){var y=g.eq(j).find("a.filter-item.chosen"),w=[];for(h=0;h<y.length;h++)w.push(y.eq(h).data("value"));var _=w.join(",");b.push(g.eq(j).data("tax")+"="+_)}var x=b.join("&");$.ajax({type:"post",data:{action:"load_filtered_product",filter_str:x,cat_id:t,id_result:u,orderby:c,pro_per_page:a,offset:o},dataType:"json",url:"ajax/",beforeSend:function(){m&&($("body").append('<div class="icon-loading"><span class="cswrap"><span class="csdot"></span><span class="csdot"></span><span class="csdot"></span></span></div>'),$("html").addClass("noscroll"))}}).done(function(t){$("body").find(".icon-loading").remove(),$("html").removeClass("noscroll"),r.push(t),n=t.html,s=t.count-a,1==e&&($("div.products.row").html(n),d()),$("a.viewresult").html("Xem "+t.count+" sản phẩm"),t.count>a?($("a.load-more-btn").html("Xem thêm "+s+" sản phẩm"),$("a.load-more-btn").css("display","block")):$("a.load-more-btn").css("display","none"),$("a.viewresult").css("display","block")}).fail(function(e,t,a){console.log(t+": "+a)})}}catch(e){console.log(e)}}m(!1,!1),$("ul.filtering").on("click","a.btn-filtering",function(){var e=$(this).data("remove");return $('a.filter-item[data-value="'+e+'"]').removeClass("chosen"),m(),$(this).remove(),!1}),$("a.filter-item").on("click",function(){return $(this).toggleClass("chosen"),m(),!1}),$(".filter-box-promotion a.filter-item").on("click",function(){return $(this).toggleClass("chosen"),m(),!1}),$(".filter-box-feature a.filter-item").on("click",function(){return $(this).toggleClass("chosen"),m(!1),!1}),$("a.viewresult").on("click",function(){$("div.products.row").html(n),d(),$(".filter-box-feature").css("display","none"),$(".filter-box-feature").parents(".filter-box-feature-div").removeClass("expand-flex")}),$(".load-more-btn").on("click",function(){var e=$("a.filter-item.chosen").parents(".woocommerce-widget-layered-nav-list"),l=[];for(j=0;j<e.length;j++){var r=e.eq(j).find("a.filter-item.chosen"),i=[];for(h=0;h<r.length;h++)i.push(r.eq(h).data("value"));var m=i.join(",");l.push(e.eq(j).data("tax")+"="+m)}var p=l.join("&");return o+=a,$.ajax({type:"post",data:{action:"load_filtered_product",filter_str:p,cat_id:t,orderby:c,pro_per_page:a,offset:o},dataType:"json",url:"ajax/",beforeSend:function(){$("body").append('<div class="icon-loading"><span class="cswrap"><span class="csdot"></span><span class="csdot"></span><span class="csdot"></span></span></div>'),$("html").addClass("noscroll")}}).done(function(e){$("body").find(".icon-loading").remove(),$("html").removeClass("noscroll"),console.log(e),n=e.html,s=e.count-(o+a),$("div.products.row").append(n),d(),s>a?($("a.load-more-btn").html("Xem thêm "+s+" sản phẩm"),$("a.load-more-btn").css("display","block")):$("a.load-more-btn").css("display","none")}).fail(function(e,t,a){console.log(t+": "+a)}),!1})});
			
		</script>
		
		<div class="container">
			
			<div class="woocommerce-notices-wrapper"></div>
			
		</div>
		
		<div id="product-3280" class="product type-product post-3280 status-publish first instock product_cat-esim product_tag-esim-quoc-te has-post-thumbnail shipping-taxable purchasable product-type-variable has-default-attributes vi-sctv-product">
			
			<div class="product-container">
				
				<div class="product-main">
					
					<div class="row content-row mb-0">
						
						<div class="product-gallery large-5 col">
							
							<div class="product-images relative mb-half has-hover woocommerce-product-gallery woocommerce-product-gallery--with-images woocommerce-product-gallery--columns-4 images" data-columns="4">
								
								<div class="badge-container is-larger absolute left top z-1">
									
								</div>
								
								<div class="image-tools absolute top show-on-hover right z-3">
									
								</div>
								
								<figure class="woocommerce-product-gallery__wrapper product-gallery-slider slider slider-nav-small mb-half has-image-zoom"
								
								data-flickity-options='{
								
								"cellAlign": "center",
								
								"wrapAround": true,
								
								"autoPlay": false,
								
								"prevNextButtons":true,
								
								"adaptiveHeight": true,
								
								"imagesLoaded": true,
								
								"lazyLoad": 1,
								
								"dragThreshold" : 15,
								
								"pageDots": false,
								
								"rightToLeft": false       }'>
									
									<?php
										
										$imgpro = Array ("images_groups", "images_link");
										
										$db->where ("images_groups", $noidung_sanpham['product_group']);
										
										$imgp = $db->get ("images", null, $imgpro);
										
										$_list_thumb='';
										
										$_list_thumbs='';
										
										if ($db->count > 0)
										
										foreach ($imgp as $imgp) {
											
											$_list_thumb.='<div data-thumb="'.$imgp['images_link'].'" data-thumb-alt="" class="woocommerce-product-gallery__image slide first"><a  data-fancybox="gallery" href="'.$imgp['images_link'].'"><img width="500" height="500" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20700%20700%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" class="lazy-load wp-post-image skip-lazy" alt="" loading="lazy" title="'.$imgp['images_link'].'" data-caption="" data-src="'.$imgp['images_link'].'" data-large_image="'.$imgp['images_link'].'" data-large_image_width="700" data-large_image_height="700" srcset="" data-srcset="'.$imgp['images_link'].' 500w,'.$imgp['images_link'].' 100w, '.$imgp['images_link'].' 700w" sizes="(max-width: 500px) 100vw, 500px" /></a></div>';
											
											$_list_thumbs.='<div class="col"><a><img src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20500%20500%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$imgp['images_link'].'" alt="" width="500" height="500"  class="lazy-load attachment-woocommerce_thumbnail" /></a></div>';
											
										}
										
										echo $_list_thumb;
										
									?>
									
								</figure>
								
								<div class="image-tools absolute bottom left z-3">
									
									<a href="#product-zoom" class="zoom-button button is-outline circle icon tooltip hide-for-small" title="Zoom">
										
									<i class="icon-expand" ></i>    </a>
									
								</div>
								
							</div>
							
							<div class="product-thumbnails thumbnails slider-no-arrows slider row row-small row-slider slider-nav-small small-columns-4"
							
							data-flickity-options='{
							
							"cellAlign": "left",
							
							"wrapAround": false,
							
							"autoPlay": false,
							
							"prevNextButtons": true,
							
							"asNavFor": ".product-gallery-slider",
							
							"percentPosition": true,
							
							"imagesLoaded": true,
							
							"pageDots": false,
							
							"rightToLeft": false,
							
							"contain": true
							
							}'>
								
								<?php echo $_list_thumbs;?>
								
							</div>
							
						</div>
						
						<div class="product-info summary large-4 col entry-summary product-summary">
							
							<?php 
								
								if($noidung_sanpham['product_goiy'] != ''){
									
									if(count(json_decode($noidung_sanpham['product_goiy']))){?>
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									<div>Bạn đang xem phiên bản: <strong><?php echo $noidung_sanpham['product_donvi'];?></strong></div>
									
									<div class="slider-wrapper relative slider-phien-ban-khac" id="slider-739798966" >
										
										<div class="slider slider-nav-simple slider-nav-normal slider-nav-dark slider-nav-outside slider-style-normal slider-show-nav"
										
										data-flickity-options='{
										
										"cellAlign": "center",
										
										"imagesLoaded": true,
										
										"lazyLoad": 1,
										
										"freeScroll": false,
										
										"wrapAround": false,
										
										"autoPlay": false,
										
										"pauseAutoPlayOnHover" : false,
										
										"prevNextButtons": true,
										
										"contain" : true,
										
										"adaptiveHeight" : true,
										
										"dragThreshold" : 10,
										
										"percentPosition": true,
										
										"pageDots": false,
										
										"rightToLeft": false,
										
										"draggable": true,
										
										"selectedAttraction": 0.1,
										
										"parallax" : 0,
										
										"friction": 0.6        }'
										
										>
											
											<?php
												
												$lis_goiy = $db->where('product_id', json_decode($noidung_sanpham['product_goiy']), 'IN')->get('products');
												
												if($db->count > 0){
													
													foreach($lis_goiy as $dgi){
														
														if($dgi['product_giaban']!=0){
															
															if($dgi['product_discount']!=0){
																
																$discount=0;
																
																$dsfdsfg=number_format($dgi['product_discount'],0,",",".").' &#8363;';
																
																}else{
																
																$dsfdsfg=number_format($dgi['product_giaban'],0,",",".").' &#8363;';
																
															}
															
															}else{
															
															$dsfdsfg='Liên hệ';
															
														}
														
														if($dgi['product_id'] == $noidung_sanpham['product_id']){$fdgjs=' active';}else{$fdgjs='';}
														
														echo '
														
														<div  class="phien-ban-khac'.$fdgjs.' cot-3">
														
														<a href="'.$dgi['product_url'].'">
														
														<h4>'.$dgi['product_donvi'].'</h4>
														
														<span><span class="woocommerce-Price-amount amount"><bdi>'.$dsfdsfg.'&nbsp;<span class="woocommerce-Price-currencySymbol"></span></bdi></span></span>
														
														</a>
														
														</div>';
														
													}
													
												}
												
											?>
											
										</div>
										
										<div class="loading-spin dark large centered"></div>
										
										<style>
											
											#slider-739798966 .flickity-slider > * { max-width: 100% !important; }
											
										</style>
										
									</div>
									
									<?php }
									
								}?>
								
								<div class="price-wrapper">
									
									<p class="price product-page-price ">
										
										<span class="vi-sctv-price line557">
											
											
											
											<?php 
												
												
												// echo '<pre>';
												// var_dump($user);
												// echo '</pre>';$row['product_discount']
												
												
												$giathap = $giacao = 0;
												
												$bienthe = $db->where('product_id',$noidung_sanpham['product_id'])->where('status',1)->orderBy('price','asc')->get('product_variations');
												
												
												
												if($db->count > 0){
													
													$i=1;
													
													foreach($bienthe as $r_gia){
											
														if($i == 1){ 
															$giathap = $r_gia['price']; 
															if($is_user_si && $r_gia['price_si']>0) { // danng add
																$giathap = $r_gia['price_si'];
															}
															
														}
														
														$giacao = $r_gia['price'];
														if($is_user_si && $r_gia['price_si']>0) { // danng add
															$giacao = $r_gia['price_si'];
														}
														
														$i++;
														
													}
													
													$gia_thap=number_format($giathap,0,",",".").'&nbsp;&#8363; ';
													
													$gia_cao='&ndash; '.number_format($giacao,0,",",".").'&nbsp;&#8363; ';
													
													$giashow = $gia_thap.$gia_cao;
													
													echo '<span class="woocommerce-Price-amount amount"><bdi>'.$giashow.'</bdi></span>';
													
													$checksoluong = 0;
													
													}else{
													
													$checksoluong = $noidung_sanpham['product_quantity'];
													
													if($noidung_sanpham['product_giaban']!=0){
														
														if($noidung_sanpham['product_discount']!=0){
															
															$discount=0;
															
															if ($noidung_sanpham['product_giaban'] > $noidung_sanpham['product_discount']) {
																
																$discount = ceil(100 - $noidung_sanpham['product_discount'] * 100 / $noidung_sanpham['product_giaban']);
																
															}
															
															echo '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($noidung_sanpham['product_discount'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>
															
															<del><span class="woocommerce-Price-amount amount"><bdi>'.number_format((int)$noidung_sanpham['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span></del>';
															
															}else{
															
															echo '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($noidung_sanpham['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>';
															
														}
														
														
														
														}else{
														
														echo '<span class="woocommerce-Price-amount amount"><bdi>Liên hệ</bdi></span>';
														
													}
													
												}
											?>
											
											
											
										</span></span>
										
								</p>
								
						</div>
						
						<?php if($noidung_sanpham['product_hot'] == 1 || $noidung_sanpham['product_hotthang'] == 1){echo '<span class="label discount">FLASHSALE</span>';}?>
						
						<?php if(strip_tags(stripslashes($noidung_sanpham['product_desc'])) != ''){echo '<div class="product-short-description">'.@stripslashes($noidung_sanpham['product_desc']).'</div>';}?>
						
						<?php if(strip_tags(stripslashes($noidung_sanpham['product_quatang'])) != ''){echo '<div class="product-short-description" style="background: rgb(234 86 38 / 14%);">'.@stripslashes($noidung_sanpham['product_quatang']).'</div>';}?>
						
						<form class="variations_form cart" action="" method="post" enctype='multipart/form-data'>
							
							<style>			
								
								.size-selection,.color-selection {
								
								display: flex;
								
								align-items: center;
								
								}
								
								
								
								.size-selection label, .color-selection label {
								
								margin-right: 20px;
								
								}
								
								
								
								.size-options,.color-options {
								
								}
								
								
								
								.size-option,.color-option {
								
								width: max-content;
								
								height: 40px;
								
								border: 1px solid #ddd;
								
								border-radius: 5px;
								
								display: flex;
								
								align-items: center;
								
								justify-content: center;
								
								cursor: pointer;
								
								position: relative;padding: 0 5px;
								
								color: black;    background: #fff6e6;    margin-bottom: 8px;float: left;
								
								margin-right: 5px;
								
								}
								
								
								
								.size-option.active, .color-option.active {
								
								border-color: red;
								
								color: red;
								
								}
								
								
								
								.size-option .checkmark,.color-option .checkmark {
								
								position: absolute;
								
								bottom: 0px;
								
								right: 0;
								
								width: 10px;
								
								height: 10px;
								
								background-color: red;
								
								clip-path: polygon(100% 0, 100% 100%, 0 100%);
								
								}
								
								.size-option.active .checkmark, .color-option.active .checkmark {
								
								display: block;
								
								}
								
								.size-option:not(.active) .checkmark,.color-option:not(.active) .checkmark {
								
								display: none;
								
								}
								
							</style>		
							
							<?php 
								$variations = [];
								
								$bienthe = $db->where('status',1)->where('product_id',$noidung_sanpham['product_id'])->get('product_variations');
								
								foreach($bienthe as $rowx){
									$get_image_qr = $db->where('donhang_code','0')->where('unique_id',$rowx['unique_id'])->getValue("product_variation_images", "count(*)");
									$rowx['tqr'] = $get_image_qr;
									if($is_user_si && $rowx['price_si'] > 0){
										$rowx['price_le'] = $rowx['price'];
										$rowx['price'] = $rowx['price_si'];
										
									}
									
									$variations[] = $rowx;
									
								}
							?>
							<?php if (count($variations) > 0){ ?>
								<?php
									
									$colors = array_unique(array_column($variations, 'color'));
									
									$colorDescriptions = [];
									
									$qrDescriptions = [];
									
									foreach ($variations as $variation) {
										
										$color = $variation['color'];
										
										$gioithieu = $variation['gioithieu'];
										
										if($noidung_sanpham['product_sanphamso'] ==1){
											
											$get_image_qr = $db->where('donhang_code','0')->where('unique_id',$variation['unique_id'])->getValue("product_variation_images", "count(*)"); 
											
										}
										
										if($noidung_sanpham['product_sanphamso'] == 0){
											
											$get_image_qr = $variation['quantity']; 
											
										}
										
										if($noidung_sanpham['product_sanphamso'] == 2){
											
											$get_image_qr = $variation['quantity']; 
											
										}
										
										// $get_image_qr = $db->count; 
										
										// Nếu color chưa có trong mảng, thêm vào với giá trị gioithieu
										
										if (!isset($colorDescriptions[$color])) {
											
											$colorDescriptions[$color] = $gioithieu;
											
											$qrDescriptions[$color] = $get_image_qr;
											
										}
										
									} 
									
									// print_r($colors);
									
									if (count($colors) >= 1){ ?>
									
									
									
									<div class="color-selection">
										
										<label><?php echo @$noidung_sanpham['product_bienthe1']?></label>
										
										<div class="color-options">
											
											<?php 
												
												
												
												foreach ($colors as $color) {
													
													// if($noidung_sanpham['product_sanphamso'] == 2){$qrDescriptions[$color] = 1000000;}
													
													if($qrDescriptions[$color] <= 0){
														
														echo '<div class="color-option" disabled data-qr="'.$qrDescriptions[$color].'" data-text="'.strip_tags($colorDescriptions[$color]).'" data-color="'.$color.'"><span>'.$color.'</span><div class="checkmark"></div></div>';
														
														}else{
														
														echo '<div class="color-option" data-qr="'.$qrDescriptions[$color].'" data-text="'.strip_tags($colorDescriptions[$color]).'" data-color="'.$color.'"><span>'.$color.'</span><div class="checkmark"></div></div>';
														
													}
													
												}
												
											?>
											
										</div>
										
									</div>
									
								<?php } ?>
								
								
								
								<?php
									
									$sizes = array_unique(array_column($variations, 'size'));
									
									if (count($sizes) > 1){ ?>
									
									<div class="size-selection" style="margin-top: 14px;">
										
										<label><?php echo @$noidung_sanpham['product_bienthe2']?></label>
										
										<div class="size-options">
											
										</div>
										
									</div>
									
								<?php } ?>
								
								<div id="noidunggioithieu"></div>
								
								<div class="fhdfssa">
									
									<div class="cdsfdgdf">
										
										
										
										<span class="price">
											
											<span class="vi-sctv-price line937">
												
												<span class="woocommerce-Price-amount amount" id="price">
													
													<span>
														
													</span>
													
												</span>
												
											</span>
											
										</span>
										
										<?php }else{ ?>
										
										<div class="fhdfssa">
											
											<div class="cdsfdgdf">
												
												<span class="price">
													
													<span class="vi-sctv-price line959">
														
														<span class="woocommerce-Price-amount amount" id="price"><label for="giabans line990">Giá bán:</label><br><br>
															
															<span><?php if($noidung_sanpham['product_discount']!=0){ echo number_format($noidung_sanpham['product_discount'],0,",",".");}else{ echo number_format($noidung_sanpham['product_giaban'],0,",",".");}?>đ</span>
															
														</span>
														
													</span>
													
												</span>
												
											<?php } ?>
											
										</div>
										
										<div class="cdsfdgdf">
											
											<label for="quantity">Số lượng:</label>
											
											<div class="sfhfg">
												
												<div id="decrementButton">-</div><input type="number" id="quantity" name="quantity" value="1" min="1"><div id="incrementButton">+</div>
												
												
												
											</div>
											
										</div>
										
										<style>
											
											.sfhfg{}
											
											.sfhfg input{width: 60%;float: left;}
											
											.sfhfg div{width: 20%;
											
											float: left;
											
											border: 1px solid #ddd;
											
											padding: 5px;
											
											text-align: center;
											
											cursor: pointer;
											
											background: #eee;}
											
											.sagds{ width: 20%;float: left;}
											
											.sagds div{border: 1px solid #ddd;
											
											cursor: pointer;
											
											width: 26px;
											
											height: 19px;
											
											padding: 5px;
											
											line-height: 4px;
											
											font-weight: bold;
											
											text-align: center;}
											
											@media (max-width: 849px) {
											
											.woocommerce-checkout .row .col {
											
											display: flow-root;
											
											}
											
											}
											
										</style>
										
										<script>function format2(n, currency) {
											
											return  n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',') + currency;
											
										}
										
										$(document).ready(function() {
											
											
											
											$("#decrementButton").click(function(event) {
												
												event.preventDefault();
												
												var selectedColor = $('.color-option.active').data('qr');
												
												var selectedSize = $('.size-option.active').data('qr');
												
												const quantityInput = document.getElementById('quantity');
												
												const giasanphamanInput = document.getElementById('giasanphaman');
												
												let quantity = parseInt(quantityInput.value);
												
												let giasanphamanInputa = parseInt(giasanphamanInput.value);
												
												// alert(selectedColor);
												
												// if(selectedColor > quantity){
												
												if (quantity > 1) {
													
													quantity--;
													
													quantityInput.value = quantity;   
													
													var giaview = giasanphamanInputa*quantity;
													console.log('show price variation 1101.');
													
													$('#price span').html('<label for="giabans line1107">Giá bán:</label><br><br>'+format2(giaview, '₫'));
													
													
													
												}
												
												// }else{
												
												// alert('Đã đạt giới hạn có thể mua');
												
												// }
												
												
												
											});
											
											
											
											$("#incrementButton").click(function(event) {
												
												event.preventDefault();
												
												var selectedColor = $('.color-option.active').data('qr');
												
												var selectedSize = $('.size-option.active').data('qr');
												
												if(selectedSize)selectedColor = selectedSize;
												
												const quantityInput = document.getElementById('quantity');
												
												const giasanphamanInput = document.getElementById('giasanphaman');
												
												let quantity = parseInt(quantityInput.value);
												
												let giasanphamanInputa = parseInt(giasanphamanInput.value);
												
												// alert(selectedColor);
												
												<?php if($checksoluong != 0){echo 'selectedColor = '.$checksoluong.';';}?>
												
												if(selectedColor > quantity){
													
													quantity++;
													
													quantityInput.value = quantity;
													
													var giaview = giasanphamanInputa*quantity;
													console.log('show price line 1149');
													
													$('#price span').html('<label for="giabans  line1149">Giá bán:</label><br><br>'+format2(giaview, '₫'));
													
													
													
													}else{
													
													quantityInput.value = selectedColor;
													
													alert('Đã đạt giới hạn có thể mua');
													
												}
												
												
												
											});
											
										});
										
										</script>
										
										<div class="cdsfdgdf">
											
											<button type="button" data-img="<?php echo $noidung_sanpham['product_thumb'];?>" disabled id="add-to-carts" class="button alt">Thêm giỏ hàng</button>
											
										</div>
										
										<div class="cdsfdgdf">
											
											<button type="button" data-img="<?php echo $noidung_sanpham['product_thumb'];?>" id="buy-to-cart" disabled class="button alt" style="background: -webkit-linear-gradient(top, #00d1f5, #007eff);">Mua ngay</button>
											
										</div>
										
									</div><input type="hidden" id="giasanphaman">
									
									<script>
										
										$(document).ready(function() {
											
											var variations = <?php echo json_encode($variations); ?>;
											var is_khach_si = <?php echo $is_user_si;?>;
											
											var sizes = [];
											
											
											
											function updatePriceAndEnableButton(variation) {
												
												const quantityInput = document.getElementById('quantity');
												
												quantityInput.value = 1;
												
												if (variation) {
													
													var price = parseFloat(variation.price);
													var price_si = parseFloat(variation.price_si);
													
													
													
													
													console.log('show price 1206');
													$('#giasanphaman').val(price);
													
													//$('#price span').html('<label for="giabans line1206">Giá bán:</label>Giá sỉ: '+format2(price, '₫'));
													if(is_khach_si && price_si > 0 ){
														$('#price span').html('<label for="giabans line1206" class="gia-si">Giá sỉ:</label> '+format2(price, '₫'));
														console.log('is khach si');
														var price_le = parseFloat(variation.price_le);
														if(price_le && price_le > 0){
															$('#price span').append('<label class="gia-le ">Giá bán: <del></del></label>');
															$('#price span').find("del").html(format2(price_le, '₫'));
														}
														} else {
														$('#price span').html('<label for="giabans line1206">Giá bán:</label> '+format2(price, '₫'));
													}
													
													$('#add-to-carts').prop('disabled', false);
													
													$('#buy-to-cart').prop('disabled', false);
													
													$('#add-to-cart').data('variation-id', variation.id);
													
													$('#add-to-carts').data('variation-id', variation.id);
													
													$('#buy-to-cart').data('variation-id', variation.id);
													
													} else {
													console.log('show price 1222');
													
													$('#price span').text('');
													
													$('#add-to-carts').prop('disabled', true);
													
													$('#buy-to-cart').prop('disabled', true);
													
												}
												
											}
											
											function updateSizeOptions(color) {
												
												
												
												
												
												const quantityInput = document.getElementById('quantity');
												
												quantityInput.value = 1;
												
												var sizes = variations.filter(v => v.color === color).map(v => v.size);
												
												const sizesAndDescriptions = variations.filter(v => v.color === color).map(v => ({ size: v.size, gioithieu: v.gioithieu }));
												
												
												
												
												
												var $sizeOptions = $('.size-options');
												
												$sizeOptions.empty();
												
												if (sizes.length > 1) {
													
													
													
													
													
													$('#add-to-carts').prop('disabled', true);
													
													$('#buy-to-cart').prop('disabled', true);
													
													$('#price span').html('');
													
													
													
													
													
													
													
													
													
													sizesAndDescriptions.forEach(function (size) {
														
														<?php if($noidung_sanpham['product_sanphamso'] == 2){echo'size.tqr = 100000; ';}?>
														
														<?php if($noidung_sanpham['product_sanphamso'] == 0){echo'size.tqr = 100000; ';}?>
														
														if(size.tqr <= 0){
															
															$sizeOptions.append('<div style="pointer-events: none;opacity: 0.5;" class="size-option" data-size="' + size.size + '" data-qr="' + size.tqr + '" data-text="' + size.gioithieu + '"><span>' + size.size + '</span><div class="checkmark"></div></div>');
															
															}else{
															
															$sizeOptions.append('<div class="size-option" data-size="' + size.size + '" data-qr="' + size.tqr + '" data-text="' + size.gioithieu + '"><span>' + size.size + '</span><div class="checkmark"></div></div>');
															
														}
														
													});
													
													} else if (sizes.length === 1) {
													
													var singleSize = sizes[0];
													
													$sizeOptions.append('<div class="size-option active" data-size="' + singleSize + '"><span>' + singleSize + '</span><div class="checkmark"></div></div>');
													
													var variation = variations.find(v => v.color === color && v.size === singleSize);
													
													updatePriceAndEnableButton(variation);
													
												}
												
											}
											
											<?php if (count($variations) > 0): ?>
											
											
											
											
											
											
											
											$('.color-option').click(function () {
												
												$('.color-option').removeClass('active');
												
												$(this).addClass('active');
												
												var selectedColor = $(this).data('color');
												
												var selectedText = $(this).data('text');
												
												$('#noidunggioithieu').html('<div style="border: 1px solid #ddd;margin: 7px;padding: 3px 5px;">'+selectedText.split("#").join("<br />")+'</span>');
												
												updateSizeOptions(selectedColor);
												
											});
											
											
											
											// Xử lý khi chọn size
											
											$(document).on('click', '.size-option', function () {
												
												$('.size-option').removeClass('active');
												
												$(this).addClass('active');
												
												var selectedColor = $('.color-option.active').data('color');
												
												var selectedSize = $(this).data('size');
												
												var selectedText = $(this).data('text');
												
												$('#noidunggioithieu').html('<div style="border: 1px solid #ddd;margin: 7px;padding: 3px 5px;">'+selectedText.split("#").join("<br />")+'</span>');
												
												var variation = variations.find(v => v.color === selectedColor && v.size === selectedSize);
												
												updatePriceAndEnableButton(variation);
												
											});
											
											
											
											$('#add-to-carts').click(function () {
												
												var selectedColor = $('.color-option.active').data('color');
												
												var selectedSize = $('.size-option.active').data('size');
												
												var variation = variations.find(v => v.color === selectedColor && (!v.size || v.size === selectedSize));
												
												if (variation) {
													
													$.ajax({
														
														url: 'ajax/cart.php',
														
														method: 'POST',
														
														data: {
															
															action: 'add',
															
															variation_id: variation.id,
															
															product_id: <?php echo  $noidung_sanpham['product_id']; ?>,
															
															color: selectedColor,
															
															size: selectedSize || '',
															
															price: variation.price,
															
															quantity: $('#quantity').val()
															
														},
														
														success: function (response) {
															
															var response = JSON.parse(response);
															
															$('.btn-cart-indicator').text(response.message);
															$('.tamtinhcart').html(response.tamtinh);
															$('.cart-list').html(response.html);
															$('.btn-cart-indicator').text(response.message);
															
														}
														
													});
													
												}
												
											});
											
											
											
											
											
											$('#buy-to-cart').click(function () {
												
												var selectedColor = $('.color-option.active').data('color');
												
												var selectedSize = $('.size-option.active').data('size');
												
												var variation = variations.find(v => v.color === selectedColor && (!v.size || v.size === selectedSize));
												
												if (variation) {
													
													$.ajax({
														
														url: 'ajax/cart.php',
														
														method: 'POST',
														
														data: {
															
															action: 'add',
															
															variation_id: variation.id,
															
															product_id: <?php echo  $noidung_sanpham['product_id']; ?>,
															
															color: selectedColor,
															
															size: selectedSize || '',
															
															price: variation.price,
															
															quantity: $('#quantity').val()
															
														},
														
														success: function (response) {
															
															location.href = 'gio-hang';
															
														}
														
													});
													
												}
												
											});
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											<?php else: ?>
											
											$('#add-to-carts').prop('disabled', false);
											
											$('#buy-to-cart').prop('disabled', false);
											
											$('#add-to-carts').click(function() {
												
												var quantity = $('#quantity').val();
												
												$.ajax({
													
													url: 'ajax/cart.php',
													
													method: 'POST',
													
													data: {
														
														action: 'add',
														
														product_id: <?php echo  $noidung_sanpham['product_id']; ?>,
														
														color: '',
														
														size: '',
														
														price: <?php if($noidung_sanpham['product_discount']!=0){ echo ($noidung_sanpham['product_discount']);}else{ echo($noidung_sanpham['product_giaban']);}?>,
														
														quantity: quantity
														
													},
													
													success: function(response) {
														
														var result = JSON.parse(response);
														
														// alert(result.message);
														
														$('.btn-cart-indicator').text(result.message);
														
													}
													
												});
												
											});
											
											$('#buy-to-cart').click(function() {
												
												var quantity = $('#quantity').val();
												
												$.ajax({
													
													url: 'ajax/cart.php',
													
													method: 'POST',
													
													data: {
														
														action: 'add',
														
														product_id: <?php echo  $noidung_sanpham['product_id']; ?>,
														
														color: '',
														
														size: '',
														
														price: <?php echo $noidung_sanpham['product_giaban']; ?>,
														
														quantity: quantity
														
													},
													
													success: function(response) {
														
														location.href = 'gio-hang';
														
													}
													
												});
												
											});
											
											<?php endif; ?>
											
										});
										
									</script>
									
								</form>
								
							</div>
							
							<div class="large-3 col">
								
								<div class=""  id="row-907629777">
									
									<div id="col-846351171" class="col box-right-product small-12 large-12"  >
										
										<div class="col-inner"  >
											
											<div id="text-2570401505" class="text">
												
												<h4><span style="color: #EA5626;">TƯ VẤN MUA HÀNG</span></h4>
												
												<style>
													
													#text-2570401505 {
													
													text-align: center;
													
													color: rgb(69, 155, 67);
													
													}
													
													#text-2570401505 > * {
													
													color: rgb(69, 155, 67);
													
													}
													
												</style>
												
											</div>
											
											<?php echo @stripslashes($cauhinh['cauhinh_uptime']);?>
											
										</div>
										
									</div>
									
								</div>
								
							</div>
							
						</div>
						
						<div class="product-footer">
							
							<div class="row row-collapse">
								
								<div class="large-8 col product-description">
									
									<div class="woocommerce-tabs wc-tabs-wrapper container tabbed-content">
										
										<div class="tab-panels">
											
											<h2 class="tab-title"><span>Mô tả</span></h2>
											
											<div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--description  entry-content active" id="tab-description" role="tabpanel" aria-labelledby="tab-title-description" style="display: block;">
												
												<div style="line-height: 1.8;">
													
													<?php echo @stripslashes($noidung_sanpham['product_content']);?>
													
												</div>
												
												
												
											</div>
											
											<?php if($noidung_sanpham['product_video'] !=''){
												
												preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $noidung_sanpham['product_video'], $match);
												
												echo '<br><br><h2 class="tab-title"><span>Video</span></h2><div class="video-container"><iframe width="560" height="315" src="https://www.youtube.com/embed/'.$match[1].'" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div><br><br>';
												
											}?>
											
											<style>
												
												.video-container {
												
												position: relative;
												
												padding-bottom: 56.25%; /* 16:9 */
												
												height: 0;
												
												}
												
												.video-container iframe {
												
												position: absolute;
												
												top: 0;
												
												left: 0;
												
												width: 100%;
												
												height: 100%;
												
												}
												
											</style>
											
											<?php
												
												$count_all = $db->where('item_id', $noidung_sanpham['product_id'])->where('rate',0,'!=')->where('status',1)->getValue ("comment", "count(*)");
												
												$count_5 = $db->where('item_id', $noidung_sanpham['product_id'])->where('rate',5)->where('status',1)->getValue ("comment", "count(*)");
												
												$count_4 = $db->where('item_id', $noidung_sanpham['product_id'])->where('rate',4)->where('status',1)->getValue ("comment", "count(*)");
												
												$count_3 = $db->where('item_id', $noidung_sanpham['product_id'])->where('rate',3)->where('status',1)->getValue ("comment", "count(*)");
												
												$count_2 = $db->where('item_id', $noidung_sanpham['product_id'])->where('rate',2)->where('status',1)->getValue ("comment", "count(*)");
												
												$count_1 = $db->where('item_id', $noidung_sanpham['product_id'])->where('rate',1)->where('status',1)->getValue ("comment", "count(*)");
												
												$tot_stars = $count_1 + $count_2 + $count_3 + $count_4 + $count_5;
												
												$tot_starsv = $count_1*1 + $count_2*2 + $count_3*3 + $count_4*4 + $count_5*5;
												
												if($tot_stars > 0){
													
													$average = $tot_starsv / $tot_stars;
													
													}else{
													
													$average = 5;
													
												}
												
												$percent_total = ($average / 5) * 100;
												
												$datasfdfgjg['product_rate'] = $percent_total;
												$datasfdfgjg['product_diemrate'] = $average;
												$db->where('product_id',$noidung_sanpham['product_id'])->update('products',$datasfdfgjg);
												
											?>
											
											<h2 class="tab-title"><span>Đánh giá (<?php echo $tot_stars;?>)</span></h2>
											
											<div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--reviews  entry-content " id="tab-reviews" role="tabpanel" aria-labelledby="tab-title-reviews" style="display: block;">
												
												<div id="reviews" class="woocommerce-Reviews">
													
													<div id="comments">
														
														<h2 class="woocommerce-Reviews-title">
															
															Đánh giá cho <span><?php echo @stripslashes($noidung_sanpham['product_name']);?></span>		
															
														</h2>
														
														<div class="star_box">
															
															<div class="star_box_left">
																
																<div class="star-average">
																	
																	<div class="woocommerce-product-rating">
																		
																		<span class="star_average"><?php echo $average;?></span>
																		
																		<div class="star-rating" role="img" aria-label="Được xếp hạng 5.00 5 sao"><span style="width:100%"><strong class="rating">5.00</strong> trên 5 dựa trên <span class="rating">1</span> đánh giá</span></div>
																		
																		<a href="#reviews" class="woocommerce-review-link" rel="nofollow"><span class="count">1</span> đánh giá của khách hàng</a>
																		
																	</div>
																	
																</div>
																
																<div class="reviews_bar">
																	
																	<?php
																		
																		$countssd = [
																		
																		5 => $count_5,
																		
																		4 => $count_4,
																		
																		3 => $count_3,
																		
																		2 => $count_2,
																		
																		1 => $count_1
																		
																		];
																		
																		foreach ($countssd as $rate => $count) {
																			
																			if((int)$count > 0){
																				
																				@$percent = @$count * 100 / @$tot_stars;
																				
																			}else{$percent = 0;$count = 0;}
																			
																			echo '<div class="devvn_review_row">
																			
																			<span class="devvn_stars_value">'.$rate.'<i class="devvn-star"></i></span>
																			
																			<span class="devvn_rating_bar">
																			
																			<span style="background-color: #eee" class="devvn_scala_rating">
																			
																			<span class="devvn_perc_rating" style="width: '.$percent.'%; background-color: #f5a623"></span>
																			
																			</span>
																			
																			</span>
																			
																			<span class="devvn_num_reviews">'.$count.' đánh giá</span>
																			
																			</div>
																			
																			';
																			
																		}
																		
																	?>
																	
																	
																	
																</div>
																
															</div>
															
															<div class="star_box_right">
																
																<a href="javascript:void(0)" title="Đánh giá ngay" class="btn-reviews-now">Đánh giá ngay</a>
																
															</div>
															
														</div>
														
														<div id="review_form_wrapper" class="mfp-hide">
															
															<div id="review_form">
																
																<div id="respond" class="comment-respond">
																	
																	<span id="reply-title" class="comment-reply-title">Đánh giá <?php echo  $noidung_sanpham['product_name']; ?> <small><a rel="nofollow" id="cancel-comment-reply-link" href="/dong-ho-thong-minh-tre-em-q12/#respond" style="display:none;">Hủy</a></small></span>
																	
																	<form action="ajax/" method="post" id="commentform" class="comment-form" novalidate>
																		
																		<div class="comment-form-comment"><textarea id="comment" name="comment" cols="45" rows="8" minlength="10" required placeholder="Mời bạn chia sẻ thêm một số cảm nhận..."></textarea></div>
																		
																		<div class="wrap-attaddsend" style="display:none">
																			
																			<div class="review-attach"><span class="btn-attach devvn_insert_attach">Gửi ảnh chụp thực tế</span><input type="file" name="files" id="files" accept="image/jpeg, image/png, image/gif, image/x-png"></div>
																			
																			<span id="countContent">0 ký tự (tối thiểu 10)</span>
																			
																		</div>
																		
																		<div class="list_attach">
																			
																			<ul class="devvn_attach_view"></ul>
																			
																			<span class="devvn_insert_attach"><i class="devvn-plus">+</i></span>
																			
																		</div>
																		
																		<div class="comment-form-rating">
																			
																			<label for="rating">Bạn cảm thấy sản phẩm như thế nào?(chọn sao nhé):</label>
																			
																			<select name="rating" id="rating" required>
																				
																				<option value="">Xếp hạng&hellip;</option>
																				
																				<option value="5">Rất tốt</option>
																				
																				<option value="4">Tốt</option>
																				
																				<option value="3">Trung bình</option>
																				
																				<option value="2">Không tệ</option>
																				
																				<option value="1">Rất tệ</option>
																				
																			</select>
																			
																		</div>
																		
																		<div class="form_row_reviews">
																			
																			<p class="comment-form-author"><input id="author" name="author" type="text" value="" size="30" required placeholder="Họ tên (Bắt buộc)"/></p>
																			
																			<p class="comment-form-phone"><input id="phone" name="phone" type="text" size="30" required placeholder="Số điện thoại (Bắt buộc)"/></p>
																			
																			<p class="comment-form-email"><input id="email" name="email" type="email" value="" size="30" placeholder="Email (Không bắt buộc)"/></p>
																			
																		</div>
																		
																		<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes" /> <label for="wp-comment-cookies-consent">Lưu tên của tôi, email, và trang web trong trình duyệt này cho lần bình luận kế tiếp của tôi.</label></p>
																		
																		<p class="form-submit"><input name="submit" type="submit" id="submit" class="submit" value="Gửi đánh giá ngay" /> 
																			
																			<input type='hidden' name='comment_post_ID' value='<?php echo  $noidung_sanpham['product_id']; ?>' id='comment_post_ID' />
																			
																			<input type='hidden' name='comment_parent' id='comment_parent' value='0' />
																			
																			<input type='hidden' name='action' id='action' value='comments_post' />
																			
																		</p>
																		
																	</form>
																	
																</div>
																
																<!-- #respond -->
																
															</div>
															
															<button type="button" data-fancybox-close="" class="fancybox-button fancybox-close-small" title="Close">
																
																<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
																	
																	<path d="M13 12l5-5-1-1-5 5-5-5-1 1 5 5-5 5 1 1 5-5 5 5 1-1z"></path>
																	
																</svg>
																
															</button>
															
														</div>
														
														<?php
															
															$sql = "SELECT * FROM comment WHERE item_id = ".$noidung_sanpham['product_id']." and rate > 0 and status = 1 ORDER BY reply_to, time";
															
															$result = $conn->query($sql);
															
															$comments = [];
															
															if ($result->num_rows > 0) {
																
																while ($row = $result->fetch_assoc()) {
																	
																	$comments[$row['reply_to']][] = $row;
																	
																}
																
															}
															
															
															
															// Hàm hiển thị các bình luận và phản hồi
															
															function display_comments($comments,$noidung_sanpham, $parent_id = 0,$rate = 0) {
																
																if (isset($comments[$parent_id])) {
																	
																	echo '<ul class="commentlist">';
																	
																	foreach ($comments[$parent_id] as $comment) {
																		
																		echo '<li class="review byuser comment-author-' . htmlspecialchars($comment["user_name"]) . ' bypostauthor even thread-even depth-1" id="li-comment-' . $comment["id"] . '">';
																		
																		echo '<div id="comment-' . $comment["id"] . '" class="comment_container devvn_review_box">';
																		
																		echo '<div class="comment-text">';
																		
																		echo '<div class="devvn_review_top">';
																		
																		echo '<p class="meta">';
																		
																		echo '<strong class="woocommerce-review__author">' . htmlspecialchars($comment["user_name"]) . '</strong>';
																		
																		echo '</p>';
																		
																		echo '</div>';
																		
																		echo '<div class="devvn_review_mid">';
																		
																		if($rate != 0){
																			
																			echo '<div class="star-rating" role="img" aria-label="Được xếp hạng ' . htmlspecialchars($comment["rate"]) . ' 5 sao"><span style="width:' . ($comment["rate"] * 20) . '%">Được xếp hạng <strong class="rating">' . htmlspecialchars($comment["rate"]) . '</strong> 5 sao</span></div>';
																			
																		}
																		
																		echo '<div class="description">';
																		
																		echo '<p>' . htmlspecialchars($comment["content"]) . '</p>';
																		
																		echo '</div>';
																		
																		echo '</div>';
																		
																		echo '<div class="devvn_review_bottom">';
																		
																		if($rate != 0){
																			
																			echo '<div class="reply"><a rel="nofollow" class="comment-reply-link" href="'.$noidung_sanpham['product_url'].'?replytocom=' . $comment["id"] . '#respond" data-rate="'.$rate.'" data-commentid="' . $comment["id"] . '" data-postid="' . $comment["item_id"] . '" data-belowelement="comment-' . $comment["id"] . '" data-respondelement="respond" data-replyto="Phản hồi đến ' . htmlspecialchars($comment["user_name"]) . '" aria-label="Phản hồi đến ' . htmlspecialchars($comment["user_name"]) . '">Thảo luận</a></div>';
																			
																			}else{
																			
																			echo '<div class="reply"><a rel="nofollow" class="comment-reply-linkxx" href="javascript:;" data-rate="'.$rate.'" data-commentid="' . $comment["id"] . '" data-postid="' . $comment["item_id"] . '" data-belowelement="comment-' . $comment["id"] . '" data-respondelement="respond" data-replyto="Phản hồi đến ' . htmlspecialchars($comment["user_name"]) . '" aria-label="Phản hồi đến ' . htmlspecialchars($comment["user_name"]) . '">Thảo luận</a></div>';
																			
																		}
																		
																		echo '<span> • </span>';
																		
																		echo '<time class="woocommerce-review__published-date" datetime="' . htmlspecialchars($comment["time"]) . '">' . date("d/m/Y", ($comment["time"])) . '</time>';
																		
																		echo '</div>';
																		
																		echo '</div>';
																		
																		echo '</div>';
																		
																		
																		
																		// Hiển thị các phản hồi của bình luận này
																		
																		display_comments($comments,$noidung_sanpham, $comment["id"]);
																		
																		
																		
																		echo '</li>';
																		
																	}
																	
																	echo '</ul>';
																	
																}
																
															}
															
															
															
															echo '<div id="comment-section">';
															
															display_comments($comments,$noidung_sanpham,0,1);
															
															echo '</div>';
															
															
															
														?>
														
													</div>
													
													<div class="clear"></div>
													
													<div class="clear"></div>
													
													<style>
														
														#respond span#reply-title a {
														
														color: #fff;
														
														background: red;
														
														width: 30px;
														
														border-radius: 50%;
														
														height: 30px;
														
														display: inline-block;
														
														vertical-align: middle;
														
														text-align: center;
														
														line-height: 30px;
														
														top: 7px;
														
														right: 15px;
														
														}
														
													</style>
													
													
													
												</div>
												
												<div class="devvn_prod_cmt">
													
													<div class="devvn_cmt_form"> <strong id="replytocm"></strong>
														
														<form action="ajax/" method="post" id="xxdevvn_cmt">
															
															<div class="devvn_cmt_input">
																
																<textarea placeholder="Mời bạn tham gia thảo luận, vui lòng nhập tiếng Việt có dấu" name="devvn_cmt_content" id="devvn_cmt_content" minlength="20"></textarea>
																
															</div>
															
															<div class="devvn_cmt_form_bottom ">
																
																<div class="devvn_cmt_radio">
																	
																	<label>
																		
																		<input name="devvn_cmt_gender" type="radio" value="male" checked/>
																		
																		<span>Anh</span>
																		
																	</label>
																	
																	<label>
																		
																		<input name="devvn_cmt_gender" type="radio" value="female"/>
																		
																		<span>Chị</span>
																		
																	</label>
																	
																</div>
																
																<div class="devvn_cmt_input">
																	
																	<input name="devvn_cmt_name" type="text" id="devvn_cmt_name" placeholder="Họ tên (bắt buộc)"/>
																	
																</div>
																
																<div class="devvn_cmt_input">
																	
																	<input name="devvn_cmt_email" type="text" id="devvn_cmt_email" placeholder="Email"/>
																	
																</div>
																
																<div class="devvn_cmt_submit">
																	
																	<button type="submit" id="devvn_xcmt_submit">Gửi</button>
																	
																	<input type="hidden" value="<?php echo  $noidung_sanpham['product_id']; ?>" name="post_ID">
																	
																	<input type="hidden" value="" id="cmt_parent_id" name="cmt_parent_id">
																	
																	<input type='hidden' name='action' id='action' value='comment_post' />
																	
																</div>
																
															</div>
															
														</form>
														
													</div>
													
													<div class="devvn_cmt_list">
														
														<?php
															
															$sqxl = "SELECT * FROM comment WHERE item_id = ".$noidung_sanpham['product_id']." and rate = 0 and status = 1 ORDER BY reply_to, time";
															
															$resultc = $conn->query($sqxl);
															
															$sadsss = [];
															
															if ($resultc->num_rows > 0) {
																
																while ($row = $resultc->fetch_assoc()) {
																	
																	$sadsss[$row['reply_to']][] = $row;
																	
																}
																
															}else{echo'<p>Chưa có bình luận nào</p>';}
															
															display_comments($sadsss,$noidung_sanpham,0,0);
															
														?>
														
													</div>
													
												</div>
												
											</div>
											
										</div>
										
										</div><script>
										
										document.querySelectorAll('.comment-reply-linkxx').forEach(link => {
											
											link.addEventListener('click', function() {
												
												// Lấy giá trị từ các thuộc tính data
												
												const commentId = this.getAttribute('data-commentid');
												
												const replyTo = this.getAttribute('data-replyto');
												
												
												
												// Đặt giá trị vào các phần tử tương ứng
												
												document.getElementById('cmt_parent_id').value = commentId;
												
												document.getElementById('replytocm').innerText = replyTo;
												
												
												
												// Chỉ con trỏ đến textarea
												
												document.getElementById('devvn_cmt_content').focus();
												
											});
											
										});
										
										
										
										
										
									</script>
									
									
								</div>
								
								<div style="display:none;" class="large-4 col product-right-content">
									
									<h2>Thông số kỹ thuật</h2>
									
									<ul class="tskt"></ul>
									
									<a class="button see-more"style="display:none" href="#cau-hinh-chi-tiet">Xem thêm cấu hình chi tiết</a>	
									
									<div id="cau-hinh-chi-tiet"
									
									class="lightbox-by-id lightbox-content mfp-hide lightbox-white "
									
									style="max-width:650px ;padding:10px">
										
										<h2>Thông số kỹ thuật chi tiết <?php echo  $noidung_sanpham['product_name']; ?></h2>
										
										<div><?php echo @stripslashes($noidung_sanpham['product_thongsokythuat']);?></div>
										
									</div>
									
									<div id="product-sidebar" class="">
										
										<aside id="post_related_product_widget-2" class="widget widget_post_related_product_widget"></aside>
										
										<aside id="cross_sell_product_widget-2" class="widget widget_cross_sell_product_widget">
											
											<!--span class="widget-title shop-sidebar">Có thể bạn quan tâm</span-->
											
											<div class="is-divider small"></div>
											
											<ul class="product_list_widget">
												
												<?php
													
													$pro_hot = $db->where("p.product_status",1)->orderby('rand()')->get("products p", 8);
													
													if ($db->count > 0){$v=1;
														
														foreach ($pro_hot as $row){
															
															echo'<li>
															
															<a href="'.$row['product_url'].'" title="'.$row['product_name'].'">
															
															<img width="100" height="100" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20100%20100%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$row['product_thumb'].'" class="lazy-load attachment-woocommerce_gallery_thumbnail size-woocommerce_gallery_thumbnail" alt="" loading="lazy" srcset="" data-srcset="'.$row['product_thumb'].' 100w, '.$row['product_thumb'].' 768w, '.$row['product_thumb'].' 500w, '.$row['product_thumb'].' 800w" sizes="(max-width: 100px) 100vw, 100px" />		<span class="product-title">'.$row['product_name'].'</span>
															
															</a>
															
															<span class="vi-sctv-price line2341">';
															
															if($row['product_giaban']!=0){
																
																if($row['product_discount']!=0){
																	
																	$discount=0;
																	
																	if ($row['product_giaban'] > $row['product_discount']) {
																		
																		$discount = ceil(100 - $row['product_discount'] * 100 / $row['product_giaban']);
																		
																	}
																	
																	echo '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_discount'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>
																	
																	<del><span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span></del>';
																	
																	}else{
																	
																	echo '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>';
																	
																}
																
																
																
																}else{
																
																echo '<span class="woocommerce-Price-amount amount"><bdi>Liên hệ</bdi></span>';
																
															}
															
															echo'</span>
															
															</li>';
															
														}
														
													}
													
													
													
												?>
												
											</ul>
											
										</aside>
										
									</div>
									
								</div>
								
							</div>
							<div class="related related-products-wrapper" style="padding-bottom: 50px;">
										
										<h3 class="product-section-title container-width product-section-title-related pt-half pb-half uppercase">
											
											Sản phẩm tương tự			
											
										</h3>
										
										<div class="row equalize-box large-columns-4 medium-columns-4 small-columns-2 row-small">
											
											<?php
												
												$pro_hot = $db->where("p.product_cat",$noidung_sanpham['product_cat'])->where("p.product_status",1)->get("products p", 8);
												
												if ($db->count > 0){$v=1;
													
													foreach ($pro_hot as $row){
														
														echo' <div class="col" >
														
														<div class="col-inner">
														
														<div class="badge-container absolute left top z-1">
														
														<div class="vi-sctv-sale-badge callout badge badge-circle">
														
														<div class="vi-sctv-sale-badge badge-inner secondary on-sale"><span class="vi-sctv-sale-badge onsale">-14%</span></div>
														
														</div>
														
														<div class="badge callout badge-circle">
														
														<div class="badge-inner callout-new-bg is-small new-bubble">video</div>
														
														</div>
														
														</div>
														
														<div class="product-small box has-hover box-normal box-text-bottom">
														
														<div class="box-image" >
														
														<div class="" >
														
														<a href="'.$row['product_url'].'" aria-label="'.$row['product_name'].'">
														
														<img width="500" height="500" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20500%20500%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$row['product_thumb'].'" class="lazy-load attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="" loading="lazy" srcset="" data-srcset="'.$row['product_thumb'].' 500w, '.$row['product_thumb'].' 100w, '.$row['product_thumb'].' 768w, '.$row['product_thumb'].' 800w" sizes="(max-width: 500px) 100vw, 500px" /></a>
														
														</div>
														
														<div class="image-tools top right show-on-hover">
														
														</div>
														
														<div class="image-tools grid-tools text-center hide-for-small bottom hover-slide-in show-on-hover">
														
														</div>
														
														</div>
														
														<div class="box-text text-left" >
														
														<div class="title-wrapper">
														
														<p class="name product-title woocommerce-loop-product__title"><a href="'.$row['product_url'].'" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">'.$row['product_name'].'</a></p>
														
														<div class="star-rating"><span style="width:'.$row['product_rate'].'%"><strong itemprop="ratingValue" class="rating">5.00</strong> out of 5</span></div>
														
														</div>
														
														<div class="price-wrapper">
														
														<span class="price">
														
														<span class="vi-sctv-price line 2235">';
														
														if($row['product_giaban']!=0){
															
															if($row['product_discount']!=0){
																
																$discount=0;
																
																if ($row['product_giaban'] > $row['product_discount']) {
																	
																	$discount = ceil(100 - $row['product_discount'] * 100 / $row['product_giaban']);
																	
																}
																
																echo '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_discount'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>
																
																<del><span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span></del>';
																
																}else{
																
																echo '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>';
																
															}
															
															
															
															}else{
															
															echo '<span class="woocommerce-Price-amount amount"><bdi>Liên hệ</bdi></span>';
															
														}
														
														echo'</span>
														
														</span>
														
														</div>
														
														</div>
														
														</div>
														
														</div>
														
														</div>';
														
													}
													
												}
												
												
												
											?></div>
											
									</div>
									
						</div>
						
					</div>
					
					<style type="text/css">
.single-product .related-products-wrapper .row-small>.col:hover {
    box-shadow: 5px 5px 5px #ddd;
}
.single-product .related-products-wrapper .row-small>.col {
    border-right: 1px solid #eee;
    border-bottom: 1px solid #eee;
    border-radius: 15px;
}
						.single-product div#tab-description {
						
						overflow: hidden;
						
						position: relative;
						
						padding-bottom: 25px;
						
						}
						
						.single-product .tab-panels div#tab-description.panel:not(.active) {
						
						height: 0 !important;
						
						}
						
						.wsgr_readmore_flatsome {
						
						text-align: center;
						
						cursor: pointer;
						
						position: absolute;
						
						z-index: 10;
						
						bottom: 0;
						
						width: 100%;
						
						background: #fff;
						
						}
						
						.wsgr_readmore_flatsome:before {
						
						height: 55px;
						
						margin-top: -45px;
						
						content: -webkit-gradient(linear,0% 100%,0% 0%,from(#fff),color-stop(.2,#fff),to(rgba(255,255,255,0)));
						
						display: block;
						
						}
						
						.wsgr_readmore_flatsome a {
						
						display: inline-block;
						
						box-shadow: none;
						
						color: #00aeef;
						
						font-size: 14px;
						
						line-height: 40px;
						
						}
						
						.wsgr_readmore_flatsome a:after {
						
						content: '';
						
						width: 0;
						
						right: 0;
						
						border-top: 6px solid #00aeef;
						
						border-left: 6px solid transparent;
						
						border-right: 6px solid transparent;
						
						display: inline-block;
						
						vertical-align: middle;
						
						margin: -2px 0 0 5px;
						
						}
						
						.wsgr_readmore_flatsome_less a:after {
						
						border-top: 0;
						
						border-left: 6px solid transparent;
						
						border-right: 6px solid transparent;
						
						border-bottom: 6px solid #00aeef;
						
						}
						
						.wsgr_readmore_flatsome_less:before {
						
						display: none;
						
						}
						
					</style>
					
					<script type="text/javascript">
						
						$(document).ready(function(){
							
							if($('.single-product div#tab-description').length > 0){
								
								var wrap = $('.single-product div#tab-description');
								
								var current_height = wrap.height();
								
								var your_height = 500;
								
								if(current_height > your_height){
									
									wrap.css('height', your_height+'px');
									
									wrap.append(function(){
										
										return '<div class="wsgr_readmore_flatsome wsgr_readmore_flatsome_more"><a title="Xem thêm" href="javascript:void(0);">Xem thêm</a></div>';
										
									});
									
									wrap.append(function(){
										
										return '<div class="wsgr_readmore_flatsome wsgr_readmore_flatsome_less" style="display: none;"><a title="Thu gọn" href="javascript:void(0);">Thu gọn</a></div>';
										
									});
									
									$('body').on('click','.wsgr_readmore_flatsome_more', function(){
										
										wrap.removeAttr('style');
										
										$('body .wsgr_readmore_flatsome_more').hide();
										
										$('body .wsgr_readmore_flatsome_less').show();
										
									});
									
									$('body').on('click','.wsgr_readmore_flatsome_less', function(){
										
										wrap.css('height', your_height+'px');
										
										$('body .wsgr_readmore_flatsome_less').hide();
										
										$('body .wsgr_readmore_flatsome_more').show();
										
									});
									
								}
								
							}
							
						})
						
					</script>
					
					<script type="text/javascript">
						
						$(document).ready(function(){
							
							var win_width = $( window ).width();
							
							if(win_width <= 849){
								
								var product_sidebar = $('#product-sidebar');
								
								$('#product-sidebar').remove();
								
								$('.product-description').append(product_sidebar);
								
							}
							
						})
						
					</script>
					
				</div>
				
			</div>
			
			<?php include 'schema-product.php'; ?>
			
			<style type="text/css">
				
				.woocommerce-pagination {
				
				display: none;
				
				}
				
			</style>
			
		<p class="text-center"><a href="#" class="load-more-btn">Xem thêm</a></p>
		</div>