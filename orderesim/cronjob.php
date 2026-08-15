<?php 
	require_once("../dashboard/lib/config.php");
	$url = "https://fmshippingsys.fastmove.com.tw/Api/OrderRedemption/redemption";
	$token = $cauhinh['cauhinh_esim_token'];
	$merchantId = $cauhinh['cauhinh_merchantId'];
	$list_don= $db->where('data','0')->get('rede_esim');
	if($db->count > 0){
		foreach($list_don as $row){
			$dataString = $merchantId.$row['orderId'].'0'. $token;
			$encStr = sha1($dataString);
			$data = [
			"merchantId" => $merchantId,
			"rcode" => $row['orderId'],
			"qrcodeType" => 0,
			"encStr" => $encStr
			];
			
			// Chuyển dữ liệu thành chuỗi JSON
			$jsonData = json_encode($data);
			
			// Khởi tạo cURL
			$ch = curl_init($url);
			
			// Thiết lập các tùy chọn cURL
			curl_setopt($ch, CURLOPT_POST, true); // Sử dụng phương thức POST
			curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData); // Gửi dữ liệu JSON
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Lấy kết quả trả về
			curl_setopt($ch, CURLOPT_HTTPHEADER, [
			"Content-Type: application/json", // Đặt Content-Type là application/json
			"Content-Length: " . strlen($jsonData) // Độ dài nội dung
			]);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
			// Thực hiện yêu cầu cURL
			$response = curl_exec($ch);
			
			// Kiểm tra lỗi cURL
			if (curl_errno($ch)) {
				echo "cURL Error: " . curl_error($ch);
				} else {
				// Hiển thị kết quả trả về
				echo "Response: " . $response;
			}
			
			// Đóng cURL
			curl_close($ch);
			
		}
		
	}
	exit();
	$file = 'a.txt';
	
	// Đọc số hiện tại từ file a.txt
	$currentNumber = file_get_contents($file);
	
	// Tăng số lên 1 đơn vị
	$newNumber = $currentNumber + 1;
	
	// Ghi số mới vào file a.txt
	file_put_contents($file, $newNumber);
?>