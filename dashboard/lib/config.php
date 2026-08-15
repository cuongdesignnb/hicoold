<?php
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\SMTP;
	
	// Include session configuration for Docker localhost
	if (!function_exists('configure_session_for_localhost')) {
		require_once(dirname(__DIR__, 2)."/session_config.php");
	}
	
	error_reporting(E_ALL);
	ini_set('display_errors',0);
	require_once('Exception.php');
	require_once('PHPMailer.php');
	require_once('SMTP.php');
	require_once("PvSdB.php");
	
	// Docker environment variables
	$hostname     = getenv('DB_HOST') ?: "hico-mysql";
	$username     = getenv('DB_USER') ?: "hico_user";
	$password     = getenv('DB_PASSWORD') ?: "hico_password_2024";
	$databasename = getenv('DB_NAME') ?: "hico_database";
	
	$mail_smtp_host = "smtp.gmail.com";
	$mail_smtp_port = "587";
	$mail_smtp_user = "sim4g.com@gmail.com";
	$mail_smtp_pass = "fyrp wqfe vsfv bykz";
	$mail_smtp_subject = "✅ Đơn Hàng mới từ HICO.VN";
	$prefix = "";
	$web_demo=0; 
	$db_details = array('db_host' => $hostname,'db_user' => $username,'db_pass' => $password,'db_name' => $databasename,'rootadmin' => false);
	$visitorTimeout = 100;
	$conn = new mysqli($hostname, $username, $password, $databasename);
	$multiLanguage = 1;
	mysqli_set_charset($conn, "utf8");
	$connDB = new PDO('mysql:host='.$hostname.';dbname='.$databasename, $username, $password);
	$connDB->exec("set names utf8");
	$db = new PvSdB($hostname, $username, $password, $databasename);
	// $PvSf = new PvSf();
	$db->setPrefix ($prefix);
	$giadola=20833.3333;
	if (isset($_COOKIE['username'])) {
		array_map( 'unlink', array_filter((array) glob("../../cache/*") ) );
		array_map( 'unlink', array_filter((array) glob("cache/*") ) );
	}
	if(!empty($_POST['clag'])){
		$_SESSION['language'] = $_POST['clag'];
		echo $_SESSION['language'];exit();
	}
	if(empty($_SESSION['language'])){
		$lag='_vn';
		$clag='vn';
		}else{
		$lag=$_SESSION['language'];
		$clag=$lag;
	}
	$fulldata='';
	$cacheFile = dirname(__DIR__).'/../cache/cauhinh';
	if(file_exists($cacheFile)){
		$fileContents = file_get_contents($cacheFile);
		$cauhinh = json_decode($fileContents, true);
		}else{
		$data_cache =$db->where ('cauhinh_id',1)->getOne("cauhinh");
		$resultsJSON = json_encode($data_cache);
		file_put_contents($cacheFile, $resultsJSON);
		$cauhinh = $data_cache;
	}
	$cauhinh =$db->where ('cauhinh_id',1)->getOne("cauhinh");
	$days=date("Ym");
	$title=$cauhinh['cauhinh_sitetitle'];
	$sotintrang=$cauhinh['cauhinh_newspage'];
	$sitelink=$themelink=$sitetheme=$cauhinh['cauhinh_siteurl'].'';
	$desc=$cauhinh['cauhinh_sitedesc'];
	$thumucup='../../'.$cauhinh['cauhinh_siteimage'].'/'.$days;
	$thumucghi=$cauhinh['cauhinh_siteimage'].'/'.$days;
	$watermark=$cauhinh['cauhinh_watermark'];
	$captcha_code = substr(str_shuffle("0123456789"), 0, 6);
?>