<?php 
	// Include session configuration for Docker localhost
	require_once("session_config.php");
	
	ob_start();
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\SMTP;
	$closepopup=isset($_SESSION['closepopup'])?($_SESSION['closepopup']): 'null';
	require_once("dashboard/lib/config.php");
	if(!empty($_GET['clear'])){
		array_map('unlink', array_filter((array) glob("cache/*") ) );
		exit();
	}
	if(!empty($_GET['aff'])){
		setcookie('affiliate',$_GET['aff'], time() + (86400 * 30), "/");
	}
	$url=full_path();
	$iframe_class ='';
	$item=(isset($_GET['item']) ? $_GET['item'] : '');
	$ac=(isset($_GET['ac']) ? $_GET['ac'] : '');
	$act=(isset($_GET['act']) ? $_GET['act'] : '');
	$verver=(isset($_POST['vs']) ? $_POST['vs'] : '');
	$sort=isset($_GET['orderby'])?($_GET['orderby']): '1';
	$router=isset($_GET['router'])?($_GET['router']): '0';
	$loaitin=isset($_GET['loaitin'])?($_GET['loaitin']): '';
	$frame=isset($_GET['frame'])?($_GET['frame']): 'home';
	$ncat=isset($_GET['ncat'])?($_GET['ncat']): 'null';
	$nview=isset($_GET['nview'])?($_GET['nview']): 'null';
	$tin_id=isset($_GET['tin_id'])?($_GET['tin_id']): 'null';
	$p=isset($_GET['p'])?($_GET['p']): '0';
	$giakhoang=isset($_GET['giakhoang'])?($_GET['giakhoang']): null;
	$tintuc_name_vn=$catname='';
	$thumb=$cauhinh['cauhinh_thumb'];
	$key=$cauhinh['cauhinh_sitekey'];
	$class_main = 'main_content';
	if($sort=='2'){
		$_SESSION['sortas'] = '2';
		}if($sort=='3'){
		$_SESSION['sortas'] = '3';
		}if($sort=='ten_AZ'){
		$_SESSION['sortas'] = 4;
		}if($sort=='ten_ZA'){
		$_SESSION['sortas'] = 5;
		}if($sort=='1'){
		$_SESSION['sortas'] = 1;
	}
	if($giakhoang != null){
		$_SESSION['giakhoang'] = $giakhoang;
	}
	if(empty($_SESSION['giakhoang'])) $_SESSION['giakhoang'] = 0; 
	if(!empty($_POST['contact_phone'])){
		if(!empty($_POST['contact_phone'])){
			$data['contact_name'] = $_POST['contact_name'];
			$data['contact_phone'] = $_POST['contact_phone'];
			$data['contact_email'] = $_POST['contact_email'];
			$data['contact_address'] = $_POST['contact_address'];
			$data['contact_company'] = $_POST['contact_company'];
			$data['contact_message'] = $_POST['contact_message'];
			$db->insert('contact',$data);
			header('Content-Type: application/json');
			$datax['success'] = 1;
			$datax['message'] = 'Liên hệ của bạn đã được gửi đi';
			echo json_encode($datax);
			exit();
			}else{
			$datax['success'] = 0;
			$datax['message'] = 'Liên hệ không thể gửi đi';
			echo json_encode($datax);
			exit();
		}
		exit();
	}
	// if(empty($_SESSION['sortas'])) $_SESSION['sortas'] = 1;
	if($router){
		$gcatarr = Array ("router_url","router_frame","router_pro");if(substr($router, 0,1) == '/') $router = substr($router, 1);
		if($router == 'robots.txt'){
			header("Content-Type: text/plain");
			echo'User-agent: *
			Allow: /
			Sitemap: '.$sitelink.'/sitemap.xml';
			exit();
		}
		$_router = $db->where ('router_url',rtrim($router, "/"))->orderby('router_id','desc')->getOne("router",$gcatarr);
		if($db->count >0){
			$frame = $_router['router_frame'];
			$tin_id = $_router['router_pro'];
			$tin_url = $_router['router_url'];
		}
	}
	
	if($frame=='home'){
		$class_main = 'thishome';
		$class_search = ' bnvtsearch';
		$class_bnsearch = ' btvsearch';
		$class_thishome = ' thishome';
	}
	if($frame=='thankyou-book'){
		require_once('ajax/order-book.php');
		exit();
	}
	if($frame=='thankyou'){
		require_once('ajax/order.php');
		exit();
	}
	if($frame=='cat_news'){
		$gcatarr = Array ("cat_id","cat_name","cat_status","cat_stt", "cat_parent");
		$noidung_tintuc = $db->where ('cat_id',$tin_id)->getOne("cat_news");
		$theloai_id = $noidung_tintuc['cat_id'];
		$title=$noidung_tintuc['cat_name'];
	}
	if($frame=='page_view'){
		$noidung_tintuc = $db->where("tintuc_id", $tin_id)->getOne ("pages");
		$tintuc_id = $noidung_tintuc['tintuc_id'];
		$title=$noidung_tintuc['tintuc_name_vn'];
		if(file_exists($noidung_tintuc['tintuc_thumb'])){$noidung_tintuc['tintuc_thumb']=$noidung_tintuc['tintuc_thumb'];}else{$noidung_tintuc['tintuc_thumb'] = 'upload/default.jpg';}
		$thumb=$noidung_tintuc['tintuc_thumb'];
		$desc=$noidung_tintuc['tintuc_desc_vn'];
	}
	if($frame=='new_view'){
		$noidung_tintuc = $db->join("cat_news", "cat_news.cat_id=news.tintuc_cat", "LEFT")->where("tintuc_id", $tin_id)->getOne ("news");
		$tintuc_id = $noidung_tintuc['tintuc_id'];
		$title=$noidung_tintuc['tintuc_title'];
		if(file_exists($noidung_tintuc['tintuc_thumb'])){$noidung_tintuc['tintuc_thumb']=$noidung_tintuc['tintuc_thumb'];}else{$noidung_tintuc['tintuc_thumb'] = 'upload/default.jpg';}
		$thumb=$noidung_tintuc['tintuc_thumb'];
		$key=$noidung_tintuc['tintuc_keywords'];
		$desc=$noidung_tintuc['tintuc_description'];
	}
	if($frame=='search'){
		$title='Tìm Kiếm';
	}
	if($frame=='cart'){
		$msc='';
		if(!empty($_POST['coupon_code'])){
		if(check_voucher($_POST['coupon_code']) != 0){
			$coupon = $db->where("code", $_POST['coupon_code'])->getOne ("voucher");
			if($db->count > 0){
				if($coupon['used'] < $coupon['qty']){
					$_SESSION['coupon_name'] = $coupon['name'];
					$_SESSION['coupon_gia'] = $coupon['money'];
					$_SESSION['coupon_code'] = $coupon['code'];
					$_SESSION['coupon_tyle'] = $coupon['tyle'];
					$_SESSION['coupon_id'] = $coupon['id'];
					}else{
					$msc='<strong style="color:red">Mã giảm giá không hợp lệ vui lòng kiểm tra lại!.</strong>';	
				}
				}else{
				$msc='<strong style="color:red">Mã giảm giá không hợp lệ vui lòng kiểm tra lại!.</strong>';	
			}
			}else{
			$msc='<strong style="color:red">Mã giảm giá không hợp lệ vui lòng kiểm tra lại!.</strong>';	
			}
		}
		if(!empty($_POST['tongtiendonhang'])){
			if($cauhinh['cauhinh_sepay_demo']){
			$data['total'] =2000;
			}else{
			$data['total']     = addslashes($_POST['tongtiendonhang']);
			}
			$data['mua_ten']     = addslashes($_POST['billingName']);
			$data['mua_ghichu']     = addslashes($_POST['billingEmail']);
			$data['mua_phone']   = addslashes($_POST['billingPhone']);
			$data['mua_diachi']  = addslashes($_POST['billingAddress']);
			$data['nhan_ghichu'] = addslashes($_POST['note']);
			$data['donhang']     = json_encode ($_SESSION['cart']);
			if(!empty($_COOKIE['affiliate'])){
				if(!empty($_COOKIE['user_affiliate'])){
					if($_COOKIE['user_affiliate'] != $_COOKIE['affiliate'])
					{
						$data['affiliate']     = $_COOKIE['affiliate'];
					}
					}else{
					$data['affiliate']     = $_COOKIE['affiliate'];
				}
			} 
			if($_SESSION['coupon_check']){ 
			$data_voucher = $db->where("code", $_SESSION['coupon_code'])->getOne ("voucher");
				$data['coupon_code']     = $data_voucher['code'];
				$data['coupon_gia']     = $data_voucher['money'];
				$data['coupon_name']     = $data_voucher['name'];
				$data['coupon_id']     = $data_voucher['id'];
			}
			
			session_destroy();
			$_SESSION["shopping_cart"]='[]';
			$data['donhang_code']= 'DH'.date('YmdHis');
			$data['tong_aff']= $_SESSION['tong_aff'];
			$data['payment_status']= 'Unpaid';
			$data['donhang_type']= 1;
			$data['donhang_date']= time();
			$data['donhang_status']= 0;
			if(!empty($_COOKIE['sessuid'])){
			$data['donhang_user']= $_COOKIE['sessuid'];
			$data['mua_ghichu']     = addslashes($_COOKIE['user_mail']);
			}else{
			
			}
			@$db->insert ('donhang', $data);
			$_SESSION["shopping_cart"] ='';
			$_SESSION["send_mail"] = 1;
			$mail = new PHPMailer();
			$mail->isSMTP();
			$mail->SMTPDebug = SMTP::DEBUG_SERVER;
			$mail->Host = $mail_smtp_host;
			$mail->Port = $mail_smtp_port;
			$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
			$mail->SMTPAuth = true;
			$mail->CharSet = 'UTF-8';
			$mail->Username = $mail_smtp_user;
			$mail->Password = $mail_smtp_pass;
			$mail->setFrom($mail_smtp_user, 'SIM 4G');
			$mail->addReplyTo($mail_smtp_user, 'SIM 4G');
			$mail->addAddress($data['mua_ghichu'], $data['mua_ten']);
			$mail->addBCC($cauhinh['cauhinh_email']);
			$mail->Subject = $mail_smtp_subject;
			$mail->msgHTML(file_get_contents($cauhinh['cauhinh_siteurl'].'/thankyou?code='.$data['donhang_code']), __DIR__);
			$mail->AltBody = 'This is a plain-text message body';
			$mail->SMTPDebug  = 0; 
			if (!$mail->send()) {
			header("Location: thankyou?code=".$data['donhang_code']);
			} else {
			header("Location: thankyou?code=".$data['donhang_code']);
			}
			echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";

			header("Location: /thankyou?code=".$data['donhang_code']);
			exit();
		}
	}
	
if($frame=='cat_product'){
		$db->where ("cat_id", $tin_id);
		$cate = $db->getOne("cat_product");
		$title=$cate['cat_title'];
		$desc=Strip_tags(stripslashes($cate['cat_description']));
		$key=Strip_tags(stripslashes($cate['cat_keywords']));
	}
if($frame=='cat_noibat'){
	$tin_id=isset($_GET['id'])?($_GET['id']): 'null';
		$db->where ("cat_id", $tin_id);
		$cate = $db->getOne("cat_product");
		$title=$cate['cat_title'];
		$desc=Strip_tags(stripslashes($cate['cat_description']));
		$key=Strip_tags(stripslashes($cate['cat_keywords']));
	}
	if($frame=='pro_brand'){
		$db->where ("banner_id", $tin_id);
		$noidung_tintuc = $db->getOne("banner");
		$title=$noidung_tintuc['banner_name'];
	}
	if($frame=='pro_view'){
		$iframe_class ='single-product';
		$db->where ("product_id", $tin_id);
		$noidung_sanpham = $db->join("cat_product", "cat_product.cat_id=products.product_cat", "LEFT")->getOne("products");
		// print_r($noidung_sanpham);
		$thumb=$noidung_sanpham['product_thumb'];
		$title=$noidung_sanpham['product_title'];
		$desc=Strip_tags(stripslashes($noidung_sanpham['product_description']));
		$key=Strip_tags(stripslashes($noidung_sanpham['product_keywords']));
		// $cat=json_decode($noidung_sanpham['product_search'], true);
		// $db->where ("cat_id", end($cat));
		$db->where ("cat_id", $noidung_sanpham['product_cat']);
		$sanpham_cat = $db->getOne("cat_product");
		if(empty($_SESSION['product_view_'.$tin_id])){
			$dataview = Array ('product_view' => $db->inc(1));
			if(!$web_demo)
			$db->where("product_id", $tin_id)->update ('products', $dataview);
			$_SESSION['product_view_'.$tin_id] = 1;
		}
	}
	if($frame=='room_view'){
		$db->where ("product_id", $tin_id);
		$noidung_sanpham = $db->getOne("rooms");
		// print_r($noidung_sanpham);
		$thumb=$noidung_sanpham['product_thumb'];
		$title=$noidung_sanpham['product_title'];
		$desc=Strip_tags(stripslashes($noidung_sanpham['product_description']));
		$key=Strip_tags(stripslashes($noidung_sanpham['product_keywords']));
		if(empty($_SESSION['product_view_'.$tin_id])){
			$dataview = Array ('product_view' => $db->inc(1));
			if(!$web_demo)
			$db->where("product_id", $tin_id)->update ('products', $dataview);
			$_SESSION['product_view_'.$tin_id] = 1;
		}
	}
	if($frame=='checkout' || $frame=='account'){
		if($ac=='affiliate'){
			if(!empty($_POST['amount_rut'])){
				$user = $db->where ('user_id',$_COOKIE['sessuid'])->getOne("user");
				$amount = $_POST['amount_rut'];
				if($amount < 100000){echo 1;}else{
					if ($amount<= $user['user_tien']) {
					$data_i['user'] = $_COOKIE['sessuid'];
					$data_i['noidung'] = 'Lệnh từ affiliate yêu cầu rút tiền.';
					$data_i['tien'] = $amount;
					$data_i['thoigian'] = time();
					$data_i['status'] = 0;
					$db->insert('ruttien',$data_i);
					echo'<script>alert("Đã gửi lệnh rút tiền thành công!\n Lệnh đang được xử lý!");window.location.href = "account?ac=affiliate";</script>';exit();
					//header("Location: account?ac=affiliate");
						} else {
					}
				}
			}
			
		}
		if($ac=='voucher'){
			if(!empty($_POST['diem_rut'])){
			$tyle =1000 / $cauhinh['cauhinh_diemdoitien'];
			$thanhtien=$_POST['diem_rut']*$tyle;
				ghitien($_COOKIE['sessuid'],$thanhtien,'+',"Đổi <strong>".number_format($_POST['diem_rut'],0,",",".")."</strong> điểm thành tiền.");
				ghidiem($_COOKIE['sessuid'],$_POST['diem_rut'],'-','Đổi điểm thành tiền.');
			echo'<script>alert("Đổi điểm thành công!\n Vào phần Affiliate để xem biến động số dư!");window.location.href = "account?ac=affiliate";</script>';exit();
			}
			
		}
		if($ac=='inquiries'){
			if(!empty($_POST)){
				$datadon['tensanpham'] = $_POST['tensanpham'];
				$datadon['size'] = json_encode($_POST['size']);
				$datadon['soluong'] = $_POST['soluong'];
				$datadon['tenvai'] = $_POST['tenvai'];
				$datadon['soluongmau'] = $_POST['soluongmau'];
				$datadon['item'] = $_POST['item'];
				$datadon['ghichu'] = $_POST['ghichu'];
				$datadon['time'] = time();
				$datadon['groups'] = $_POST['group'];
				$datadon['member'] = $_COOKIE['member_id'];
				$datadon['status'] = 0;
				$id = $db->insert('baogiasanpham', $datadon);
				if($id){
					$extensions = array("jpeg","gif","webp","jpg","png","JPEG","GIF","WEBP","JPG","PNG");
					$dir = ''.$thumucup.'/';
					$dirg = $thumucghi.'/';
					if(!empty($_FILES['image0']['name'])){
						foreach($_FILES['image0']['tmp_name'] as $key => $tmp_name ){
							$rand5=substr(str_shuffle(str_repeat('abcdefghijklmnopqrstuvwxyz0123456789',9)),0,8);
							$file_name = $_FILES['image0']['name'][$key];
							$file_tmp =$_FILES['image0']['tmp_name'][$key];
						$extsmall=strrchr($file_name, ".");
						$tmp = explode('.', $file_name);
						$extension=$tmp[1];
						$file_ext= end($tmp);
						if(in_array($file_ext,$extensions ) === true)
						if(move_uploaded_file($file_tmp,$dirg.$rand5.$extsmall))
						{
							$url=$dirg.$rand5.$extsmall;
							$datax['images_groups'] = $_POST['group'].'-hinhsanpham';
							$datax['images_link'] = $url;
							$id = $db->insert('images', $datax);
						}
						}
					}
					if(!empty($_FILES['image1']['name'])){
						foreach($_FILES['image1']['tmp_name'] as $key => $tmp_name ){
							$rand5=substr(str_shuffle(str_repeat('abcdefghijklmnopqrstuvwxyz0123456789',9)),0,8);
							$file_name = $_FILES['image1']['name'][$key];
							$file_tmp =$_FILES['image1']['tmp_name'][$key];
							$extsmall=strrchr($file_name, ".");
							$tmp = explode('.', $file_name);
							$extension=$tmp[1];
							$file_ext= end($tmp);
							if(in_array($file_ext,$extensions ) === true)
							if(move_uploaded_file($file_tmp,$dirg.$rand5.$extsmall))
							{
								$url=$dirg.$rand5.$extsmall;
								$datat['images_groups'] = $_POST['group'].'-techpack';
								$datat['images_link'] = $url;
								$id = $db->insert('images', $datat);
							}
						}
					}
					if(!empty($_FILES['image2']['name'])){
						foreach($_FILES['image2']['tmp_name'] as $key => $tmp_name ){
							$rand5=substr(str_shuffle(str_repeat('abcdefghijklmnopqrstuvwxyz0123456789',9)),0,8);
							$file_name = $_FILES['image2']['name'][$key];
							$file_tmp =$_FILES['image2']['tmp_name'][$key];
							$extsmall=strrchr($file_name, ".");
							$tmp = explode('.', $file_name);
							$extension=$tmp[1];
							$file_ext= end($tmp);
							if(in_array($file_ext,$extensions ) === true)
							if(move_uploaded_file($file_tmp,$dirg.$rand5.$extsmall))
							{
								$url=$dirg.$rand5.$extsmall;
								$datav['images_groups'] = $_POST['group'].'-vai';
								$datav['images_link'] = $url;
								$id = $db->insert('images', $datav);
							}
						}
					}
					header("Location: account?ac=orders");
					}else{
					header("Location: account");
				}
			}
			
		}
		if($act=='logout'){
			$past = time() - 3600;
			foreach ( $_COOKIE as $key => $value )
			{
				setcookie( $key, $value, $past, '/' );
			}
			header("Location: account");
		}
		if(!empty($_POST)){
			if(!empty($_POST['dangnhap'])){
				$data = $db->where('member_pass',md5($_POST['password']))->where('member_email',$_POST['mail'])->getOne('member');
				if($db->count >0){
					setcookie('member_name',$data['member_hoten'], time() + (86400 * 30), "/");
					setcookie('member_id',$data['member_id'], time() + (86400 * 30), "/");
					setcookie('member_mail', $data['member_email'], time() + (86400 * 30), "/");
					setcookie('password',  md5($data['member_pass']), time() + (86400 * 30), "/");
					header("Location: account");
					}else{
					header("Location: account?act=login-fasle");
				}
				exit();
			}
			if(!empty($_POST['dangky'])){
			$db->where('member_email',$_POST['email'])->getOne('member');
			if($db->count >0){
			header("Location: account?ac=signup&act=mail-false");
			}else{
			$data['member_email'] = $_POST['email'];
			$data['member_pass'] = md5($_POST['password']);
			$data['member_hoten'] = $_POST['hoten'];
			$data['member_didong'] = $_POST['phone'];
			$data['member_diachi'] = $_POST['diachi'];
			$id = $db->insert('member', $data);
			setcookie('member_name',$data['member_hoten'], time() + (86400 * 30), "/");
			setcookie('member_id',$id, time() + (86400 * 30), "/");
			setcookie('member_mail', $data['member_email'], time() + (86400 * 30), "/");
			setcookie('password',  md5($data['member_pass']), time() + (86400 * 30), "/");
			header("Location: account");
			}
			
			exit();
			}
			
			if(!empty($_POST['update'])){
			if($_POST['password'] !='') $data['member_pass'] = md5($_POST['password']);
			$data['member_hoten'] = $_POST['hoten'];
			$data['member_didong'] = $_POST['phone'];
			$data['member_diachi'] = $_POST['diachi'];
			$id = $db->update('member', $data);
			header("Location: account?ac=profile");
			}
			}
			if($item !=''){
			$noidung_sanpham = $db->where ("product_id", $item)->getOne("products");
			// print_r($noidung_sanpham);
			$thumb=$noidung_sanpham['product_thumb'];
			$title=$noidung_sanpham['product_title'];
			$desc=Strip_tags(stripslashes($noidung_sanpham['product_description']));
			$key=Strip_tags(stripslashes($noidung_sanpham['product_keywords']));
			$cat=json_decode($noidung_sanpham['product_search'], true);
			$db->where ("cat_id", end($cat));
			$sanpham_cat = $db->getOne("cat_product");
			if(empty($_SESSION['product_view_'.$tin_id])){
			$dataview = Array ('product_view' => $db->inc(1));
			if(!$web_demo)
			$db->where("product_id", $tin_id)->update ('products', $dataview);
			$_SESSION['product_view_'.$tin_id] = 1;
			}
			}
			}
			require_once("source/head.php");
			require_once("source/frame.php");
			require_once("source/footer.php");
			ob_flush();
			?>														