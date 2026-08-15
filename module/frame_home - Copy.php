<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Lấy giá sản phẩm từ trang web WooCommerce của bạn
        var productPriceElement = document.querySelector('.woocommerce-Price-amount.amount'); // Thay thế bằng id thực tế của phần tử chứa giá sản phẩm
        
        // Kiểm tra xem phần tử giá sản phẩm có tồn tại không
        if (productPriceElement) {
            // Lắng nghe sự kiện lướt trang
            window.addEventListener("scroll", function() {
                var fixedPrice = document.getElementById("fixedPrice");
                var productPrice = document.getElementById("productPrice");
                
                // Lấy vị trí của phần tử giá sản phẩm
                var rect = productPriceElement.getBoundingClientRect();
                
                // Kiểm tra xem phần tử giá sản phẩm có nằm trong tầm nhìn không
                if (rect.top <= 0) {
                    fixedPrice.style.display = "block";
                    productPrice.textContent = productPriceElement.textContent;
                    } else {
                    fixedPrice.style.display = "none";
                }
            });
        }
    });
</script>

<div class='videos'>
    <div class='card'>
        <div class="closex">
            <div class="trailerdivbox">
                <div class="videoWrapper"></div>
            </div>
        </div>
    </div>
</div>
<div id="content" role="main" class="content-area">
    <section class="section home-body" id="section_54948967">
        <div class="bg section-bg fill bg-fill  bg-loaded" >
        </div>
        <div class="section-content relative">
            <div class="row row-small hide-for-medium"  id="row-237990638">
                <div id="col-563989133" class="col home-col-blank hide-for-medium medium-3 small-12 large-3"  >
                    <div class="col-inner"  >
                    </div>
                </div>
                <div id="col-1382794851" class="col home-col-left medium-6 small-12 large-6"  >
                    <div class="col-inner"  >
                        <div class="wbcslider_tgdd slider-wrapper relative " id="wbcslider-514175405" style="background-color:#fff;">
                            <div class="wbcslider-main slider slider-nav-simple slider-nav-large slider-nav-light slider-style-normal slider-show-nav"
                            data-flickity-options='{
                            "cellAlign": "center",
                            "imagesLoaded": true,
                            "lazyLoad": 1,
                            "freeScroll": false,
                            "wrapAround": true,
                            "autoPlay": false,
                            "pauseAutoPlayOnHover" : true,
                            "prevNextButtons": true,
                            "contain" : true,
                            "adaptiveHeight" : true,
                            "dragThreshold" : 5,
                            "percentPosition": true,
                            "pageDots": false,
                            "rightToLeft": false,
                            "draggable": true,
                            "selectedAttraction": 0.1,
                            "parallax" : 0,
                            "friction": 0.6        }'
                            >
                                <?php
                                    $nvcarr = Array ("banner_name", "banner_thumb", "banner_url","banner_text1","banner_text2");
                                    $banner_slide = $db->where ("banner_theloai", 9999999)->get ("banner", null, $nvcarr);
                                    $contenr='';
                                    if ($db->count > 0){
                                        $i=1;
                                        foreach ($banner_slide as $bn1) {
                                            echo' <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_163071233">
                                            <a class="'.$bn1['banner_url'].'" href="danh-muc-san-pham"  >
                                            <div class="img-inner image-cover dark" style="padding-top:300px;">
                                            <img width="690" height="300" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20690%20300%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$bn1['banner_thumb'].'" class="lazy-load attachment-original size-original" alt="" loading="lazy" srcset="" data-srcset="'.$bn1['banner_thumb'].' 690w, '.$bn1['banner_thumb'].' 500w" sizes="(max-width: 690px) 100vw, 690px" />						
                                            </div>
                                            <div class="hidden TextCaption">'.$bn1['banner_text1'].' <br />'.$bn1['banner_text2'].'</div>
                                            </a>
                                            <style>
                                            #image_163071233 {
                                            width: 100%;
                                            }
                                            @media (min-width:850px) {
                                            #image_163071233 {
                                            width: 100%;
                                            }
                                            }
                                            </style>
                                            </div>
                                            ';
                                        }
                                    }
                                ?>
                            </div>
                            <div class="loading-spin dark large centered"></div>
                            <div class=" carousel carousel-nav TextCaptions" data-flickity-options='{ "asNavFor": ".wbcslider-main", "contain": true, "pageDots": false }'></div>
                        </div>
                        <style media="screen">
                            .TextCaptions .flickity-slider{
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            }
                            .TextCaptions{
                            background: #F5F5F5;
                            position: absolute;
                            left: 0;
                            right: 0;
                            }
                            .TextCaptions .item{
                            margin: 0 !important;
                            padding: 0 !important;
                            height: 45px;
                            justify-content: center;
                            align-items: center;
                            display: flex;
                            text-align: center;
                            color: #666;
                            font-size: 15px;
                            line-height: 17px;
                            }
                            .TextCaptions .item::before {
                            background-color: #e5e5e5;
                            content: '';
                            height: 30px;
                            position: absolute;
                            top: calc(50% - 15px);
                            right: 0;
                            width: 1px;
                            }
                            .TextCaptions .item:last-child:before {
                            content: "";
                            background: none;
                            width: 0
                            }
                            .TextCaptions .item.is-nav-selected {
                            color: #000;
                            font-weight: 500;
                            }
                            .TextCaptions .item.is-nav-selected::after {
                            background-color: #FF2D38;
                            content: '';
                            left: 0;
                            height: 3px;
                            position: absolute;
                            top: 0;
                            width: 100%;
                            }
                            .dfhsabgf {
                            width: 100%;
                            display: inline-block;
                            font-size: 13px;
                            padding-left: 10px;
                            border-bottom: 1px solid #ddd;
                            line-height: 41px;
                            color: black;
                            }
                            .dfhsabgf a{
                            color: black;
                            }
                            .tin-cong-nghe-title {
                            min-height: 161px;
                            }
                        </style>
                        <!-- .ux-slider-wrapper -->
                    </div>
                </div>
                <div id="col-1058599684" class="col home-col-right hide-for-medium medium-3 small-12 large-3"  >
                    <div class="col-inner"  >
                        <div class="row row-collapse row-full-width"  id="row-633651648">
                            <div id="col-1724943004" class="col small-12 large-12"  >
                                <div class="col-inner" style="background-color:rgb(255, 255, 255);" >
                                    <div  class="tin-cong-nghe-title">
                                        <?php 
											$menu1= $db->orderby('cat_stt','asc')->where('cat_parent',8)->get('menus');
                                            $i=1;
											if($db->count > 0){
												foreach($menu1 as $menu){
                                                    if($i==1){
                                                        echo' <h3><a href="'.$menu['cat_url'].'">'.$menu['cat_name'].'</a></h3>';
                                                        }else{
                                                        echo' <div class="dfhsabgf"><a href="'.$menu['cat_url'].'">'.$menu['cat_name'].'</a></div>';
                                                    }
                                                    $i++;
                                                }
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div id="col-217566660" class="col small-12 large-12"  >
                                <div class="col-inner"  >
                                    <div class="video-button-wrapper" style="font-size:221%"><a href="javascript:;" class="button icon circle is-outline is-xlarge"><i class="icon-play" style="font-size:1.5em;"></i></a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row row-collapse banner-cate-box show-for-medium"  id="row-1742790781">
                <div id="col-1704543460" class="col banner-home-simple small-12 large-12"  >
                    <div class="col-inner text-center"  >
                        <div class="slider-wrapper relative" id="slider-196458405" >
                            <div class="slider slider-nav-dots-simple slider-nav-circle slider-nav-large slider-nav-light slider-style-normal"
                            data-flickity-options='{
                            "cellAlign": "center",
                            "imagesLoaded": true,
                            "lazyLoad": 1,
                            "freeScroll": false,
                            "wrapAround": true,
                            "autoPlay": 6000,
                            "pauseAutoPlayOnHover" : true,
                            "prevNextButtons": true,
                            "contain" : true,
                            "adaptiveHeight" : true,
                            "dragThreshold" : 10,
                            "percentPosition": true,
                            "pageDots": true,
                            "rightToLeft": false,
                            "draggable": true,
                            "selectedAttraction": 0.1,
                            "parallax" : 0,
                            "friction": 0.6        }'
                            >
                                <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1712012091">
                                    <a class="" href="/sim-du-lich-quoc-te"  >
                                        <div class="img-inner dark" >
                                            <img width="690" height="300" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20690%20300%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="uploads/Blue-And-White-Modern-Travel-Vlog-YouTube-Thumbnail.jpg" class="lazy-load attachment-original size-original" alt="" loading="lazy" srcset="" data-srcset="uploads/Blue-And-White-Modern-Travel-Vlog-YouTube-Thumbnail.jpg 690w, uploads/Blue-And-White-Modern-Travel-Vlog-YouTube-Thumbnail-500x217.jpg 500w" sizes="(max-width: 690px) 100vw, 690px" />						
                                        </div>
                                    </a>
                                    <style>
                                        #image_1712012091 {
                                        width: 100%;
                                        }
                                        @media (min-width:550px) {
                                        #image_1712012091 {
                                        width: 100%;
                                        }
                                        }
                                    </style>
                                </div>
                                <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_498383214">
                                    <a class="" href="/bo-phat-wifi-di-dong-3g-4g-5g"  >
                                        <div class="img-inner dark" >
                                            <img width="690" height="300" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20690%20300%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="uploads/wifi-690-300.jpg" class="lazy-load attachment-original size-original" alt="" loading="lazy" srcset="" data-srcset="uploads/wifi-690-300.jpg 690w, uploads/wifi-690-300-500x217.jpg 500w" sizes="(max-width: 690px) 100vw, 690px" />						
                                        </div>
                                    </a>
                                    <style>
                                        #image_498383214 {
                                        width: 100%;
                                        }
                                        @media (min-width:550px) {
                                        #image_498383214 {
                                        width: 100%;
                                        }
                                        }
                                    </style>
                                </div>
                                <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_646851398">
                                    <div class="img-inner dark" >
                                        <img width="690" height="300" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20690%20300%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="uploads/banner-home-left-2.png" class="lazy-load attachment-original size-original" alt="" loading="lazy" srcset="" data-srcset="uploads/banner-home-left-2.png 690w, uploads/banner-home-left-2-500x217.png 500w" sizes="(max-width: 690px) 100vw, 690px" />						
                                    </div>
                                    <style>
                                        #image_646851398 {
                                        width: 100%;
                                        }
                                        @media (min-width:550px) {
                                        #image_646851398 {
                                        width: 100%;
                                        }
                                        }
                                    </style>
                                </div>
                                <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1265291259">
                                    <div class="img-inner dark" >
                                        <img width="690" height="300" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20690%20300%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="uploads/banner-home-left-3.png" class="lazy-load attachment-original size-original" alt="" loading="lazy" srcset="" data-srcset="uploads/banner-home-left-3.png 690w, uploads/banner-home-left-3-500x217.png 500w" sizes="(max-width: 690px) 100vw, 690px" />						
                                    </div>
                                    <style>
                                        #image_1265291259 {
                                        width: 100%;
                                        }
                                        @media (min-width:550px) {
                                        #image_1265291259 {
                                        width: 100%;
                                        }
                                        }
                                    </style>
                                </div>
                                <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_471478767">
                                    <div class="img-inner dark" >
                                        <img width="690" height="300" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20690%20300%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="uploads/banner-home-left-4.png" class="lazy-load attachment-original size-original" alt="" loading="lazy" srcset="" data-srcset="uploads/banner-home-left-4.png 690w, uploads/banner-home-left-4-500x217.png 500w" sizes="(max-width: 690px) 100vw, 690px" />						
                                    </div>
                                    <style>
                                        #image_471478767 {
                                        width: 100%;
                                        }
                                        @media (min-width:550px) {
                                        #image_471478767 {
                                        width: 100%;
                                        }
                                        }
                                    </style>
                                </div>
                                <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_791685316">
                                    <div class="img-inner dark" >
                                        <img width="690" height="300" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20690%20300%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="uploads/banner-home-left-5.png" class="lazy-load attachment-original size-original" alt="" loading="lazy" srcset="" data-srcset="uploads/banner-home-left-5.png 690w, uploads/banner-home-left-5-500x217.png 500w" sizes="(max-width: 690px) 100vw, 690px" />						
                                    </div>
                                    <style>
                                        #image_791685316 {
                                        width: 100%;
                                        }
                                        @media (min-width:550px) {
                                        #image_791685316 {
                                        width: 100%;
                                        }
                                        }
                                    </style>
                                </div>
                            </div>
                            <div class="loading-spin dark large centered"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row row-collapse product-slider"  id="row-1941328317">
                <div id="col-1500054847" class="col small-12 large-12"  >
                    <div class="col-inner"  >
                        <div  class="title-product-slider">
                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_93753523">
                                <div class="img-inner dark" >
                                    <img width="1200" height="80" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201200%2080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="<?php echo @$cauhinh['cauhinh_salethang'];?>" class="lazy-load attachment-original size-original" alt="" loading="lazy" srcset="" data-srcset="<?php echo @$cauhinh['cauhinh_salethang'];?> 1200w, <?php echo @$cauhinh['cauhinh_salethang'];?> 1024w, <?php echo @$cauhinh['cauhinh_salethang'];?> 768w, <?php echo @$cauhinh['cauhinh_salethang'];?> 500w" sizes="(max-width: 1200px) 100vw, 1200px" />						
                                </div>
                                <style>
                                    #image_93753523 {
                                    width: 100%;
                                    }
                                </style>
                            </div>
                        </div>
                    </div> 
                    <style>
                        #col-1500054847 > .col-inner {
                        padding: 0 0px 0px 0px;
                        margin: 0 0px 0px 0px;
                        }
                    </style>
                </div>
                <div id="col-1228844482" class="col small-12 large-12"  >
                    <div class="col-inner" style="background-color:rgb(255, 255, 255);" >
                        <div class="is-border"
                        style="border-color:rgb(223, 39, 19);border-width:0px 10px 10px 10px;">
                        </div>
                        <div class="row  equalize-box hide-for-small large-columns-5 medium-columns-4 small-columns-2 row-small slider row-slider slider-nav-simple slider-nav-push"  data-flickity-options='{"imagesLoaded": true, "groupCells": "100%", "dragThreshold" : 5, "cellAlign": "left","wrapAround": true,"prevNextButtons": true,"percentPosition": true,"pageDots": false, "rightToLeft": false, "autoPlay" : false}'>
                            <?php
                                $pro_hot = $db->where("p.product_hotthang",1)->where("p.product_status",1)->get("products p", 8);
                                if ($db->count > 0){$v=1;
                                    foreach ($pro_hot as $row){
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
                                            }else{
                                            if($row['product_giaban']!=0){
                                                if($row['product_discount']!=0){
                                                    $discount=0;
                                                    if ($row['product_giaban'] > $row['product_discount']) {
                                                        $discount = ceil(100 - $row['product_discount'] * 100 / $row['product_giaban']);
                                                    }
                                                    $giashow = '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_discount'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>
                                                    <del><span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span></del>';
                                                    }else{
                                                    $giashow = '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>';
                                                }
                                                
                                                }else{
                                                $giashow = '<span class="woocommerce-Price-amount amount"><bdi>Liên hệ</bdi></span>';
                                            }
                                        }
                                        echo' <div class="col" >
                                        <div class="col-inner">
                                        <div class="badge-container absolute left top z-1">
                                        <div class="vi-sctv-sale-badge callout badge badge-circle">
                                        <div class="vi-sctv-sale-badge badge-inner secondary on-sale"><span class="vi-sctv-sale-badge onsale">-14%</span></div>
                                        </div>
                                        <div class="badge callout badge-circle">
                                        <div class="badge-inner callout-new-bg is-small new-bubble">video</div>
                                        </div>
                                        </div>
                                        <div class="product-small box has-hover box-normal box-text-bottom">
                                        <div class="box-image" >
                                        <div class="" >
                                        <a href="'.$row['product_url'].'" aria-label="'.$row['product_name'].'">
                                        <img width="500" height="500" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20500%20500%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$row['product_thumb'].'" class="lazy-load attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="" loading="lazy" srcset="" data-srcset="'.$row['product_thumb'].' 500w, '.$row['product_thumb'].' 100w, '.$row['product_thumb'].' 768w, '.$row['product_thumb'].' 800w" sizes="(max-width: 500px) 100vw, 500px" /></a>
                                        </div>
                                        <div class="image-tools top right show-on-hover">
                                        </div>
                                        <div class="image-tools grid-tools text-center hide-for-small bottom hover-slide-in show-on-hover">
                                        </div>
                                        </div>
                                        <div class="box-text text-left" >
                                        <div class="title-wrapper">
                                        <p class="name product-title woocommerce-loop-product__title"><a href="'.$row['product_url'].'" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">'.$row['product_name'].'</a></p>
                                        <div class="star-rating"><span style="width:'.$row['product_rate'].'%"></span></div>
                                        </div>
                                        <div class="price-wrapper">
                                        <span class="price"><span class="vi-sctv-price"><span class="woocommerce-Price-amount amount"><bdi>'.$giashow.'</bdi></span></span></span>
                                        </div>
                                        </div>
                                        </div>
                                        </div>
                                        </div>';
                                    }
                                }
                                
                            ?>
                        </div>
                        <?php if(1==1){?>
                            <div class="row"  id="row-545071341">
                                <div id="col-518429576" class="col medium-6 small-12 large-6"  >
                                    <div class="col-inner"  >
                                        <div class="video video-fit mb" style="padding-top:56.25%;">
                                            <p><?php echo @stripslashes($cauhinh['cauhinh_videohome1']);?></p>
                                        </div>
                                    </div>
                                </div>
                                <div id="col-253194095" class="col medium-6 small-12 large-6"  >
                                    <div class="col-inner"  >
                                        <div class="video video-fit mb hide-for-small" style="padding-top:56.25%;">
                                            <p><?php echo @stripslashes($cauhinh['cauhinh_videohome2']);?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php }?>
                    </div>
                    <style>
                        #col-1228844482 > .col-inner {
                        margin: -1px 0px 10px 0px;
                        }
                    </style>
                </div>
            </div>
            <div class="row row-collapse block-product-home"  id="row-1883076633">
                <div id="col-1716845274" class="col small-12 large-12"  >
                    <div class="col-inner"  >
                                <div  class="title-product-slider">
                                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_93753523">
                                        <div class="img-inner dark" >
                                            <img width="1200" height="80" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201200%2080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="<?php echo @$cauhinh['cauhinh_salengay'];?>" class="lazy-load attachment-original size-original" alt="" loading="lazy" srcset="" data-srcset="<?php echo @$cauhinh['cauhinh_salengay'];?> 1200w, <?php echo @$cauhinh['cauhinh_salengay'];?> 1024w, <?php echo @$cauhinh['cauhinh_salengay'];?> 768w, <?php echo @$cauhinh['cauhinh_salengay'];?> 500w" sizes="(max-width: 1200px) 100vw, 1200px" />						
                                        </div>
                                        <style>
                                            #image_93753523 {
                                            width: 100%;
                                            }
                                        </style>
                                    </div>
                                </div>
                            <style>
                                #col-1500054847 > .col-inner {
                                padding: 0 0px 0px 0px;
                                margin: 0 0px 0px 0px;
                                }
                            </style>
                        <div style="    padding-top: 11px;" class="row  equalize-box large-columns-5 medium-columns-4 small-columns-2 row-small slider row-slider slider-nav-circle slider-nav-push"  data-flickity-options='{"imagesLoaded": true, "groupCells": "100%", "dragThreshold" : 5, "cellAlign": "left","wrapAround": true,"prevNextButtons": true,"percentPosition": true,"pageDots": true, "rightToLeft": false, "autoPlay" : 2000}'>
                            <?php
                                $pro_hot = $db->where("p.product_hot",1)->where("p.product_status",1)->get("products p", 8);
                                if ($db->count > 0){$v=1;
                                    foreach ($pro_hot as $row){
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
                                            }else{
                                            if($row['product_giaban']!=0){
                                                if($row['product_discount']!=0){
                                                    $discount=0;
                                                    if ($row['product_giaban'] > $row['product_discount']) {
                                                        $discount = ceil(100 - $row['product_discount'] * 100 / $row['product_giaban']);
                                                    }
                                                    $giashow = '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_discount'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>
                                                    <del><span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span></del>';
                                                    }else{
                                                    $giashow = '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>';
                                                }
                                                
                                                }else{
                                                $giashow = '<span class="woocommerce-Price-amount amount"><bdi>Liên hệ</bdi></span>';
                                            }
                                        }
                                        echo' <div class="col" data-animate="fadeInRight">
                                        <div class="col-inner">
                                        <div class="badge-container absolute left top z-1">
                                        <div class="vi-sctv-sale-badge callout badge badge-circle">
                                        <div class="vi-sctv-sale-badge badge-inner secondary on-sale"><span class="vi-sctv-sale-badge onsale">-10%</span></div>
                                        </div>
                                        </div>
                                        <div class="product-small box has-hover box-normal box-text-bottom">
                                        <div class="box-image">
                                        <div class="image-zoom image-cover" style="padding-top:100%;">
                                        <a href="'.$row['product_url'].'" aria-label="'.$row['product_name'].'">
                                        <img width="800" height="800" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20800%20800%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$row['product_thumb'].'" class="lazy-load attachment-medium size-medium" alt="" loading="lazy" srcset="" data-srcset="'.$row['product_thumb'].' 800w, u'.$row['product_thumb'].' 100w, '.$row['product_thumb'].' 768w, '.$row['product_thumb'].' 500w" sizes="(max-width: 800px) 100vw, 800px" />									</a>
                                        </div>
                                        <div class="image-tools top right show-on-hover">
                                        </div>
                                        <div class="image-tools grid-tools text-center hide-for-small bottom hover-slide-in show-on-hover">
                                        </div>
                                        </div>
                                        <div class="box-text text-center" style="padding:10px 10px 20px 10px;">
                                        <div class="title-wrapper">
                                        <p class="name product-title woocommerce-loop-product__title"><a href="'.$row['product_url'].'" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">'.$row['product_name'].'</a></p>
                                        <div class="star-rating"><span style="width:'.$row['product_rate'].'%"></span></div>
                                        </div>
                                        <div class="price-wrapper">
                                        <span class="price"><span class="vi-sctv-price"><span class="woocommerce-Price-amount amount"><bdi>'.$giashow.'</bdi></span></span></span>
                                        </div>
                                        <span class="label discount">FLASHSALE</span>							
                                        </div>
                                        </div>
                                        </div>
                                        </div>';
                                    }
                                }
                                
                            ?>
                        </div>
                    </div>
                    <style>
                        #col-1716845274 > .col-inner {
                        margin: 0 0px 0px 0px;
                        }
                    </style>
                </div>
                
                
                
                <?php 
                    $ncarr = Array ("cat_id", "cat_name", "cat_parent", "cat_url", "cat_code", "cat_icon");
                    $data_cat_product = $db->where('cat_status', 'true')->where('cat_parent', 0)->orderby('cat_stt','asc')->get ("cat_product", null, $ncarr);
                    if ($db->count > 0){
                        $i=1;
                        foreach ($data_cat_product as $cat_l1) {
                        ?>
                        <div id="col-1503724118" class="col small-12 large-12"  >
                            <div class="col-inner text-left" style="background-color:rgb(255, 255, 255);" >
                                <style>
                                    ul.wsgr-cats-list{list-style:none;margin:0;display:flex;border:1px solid #f3f3f3;border-bottom:0;font-size:13px}.home ul.wsgr-cats-list{border-right:0}li.wsgr-cats-item{margin:0!important;flex:1;text-align:center;display:flex;justify-content:center;align-items:center;min-height:40px;border-right:1px solid #f3f3f3;cursor:pointer}li.wsgr-cats-item:last-child{border-right:none}li.wsgr-cats-item.active{background:#cf1717;color:#fff;font-weight:600;border-color:#cf1717}
                                </style>
                                <div id="gap-935568147" class="gap-element clearfix" style="display:block; height:auto;">
                                    <style>
                                        #gap-935568147 {
                                        padding-top: 30px;
                                        }
                                    </style>
                                </div>
                                <div id="gap-436583393" class="gap-element clearfix" style="display:block; height:auto;">
                                    <style>
                                        #gap-436583393 {
                                        padding-top: 30px;
                                        }
                                    </style>
                                </div>
                                <div class="container section-title-container" >
                                    <h3 class="section-title section-title-bold-center"><b></b><span class="section-title-main" ><?php echo $cat_l1['cat_name'];?></span><b></b><a href="<?php echo $cat_l1['cat_url'];?>" target=""><i class="icon-angle-right" ></i></a></h3>
                                </div>
                                <div class="wsgr-cats-block" >
                                    <ul class="wsgr-cats-list">
                                        <?php $data_cat_product_level_2 = $db->where('cat_status', 'true')->orderby('cat_stt','asc')->where('cat_parent', $cat_l1['cat_id'])->get ("cat_product", null, $ncarr);
                                            if($db->count > 0)
                                            foreach ($data_cat_product_level_2 as $cat_l2) {
                                                echo' <li class="wsgr-cats-item" data-cate-id="'.$cat_l2['cat_id'].'"><span>'.$cat_l2['cat_name'].'</span></li>';
                                            }
                                            
                                        ?>
                                    </ul>
                                </div>
                                <!-- .section-title -->
                                <div class="row  equalize-box large-columns-5 medium-columns-4 small-columns-2 row-small">
                                    <?php
                                        $pro_hot = $db->where("p.product_cat",$cat_l1['cat_id'])->where("p.product_status",1)->get("products p", 8);
                                        if ($db->count > 0){$v=1;
                                            foreach ($pro_hot as $row){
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
                                                    }else{
                                                    if($row['product_giaban']!=0){
                                                        if($row['product_discount']!=0){
                                                            $discount=0;
                                                            if ($row['product_giaban'] > $row['product_discount']) {
                                                                $discount = ceil(100 - $row['product_discount'] * 100 / $row['product_giaban']);
                                                            }
                                                            $giashow = '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_discount'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>
                                                            <del><span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span></del>';
                                                            }else{
                                                            $giashow = '<span class="woocommerce-Price-amount amount"><bdi>'.number_format($row['product_giaban'],0,",",".").'&nbsp;<span class="woocommerce-Price-currencySymbol">&#8363;</span></bdi></span>';
                                                        }
                                                        
                                                        }else{
                                                        $giashow = '<span class="woocommerce-Price-amount amount"><bdi>Liên hệ</bdi></span>';
                                                    }
                                                }
                                                echo' <div class="product-small col has-hover product type-product post-3272 status-publish first instock product_cat-esim product_tag-esim-quoc-te product_tag-sim-du-lich-thai-lan has-post-thumbnail shipping-taxable purchasable product-type-variable vi-sctv-product" data-animate="fadeInRight">
                                                <div class="col-inner">
                                                <div class="badge-container absolute left top z-1">
                                                <div class="vi-sctv-sale-badge callout badge badge-circle">
                                                <div class="vi-sctv-sale-badge badge-inner secondary on-sale"><span class="vi-sctv-sale-badge onsale">-10%</span></div>
                                                </div>
                                                </div>
                                                <div class="product-small box has-hover box-normal box-text-bottom">
                                                <div class="box-image">
                                                <div class="image-none image-zoom image-cover" style="padding-top:100%;">
                                                <a href="'.$row['product_url'].'" aria-label="'.$row['product_name'].'">
                                                <img width="800" height="800" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20800%20800%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$row['product_thumb'].'" class="lazy-load attachment-medium size-medium" alt="" loading="lazy" srcset="" data-srcset="'.$row['product_thumb'].' 800w, u'.$row['product_thumb'].' 100w, '.$row['product_thumb'].' 768w, '.$row['product_thumb'].' 500w" sizes="(max-width: 800px) 100vw, 800px" />									</a>
                                                </div>
                                                <div class="image-tools top right show-on-hover">
                                                </div>
                                                <div class="image-tools grid-tools text-center hide-for-small bottom hover-slide-in show-on-hover">
                                                </div>
                                                </div>
                                                <div class="box-text text-center" style="padding:10px 10px 20px 10px;">
                                                <div class="title-wrapper">
                                                <p class="name product-title woocommerce-loop-product__title"><a href="'.$row['product_url'].'" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">'.$row['product_name'].'</a></p>
                                                <div class="star-rating"><span style="width:'.$row['product_rate'].'%"></span></div>
                                                </div>
                                                <div class="price-wrapper">
                                                <span class="price"><span class="vi-sctv-price"><span class="woocommerce-Price-amount amount"><bdi>'.$giashow.'</bdi></span></span></span>
                                                </div>						
                                                </div>
                                                </div>
                                                </div>
                                                </div>';
                                            }
                                        }
                                        
                                    ?></div>
                            </div>
                            <style>
                                #col-1503724118 > .col-inner {
                                margin: 0px 0px 10px 0px;
                                }
                            </style>
                        </div>
                        <?php 
                        }
                    }
                ?>       
                
                
                <script type="text/javascript">
                    $(document).ready(function(){var a=20,s=0,n="",t=new Array;$(".wsgr-cats-item").on("click",function(){$(this).parent(".wsgr-cats-list").children(".wsgr-cats-item").removeClass("active"),$(this).addClass("active"),async function(e=!0,o=!0,i,c){try{s=0;var r=new Array,d=i.toString();for(k=0;k<t.length;k++)r.push(t[k].id_result);if(r.includes(d)){for(l=0;l<t.length;l++)if(t[l].id_result==d){n=t[l].html,t[l].count-a,c.parents(".col-inner").children("div.row.equalize-box").html(n);break}}else $.ajax({type:"post",data:{action:"load_filtered_product",cat_id:i,id_result:d,orderby:"menu_order",pro_per_page:a,offset:s},dataType:"json",url:"ajax/",beforeSend:function(){o&&($("body").append('<div class="icon-loading"><span class="cswrap"><span class="csdot"></span><span class="csdot"></span><span class="csdot"></span></span></div>'),$("html").addClass("noscroll"))}}).done(function(s){$("body").find(".icon-loading").remove(),$("html").removeClass("noscroll"),t.push(s),n=s.html,s.count-a,1==e&&c.parents(".col-inner").children("div.row.equalize-box").html(n)}).fail(function(a,s,n){console.log(s+": "+n)})}catch(a){console.log(a)}}(!0,!0,$(this).data("cate-id"),$(this))}),$(".wsgr-cats-item:first-child").addClass("active")});
                </script>
            </div>
            <div class="row row-collapse"  id="row-820544295">
                <div id="col-729144000" class="col small-12 large-12"  >
                    <div class="col-inner"  >
                        <div class="slider-wrapper relative banner-body-slider" id="slider-1290031085" >
                            <div class="slider slider-nav-simple slider-nav-large slider-nav-dark slider-style-normal slider-show-nav"
                            data-flickity-options='{
                            "cellAlign": "center",
                            "freeScroll": false,
                            "wrapAround": true,
                            "autoPlay": 6000 }'
                            >
                                <?php
                                    $nvcarr = Array ("banner_name","banner_id", "banner_thumb", "banner_url","banner_text1","banner_text2");
                                    $banner_slide = $db->where ("banner_theloai", 9999994)->get ("banner", null, $nvcarr);
                                    $contenr='';
                                    if ($db->count > 0){
                                        $i=1;
                                        foreach ($banner_slide as $bn1) {
                                            echo'<div class="img has-hover image_1074987787 x md-x lg-x y md-y lg-y" id="image_'.$bn1['banner_id'].'1074987787">
                                            <div class="img-inner dark" >
                                            <a href="'.$bn1['banner_url'].'"><img width="640" height="280" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20640%20280%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$bn1['banner_thumb'].'" class="lazy-load attachment-large size-large" alt="" loading="lazy" srcset="" data-srcset="'.$bn1['banner_thumb'].' 640w, '.$bn1['banner_thumb'].' 500w" sizes="(max-width: 640px) 100vw, 640px" /></a>
                                            </div>
                                            </div>';
                                        }
                                    }
                                ?>
                                
                                <style>
                                    .image_1074987787 {
                                    width: 100%;
                                    }
                                </style>
                            </div>
                            <div class="loading-spin dark large centered"></div>
                        </div>
                    </div>
                    <style>
                        #col-729144000 > .col-inner {
                        margin: 0px 0px 10px 0px;
                        }
                    </style>
                </div>
            </div>
            <div class="row row-collapse block-news-home"  id="row-1884917770">
                <div id="col-777991490" class="col left-col medium-12 small-12 large-9"  >
                    <div class="col-inner"  >
                        <div class="img has-hover hide-for-medium x md-x lg-x y md-y lg-y" id="image_1368340257">
                            <div class="img-inner dark" >
                                <img width="895" height="64" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20895%2064%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="uploads/title-kinh-nghiem-hay.png" class="lazy-load attachment-original size-original" alt="" loading="lazy" srcset="" data-srcset="uploads/title-kinh-nghiem-hay.png 895w, uploads/title-kinh-nghiem-hay-768x55.png 768w, uploads/title-kinh-nghiem-hay-500x36.png 500w" sizes="(max-width: 895px) 100vw, 895px" />						
                            </div>
                            <style>
                                #image_1368340257 {
                                width: 100%;
                                }
                            </style>
                        </div>
                        <div class="img has-hover show-for-medium x md-x lg-x y md-y lg-y" id="image_1492859360">
                            <div class="img-inner dark" >
                                <img width="347" height="64" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20347%2064%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="uploads/title-kinh-nghiem-hay-mobile.png" class="lazy-load attachment-original size-original" alt="" loading="lazy" />						
                            </div>
                            <style>
                                #image_1492859360 {
                                width: 100%;
                                }
                            </style>
                        </div>
                        <div class="row row-collapse"  id="row-527208148">
                            <?php
                                $pro_list = $db->orderBy("tintuc_id","desc")->get("news", 6);
								$html1=$html2=$html3=$html4='';$i=0;
								if ($db->count > 0){
									foreach ($pro_list as $tin){
                                        if($i==0){
                                            echo'<div id="col-1852857489" class="col medium-12 small-12 large-8"  >
                                            <div class="col-inner"  >
                                            <div class="row large-columns-1 medium-columns- small-columns-1">
                                            <div class="col post-item" >
                                            <div class="col-inner">
                                            <a href="'.$tin['tintuc_url'].'" class="plain" title="'.$tin['tintuc_name_vn'].'">
                                            <div class="box box-default box-text-bottom box-blog-post has-hover">
                                            <div class="box-image" >
                                            <div class="image-cover" style="padding-top:56%;">
                                            <img width="800" height="450" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20800%20450%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$tin['tintuc_thumb'].'" class="lazy-load attachment-medium size-medium wp-post-image" alt="" loading="lazy" srcset="" data-srcset="'.$tin['tintuc_thumb'].' 800w, '.$tin['tintuc_thumb'].' 500w, '.$tin['tintuc_thumb'].' 768w" sizes="(max-width: 800px) 100vw, 800px" />
                                            </div>
                                            </div>
                                            <div class="box-text text-left" >
                                            <div class="box-text-inner blog-post-inner">
                                            <h5 class="post-title is-large ">'.$tin['tintuc_name_vn'].'</h5>
                                            <div class="is-divider"></div>
                                            </div>
                                            </div>
                                            </div>
                                            </a>
                                            </div>
                                            </div>
                                            </div>
                                            </div>
                                            </div>';
                                            $i++;
                                            }else{
                                            $html1.='
                                            <div class="col post-item" >
                                            <div class="col-inner">
                                            <a href="'.$tin['tintuc_url'].'" class="plain" title="Chính Sách Thanh Toán- Vận chuyển">
                                            <div class="box box-vertical box-text-bottom box-blog-post has-hover">
                                            <div class="box-image" style="width:40%;">
                                            <div class="image-cover" style="padding-top:56%;">
                                            <img class="lazy-load" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20100%20100%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$tin['tintuc_thumb'].'" alt="'.$tin['tintuc_name_vn'].'">
                                            </div>
                                            </div>
                                            <!-- .box-image -->
                                            <div class="box-text text-left" >
                                            <div class="box-text-inner blog-post-inner">
                                            <h5 class="post-title is-large ">'.$tin['tintuc_name_vn'].'</h5>
                                            <div class="is-divider"></div>
                                            </div>
                                            </div>
                                            </div>
                                            </a>
                                            </div>
                                            </div>
                                            ';
                                        }
                                    }
                                }
                                
                            ?>
                            
                            <div id="col-1650892121" class="col medium-12 small-12 large-4"  >
                                <div class="col-inner"  >
                                    <div class="row large-columns-1 medium-columns- small-columns-1">
                                        <?php echo $html1;?>
                                    </div>
                                </div>
                            </div>
                            <style>
                                #row-527208148 > .col > .col-inner {
                                background-color: rgb(255, 255, 255);
                                }
                            </style>
                        </div>
                    </div>
                    <style>
                        #col-777991490 > .col-inner {
                        padding: 0px 0px 0px 0px;
                        }
                        @media (min-width:550px) {
                        #col-777991490 > .col-inner {
                        padding: 0px 0px 0px 0px;
                        }
                        }
                        @media (min-width:850px) {
                        #col-777991490 > .col-inner {
                        padding: 0px 8px 0px 0px;
                        }
                        }
                    </style>
                </div>
                <div id="col-2073408286" class="col right-col medium-12 small-12 large-3"  >
                    <div class="col-inner"  >
                        <div class="img has-hover hide-for-medium x md-x lg-x y md-y lg-y" id="image_455897591">
                            <div class="img-inner image-cover dark" style="padding-top:64px;">
                                <img width="295" height="64" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20295%2064%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="uploads/titel-VAOBEP.png" class="lazy-load attachment-original size-original" alt="" loading="lazy" />						
                            </div>
                            <style>
                                #image_455897591 {
                                width: 100%;
                                }
                            </style>
                        </div>
                        <div class="img has-hover show-for-medium x md-x lg-x y md-y lg-y" id="image_426799120">
                            <div class="img-inner dark" >
                                <img width="295" height="64" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20295%2064%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="uploads/titel-VAOBEP.png" class="lazy-load attachment-original size-original" alt="" loading="lazy" />						
                            </div>
                            <style>
                                #image_426799120 {
                                width: 100%;
                                }
                            </style>
                        </div>
                        <?php
                            $pro_list = $db->where("tintuc_cat",9)->orderBy("tintuc_id","desc")->get("news", 2);
                            $html1=$html2=$html3=$html4='';$i=0;
                            if ($db->count > 0){
                                foreach ($pro_list as $tin){
                                    if($i==0){
                                        echo'<div class="row large-columns-1 medium-columns- small-columns-1 row-collapse">
                                        <div class="col post-item" >
                                        <div class="col-inner">
                                        <a href="'.$tin['tintuc_url'].'" class="plain" title="'.$tin['tintuc_name_vn'].'">
                                        <div class="box box-default box-text-bottom box-blog-post has-hover">
                                        <div class="box-image" style="border-radius:2%;">
                                        <div class="image-cover" style="padding-top:75%;">
                                        <img width="800" height="450" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20800%20450%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$tin['tintuc_thumb'].'"" class="lazy-load attachment-medium size-medium wp-post-image" alt="" loading="lazy" srcset="" data-srcset="'.$tin['tintuc_thumb'].'" 800w, '.$tin['tintuc_thumb'].'" 500w, '.$tin['tintuc_thumb'].'" 768w" sizes="(max-width: 800px) 100vw, 800px" />
                                        </div>
                                        </div>
                                        <div class="box-text text-left" style="background-color:rgb(255, 255, 255);">
                                        <div class="box-text-inner blog-post-inner">
                                        <h5 class="post-title is-large ">'.$tin['tintuc_name_vn'].'</h5>
                                        <div class="post-meta is-small op-8">09/12/2020</div>
                                        <div class="is-divider"></div>
                                        </div>
                                        </div>
                                        </div>
                                        </a>
                                        </div>
                                        </div>
                                        </div>';
                                        $i++;
                                        }else{
                                        $html1.='
                                        <div class="col-inner">
                                        <a href="'.$tin['tintuc_url'].'" class="plain" title="'.$tin['tintuc_name_vn'].'">
                                        <div class="box box-vertical box-text-bottom box-blog-post has-hover">
                                        <div class="box-image" style="border-radius:4%;width:30%;">
                                        <div class="image-cover" style="padding-top:100%;">
                                        <img class="lazy-load" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20100%20100%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$tin['tintuc_thumb'].'"" alt="'.$tin['tintuc_name_vn'].'">
                                        </div>
                                        </div>
                                        <!-- .box-image -->
                                        <div class="box-text text-left" >
                                        <div class="box-text-inner blog-post-inner">
                                        <h5 class="post-title is-large ">'.$tin['tintuc_name_vn'].'</h5>
                                        <div class="is-divider"></div>
                                        </div>
                                        </div>
                                        </div>
                                        </a>
                                        </div>
                                        
                                        
                                        <div class="col post-item" >
                                        <div class="col-inner">
                                        <a href="'.$tin['tintuc_url'].'" class="plain" title="Chính Sách Thanh Toán- Vận chuyển">
                                        <div class="box box-vertical box-text-bottom box-blog-post has-hover">
                                        <div class="box-image" style="width:40%;">
                                        <div class="image-cover" style="padding-top:56%;">
                                        <img class="lazy-load" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20100%20100%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$tin['tintuc_thumb'].'" alt="'.$tin['tintuc_name_vn'].'">
                                        </div>
                                        </div>
                                        <!-- .box-image -->
                                        <div class="box-text text-left" >
                                        <div class="box-text-inner blog-post-inner">
                                        <h5 class="post-title is-large ">'.$tin['tintuc_name_vn'].'</h5>
                                        <div class="is-divider"></div>
                                        </div>
                                        </div>
                                        </div>
                                        </a>
                                        </div>
                                        </div>
                                        ';
                                    }
                                }
                            }
                            
                        ?>
                        
                        <div class="row large-columns-1 medium-columns- small-columns-1 row-collapse">
                            <div class="col post-item" ><?php echo  $html1;?> </div>
                        </div>
                    </div>
                    <style>
                        #col-2073408286 > .col-inner {
                        padding: 0 0px 0px 0px;
                        }
                    </style>
                </div>
            </div>
        </div>
        <style>
            #section_54948967 {
            padding-top: 10px;
            padding-bottom: 10px;
            }
            #section_54948967 .ux-shape-divider--top svg {
            height: 150px;
            --divider-top-width: 100%;
            }
            #section_54948967 .ux-shape-divider--bottom svg {
            height: 150px;
            --divider-width: 100%;
            }
        </style>
    </section>
</div>                                                                                