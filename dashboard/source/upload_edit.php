<?php
	require("../lib/config.php");
	if(!empty($_FILES['image']['name'])){
		$error = '';
		$img = '';
		$dir = ''.$thumucup.'/';
		$dirg = $thumucghi.'/';
		$extensions = array("jpeg","gif","jpg","png","JPEG","GIF","JPG","PNG");
		$i=1;
			$rand5=substr(str_shuffle(str_repeat('abcdefghijklmnopqrstuvwxyz0123456789',9)),0,8);
			$file_name = $_FILES['image']['name'];
			$file_size =$_FILES['image']['size'];
			$file_tmp =$_FILES['image']['tmp_name'];
			$file_type=$_FILES['image']['type'];
			$tmp = explode('.', $file_name);
			$file_ext= end($tmp);
			$extension=$tmp[1];
			if(in_array($file_ext,$extensions ) === true)
			{
				$extsmall=strrchr($file_name, ".");
				$watermarksrc=('../../upload/watermark.png');  
				if(move_uploaded_file($file_tmp,$dir.$rand5.$extsmall))
				{
					if($watermark!=0){
		list($img_width, $img_height) = getimagesize($dir.$rand5.$extsmall);
		$new_image_width    = ($img_width);
		$new_image_height   = ($img_height);
		$imagew_scale=round($new_image_width/3);
		list($imgw_width, $imgw_height) = getimagesize($watermarksrc);
		$ratioss = $imagew_scale / $imgw_width;
		$new_imagew_width    = ceil($imagew_scale);
		$new_imagew_height   = $imgw_height * $ratioss;
		$watermarksrcs = imagecreatetruecolor($new_imagew_width, $new_imagew_height);
		imagealphablending($watermarksrcs, false);
		imagesavealpha($watermarksrcs, true);
		$transparent = imagecolorallocatealpha($watermarksrcs, 0, 0, 0, 127);
		imagefilledrectangle($watermarksrcs, 0, 0, $new_imagew_width, $new_imagew_height, $transparent);
		$source = imagecreatefrompng($watermarksrc);
		imagecopyresized($watermarksrcs, $source, 0, 0, 0, 0, $new_imagew_width, $new_imagew_height, $imgw_width, $imgw_height);	
		if($watermark==1){
		$watermark_left = ($new_image_width-$new_imagew_width)/2; //watermark left
		$watermark_bottom = ($new_image_height-$new_imagew_height)/2; //watermark bottom
		}else{
		$watermark_left = ($new_image_width-$new_imagew_width); //watermark left
		$watermark_bottom = ($new_image_height-$new_imagew_height); //watermark bottom
		}
		$new_name=$dir.$rand5.$extsmall;
		if($extension == 'jpg' || $extension == 'jpeg'){
							$image = imagecreatefromjpeg( $new_name );
							}else{
							$image = imagecreatefrompng( $new_name );
						}
		$logoImage = ($watermarksrcs);
		imagealphablending( $logoImage, true );

		$imageWidth=imagesx($image);
		$imageHeight=imagesy($image); 
		$logoWidth=imagesx($logoImage);
		$logoHeight=imagesy($logoImage);

		imagecopy(
		  $image,
		  $logoImage,
		  $watermark_left, $watermark_bottom,
		  0, 0,
		  $logoWidth, $logoHeight );

		imagejpeg($image, $new_name, 100);
		// @imagepng( $image, $new_name , 60);
			}else{
				
		list($img_width, $img_height) = getimagesize($dir.$rand5.$extsmall);
		$new_image_width    = ($img_width);
		$new_image_height   = ($img_height);
				$new_name=$dir.$rand5.$extsmall;
			if($extension == 'jpg' || $extension == 'jpeg'){
							$image = imagecreatefromjpeg( $new_name );
							}else{
							$image = imagecreatefrompng( $new_name );
						}
			@imagejpeg($image, $new_name, 100);
			}
					$url=$dirg.$rand5.$extsmall;
}
				else
				$error = 'Error in uploading few files. Some files couldn\'t be uploaded.';				
			}	
			else
			{
				$error = 'Error in uploading few files. File type is not allowed.';
			}	
		echo '{"data":{"id":"sudjIzE","title":null,"description":null,"datetime":1618468118,"type":"image\/png","animated":false,"width":'.$new_image_width.',"height":'.$new_image_height.',"size":30740,"views":0,"bandwidth":0,"vote":null,"favorite":false,"nsfw":null,"section":null,"account_url":null,"account_id":0,"is_ad":false,"in_most_viral":false,"has_sound":false,"tags":[],"ad_type":0,"ad_url":"","edited":"0","in_gallery":false,"deletehash":"2V5O9OPaz03ZR34","name":"","link":"'.$sitelink.'/'.$dirg.$rand5.$extsmall.'"},"success":true,"status":200}';	
		// echo (json_encode(array('location' => $sitelink.'/'.$dirg.$rand5.$extsmall)));	
	}
	if(!empty($_POST['imgid'])){
		$i = isset($_POST['imgid']) ? ($_POST['imgid']) : '0';
		$r = getRecord($prefix.'images',"images_id=".$i);
		if(file_exists('../'.$r['images_link'])) @unlink('../'.$r['images_link']);
		$sqli="DELETE FROM `".$prefix."images` WHERE `images_id` = $i";
		mysqli_query($conn,$sqli);
	}
	die();
?>