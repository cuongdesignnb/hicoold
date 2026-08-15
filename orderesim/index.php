<?php
    define('API_BASE_URL', 'https://tfmshippingsys.fastmove.com.tw/Api');
    define('MERCHANT_ID', 'b000024');
    define('TOKEN', 'b50a245e4aab9aa9bf33ee3613dfca03');
    
    function createEncStr($data, $token) {
        ksort($data);
        $encStr = implode('', $data) . $token;
        return sha1($encStr);
    }
    
    function callApi($endpoint, $payload) {
        $url = API_BASE_URL . $endpoint;
        $contentType = 'application/json';
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: ' . $contentType,
        'Content-Length: ' . strlen($payload)
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            die('Curl error: ' . $error);
        }
        
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return ['httpCode' => $httpCode, 'response' => json_decode($response, true)];
    }
    function createESIMOrder($deptId, $email, $prodList, $systemMail) {
        $data = [
        'merchantId' => MERCHANT_ID,
        'deptId' => $deptId,
        'email' => $email,
        'prodList' => json_encode($prodList),
        'systemMail' => $systemMail
        ];
        $data['encStr'] = createEncStr($data, TOKEN);
        $payload = json_encode($data);
        return callApi('/SOrder/mybuyesim', $payload);
    }
    $deptId = '000039';
    $email = 'recipient@example.com';
    $prodList = [
    [
    'wmproductId' => 'WM_000001',
    'qty' => 1
    ]
    ];
    $systemMail = false;
    
    $response = createESIMOrder($deptId, $email, $prodList, $systemMail);
    if ($response['httpCode'] != 200) {
        die('HTTP error: ' . $response['httpCode'] . "\nResponse: " . print_r($response['response'], true));
    }
    print_r($response['response']);
    
?>