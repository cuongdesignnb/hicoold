<?php
// schema-product.php (bản rút gọn, đã bỏ breadcrumb)

// Dữ liệu chuẩn bị như cũ
$url_full = $noidung_sanpham['product_url'];
$full_thumb = $noidung_sanpham['product_thumb'];
$availability = ($noidung_sanpham['product_status'] == '1') ? "https://schema.org/InStock" : "https://schema.org/OutOfStock";

// Giá mặc định
$prices = array_map(function ($v) use ($is_user_si) {
    return $is_user_si && $v['price_si'] > 0 ? floatval($v['price_si']) : floatval($v['price']);
}, $variations);
$price_default = !empty($prices) ? min($prices) : (floatval($noidung_sanpham['product_discount']) ?: floatval($noidung_sanpham['product_giaban']));

// Biến thể
$hasVariants = [];
foreach ($variations as $variation) {
    $label = [];
    if (!empty($variation['color'])) $label[] = $variation['color'];
    if (!empty($variation['size']))  $label[] = $variation['size'];
    $variant_name = $noidung_sanpham['product_name'] . ' - ' . implode(' - ', $label);
    $variant_price = $is_user_si && $variation['price_si'] > 0 ? floatval($variation['price_si']) : floatval($variation['price']);

    $hasVariants[] = [
        "@type" => "Product",
        "name" => $variant_name,
        "sku" => $variation['unique_id'],
        "image" => [$full_thumb],
        "description" => "Gói eSIM {$variation['color']} - dung lượng {$variation['size']}.",
        "productGroupID" => $noidung_sanpham['product_code'] ?? $noidung_sanpham['product_id'],
        "offers" => [
            "@type" => "Offer",
            "priceCurrency" => "VND",
            "price" => $variant_price,
            "availability" => ($variation['quantity'] > 0) ? "https://schema.org/InStock" : "https://schema.org/OutOfStock",
            "hasMerchantReturnPolicy" => [
                "@type" => "MerchantReturnPolicy",
                "applicableCountry" => "VN",
                "returnPolicyCategory" => "https://schema.org/MerchantReturnFiniteReturnWindow",
                "returnMethod" => "https://schema.org/ReturnByMail",
                "returnFees" => "https://schema.org/FreeReturn",
                "merchantReturnDays" => 7
            ],
            "shippingDetails" => [
                "@type" => "OfferShippingDetails",
                "shippingDestination" => ["@type" => "DefinedRegion", "addressCountry" => "VN"],
                "shippingRate" => ["@type" => "MonetaryAmount", "value" => 0, "currency" => "VND"],
                "deliveryTime" => [
                    "@type" => "ShippingDeliveryTime",
                    "handlingTime" => ["@type" => "QuantitativeValue", "minValue" => 0, "maxValue" => 0, "unitCode" => "DAY"],
                    "transitTime" => ["@type" => "QuantitativeValue", "minValue" => 0, "maxValue" => 0, "unitCode" => "DAY"]
                ]
            ]
        ]
    ];
}

// Review
$schema_reviews = [];
if (isset($comments[0]) && is_array($comments[0])) {
    foreach ($comments[0] as $review) {
        if (!empty($review['content']) && $review['rate'] > 0) {
            $schema_reviews[] = [
                "@type" => "Review",
                "author" => ["@type" => "Person", "name" => $review['user_name']],
                "datePublished" => date('Y-m-d', $review['time']),
                "reviewBody" => strip_tags($review['content']),
                "reviewRating" => ["@type" => "Rating", "ratingValue" => (int)$review['rate'], "bestRating" => "5"]
            ];
        }
    }
}

// Schema chính (không có breadcrumb)
$schema = [
    "@context" => "https://schema.org",
    "@type" => "Product",
    "@id" => $url_full . "#esim",
    "name" => $noidung_sanpham['product_name'],
    "image" => [$full_thumb],
    "description" => strip_tags($noidung_sanpham['product_desc'] ?: $noidung_sanpham['product_content']),
    "sku" => $noidung_sanpham['product_code'] ?? "",
    "productGroupID" => $noidung_sanpham['product_code'] ?? $noidung_sanpham['product_id'],
    "category" => $noidung_sanpham['cat_name'],
    "brand" => ["@type" => "Brand", "name" => $noidung_sanpham['cat_name'] ?? "eSIM"],
    "offers" => [
        "@type" => "Offer",
        "url" => $url_full,
        "priceCurrency" => "VND",
        "price" => $price_default,
        "priceValidUntil" => "2025-12-31",
        "itemCondition" => "https://schema.org/NewCondition",
        "availability" => $availability,
        "hasMerchantReturnPolicy" => [
            "@type" => "MerchantReturnPolicy",
            "applicableCountry" => "VN",
            "returnPolicyCategory" => "https://schema.org/MerchantReturnFiniteReturnWindow",
            "returnMethod" => "https://schema.org/ReturnByMail",
            "returnFees" => "https://schema.org/FreeReturn",
            "merchantReturnDays" => 7
        ],
        "shippingDetails" => [
            "@type" => "OfferShippingDetails",
            "shippingDestination" => ["@type" => "DefinedRegion", "addressCountry" => "VN"],
            "shippingRate" => ["@type" => "MonetaryAmount", "value" => 0, "currency" => "VND"],
            "deliveryTime" => [
                "@type" => "ShippingDeliveryTime",
                "handlingTime" => ["@type" => "QuantitativeValue", "minValue" => 0, "maxValue" => 0, "unitCode" => "DAY"],
                "transitTime" => ["@type" => "QuantitativeValue", "minValue" => 0, "maxValue" => 0, "unitCode" => "DAY"]
            ]
        ]
    ],
    "hasVariant" => $hasVariants,
    "aggregateRating" => ["@type" => "AggregateRating", "ratingValue" => round($average, 1), "reviewCount" => (int)$tot_stars],
    "review" => $schema_reviews
];
?>
<script type="application/ld+json">
<?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
