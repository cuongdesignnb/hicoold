<?php
require_once(__DIR__ . '/config.php');
require_once(__DIR__ . '/core-writer.php');

$title = trim($_POST['title'] ?? '');
if (!$title) {
    echo json_encode(['error' => 'Thiếu tiêu đề']);
    exit;
}

$outline = trim($_POST['outline'] ?? '');

// ➤ Bóc quốc gia từ tiêu đề: ví dụ "eSIM Australia" → "Australia"
$country = '';
preg_match('/esim\s+(.*?)\b/i', $title, $match);
if (isset($match[1])) {
    $country = ucfirst(trim($match[1]));
}

// ➤ Lấy danh sách các sản phẩm khác làm anchor text
$db->where("product_name", $title, "!=");
$db->orderBy("product_id", "desc");
$others = $db->get("products", 10, ["product_name", "product_url"]);

$anchorList = "";
foreach ($others as $sp) {
    $anchorList .= "- " . $sp['product_name'] . " (/" . $sp['product_url'] . ")\n";
}

// ➤ Prompt chi tiết yêu cầu GPT trả về JSON
$prompt = <<<EOT
Bạn là chuyên gia SEO và nội dung. Hãy viết bài quảng bá sản phẩm "$title".

Trả về JSON như sau:

{
  "meta_title": "...",
  "meta_description": "...",
  "meta_keywords": "...",
  "description": "<p>...</p>",
  "content": "<h2>...</h2><p>...</p>..."
}

Yêu cầu chi tiết:

1. "meta_title": tối đa 70 ký tự, hấp dẫn, chứa từ khoá chính.

2. "meta_description": 150–160 ký tự, mô tả lợi ích của eSIM tại quốc gia đó.

3. "meta_keywords": các từ khoá chính và phụ, cách nhau bởi dấu phẩy.

4. "description": đoạn HTML ngắn (≤300 ký tự), có từ khoá chính bôi đậm bằng <strong>, không trùng content.

5. "content": 
- Phải dài **1000–1200 ký tự trở lên**.
- Có **tối thiểu 4 phần** với các thẻ `<h2>`, `<h3>`, `<p>` rõ ràng.
- Nội dung phải **tập trung hoàn toàn vào eSIM tại {$country}**.

  Bao gồm:
  - Các **thành phố lớn hoặc điểm đến phổ biến** của khách du lịch (ví dụ: nếu là Australia thì có Sydney, Melbourne, Brisbane).
  - Các **nhà mạng lớn hỗ trợ eSIM** ở quốc gia đó.
  - Các **lợi ích thực tế** khi sử dụng eSIM khi đi lại trong quốc gia đó (tiết kiệm, không cần tháo SIM, đổi mạng linh hoạt…)
  - So sánh eSIM và SIM vật lý trong bối cảnh quốc gia đó.

6. Chèn tối đa 2–3 anchor từ danh sách sau nếu phù hợp (gắn link nội bộ):

$anchorList

Anchor viết theo dạng: <a href="/slug">Tiêu đề</a>

7. Kết thúc bài viết bằng:

<strong>HICO.VN</strong> - Trung tâm mua sắm online uy tín tại Hà Nội<br>
Địa chỉ: 47 Ngõ 159 P. Pháo Đài Láng, Láng Thượng, Đống Đa, Hà Nội<br>
Hotline: <a href="tel:0903461933">0903 461 933</a><br>
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3540.1079487452234!2d105.80473819999999!3d21.0171697!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ac6c0ed418fb%3A0x53d5c2d7a68fb4a2!2sHICO.VN%20-%20Trung%20t%C3%A2m%20mua%20s%E1%BA%AFm%20online%20uy%20t%C3%ADn!5e1!3m2!1svi!2s!4v1749427104520!5m2!1svi!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

EOT;

// ➤ Nếu có outline người dùng nhập tay → bổ sung thêm chỉ dẫn vào prompt
if (!empty($outline)) {
    $prompt .= "\n\nViết phần 'content' theo đúng sườn sau (giữ tiêu đề, mở rộng nội dung từng phần):\n$outline";
}

// ➤ Gửi prompt tới GPT
$response = runWriter($prompt);
$data = json_decode($response, true);

// ➤ Nếu GPT trả sai định dạng
if (!$data || !isset($data['meta_title']) || !isset($data['content'])) {
    echo json_encode([
        'error' => 'AI trả sai định dạng hoặc quá ngắn.',
        'raw' => $response
    ]);
    exit;
}

// ➤ Trả kết quả
echo json_encode([
    'meta_title' => $data['meta_title'],
    'meta_description' => $data['meta_description'],
    'meta_keywords' => $data['meta_keywords'],
    'description' => $data['description'],
    'content' => $data['content']
]);
