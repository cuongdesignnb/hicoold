<?php
/**
 * Custom AJAX handler for admin wallet/point adjustments
 * This file handles actions that the obfuscated source/index.php does not cover
 */
require_once('lib/config.php');

// Security: Only admin (user_level == 1) can access
if(!isset($_COOKIE['user_level']) || $_COOKIE['user_level'] != 1) {
    die('Unauthorized');
}

$action = isset($_POST['a']) ? $_POST['a'] : '';

switch($action) {
    case 'adjust_balance':
        adjustBalance($db);
        break;
    case 'adjust_point':
        adjustPoint($db);
        break;
    default:
        die('Invalid action');
}

function adjustBalance($db) {
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $type = isset($_POST['adjust_type']) ? $_POST['adjust_type'] : '';
    $amount = isset($_POST['adjust_amount']) ? intval($_POST['adjust_amount']) : 0;
    $note = isset($_POST['adjust_note']) ? addslashes(trim($_POST['adjust_note'])) : '';
    
    // Validate
    if(!$user_id) die('User ID không hợp lệ');
    if(!in_array($type, ['+', '-'])) die('Loại điều chỉnh không hợp lệ');
    if($amount < 1000) die('Số tiền tối thiểu là 1.000₫');
    if(empty($note)) die('Vui lòng nhập ghi chú');
    
    // Get current user
    $user = $db->where('user_id', $user_id)->getOne('user');
    if(!$user) die('Không tìm thấy thành viên');
    
    $current_balance = intval($user['user_tien']);
    
    if($type == '+') {
        $new_balance = $current_balance + $amount;
    } else {
        if($amount > $current_balance) die('Số dư không đủ để trừ');
        $new_balance = $current_balance - $amount;
    }
    
    // Update user balance
    $db->where('user_id', $user_id);
    $result = $db->update('user', ['user_tien' => $new_balance]);
    
    if($result) {
        // Log the transaction
        $log_data = [
            'user' => $user_id,
            'tien' => $amount,
            'loai' => $type,
            'noidung' => '[Admin] ' . $note,
            'thoigian' => time(),
            'sodu_sau' => $new_balance
        ];
        $db->insert('tien_log', $log_data);
        
        echo 'Điều chỉnh số dư thành công!';
    } else {
        echo 'Có lỗi xảy ra khi cập nhật';
    }
}

function adjustPoint($db) {
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $type = isset($_POST['adjust_type']) ? $_POST['adjust_type'] : '';
    $amount = isset($_POST['adjust_amount']) ? intval($_POST['adjust_amount']) : 0;
    $note = isset($_POST['adjust_note']) ? addslashes(trim($_POST['adjust_note'])) : '';
    
    // Validate
    if(!$user_id) die('User ID không hợp lệ');
    if(!in_array($type, ['+', '-'])) die('Loại điều chỉnh không hợp lệ');
    if($amount < 1) die('Số điểm phải lớn hơn 0');
    if(empty($note)) die('Vui lòng nhập ghi chú');
    
    // Get current user
    $user = $db->where('user_id', $user_id)->getOne('user');
    if(!$user) die('Không tìm thấy thành viên');
    
    $current_diem = intval($user['user_diem']);
    
    if($type == '+') {
        $new_diem = $current_diem + $amount;
    } else {
        if($amount > $current_diem) die('Điểm không đủ để trừ');
        $new_diem = $current_diem - $amount;
    }
    
    // Update user points
    $db->where('user_id', $user_id);
    $result = $db->update('user', ['user_diem' => $new_diem]);
    
    if($result) {
        // Log the transaction
        $log_data = [
            'user' => $user_id,
            'diem' => $amount,
            'loai' => $type,
            'noidung' => '[Admin] ' . $note,
            'thoigian' => time()
        ];
        $db->insert('diem_log', $log_data);
        
        echo 'Điều chỉnh điểm thành công!';
    } else {
        echo 'Có lỗi xảy ra khi cập nhật';
    }
}
?>
