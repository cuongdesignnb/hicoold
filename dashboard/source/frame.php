<?php
// echo $frame;
if(!file_exists("module/frame_".$frame.".php"))$frame ='error';
switch (addslashes($frame)){
	case "logout"           : 
		session_unset();
		echo "<script>window.location='".$wrbsitelink."/home.html'</script>";
		break;
	case "home"             : include("module/frame_home.php");break;
	case $frame			: include("module/frame_".$frame.".php");break;
	default                 : include("module/frame_home.php");break;

}
?>