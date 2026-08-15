<?php
	$src=isset($_GET['src'])?($_GET['src']): '';
	$src='../../'.$src;
	function getUrlMimeType($url)
    {
        $buffer = file_get_contents($url);
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        return $finfo->buffer($buffer);
	}
	$width=isset($_GET['w'])?($_GET['w']): '100';
	$height=isset($_GET['h'])?($_GET['h']): '100';
	$source_image = '';	
	if(getUrlMimeType($src) == 'image/png'){
		$source_image = imagecreatefrompng($src);
	}
	else if(getUrlMimeType($src) == 'image/webp'){
		$source_image = imagecreatefromwebp($src);
	}else{
	$source_image = imagecreatefromjpeg($src);	
	}
	$source_imagex = imagesx($source_image);
	$source_imagey = imagesy($source_image);
	$dest_imagex = $width;
	$dest_imagey = $height;
	$dest_image = imagecreatetruecolor($dest_imagex, $dest_imagey);
	if(getUrlMimeType($src) == 'image/webp'){
		imagealphablending($dest_image, false);
		imagesavealpha($dest_image, true);
		$transparent = imagecolorallocatealpha($dest_image, 255, 255, 255, 127);
		imagefilledrectangle($dest_image, 0, 0, $dest_imagex, $dest_imagey, $transparent);
	}
	if(getUrlMimeType($src) == 'image/png'){
		imagealphablending($dest_image, false);
		imagesavealpha($dest_image, true);
		$transparent = imagecolorallocatealpha($dest_image, 255, 255, 255, 127);
		imagefilledrectangle($dest_image, 0, 0, $dest_imagex, $dest_imagey, $transparent);
	}
	imagecopyresampled($dest_image, $source_image, 0, 0, 0, 0, 
	$dest_imagex, 
	$dest_imagey, $source_imagex, $source_imagey);
	header("Content-Type: image/jpeg");
	imagepng($dest_image);
	if(getUrlMimeType($src) == 'image/png'){
		header("Content-Type: image/png");
		imagejpeg($dest_image,NULL,80);
	}
	if(getUrlMimeType($src) == 'image/webp'){
		header("Content-Type: image/webp");
		imagewebp($dest_image);
	}
?>
