<?php
	require("../lib/config.php");
	if(!empty($_FILES['img_file']['name'])){
		$error = '';
		$img = '';
		$dir = ''.$thumucup.'/';
		$dirg = $thumucghi.'/';
		$extensions = array("jpeg","gif","webp","jpg","png","JPEG","GIF","WEBP","JPG","PNG");
		$getid=$_GET['id'];
		$i=1;
		foreach($_FILES['img_file']['tmp_name'] as $key => $tmp_name )
		{
			$rand5=substr(str_shuffle(str_repeat('abcdefghijklmnopqrstuvwxyz0123456789',9)),0,8);
			$file_name = $_FILES['img_file']['name'][$key];
			$file_size =$_FILES['img_file']['size'][$key];
			$file_tmp =$_FILES['img_file']['tmp_name'][$key];
			$file_type=$_FILES['img_file']['type'][$key];
			$tmp = explode('.', $file_name);
			$extension=$tmp[1];
			$file_ext= end($tmp);
			if(in_array($file_ext,$extensions ) === true)
			{
				$extsmall=strrchr($file_name, ".");
				$watermarksrc=('../../upload/watermark.png');  
				if(move_uploaded_file($file_tmp,$dir.$rand5.$extsmall))
				{
						$url=$dirg.$rand5.$extsmall;
						$timed=time();
						if($_POST['qrcode'] == 1){
						$sql = "INSERT INTO ".$prefix."qrcode (images_groups, images_link, images_time, images_status) VALUES ('$getid', '$url', '$timed', '1')";
							}else{
						$sql = "INSERT INTO ".$prefix."images (images_groups, images_link) VALUES ('$getid', '$url')";
							}
						mysqli_query($conn,$sql);
						$oldid = mysqli_insert_id($conn);
						if(($i++)==1){$sd='data-url="'.$dirg.$rand5.$extsmall.'"';}else{$sd='';}
						$img .= '<div class="thumbsid'.$oldid.'" style="padding-left: 9px;float: left;height: 111px;max-width:100px;"><div style="height: 111px;max-width:100px;" class="thumbnail " '.$sd.'>';
						$img .= '<img data-id="'.$oldid.'" class="xoahinh" style="position: absolute;z-index: 2;" src="assets/images/details_close.png" /><img class="thumb" style="height:100px;" src="../'.$dirg.$rand5.$extsmall.'" /><img data-url="'.$dirg.$rand5.$extsmall.'" class="setthumb" style="top:-17px;position:relative;z-index: 2;" src="assets/images/untick.png" />';
						$img .= '</div></div>';		
						}
						else
						$error = 'Error in uploading few files. Some files couldn\'t be uploaded.';				
						}	
						else
						{
						$error = 'Error in uploading few files. File type is not allowed.';
						}		
						}
						echo (json_encode(array('error' => $error, 'w' => $watermark, 'img' => $img)));	
						}
						if(!empty($_POST['imgid'])){
						if(!$web_demo){
						$i = isset($_POST['imgid']) ? ($_POST['imgid']) : '0';
						$r = getRecord($prefix.'images',"images_id=".$i);
						if(file_exists('../../'.$r['images_link'])) @unlink('../../'.$r['images_link']);
						$sqli="DELETE FROM `".$prefix."images` WHERE `images_id` = $i";
						mysqli_query($conn,$sqli);
						}
						}
						die();
						?>						