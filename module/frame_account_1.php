<?php 
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\SMTP;
?>
<div class="page-title-inner flex-row  medium-flex-wrap container">
	<div class="flex-grow medium-text-center">
		<div class="is-medium">
			<nav class="woocommerce-breadcrumb breadcrumbs ">Tài khoản</nav>
		</div>
	</div>
</div>
</div>
<div class="bootstrap-wrapper container mt-5">
	<div class="row">
		<?php
			if (!isset($_COOKIE['username'])) {
				
				$randomt = substr(str_shuffle("1234567890"), 0, 5);
				$ac=isset($_GET['ac'])?($_GET['ac']): '';
				$ms='Hãy đăng nhập để bắt đầu phiên làn việc của bạn!';
				if (isset($_COOKIE['username'])) {
					header("Location: index.html");
				}
				$mssv='';
				if($ac == 'signup-ok'){
					$ms='<p style="color:red">Đăng ký tài khoản thành công!</p>';
				}
				if($ac == 'forgot-password'){
					$ms='';
				}
				if($ac == 'change-password'){
					$ms='';
					$db->where ('user_changepass',$_GET['code']);
					$row = $db->getOne("user");
					if ($db->count == 0){
						header("Location: index.html");
					}
				}
				if (isset($_POST['btnChange'])){
					if(isset($_POST['txtPass'])){
						$db->where ('user_changepass',$_GET['code']);
						if ($db->count > 0){
							$codechangepass = md5(time());
							$data_user['user_pass']=$_POST['txtPass'];
							$data_user['user_changepass']='';
							$uid=$db->where ('user_changepass',$_GET['code'])->update("user",$data_user);
							$ms='<p style="color:red">Mật khẩu của bạn đã được cập nhật, bạn có thể đăng nhập ngay bay giờ!</p>';
							}else{
							$ms='<p style="color:red">Thông tin không đúng, vui lòng kiểm tra lại!</p>';
						}
					}
				}
				if (isset($_POST['btnForgot'])){
					$db->where ('user_email',$_POST['txtMail']);
					$row = $db->getOne("user");
					if ($db->count > 0){
						$codechangepass = md5(time());
						$data_user['user_changepass']=$codechangepass;
						$uid=$db->where ('user_email',$_POST['txtMail'])->update("user",$data_user);
						$ms='<p style="color:red">Yêu cầu đổi mật khẩu đã được gửi đến mail của bạn!</p>';
						$html_mail='<!DOCTYPE html>
						<html>
						<head>
						<title>Khôi phục mật khẩu</title>
						<style>
						/* Định dạng CSS cho email */
						body {
						font-family: Arial, sans-serif;
						background-color: #f2f2f2;
						padding: 20px;
						}
						
						.container {
						max-width: 600px;
						margin: 0 auto;
						background-color: #fff;
						padding: 20px;
						border-radius:   
						5px;
						}
						
						.button {
						background-color: #4CAF50; /* Màu xanh lá */
						color: white;
						padding: 15px 32px;
						text-align: center;
						text-decoration: none;
						display: inline-block;
						font-size: 16px;
						margin: 4px 2px;
						cursor: pointer;   
						
						border-radius: 4px;
						}
						</style>
						</head>
						<body>
						<div class="container">   
						
						<h2>Khôi phục mật khẩu</h2>
						<p>Bạn đã yêu cầu khôi phục mật khẩu. Vui lòng nhấp vào nút bên dưới để đặt lại mật khẩu của bạn.</p>
						<a href="'.$cauhinh['cauhinh_siteurl'].'/account?ac=change-password&code='.$codechangepass.'" class="button">Đổi mật khẩu</a>
						<p>Nếu bạn không yêu cầu khôi phục mật khẩu, vui lòng bỏ qua email này.</p>
						</div>
						</body>
						</html>';
						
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
						$mail->addAddress($row['user_email'], $row['user_hoten']);
						$mail->Subject = 'Yêu cầu đổi mật khẩu mới';
						$mail->msgHTML($html_mail, __DIR__);
						$mail->AltBody = 'This is a plain-text message body';
						$mail->SMTPDebug  = 0; 
						if (!$mail->send()) {
							} else {
							// $mail->ErrorInfo;
							// exit();
						}
						
						
						
						
						
						
						
						
						
						
						
						
						
						
						
						
						
						
						
						
						
						}else{
						$ms='<p style="color:red">Thông tin không đúng, hoạc đã yêu cầu trước đó, vui lòng kiểm tra lại!</p>';
					}
				}
				if (isset($_POST['btnLogin'])){
					if(1==1){
						$username =($_POST['txtMail']);
						$password = md5(md5('#'.$username.$_POST['txtPwdl']));
						$db->where ('user_name',$username);
						$db->where ('user_pass',$_POST['txtPwdl']);
						$row = $db->getOne("user");
						if ($db->count > 0){
							if(md5($username) == md5($row['user_name'])){
								@mkdir('../'.$thumucghi,0777);
								setcookie('sesshoten',$row['user_hoten'], time() + (86400 * 30), "/");
								setcookie('sessuid', $row['user_id'], time() + (86400 * 30), "/");
								setcookie('user_level', $row['user_level'], time() + (86400 * 30), "/");
								setcookie('user_mail', $row['user_email'], time() + (86400 * 30), "/");
								setcookie('user_affiliate', $row['user_affiliate'], time() + (86400 * 30), "/");
								setcookie('username', $username, time() + (86400 * 30), "/");
								setcookie('password',  md5($password), time() + (86400 * 30), "/");
								header('Location: /account');
							}else{$ms='Thông tin đăng nhập không hợp lệ!';}
						}else{$ms='Lỗi tên đăng nhập hoạc mật khẩu!';}
					}else{$ms='Mã bảo vệ không chính xác!';}
				}
				$mss='';
				if (isset($_POST['btnSignup'])){
					if(1==1){
						$db->where ('user_name',$_POST['user_name']);
						$db->orwhere ('user_email',$_POST['txtMail']);
						$row = $db->getOne("user");
						if ($db->count > 0){
							$mss ='Tên đăng nhập hoạc địa chỉ email đã tồn tại. Vui lòng thử lại!';
							}else{
							$data_user['user_hoten']=$_POST['hoten'];
							$data_user['user_name']=$_POST['user_name'];
							$data_user['user_sodienthoai']=$_POST['txtPhone'];
							$data_user['user_didong']=$_POST['txtPhone'];
							$data_user['user_email']=$_POST['txtMail'];
							$data_user['user_pass']=$_POST['txtPwdl'];
							$data_user['user_avatar']='uploads/avatar.png';
							$data_user['user_thongtinthanhtoan']='<strong>Ngần Hàng:<br>Số tài khoản:<br>Chủ tài khoản:</strong>';
							
							if(!empty($_COOKIE['affiliate'])){
								$data_user['user_affiliate_mem']=$_COOKIE['affiliate'];
							}
							$data_user['user_level']=3;
							$data_user['user_diem']=$cauhinh['cauhinh_diemdangkytaikhoan'];
							$uid=$db->insert("user",$data_user);
							if($uid){
								ghidiem($uid,$cauhinh['cauhinh_diemdangkytaikhoan'],'+','Điểm đăng ký thành viên mới.');
								if(!empty($_COOKIE['affiliate'])){
									$data_user['user_affiliate_mem']=$_COOKIE['affiliate'];
									$usf=$db->where('user_affiliate',$_COOKIE['affiliate'])->getOne('user');
									ghidiem($usf['user_id'],$cauhinh['cauhinh_diemgioithieubanbe'],'+','Điểm giới thiệu thành viên mới: '.$data_user['user_hoten'].'.');
								}
								header('Location: /account?ac=signup-ok');
								}else{
								$mss ='Tên đăng nhập hoạc địa chỉ email đã tồn tại. Vui lòng thử lại!';
							}
						}
					}
				}
				if($ac == 'sign-up'){
				?>
				<div class="col-lg-4 offset-lg-4">
					<div class="login-main"> 
						<form autocomplete="off" class="theme-form" action="" method="post"
						<h4>Đăng ký tài khoản</h4>
						<p>Nhập thông tin cá nhân của bạn để tạo tài khoản</p>
						<p style="color:red"><?php echo $mss;?></p>
						<div class="form-group">
							<label class="col-form-label pt-0">Họ tên</label>
							<div class="row g-2">
								<div class="col-12">
									<input class="form-control" name="hoten" type="text" required="" placeholder="Họ tên">
								</div>
							</div>
						</div>
						<div class="form-group">
							<label class="col-form-label">Tên đăng nhập</label>
							<input class="form-control" type="text" name="user_name" required="" placeholder="Usename">
						</div>
						<div class="form-group">
							<label class="col-form-label">Số điện thoại</label>
							<input class="form-control" type="tel" required="" name="txtPhone" placeholder="Số điện thoại">
						</div>
						<div class="form-group">
							<label class="col-form-label">Địa chỉ Email</label>
							<input class="form-control" type="email" required="" name="txtMail" placeholder="Email">
						</div>
						<div class="form-group" style="display: flow-root;">
							<label class="col-form-label">Mật khẩu</label>
							<div class="form-input position-relative">
								<input id="myPassword" style="width: 89%; float: left;" autocomplete="off" class="form-control" type="password" name="txtPwdl" required="" placeholder="Mật khẩu">
								<div class="show-hide" style="width: 10%;float: left;"><a onclick="togglePasswordVisibility()"><img style="width: 24px;opacity: 0.6;cursor: pointer; margin-left: 8px;" src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiA/PjwhRE9DVFlQRSBzdmcgIFBVQkxJQyAnLS8vVzNDLy9EVEQgU1ZHIDEuMS8vRU4nICAnaHR0cDovL3d3dy53My5vcmcvR3JhcGhpY3MvU1ZHLzEuMS9EVEQvc3ZnMTEuZHRkJz48c3ZnIGhlaWdodD0iNTEycHgiIGlkPSJMYXllcl8xIiBzdHlsZT0iZW5hYmxlLWJhY2tncm91bmQ6bmV3IDAgMCA1MTIgNTEyOyIgdmVyc2lvbj0iMS4xIiB2aWV3Qm94PSIwIDAgNTEyIDUxMiIgd2lkdGg9IjUxMnB4IiB4bWw6c3BhY2U9InByZXNlcnZlIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIj48Zz48cGF0aCBkPSJNNDQ3LjEsMjU2LjJDNDAxLjgsMjA0LDMzOS4yLDE0NCwyNTYsMTQ0Yy0zMy42LDAtNjQuNCw5LjUtOTYuOSwyOS44QzEzMS43LDE5MSwxMDMuNiwyMTUuMiw2NSwyNTVsLTEsMWw2LjcsNi45ICAgQzEyNS44LDMxOS4zLDE3My40LDM2OCwyNTYsMzY4YzM2LjUsMCw3MS45LTExLjksMTA4LjItMzYuNGMzMC45LTIwLjksNTcuMi00Ny40LDc4LjMtNjguOGw1LjUtNS41TDQ0Ny4xLDI1Ni4yeiBNMjU2LDMzNiAgIGMtNDQuMSwwLTgwLTM1LjktODAtODBjMC00NC4xLDM1LjktODAsODAtODBjNDQuMSwwLDgwLDM1LjksODAsODBDMzM2LDMwMC4xLDMwMC4xLDMzNiwyNTYsMzM2eiIvPjxwYXRoIGQ9Ik0yNTAuNCwyMjYuOGMwLTYuOSwyLTEzLjQsNS41LTE4LjhjLTI2LjUsMC00Ny45LDIxLjYtNDcuOSw0OC4yYzAsMjYuNiwyMS41LDQ4LjEsNDcuOSw0OC4xczQ4LTIxLjUsNDgtNDguMXYwICAgYy01LjQsMy41LTExLjksNS41LTE4LjgsNS41QzI2NiwyNjEuNiwyNTAuNCwyNDYsMjUwLjQsMjI2Ljh6Ii8+PC9nPjwvc3ZnPg=="></a></div>
							</div>
						</div>
						<div class="form-group mb-0">
							<div class="checkbox p-0">
								<input id="checkbox1" required="" type="checkbox">
								<label class="text-muted" for="checkbox1">Đồng ý với<a class="ms-2" href="/dieu-khoan"> các điều khoản.</a></label>
							</div>
							<button class="btn btn-primary btn-block w-100" name="btnSignup" type="submit">Đăng ký</button>
						</div>
						<p class="mt-4 mb-0 text-center">Bạn đã có tài khoản?<a class="ms-2" href="account">Đăng nhập</a></p>
					</form>
				</div>
			</div>
			
			<?php }else if($ac == 'forgot-password'){?>
			<div class="col-lg-4 offset-lg-4">
				<div class="login-main"> 
					<form autocomplete="off" class="theme-form" action="" method="post">
						<h4>Quên mật khẩu</h4>
						<p style="color:red"><?php echo $ms;?></p>
						<div class="form-group">
							<label class="col-form-label">Email của bạn</label>
							<input autocomplete="off" class="form-control" required type="email" name="txtMail" required="" placeholder="Email của bạn">
						</div>
						<div class="form-group mb-0">
							<button class="btn btn-primary btn-block w-100" name="btnForgot" type="submit">Gửi yêu cầu</button>
						</div>
						<p class="mt-4 mb-0 text-center">Bạn đã nhớ tài khoản? <a class="ms-2" href="account">Đăng nhập</a></p>
					</form>
				</div>
			</div>
			<?php }else if($ac == 'change-password'){?>
			<div class="col-lg-4 offset-lg-4">
				<div class="login-main"> 
					<form autocomplete="off" class="theme-form" action="" method="post">
						<h4>Đổi mật khẩu</h4>
						<p style="color:red"><?php echo $ms;?></p>
						<div class="form-group">
							<label class="col-form-label">Nhập mật khẩu mới</label>
							<input autocomplete="off" class="form-control" required type="password" name="txtPass" required="" placeholder="Nhập mật khẩu mới">
						</div>
						<div class="form-group mb-0">
							<button class="btn btn-primary btn-block w-100" name="btnChange" type="submit">Gửi mật khẩu</button>
						</div>
						<p class="mt-4 mb-0 text-center">Bạn đã nhớ tài khoản? <a class="ms-2" href="account">Đăng nhập</a></p>
					</form>
				</div>
			</div>
			<?php }else{?>
			<div class="col-lg-4 offset-lg-4">
				<div class="login-main"> 
					<form autocomplete="off" class="theme-form" action="" method="post">
						<h4>Đăng nhập</h4>
						<p style="color:red"><?php echo $ms;?></p>
						<div class="form-group">
							<label class="col-form-label">Tên đăng nhập</label>
							<input autocomplete="off" class="form-control" type="text" name="txtMail" required="" placeholder="Usename">
						</div>
						<div class="form-group" style="display: flow-root;">
							<label class="col-form-label">Mật khẩu</label>
							<div class="form-input position-relative">
								<input style="width: 89%; float: left;" autocomplete="off" id="myPassword" class="form-control" type="password" name="txtPwdl" required="" placeholder="Mật khẩu">
								<div class="show-hide" style="width: 10%;float: left;"><a onclick="togglePasswordVisibility()"><img style="cursor: pointer;width: 30px;opacity: 0.6; margin-left: 8px;" src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiA/PjwhRE9DVFlQRSBzdmcgIFBVQkxJQyAnLS8vVzNDLy9EVEQgU1ZHIDEuMS8vRU4nICAnaHR0cDovL3d3dy53My5vcmcvR3JhcGhpY3MvU1ZHLzEuMS9EVEQvc3ZnMTEuZHRkJz48c3ZnIGhlaWdodD0iNTEycHgiIGlkPSJMYXllcl8xIiBzdHlsZT0iZW5hYmxlLWJhY2tncm91bmQ6bmV3IDAgMCA1MTIgNTEyOyIgdmVyc2lvbj0iMS4xIiB2aWV3Qm94PSIwIDAgNTEyIDUxMiIgd2lkdGg9IjUxMnB4IiB4bWw6c3BhY2U9InByZXNlcnZlIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIj48Zz48cGF0aCBkPSJNNDQ3LjEsMjU2LjJDNDAxLjgsMjA0LDMzOS4yLDE0NCwyNTYsMTQ0Yy0zMy42LDAtNjQuNCw5LjUtOTYuOSwyOS44QzEzMS43LDE5MSwxMDMuNiwyMTUuMiw2NSwyNTVsLTEsMWw2LjcsNi45ICAgQzEyNS44LDMxOS4zLDE3My40LDM2OCwyNTYsMzY4YzM2LjUsMCw3MS45LTExLjksMTA4LjItMzYuNGMzMC45LTIwLjksNTcuMi00Ny40LDc4LjMtNjguOGw1LjUtNS41TDQ0Ny4xLDI1Ni4yeiBNMjU2LDMzNiAgIGMtNDQuMSwwLTgwLTM1LjktODAtODBjMC00NC4xLDM1LjktODAsODAtODBjNDQuMSwwLDgwLDM1LjksODAsODBDMzM2LDMwMC4xLDMwMC4xLDMzNiwyNTYsMzM2eiIvPjxwYXRoIGQ9Ik0yNTAuNCwyMjYuOGMwLTYuOSwyLTEzLjQsNS41LTE4LjhjLTI2LjUsMC00Ny45LDIxLjYtNDcuOSw0OC4yYzAsMjYuNiwyMS41LDQ4LjEsNDcuOSw0OC4xczQ4LTIxLjUsNDgtNDguMXYwICAgYy01LjQsMy41LTExLjksNS41LTE4LjgsNS41QzI2NiwyNjEuNiwyNTAuNCwyNDYsMjUwLjQsMjI2Ljh6Ii8+PC9nPjwvc3ZnPg=="></a></div>
							</div>
						</div>
						<div class="form-group mb-0">
							<button class="btn btn-primary btn-block w-100" name="btnLogin" type="submit">Đăng nhập</button>
						</div>
						<p class="mt-4 mb-0 text-center">Bạn quên mật khẩu?<a class="ms-2" href="account?ac=forgot-password">Đổi mật khẩu</a></p>
						<p class="mt-4 mb-0 text-center">Bạn chưa có tài khoản?<a class="ms-2" href="account?ac=sign-up">Đăng ký</a></p>
					</form>
				</div>
			</div>
		<?php }?>
		<script>
			function togglePasswordVisibility() {
				const passwordInput = document.getElementById('myPassword');
				if (passwordInput.type === 'password') {
					passwordInput.type = 'text';
					} else {
					passwordInput.type = 'password';
				}
			}
		</script>
		<style>
			
		</style>
		<?php }else{
			$user = $db->where ('user_id',$_COOKIE['sessuid'])->getOne("user");
			if($user['user_level'] == 1){exit('<script>window.location.href = "/dashboard"</script>');}
			
		?>
		<div class="col-lg-3 col-md-4 col-sm-12 mb-4">
			<aside class="sidebar">
				<ul class="list-group"> 
					<li class="list-group-item"><i class="far fa-user"></i> <a href="account">Thông Tin Tài Khoản</a></li>
					<li class="list-group-item"><i class="fas fa-shopping-cart"></i> <a href="account?ac=orders">Đơn Hàng</a></li>
					<li class="list-group-item"><i class="fas fa-network-wired"></i> <a href="account?ac=affiliate">Affiliate</a></li>
					<li class="list-group-item"><i class="far fa-money-bill-alt"></i> <a href="account?ac=info_pay">Thông tin thanh toán</a></li>
					<li class="list-group-item"><i class="fas fa-wallet"></i> <a href="account?ac=voucher">Điểm thưởng</a></li>
					<li class="list-group-item"><i class="fas fa-sign-out-alt"></i> <a href="account?act=logout">Đăng xuất</a></li>
				</ul>
			</aside>
		</div>
		<div class="col-lg-9 col-md-8 col-sm-12">
			<?php if($ac == ''){?>
				<section class="account-details">
					<h2 class="mb-4">Thông Tin Tài Khoản</h2>
					<?php if($act == ''){
					?>
					<form>
						<div class="row">
							<div class="col-sm-8">
								<div class="form-group">
									<span for="name">Họ tên: <strong><?php echo $user['user_hoten'];?></strong></span>
								</div>
								<div class="form-group">
									<span for="email">Email: <strong><?php echo $user['user_email'];?></strong></span>
								</div>
								<div class="form-group">
									<span for="email">Số điện thoại: <strong><?php echo $user['user_didong'];?></strong></span>
								</div>
								<div class="form-group">
									<span for="email">Tên đăng nhập: <strong><?php echo $user['user_name'];?></strong></span>
								</div>
								<a type="submit" href="account?act=edit" class="btn btn-primary">Cập nhật thông tin</a>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label for="example-text-input" class="col-form-label">Ảnh đại diện</label><br>
									
									<img src="<?php echo $user['user_avatar'];?>" id="blah" class="thumbnail" border="0" width="220px">
									<br>
								</div>
							</div>
						</div>
					</form>
					<?php }else{
						if(!empty($_POST)){
							$data_user['user_hoten']=$_POST['hoten'];
							$data_user['user_sodienthoai']=$_POST['txtPhone'];
							$data_user['user_didong']=$_POST['txtPhone'];
							$data_user['user_avatar']=$_POST['user_avatar'];
							if(!empty($_POST['txtPwdl'])){
								$data_user['user_pass']=$_POST['txtPwdl'];
							}
							if($db->where ('user_id',$_COOKIE['sessuid'])->update("user",$data_user)){
								$user = $db->where ('user_id',$_COOKIE['sessuid'])->getOne("user");
							}
						}
						
						
					?>
					<form action="" method="post">
						<div class="row">
							<div class="col-sm-8">
								<div class="form-group">
									<label for="hoten">Họ tên</label>
									<input type="text" name="hoten" id="hoten" class="form-control" value="<?php echo $user['user_hoten'];?>" placeholder="Nhập tên">
								</div>
								<div class="form-group">
									<label for="email">Email</label>
									<input type="email" id="email" class="form-control" value="<?php echo $user['user_email'];?>" disabled placeholder="Nhập email">
								</div>
								<div class="form-group">
									<label for="gfdsad">Số điện thoại</label>
									<input type="text" name="txtPhone" id="gfdsad" class="form-control" value="<?php echo $user['user_didong'];?>" placeholder="Số điện thoại">
								</div>
								<div class="form-group">
									<label for="dsfdsdsdf">Tên đăng nhập</label>
									<input type="text" class="form-control" value="<?php echo $user['user_name'];?>" disabled placeholder="Tên đăng nhập">
									<input type="hidden" class="user_avatar" value="<?php echo $user['user_avatar'];?>" name="user_avatar" placeholder="Tên đăng nhập">
								</div>
								<div class="form-group">
									<label for="password">Mật khẩu</label>
									<input type="text" name="txtPwdl" id="password" class="form-control" placeholder="Nhập mật khẩu">
								</div>
								<button type="submit" class="btn btn-primary">Cập Nhật</button>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label for="example-text-input" class="col-form-label">Ảnh đại diện</label><br>
									<img src="<?php echo $user['user_avatar'];?>" id="blah" class="thumbnail" border="0" width="220px">
									<br>
									
									<div class="fileUpload btn btn-sm btn-primary" for="uploadBtn">
										<span>Chọn file</span>
										<input id="uploadBtn" style="opacity: 0;"accept="image/png, image/jpeg" class="upload" type="file">
									</div>
								</div>
							</div>
						</div>
					</form>
					<script>
						
						function readURL(input) {
							if (input.files && input.files[0]) {
								var reader = new FileReader();
								
								reader.onload = function (e) {
									$('#image_upload_preview').attr('src', e.target.result);
								}
								
								reader.readAsDataURL(input.files[0]);
							}
						}
						$("#uploadBtn").change(function () {
							readURL(this,$(this).data('id'));
							var formData = new FormData();
							formData.append('file', $(this)[0].files[0]);
							$.ajax({
								url: "dashboard/source/icon.php", // Change name according to your php script to handle uploading on server
								type: 'post',
								context: this,
								data: formData,
								dataType: 'json',
								processData: false,
								contentType: false,
								error: function(request) {
									alert('Có lỗi đã xảy ra trong khi tải lên ảnh.');
								},
								success: function(json) {
									if(json.loi==0){
										$('.user_avatar').val(json.url);
										$('#blah').attr('src',json.url);
										$('.op_img'+$(this).data('id')).val(json.url);
										// $(this).parent('.row').find(".image_link").val(json.url)
										}else{
										alert(json.loinhan)
									}
								}
							});
						});
					</script>
					<?php }?>
				</section>
			<?php }?>
			<?php if($ac == 'voucher'){?>
				
				<div class="card">
					<div class="col-md-12 col-xl-12">
						<div class="card-body mrketplacece">
							<ul class="nav nav-tabs" id="myTab" role="tablist">
								<li class="nav-item" role="presentation">
									<button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Thông tin cơ bản</button>
								</li>
								<!--li class="nav-item" role="presentation">
									<button class="nav-link" id="ruttien-tab" data-bs-toggle="tab" data-bs-target="#ruttien" type="button" role="tab" aria-controls="ruttien" aria-selected="true">Lịch sử rút tiền</button>
								</li-->
								<li class="nav-item" role="presentation">
									<button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab" aria-controls="history" aria-selected="false">Biến động số dư</button>
								</li>
							</ul>
							<div class="accordin-market">
								<div class="tab-content" id="myTabContent">
									
									<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
									<div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
										<div class="accordin-market">
											<div class="row">
												<div class="col-lg-6 col-12">
													<div class="lienket" style="padding: 10px;">
														Mã giới thiệu: <span onclick="selectText('urlsharesxx')" id="urlsharesxx" style="border: 1px dotted;padding: 5px;background: #ededed;"><?php echo '<strong style="color:red">'.$user['user_affiliate'].'</strong>';?></span><a class="bt-all btn-success" style="border-radius: 0px;padding: 7px 10px;" copytoclipboard="<?php echo $user['user_affiliate'];?>" href="javascript:void(0);" data-bs-toggle="tooltip" aria-label="Copied!" data-bs-original-title="Copied!" data-original-title="Copied!"><span class="btn-inner"><i class="fa fa-copy"></i></span></a>
													</div>
													
													<div class="lienket" style="padding: 10px;">
														Liên kết giới thiệu của bạn: <span onclick="selectText('urlsharesx')" id="urlsharesx" style="border: 1px dotted;padding: 5px;background: #ededed;"><?php echo $cauhinh['cauhinh_siteurl'].'?aff=<strong style="color:red">'.$user['user_affiliate'].'</strong>';?></span><a class="bt-all btn-success" style="border-radius: 0px;padding: 7px 10px;" copytoclipboard="<?php echo $cauhinh['cauhinh_siteurl'].'?aff='.$user['user_affiliate'];?>" href="javascript:void(0);" data-bs-toggle="tooltip" aria-label="Copied!" data-bs-original-title="Copied!" data-original-title="Copied!"><span class="btn-inner"><i class="fa fa-copy"></i></span></a>
													</div>
												</div>
												<div class="col-lg-6 col-12">
													<div class="lienket" style="padding: 10px;">
														Số điểm:<br> <strong style="color:red"><?php echo number_format($user['user_diem'],0,",",".").' ₫';?></strong>
														<br>
														<br>
														<?php
															echo '<a href="javascript:;" class="btn btn-primary"  class="btn btn-primary" data-toggle="modal" data-target="#ModalRutTien">Đổi điểm</a>';
														?>
														<div class="modal fade" id="ModalRutTien" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
															<div class="modal-dialog" role="document">
																<div class="modal-content">
																	<div class="modal-header">
																		<h5 class="modal-title" id="exampleModalLabel">Rút tiền</h5>
																		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																			<span aria-hidden="true">&times;</span>
																		</button>
																	</div>
																	<div class="modal-body">
																		<form id="withdrawForm" action="" method="post">
																			<div class="mb-3">
																				Số điểm khả dụng: <strong style="color:red"><?php echo number_format($user['user_diem'],0,",",".");?></strong><br>
																			<span><strong style="color:red"><?php echo @$cauhinh['cauhinh_diemdoitien'];?></strong> điểm đôi được <strong style="color:red">1.000</strong>₫</strong></span>
																			<br>
																			<label for="diem_rut" class="form-label">Số điểm cần đổi</label>
																			<input type="number" class="form-control" id="diem_rut" name="diem_rut" required>
																		</div>
																		<div id="result"></div>
																		<button type="submit" class="btn btn-primary" id="submitBtn" disabled>Xác nhận</button>
																	</form>
																</div>
																<div class="modal-footer">
																	<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
																</div>
															</div>
														</div>
													</div>
													<br>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="tab-pane fade" id="history" role="tabpanel" aria-labelledby="history-tab">
									<div class="accordin-market">
										
										<table class="table">
											<thead>
												<tr>
													<th scope="col">STT</th>
													<th scope="col">Thời gian</th>
													<th scope="col">Nội dung</th>
													<th scope="col">Biến động</th>
												</tr>
											</thead>
											<tbody> 
												<?php
													$tien_user = $db->where("user",$user['user_id'])->orderby('id','desc')->get("diem_log");
													if ($db->count > 0){$v=1;
														foreach ($tien_user as $row_t){
															echo'
															<tr>
															<th scope="row">'.$v.'</th>
															<td>'.date('d/m/Y H:i:s', $row_t['thoigian']).'</td>
															<td>'.$row_t['noidung'].'</td>
															<td>'.$row_t['loai'].''.number_format($row_t['diem'],0,",",".").'</td>
															</tr>';
															$v++;
														}
														
														}else{
														echo 'Chưa có biến động nào';
													}
												?>
											</tbody>
										</table>
										
										
									</div>
								</div>
								
								<div class="tab-pane fade" id="ruttien" role="tabpanel" aria-labelledby="ruttien-tab">
									<div class="accordin-market">
										
										<table class="table">
											<thead>
												<tr>
													<th scope="col">STT</th>
													<th scope="col">Code</th>
													<th scope="col">Thời gian</th>
													<th scope="col">Số tiền</th>
													<th scope="col">Nội dung</th>
													<th scope="col">Hiện trạng</th>
												</tr>
											</thead>
											<tbody>
												<?php
													$tien_user = $db->where("user",$user['user_id'])->orderby('id','desc')->get("ruttien");
													if ($db->count > 0){$v=1;
														foreach ($tien_user as $row_t){
															$donhang_status=$row_t['status'];
															if($donhang_status==0)$htmst='<strong class="badge badge-danger">Chưa xác nhận</strong>';
															if($donhang_status==2)$htmst='<strong class="badge badge-success">Đã hoàn thành</strong>';
															if($donhang_status==3)$htmst='<strong class="badge badge-dark">Bị từ chối</strong>';
															echo'
															<tr>
															<th scope="row">'.$v.'</th>
															<td>#'.$row_t['thoigian'].'</td>
															<td>'.date('d/m/Y H:i:s', $row_t['thoigian']).'</td>
															<td>'.$row_t['loai'].''.number_format($row_t['tien'],0,",",".").'</td>
															<td>'.$row_t['noidung'].'</td>
															<td>'.$htmst.'</td>
															</tr>';
															$v++;
														}
														
														}else{
														echo 'Chưa có biến động nào';
													}
												?>
											</tbody>
										</table>
										
										
									</div>
								</div>
								
								
							</div>
							
						</div>
						
						
						
					</div>
				</div>
			<?php }?>
			<?php if($ac == 'orders'){?>
				<link rel="stylesheet" href="themes/css/custom.css?v=10.0.0.3"/>
				<div class="card">
					<div class="col-md-12 col-xl-12">
						<div class="card-body mrketplacece">
							<div class="accordin-market">
								
								<div class="market-heade">
									<ul>
										<li style="width:100%"></li>
									</ul>
								</div>
								<div class="accordion" id="product-list"><style type="text/css">
									.market-heade>ul>li:nth-child(3) {
									
									color: #232D42;
									}
								</style>
								<?php
									$donhang_list = $db->orderby('donhang_id','desc')->where('donhang_user',$_COOKIE['sessuid'])->get('donhang');
									if($db->count > 0){
										forEach($donhang_list as $row){
										?>
										<div class="accordion-item " style="    border-bottom: 15px solid #dddddd !important;">
											<div class="accordion-header" id="headingOne">
												<div class="market-heade">
													<ul>
														<li style="width:100%">
															<table class="table table-cart">
																<thead>
																	<tr>
																		<td scope="col"><strong>#<?php echo $row['donhang_code']; ?></strong><br><em><?php echo date('d/m/Y H:i',$row['donhang_date']); ?></em></td>
																		<td scope="col"colspan="2"></td>
																		<td scope="col"><?php
																			$donhang_status=$row['donhang_status'];
																			if($donhang_status==0)$htmst='<span class="badge badge-danger">Chưa xác nhận</span>';
																			if($donhang_status==1)$htmst='<span class="badge badge-primary">Đã duyệt</span>';
																			if($donhang_status==4)$htmst='<span class="badge badge-success">Đang giao hàng</span>';
																			if($donhang_status==2)$htmst='<span class="badge badge-success">Đã hoàn thành</span>';
																			if($donhang_status==3)$htmst='<span class="badge badge-dark">Đã hủy</span>';
																			echo $htmst;
																		?></td>
																	</tr>
																	<tr>
																		<th scope="col">Sản phẩm</th>
																		<th scope="col">Đơn giá</th>
																		<th scope="col">Số lưởng</th>
																		<th scope="col">Tạm tính</th>
																	</tr>
																</thead>
																<tbody>
																	<?php
																		$i=0;
																		$tong=0;
																		$html_p='';
																		
																		// print_r(json_decode($row['donhang'],true));
																		if (!empty(json_decode($row['donhang'],true))) {
																			foreach(json_decode($row['donhang'],true) as $pro_cart=>$rowa){
																				$data_donhang=json_decode($row['donhang'],true);
																				$data_pro = $db->where('product_id',$rowa['product_id'])->getone('products');
																				if($db->count > 0){
																					$option ='';
																					if(!empty($rowa['option'])){
																						foreach($rowa['option'] as $v){
																							$option .=' / '.$v;
																							
																						}
																					}
																					
																					echo ' <tr>
																					<td>'.$data_pro['product_name'].' ('.$rowa['color'].'/'.$rowa['size'].')
																					';
																					
																					if($data_pro['product_sanphamso'] == 1){
																						$sanpham_mua = $db->where('product_id',$rowa['product_id'])->where('color',$rowa['color'])->where('size',$rowa['size'])->getone('product_variations');
																						if($donhang_status==4 and $row['code_order_esim'] == 0){
																							for($h=1;$h <= $rowa['quantity']; $h++){
																								// $list_qr = $db->where('donhang_code','0')->where('unique_id',$sanpham_mua['unique_id'])->get('product_variation_images');
																								$dtid['donhang_code'] = $row['donhang_code'];
																								$list_qrsf = $db->where('donhang_code','0')->where('unique_id',$sanpham_mua['unique_id'])->getone('product_variation_images');
																								$list_qr = $db->where('donhang_code','0')->where('id',$list_qrsf['id'])->update('product_variation_images',$dtid);
																								
																							}
																							
																							$data_donup['code_order_esim'] = 1;
																							// $data_donup['donhang'] = json_encode($list_qr);
																							$db->where('donhang_code',$row['donhang_code'])->update('donhang',$data_donup);
																						}
																						$list_qr = $db->where('donhang_code',$row['donhang_code'])->where('unique_id',$sanpham_mua['unique_id'])->get('product_variation_images');
																						foreach($list_qr as $data_esi){
																							echo '<table>
																							<tr>
																							<td rowspan="6"><img src="'.$data_esi['image_url'].'" alt="Qrcode"></td>
																							</tr>
																							</table>';
																						}	
																					}
																					if($data_pro['product_sanphamso'] == 2){
																						if(($donhang_status == 4 || $donhang_status == 2) && $row['code_order_esim'] == 0){
																							$sanpham_mua = $db->where('product_id',$rowa['product_id'])->where('color',$rowa['color'])->where('size',$rowa['size'])->getone('product_variations');
																							$encStr = sha1($cauhinh['cauhinh_merchantId'].$cauhinh['cauhinh_deptId'].'0'.$sanpham_mua['wmproductId'].$rowa['quantity'].$cauhinh['cauhinh_esim_token']);
																							$data_ord = [
																							"merchantId" => $cauhinh['cauhinh_merchantId'],
																							"deptId" => $cauhinh['cauhinh_deptId'],
																							"qrcodeType" => 0,
																							"prodList" => [
																							[
																							"wmproductId" => $sanpham_mua['wmproductId'],
																							"qty" => $rowa['quantity']
																							]
																							],
																							"systemMail" => false,
																							"email" => "kinhdoanh.sim4g@gmail.com",
																							"encStr" => $encStr
																							];
																							if($cauhinh['cauhinh_esim_demo']){
																								$url_esim = "https://tfmshippingsys.fastmove.com.tw/Api/SOrder/mybuyesimRedemption"; // Thay đổi URL cho phù hợp
																								}else{
																								$url_esim = "https://fmshippingsys.fastmove.com.tw/Api/SOrder/mybuyesimRedemption"; // Thay đổi URL cho phù hợp
																								
																							}
																							// if($cauhinh['cauhinh_esim_demo']){
																							// $url_esim = "https://tfmshippingsys.fastmove.com.tw/Api/SOrder/mybuyesim"; // Thay đổi URL cho phù hợp
																							// }else{
																							// $url_esim = "https://tfmshippingsys.fastmove.com.tw/Api/SOrder/mybuyesim"; // Thay đổi URL cho phù hợp
																							
																							// }
																							$ch = curl_init($url_esim);
																							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
																							curl_setopt($ch, CURLOPT_POST, true);
																							curl_setopt($ch, CURLOPT_HTTPHEADER, [
																							'Content-Type: application/json',
																							]);
																							curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_ord));
																							curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
																							curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
																							$response_esim = curl_exec($ch);
																							if (curl_errno($ch)) {
																								echo 'Error:' . curl_error($ch);
																								} else {
																								$data_esim = json_decode($response_esim, true);
																								// print_r($data_esim);
																								if(!is_null($data_esim['orderId'])){
																									$orderId = $data_esim['orderId'];
																									$dataghi['orderId'] = $orderId;
																									$dataghi['donhang_code'] = $row['donhang_code'];
																									$dataghi['time'] = time();
																									$db->insert('log_esim',$dataghi);
																									$get_one_don = $db->where('donhang_id',$row['donhang_id'])->getone('donhang');
																									$data_one_donhang=json_decode($get_one_don['donhang'],true);
																									$data_one_donhang[$i]['orderId']=$orderId;
																									$data_donup['code_order_esim'] = 1;
																									$data_donup['donhang'] = json_encode($data_one_donhang);
																									$db->where('donhang_code',$row['donhang_code'])->update('donhang',$data_donup);
																								}
																							}
																							curl_close($ch);
																						}
																					if(!empty($rowa['orderId'])){
																					$data_code_sim = $db->where('orderId',$rowa['orderId'])->getone('log_esim');
																					$data_i_esim = json_decode($data_code_sim['data'],true);
																					// print_r($data_i_esim );
																					if($data_code_sim['data']){
																					foreach($data_i_esim['itemList'] as $data_esi){
																					echo '<table>
																					<tr>
																					<td style="width:max-content">Order Id:</td>
																					<td>'.$rowa['orderId'].'</td>
																					<td rowspan="6"><img src="'.$data_esi['qrcode'].'" style="min-width:300px;" alt="Qrcode"></td>
																					</tr>
																					<tr>
																					<td>Tên:</td>
																					<td>'.$data_esi['productName'].'</td>
																					</tr>
																					<tr>
																					<td>ICCID:</td>
																					<td>'.$data_esi['iccid'].'</td>
																					</tr>
																					<tr>
																					<td>Rcode:</td>
																					<td>'.$data_esi['rcode'].'</td>
																					</tr>
																					<tr>
																					<td>msg:</td>
																					<td>'.($data_esi['msg']).'</td>
																					</tr>
																					</table>';
																					}
																					}else{
																					echo '<table>
																					<tr>
																					<td>Order Id:</td>
																					<td>'.$rowa['orderId'].'</td>
																					</tr>
																					</table>';
																					
																					}
																					}
																					}
																					// print_r($data_i_esim['itemList'][0]);
																					echo '</td>
																					<td>'.number_format($rowa['price'],0,",",".").'</td>
																					<td>'.$rowa['quantity'].'</td>
																					<td>'.number_format($rowa['price']*$rowa['quantity'],0,",",".").'</td>
																					</tr>';
																					$i++;
																					$tong = $tong+($rowa['price']*$rowa['quantity']);
																					}
																					}
																					}
																					echo $html_p;
																					?>
																					
																					<tr>
																					<th></th>
																					<th colspan="2">Tiền hàng</th>
																					<th><?php echo number_format($tong,0,",",".");?></th>
																					</tr>
																					<?php
																					if($row['coupon_code'] != null){
																					$tong = $tong - $row['coupon_gia'];
																					?>
																					<tr>
																					<td></td>
																					<td colspan="2">Tiết kiệm</td>
																					<td>-<?php echo number_format($row['coupon_gia'],0,",",".");?></td>
																					</tr>
																					<?php }?>
																					<tr>
																					<th></th>
																					<th colspan="2">Tổng tiền</th>
																					<th><?php echo number_format($tong,0,",",".");?></th>
																					</tr>
																					<tr>
																					<th></th>
																					<th colspan="2">Thanh Toán</th>
																					<td><?php if($row['noiduong_thanhtoan'] == null){
																					// echo '<a style="background-color: #8b3dff;color:#fff" class="no-pjax nav-link py-2 px-4 " href="./thanhtoan/paypal/?id='.$row['donhang_code'].'&order_c='.$row['donhang_code'].'">Thục hiện thanh toán bằng Paypal</a>';
																					echo '<a style="margin-top: 15px;background-color: #007bff;color:#fff" class="no-pjax nav-link py-2 px-4 " href="./thanhtoan/sepay/?id='.$row['donhang_code'].'&order_c='.$row['donhang_code'].'">Chuyển Khoản</a>';
																					
																					}else{
																					echo $row['noiduong_thanhtoan'];
																					}
																					
																					?></td>
																					</tr>
																					</tbody>
																					</table>
																					</li>
																					</ul>
																					</div>
																					</div>
																					</div> 
																					<style>
																					.badge {
																					padding: 3px 8px;
																					font-family: tahoma, sans-serif;
																					font-weight: 500;
																					display: inline;
																					border-radius: 30px;
																					font-size: 11px;
																					}
																					.badge-danger {
																					background-color: #FC4438;
																					}.badge-primary {
																					background-color: #7366FF;
																					}.badge-success {
																					background-color: #54BA4A;
																					}.badge-dark {
																					background-color: #2c323f;
																					}
																					</style>
																					<?php 
																					}
																					}else{
																					echo '<div class="accordion-item ">
																					<div class="accordion-header" id="headingOne">Chưa có đơn hàng nào!</div></div>';
																					}
																					?>
																					
																					
																					<div class="pagination-div bg-area ps-3 pt-2"><nav aria-label="Page navigation example">
																					<ul class="pagination">
																					<li class="page-item active"><a class="page-link" href="#">1</a></li>
																					<li class="page-item"><span class="page-link"><a href="#" data-ci-pagination-page="2">2</a></span></li>
																					<li class="page-item"><span class="page-link"><a href="#" data-ci-pagination-page="3">3</a></span></li>
																					<li class="page-item"><span class="page-link"><a href="#" data-ci-pagination-page="2" rel="next">»</a></span></li>
																					</ul></nav></div>
																					</div>
																					</div>
																					</div>
																					</div>
																					<div></div>
																					</div>
																					<?php }?>
																					<?php if($ac == 'info_pay'){
																					$ms = '';
																					if(isset($_POST['user_thongtinthanhtoan'])){
																					$data_user['user_thongtinthanhtoan'] = addslashes($_POST['user_thongtinthanhtoan']);
																					$db->where ('user_id',$user['user_id']);
																					if ($db->update ('user', $data_user)){
																					$ms = 'Cập nhật thành công!';
																					$user = $db->where ('user_id',$_COOKIE['sessuid'])->getOne("user");
																					}
																					}
																					?>
																					<script type="text/javascript" src="//js.nicedit.com/nicEdit-latest.js"></script> 
																					<link rel="stylesheet" href="themes/css/custom.css?v=10.0.0.3"/>
																					<div class="card">
																					<div class="col-md-12 col-xl-12">
																					<div class="card-body mrketplacece">
																					<div class="accordin-market">
																					<form id="withdrawForm" action="" method="post">
																					
																					<strong style="color:red"><?php echo $ms;?></strong>
																					<label>Thông tin tài khoản ngân hàng</label>
																					<textarea rows="1" class="form-control editor" id="summernotes" contenteditable="true" name="user_thongtinthanhtoan" data-name="user_thongtinthanhtoan"> <?php echo @stripslashes($user['user_thongtinthanhtoan']);?></textarea>
																					</div>
																					<button type="submit" class="btn btn-primary" id="submitBtn">Cập nhật</button>
																					</form>
																					</div>
																					</div>
																					<div></div>
																					</div>
																					<script type="text/javascript">
																					
																					bkLib.onDomLoaded(function() { nicEditors.allTextAreas() });
																					</script>
																					<?php }?>
																					<?php if($ac == 'affiliate'){
																					if(!empty($_GET['affiliate'])){
																					if($_GET['affiliate']== 1){
																					$data_user['user_level'] = 4;
																					$db->where ('user_id',$user['user_id']);
																					if ($db->update ('user', $data_user)){
																					exit('<script>window.location.href = "account?ac=affiliate"</script>');
																					}
																					}else{
																					$data_user['user_level'] = 3;
																					$db->where ('user_id',$user['user_id']);
																					if ($db->update ('user', $data_user)){
																					exit('<script>window.location.href = "account?ac=affiliate"</script>');
																					}
																					}
																					}
																					$vp=isset($_GET['tab'])?$_GET['tab']:'';
																					?>
																					<link rel="stylesheet" href="themes/css/custom.css?v=10.0.0.3"/>
																					
																					<!-- Tab panes -->
																					
																					<div class="card">
																					<div class="col-md-12 col-xl-12">
																					<div class="card-body mrketplacece">
																					<ul class="nav nav-tabs" id="myTab" role="tablist">
																					<li class="nav-item" role="presentation">
																					<button class="nav-link <?php if($vp=='') echo 'active';?>" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Thông tin cơ bản</button>
																					</li>
																					<li class="nav-item" role="presentation">
																					<button class="nav-link <?php if($vp=='pro') echo 'active';?>" id="sanpham-tab" data-bs-toggle="tab" data-bs-target="#sanpham" type="button" role="tab" aria-controls="home" aria-selected="true">Sản phẩm</button>
																					</li>
																					<li class="nav-item" role="presentation">
																					<button class="nav-link" id="donhang-tab" data-bs-toggle="tab" data-bs-target="#donhang" type="button" role="tab" aria-controls="donhang" aria-selected="true">Đơn hàng</button>
																					</li>
																					<li class="nav-item" role="presentation">
																					<button class="nav-link" id="ruttien-tab" data-bs-toggle="tab" data-bs-target="#ruttien" type="button" role="tab" aria-controls="ruttien" aria-selected="true">Lịch sử rút tiền</button>
																					</li>
																					<li class="nav-item" role="presentation">
																					<button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab" aria-controls="history" aria-selected="false">Biến động số dư</button>
																					</li>
																					</ul>
																					<div class="accordin-market">
																					<?php if($user['user_level'] == 2){?>
																					
																					<div class="tab-content" id="myTabContent">
																					
																					<div class="tab-pane fade <?php if($vp=='pro') echo 'show active';?>" id="sanpham" role="tabpanel" aria-labelledby="sanpham-tab">
																					<script type="text/javascript">
																					function selectText(containerid) {
																					if (document.selection) { // IE
																					var range = document.body.createTextRange();
																					range.moveToElementText(document.getElementById(containerid));
																					range.select();
																					} else if (window.getSelection) {
																					var range = document.createRange();
																					range.selectNode(document.getElementById(containerid));
																					window.getSelection().removeAllRanges();
																					window.getSelection().addRange(range);
																					}
																					}
																					</script>
																					<form role="search" method="get" class="searchform" action="account">
																					<div class="flex-row relative">
																					<div class="flex-col flex-grow">
																					<label class="screen-reader-text" for="woocommerce-product-search-field-1">Tìm kiếm:</label>
																					<input type="search"  mb-0" placeholder="Bạn tìm gì..." value="" name="key" autocomplete="off">
																					<input type="hidden" name="ac" value="affiliate">
																					<input type="hidden" name="tab" value="pro">
																					</div>
																					<div class="flex-col">
																					<button type="submit" value="Tìm kiếm" class="ux-search-submit submit-button secondary button icon mb-0" aria-label="Submit">
																					<i class="icon-search"></i>			</button>
																					</div>
																					</div>
																					</form>
																					<div class="market-heade">
																					<ul>
																					
																					<li>Hình</li>
																					<li class="name-text">Tên sản phẩm</li>
																					<li style="color: #fff !important;">Giá bán</li>
																					<!--li class="offer-text">Lượt xem</li>
																					<li class="offer-text">Lược mua</li-->
																					<li>Hành động</li>
																					</ul>
																					</div>
																					<div class="accordion" id="product-list"><style type="text/css">
																					.market-heade>ul>li:nth-child(3) {
																					
																					color: #232D42;
																					}
																					</style>
																					<?php
																					$cols = Array ("p.product_id","p.product_optionsx", "p.product_pid", "p.product_name", "p.product_url", "p.product_thumb", "p.product_desc", "p.product_giaban", "p.product_discount", "p.product_time", "p.product_status", "p.product_cat", "p.product_hot", "p.product_warranty", "p.product_quatang");
																					$page = $p+1;
																					if(!empty($_GET['key'])){$db->where("product_name",'%'.$_GET['key'].'%','LIKE');}
																					$count = $db->where("product_status",1)->where("product_status",1)->getValue ("products", "count(*)");
																					$db->pageLimit = $sotintrang;
																					if(!empty($_GET['key'])){$db->where("product_name",'%'.$_GET['key'].'%','LIKE');}
																					$pro_list = $db->where("p.product_status",1)->arraybuilder()->paginate("products p", $page, $cols);
																					if (count($pro_list) > 0){$v=1;
																					foreach ($pro_list as $row){
																					?>
																					<div class="accordion-item ">
																					<div class="accordion-header" id="headingOne">
																					<div class="market-heade">
																					<ul>
																					<li>
																					<img class="accordion-image" src="<?php echo $row['product_thumb'];?>" alt="<?php echo $row['product_name'];?>">
																					</li> 
																					<li class="name-text">
																					<h6><?php echo $row['product_name'];?></h6>
																					</li>
																					<li class="offer-text">
																					
																					<b><?php echo number_format($row['product_giaban'],0,",",".");?></b>
																					
																					</li>
																					<!--li class="offer-text">
																					<h6>100</h6>
																					</li>
																					<li class="offer-text">
																					<p>Order : 5</p>                  </li-->
																					<li>
																					<div class="flex align-items-center list-user-action show-tiny-link">
																					
																					<input readonly="readonly" value="<?php echo $cauhinh['cauhinh_siteurl'].'/'.$row['product_url'].'?aff='.$user['user_affiliate'];?>" class="form-control input-form-url-">
																					
																					<a class="bt-all btn-warning" copytoclipboard="<?php echo $cauhinh['cauhinh_siteurl'].'/'.$row['product_url'].'?aff='.$user['user_affiliate'];?>" href="javascript:void(0);" data-bs-toggle="tooltip" aria-label="Copied!" data-bs-original-title="Copied!" data-original-title="Copied!">
																					<span class="btn-inner">
																					<i class="fa fa-copy"></i>
																					</span>
																					</a>
																					
																					
																					<a class="bt-all btn-dark btn-group-markettools" target="_black" href="<?php echo $cauhinh['cauhinh_siteurl'].'/'.$row['product_url'].'?aff='.$user['user_affiliate'];?>">
																					<span class="btn-inner">
																					<i class="fa fa-solid fa-info"></i>
																					</span>
																					</a>
																					
																					<a class="bt-all btn-secondary btn-group-markettools qrcode" href="javascript:void(0)" data-id="<?php echo $cauhinh['cauhinh_siteurl'].'/'.$row['product_url'].'?aff='.$user['user_affiliate'];?>" data-bs-toggle="tooltip" title="qrcode">
																					
																					<span class="btn-inner">
																					<i class="fa fa-qrcode"></i>
																					</span>
																					</a>
																					
																					<a href="javascript:void(0);" class="bt-all btn-success" data-social-share="" data-share-url="<?php echo $cauhinh['cauhinh_siteurl'].'/'.$row['product_url'].'?aff='.$user['user_affiliate'];?>" data-share-title="Live Again  - Duplicate" data-share-desc="Anti de-addiction " data-bs-toggle="tooltip" title="Share Campaign">
																					<span class="ms-1">
																					<i class="fa fa-solid fa-share-alt-square"></i>
																					</span>
																					</a>
																					</div>
																					<div class="flex align-items-center list-user-action show-mega-link d-none">
																					
																					
																					<input readonly="readonly" value="<?php echo $cauhinh['cauhinh_siteurl'].'/'.$row['product_url'].'?aff='.$user['user_affiliate'];?>" class="form-control input-form-url-87" data-addition-url="?id=3">
																					
																					
																					<a class="bt-all btn-warning" copytoclipboard="<?php echo $cauhinh['cauhinh_siteurl'].'/'.$row['product_url'].'?aff='.$user['user_affiliate'];?>" href="javascript:void(0);" data-bs-toggle="tooltip" title="Copied!">
																					<span class="btn-inner">
																					<i class="fa fa-copy"></i>
																					</span>
																					</a>
																					
																					<a class="bt-all btn-danger btn-model-slug" data-type="product" data-related-id="87" data-input-class="input-form-url-87" href="javascript:void(0);" data-bs-toggle="tooltip" title="Slug Settings">
																					<span class="btn-inner">
																					<i class="fa fa-cog"></i>
																					</span>
																					</a>
																					
																					
																					<a class="bt-all btn-dark btn-group-markettools" target="_black" href="<?php echo $cauhinh['cauhinh_siteurl'].'/'.$row['product_url'].'?aff='.$user['user_affiliate'];?>">
																					<span class="btn-inner">
																					<i class="fa fa-solid fa-info"></i>
																					</span>
																					</a>
																					
																					<a class="bt-all btn-secondary btn-group-markettools qrcode" href="javascript:void(0)" data-id="<?php echo $cauhinh['cauhinh_siteurl'].'/'.$row['product_url'].'?aff='.$user['user_affiliate'];?>" data-bs-toggle="tooltip" title="qrcode">
																					<span class="btn-inner">
																					<i class="fa fa-qrcode"></i>
																					</span>
																					</a>
																					
																					
																					
																					<a href="javascript:void(0);" class="bt-all btn-success" data-social-share="" data-share-url="<?php echo $cauhinh['cauhinh_siteurl'].'/'.$row['product_url'].'?aff='.$user['user_affiliate'];?>" data-share-title="Live Again  - Duplicate" data-share-desc="Anti de-addiction " data-bs-toggle="tooltip" title="Share Campaign">
																					<span class="ms-1">
																					<i class="fa fa-solid fa-share-alt-square"></i>
																					</span>
																					</a>
																					</div>
																					</li>
																					</ul>
																					</div>
																					</div>
																					</div>
																					<?php 
																					}
																					}
																					?>
																					<div class="accordion-item ">
																					<div class="pagination-div bg-area ps-3 pt-2">
																					<nav aria-label="Page navigation example">
																					<ul class="pagination">
																					
																					<?php
																					$pages = countPages($count,$sotintrang);
																					$param="";
																					if ($p>0) echo '<li class="page-item"><a class="page-link rounded-0 text-center" href="account?ac=affiliate&tab=pro&p='.($p-1).'" title="Trang trước" aria-label="Previous">&#xab;</a></li>';
																					$from=($p-10>0?$p-10:0);
																					$to=($p+10<$pages?$p+10:$pages);
																					for ($i=$from;$i<$to;$i++){
																					if ($i!=$p) echo '<li class="page-item"><a class="page-link rounded-0 text-center" href="account?ac=affiliate&tab=pro&p='.($i).'" title="Trang '.($i+1).'">'.($i+1).'</a></li>';
																					else echo '<li class="active page-item disabled"><a class="page-link rounded-0 text-center" href="account?ac=affiliate&tab=pro&p='.($i+1).'" title="Trang ($i+1)">'.($i+1).'</a></li>';
																					}
																					if ($p<$i-1) echo '<li class="page-item"><a class="page-link rounded-0 text-center" href="account?ac=affiliate&tab=pro&p='.($p+1).'" title="Trang sau" aria-label="Next">&#xbb;</a></li>';
																					
																					?>
																					</ul>
																					</nav>
																					</div>
																					</div>
																					</div>
																					
																					<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
																					</div>
																					<div class="tab-pane fade <?php if($vp=='') echo 'show active';?>" id="profile" role="tabpanel" aria-labelledby="profile-tab">
																					<div class="accordin-market">
																					<div class="row">
																					<div class="col-lg-6 col-12">
																					<div class="lienket" style="padding: 10px;">
																					Mã giới thiệu: <span onclick="selectText('urlsharesxx')" id="urlsharesxx" style="border: 1px dotted;padding: 5px;background: #ededed;"><?php echo '<strong style="color:red">'.$user['user_affiliate'].'</strong>';?></span><a class="bt-all btn-success" style="border-radius: 0px;padding: 7px 10px;" copytoclipboard="<?php echo $user['user_affiliate'];?>" href="javascript:void(0);" data-bs-toggle="tooltip" aria-label="Copied!" data-bs-original-title="Copied!" data-original-title="Copied!"><span class="btn-inner"><i class="fa fa-copy"></i></span></a>
																					</div>
																					
																					<div class="lienket" style="padding: 10px;">
																					Liên kết giới thiệu của bạn: <span onclick="selectText('urlsharesx')" id="urlsharesx" style="border: 1px dotted;padding: 5px;background: #ededed;"><?php echo $cauhinh['cauhinh_siteurl'].'?aff=<strong style="color:red">'.$user['user_affiliate'].'</strong>';?></span><a class="bt-all btn-success" style="border-radius: 0px;padding: 7px 10px;" copytoclipboard="<?php echo $cauhinh['cauhinh_siteurl'].'?aff='.$user['user_affiliate'];?>" href="javascript:void(0);" data-bs-toggle="tooltip" aria-label="Copied!" data-bs-original-title="Copied!" data-original-title="Copied!"><span class="btn-inner"><i class="fa fa-copy"></i></span></a>
																					</div>
																					</div>
																					<div class="col-lg-3 col-12">
																					<div class="lienket" style="padding: 10px;">
																					Mã QR: <span id="QRDataShow"></span>
																					</div>
																					</div>
																					<div class="col-lg-3 col-12">
																					<div class="lienket" style="padding: 10px;">
																					Số dư khả dụng:<br> <strong style="color:red"><?php echo number_format($user['user_tien'],0,",",".").' ₫';?></strong>
																					<?php  $tongtien = $db->where('user',$user['user_id'])->where('loai','+')->get('tien_log');
																					$tongthu = 0;
																					if($db->count > 0)
																					foreach($tongtien as $tien){
																					$tongthu = $tongthu + $tien['tien'];
																					}
																					$tongtien = $db->where('user',$user['user_id'])->where('loai','-')->get('tien_log');
																					$tongchi = 0;
																					if($db->count > 0)
																					foreach($tongtien as $tien){
																					$tongchi = $tongchi + $tien['tien'];
																					}
																					?>
																					<br>Tổng thu: <br><strong style="color:red"><?php echo number_format($tongthu,0,",",".").' ₫';?></strong>
																					
																					<br>Tổng chi: <br><strong style="color:red"><?php echo number_format($tongchi,0,",",".").' ₫';?></strong>
																					<br>
																					<br>
																					<?php
																					$tien_users = $db->where("status",0)->where("user",$user['user_id'])->orderby('id','desc')->get("ruttien");
																					if($db->count > 0){
																					echo '<a href="javascript:alert(\'Hiện bạn đang còn lệnh chờ xữ lý vui lòng chờ.\');" class="btn btn-primary"  class="btn btn-primary">Rút tiền</a>';
																					}else{
																					echo '<a href="javascript:;" class="btn btn-primary"  class="btn btn-primary" data-toggle="modal" data-target="#ModalRutTien">Rút tiền</a>';
																					}
																					?>
																					<div class="modal fade" id="ModalRutTien" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
																					<div class="modal-dialog" role="document">
																					<div class="modal-content">
																					<div class="modal-header">
																					<h5 class="modal-title" id="exampleModalLabel">Rút tiền</h5>
																					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																					<span aria-hidden="true">&times;</span>
																					</button>
																					</div>
																					<div class="modal-body">
																					<form id="withdrawForm" action="" method="post">
																					<div class="mb-3">
																					Số dư khả dụng: <strong style="color:red"><?php echo number_format($user['user_tien'],0,",",".");?>₫</strong>
																					<br>
																					<label for="amount_rut" class="form-label">Số tiền cần rút</label>
																					<input type="number" class="form-control" id="amount_rut" name="amount_rut" required>
																					</div>
																					<div id="result"></div>
																					<button type="submit" class="btn btn-primary" id="submitBtn" disabled>Xác nhận</button>
																					</form>
																					</div>
																					<div class="modal-footer">
																					<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
																					</div>
																					</div>
																					</div>
																					</div>
																					<br>
																					</div>
																					</div>
																					</div>
																					</div>
																					</div>
																					<div class="tab-pane fade" id="donhang" role="tabpanel" aria-labelledby="donhang-tab">
																					<div class="accordin-market">
																					
																					<table class="table">
																					<thead>
																					<tr>
																					<th scope="col">STT</th>
																					<th scope="col">Thời gian</th>
																					<th scope="col">Đơn hàng</th>
																					<th scope="col">Chiết khẩu</th>
																					<th scope="col">Trạng thái</th>
																					</tr>
																					</thead>
																					<tbody>
																					<?php
																					$tien_user = $db->where("affiliate",$user['user_affiliate'])->orderby('donhang_id','desc')->get("donhang");
																					if ($db->count > 0){$v=1;
																					foreach ($tien_user as $row_t){$htmst='';
																					$donhang_status=$row_t['donhang_status'];
																					if($donhang_status==0)$htmst='<strong class="badge badge-danger">Chưa xác nhận</strong>';
																					if($donhang_status==1)$htmst='<strong class="badge badge-primary">Đã duyệt</strong>';
																					if($donhang_status==2)$htmst='<strong class="badge badge-success">Đã hoàn thành</strong>';
																					if($donhang_status==3)$htmst='<strong class="badge badge-dark">Đã hủy</strong>';
																					echo'
																					<tr>
																					<th scope="row">'.$v.'</th>
																					<td>'.date('d/m/Y H:i:s', $row_t['donhang_date']).'</td>
																					<td>#'.$row_t['donhang_code'].'</td>
																					<td>'.number_format($row_t['tong_aff'],0,",",".").'</td>
																					<td class="dhonfang">'.$htmst.'</td>
																					</tr>';
																					$v++;
																					}
																					
																					}else{
																					echo 'Chưa có đơn hàng nào';
																					}
																					?>
																					</tbody>
																					</table>
																					
																					
																					</div>
																					</div><style>.accordin-market .badge{display: block;
																					width: max-content;
																					height: auto;}</style>
																					<div class="tab-pane fade" id="history" role="tabpanel" aria-labelledby="history-tab">
																					<div class="accordin-market">
																					
																					<table class="table">
																					<thead>
																					<tr>
																					<th scope="col">STT</th>
																					<th scope="col">Thời gian</th>
																					<th scope="col">Nội dung</th>
																					<th scope="col">Biến động</th>
																					</tr>
																					</thead>
																					<tbody>
																					<?php
																					$tien_user = $db->where("user",$user['user_id'])->orderby('id','desc')->get("tien_log");
																					if ($db->count > 0){$v=1;
																					foreach ($tien_user as $row_t){
																					echo'
																					<tr>
																					<th scope="row">'.$v.'</th>
																					<td>'.date('d/m/Y H:i:s', $row_t['thoigian']).'</td>
																					<td>'.$row_t['noidung'].'</td>
																					<td>'.$row_t['loai'].''.number_format($row_t['tien'],0,",",".").'</td>
																					</tr>';
																					$v++;
																					}
																					
																					}else{
																					echo 'Chưa có biến động nào';
																					}
																					?>
																					</tbody>
																					</table>
																					
																					
																					</div>
																					</div>
																					
																					<div class="tab-pane fade" id="ruttien" role="tabpanel" aria-labelledby="ruttien-tab">
																					<div class="accordin-market">
																					
																					<table class="table">
																					<thead>
																					<tr>
																					<th scope="col">STT</th>
																					<th scope="col">Code</th>
																					<th scope="col">Thời gian</th>
																					<th scope="col">Số tiền</th>
																					<th scope="col">Nội dung</th>
																					<th scope="col">Hiện trạng</th>
																					</tr>
																					</thead>
																					<tbody>
																					<?php
																					$tien_user = $db->where("user",$user['user_id'])->orderby('id','desc')->get("ruttien");
																					if ($db->count > 0){$v=1;
																					foreach ($tien_user as $row_t){
																					$donhang_status=$row_t['status'];
																					if($donhang_status==0)$htmst='<strong class="badge badge-danger">Chưa xác nhận</strong>';
																					if($donhang_status==2)$htmst='<strong class="badge badge-success">Đã hoàn thành</strong>';
																					if($donhang_status==3)$htmst='<strong class="badge badge-dark">Bị từ chối</strong>';
																					echo'
																					<tr>
																					<th scope="row">'.$v.'</th>
																					<td>#'.$row_t['thoigian'].'</td>
																					<td>'.date('d/m/Y H:i:s', $row_t['thoigian']).'</td>
																					<td>'.$row_t['loai'].''.number_format($row_t['tien'],0,",",".").'</td>
																					<td>'.$row_t['noidung'].'</td>
																					<td>'.$htmst.'</td>
																					</tr>';
																					$v++;
																					}
																					
																					}else{
																					echo 'Chưa có biến động nào';
																					}
																					?>
																					</tbody>
																					</table>
																					
																					
																					</div>
																					</div>
																					
																					
																					</div>
																					<?php }else{?>
																					<?php if($user['user_level'] == 4){?>
																					<div style="text-align: center;padding: 19px;">Bạn hiện đang chờ xét duyệt yêu cầu tham gia Affiliate<br>
																					<a href="account?ac=affiliate&affiliate=2" class="btn btn-warning">Huỷ yêu cầu Tham gia Affiliate</a></div>
																					<?php }else{?>
																					<div style="text-align: center;padding: 19px;">Đăng ký tham gia công đồng tiếp thị liên kết của chúng tôi để nhận về mức hoa hồng hấp dẫn!<br>
																					<a href="account?ac=affiliate&affiliate=1" class="btn btn-primary">Yêu cầu Tham gia Affiliate</a></div>
																					<?php }?>
																					
																					</div>
																					<?php }?>
																					
																					</div>
																					
																					
																					
																					</div>
																					</div>
																					<div>
																					</div>
																					
																					
																					<div class="modal fade" id="integration-code"><div class="modal-dialog"><div class="modal-content"></div></div></div>
																					
																					<link rel="stylesheet" type="text/css" href="theme/css/social-share.css">
																					<div class="modal fade" id="model-codemodal" tabindex="-1">
																					<div class="modal-dialog modal-dialog-centered  scanner">
																					<div class="modal-content ">
																					<div class="modal-header">
																					<h5 class="modal-title exampleModalLabel2" id="modal-title">Scanner</h5>
																					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
																					</div>
																					<div class="modal-body py-4">
																					
																					
																					</div>
																					<div class="modal-footer">
																					<button type="button" class="btn btn-secondary text-center btn-green" data-bs-dismiss="modal" aria-label="Close">Close</button>
																					</div>
																					</div>
																					</div>
																					</div>
																					<div class="modal" id="model-codeformmodal">
																					<div class="modal-dialog">
																					<div class="modal-content">
																					<div class="modal-body"></div>
																					<div class="modal-footer">
																					<button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Close</button>
																					</div>
																					</div>
																					</div>
																					</div>
																					<div class="modal fade" id="social-share-modal" tabindex="-1" aria-hidden="true">
																					<div class="modal-dialog modal-dialog-centered">
																					<div class="modal-content">
																					<div class="modal-header">
																					<h5 class="modal-title">Share on Social Network</h5>
																					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
																					</div>
																					<div class="modal-body">
																					<div class="d-flex flex-wrap justify-content-around" id="social-media-buttons"></div>
																					</div>
																					</div>
																					</div>
																					</div>
																					
																					<style>
																					.btn-share {
																					width: 130px;
																					height: 40px;
																					margin: 10px;
																					color: white;
																					border-radius: 20px;
																					display: flex;
																					justify-content: center;
																					align-items: center;
																					text-decoration: none;
																					font-size: 14px;
																					transition: all 0.3s;
																					}
																					.btn-share i {
																					margin-right: 5px;
																					}
																					.btn-share:hover {
																					opacity: 0.8;
																					transform: scale(1.02);
																					}
																					
																					</style>
																					<script src="themes/js/qrcode.min.js"></script>
																					<script type="text/javascript">
																					
																					$(document).on('click','.qrcode',function(){
																					$("#modal-title").text('Scanner');
																					$('#model-codemodal .modal-body').html("<span id='QRDataModal'></span>");
																					$("#model-codemodal").modal("show");
																					var qrdata = $(this).attr('data-id');
																					var qrcode = new QRCode(document.getElementById("QRDataModal"), {
																					text: qrdata,
																					width: 128,
																					height: 128,
																					colorDark : "#000000",
																					colorLight : "#ffffff",
																					correctLevel : QRCode.CorrectLevel.H
																					});
																					
																					})
																					
																					
																					var qrdata = $('#urlsharesx').text();
																					var qrcode = new QRCode(document.getElementById("QRDataShow"), {
																					text: qrdata,
																					width: 128,
																					height: 128,
																					colorDark : "#000000",
																					colorLight : "#ffffff",
																					correctLevel : QRCode.CorrectLevel.H
																					});
																					
																					
																					$(document).delegate(".copy-input input",'click', function(){
																					$(this).select();
																					})
																					$(document).delegate('[copyToClipboard]',"click", function(){
																					
																					$this = $(this);
																					var $temp = $("<input>");
																					$("body").append($temp);
																					$temp.val($(this).attr('copyToClipboard')).select();
																					
																					var copyText=$(this).attr('copyToClipboard');
																					
																					document.addEventListener('copy', function(e) {
																					
																					e.clipboardData.setData('text/plain', copyText);
																					e.preventDefault();
																					}, true);
																					
																					document.execCommand("copy");
																					$temp.remove();
																					$this.tooltip('hide').attr('data-original-title','Copied!').tooltip('show');
																					setTimeout(function() { 
																					$this.tooltip('hide');
																					if(typeof($this.attr('aria-describedby')) != "undefined" && $this.attr('aria-describedby') !== null) {
																					$this.click();
																					}
																					}, 500);
																					});
																					
																					$(document).on("click", "[data-social-share]", function() {
																					let url = encodeURIComponent($(this).data("share-url"));
																					let title = $(this).data("share-title") ? encodeURIComponent($(this).data("share-title")) : url ;
																					let desc = $(this).data("share-desc") ? encodeURIComponent($(this).data("share-desc")) : "" ;
																					
																					const platforms = [
																					{ name: "Facebook", icon: "facebook-f", color: "#3b5998", link: `https://facebook.com/sharer/sharer.php?u=${url}&description=` },
																					{ name: "Twitter", icon: "twitter", color: "#1DA1F2", link: `https://twitter.com/intent/tweet/?text=${title}%20${desc}&amp;url=${url}` },
																					{ name: "LinkedIn", icon: "linkedin-in", color: "#0077B5", link: `https://www.linkedin.com/shareArticle?mini=true&amp;url=${url}&amp;title=${title}&amp;summary=${desc}&amp;source=${url}` },
																					{ name: "WhatsApp", icon: "whatsapp", color: "#25D366", link: `https://api.whatsapp.com://send?text=${url}` },
																					{ name: "Pinterest", icon: "pinterest", color: "#BD081C", link: `https://pinterest.com/pin/create/button/?url=${url}&amp;media=${url}&amp;description=${title}.` },
																					{ name: "Reddit", icon: "reddit-alien", color: "#FF4500", link: `https://reddit.com/submit/?url=${url}&amp;resubmit=true&amp;title=${title}.` },
																					{ name: "Tumblr", icon: "tumblr", color: "#36465D", link: `https://www.tumblr.com/widgets/share/tool?posttype=link&amp;title=${title}&amp;caption=${title}&amp;content=${desc}&amp;canonicalUrl=${url}&amp;shareSource=tumblr_share_button` },
																					{ name: "E-Mail", icon: "envelope", color: "#333333", link: `mailto:?subject=${title}&amp;body=${title}%20${url}%20${desc}` },
																					{ name: "VK", icon: "vk", color: "#45668e", link: `http://vk.com/share.php?title=${title}.&amp;url=${url}` },
																					{ name: "XING", icon: "xing", color: "#026466", link: `https://www.xing.com/app/user?op=share;url=${url};title=${title}.` },
																					{ name: "Hacker News", icon: "hacker-news", color: "#FF6600", link: `https://news.ycombinator.com/submitlink?u=${url}&amp;t=${title}.` },
																					{ name: "Telegram", icon: "telegram-plane", color: "#0088cc", link: `https://telegram.me/share/url?text=${title}&amp;url=${url}` },
																					];
																					
																					let socialMediaButtonsContainer = $("#social-media-buttons");
																					socialMediaButtonsContainer.empty();
																					
																					platforms.forEach(platform => {
																					let socialMediaButton = $(`<a class="btn-share" style="background-color: ${platform.color};" href="${platform.link}" target="_blank" rel="noopener" aria-label="${platform.name}">
																					<i class="fab fa-${platform.icon}"></i> ${platform.name}
																					</a>`);
																					socialMediaButtonsContainer.append(socialMediaButton);
																					});
																					
																					$("#social-share-modal").modal("show");
																					});
																					</script>
																					<?php }?>
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					<?php if($ac == ''){?>
																					
																					<?php }?>
																					<?php if($ac == ''){?>
																					
																					<?php }?>
																					<?php if($ac == ''){?>
																					
																					<?php }?>
																					<?php if($ac == ''){?>
																					
																					<?php }?>
																					<?php if($ac == ''){?>
																					
																					<?php }?>
																					<?php if($ac == ''){?>
																					
																					<?php }?>
																					<?php if($ac == ''){?>
																					
																					<?php }?>
																					<?php if($ac == ''){?>
																					
																					<?php }?>
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					
																					</div>
																					<?php }?>
																					</div>
																					</div>
																					<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
																					<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
																					<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
																					<style>
																					th{text-align: center;}
																					.sidebar {
																					background-color: #f8f9fa;
																					padding: 20px;
																					border-radius: 8px;
																					box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
																					}
																					
																					.sidebar .list-group-item {
																					transition: background-color 0.3s, color 0.3s;
																					}
																					
																					.sidebar .list-group-item:hover {
																					background-color: #007bff;
																					color: #fff;
																					}
																					.sidebar .list-group-item a:hover, .sidebar .list-group-item:hover a {
																					color: #fff;
																					}
																					.sidebar li {
																					margin-bottom: 0;
																					}
																					.register, .login {
																					background-color: #fff;
																					padding: 30px;
																					border-radius: 8px;
																					box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
																					margin-top: 50px;
																					text-align: center;
																					}
																					
																					.register h2, .login h2 {
																					margin-bottom: 20px;
																					}
																					.fileUpload input.upload {
																					position: absolute;
																					right: 0;
																					margin: 0;
																					padding: 0;
																					font-size: 20px;
																					cursor: pointer;
																					opacity: 0;
																					filter: alpha(opacity = 0);
																					}
																					.sidebar .list-group li:hover i{color:#fff}
																					
																					.sidebar .list-group i{
																					margin-right: 9px;
																					color: #626260;
																					}
																					a:hover{
																					text-decoration: none;
																					}
																					.sidebar .list-group a{text-decoration: none;
																					color: #626260;
																					}
																					</style>																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																						