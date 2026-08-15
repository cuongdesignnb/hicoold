<?php
	require_once('lib/config.php');
	if (@$_REQUEST['act']=='logout'){ session_unset();
		$past = time() - 3600;
		foreach ( $_COOKIE as $key => $value )
		{
			setcookie( $key, $value, $past, '/' );
		}
		
		header("Location: dang-nhap.html");
		exit();
	}if($_COOKIE['user_level'] != 1){exit('<script>window.location.href = "/account"</script>');}
	
	$frame=isset($_GET['frame'])?($_GET['frame']): 'home';
	$router = strtok($_SERVER["REQUEST_URI"], '?');
	$frame_s = explode('dashboard',$router)[1];
	$frame = str_replace('/','',$frame_s);
	if($frame == 'dang-nhap.html'){require_once("login.php");exit();}
	if (!isset($_COOKIE['username'])) {
		header("Location: dang-nhap.html");
	}
	if($frame == '' || $frame == 'index.html') $frame = 'home';
	if($frame == 'ajax') {require_once("source/index.php"); exit();}
	
	require_once("source/head.php");
	require_once("source/frame.php");
	require_once("source/footer.php");
?>				