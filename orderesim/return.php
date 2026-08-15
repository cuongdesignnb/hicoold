<?php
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
	file_put_contents('request_log.txt', print_r($_POST, true), FILE_APPEND);
	$data = file_get_contents("php://input");
	if ($data) {
		file_put_contents('request_log.txt', $data . "\n", FILE_APPEND);
	}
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
                $db->where('orderId',$orderId)->update('log_esim',$dataghi);
				 echo '1';
                } else {
				 echo '0';
			}
            $file = fopen('t.txt', 'a');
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