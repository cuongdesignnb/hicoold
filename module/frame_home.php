
<script>
    // Auto điền tên quốc gia vào input khi chọn
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('#searchModal .list-group-item').forEach(item => {
            item.addEventListener('click', function () {
                const input = document.getElementById('searchInput');
                const country = this.querySelector('span').innerText;
                input.value = country;
                const modalEl = document.getElementById('searchModal');
                const modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) modalInstance.hide();
            });
        });
    });
</script>
<!-- categories section starts -->
<section class="py-5 bg-light"style="position: relative; z-index: 1;">
    <div class="container">
        <h2 class="fw-bold mb-4 text-center">
            <span style="color: #EA5626;">Ưu đãi hấp dẫn</span> từ Hico
        </h2>
        
        <div class="row g-4 justify-content-center">
            <div class="col-md-12 swiper testimonial">
                <div class="swiper-wrapper">
                    <?php
                        $nvcarr = Array ("banner_name", "banner_thumb", "banner_url","banner_text1","banner_text2");
                        $banner_slide = $db->where ("banner_theloai", 9999998)->get ("banner", null, $nvcarr);
                        $contenr='';
                        if ($db->count > 0){
                            foreach ($banner_slide as $bn1) {
                                echo '<div class="swiper-slide"> <div style="cursor: pointer;" onclick="document.location=\''.$bn1['banner_url'].'\';return false;" >
                                <div class="card border-0 shadow-sm h-100">
                                <img src="'.$bn1['banner_thumb'].'" class="card-img-top" alt="SIM Singapore, Malaysia, Thái Lan">
                                <div class="card-body text-center">
                                <h5 class="card-title text-dfa">'.$bn1['banner_text1'].'</h5>
                                <p class="fs-5 fw-bold text-danger">'.$bn1['banner_text2'].'</p>
                                </div>
                                </div>
                                </div></div>';
                            }
                        }?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- categories section end -->
<!-- Video -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="fw-bold mb-4 text-center">
            <span style="color: #EA5626;">Xem Ngay Video Hico</span>  Hướng Dẫn, Review
        </h2>
        <div class="row g-4 justify-content-center">
        <!-- Cột trái (YouTube 2 video) -->
        <div class="col-md-7 text-center d-flex flex-column gap-4">
            <!-- Video 1 -->
            <div class="position-relative w-100" style="cursor: pointer; aspect-ratio: 16/9; overflow: hidden; height: 400px;" onclick="openVideoPopup('youtube')">
                <img src="https://img.youtube.com/vi/58BmM9dot0o/hqdefault.jpg" alt="YouTube Video Thumbnail"
                class="img-fluid rounded shadow w-100 h-100 object-fit-cover">
                <button class="position-absolute top-50 start-50 translate-middle d-flex align-items-center justify-content-center"
                style="width: 60px; height: 60px; border-radius: 50%; background-color: #EA5626; border: none;">
                    <i class="ri-play-fill fs-3 text-white"></i>
                </button>
            </div>
            <p class="text-muted">Bộ Phát Wifi 4G Công Nghiệp Edup AZ800 Tốc Độ 300Mb Có 4 Râu</p>
            
            <!-- Video 2 -->
            <div class="position-relative w-100" style="cursor: pointer; aspect-ratio: 16/9; overflow: hidden; height: 400px;" onclick="openVideoPopup('youtube2')">
                <img src="https://img.youtube.com/vi/iImqPP7Lr1U/hqdefault.jpg" alt="YouTube Video Thumbnail"
                class="img-fluid rounded shadow w-100 h-100 object-fit-cover">
                <button class="position-absolute top-50 start-50 translate-middle d-flex align-items-center justify-content-center"
                style="width: 60px; height: 60px; border-radius: 50%; background-color: #EA5626; border: none;">
                    <i class="ri-play-fill fs-3 text-white"></i>
                </button>
            </div>
            <p class="text-muted">Hướng dẫn cài đặt eSIM du lịch quốc tế</p>
        </div>
        
        <!-- Cột phải (TikTok)-->
        <div class="col-md-5 text-center align-self-center">
            <blockquote class="tiktok-embed" cite="https://www.tiktok.com/@hico.vn/video/7280445388119624968" data-video-id="7280445388119624968" style="max-width: 100%; min-width: 280px; height: 820px;">
                <section>
                    <a target="_blank" title="@hico.vn" href="https://www.tiktok.com/@hico.vn?refer=embed">@hico.vn</a>
                    <p>Bộ phát 4g cực mạnh hw B535</p>
                    <a target="_blank" title="♬ nhạc nền  - SHOP HICO" href="https://www.tiktok.com/music/nhạc-nền-SHOP-HICO-7280445421334334209?refer=embed">♬ nhạc nền  - SHOP HICO</a>
                </section>
            </blockquote>
            <p class="mt-3 text-muted">Video TikTok review eSIM Hico khi du lịch Nhật Bản</p>
        </div> 
    </div>
</div>

<!-- Popup modal -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-body p-0 position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                <div id="videoContainer" class="ratio ratio-16x9"></div>
            </div>
        </div>
    </div>
</div>
</section>

<!-- Remixicon CDN nếu chưa có -->
<!-- TikTok Embed Script -->
<script async src="https://www.tiktok.com/embed.js"></script>

<script>
    function openVideoPopup(type) {
        const videoContainer = document.getElementById('videoContainer');
        let embedCode = '';
        if (type === 'youtube') {
            embedCode = '<?php echo @stripslashes($cauhinh['cauhinh_videohome1']);?>';
            } else if (type === 'youtube2') {
            embedCode = '<?php echo @stripslashes($cauhinh['cauhinh_videohome2']);?>';
        }
        videoContainer.innerHTML = embedCode;
        const modal = new bootstrap.Modal(document.getElementById('videoModal'));
        modal.show();
    }
</script>
<!-- Video -->
<section class="py-5" style="background: linear-gradient(to right, #fff, #f9f2ff);">
    <div class="container">
        <div class="row align-items-center">
            <!-- Cột hình ảnh -->
            <div class="col-md-6 text-center mb-4 mb-md-0">
                <img src="assets/images/banner_home.webp" alt="eSIM Benefits" class="img-fluid" style="max-width: 80%;">
            </div>
            
            <!-- Cột nội dung -->
            <?php echo @stripslashes($cauhinh['cauhinh_baohanh']);?>
        </div>
    </div>
</section>
<style>
    .restaurant-list .title h2,h1, h2, h3, h4, h5, h6{width: unset;}
    .badge{width: unset;height: unset;}
</style>
<!-- Featured Esim section starts -->
<section class="restaurant-list section-b-space banner-section ratio3_2">
    <div class="container">
        <div class="title restaurant-title w-border pb-0">
            <h2>Sản phẩm Nổi Bật</h2>
            <div class="loader-line"></div>
            <ul class="nav nav-pills restaurant-tab tab-style2 w-100 border-0 m-0" id="Tab" role="tablist">
                <?php
                    if(check_cache('home_noibat')){
                        $home_noibat = get_cache('home_noibat');
                        $home_noibat_cont = get_cache('home_noibat_cont');
                        }else{
                        $get_noibat = $db->where('cat_noibat',true)->get('cat_product',5);
                        $simnb_tab=$simnb_cont='';$inb=1;
                        if($db->count > 0){
                            forEach($get_noibat as $danhmuc){
                                if($inb == 1){$css_nbt=' active';$css_nbc=' show active';}else{$css_nbt='';$css_nbc='';}
                                $simnb_tab.='<li class="nav-item" role="presentation"><button class="nav-link'.$css_nbt.'" id="pill-delivery-tab" data-bs-toggle="pill" data-bs-target="#snb'.$danhmuc['cat_id'].'">'.$danhmuc['cat_name'].'</button></li>';
                                $simnb_cont.='<div class="tab-pane fade.'.$css_nbc.'" id="snb'.$danhmuc['cat_id'].'">
                                <div class="row g-lg-4 g-3">';
                                $list_pro_nb=$db->orWhere("p.product_search", '%\"'.$danhmuc['cat_id'].'\"%', 'like')->where("p.product_noibat",1)->where("p.product_status",1)->get("products p",8);
                                if($db->count > 0){
                                    foreach($list_pro_nb as $row){
                                        $giathap = $giacao = 0;
                                        $bienthe = $db->where('product_id',$row['product_id'])->orderBy('price','asc')->get('product_variations');
                                        if($db->count > 0){
                                            $i=1;
                                            foreach($bienthe as $r_gia){
                                                if($i == 1){ $giathap = $r_gia['price'];}
                                                $giacao = $r_gia['price'];
                                                $i++;
                                            }
                                            $gia_thap=number_format($giathap,0,",",".").'&nbsp;&#8363; ';
                                            $gia_cao='&ndash; '.number_format($giacao,0,",",".").'&nbsp;&#8363; ';
                                            $giashow = $gia_thap.$gia_cao;
                                        }
                                        $simnb_cont.='<div class="col-xl-3 col-lg-4 col-sm-6">
                                        <div class="vertical-product-box">';
                                        
                                        if($row['product_hot'] == 1){
                                            $simnb_cont.='<div class="seller-badge exclusive-badge">
                                            <img class="img-fluid badge" src="assets/images/svg/crown.svg" alt="medal">
                                            <h6>Bán Chạy</h6>
                                            </div>';
                                        }
                                        if($row['product_hotthang'] == 1){
                                            $simnb_cont.='<div class="seller-badge">
                                            <img class="img-fluid badge" src="assets/images/svg/medal-fill.svg" alt="medal">
                                            <h6>Giới hạn</h6>
                                            </div>
                                            ';
                                        }
                                        
                                        $simnb_cont.='<div class="vertical-product-box-img">
                                        <a href="'.$row['product_url'].'">
                                        <img class="product-img-top w-100 bg-img" src="'.$row['product_thumb'].'"
                                        alt="vp1">
                                        </a>
                                        <div class="offers">
                                        <h6></h6>
                                        <div class="d-flex align-items-center justify-content-between">
                                        </div>
                                        </div>
                                        </div>
                                        <div class="vertical-product-body">
                                        <div class="d-flex align-items-center justify-content-between mt-sm-3 mt-2">
                                        <a href="'.$row['product_url'].'">
                                        <h4 class="vertical-product-title">'.catduoi($row['product_name'],140,1).'</h4>
                                        </a>
                                        <h6 class="rating-star">
                                        <span class="star"><i class="ri-star-s-fill"></i></span>'.$row['product_diemrate'].'
                                        </h6>
                                        </div>
                                        <h5 class="product-items">'.catduoi($row['product_description'],100,1).'</h5>
                                        <div
                                        class="location-distance d-flex align-items-center justify-content-between pt-sm-3 pt-2">
                                        <h5 class="place"><a href="'.$danhmuc['cat_url'].'">'.$danhmuc['cat_name'].'</a></h5>
                                        <ul class="distance">
                                        <li><i class="ri-price-tag-3-fill icon"></i>Từ '.$gia_thap.'</li>
                                        </ul>
                                        </div>
                                        </div>
                                        </div>
                                        </div>';
                                    }
                                }
                                $simnb_cont.='<div class="text-center">
                    <button id="load-more" class="btn btn-light border mt-2" onclick="document.location=\'sim-noi-bat?id='.$danhmuc['cat_id'].'\';return false;">Xem thêm <strong>'.$danhmuc['cat_name'].'</strong> nổi bật</button>
                </div>
                                </div>
                                </div>';
                                $inb++;
                            } 
                        }
                        $home_noibat = get_cache('home_noibat',$simnb_tab);
                        $home_noibat_cont = get_cache('home_noibat_cont',$simnb_cont);
                    }
                    echo $home_noibat;
                ?>
            </ul>
        </div>
        <div class="tab-content restaurant-content" id="TabContent"><?php echo $home_noibat_cont;?></div>
    </div>
</section>
<!-- featured Esim section end -->

<!-- brand section starts -->
<section class="brand-section">
    <img class="img-fluid item-4" src="assets/images/svg/item4.svg" alt="item-4">
    <div class="container">
        <div class="title">
            <h2>Thương Hiệu Cùng Đồng Hành</h2>
            <div class="loader-line"></div>
            <div class="sub-title">
                <p>
                    Cùng các thương hiệu Esim lớn đi khắp hành tinh.
                </p>
            </div>
        </div>
        <div class="theme-arrow">
            <div class="swiper brands-logo">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="brand-box">
                            <a href="#" class="food-brands">
                                <img class="img-fluid brand-img" src="assets/images/brands/1.png" alt="brand1">
                            </a>
                            <a href="#">
                                <h4>Docomo</h4>
                            </a>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-box">
                            <a href="#" class="food-brands">
                                <img class="img-fluid brand-img" src="assets/images/brands/2.png" alt="brand2">
                            </a>
                            <a href="#">
                                <h4>AT&T</h4>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-box">
                                <a href="#" class="food-brands">
                                    <img class="img-fluid brand-img" src="assets/images/brands/3.png" alt="brand3">
                                </a>
                                <a href="#">
                                    <h4>SK Telecom</h4>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-box">
                                <a href="#" class="food-brands">
                                    <img class="img-fluid brand-img" src="assets/images/brands/5.png" alt="brand2">
                                </a>
                                <a href="#">
                                    <h4>SoftBank</h4>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-box">
                                <a href="#" class="food-brands">
                                    <img class="img-fluid brand-img" src="assets/images/brands/6.png" alt="brand2">
                                </a>
                                <a href="#">
                                    <h4>Metfone</h4>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-box">
                                <a href="#" class="food-brands">
                                    <img class="img-fluid brand-img" src="assets/images/brands/7.png" alt="brand6">
                                </a>
                                <a href="#">
                                    <h4>AIS</h4>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-box">
                                <a href="#" class="food-brands">
                                    <img class="img-fluid brand-img" src="assets/images/brands/8.png" alt="brand7">
                                </a>
                                <a href="#">
                                    <h4>Xplori</h4>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-box">
                                <a href="#" class="food-brands">
                                    <img class="img-fluid brand-img" src="assets/images/brands/9.png" alt="brand8">
                                </a>
                                <a href="#">
                                    <h4>Optus</h4>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-box">
                                <a href="#" class="food-brands">
                                    <img class="img-fluid brand-img" src="assets/images/brands/10.png" alt="brand9">
                                </a>
                                <a href="#">
                                    <h4>HUTCH</h4>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-box">
                                <a href="#" class="food-brands">
                                    <img class="img-fluid brand-img" src="assets/images/brands/11.png" alt="brand5">
                                </a>
                                <a href="#">
                                    <h4>China Telecom</h4>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-box">
                                <a href="#" class="food-brands">
                                    <img class="img-fluid brand-img" src="assets/images/brands/12.png"
                                    alt="brand11">
                                </a>
                                <a href="#">
                                    <h4>StarHub</h4>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-button-next brand-next"></div>
                <div class="swiper-button-prev brand-prev"></div>
            </div>
        </div>
    </section>
    <!-- brand section end -->
    
    <!-- popular Esim section starts -->
    <section class="popular-restaurant section-b-space ratio3_2 overflow-hidden">
        <img class="img-fluid item-5" src="assets/images/svg/item5.svg" alt="item-5">
        <div class="container">
            <div class="title">
                <h2>Gói Esim Phổ Biến</h2>
                <div class="loader-line"></div>
                <div class="sub-title">
                    <p>Tìm các gói Esim được lựa chọn nhiều nhất.</p>
                </div>
            </div>
            <div class="row g-4">
                <?php
                    if(check_cache('home_phobien')){
                        $home_phobien = get_cache('home_phobien');
                        }else{
                        $simpb_cont = '';
                        $list_pro_pb=$db->where("p.product_phobien",1)->where("p.product_status",1)->get("products p",8);
                        if($db->count > 0){
                            foreach($list_pro_pb as $row){
                                $giathap = $giacao = 0;
                                $bienthe = $db->where('product_id',$row['product_id'])->orderBy('price','asc')->get('product_variations');
                                if($db->count > 0){
                                    $i=1;
                                    foreach($bienthe as $r_gia){
                                        if($i == 1){ $giathap = $r_gia['price'];}
                                        $giacao = $r_gia['price'];
                                        $i++;
                                    }
                                    $gia_thap=number_format($giathap,0,",",".").'&nbsp;&#8363; ';
                                    $gia_cao='&ndash; '.number_format($giacao,0,",",".").'&nbsp;&#8363; ';
                                    $giashow = $gia_thap.$gia_cao;
                                }
                                $simpb_cont.='<div class="col-xl-3 col-lg-4 col-sm-6">
                                <div class="vertical-product-box">';
                                
                                if($row['product_hot'] == 1){
                                    $simpb_cont.='<div class="seller-badge exclusive-badge">
                                    <img class="img-fluid badge" src="assets/images/svg/crown.svg" alt="medal">
                                    <h6>Bán Chạy</h6>
                                    </div>';
                                }
                                if($row['product_hotthang'] == 1){
                                    $simpb_cont.='<div class="seller-badge">
                                    <img class="img-fluid badge" src="assets/images/svg/medal-fill.svg" alt="medal">
                                    <h6>Giới hạn</h6>
                                    </div>
                                    ';
                                }
                                
                                $simpb_cont.='<div class="vertical-product-box-img">
                                <a href="'.$row['product_url'].'">
                                <img class="product-img-top w-100 bg-img" src="'.$row['product_thumb'].'"
                                alt="vp1">
                                </a>
                                <div class="offers">
                                <h6></h6>
                                <div class="d-flex align-items-center justify-content-between">
                                </div>
                                </div>
                                </div>
                                <div class="vertical-product-body">
                                <div class="d-flex align-items-center justify-content-between mt-sm-3 mt-2">
                                <a href="'.$row['product_url'].'">
                                <h4 class="vertical-product-title">'.catduoi($row['product_name'],140,1).'</h4>
                                </a>
                                <h6 class="rating-star">
                                <span class="star"><i class="ri-star-s-fill"></i></span>'.$row['product_diemrate'].'
                                </h6>
                                </div>
                                <h5 class="product-items">'.catduoi($row['product_description'],100,1).'</h5>
                                <div
                                class="location-distance d-flex align-items-center justify-content-between pt-sm-3 pt-2">
                                <h5 class="place"><a href="'.$danhmuc['cat_url'].'">'.$danhmuc['cat_name'].'</a></h5>
                                <ul class="distance">
                                <li><i class="ri-price-tag-3-fill icon"></i>Từ '.$gia_thap.'</li>
                                </ul>
                                </div>
                                </div>
                                </div>
                                </div>';
                            }
                        }
                        $home_phobien = get_cache('home_phobien',$simpb_cont);
                    }
                    echo  $home_phobien;
                ?>
            </div>
        </div>
    </section>
    
    
    
    <?php
        if(check_cache('home_danhmuc')){
            $home_danhmuc = get_cache('home_danhmuc');
            }else{
            $get_trangchu = $db->where('cat_trangchu','true')->get('cat_product'); 
            $section_trangchu = '';
            if($db->count > 0){
                forEach($get_trangchu as $section){
                    $section_trangchu .= '<section class="restaurant-list section-b-space banner-section ratio3_2">
                    <div class="container">
                    <div class="title restaurant-title w-border pb-0">
                    <h2>'.$section['cat_name'].'</h2>
                    <div class="loader-line"></div>
                    <ul class="nav nav-pills restaurant-tab tab-style2 w-100 border-0 m-0" id="Tab" role="tablist">';
                    $get_noibat = $db->where('cat_parent',$section['cat_id'])->get('cat_product',5);
                    $simnb_tab=$simnb_cont='';$inb=1;
                    if($db->count > 0){
                        forEach($get_noibat as $danhmuc){
                            if($inb == 1){$css_nbt=' active';$css_nbc=' show active';}else{$css_nbt='';$css_nbc='';}
                            $simnb_tab.='<li class="nav-item" role="presentation"><button class="nav-link'.$css_nbt.'" id="pill-delivery-tab" data-bs-toggle="pill" data-bs-target="#snbht'.$danhmuc['cat_id'].'">'.$danhmuc['cat_name'].'</button></li>';
                            $simnb_cont.='<div class="tab-pane fade.'.$css_nbc.'" id="snbht'.$danhmuc['cat_id'].'">
                            <div class="row g-lg-4 g-3">';
                            $list_pro_nb=$db->orWhere("p.product_search", '%\"'.$danhmuc['cat_id'].'\"%', 'like')->where("p.product_status",1)->get("products p",8);
                            if($db->count > 0){
                                foreach($list_pro_nb as $row){
                                    $giathap = $giacao = 0;
                                    $bienthe = $db->where('product_id',$row['product_id'])->orderBy('price','asc')->get('product_variations');
                                    if($db->count > 0){
                                        $i=1;
                                        foreach($bienthe as $r_gia){
                                            if($i == 1){ $giathap = $r_gia['price'];}
                                            $giacao = $r_gia['price'];
                                            $i++;
                                        }
                                        $gia_thap=number_format($giathap,0,",",".").'&nbsp;&#8363; ';
                                        $gia_cao='&ndash; '.number_format($giacao,0,",",".").'&nbsp;&#8363; ';
                                        $giashow = $gia_thap.$gia_cao;
                                    }
                                    $simnb_cont.='<div class="col-xl-3 col-lg-4 col-sm-6">
                                    <div class="vertical-product-box">';
                                    
                                    if($row['product_hot'] == 1){
                                        $simnb_cont.='<div class="seller-badge exclusive-badge">
                                        <img class="img-fluid badge" src="assets/images/svg/crown.svg" alt="medal">
                                        <h6>Bán Chạy</h6>
                                        </div>';
                                    }
                                    if($row['product_hotthang'] == 1){
                                        $simnb_cont.='<div class="seller-badge">
                                        <img class="img-fluid badge" src="assets/images/svg/medal-fill.svg" alt="medal">
                                        <h6>Giới hạn</h6>
                                        </div>
                                        ';
                                    }
                                    
                                    $simnb_cont.='<div class="vertical-product-box-img">
                                    <a href="'.$row['product_url'].'">
                                    <img class="product-img-top w-100 bg-img" src="'.$row['product_thumb'].'"
                                    alt="vp1">
                                    </a>
                                    <div class="offers">
                                    <h6></h6>
                                    <div class="d-flex align-items-center justify-content-between">
                                    </div>
                                    </div>
                                    </div>
                                    <div class="vertical-product-body">
                                    <div class="d-flex align-items-center justify-content-between mt-sm-3 mt-2">
                                    <a href="'.$row['product_url'].'">
                                    <h4 class="vertical-product-title">'.catduoi($row['product_name'],140,1).'</h4>
                                    </a>
                                    <h6 class="rating-star">
                                    <span class="star"><i class="ri-star-s-fill"></i></span>'.$row['product_diemrate'].'
                                    </h6>
                                    </div>
                                    <h5 class="product-items">'.catduoi($row['product_description'],100,1).'</h5>
                                    <div
                                    class="location-distance d-flex align-items-center justify-content-between pt-sm-3 pt-2">
                                    <h5 class="place"><a href="'.$danhmuc['cat_url'].'">'.$danhmuc['cat_name'].'</a></h5>
                                    <ul class="distance">
                                    <li><i class="ri-price-tag-3-fill icon"></i>Từ '.$gia_thap.'</li>
                                    </ul>
                                    </div>
                                    </div>
                                    </div>
                                    </div>';
                                }
                            }
                            $simnb_cont.='<div class="text-center">
                    <button id="load-more" class="btn btn-light border mt-2" onclick="document.location=\''.$danhmuc['cat_url'].'\';return false;">Xem thêm <strong>'.$danhmuc['cat_name'].'</strong> nổi bật</button>
                </div>
                            </div>
                            </div>';
                            $inb++;
                        } 
                    }
                    
                    $section_trangchu .= $simnb_tab.'</ul>
                    </div>
                    <div class="tab-content restaurant-content" id="TabContent">'.$simnb_cont.'</div>
                    </div>
                    </section>';
                    
                }
                
            }
            
            $home_danhmuc = get_cache('home_danhmuc',$section_trangchu);
        }
        echo $home_danhmuc;
    ?>
    
    
    <!-- Tab Thiết Bị -->
    <section class="py-5" style="background: linear-gradient(to right, #fff, #f5f2ff);">
        <div class="container">
            <div class="row align-items-center">
                <!-- Nội dung tabs -->
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-3">
                        Điện thoại của tôi có <span style="color: #EA5626;">hỗ trợ eSIM</span> không?
                    </h2>
                    <p class="text-muted mb-4">
                        Hơn 200 thiết bị hỗ trợ eSIM. Tra cứu xem thiết bị của bạn có tương thích với eSIM không.
                    </p>
                    
                    <!-- Tabs nav -->
                    <ul class="nav nav-tabs mb-3" id="esimTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="apple-tab" data-bs-toggle="tab" data-bs-target="#apple" type="button" role="tab">Apple</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="samsung-tab" data-bs-toggle="tab" data-bs-target="#samsung" type="button" role="tab">Samsung</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pixel-tab" data-bs-toggle="tab" data-bs-target="#pixel" type="button" role="tab">Google Pixel</button>
                        </li>
                    </ul>
                    
                    <!-- Tabs content -->
                    <div class="tab-content" id="esimTabContent">
                        <!-- Apple tab -->
                        <div class="tab-pane fade show active" id="apple" role="tabpanel">
                            <div class="row">
                                <div class="col-sm-6">
                                    <ul class="list-unstyled">
                                        <li><i class="ri-check-line text-success me-1"></i> iPhone 16, 16 Pro, 16 Pro Max</li>
                                        <li><i class="ri-check-line text-success me-1"></i> iPhone 15, 15 Pro, 15 Pro Max</li>
                                        <li><i class="ri-check-line text-success me-1"></i> iPhone 14, 13, 12, 11 series</li>
                                        <li><i class="ri-check-line text-success me-1"></i> iPhone XS, XR, SE (2020, 2022)</li>
                                    </ul>
                                </div>
                                <div class="col-sm-6">
                                    <ul class="list-unstyled">
                                        <li><i class="ri-check-line text-success me-1"></i> iPad Pro, iPad Air, iPad Mini</li>
                                        <li><i class="ri-check-line text-success me-1"></i> Apple Watch series 3 – 9</li>
                                        <li><i class="ri-check-line text-success me-1"></i> Apple Watch Ultra</li>
                                        <li><i class="ri-check-line text-success me-1"></i> Apple Watch Ultra 2</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Samsung tab -->
                        <div class="tab-pane fade" id="samsung" role="tabpanel">
                            <div class="row">
                                <div class="col-sm-6">
                                    <ul class="list-unstyled">
                                        <li><i class="ri-check-line text-success me-1"></i> Galaxy S20 / S21 / S22 / S23 series</li>
                                        <li><i class="ri-check-line text-success me-1"></i> Galaxy Note 20 / Note 20 Ultra</li>
                                    </ul>
                                </div>
                                <div class="col-sm-6">
                                    <ul class="list-unstyled">
                                        <li><i class="ri-check-line text-success me-1"></i> Galaxy Z Flip / Fold series</li>
                                        <li><i class="ri-check-line text-success me-1"></i> Galaxy Watch 4 / 5 (LTE)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Google Pixel tab -->
                        <div class="tab-pane fade" id="pixel" role="tabpanel">
                            <div class="row">
                                <div class="col-sm-6">
                                    <ul class="list-unstyled">
                                        <li><i class="ri-check-line text-success me-1"></i> Pixel 3, 4, 5, 6, 7, 8 series</li>
                                        <li><i class="ri-check-line text-success me-1"></i> Pixel a-series (3a – 7a)</li>
                                    </ul>
                                </div>
                                <div class="col-sm-6">
                                    <ul class="list-unstyled">
                                        <li><i class="ri-check-line text-success me-1"></i> Pixel Watch LTE</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Ghi chú -->
                    <a href="#" class="text-dfa fw-bold mt-3 d-inline-block">Xem tất cả thiết bị</a>
                    <p class="text-muted mt-2 small">
                        *** Các thiết bị không tương thích gồm: iPhone từ Trung Quốc đại lục, Hồng Kông và Macao (ngoại trừ iPhone 13 mini, SE 2020...)
                    </p>
                </div>
                
                <!-- Ảnh minh hoạ bên phải -->
                <div class="col-lg-4 text-center mt-4 mt-lg-0">
                    <img src="assets/images/hotro.webp" alt="Thiết bị eSIM" class="img-fluid" style="max-width: 280px;">
                </div>
            </div>
        </div>
    </section>
    
    <!-- End Tab Thiết Bị -->    
    <!-- Banner Image section starts -->
    <section class="banner-section">
        <div class="container">
            <img src="assets/images/banner/banner6.jpg" class="img-fluid w-100" alt="banner" style="max-height:400px; object-fit:cover; border-radius:12px;">
        </div>
    </section>
    <!-- Banner Image section end -->
    
    <!-- Đánh Giá -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="fw-bold mb-4 text-center">
                <span style="color: #EA5626;">Khách hàng nói gì</span> về chúng tôi
            </h2>
            <div id="review-trigger" class="opacity-0 transition-opacity">
                <div id="review-list"></div>
                
                <div class="text-center">
                    <button id="load-more" class="btn btn-light border mt-2 d-none" disabled>
                        <span class="spinner-border spinner-border-sm me-1"></span> Đang tải thêm đánh giá...
                    </button>
                </div>
            </div>
        </div>
    </section>
    
    <style>
        .opacity-0 { opacity: 0; transition: opacity 0.6s ease-in-out; }
        .opacity-100 { opacity: 1; }
    </style>

    <script>
        const reviews = [
        <?php
            $list_rate = $db->where('rate',4,'>=')->orderBy('rand()')->join('products','comment.item_id = products.product_id')->get('comment',10);
            $list_cm='';
            if($db->count > 0){
                foreach($list_rate as $cmv){
                    $contentx = str_replace(["\r", "\n"], ['', '<br>'], $cmv['content']);
                    $contentx = str_replace("'", "", nl2br($contentx));
                    $contentx = addslashes($contentx);
                    $html_p = " <a style=\'color: #EA5626;font-weight: normal;\' target=\'_blank\' href=\'".$cmv['product_url']."\'> (".$cmv['product_name'].")</a>";
                    $list_cm.="{ name: '".$cmv['user_name']."', initial: '".strtoupper(substr(bodaunao($cmv['user_name']),0,1))."', time: '".date('d/m/Y H:i',$cmv['time'])."', stars: ".$cmv['rate'].", content: '".strip_tags($contentx)."', link: '".$html_p."' },";
                }
            }
            echo substr($list_cm, 0, -1);
        ?>];
        
        let index = 0;
        const listEl = document.getElementById('review-list');
        const loadMoreBtn = document.getElementById('load-more');
        
        function renderStars(count) {
            return Array.from({ length: count }, () => '&#9733;').join(' ') + Array.from({ length: 5 - count }, () => '&#9734;').join(' ');
        }
        
        function showNextReview() {
            if (index >= reviews.length) return;
            const r = reviews[index];
            const html = `
            <div class="bg-white p-4 mb-4 rounded shadow-sm">
            <div class="d-flex align-items-center mb-2">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-weight: bold;">
            ${r.initial}
        </div>
        <div class="ms-3">
            <div class="fw-bold">${r.name} <span>${r.link}</span></div>
            <div class="small text-muted">${r.time} <!--span class="badge bg-secondary ms-1">MỚI</span--></div>
        </div>
    </div>
    <div class="text-warning mb-2">
        ${renderStars(r.stars)}
    </div>
    <p class="mb-0">${r.content}</p>
</div>
`;
listEl.insertAdjacentHTML('beforeend', html);
index++;
if (index < reviews.length) {
setTimeout(showNextReview, 100);
} else {
loadMoreBtn.innerHTML = 'Còn nhiều đánh giá khác';
}
}

function startReviewScroll() {
showNextReview();
}

const reviewBlock = document.getElementById('review-trigger');
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
    if (entry.isIntersecting) {
    reviewBlock.classList.add('opacity-100');
    reviewBlock.classList.remove('opacity-0');
    startReviewScroll();
    observer.unobserve(entry.target);
    }
    });
    }, {
    threshold: 0.3
    });
    
    observer.observe(reviewBlock);
</script>

<!-- Đánh Giá -->

<!-- Tin Tức section starts -->
<section class="restaurant-list section-b-space banner-section ratio3_2">
    <div class="container">
        <div class="title restaurant-title w-border pb-0">
            <h2>Tin Tức Công Nghệ Mới Nhất</h2>
            <div class="loader-line"></div>
            <ul class="nav nav-pills restaurant-tab tab-style2 w-100 border-0 m-0" id="NewsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pill-technews-tab" data-bs-toggle="pill"
                    data-bs-target="#technews-tab">
                        Công Nghệ
                    </button>
                </li>
            </ul>
        </div>
        <div class="tab-content restaurant-content" id="NewsTabContent">
            <div class="tab-pane fade show active" id="technews-tab">
                <div class="row g-lg-4 g-3">
                    <?php
                        $pro_list = $db->join('cat_news','cat_news.cat_id = news.tintuc_cat')->orderBy("tintuc_id","desc")->get("news", 8);
                        $html1=$html2=$html3=$html4='';$i=0;
                        if ($db->count > 0){
                            foreach ($pro_list as $tin){
                                echo'<div class="col-xl-4 col-lg-4 col-sm-6">
                                <div class="vertical-product-box">
                                <div class="vertical-product-box-img">
                                <a href="'.$tin['tintuc_url'].'">
                                <img class="product-img-top w-100 bg-img" src="'.$tin['tintuc_thumb'].'"
                                alt="news1">
                                </a>
                                <div class="offers">
                                <h6></h6>
                                <div class="d-flex align-items-center justify-content-between">
                                <!--h4>Mới</h4-->
                                </div>
                                </div>
                                </div>
                                <div class="vertical-product-body">
                                <div class="d-flex align-items-center justify-content-between mt-sm-3 mt-2">
                                <a href="'.$tin['tintuc_url'].'">
                                <h4 class="vertical-product-title">'.$tin['tintuc_name_vn'].'</h4>
                                </a>
                                
                                </div>
                                <h5 class="product-items">'.$tin['tintuc_desc_vn'].'</h5>
                                <div
                                class="location-distance d-flex align-items-center justify-content-between pt-sm-3 pt-2">
                                <h5 class="place">'.$tin['cat_name'].'</h5>
                                <ul class="distance">
                            <!--li><i class="ri-calendar-event-fill icon"></i>'.date('d-M-Y',$tin['tintuc_time']).'</li-->
                            </ul>
                            </div>
                            </div>
                            </div>
                            </div>';
                            }
                            }
                            ?>
                            
                            <!-- Có thể nhân bản thêm các item tin tức tương tự ở đây -->
                            
                            </div>
                            </div>
                            </div>
                            </div>
                            </section>
                            <!-- Tin Tức section end -->
                                                        