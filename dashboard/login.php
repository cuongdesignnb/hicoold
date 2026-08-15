<?php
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
					@mkdir(''.$thumucup,0777);
					setcookie('sesshoten',$row['user_hoten'], time() + (86400 * 30), "/");
					setcookie('sessuid', $row['user_id'], time() + (86400 * 30), "/");
					setcookie('user_level', $row['user_level'], time() + (86400 * 30), "/");
					setcookie('username', $username, time() + (86400 * 30), "/");
					setcookie('password',  md5($password), time() + (86400 * 30), "/");
					header('Location: index.html');
					header('Location: index.html');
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
				$data_user['user_sodienthoai']=$_POST['txtMail'];
				$data_user['user_pass']=$_POST['txtPwdl'];
				$data_user['user_level']=3;
				if($db->insert("user",$data_user)){
					header('Location: dang-nhap.html?ac=signup-ok');
					}else{
					$mss ='Tên đăng nhập hoạc địa chỉ email đã tồn tại. Vui lòng thử lại!';
				}
			}
		}
	}
?><!DOCTYPE html>
<html lang="en">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="description" content="Cuba admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
		<meta name="keywords" content="admin template, Cuba admin template, dashboard template, flat admin template, responsive admin template, web app">
		<meta name="author" content="pixelstrap">
		<link rel="icon" href="assets/images/favicon.png" type="image/x-icon">
		<link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
		<title>Dashboard Technology</title>
		<!-- Google font-->
		<link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">
		<!-- ico-font-->
		<link rel="stylesheet" type="text/css" href="assets/css/vendors/icofont.css">
		<!-- Themify icon-->
		<link rel="stylesheet" type="text/css" href="assets/css/vendors/themify.css">
		<!-- Flag icon-->
		<link rel="stylesheet" type="text/css" href="assets/css/vendors/flag-icon.css">
		<!-- Feather icon-->
	<link rel="stylesheet" type="text/css" href="assets/css/vendors/feather-icon.css">
    <!-- Plugins css start-->
    <!-- Plugins css Ends-->
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="assets/css/vendors/bootstrap.css">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link id="color" rel="stylesheet" href="assets/css/color-1.css" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="assets/css/responsive.css">
	</head>
	<body>
		<!-- login page start-->
		<div class="container-fluid">
			<div class="row">
				<div class="col-xl-7"><img class="bg-img-cover bg-center" src="assets/images/login/2.jpg" alt="looginpage"></div>
				<div class="col-xl-5 p-0">
					<div class="login-card login-dark">
						<div>
							<div><a class="logo text-start" href="index.html"><img class="img-fluid for-light" src="assets/images/logo/logo.png" alt="looginpage"><img class="img-fluid for-dark" src="assets/images/logo/logo_dark.png" alt="looginpage"></a></div>
							<?php 
								if($ac == 'sign-up'){
								?>
								<div class="login-main"> 
									<form autocomplete="off" class="theme-form" action="" method="post"
									<h4>Đăng ký tài khoản</h4>
									<p>Nhập thông tin cá nhân của bạn để tạo tài khoản</p>
									<p style="color:red"><?php echo $mss;?></p>
									<div class="form-group">
										<label class="col-form-label pt-0">Họ tên</label>
										<div class="row g-2">
											<div class="col-12">
												<input class="form-control" name="hoten" type="text" required="" placeholder="Họ tên đầy đủ của bạn">
											</div>
										</div>
									</div>
									<div class="form-group">
										<label class="col-form-label">Tên đăng nhập</label>
										<input class="form-control" type="text" name="user_name" required="" placeholder="anguyen">
									</div>
									<div class="form-group">
										<label class="col-form-label">Số điện thoại</label>
										<input class="form-control" type="tel" required="" name="txtPhone" placeholder="0968 842 879">
									</div>
									<div class="form-group">
										<label class="col-form-label">Địa chỉ Email</label>
										<input class="form-control" type="email" required="" name="txtMail" placeholder="test@gmail.com">
									</div>
									<div class="form-group">
										<label class="col-form-label">Mật khẩu</label>
										<div class="form-input position-relative">
											<input autocomplete="off" class="form-control" type="password" name="txtPwdl" required="" placeholder="*********">
											<div class="show-hide"><span class="show"></span></div>
										</div>
									</div>
									<div class="form-group mb-0">
										<div class="checkbox p-0">
											<input id="checkbox1" required="" type="checkbox">
											<label class="text-muted" for="checkbox1">Đồng ý với<a class="ms-2" href="#"> các điều khoản.</a></label>
										</div>
										<button class="btn btn-primary btn-block w-100" name="btnSignup" type="submit">Đăng ký</button>
									</div>
									<p class="mt-4 mb-0 text-center">Bạn đã có tài khoản?<a class="ms-2" href="dang-nhap.html">Đăng nhập</a></p>
								</form>
							</div>
							<?php }else{?>
							<div class="login-main"> 
								<form autocomplete="off" class="theme-form" action="" method="post">
									<h4>Đăng nhập</h4>
									<p><?php echo $ms;?></p>
									<div class="form-group">
										<label class="col-form-label">Tên đăng nhập</label>
										<input autocomplete="off" class="form-control" type="text" name="txtMail" required="" placeholder="anguyen">
									</div>
									<div class="form-group">
										<label class="col-form-label">Mật khẩu</label>
										<div class="form-input position-relative">
											<input autocomplete="off" class="form-control" type="password" name="txtPwdl" required="" placeholder="*********">
											<div class="show-hide"><span class="show"></span></div>
										</div>
									</div>
									<div class="form-group mb-0">
										<button class="btn btn-primary btn-block w-100" name="btnLogin" type="submit">Đăng nhập</button>
									</div>
									<p class="mt-4 mb-0 text-center">Bạn chưa có tài khoản?<a class="ms-2" href="dang-nhap.html?ac=sign-up">Đăng ký</a></p>
								</form>
							</div>
						<?php }?>
					</div>
				</div>
			</div>
		</div>
		<!-- latest jquery-->
		<script src="assets/js/jquery.min.js"></script>
		<!-- Bootstrap js-->
		<script src="assets/js/bootstrap/bootstrap.bundle.min.js"></script>
		<!-- feather icon js-->
		<script src="assets/js/icons/feather-icon/feather.min.js"></script>
		<script src="assets/js/icons/feather-icon/feather-icon.js"></script>
		<!-- scrollbar js-->
		<!-- Sidebar jquery-->
		<script src="assets/js/config.js"></script>
		<!-- Plugins JS start-->
		<!-- Plugins JS Ends-->
		<!-- Theme js-->
		<script src="assets/js/script.js"></script>
	</div>
</body>
</html>