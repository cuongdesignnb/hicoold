<?php
require_once(__DIR__ . '/config.php');
require_once(__DIR__ . '/core-writer.php');

$title = trim($_POST['title'] ?? '');
if (!$title) {
    echo json_encode(['error' => 'Thiếu tiêu đề']);
    exit;
}

// ✅ Lấy anchor text từ bảng products
$db->orderBy("product_id", "desc");
$products = $db->get("products", 10, ["product_name", "product_url"]);

// ✅ Lấy anchor text từ bảng news (khác bài hiện tại)
$db->orderBy("tintuc_id", "desc");
$news = $db->get("news", 10, ["tintuc_name_vn", "tintuc_url"]);

$anchorList = "";

// Ghép products
foreach ($products as $sp) {
    if (!empty($sp['product_name']) && !empty($sp['product_url'])) {
        $anchorList .= "- " . $sp['product_name'] . " (/" . $sp['product_url'] . ")\n";
    }
}
// Ghép thêm news
foreach ($news as $n) {
    if (!empty($n['tintuc_name_vn']) && !empty($n['tintuc_url'])) {
        $anchorList .= "- " . $n['tintuc_name_vn'] . " (/" . $n['tintuc_url'] . ")\n";
    }
}

// Prompt GPT sinh nội dung bài viết tin tức
$prompt = <<<EOT
Bạn là chuyên gia viết bài SEO. Viết bài tin tức với tiêu đề: "$title".

Trả về JSON như sau:

{
  "meta_title": "...",
  "meta_description": "...",
  "meta_keywords": "...",
  "description": "...",
  "content": "<h2>...</h2><p>...</p>..."
}

Yêu cầu:
1. "meta_title": tối đa 70 ký tự, hấp dẫn.
2. "meta_description": 150–160 ký tự, mô tả ý chính bài viết.
3. "meta_keywords": các từ khoá chính/phụ, cách nhau bởi dấu phẩy.
4. "description": Mô tả ngắn ≤300 ký tự, KHÔNG chứa thẻ HTML, KHÔNG dùng <p>, chỉ là plain text.
5. "content": dài tối thiểu 1000 ký tự, chia thành ít nhất 4 phần với thẻ <h2>/<h3>/<p>. Văn phong tự nhiên, dễ đọc.

6. Trong nội dung, nếu phù hợp, chèn tối đa 2–3 anchor từ danh sách sau (dạng <a href="/slug">Tiêu đề</a>, phải lồng ghép tự nhiên, không liệt kê):

$anchorList

7. Kết thúc bài viết bằng đoạn:
<strong>HICO.VN</strong> - Trung tâm mua sắm online uy tín tại Hà Nội<br>
Địa chỉ: 47 Ngõ 159 P. Pháo Đài Láng, Láng Thượng, Đống Đa, Hà Nội<br>
Hotline: <a href="tel:0903461933">0903 461 933</a><br>
<iframe src="https://www.google.com/maps/embed?pb=..." width="100%" height="300" style="border:0;" allowfullscreen loading="lazy"></iframe>

Chỉ trả đúng JSON, không viết văn bản ngoài.
EOT;

// Gọi GPT
$response = runWriter($prompt);
$data = json_decode($response, true);

// Nếu GPT trả lỗi hoặc sai định dạng
if (!$data || !isset($data['meta_title']) || !isset($data['content'])) {
    echo json_encode([
        'error' => 'AI trả sai định dạng hoặc không đầy đủ.',
        'raw' => $response
    ]);
    exit;
}

// Trả kết quả về client
echo json_encode([
    'meta_title' => $data['meta_title'],
    'meta_description' => $data['meta_description'],
    'meta_keywords' => $data['meta_keywords'],
    'description' => $data['description'],
    'content' => $data['content']
]);
