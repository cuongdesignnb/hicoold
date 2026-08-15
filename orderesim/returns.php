<?php
	
	
	
	
	
	// $datav = '{"orderId":"b0000682412080007","orderSN":"241208210245477y6cmjFJL","orderTime":"2024-12-08 21:06:00","itemList":[{"iccid":"89862100841200011081","productName":"DTAC Thailand Happy Tourist219","redemptionCode":"HdK2urD6j9"}],"encStr":"5e25a971e641b671db57f9b5cb8751c319a168f3","code":0,"msg":"\u6210\u529f"}';
	
	// $datax = json_decode($datav, true);
	// if (isset($datax['itemList']) && is_array($datax['itemList'])) {
	// foreach ($datax['itemList'] as $item) {
	// if (isset($item['redemptionCode'])) {
	// $dataghis['orderId'] = $item['redemptionCode'];
	// $dataghis['data'] = 0;
	// $dataghis['data_full'] = json_encode($jsonData);
	// $dataghis['time'] = time();
	// print_r($dataghis);
	// $db->where('orderId',$item['redemptionCode'])->insert('rede_esim',$dataghis);
	// } else {
	// }
	// }
	// }
	
	
	// exit();
	if(1==2){
		// 判断请求方法是否为 POST
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			
			// 获取原始POST数据
			$postData = file_get_contents("php://input");
			
			// 解析JSON数据
			$data = json_decode($postData, true);
			
			// 获取当前日期和时间
			$date = date('Y-m-d_H-i-s');
			
			// 获取当前毫秒数
			list($microseconds, $seconds) = explode(' ', microtime());
			$milliseconds = round($microseconds * 1000);
			
			// 指定要保存数据的文件路径
			$filePath = "esim_response_{$date}_{$milliseconds}.txt";
			
			// 将数据写入文件
			file_put_contents($filePath, mb_convert_encoding(print_r($data, true), 'UTF-8'));
			
			echo "1";
			} else {
			echo "Invalid request method";
		}
	}
	file_put_contents('request_log_ss.txt', print_r($_POST, true), FILE_APPEND);
	$data = file_get_contents("php://input");
	if ($data) {
		file_put_contents('request_log_ss.txt', $data . "\n", FILE_APPEND);
	}
	
	// exit();
    require_once("../dashboard/lib/config.php");
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = file_get_contents('php://input');
        $data = preg_replace('/"resultcode":\s*(\d{3})/', '"resultcode": "$1"', $data);
        $jsonData = json_decode($data, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (isset($jsonData['orderId'])) {
                $orderId = $jsonData['orderId'];
                $dataghi['orderId'] = $orderId;
                $dataghi['data'] = json_encode($jsonData);
                $dataghi['time'] = time();
                // $db->insert('log_esim',$dataghi);
                $db->where('orderId',$orderId)->update('log_esim',$dataghi);
				$datax = json_decode($dataghi['data'], true);
				if (isset($datax['itemList']) && is_array($datax['itemList'])) {
					foreach ($datax['itemList'] as $item) {
						if (isset($item['redemptionCode'])) {
							$dataghis['orderId'] = $item['redemptionCode'];
							$dataghis['data'] = 0;
							$dataghis['data_full'] = json_encode($jsonData);
							$dataghis['time'] = time();
							$db->insert('rede_esim',$dataghis);
							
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
									$jsonData = json_encode($data);
									$ch = curl_init($url);
									curl_setopt($ch, CURLOPT_POST, true);
									curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
									curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
									curl_setopt($ch, CURLOPT_HTTPHEADER, [
									"Content-Type: application/json",
									"Content-Length: " . strlen($jsonData)
									]);
									curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
									curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
									$response = curl_exec($ch);
									if (curl_errno($ch)) {
										} else {
									}
									curl_close($ch);
									
								}
								
							}
							// echo "Redemption Code: " . $item['redemptionCode'];
							} else {
						}
					}
				}
				echo '1';
                } else {
				echo '0';
			}
            $file = fopen('d.txt', 'a');
            fwrite($file, json_encode($jsonData) . "\n");
            fclose($file);
			
			exit();
			} else {
			// In lỗi JSON
			echo 'error ' . json_last_error_msg();	exit();
		}
	} else {
	echo '0';	exit();
	}    				