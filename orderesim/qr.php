<?php
	/**
		* GdImage with logo output example
		*
		* @created      18.11.2020
		* @author       smiley <smiley@chillerlan.net>
		* @copyright    2020 smiley
		* @license      MIT
		*
		* @noinspection PhpComposerExtensionStubsInspection, PhpIllegalPsrClassPathInspection
	*/
	declare(strict_types=1);
	
	use chillerlan\QRCode\{QRCode, QROptions};
	use chillerlan\QRCode\Common\EccLevel;
	use chillerlan\QRCode\Data\QRMatrix;
	use chillerlan\QRCode\Output\{QRGdImagePNG, QRCodeOutputException};
	
	error_reporting(E_ALL);
	ini_set('display_errors',1);
	require_once __DIR__.'/vendor/autoload.php';
	
	/*
		* Class definition
	*/
	
	class QRImageWithLogo extends QRGdImagePNG{
		
		/**
			* @throws \chillerlan\QRCode\Output\QRCodeOutputException
		*/
		public function dump(string|null $file = null, string|null $logo = null, string|null $text = null):string{
			$logo ??= '';
			
			// set returnResource to true to skip further processing for now
			$this->options->returnResource = true;
			
			// of course, you could accept other formats too (such as resource or Imagick)
			// I'm not checking for the file type either for simplicity reasons (assuming PNG)
			if(!is_file($logo) || !is_readable($logo)){
				throw new QRCodeOutputException('invalid logo');
			}
			
			// there's no need to save the result of dump() into $this->image here
			parent::dump($file);
			
			$im = imagecreatefrompng($logo);
			if($text !== null){
				$this->addText($text);
			}
			if($im === false){
				throw new QRCodeOutputException('imagecreatefrompng() error');
			}
			
			// get logo image size
			$w = imagesx($im);
			$h = imagesy($im);
			
			// set new logo size, leave a border of 1 module (no proportional resize/centering)
			$lw = (($this->options->logoSpaceWidth - 2) * $this->options->scale);
			$lh = (($this->options->logoSpaceHeight - 2) * $this->options->scale);
			
			// get the qrcode size
			$ql = ($this->matrix->getSize() * $this->options->scale);
			
			// scale the logo and copy it over. done!
			imagecopyresampled($this->image, $im, (($ql - $lw) / 2), (($ql - $lh) / 2), 0, 0, $lw, $lh, $w, $h);
			
			$imageData = $this->dumpImage();
			
			$this->saveToFile($imageData, $file);
			
			if($this->options->outputBase64){
				$imageData = $this->toBase64DataURI($imageData);
			}
			
			return $imageData;
		}
		
		protected function addText(string $text):void{
			// save the qrcode image
			$qrcode = $this->image;
			
			// options things
			$textSize  = 3; // see imagefontheight() and imagefontwidth()
			$textBG    = [200, 200, 200];
			$textColor = [50, 50, 50];
			
			$bgWidth  = $this->length;
			$bgHeight = ($bgWidth + 20); // 20px extra space
			
			// create a new image with additional space
			$this->image = imagecreatetruecolor($bgWidth, $bgHeight);
			$background  = imagecolorallocate($this->image, ...$textBG);
			
			// allow transparency
			if($this->options->imageTransparent){
				imagecolortransparent($this->image, $background);
			}
			
			// fill the background
			imagefilledrectangle($this->image, 0, 0, $bgWidth, $bgHeight, $background);
			
			// copy over the qrcode
			imagecopymerge($this->image, $qrcode, 0, 0, 0, 0, $this->length, $this->length, 100);
			imagedestroy($qrcode);
			
			$fontColor = imagecolorallocate($this->image, ...$textColor);
			$w         = imagefontwidth($textSize);
			$x         = round(($bgWidth - strlen($text) * $w) / 2);
			
			// loop through the string and draw the letters
			foreach(str_split($text) as $i => $chr){
				imagechar($this->image, $textSize, (int)($i * $w + $x), $this->length, $chr, $fontColor);
			}
		}
		
	}
	
	
	/*
		* Runtime
	*/
	
	$options = new QROptions;
	
	$options->version             = 10;
	$options->outputBase64        = false;
	$options->scale               = 5;
	$options->imageTransparent    = false;
	$options->drawCircularModules = true;
	$options->circleRadius        = 0.45;
	$options->keepAsSquare        = [
	QRMatrix::M_FINDER,
	QRMatrix::M_FINDER_DOT,
	];
	// ecc level H is required for logo space
	$options->eccLevel            = EccLevel::H;
	$options->addLogoSpace        = true;
	$options->logoSpaceWidth      = 13;
	$options->logoSpaceHeight     = 13;
	
	
	$qrcode = new QRCode($options);
	
	
	
	$rsp_url = "https://example.com"; // URL của nhà cung cấp dịch vụ viễn thông
$activation_code = "";            // Mã kích hoạt (nếu có)
$iccid = "240827214000209XUSUZMQX";                      // ICCID (nếu có)
$eid = "";                        // EID (nếu có)
$redemption_code = "2408272140002093GxCHHgE"; // Mã redemptionCode

// Tạo chuỗi QR code theo định dạng LPA
$qr_data = "LPA:1$".$rsp_url."$".$activation_code."$".$iccid."$".$eid."$".$redemption_code;

	
	
	
	
	$qrcode->addByteSegment($qr_data);
	
	$qrOutputInterface = new QRImageWithLogo($options, $qrcode->getQRMatrix());
	
	// dump the output, with an additional logo
	// the logo could also be supplied via the options, see the svgWithLogo example
	$out = $qrOutputInterface->dump(null, __DIR__.'/logo.png');
	
	
	header('Content-type: image/png');
	
	echo $out;
	
exit;