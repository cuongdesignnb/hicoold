<?php
	require_once("../dashboard/lib/config.php");
	$ac = isset($_POST['action'])?$_POST['action']:'';
	$act = isset($_GET['action'])?$_GET['action']:'';
	if($act == 'flatsome_ajax_search_products'){
		header("Content-type:application/json");
		$cols = Array ("product_id id", "product_name value", "product_thumb img", "product_url url", "product_hot", "product_giaban price");
		
		$list = $db->where("product_name", '%'.$_GET['query'].'%', 'like')->where("product_status",1)->get("products", null,$cols);
		foreach ($list as &$product) {
			$product['price'] = '<span class="vi-sctv-price"><span class="woocommerce-Price-amount amount"><bdi>'.number_format($product['price'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span></span>';
			}
		$data['suggestions'] = $list;
		echo json_encode($data);
		
		}
	if($ac == 'check_amount'){
		$user = $db->where ('user_id',$_COOKIE['sessuid'])->getOne("user");
		$amount = $_POST['amount'];
		if($amount <= 99000){echo 1;}else{
			if ($amount<= $user['user_tien']) {
				echo 1;
				} else {
				echo 0;
			}
		}
	}
	if($ac == 'check_diem'){
		$user = $db->where ('user_id',$_COOKIE['sessuid'])->getOne("user");
		$amount = $_POST['amount'];
		if($amount <= 99000){echo 1;}else{
			if ($amount<= $user['user_diem']) {
				echo 1;
				} else {
				echo 0;
			}
		}
	}
	if($ac == 'load_filtered_product'){
		header("Content-type:application/json");
		$pro_hot = $db->where("product_search", '%\"'.$_POST['cat_id'].'\"%', 'like')->where("p.product_status",1)->get("products p", 10);
		$html='';
		if ($db->count > 0){$v=1;
			foreach ($pro_hot as $row){
				$html .= '<div class="product-small col has-hover product type-product post-3272 status-publish first instock product_cat-esim product_tag-esim-quoc-te product_tag-sim-du-lich-thai-lan has-post-thumbnail shipping-taxable purchasable product-type-variable vi-sctv-product">
				<div class="col-inner">
				<div class="badge-container absolute left top z-1">
				</div>
				<div class="product-small box ">
				<div class="box-image">
				<div class="image-none">
				<a href="'.$row['product_url'].'" aria-label="'.$row['product_name'].'"><img width="500" height="500" src="'.$row['product_thumb'].'" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="" loading="lazy" srcset="'.$row['product_thumb'].' 500w, '.$row['product_thumb'].' 100w, '.$row['product_thumb'].' 700w" sizes="(max-width: 500px) 100vw, 500px" \/></a>
				</div>
				<div class="image-tools is-small top right show-on-hover">
				</div>
				<div class="image-tools is-small hide-for-small bottom left show-on-hover">
				</div>
				<div class="image-tools grid-tools text-center hide-for-small bottom hover-slide-in show-on-hover">
				</div>
				</div>
				<div class="box-text box-text-products">
				<div class="title-wrapper">
				<p class="name product-title woocommerce-loop-product__title"><a href="'.$row['product_url'].'" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">'.$row['product_name'].'</a></p>
				<div class="star-rating">
				<span style="width:0%"><strong itemprop="ratingValue" class="rating">0</strong> out of 5</span>
				</div>
				</div>
				<div class="price-wrapper">
				<span class="price"><span class="vi-sctv-price">';
				if($row['product_giaban']!=0){
					if($row['product_discount']!=0){
						$discount=0;
						if ($row['product_giaban'] > $row['product_discount']) {
							$discount = ceil(100 - $row['product_discount'] * 100 / $row['product_giaban']);
						}
						$html .= '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_discount'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>
						<del><span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span></del>';
						}else{
						$html .= '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>';
					}
					
					}else{
					$html .= '<span class="woocommerce-Price-amount amount"><bdi>Liên hệ</bdi></span>';
				}
				$html .= '</span></span>
				</div>
				</div>
				</div>
				</div>
				</div>';
			}
			$data['count'] = 10;
			$data['html'] = $html;
			$data['id_result'] = $_POST['id_result'];
			$data['offset'] = 0;
			}else{
			$data['count'] = 10;
			$data['html'] = 'Sản phẩm đang được cập nhật';
			$data['id_result'] = $_POST['id_result'];
			$data['offset'] = 0;
		}
		echo json_encode($data);
	}
	if($ac == 'comments_post'){
		$data_i['content']=$_POST['comment'];
		$data_i['rate']=$_POST['rating'];
		$data_i['user_id']=$_COOKIE['sessuid'];
		$data_i['user_name']=$_POST['author'];
		$data_i['phone']=$_POST['phone'];
		$data_i['user_email']=$_POST['email'];
		$data_i['item_id']=$_POST['comment_post_ID'];
		$data_i['reply_to']=$_POST['comment_parent'];
		$data_i['status']=0;
		$data_i['time'] = time();
		$db->insert('comment',$data_i);
		echo'<script> alert("Gửi thành công!");history.back();</script>';
		exit();
	}
	if($ac == 'comment_post'){
		$data_i['content']=$_POST['devvn_cmt_content'];
		$data_i['rate']=0;
		$data_i['user_name']=$_POST['devvn_cmt_name'];
		$data_i['user_email']=$_POST['devvn_cmt_email'];
		$data_i['item_id']=$_POST['post_ID'];
		$data_i['reply_to']=isset($_POST['cmt_parent_id'])?$_POST['cmt_parent_id']:0;
		if($data_i['reply_to'] <= 0) $data_i['reply_to'] = 0;
		$data_i['status']=0;
		$data_i['time'] = time();
		$db->insert('comment',$data_i);
		echo'<script> alert("Gửi thành công!");history.back();</script>';
		exit();
	}
?>	