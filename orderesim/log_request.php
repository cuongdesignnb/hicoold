<?php
// Lấy thông tin từ biến môi trường
$remote_addr = $_SERVER['REMOTE_ADDR'];
$request_method = $_SERVER['REQUEST_METHOD'];
$request_uri = $_SERVER['REQUEST_URI'];
$http_referer = $_SERVER['HTTP_REFERER'];
$http_user_agent = $_SERVER['HTTP_USER_AGENT'];
$request_time = date('Y-m-d H:i:s');

// Kiểm tra xem có cần ghi log hay không (dựa trên biến môi trường)
if (isset($_SERVER['log_request']) && $_SERVER['log_request'] == 1) {
    // Lấy dữ liệu từ body request (nếu có)
    $request_body = file_get_contents('php://input');

    // Định dạng dữ liệu cần ghi vào log
    $log_data = "[{$request_time}] {$remote_addr} - {$request_method} {$request_uri} {$http_referer} {$http_user_agent}\n";
    if (!empty($request_body)) {
        $log_data .= $request_body . "\n";
    }

    // Ghi dữ liệu vào file log
    $log_file = '/home/gyeoecyohosting/public_html/esim.socdo.com/orderesim/t.txt'; // Thay thế bằng đường dẫn thực tế
    file_put_contents($log_file, $log_data, FILE_APPEND);
  $log_files = 'ta.txt'; // Thay thế bằng đường dẫn thực tế
    file_put_contents($log_files, $log_data, FILE_APPEND);

}