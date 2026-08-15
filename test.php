 <?php if(!session_id()) @session_start(); ob_start();
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\SMTP;
	 require_once("dashboard/lib/config.php");

       $result = $db->where ('donhang_code','DH202410122103')->getOne("donhang");
       $fdsfds= @file_get_contents($cauhinh['cauhinh_siteurl'].'/thankyou?code='.$result['donhang_code']);
        $fdsfds= @file_get_contents($cauhinh['cauhinh_siteurl'].'/thankyou?code='.$result['donhang_code']);
        $fdsfds= @file_get_contents($cauhinh['cauhinh_siteurl'].'/thankyou?code='.$result['donhang_code']);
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
			$mail->addAddress($result['mua_ghichu'], $result['mua_ten']);
			$mail->addBCC($cauhinh['cauhinh_email']);
			$mail->Subject = "✅ Cập Nhật Đơn Hàng Trên HICO.VN";
			$mail->msgHTML(file_get_contents($cauhinh['cauhinh_siteurl'].'/thankyou?code='.$result['donhang_code']), __DIR__);
			$mail->AltBody = 'This is a plain-text message body';
			$mail->SMTPDebug  = 1; 
			if (!$mail->send());
        
        
        
        
        echo json_encode(['success'=>TRUE]);
        
