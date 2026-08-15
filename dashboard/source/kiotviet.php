<?php
	function sendRequest($url, $method = 'GET', $data = null, $headers = []) {
    $curl = curl_init();

    switch ($method) {
        case "POST":
            curl_setopt($curl, CURLOPT_POST, 1);
            if ($data) curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
            break;
        case "PUT":
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
            if ($data) curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
            break;
        default:
            if ($data) $url = sprintf("%s?%s", $url, http_build_query($data));
    }

    // OPTIONS:
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array_merge([
        'Content-Type: application/json',
        'Authorization: Bearer ' . KIOTVIET_ACCESS_TOKEN
    ], $headers));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

    // EXECUTE:
    $result = curl_exec($curl);
    if (!$result) {
        die("Connection Failure");
    }
    curl_close($curl);
    return json_decode($result, true);
}

    define('KIOTVIET_CLIENT_ID', 'eb14900b-0198-4722-bed1-83a0259f0519');
    define('KIOTVIET_CLIENT_SECRET', '28CF21C47941E2CF63481BC88316EBA58905DF2D');
function getAccessToken() {
    $url = 'https://id.kiotviet.vn/connect/token';
    $data = [
        'scopes' => 'PublicApi.Access',
        'grant_type' => 'client_credentials',
        'client_id' => KIOTVIET_CLIENT_ID,
        'client_secret' => KIOTVIET_CLIENT_SECRET
    ];
    $response = sendRequest($url, 'POST', $data);
    return $response['access_token'];
}
function sendProductToKiotViet($product) {
    $url = 'https://public.kiotapi.com/products';
    $data = [
        'code' => $product['product_pid'],
        'name' => $product['product_name'],
        'description' => $product['product_content'],
        'categoryId' => $product['product_cat'],
        'images' => [$product['product_thumb']],
        'available' => $product['product_quantity']
    ];

    // Kiểm tra xem sản phẩm đã tồn tại trên KiotViet chưa
    $existingProduct = sendRequest($url . '/' . $product['product_pid']);

    if ($existingProduct && isset($existingProduct['id'])) {
        // Nếu sản phẩm tồn tại, cập nhật số lượng
        $data = [
            'id' => $existingProduct['id'],
            'available' => $product['product_quantity']
        ];
        return sendRequest($url . '/' . $existingProduct['id'], 'PUT', $data);
    } else {
        // Nếu sản phẩm chưa tồn tại, thêm mới
        return sendRequest($url, 'POST', $data);
    }
}
function saveProductToDatabase($product) {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Kiểm tra xem sản phẩm đã tồn tại chưa
    $stmt = $conn->prepare("SELECT product_id FROM products WHERE product_pid = ?");
    $stmt->bind_param("s", $product['code']);
    $stmt->execute();
    $stmt->store_result();
    $productExists = $stmt->num_rows > 0;
    $stmt->close();

    if ($productExists) {
        // Nếu sản phẩm tồn tại, cập nhật số lượng
        $stmt = $conn->prepare("UPDATE products SET product_quantity = ? WHERE product_pid = ?");
        $stmt->bind_param("is", $product['available'], $product['code']);
    } else {
        // Nếu sản phẩm chưa tồn tại, thêm mới
        $stmt = $conn->prepare("INSERT INTO products (product_id, product_name, product_pid, product_content, product_cat, product_thumb, product_subcat, product_quantity) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssssi", $product['id'], $product['name'], $product['code'], $product['description'], $product['categoryId'], $product['images'][0], $product['subcategory'], $product['available']);
    }

    $stmt->execute();
    $stmt->close();
    $conn->close();
}
function syncProducts() {
    $token = getAccessToken();
    define('KIOTVIET_ACCESS_TOKEN', $token);

    // $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // if ($conn->connect_error) {
        // die("Connection failed: " . $conn->connect_error);
    // }

    // $result = $conn->query("SELECT * FROM products");

    // if ($result->num_rows > 0) {
        // while ($row = $result->fetch_assoc()) {
            // sendProductToKiotViet($row);
        // }
    // }

    // $conn->close();
}

function fetchProductsFromKiotViet() {
    $url = 'https://public.kiotapi.com/products';
    $response = sendRequest($url);
    if (!empty($response['data'])) {
        foreach ($response['data'] as $product) {
            saveProductToDatabase($product);
        }
    }
}
syncProducts();
// fetchProductsFromKiotViet();

	?>