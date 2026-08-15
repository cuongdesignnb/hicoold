<?php
// Kiểm tra xem có dữ liệu sản phẩm hoặc tin tức không
if (!isset($noidung_sanpham) && !isset($noidung_tintuc)) return;

$items = [];

// Trang chủ luôn là bước 1
$items[] = [
    "@type" => "ListItem",
    "position" => 1,
    "name" => "Trang chủ",
    "item" => "https://" . $_SERVER['HTTP_HOST']
];

// Nếu là sản phẩm
if (isset($noidung_sanpham)) {
    $items[] = [
        "@type" => "ListItem",
        "position" => 2,
        "name" => $noidung_sanpham['cat_name'],
        "item" => "https://" . $_SERVER['HTTP_HOST'] . "/" . ltrim($noidung_sanpham['cat_url'], '/')
    ];
    $items[] = [
        "@type" => "ListItem",
        "position" => 3,
        "name" => $noidung_sanpham['product_name'],
        "item" => "https://" . $_SERVER['HTTP_HOST'] . "/" . ltrim($noidung_sanpham['product_url'], '/')
    ];
}

// Nếu là tin tức
if (isset($noidung_tintuc)) {
    $items[] = [
        "@type" => "ListItem",
        "position" => 2,
        "name" => $noidung_tintuc['cat_name'],
        "item" => "https://" . $_SERVER['HTTP_HOST'] . "/" . ltrim($noidung_tintuc['cat_url'], '/')
    ];
    $items[] = [
        "@type" => "ListItem",
        "position" => 3,
        "name" => $noidung_tintuc['tintuc_title'],
        "item" => "https://" . $_SERVER['HTTP_HOST'] . "/" . ltrim($noidung_tintuc['tintuc_url'], '/')
    ];
}

// In ra JSON-LD
echo '<script type="application/ld+json">' . json_encode([
    "@context" => "https://schema.org",
    "@type" => "BreadcrumbList",
    "itemListElement" => $items
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
?>
