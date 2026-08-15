<?php
	require("../lib/config.php");
$upload_dir = '../../uploads/qrcode/';
$uploaded_images = [];
// header("Content-type:application/json");
function generateRandomString($length = 30) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $characters_length = strlen($characters);
    $random_string = '';
    for ($i = 0; $i < $length; $i++) {
        $random_string .= $characters[rand(0, $characters_length - 1)];
    }
    return $random_string;
}

if (isset($_FILES['images'])) {
    foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
        $file_extension = pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
        $random_file_name = generateRandomString() . '.' . $file_extension;
        $file_tmp = $_FILES['images']['tmp_name'][$key];
        $file_path = $upload_dir . $random_file_name;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $uploaded_images[] = $file_path;
        }
    }

    // if ($conn->connect_error) {
        // die("Kết nối thất bại: " . $conn->connect_error);
    // }

    $unique_id = $_POST['unique_id'];

    foreach ($uploaded_images as $image_url) {
    $data_i['unique_id'] = $unique_id;
    $data_i['image_url'] = $image_url;
    $data_i['donhang_code'] = 0;
    $data_i['status'] = 1;
    $db->insert('product_variation_images', $data_i);
    
        // $stmt = $conn->prepare("INSERT INTO product_variation_images (unique_idunique_id, image_url, status) VALUES (?, ?, ?)");
        // $stmt->bind_param("is", $unique_id, $image_url, 1);
        // $stmt->execute();
        // $stmt->close();
    }

    $conn->close();
    echo json_encode($uploaded_images);
}
?>