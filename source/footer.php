<?php
$schemaPath = __DIR__ . '/../module/schema-breadcrumb.php';
if (file_exists($schemaPath)) {
    include $schemaPath;
}
?>
<?php
$domain = "https://" . $_SERVER['SERVER_NAME'];
$logo = !empty($cauhinh['cauhinh_logomax']) ? $domain . '/' . ltrim($cauhinh['cauhinh_logomax'], '/') : null;
$image = !empty($cauhinh['cauhinh_thumb']) ? $domain . '/' . ltrim($cauhinh['cauhinh_thumb'], '/') : null;
$hotline = trim($cauhinh['cauhinh_hotline']);
$description = trim(strip_tags($cauhinh['cauhinh_sitedesc'] ?? ''));
$address_full = $cauhinh['cauhinh_diachi'] ?? '';

// Thủ công: nếu địa chỉ là Hà Nội, gán locality & postalCode
$locality = "Hà Nội";
$postalCode = "11510"; // Đống Đa, Hà Nội
?>
<script type="application/ld+json">
<?= json_encode([
  "@context" => "https://schema.org",
  "@graph" => [

    // Schema: Organization
    [
      "@type" => "Organization",
      "name" => trim($cauhinh['cauhinh_sitetitle']) ?: 'Hico eSIM',
      "url" => $domain . '/',
      "logo" => $logo,
      "sameAs" => array_values(array_filter([
        $cauhinh['cauhinh_facebookpage'] ?? '',
        $cauhinh['cauhinh_youtube'] ?? '',
        $cauhinh['cauhinh_tiktok'] ?? '',
        $cauhinh['cauhinh_zalo'] ?? '',
        $cauhinh['cauhinh_instagram'] ?? ''
      ]))
    ],

    // Schema: LocalBusiness
    [
      "@type" => "LocalBusiness",
      "name" => trim($cauhinh['cauhinh_sitetitle']) ?: 'Hico eSIM',
      "url" => $domain . '/',
      "logo" => $logo,
      "image" => $image,
      "description" => $description,
      "priceRange" => "₫₫",
      "telephone" => $hotline ?: "+84-000-000-000",
      "address" => [
        "@type" => "PostalAddress",
        "streetAddress" => $address_full,
        "addressLocality" => $locality,
        "postalCode" => $postalCode,
        "addressCountry" => [
          "@type" => "Country",
          "name" => "VN"
        ]
      ],
      "sameAs" => array_values(array_filter([
        $cauhinh['cauhinh_facebookpage'] ?? '',
        $cauhinh['cauhinh_youtube'] ?? '',
        $cauhinh['cauhinh_tiktok'] ?? '',
        $cauhinh['cauhinh_zalo'] ?? '',
        $cauhinh['cauhinh_instagram'] ?? ''
      ]))
    ]
  ]
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>

</main> <!-- footer section starts -->
<footer class="footer-section section-t-space">      
    <div class="container">
        <div class="main-footer">
            <div class="row g-3">
                <div class="col-xl-4 col-lg-12">
                    <div class="footer-logo-part">
                        <img class="img-fluid logo" src="assets/images/logo/logo.svg" alt="logo">
                        <p><?php echo $cauhinh['cauhinh_sitedesc'];?></p>
                        <div class="social-media-part">
                            <ul class="social-icon">
                                <li>
                                    <a href="<?php echo $cauhinh['cauhinh_facebook'];?>">
                                        <i class="ri-facebook-fill icon"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo $cauhinh['cauhinh_tiktok'];?>">
                                        <i class="ri-tiktok-fill icon"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo $cauhinh['cauhinh_instagram'];?>">
                                        <i class="ri-road-map-fill icon"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo $cauhinh['cauhinh_youtube'];?>">
                                        <i class="ri-youtube-fill icon"></i>
                                    </a>
                                </li>
                            </ul>
                            <a target="_blank" href="http://online.gov.vn/Home/WebDetails/127822"><img src="https://media3-og.scdn.vn/og/2025/05_06/UXRYeEbxksbOkAbzFyVM.png" alt="<?php echo $cauhinh['cauhinh_sitetitle'];?>" loading="lazy" width="129" height="48"></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="row g-3">
                        
                        <?php 
                            $menuf1= $db->orderby('cat_stt','asc')->where('cat_parent',9)->get('menus');
                            if($db->count > 0){
                                $i=1;
                                foreach($menuf1 as $menu1){
                                    $menuf2= $db->orderby('cat_stt','asc')->where('cat_parent',$menu1['cat_id'])->get('menus');
                                    if($db->count > 0){
                                        echo' <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12"><h5 class="footer-title">'.$menu1['cat_name'].'</h5><ul class="content">';
                                        foreach($menuf2 as $menu2){
                                            echo'<li ><a href="'.$menu2['cat_url'].'"><h6>'.$menu2['cat_name'].'</h6></a></li>';
                                        }
                                        echo '</ul></div>';
                                    }
                                }
                            }
                        ?>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="bottom-footer-part">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <h6>@ Copyright 2024 HICO. All rights Reserved.</h6>
                <img class="img-fluid cards" src="assets/images/icons/footer-card.png" alt="card">
            </div>
        </div>
    </div>
</footer>
<!-- footer section end -->

<!-- mobile fix menu start -->
<div class="mobile-menu d-md-none d-block mobile-cart">
    <ul>
        <li class="active">
            <a class='menu-box' href='/'>
                <i class="ri-home-4-line"></i>
                <span>Trang Chủ</span>
            </a>
        </li>
        <li class="mobile-category">
            <a href="javascript:;" class="menu-box" data-bs-toggle="collapse" data-bs-target="#offcanvasNavbar" aria-expanded="true">
                <i class="ri-apps-line"></i>
                <span>Danh Mục</span>
            </a>
        </li>
        <li>
            <a href="account/" class="menu-box">
                <i class="ri-heart-3-line"></i>
                <span>Tài Khoản</span>
            </a>
        </li>
        <li>
            <a href="gio-hang/" class="menu-box giohangs"><span class="btn-cart-indicator"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
                <i class="ri-shopping-cart-2-line"></i>
                <span>Giỏ Hàng</span>
            </a>
        </li>
    </ul>
</div>
<!-- mobile fix menu end -->
<style>
    .zalo-chat-widget{bottom: 122px!important;}
    .giohangs .btn-cart-indicator{
    position: absolute;
    right: 24px;
    color: #fff;
    top: 10px;
    font-weight: 500;
    font-size: 10px;
    width: 15px;
    height: 15px;
    background-color: rgba(var(--theme-color), 1);
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
    border-radius: 100%;
    }
</style>
<!-- location offcanvas start -->
<div class="modal fade location-modal" id="location" data-bs-backdrop="static" data-bs-keyboard="false"
tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">
                    <h5 class="fw-semibold">Select a Location</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body">
                <div class="search-section">
                    <form class="form_search" role="form">
                        <input type="search" placeholder="Search Location" class="nav-search nav-search-field">
                    </form>
                </div>
                <a href="#!" class="current-location">
                    <div class="current-address">
                        <i class="ri-focus-3-line focus"></i>
                        <div>
                            <h5>Use current-location</h5>
                            <h6>Wellington St., Ottawa, Ontario, Canada</h6>
                        </div>
                    </div>
                    <i class="ri-arrow-right-s-line arrow"></i>
                </a>
                <h5 class="mt-sm-3 mt-2 fw-medium recent-title dark-text">
                    Recent Location
                </h5>
                <a href="#!" class="recent-location">
                    <div class="recant-address">
                        <i class="ri-map-pin-line theme-color"></i>
                        <div>
                            <h5>Bayshore</h5>
                            <h6>kingston St., Ottawa, Ontario, Canada</h6>
                        </div>
                    </div>
                </a>
            </div>
            <div class="modal-footer">
                <a href="#" class="btn gray-btn" data-bs-dismiss="modal">Close</a>
                <a href="#" class="btn theme-btn mt-0" data-bs-dismiss="modal">Save</a>
            </div>
        </div>
    </div>
</div>
<!-- location offcanvas end -->



<!-- tap to top start 
    <button class="scroll scroll-to-top">
    <i class="ri-arrow-up-s-line arrow"></i>
</button>-->
<!-- tap to top end -->

<!-- responsive space -->
<div class="responsive-space"></div>
<!-- responsive space -->

<!-- bootstrap js -->
<script src="assets/js/bootstrap.bundle.min.js"></script>

<!-- footer accordion js -->
<script src="assets/js/footer-accordion.js"></script>

<!-- loader js -->
<script src="assets/js/loader.js"></script>

<!-- swiper js -->
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/custom-swiper.js"></script>

<!-- menu offcanvas js 
<script src="assets/js/menu-offcanvas.html"></script>
-->
<script>
    //
    $("#amount_rut").change(function(){
        var amount = $(this).val();
        if(amount < 10000){
            $('#result').html('Số tiền tối thiểu mỗi lần rút là 10.000đ.');
            }else{
            $.ajax({
                url: 'ajax/',
                type: 'POST',
                data: { amount: amount ,action:'check_amount'},
                success: function(response) {
                    if (response == 1) {
                        $('#result').html('Số dư đủ để rút tiền.');
                        $('#submitBtn').prop('disabled', false);
                        } else {
                        $('#result').html('Số dư không đủ.');
                        $('#submitBtn').prop('disabled', true);
                    }
                }
            }); 
        }
    });
    
    $("#diem_rut").change(function(){
        var amount = $(this).val();
        if(amount < 9){
            $('#result').html('Số tiền tối thiểu mỗi lần đổi là 10.');
            }else{
            $.ajax({
                url: 'ajax/',
                type: 'POST',
                data: { amount: amount ,action:'check_diem'},
                success: function(response) {
                    if (response == 1) {
                        $('#result').html('Số dư đủ để đổi tiền.');
                        $('#submitBtn').prop('disabled', false);
                        } else {
                        $('#result').html('Số dư không đủ.');
                        $('#submitBtn').prop('disabled', true);
                    }
                }
            });
        }
    });
    
    $('#withdrawForm').submit(function(e) {
        // Code xử lý khi form được submit (nếu cần)
    });
    
    function openVideo(event) {
        $('.videoWrapper').html('<?php echo @stripslashes($cauhinh['cauhinh_video']);?>');
        var card = $(this).closest(".card");
        var modal = $(".trailerdivbox");
        modal.addClass("isOpen").show();
    }
    
    function closeVideo(event) {
        var modal = $(".trailerdivbox.isOpen");
        modal.removeClass("isOpen").hide();
    }
    
    
    // jQuery(document).on("click", ".video-button-wrapper", openVideo);
    // jQuery(document).on("click", ".close", closeVideo);
    
    $(document).on("click",".video-button-wrapper",function() {
        openVideo();
    });
    $(document).on("click",".closex",function() {
        closeVideo();
    });
    
    $(document).ready(function() {
        $('#buy-to-cart,#add-to-carts').click(function() {
            var cart = $('#giohangtop');
            var imgtofly = $(this).data('img'); // Lấy URL hình ảnh từ thuộc tính data-img
            if (imgtofly) {
                var imgclone = $('<img src="' + imgtofly + '"/>') // Tạo phần tử img với src từ data-img
                .offset({ top: $(this).offset().top, left: $(this).offset().left })
                .css({ 'position': 'absolute', 'height': '100px', 'width': '100px', 'z-index': '1000'})
                .appendTo($('body'))
                .animate({
                    'top': cart.offset().top + 10,
                    'left': cart.offset().left + 30,
                    'width': 55,
                    'height': 55
                }, 1500, 'easeInElastic');
                imgclone.animate({'width': 0, 'height': 0}, function(){ $(this).detach() });
            }
            return false;
        });
        $.ajax({
            url: 'ajax/cart.php',
            method: 'POST',
            data: {
            action: 'check'},
            success: function(response) {
                $('.btn-cart-indicator').text(response.message);
                $('.tamtinhcart').html(response.tamtinh);
                $('.cart-list').html(response.html);
            }
        });
    });
    $(document).ready(function(){
        $("#main-menu").click(function(){
            $(".mobile-sidebar").toggle();
            $(".icon-menu").toggleClass("icon-close");
        });
        $(".bn-search").click(function(){
            $("#home").toggleClass("bnvtsearch");
        });
        
        
    });
    window.addEventListener('scroll', function() {
  if (window.scrollY > 20) {
    document.body.classList.add('scrolled-f');
  } else {
    document.body.classList.remove('scrolled-f');
  }
});
    
</script>
<!-- script js -->
<script src="assets/js/script.js"></script>



<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"
/>


<div id="mobile-contact-bar">
    <div id="icon-fixed-right">
        <a target="_blank" title="Chỉ đường" style="padding: 8px;border-radius: 50%;padding-left: 0;" href="<?php echo $cauhinh['cauhinh_instagram'];?>"><img class="lazy-load" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFAAAABQCAYAAACOEfKtAAAAIGNIUk0AAHomAACAhAAA+gAAAIDoAAB1MAAA6mAAADqYAAAXcJy6UTwAAAAGYktHRAD/AP8A/6C9p5MAAAAHdElNRQfpBgMODRdciWwkAAAd7UlEQVR42sWdeZRcR3Xwf1XvvV5m6Z4ZzYy20TKS7NG+r5ZlY8fE2CYYMMEESIAPCBACBMLiD8L6YQLYYTkmgQTMls8OdjBgNscOGGNkY8uWtdjaNVo8o9Hsa08vb6nKH+91T09Pd0+PJMg9552j6X5d79bv3aq6detWSWitKRQhBH8sKfb8mUgxXWda5sXUVwQPy5aQe/IfAuI0FRNABKgCokAYMIPvPCANpIBk8O9KKFlALLhCQTnjwEhQzkWDzAcoAXWpIZaBVgcsBlYE1xJgPtAA1BQBmAESwADQBbQDR4LrDDAc3FsFbACuAbYArcGzsgATwHngeeC3wBPB3xcEUuRV8JJCLAGuBdgGXAtsDaDVBc+9EFEBuFPAU8BJ4HpgJ77VTScucAy4D/g+cHZaYAU8REFFLxpiEXDVAbRbgOvwLcLKvyHpZhiwE/SmR+hPjzLkjJNwUtjKAw0hw6DajFAfqqEpEqMpHKchXE2NGSmth+vgdXeiOtrxurtQqQTCCCEbGjEWtGK0tCJrJjE+BHw+gOkUFJdlMoWHKFLpC4JYBFwcuAF4M75F1GS/GHVSnBg9z96hdg6NdPLieB8nxs5zLjVAynVwtIvSCrJlCoEUEksYVJkhZoVjzIvUszzWwuaGJWxoWMrlsbnUWlHU6BDO7x7GfvhHeAf3oAd60Zk0KI0QoA0TEatDLm3DuvpGwte/BrP18qxqaeDrwGeY6BIige4p/P5zKsCLhVjw20gA7j3AlVlrS3k2B4bO8l9d+/h190EOj3Yw7mYIGxaWNEh5Nkk3na9SqVc1oaJWICT1oVrWxhfwkeE4O3/2EO4zv4OMM1GLYkUo0BLkwlZCf/HXRG99BzJWn73j34G/A0aB2qAOKWCsJMALgVjE6jYAHwZuxh9JGbQTPNK1n3vP7mZ33xGG7FHQmpARJm5VATDmprCVi5qB+yEQSCHw0ERsh7c/dYL37D5B47iLNiouxq+dITCufTlVt92Btbgt+83dwKfxrTKBP4ipsgBnArHgvmrgrcAHgQUAI06Sn3Q8wzdPPsIzgyexlR0UJwhJk7D0Lc/VHmNOqiKfZCpFQY2r+PCjh3jH708SchXqQh0HBXLTdqo/9y2sZavAH7E/A3wF3/KKGlHRx1UCMU+WAp8FXgOYnlY82v0Cdx75Kb/peR5HZ4Kf+4+qNiPIQIGkm0FpdWHwAKk173viBLc9dgzLcdEXXFIgHhjXvIyaL3wXo3E2+O7NK4E9heByOhQrp+DGoMfIozAhVwH3A68DzK7kEB/Z9/957e47eeT8XhztAkYevDAhaSAA2/Ob7AVXWQquOdXL3z5xnJDjoA0JF+m3iuooat/vSX3zi2jPBZgLvA/fhyzqmpX0v8pAzMqfA/cAGwF+23uY1+6+k3868hOGnQSIyUVb0sAQBq5WKK2x1UVYjIC6pM17d5+gMWH7HZNSIItDFHlXSTFMsELguTi/uA/7qUez39yE74YVlbIObBGIHr5JvQX4BtDiasXdJx/l9bu/zBN9h4MKTFY1aoSoMiJY0kAgcLW6uOYmBNed6GbH2X68bA20ngJRAB6CESXo9WBACTK6AKMGEY4gqqoRpgnSgMFe0vd9E21nwHfHXlNKFZNppMiA8VfAl4F4yrO548iDfPHwTxh3UlOsTgCWNIkYFknXRnsaR7kX21MRtj1e+cI5wo7CzX9kPkSlGHSh3RYMKo2rBRJBtYSFFrRYGgMgFIJwBDJpVDoFrgNK4z31G5zjLxBavQn8aWEz0Fuoy7RTqAJ4fw7cCcSTboZPHryPz77wn4y7qalNR2ssaWIKI/cibDeD1mq6R073Rlk0NM7Gc4PFR1ytEUoxoA32pQVdriajQGlwtWbY0xxKw0lboMNRRCjs624Y4Nj+SxDA4ADOnseypS4B2oqpU9YCC+BdBXwJaEh5Np86eB9fOf5zHOUypXfRisZIHVc3r2J9fSuzI3WkPZuTiW6e7DvKgaEzOMqeYrGVAYSVvaM0jmdKuiy20hxPK5JIJF7hz1HA6QzMikJz2EB7LjpVEJxR+DMZ5SGkUQ2sBH6ntZ7UtU3bhANZit9sW1ytuOPwgzl4AjHRJLXGMixuWXAFf9d2IxsbWrHk5EcMZhL8uHMPdxx+kGNjnTMHCLQOJrA8XRSgAIaVYNgDtBd8ktVQ+/8UAgc4N56m0dTgeRPTxnyGnWfQyQSiJg6wqJguJQHmWV81vp+3EeC7px7ji4d/nLO8iYmVoC5czd8vv5n3L/8zqswQJ8e6+V3fUc4m+ogYFuvqF7OzqY23Lr2WsDR529P/QkY5zEg0NI5nkJqSFjiuRJ7d+RoKKZHhMEJKvHQG7bkkFXjpNEaxcgTo0WHfMn2AsyoGWNB034rf9/HbnsN84sC9QZ830fykEMStav7msuu5bdWrUFrzzyce5ktHfsrpRA9a+9WJmBGunb2GNyzexb8cf4hMbnYyE4Aa0ys/DBWWKKTEqo2hXBdpWYRq4yT7exHaLe86ui74/mBJVtM14Q340zOjKzXERw/cw/lUP4jJk82wtFhf18pfX/anGELy/dOP8omD9zCYHvNBB7DTns0vu57lV90HsJUzc3gAQmCb5fvOWqkxEfhV1xjhCMIwwXVRmQyyNoYZraY2M1J+FLUsMHORN7sigHnWF8EPDCzwtOJLh3/Gk31HpsAD3wJfvXAbC6saOTraxbfbf03ac0sMEgK72MBTMUDorQ2XbL4aiEtNkyHockEEfZ5ZVYURCqGVAtMiKjTzjck9ZGFBoq4BEa3OftJXEcA8uQE/qsKj3c9z96lflbhNIzFYV7cYgMd7XuDkWDcZzwlUyzq1JVWdoV8oOD6rlowlsdziLpEpoC2sSWsY8gRuOo3lehiRKCAwMylavSR1Zhl3XoNctAxRVZ1V8dS0APOsL44fz4uOOEnuPPxThu3RotaHhiozRFOkFoBnBtvpTg+Rmzxpxeq6xXyg7WZMI/AJNWgBEkF7opsvHP4RSS9TEbyQcFi+LImol4hehRZFVaJWajZGBS/agl7XwxnowYxGiQlNi5emQU4zeJlgbdiB8FtRAjg6LcA8uQE/GMqDHc/wWN+hov2eRmN7TmBjfnPNKCcIdBpIIVAaWqINvGnp1bkoTL4cHunkruO/IOlNE0zVgtbQGB9tPsYbas7hrdDYPaV/okMhqjS0CZvWELjaRXqjhAQYIrB6KX33pcCFERoStXUk5l3GwqC6+AtgT5UEWOC2vBmwBu0E/3byv7G9zKT+zJImMSuKBgb0GGNump70EMtj82iLteTu9Z1Og6NjXbxv77cxAoBKa9bXt/J/ll7LuJvBVR6lRSCF4uWxLj7VdJQNkWGQYO80sJ8SkNFTIZpmsN4h0CODhDyPsPDrp8nrMpT2IaKmQOyc10ZH5xDN6QyRSDgUMPkZMJ7vTBezwG34axg83LWfPYMnJsGLGiGiRggN/mCgYdxJ8WTfca5uXsUNc9fztWO/pDs1iBZ+z/diso+vHfv5hJJacdua1wFwdryfRMlQvqDZTPGBWSd5Z/1p4oabiwtZqzXmBoH7+8kARTgCkSofnmP7kCjT++qJuTNaIzQkq2IcX7GTgZ4Bzpw+y/IVlxMw2QY8ml9CsWHyFqAm5dn8x5ndON7E6G1JkyozjCUNxt00o04yiKpofvjik5xPDbGxYQnvabsJU5oQRF20BkOaCOkPe8viC3j94isB+HX3QVxV1ENgV3Uv9y14ho/MOkFcOnkvAEREEX0ViGYxsV5mWhCtQlgWOpVEj434gMpJQRRHScHh1VfR39SKsl2OHj6O67rgLyzdUvhz6ZeRez8t+EuPHBw6y+6+IxBYUUiaRI0QKc9m3M1MnkEIyb7h03z12C/xtOYDy2/ic+veQEt1c6Cji6dcLGmyrXE539j6DtbULWRP/0kePPf05ECEFsSkwwcbj3F/yzO8pKqvuP0osJYpordKRFSAGUJEopBJo5Pj/kpcpRJAFEJwZskGjq68ym89QnOus4u+3v7sndcFjHLMCpvwNvx1Wx7q2u8vAAlJ1AgTNixs5eJpRdJziuiguOvYL2gM1/DetpfzoZU3c+P8TTzW8wJnx3sJSYtVdQu5dvZqZkfinBjr5sP7v+875kwMUGujQ3yy+SivqOnGRE3r40R2eaQ7GtCPCXDToBQ6k2SmIpRmoGk++7a8HDtUjdAKEKRSac6cPsvceXMI2GwDcpP4QoDXAtaok+JXPQcATdQIEZImrvbwtAr8u6IqkPTSfPzgDzg80sV7225gXf0iVsVbJt2V8mx+ce45PvPC/ewZOEY25B8WLn8R7+Afmo6xNDRekXOoleDM6Hr2LfkT2o4+xvyzL6DsStyhAs01pKpqeXbrKxiOzUbmLTVoDWfPdLJpywZCoZAVMHqgGMA6/HQLToyd5+hIJ5YRImxYeEphSZNxNV2zEKQ9m++0P8J/nd/LrqaVbGpYypxIDFcrzowP8Pv+ozw9eJwxO+XD09AaTvDRpqO8MdZJRHrTwxOQzNSyv+M6Dne/hIRTRWZrLdV9HcTTPUV9w3LiGQYH1r+UzvkrEEoFARsReBGSgYFBhoaGmT27mYBRHcHCez7AxfiBQ/YOtJNwUkTNEFprNJqEm6p83VZIzicHuf/s49x/9ncIIX0m2Q5d+At9loAba7v4ZNMR3z2Biiyvc3ApT526ke7R1WghMLRHd00z+zbeyM7H78V0KrdCoaF96SaOt10xyQ+YcFU06VSanu6+LMAlAav9AGbeALIiIMvh0XOEDAuBYMxNBRBnKEKQ7dsmFlSDQV8Lmq0UH5jVzjsbXiQu0xVZne2GOdhxJfs7X0rKnYWQGidj5zr0M4vW09R2ipXP/7aiqbbQMDhrLgc3Xo9jRRAFBpKF6ClNT3cvrFtFwGgFsF9rPckCVwAy6WY4PnoOV3sYSN9Rnym8sqLZVd3Hp5uOck11Xx5oj5JPEtA/No8nT7yM0wMbkGYYrbwpywieYXBo9bXM7j5FY1/HtE3ZsSwOrr+ekfgchCru7mitkUIwODiE4zhYliWB5dnvs36gIGi+A3aCc6kBLGmQ9DIXv1id0yTrnpzg/gXP+PB8Df3IsSiy7CzAUyaHzm3lp/vexvGejbieAKWQhsRxnEmxS6E1Y7WNPL/2OhzLKquO0HC2dT1nF62fYnnFICbGxkmnc13D0qyyWQuM4Cc30psepTM5QMJNzyhXpbwI3z1pOsrNtecxprwUnUsU8vtJf3YxmpzF06eu49D5bbheGCH8EL3tOEhPFl3oFlrx4qI1dC5cTWv7vqJWKDSMV8c4vOoluKY5LUCBIJVKkUwmqa2tIWAVAVJZgFX4maH0p0cZd20/vexCY3Z5jw4Ll9fHO/hY8zGWmuNl7s1CFGgtONWzkifbb6RndGEQ15msj1KlZxiuGebIqquZe+444fR40Wq0X7aF/sYF08ILqoHruqSSqewnDQGzHMAoQf7ekJMIUjIuEp4WtIbH+Gjjcd4Y7yAivEp+xHi6hn0vXsv+F3eScqqRYubLoEIrepsX07FoFZcd2zPJ3oWGsdp6Tl6+DS2MwGGeXpSn8ptwTcAs14TDwUXCTqGKdNAzUB8DxU2xLj7dfIT1kZGKRyFVcw37ul7K06dqAHlB8LLiSYtTy7aw+PSBKW5Nx6I1DNfNqRge+P2g4+QmETle2UHEzMK0VSWWUhpes5ni9tmH+P78vawPVwBPgzbiqObbkIt/wLKNbycWr73oBXihNb1Ni+ltWoTI08EORTjTugElZpJEGASBvJxOOV4XmtxdVHZV9XJfyzN8pPEEcaOC5UoNqmoDetH3EPNuB7OZOXMa2X7FFkxrZhUsVrgdqqJj0ercQCI09DctYKCxBakuMkMikCxAL7gISWOGzVcQMxw+2HR8InpSifMoo+jGt8PiB5CxmxF573LlquWsXNWWG2UvZrvF+XltpKpqc1bY1bICOxSdcTkCkDKnoxtcOa0zwUW1FUHOYABZFxniu/P28vnmI8wxKwshnfMWMdT8NUTLXchw6xTWhmGwfccW5sxt8mdBBekUFVdaK8ZiTQw1zEdoyISjdM9Zxowny4AQklAolP0zxysLMIm/cEJ9qGZKOkax9xEWHm+pP8MDC57mVbEuDD193+lh8ODI9bzi+De549xr8fy8xaKvKxaPsXPXdqJVEb+fvECIjhmir8nPykjUNjAaa6rMdSkQKSWhSDj7ZwI/6Tw3CifxdwDRFIlRZYTKZA0EizuNx3hjvNN3TyqYx/Y6jXyp5x18ve8vGXUbaD88ztZGySsXVZX82eLWxWzYuJannnwmWPvRxdLtyooWgqH6uSgJo7EmMuEoFzI5NS2DaDS3L2UwYJazwDT+9imaI3FmRWJFniEw0NwcO8ePFjzN2+rOVubbCXh8bDu3tn+DL3S/m1GvDoTHSEbzyecSnBwtPdgIARs3r2NR68IctJlaotCQqo6jDIPx6jrUtK1rshiGQSQSpqa2hqqqXN95LmCWA6jx955RH6pmXqQ+F8rPUvDdkxf43ry9vm9XAbhRVcOdPe/k1lPf4LGxq5iUByDg0JDijoMJ0mVyXSKRCDuv3E68rvYCIWoS1fUM1c1hpK55RvMDKSWmZYIQxOO1+RbYnq1IvhtzBFA1ZoTlsRbQChH4SrnFncb2YHFnengHUit50+mvcFvHx+h25kKBtYakoD4s+XmHw/dOjJctbs7cZrbt2OxXJoulQohCaxI1DTz2J2/h9JKNFfd/UkrCkTCGlDi2Tay2FssPUCjyFtllnhJHCKKsmxqWAAa1Ms2Hmk5y//xnA/dket8po0N8p/9Wbjl5Nz8ZegUeJnnbzHLwwobv7Yw5ms8dSLKnr3wQdOWqFSxfedmk/q9ySxSMxOdgh2oq6v6klJimgdYaz1MopWhqbsx+PRywQggxKR54Bj//o2FjwxKuibn8bf2z3FzTi5HNxSj3dAGnMwu5/fx7uGfgFtK6eorVAVSZIpePN+IoPAVjtubje8e45xqTxnBxB9o0DXbs2Epfdz89PX05cJUOLJVanmmaOX/PztgopYhEw8ye05y95VTAyoed99thgg0la+Kz+cFlY7y65jwGQfZmsXhdIB6SB4f/lFe3f4u7+/6StK6i0Oqy8MKGQAiwFXhZf1vAI+ccvvJComwILV4X44pd24hEwhdoidPDM00jiEN6aK1RSjFrVgN1DXXZ2/YwsRFxylTuUcANmzU0112Z93EQaircayOg123iY13/lzedvov94+uy+z+nKif9y1UapcH29ORsCi3458MpftGRopwsWbqYDZvWIOVkYBcLUUiBYUg/TKY1ylO5MhctXkDYd6JdpslMeJogjUvHbkAbDZMhoialeTw+to1b27/OF86/mxEvDqL4brCIIagxJZYMNgjqol4Swxn4xN5xTo2Vc20EmzZvYOHiliBmefEQDcMgZFlIKRFC+DuotP+Co9Ewi1sXZm89FTCaDDDvoZ3ArwBEZB1UX1FQU3+vzaiOc2fvu7i1/V95bGwXZdIUsaQgYghSnibhaEZtRcotvfaxf8Djs/vGyrs20Qg7d+0gHq+d0vfNFKI/YJi4nodtO9i2g+sEua1aMa9lbv4A8quAUe4ZxaIxDwAJZBTd8Dq0DE18I+BAagVvPv1PfOzcx+h25wZWV1yihiBigAxSyjJeBSssAu5pz/C9k+Vdm7lzZ7Ntxya/zyqQSiGapoFpmohgQ7fneZNeiGmarFjZhmma4E/fHigsoxjAp/EPYkDUvAyiWwDI6DDf6X8drz75bX48+Gc4ypw+4Cn89F9H6dJWV0RsT/CP+5M821/etVm1euUU12amEIXwlweCBKKcKKWZM282i1tzuxueoKD5TgKY97Bx4LuAI8xZ6Ma3024v490v/j/+5sXPcyq9FISfdaV0ecc+5WocpUlXYnkF4M+OKT6+d4zBTOmXZJom26/YSvPsWSUhlhPX9fA8hee5U+41TYO161YS8QMITsBkypb/UgHVh4DdADr+au4Y/wF39/0VaRWZ4ttlHyuFP1hUmYL8ATLpapwLiV0KeLjT4auHxsourdbVxbniyu2EIyHK8RJC+E3WMicBcF0Xz5usoFKKBYvms+yypdmPdgdMpogsfEggI8BdQMowannVZaupC5fab+3Di1kSS0LUFDRHZPHNKzMUrQVfO5Tkl9O4NkuXtbJ+4xqEKK6fEIJQKISUfp9XVR3ND44WPFMTjUbYsnUD4XAI/LDVXQGTKd1CuZD+Q8CDANfND/G2y6tKTkSihm91SvvNNmIKouYlIChgMCP4xN5xziTc0rcJwebNG1i4aKprA76bIqVAa7+vMwxj0ry6UNasW8mCRQuyfz5ICesrCjCPcBr4ItBhCMH711Szc7ZRFKIUUG0K4iFJrSUwL+WxUQKe6/e4fX/5qE20KsrOq7YTi9VM6c+EEJiWSSgcDiyxuN0opZjfMpdNmzdkE+I7AgbpAjalARbIPvztre68KpPbt9Qyr1pOgZjy/NEkagpqLUnKm9moWwnEfz+Z5p5pXJt58+aybftmjIKdTK7n51ZblkkoZOF5Xs7Xy4rWmtpYDbuu3kFNbTX4s447AwYlpZIzE+4Gfghw9ZwIn9lYRbUlJkF0FXQnFf1pRU/Koyfp4V1CfgAZF24/kOC5AbvsfavXrqRt+bJJy6JaacbHk6SSKZLjKcYTyUmZDVprQiGLnbu207JgfvbjHwZ1L8akPMCCH4wD/wA8B/Cmy6v58Noo1RaYecOtozQjtmLM0WSNT4qLTw6ZUAhOj8In9o4xNI1rs2PnNprnNE2qtFKKTMbGtu0cvOz3hiHZsn0jq1avyN7+XFDnKW5LxQALpB14P9BpCsGH1tbwwTVRZoVF2RVQrS89xF922tx1OFHWr6yvr+PKXTuIxWrKVl5rjTQkmzavY8vWjdkARWdQ1/ZKVJrJoROPBwUPRg3Jh9fGeHtbmFCZEjTBXpZLCFErwVcPpXiks7xr07pkEStXt1Fyh4jWSCnYtHktO67cnp2uDQIfCOpajMEUmXb5/1Of+lT+n8fx54RXWlKEd8wOYQjNM/0uTnZzeAmRl4qggJQLR0dcrm8JU1fiDQohmNU4i57uXoaHR6ccWRUKWWzbsZntV2zB8l2aEeDv8Y9yqQgeTGOBBe6AhZ/S9R38bbADUUPy0fW1fHV7ddHROVcOl9gSBTzb5/GP+xNkyoxWVVVRdu7aTk2sOlcXpRS1tdVcc91VbN2xOd/y3o9/hmCp+s8MYMGPs+lvCn94/1fgXQR94lsvr+Hea2LsnGP8USF+72Sae9uncW3mz2Xrto1Iw0/IbFkwj5tecT1r1q7E8P3BTuCd+IaRPRen1Kl2xdSYFl4kuLwAXv75pVfhH0axEaAr6fLl5xN863ia4Uzx0gXkZi0X7eloWF4nuP/aetY0hEre5jgOv/n141ihEFu2bqSmJreJ+jl8y3s87/YZHf03HUALf/emi39+1DBTFzsKDh/TPNqV4c7nE/zmfPG+8VJBtCSEDcFNLRb/dmUdsTIjmuM4wZROEtTnh/iuSrHRtmKI5c4PDOFbnsS3Pju4itV56vF3tsdPzqb55tEUe/pdHE9Pyvq6WIjZwEV2J/xH1lZx27oaxPQdRAf+DONuAj8vC+dCDqEsBTDbbLVSakxKqYsVUtEBjBmPhzvT3Nue5olel6H0RGbChUIMG4JoEO4ZC5ZG68LwH9fEeVlLydS1FH5g4IsUTM/KHCo5LcRiALOjrQcIpVRCCKGFEBd5BKjm4IDNQ+cy/PqczeFhj8FM9iAc8o9XKCuG8JdHHeXDT3uaupBgeVzyrpVR3ri0pvAnDn487y78qEouB6/C+pSFWAygwB9xDWBMa+0ppbLDfUmZ2SG0iuMjDs/1O+wdcDk67HI+qehPaz8Aq/1d7ROn+vjhMiuI+rRUGyyoESysMVjfYLKx0eLyuEmtZeRXKIEfhv9uAG5SQs8MD9UtCbFUE5bB5VbysGlAFh6DvIRJe/Q0CVczlFH0pRW9KY8hW5NwFHbg44UMSY0lqA9JmiKS5qigIWxQbYpCG3CA0/irZw/gr2FM8nMuoi7FIVYA4ILWWv8XDuLeg7/o/TR5+3kvpg6VQLyEkc+KFMiXOiaOgl+O7w6VOgrexU+pHWf6o+AvCbhpIAqyJ/r+oQFWCDOrS6n/jCALMPufEeSOJP5DQatU9z8qwJkoVqn8b//XHf8Db5dKXS+rlFEAAAAldEVYdGRhdGU6Y3JlYXRlADIwMjUtMDYtMDNUMTQ6MTM6MDkrMDA6MDARloQjAAAAJXRFWHRkYXRlOm1vZGlmeQAyMDI1LTA2LTAzVDE0OjEzOjA5KzAwOjAwYMs8nwAAACh0RVh0ZGF0ZTp0aW1lc3RhbXAAMjAyNS0wNi0wM1QxNDoxMzoyMyswMDowMNGLRXMAAAAASUVORK5CYII="/></a>
        <a target="_blank" title="Zalo" style="padding: 8px;border-radius: 50%;padding-left: 0;" href="<?php echo $cauhinh['cauhinh_zalo'];?>"><img class="lazy-load" style="background: white;
        border-radius: 54px;" src="data:image/png;base64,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"/></a>
        <a target="_blank" title="Messenger" style="padding: 8px;border-radius: 50%;padding-left: 0;" href="https://m.me/100050198602425"><img class="lazy-load" src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiA/PjxzdmcgaGVpZ2h0PSIxMDI0cHgiIHZlcnNpb249IjEuMSIgdmlld0JveD0iMCAwIDEwMjQgMTAyNCIgd2lkdGg9IjEwMjRweCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayI+PHRpdGxlLz48ZGVmcz48cmFkaWFsR3JhZGllbnQgY3g9IjE5LjI0NzQzODclIiBjeT0iOTkuNDY1MTk0OCUiIGZ4PSIxOS4yNDc0Mzg3JSIgZnk9Ijk5LjQ2NTE5NDglIiBpZD0icmFkaWFsR3JhZGllbnQtMSIgcj0iMTA4Ljk1OTU4OCUiPjxzdG9wIG9mZnNldD0iMCUiIHN0b3AtY29sb3I9IiMwMDk5RkYiLz48c3RvcCBvZmZzZXQ9IjYwLjk3NTM4NzclIiBzdG9wLWNvbG9yPSIjQTAzM0ZGIi8+PHN0b3Agb2Zmc2V0PSI5My40ODIyOTklIiBzdG9wLWNvbG9yPSIjRkY1MjgwIi8+PHN0b3Agb2Zmc2V0PSIxMDAlIiBzdG9wLWNvbG9yPSIjRkY3MDYxIi8+PC9yYWRpYWxHcmFkaWVudD48L2RlZnM+PGcgZmlsbD0ibm9uZSIgZmlsbC1ydWxlPSJldmVub2RkIiBpZD0ibG9nbyIgc3Ryb2tlPSJub25lIiBzdHJva2Utd2lkdGg9IjEiPjxyZWN0IGZpbGw9IiNGRkZGRkYiIGZpbGwtb3BhY2l0eT0iMCIgaGVpZ2h0PSIxMDI0IiBpZD0iYm91bmRpbmctYm94IiB3aWR0aD0iMTAyNCIgeD0iMCIgeT0iMCIvPjxnIGlkPSJsb2dvIj48cGF0aCBkPSJNNTEyLDEyMiBDMjg2LjY2OCwxMjIgMTEyLDI4Ny4wNTYgMTEyLDUxMCBDMTEyLDYyNi42MTQ0IDE1OS43OTIsNzI3LjM4MjQgMjM3LjYyMjQsNzk2Ljk4NCBDMjQ0LjE1Niw4MDIuODMyIDI0OC4xLDgxMS4wMjQgMjQ4LjM2OCw4MTkuNzkyIEwyNTAuNTQ2NCw4OTAuOTQ0IEMyNTEuMjQyNCw5MTMuNjQgMjc0LjY4NTYsOTI4LjQwOCAyOTUuNDUzNiw5MTkuMjQgTDM3NC44NDgsODg0LjE5MiBDMzgxLjU3ODQsODgxLjIyNCAzODkuMTIsODgwLjY3MiAzOTYuMjEyLDg4Mi42MjQgQzQzMi42OTYsODkyLjY1NiA0NzEuNTI2NCw4OTggNTEyLDg5OCBDNzM3LjMzMiw4OTggOTEyLDczMi45NDQgOTEyLDUxMCBDOTEyLDI4Ny4wNTYgNzM3LjMzMiwxMjIgNTEyLDEyMiBaIiBmaWxsPSJ1cmwoI3JhZGlhbEdyYWRpZW50LTEpIiBpZD0iUGF0aCIvPjxwYXRoIGQ9Ik0yNzEuODAxNiw2MjMuNDY4OCBMMzg5LjMwMTYsNDM3LjA1MjggQzQwNy45OTIsNDA3LjM5NjggNDQ4LjAxNiw0MDAuMDEyOCA0NzYuMDYsNDIxLjA0NDggTDU2OS41MTM2LDQ5MS4xMzUyIEM1NzguMDg4LDQ5Ny41NjcyIDU4OS44ODU2LDQ5Ny41MzI4IDU5OC40MjQsNDkxLjA1MjggTDcyNC42Mzc2LDM5NS4yNjQ4IEM3NDEuNDg0LDM4Mi40ODA4IDc2My40NzM2LDQwMi42NDA4IDc1Mi4yLDQyMC41MzEyIEw2MzQuNyw2MDYuOTQ4OCBDNjE2LjAwOCw2MzYuNjAzMiA1NzUuOTg0LDY0My45ODg4IDU0Ny45NDE2LDYyMi45NTUyIEw0NTQuNDg1Niw1NTIuODYzMiBDNDQ1LjkxMiw1NDYuNDMyOCA0MzQuMTEzNiw1NDYuNDY3MiA0MjUuNTc2LDU1Mi45NDcyIEwyOTkuMzYxNiw2NDguNzM1MiBDMjgyLjUxNiw2NjEuNTE4NCAyNjAuNTI1Niw2NDEuMzU4NCAyNzEuODAxNiw2MjMuNDY4OCBaIiBmaWxsPSIjRkZGRkZGIiBpZD0iUGF0aCIvPjwvZz48L2c+PC9zdmc+"/></a>
        <a title="Liên hệ" href="tel:<?php echo $cauhinh['cauhinh_hotline'];?>"><i class="fa fa-phone"></i></a>
        <a title="toTo" href="javascript:void(0)" id="top-link" style="" class="back-to-top invert plain bottom z-1"><i class="fa fa-arrow-up"></i></a>
    </div>
    <style>
        .text-left .star-rating, .text-left .is-star-rating {
        margin-right: auto;
        margin-left: inherit;
        }
        #icon-fixed-right {
        width: 50px;
        position: fixed;
        right: 5px;
        bottom: 30%;
        z-index: 997;
        }#icon-fixed-right a:first-child {
        margin-top: 0;
        }#icon-fixed-right a i {
        width: 50px;
        height: 50px;
        text-align: center;
        color: #fff;
        border-radius: 9999px;
        font-size: 24px;
        line-height: 50px;
        width: 40px;
        height: 40px;
        text-align: center;
        color: #fff;
        border-radius: 9999px;
        font-size: 16px;
        line-height: 40px;
        background: #4267b2;
        z-index:8888;
        }#icon-fixed-right a {
        display: block;
        margin-top: 5px;
        }#icon-fixed-right a i.icon-youtube {
        background: red;
        }#icon-fixed-right a i.fa-envelope {
        background: #3754a5;
        }#icon-fixed-right a i.fa-phone {
        background: #278c56;
        }#icon-fixed-right a i.fa-wrench {
        background: #3754a5;
        }#icon-fixed-right a i.fa-arrow-up {
        background: #ed1b24;
        }
    </style>
    <div id="mobile-contact-bar-outer" style="display:none">
        <ul>
            <li><a data-rel="external" href="https://www.tiktok.com/@hico.vn" target="_blank" rel="noopener"><span class="fa-stack fa-lg"><i class="fa-fw fab fa-tumblr"></i><span class="screen-reader-text">Tiktok</span></span></a></li>
            <li><a data-rel="external" href="https://m.me/hico.vn" target="_blank" rel="noopener"><span class="fa-stack fa-lg"><i class="fa-fw fab fa-facebook-f"></i><span class="screen-reader-text">Facebook</span></span></a></li>
            <li><a data-rel="external" href="https://www.youtube.com/@HicoVnOfficial" target="_blank" rel="noopener"><span class="fa-stack fa-lg"><i class="fa-fw fab fa-youtube"></i><span class="screen-reader-text">YouTube</span></span></a></li>
            <li><a data-rel="external" href="https://maps.app.goo.gl/VL8dua9FgNJ3Wo4y8" target="_blank" rel="noopener"><span class="fa-stack fa-lg"><i class="fa-fw fas fa-map-marker-alt"></i><span class="screen-reader-text">Google Maps</span></span></a></li>
            <li><a data-rel="external" href="https://zalo.me/1829375034054986386" target="_blank" rel="noopener"><span class="fa-stack fa-lg"><i class="fa-fw far fa-comment"></i><span class="screen-reader-text">Phone Number for texting</span></span></a></li>
            <li><a data-rel="external" href="tel:0903461933" target="_blank" rel="noopener"><span class="fa-stack fa-lg"><i class="fa-fw fas fa-phone"></i><span class="screen-reader-text">Phone Number for calling</span></span></a></li>
            <li>
                <a data-rel="external" href="#" target="_blank" rel="noopener"><span class="fa-stack fa-lg"><i class="fa-fw fas fa-chevron-circle-up"></i><span class="screen-reader-text">Scroll Top</span></span></a>        <script id="mobile-contact-bar-scroll">
                    (function() {
                        function scrollTo(to = 0, duration = 1000) {
                            var start       = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0,
                            change      = to - start,
                            increment   = 20,
                            currentTime = 0;
                            
                            function animateScroll() {
                                currentTime += increment;
                                var val = Math.easeInOutQuad(currentTime, start, change, duration);
                                
                                window.pageYOffset = val;
                                document.documentElement.scrollTop = val;
                                document.body.scrollTop = val;
                                
                                if( currentTime < duration ) {
                                    setTimeout(animateScroll, increment);
                                }
                            }
                            animateScroll();
                        };
                        
                        Math.easeInOutQuad = function( t, b, c, d ) {
                            t /= d/2;
                            if (t < 1) return c/2*t*t + b;
                            t--;
                            return -c/2 * (t*(t-2) - 1) + b;
                        };
                        
                        document.addEventListener('DOMContentLoaded', function() {
                            document.scripts['mobile-contact-bar-scroll'].parentElement.firstChild.onclick = function( event ) {
                                event.preventDefault();
                                scrollTo(0, 300);
                            }
                        });
                    })();
                    var max_height = 0;
	$('.col-xl-3 .vertical-product-box .vertical-product-body').each(function(){
		var current_height= parseInt($(this).css('height'));
		if(current_height >= max_height){
			max_height = current_height;
		}
	});
	$('.col-xl-3 .vertical-product-box .vertical-product-body').css('height',max_height);
                </script>
            </li>
        </ul>
    </div>
</div>
















<script type="text/javascript">
    Fancybox.bind('[data-fancybox="gallery"]', {
        // Your custom options for a specific gallery
    });
    (function () {
        var c = document.body.className;
        c = c.replace(/woocommerce-no-js/, 'woocommerce-js');
        document.body.className = c;
    })();
</script>
<script type="text/template" id="tmpl-variation-template">
<div class="woocommerce-variation-description">{{{ data.variation.variation_description }}}</div>
<div class="woocommerce-variation-price">{{{ data.variation.price_html }}}</div>
<div class="woocommerce-variation-availability">{{{ data.variation.availability_html }}}</div>
</script>
<script type="text/template" id="tmpl-unavailable-variation-template">
<p>Rất tiếc, sản phẩm này hiện không tồn tại. Hãy chọn một phương thức kết hợp khác.</p>
</script>
<style id='global-styles-inline-css' type='text/css'>
    body{--wp--preset--color--black: #000000;--wp--preset--color--cyan-bluish-gray: #abb8c3;--wp--preset--color--white: #ffffff;--wp--preset--color--pale-pink: #f78da7;--wp--preset--color--vivid-red: #cf2e2e;--wp--preset--color--luminous-vivid-orange: #ff6900;--wp--preset--color--luminous-vivid-amber: #fcb900;--wp--preset--color--light-green-cyan: #7bdcb5;--wp--preset--color--vivid-green-cyan: #00d084;--wp--preset--color--pale-cyan-blue: #8ed1fc;--wp--preset--color--vivid-cyan-blue: #0693e3;--wp--preset--color--vivid-purple: #9b51e0;--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg,rgba(6,147,227,1) 0%,rgb(155,81,224) 100%);--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg,rgb(122,220,180) 0%,rgb(0,208,130) 100%);--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg,rgba(252,185,0,1) 0%,rgba(255,105,0,1) 100%);--wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg,rgba(255,105,0,1) 0%,rgb(207,46,46) 100%);--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg,rgb(238,238,238) 0%,rgb(169,184,195) 100%);--wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg,rgb(74,234,220) 0%,rgb(151,120,209) 20%,rgb(207,42,186) 40%,rgb(238,44,130) 60%,rgb(251,105,98) 80%,rgb(254,248,76) 100%);--wp--preset--gradient--blush-light-purple: linear-gradient(135deg,rgb(255,206,236) 0%,rgb(152,150,240) 100%);--wp--preset--gradient--blush-bordeaux: linear-gradient(135deg,rgb(254,205,165) 0%,rgb(254,45,45) 50%,rgb(107,0,62) 100%);--wp--preset--gradient--luminous-dusk: linear-gradient(135deg,rgb(255,203,112) 0%,rgb(199,81,192) 50%,rgb(65,88,208) 100%);--wp--preset--gradient--pale-ocean: linear-gradient(135deg,rgb(255,245,203) 0%,rgb(182,227,212) 50%,rgb(51,167,181) 100%);--wp--preset--gradient--electric-grass: linear-gradient(135deg,rgb(202,248,128) 0%,rgb(113,206,126) 100%);--wp--preset--gradient--midnight: linear-gradient(135deg,rgb(2,3,129) 0%,rgb(40,116,252) 100%);--wp--preset--duotone--dark-grayscale: url('#wp-duotone-dark-grayscale');--wp--preset--duotone--grayscale: url('#wp-duotone-grayscale');--wp--preset--duotone--purple-yellow: url('#wp-duotone-purple-yellow');--wp--preset--duotone--blue-red: url('#wp-duotone-blue-red');--wp--preset--duotone--midnight: url('#wp-duotone-midnight');--wp--preset--duotone--magenta-yellow: url('#wp-duotone-magenta-yellow');--wp--preset--duotone--purple-green: url('#wp-duotone-purple-green');--wp--preset--duotone--blue-orange: url('#wp-duotone-blue-orange');--wp--preset--font-size--small: 13px;--wp--preset--font-size--medium: 20px;--wp--preset--font-size--large: 36px;--wp--preset--font-size--x-large: 42px;}.has-black-color{color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-color{color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-color{color: var(--wp--preset--color--white) !important;}.has-pale-pink-color{color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-color{color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-color{color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-color{color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-color{color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-color{color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-color{color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-color{color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-color{color: var(--wp--preset--color--vivid-purple) !important;}.has-black-background-color{background-color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-background-color{background-color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-background-color{background-color: var(--wp--preset--color--white) !important;}.has-pale-pink-background-color{background-color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-background-color{background-color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-background-color{background-color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-background-color{background-color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-background-color{background-color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-background-color{background-color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-background-color{background-color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-background-color{background-color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-background-color{background-color: var(--wp--preset--color--vivid-purple) !important;}.has-black-border-color{border-color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-border-color{border-color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-border-color{border-color: var(--wp--preset--color--white) !important;}.has-pale-pink-border-color{border-color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-border-color{border-color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-border-color{border-color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-border-color{border-color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-border-color{border-color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-border-color{border-color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-border-color{border-color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-border-color{border-color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-border-color{border-color: var(--wp--preset--color--vivid-purple) !important;}.has-vivid-cyan-blue-to-vivid-purple-gradient-background{background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;}.has-light-green-cyan-to-vivid-green-cyan-gradient-background{background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;}.has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background{background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;}.has-luminous-vivid-orange-to-vivid-red-gradient-background{background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;}.has-very-light-gray-to-cyan-bluish-gray-gradient-background{background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;}.has-cool-to-warm-spectrum-gradient-background{background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;}.has-blush-light-purple-gradient-background{background: var(--wp--preset--gradient--blush-light-purple) !important;}.has-blush-bordeaux-gradient-background{background: var(--wp--preset--gradient--blush-bordeaux) !important;}.has-luminous-dusk-gradient-background{background: var(--wp--preset--gradient--luminous-dusk) !important;}.has-pale-ocean-gradient-background{background: var(--wp--preset--gradient--pale-ocean) !important;}.has-electric-grass-gradient-background{background: var(--wp--preset--gradient--electric-grass) !important;}.has-midnight-gradient-background{background: var(--wp--preset--gradient--midnight) !important;}.has-small-font-size{font-size: var(--wp--preset--font-size--small) !important;}.has-medium-font-size{font-size: var(--wp--preset--font-size--medium) !important;}.has-large-font-size{font-size: var(--wp--preset--font-size--large) !important;}.has-x-large-font-size{font-size: var(--wp--preset--font-size--x-large) !important;}
</style>
<script type='text/javascript' src='themes/js/dist/vendor/regenerator-runtime.min.js?ver=0.13.9' id='regenerator-runtime-js'></script>
<script type='text/javascript' src='themes/js/dist/vendor/wp-polyfill.min.js?ver=3.15.0' id='wp-polyfill-js'></script>
<script type='text/javascript' id='contact-form-7-js-extra'>
    /* <![CDATA[ */
    var wpcf7 = {"api":{"root":"wp-json\/","namespace":"contact-form-7\/v1"}};
    /* ]]> */
</script>
<script type='text/javascript' src='themes/plugins/contact-form-7/includes/js/index.js?ver=5.5.6.1' id='contact-form-7-js'></script>
<script type='text/javascript' src='themes/plugins/devvn-woocommerce-reviews/library/jquery.validate.min.js?ver=1.0.7' id='jquery.validate-js'></script>
<script type='text/javascript' src='themes/plugins/devvn-woocommerce-reviews/library/magnific-popup/magnific-popup.js?ver=1.0.7' id='magnific-popup-js'></script>
<script type='text/javascript' src='themes/js/underscore.min.js?ver=1.13.3' id='underscore-js'></script>
<script type='text/javascript' id='wp-util-js-extra'>
    /* <![CDATA[ */
    var _wpUtilSettings = {"ajax":{"url":"\/wp-admin\/admin-ajax.php"}};
    /* ]]> */
</script>
<script type='text/javascript' src='themes/js/wp-util.min.js?ver=6.0.9' id='wp-util-js'></script>
<script type='text/javascript' id='devvn-reviews-script-js-extra'>
    /* <![CDATA[ */
    var devvn_reviews = {"ajax_url":"https:\/\/sim4g.com\/wp-admin\/admin-ajax.php","img_size":"512000","img_size_text":"500 KB","cmt_length":"10"};
    /* ]]> */
</script>
<script type='text/javascript' src='themes/plugins/devvn-woocommerce-reviews/js/devvn-woocommerce-reviews.js?ver=1.0.7' id='devvn-reviews-script-js'></script>
<script type='text/javascript' src='themes/plugins/woocommerce/assets/js/jquery-blockui/jquery.blockUI.min.js?ver=2.7.0-wc.6.5.1' id='jquery-blockui-js'></script>
<script type='text/javascript' id='wc-add-to-cart-js-extra'>
    /* <![CDATA[ */
    var wc_add_to_cart_params = {"ajax_url":"ajax/","wc_ajax_url":"\/?wc-ajax=%%endpoint%%","i18n_view_cart":"Xem gi\u1ecf h\u00e0ng","cart_url":"gio-hang\/","is_cart":"","cart_redirect_after_add":"yes"};
    /* ]]> */
</script>
<script type='text/javascript' src='themes/plugins/woocommerce/assets/js/frontend/add-to-cart.min.js?ver=6.5.1' id='wc-add-to-cart-js'></script>
<script type='text/javascript' src='themes/plugins/woocommerce/assets/js/photoswipe/photoswipe.min.js?ver=4.1.1-wc.6.5.1' id='photoswipe-js'></script>
<script type='text/javascript' src='themes/plugins/woocommerce/assets/js/photoswipe/photoswipe-ui-default.min.js?ver=4.1.1-wc.6.5.1' id='photoswipe-ui-default-js'></script>
<script type='text/javascript' id='wc-single-product-js-extra'>
    /* <![CDATA[ */
    var wc_single_product_params = {"i18n_required_rating_text":"Vui l\u00f2ng ch\u1ecdn m\u1ed9t m\u1ee9c \u0111\u00e1nh gi\u00e1","review_rating_required":"yes","flexslider":{"rtl":false,"animation":"slide","smoothHeight":true,"directionNav":false,"controlNav":"thumbnails","slideshow":false,"animationSpeed":500,"animationLoop":false,"allowOneSlide":false},"zoom_enabled":"","zoom_options":[],"photoswipe_enabled":"1","photoswipe_options":{"shareEl":false,"closeOnScroll":false,"history":false,"hideAnimationDuration":0,"showAnimationDuration":0},"flexslider_enabled":""};
    /* ]]> */
</script>
<script type='text/javascript' src='https://sim4g.com/wp-content/plugins/woocommerce/assets/js/frontend/single-product.min.js?ver=6.5.1' id='wc-single-product-js'></script>
<script type='text/javascript' src='themes/plugins/woocommerce/assets/js/js-cookie/js.cookie.min.js?ver=2.1.4-wc.6.5.1' id='js-cookie-js'></script>
<script type='text/javascript' id='woocommerce-js-extra'>
    /* <![CDATA[ */
    var woocommerce_params = {"ajax_url":"ajax/","wc_ajax_url":"\/?wc-ajax=%%endpoint%%"};
    /* ]]> */
</script>
<script type='text/javascript' src='themes/plugins/woocommerce/assets/js/frontend/woocommerce.min.js?ver=6.5.1' id='woocommerce-js'></script>
<script type='text/javascript' id='wc-cart-fragments-js-extra'>
    /* <![CDATA[ */
    var wc_cart_fragments_params = {"ajax_url":"ajax/","wc_ajax_url":"\/?wc-ajax=%%endpoint%%","cart_hash_key":"wc_cart_hash_56487b2a278869acbf5622e6aad81d47","fragment_name":"wc_fragments_56487b2a278869acbf5622e6aad81d47","request_timeout":"5000"};
    /* ]]> */
</script>
<script type='text/javascript' src='themes/plugins/woocommerce/assets/js/frontend/cart-fragments.min.js?ver=6.5.1' id='wc-cart-fragments-js'></script>
<script type='text/javascript' src='themes/flatsome/inc/extensions/flatsome-instant-page/flatsome-instant-page.js?ver=1.2.1' id='flatsome-instant-page-js'></script>
<script type='text/javascript' src='themes/flatsome/inc/extensions/flatsome-live-search/flatsome-live-search.js?ver=3.15.5' id='flatsome-live-search-js'></script>
<script type='text/javascript' src='themes/js/hoverIntent.min.js?ver=1.10.2' id='hoverIntent-js'></script>
<script type='text/javascript' id='flatsome-js-js-extra'>
    /* <![CDATA[ */
    var flatsomeVars = {"theme":{"version":"3.15.5"},"ajaxurl":"ajax/","rtl":"","sticky_height":"48","assets_url":"themes\/flatsome\/assets\/js\/","lightbox":{"close_markup":"<button title=\"%title%\" type=\"button\" class=\"mfp-close\"><svg xmlns=\"http:\/\/www.w3.org\/2000\/svg\" width=\"28\" height=\"28\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" class=\"feather feather-x\"><line x1=\"18\" y1=\"6\" x2=\"6\" y2=\"18\"><\/line><line x1=\"6\" y1=\"6\" x2=\"18\" y2=\"18\"><\/line><\/svg><\/button>","close_btn_inside":false},"user":{"can_edit_pages":false},"i18n":{"mainMenu":"Main Menu","toggleButton":"Toggle"},"options":{"cookie_notice_version":"1","swatches_layout":false,"swatches_box_select_event":false,"swatches_box_behavior_selected":false,"swatches_box_update_urls":"1","swatches_box_reset":false,"swatches_box_reset_extent":false,"swatches_box_reset_time":300,"search_result_latency":"0"},"is_mini_cart_reveal":""};
    /* ]]> */
</script>
<script type='text/javascript' src='themes/flatsome/assets/js/flatsome.js?ver=8d32fe071187c00e5c8eae51dcdefdd9' id='flatsome-js-js'></script>
<script type='text/javascript' src='themes/flatsome/inc/extensions/flatsome-lazy-load/flatsome-lazy-load.js?ver=3.15.5' id='flatsome-lazy-js'></script>
<script type='text/javascript' src='themes/flatsome/assets/js/woocommerce.js?ver=7a63f7aa2c4bbf851812535d8e4e7958' id='flatsome-theme-woocommerce-js-js'></script>
<script type='text/javascript' src='themes/js/comment-reply.min.js?ver=7a63f7aa2c4bbf851812535d8e4e7958' id='flatsome-theme-woocommerce-js-js'></script>
<!--[if IE]>
    <script type='text/javascript' src='https://cdn.jsdelivr.net/npm/intersection-observer-polyfill@0.1.0/dist/IntersectionObserver.js?ver=0.1.0' id='intersection-observer-polyfill-js'></script>
<![endif]-->
<script type='text/javascript' id='megamenu-js-extra'>
    /* <![CDATA[ */
    var megamenu = {"timeout":"300","interval":"100"};
    /* ]]> */
</script>
<script type='text/javascript' src='themes/plugins/megamenu/js/maxmegamenu.js?ver=2.9.8' id='megamenu-js'></script>
<script type='text/javascript' src='themes/plugins/megamenu-pro/assets/public.js?ver=2.1.2' id='megamenu-pro-js'></script>
<script type='text/javascript' id='wc-add-to-cart-variation-js-extra'>
    /* <![CDATA[ */
    var wc_add_to_cart_variation_params = {"wc_ajax_url":"\/?wc-ajax=%%endpoint%%","i18n_no_matching_variations_text":"R\u1ea5t ti\u1ebfc, kh\u00f4ng c\u00f3 s\u1ea3n ph\u1ea9m n\u00e0o ph\u00f9 h\u1ee3p v\u1edbi l\u1ef1a ch\u1ecdn c\u1ee7a b\u1ea1n. H\u00e3y ch\u1ecdn m\u1ed9t ph\u01b0\u01a1ng th\u1ee9c k\u1ebft h\u1ee3p kh\u00e1c.","i18n_make_a_selection_text":"Ch\u1ecdn c\u00e1c t\u00f9y ch\u1ecdn cho s\u1ea3n ph\u1ea9m tr\u01b0\u1edbc khi cho s\u1ea3n ph\u1ea9m v\u00e0o gi\u1ecf h\u00e0ng c\u1ee7a b\u1ea1n.","i18n_unavailable_text":"R\u1ea5t ti\u1ebfc, s\u1ea3n ph\u1ea9m n\u00e0y hi\u1ec7n kh\u00f4ng t\u1ed3n t\u1ea1i. H\u00e3y ch\u1ecdn m\u1ed9t ph\u01b0\u01a1ng th\u1ee9c k\u1ebft h\u1ee3p kh\u00e1c."};
    /* ]]> */
</script>
<script type='text/javascript' src='themes/plugins/woocommerce/assets/js/frontend/add-to-cart-variation.min.js?ver=6.5.1' id='wc-add-to-cart-variation-js'></script>
<script type='text/javascript' src='themes/js/wp-embed.min.js?ver=6.0.9' id='wp-embed-js'></script>
<?php if($frame=='account'){?>
    <script type='text/javascript' src='https://code.jquery.com/jquery-3.7.1.js' id='wp-embed-js'></script>
<?php }?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
<div class="zalo-chat-widget" data-oaid="1829375034054986386" data-welcome-message="Bạn cần hỗ trợ gì hôm nay? Hãy để lại câu hỏi của bạn, chúng tôi luôn sẵn sàng." data-autopopup="0" data-width="300" data-height="500"></div>

<script src="https://sp.zalo.me/plugins/sdk.js"></script>

<!-- Cart Auto-Update Script - Final Override -->
<script type="text/javascript">
(function() {
    'use strict';
    
    console.log('Cart auto-update script loaded');
    
    // Force update cart count
    function forceUpdateCartCount() {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'ajax/cart.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        // Add session header if available
        if (window.cartSession) {
            xhr.setRequestHeader('X-Cart-Session', window.cartSession);
        }
        
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                // Save session ID from response header
                var sessionHeader = xhr.getResponseHeader('X-Cart-Session');
                if (sessionHeader) {
                    window.cartSession = sessionHeader;
                    // Also set cookie for browser
                    document.cookie = 'cart_session=' + sessionHeader + '; path=/; max-age=86400';
                }
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response && response.success !== undefined) {
                        // Update ALL cart indicators
                        var indicators = document.querySelectorAll('.btn-cart-indicator');
                        console.log('Found', indicators.length, 'cart indicators');
                        
                        for (var i = 0; i < indicators.length; i++) {
                            indicators[i].textContent = response.message;
                        }
                        
                        console.log('Cart count updated to:', response.message);
                    }
                } catch (e) {
                    console.log('Cart update error:', e);
                }
            }
        };
        
        xhr.send('action=check');
    }
    
    // Cart session management
    window.cartSession = window.cartSession || null;
    
    // Override any existing addToCart function
    window.hicoAddToCart = function(data, callback) {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'ajax/cart.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        // Add session header if available
        if (window.cartSession) {
            xhr.setRequestHeader('X-Cart-Session', window.cartSession);
        }
        
        var formData = '';
        for (var key in data) {
            if (formData !== '') formData += '&';
            formData += encodeURIComponent(key) + '=' + encodeURIComponent(data[key]);
        }
        
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    // Save session ID from response header
                    var sessionHeader = xhr.getResponseHeader('X-Cart-Session');
                    if (sessionHeader) {
                        window.cartSession = sessionHeader;
                        // Also set cookie for browser
                        document.cookie = 'cart_session=' + sessionHeader + '; path=/; max-age=86400';
                    }
                    
                    var response = JSON.parse(xhr.responseText);
                    
                    // Update cart indicators
                    var indicators = document.querySelectorAll('.btn-cart-indicator');
                    for (var i = 0; i < indicators.length; i++) {
                        indicators[i].textContent = response.message || '0';
                    }
                    
                    // Update cart list
                    if (response.html) {
                        var cartLists = document.querySelectorAll('.cart-list');
                        for (var i = 0; i < cartLists.length; i++) {
                            cartLists[i].innerHTML = response.html;
                        }
                    }
                    
                    // Update totals
                    if (response.tamtinh) {
                        var totals = document.querySelectorAll('.tamtinhcart');
                        for (var i = 0; i < totals.length; i++) {
                            totals[i].innerHTML = response.tamtinh;
                        }
                    }
                    
                    if (callback) callback(response);
                } catch (e) {
                    console.log('Add to cart error:', e);
                    if (callback) callback(null);
                }
            }
        };
        
        xhr.send(formData);
    };
    
    // Auto-update cart count when page loads
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(forceUpdateCartCount, 1000);
        });
    } else {
        setTimeout(forceUpdateCartCount, 1000);
    }
    
    // Update cart count every 30 seconds
    setInterval(forceUpdateCartCount, 30000);
    
})();
</script>

</body>
</html>                      