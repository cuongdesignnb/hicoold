<div class="shop-page-title category-page-title page-title ">
    <div class="page-title-inner flex-row  medium-flex-wrap container">
        <div class="flex-grow medium-text-center">
            <div class="is-medium">
                <nav class="woocommerce-breadcrumb breadcrumbs ">
                    <a href="/">Trang chủ /</a> <a href="<?php echo full_path();?>"><?php echo $cate['cat_name'];?></a>
                </nav>
            </div>
            <div class="category-filtering category-filter-row">
                
                <div class="inline-block">
                </div>
            </div>
            </div> <style>
            .mega-sub-menuz{list-style: none;}
            .mega-sub-menuz li{    width: max-content;
            float: left;
            border: 1px solid #ddd;
            margin: 5px;
            padding: 3px 8px;
            background: #fff;
            color: #666;
            border-radius: 7px;}
            .mega-sub-menuz li a{color: #666;}
            .category-page-row .equalize-box>.col:hover {
            box-shadow: 5px 5px 5px #ddd;
            }
            .category-page-row .equalize-box>.col {
            border-radius: 15px;
            }
        </style>
        <div class="flex-col medium-text-center">
            <p class="woocommerce-result-count hide-for-medium">
            </p>
            <!-- <form class="woocommerce-ordering 123" method="get">
                <select name="orderby" class="orderby" aria-label="">
                <option value="" ></option>
                </select>
                <input type="hidden" name="paged" value="1" />
            </form> -->
        </div>
    </div>
</div>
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
                    if(fixedPrice){
                        fixedPrice.style.display = "block";
                        
                    productPrice.textContent = productPriceElement.textContent;}
                    } else {
                    if(fixedPrice){
                        fixedPrice.style.display = "none";
                    }
                }
            });
        }
    });
</script>
<div class="row category-page-row">
    
    <div class="col large-12">
        <div class="ordering-bar">
            <?php
                $row_menu2 = $db->where('cat_parent',$cate['cat_id'])->orderBy("cat_stt","asc")->get("cat_product", null, $cols_mn);
                if($db->count > 0){
                    echo '<ul class="mega-sub-menuz">';
                    foreach ($row_menu2 as $row2){
                        echo '<li><a class="mega-menu-link" title="'.$row2['cat_name'].'" alt="'.$row2['cat_name'].'" href="'.$row2['cat_url'].'">'.$row2['cat_name'].'</a></li>';
                    }
                    echo '</ul>';
                    
                    
                }
            ?>
            <form class="woocommerce-ordering" method="get">
                <span>Xếp theo: </span>
                <ul class="orderby">
                    <li data-value="1"  <?php if($_SESSION['sortas'] == 1){echo "  selected='selected'";}?>>Mới nhất</li>
                    <li data-value="2"  <?php if($_SESSION['sortas'] == 2){echo "  selected='selected'";}?>>Giá thấp đến cao</li>
                    <li data-value="3" <?php if($_SESSION['sortas'] == 3){echo "  selected='selected'";}?> >Giá cao đến thấp</li>
                </ul>
                <input type="hidden" name="orderby" value="" />
                <input type="hidden" name="paged" value="1" />
            </form>
            <script>
                jQuery( function( $ ) {
                    $( '.woocommerce-ordering' ).on( 'click', 'li', function() {
                        if (typeof $(this).attr('selected') == 'undefined') {
                            var orderby = $(this).data('value');
                            $('input[name="orderby"]').val(orderby);
                            $( this ).closest( 'form' ).submit();
                        }
                    });
                })
            </script>
        </div>
        <div style="text-align: justify;"><?php echo @stripslashes($cate['cat_header']);?></div>
        <div class="shop-container">
            <script type="text/javascript">
                $(document).ready(function(){$(".menu-filter").append('<a href="javascript:;" class="xem-them col" onclick="$(this).hide();$(this).parent().find(\'.product-category:nth-child(1n+8)\').addClass(\'show\');">Xem thêm</a>'),$('.menu-filter > .col > .col-inner a[href="'+window.location.href.split("?")[0]+'"]').parents(".product-category").addClass("active"),$('.menu-filter-mobile > .col > .col-inner a[href="'+window.location.href.split("?")[0]+'"]').parents(".product-category").addClass("active");var e=$(".menu-filter > .col > .col-inner a");for(let t=0;t<e.length;t++)window.location.href.split("?")[0]==e.eq(t).attr("href")&&($(".menu-filter").find(".product-category:nth-child(1n+8)").addClass("show"),$(".menu-filter a.xem-them").remove());var t="332",a='24',o=0,n="",r=new Array,s=0,c='menu_order';function d(){var e=$("div.products.row").find(".featured");for(i=0;i<e.length;i++)e.eq(i).removeClass("featured")}async function m(e=!0,m=!0){try{o=0;var p=new Array,f=$("a.filter-item.chosen"),u="",v="";for(i=0;i<f.length;i++)u+="_"+f.eq(i).data("value"),v+='<li><a class="btn-filtering" href="#" data-remove="'+f.eq(i).data("value")+'">'+f.eq(i).children(".item-text").text()+"</a></li>";for($(".filtering").html(v),$(".filtering").find("li").length>0?$(".filtering").parents(".widget_custom_html").show():$(".filtering").parents(".widget_custom_html").hide(),k=0;k<r.length;k++)p.push(r[k].id_result);if(p.includes(u)){for(l=0;l<r.length;l++)if(r[l].id_result==u){n=r[l].html,s=r[l].count-a,$("div.products.row").html(n),d(),$("a.viewresult").html("Xem "+r[l].count+" sản phẩm"),r[l].count>a?($("a.load-more-btn").html("Xem thêm "+s+" sản phẩm"),$("a.load-more-btn").css("display","block")):$("a.load-more-btn").css("display","none");break}}else{var g=$("a.filter-item.chosen").parents(".woocommerce-widget-layered-nav-list"),b=[];for(j=0;j<g.length;j++){var y=g.eq(j).find("a.filter-item.chosen"),w=[];for(h=0;h<y.length;h++)w.push(y.eq(h).data("value"));var _=w.join(",");b.push(g.eq(j).data("tax")+"="+_)}var x=b.join("&");$.ajax({type:"post",data:{action:"load_filtered_product",filter_str:x,cat_id:t,id_result:u,orderby:c,pro_per_page:a,offset:o},dataType:"json",url:"/wp-admin/admin-ajax.php",beforeSend:function(){m&&($("body").append('<div class="icon-loading"><span class="cswrap"><span class="csdot"></span><span class="csdot"></span><span class="csdot"></span></span></div>'),$("html").addClass("noscroll"))}}).done(function(t){$("body").find(".icon-loading").remove(),$("html").removeClass("noscroll"),r.push(t),n=t.html,s=t.count-a,1==e&&($("div.products.row").html(n),d()),$("a.viewresult").html("Xem "+t.count+" sản phẩm"),t.count>a?($("a.load-more-btn").html("Xem thêm "+s+" sản phẩm"),$("a.load-more-btn").css("display","block")):$("a.load-more-btn").css("display","none"),$("a.viewresult").css("display","block")}).fail(function(e,t,a){console.log(t+": "+a)})}}catch(e){console.log(e)}}m(!1,!1),$("ul.filtering").on("click","a.btn-filtering",function(){var e=$(this).data("remove");return $('a.filter-item[data-value="'+e+'"]').removeClass("chosen"),m(),$(this).remove(),!1}),$("a.filter-item").on("click",function(){return $(this).toggleClass("chosen"),m(),!1}),$(".filter-box-promotion a.filter-item").on("click",function(){return $(this).toggleClass("chosen"),m(),!1}),$(".filter-box-feature a.filter-item").on("click",function(){return $(this).toggleClass("chosen"),m(!1),!1}),$("a.viewresult").on("click",function(){$("div.products.row").html(n),d(),$(".filter-box-feature").css("display","none"),$(".filter-box-feature").parents(".filter-box-feature-div").removeClass("expand-flex")}),$(".load-more-btn").on("click",function(){var e=$("a.filter-item.chosen").parents(".woocommerce-widget-layered-nav-list"),l=[];for(j=0;j<e.length;j++){var r=e.eq(j).find("a.filter-item.chosen"),i=[];for(h=0;h<r.length;h++)i.push(r.eq(h).data("value"));var m=i.join(",");l.push(e.eq(j).data("tax")+"="+m)}var p=l.join("&");return o+=a,$.ajax({type:"post",data:{action:"load_filtered_product",filter_str:p,cat_id:t,orderby:c,pro_per_page:a,offset:o},dataType:"json",url:"/wp-admin/admin-ajax.php",beforeSend:function(){$("body").append('<div class="icon-loading"><span class="cswrap"><span class="csdot"></span><span class="csdot"></span><span class="csdot"></span></span></div>'),$("html").addClass("noscroll")}}).done(function(e){$("body").find(".icon-loading").remove(),$("html").removeClass("noscroll"),console.log(e),n=e.html,s=e.count-(o+a),$("div.products.row").append(n),d(),s>a?($("a.load-more-btn").html("Xem thêm "+s+" sản phẩm"),$("a.load-more-btn").css("display","block")):$("a.load-more-btn").css("display","none")}).fail(function(e,t,a){console.log(t+": "+a)}),!1})});
            </script>
            <div class="woocommerce-notices-wrapper"></div>
            <div class="products row row-small large-columns-4 medium-columns-3 small-columns-2 equalize-box">
                <?php
                    
                    $permission = isset($_GET['filter'])?(explode(",",$_GET['filter'])): array();
                    $tin_id =$cate['cat_id'];
                    $cols = Array ("p.product_id","p.product_rate","p.product_optionsx", "p.product_pid", "p.product_name", "p.product_url", "p.product_thumb", "p.product_desc", "p.product_giaban", "p.product_discount", "p.product_time", "p.product_status", "p.product_cat", "p.product_hot", "p.product_warranty", "p.product_quatang");
                    $page = $p+1;
                    foreach ($permission as $key => $value) {
                        if($value!='') $db->orWhere("product_search", '%\"'.$value.'\"%', 'like');
                    }
                    if(!empty($_SESSION['giakhoang'])){
                        if($_SESSION['giakhoang'] == 1)$db->where('product_discount',1000000, '<');
                        if($_SESSION['giakhoang'] == 2)$db->where('product_discount', Array (1000000, 5000000), 'BETWEEN');
                        if($_SESSION['giakhoang'] == 3)$db->where('product_discount', Array (5000000, 10000000), 'BETWEEN');
                        if($_SESSION['giakhoang'] == 4)$db->where('product_discount',10000000, '>');
                    }
                    $count = $db->where("product_search", '%\"'.$tin_id.'\"%', 'like')->where("product_status",1)->getValue ("products", "count(*)");
                    $db->pageLimit = $sotintrang;
                    foreach ($permission as $key => $value) {
                        if($value!='') $db->orWhere("p.product_search", '%\"'.$value.'\"%', 'like');
                    }
                    $db->where("p.product_search", '%\"'.$tin_id.'\"%', 'like');
                    if(!empty($_SESSION['giakhoang'])){
                        if($_SESSION['giakhoang'] == 1)$db->where('product_discount',1000000, '<');
                        if($_SESSION['giakhoang'] == 2)$db->where('product_discount', Array (1000000, 5000000), 'BETWEEN');
                        if($_SESSION['giakhoang'] == 3)$db->where('product_discount', Array (5000000, 10000000), 'BETWEEN');
                        if($_SESSION['giakhoang'] == 4)$db->where('product_discount',10000000, '>');
                    }
                    
                    if($_SESSION['sortas'] == 1){$db->orderBy("p.product_id","desc");}
                    if($_SESSION['sortas'] == 2){$db->orderBy("p.product_giaban","asc");}
                    if($_SESSION['sortas'] == 3){$db->orderBy("p.product_giaban","desc");}
                    if($_SESSION['sortas'] == 4){$db->orderBy("p.product_name","asc");}
                    if($_SESSION['sortas'] == 5){$db->orderBy("p.product_name","desc");}
                    $pro_list = $db->where("p.product_status",1)->arraybuilder()->paginate("products p", $page, $cols);
                    if (count($pro_list) > 0){$v=1;
                        foreach ($pro_list as $row){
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
                                if($giathap == $giacao){
                                    $giashow = $gia_thap;
                                    }else{
                                    $giashow = $gia_thap.$gia_cao;
                                }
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
                                $giashow = 'Liên hệ';
                                }
                            }
                            echo '<div class="product-small col has-hover product type-product post-3280 status-publish first instock product_cat-esim product_tag-esim-quoc-te has-post-thumbnail shipping-taxable purchasable product-type-variable has-default-attributes vi-sctv-product">
                            <div class="col-inner">
                            <div class="badge-container absolute left top z-1"></div>
                            <div class="product-small box ">
                            <div class="box-image">
                            <div class="image-none">
                            <a href="'.$row['product_url'].'" aria-label="'.$row['product_name'].'">
                            <img width="500" height="500" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20500%20500%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$row['product_thumb'].'" class="lazy-load attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="" loading="lazy" srcset="" data-srcset="'.$row['product_thumb'].' 500w, '.$row['product_thumb'].' 100w, '.$row['product_thumb'].' 700w" sizes="(max-width: 500px) 100vw, 500px" />				</a>
                            </div>
                            <div class="image-tools is-small top right show-on-hover">
                            </div>
                            <div class="image-tools is-small hide-for-small bottom left show-on-hover">
                            </div>
                            <div class="image-tools grid-tools text-center hide-for-small bottom hover-slide-in show-on-hover">
                            </div>
                            </div>
                            <div class="box-text box-text-products">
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
            <!-- row -->
        </div>
        <!-- shop container -->
        <style type="text/css">
            .woocommerce-pagination {
        display: none;
        }
        </style>
        <div class="col large-12"><div>
        <nav >
        <ul class="page-numbers nav-pagination links text-center">
        <?php
        $pages = countPages($count,$sotintrang);
        $param="";
        if ($p>0) echo '<li><a class="page-number" href="'.$url.'?p='.($p-1).'" aria-label="Previous">&laquo;</a></li>';
        $from=($p-10>0?$p-10:0);
        $to=($p+10<$pages?$p+10:$pages);
        for ($i=$from;$i<$to;$i++){
        if ($i!=$p) echo '<li><a class="page-number" href="'.$url.'?p='.($i).'">'.($i+1).'</a></li>';
        else echo '<li><span aria-current="page" class="page-number current">'.($i+1).'</span></li>';
        }
        if ($p<$i-1) echo '<li><a class="page-number" href="'.$url.'?p='.($p+1).'" aria-label="Next">&raquo;</a></li>';
        
        ?></ul>
        </nav>
        </div>
        </div>
        <div class="col large-12" style="text-align: justify;"><?php echo @stripslashes($cate['cat_footer']);?></div>
        
        </div>
        <div class="large-3 col d-none">
        <div id="shop-sidebar" class="sidebar-inner">
        <aside id="custom_html-5" class="widget_text widget widget_custom_html">
        <span class="widget-title shop-sidebar">Lọc:</span>
        <div class="is-divider small"></div>
        <div class="textwidget custom-html-widget">
        <ul class="filtering">
        </ul>
        </div>
        </aside>
        </div>
        </div>
        </div>
        <section class="section footer-cate-product" id="section_494112313">
        <div class="bg section-bg fill bg-fill  bg-loaded" >
        </div>
        <div class="section-content relative">
        <div class="row row-collapse"  id="row-1958813481">
        <div id="col-59377851" class="col list-policy-footer small-12 large-12"  >
        <div class="col-inner"  >
        <div  class="title-policy">
        <p><strong>Lợi ích chỉ có tại</strong></p>
        <p><strong>HICO.VN</strong></p>
        </div>
        <div  class="text-policy">
        <p>UY TÍN<br />> 10 NĂM</p>
        </div>
        <div class="icon-box featured-box icon-box-left text-left"  >
        <div class="icon-box-img" style="width: 50px">
        <div class="icon">
        <div class="icon-inner" >
        <img width="60" height="50" src="https://sim4g.com/wp-content/uploads/icon-khong-ls.png" class="attachment-medium size-medium" alt="" loading="lazy" />					
        </div>
        </div>
        </div>
        <div class="icon-box-text last-reset">
        <p>An toàn<br />bảo mật</p>
        </div>
        </div>
        <div class="icon-box featured-box icon-box-left text-left"  >
        <div class="icon-box-img" style="width: 50px">
        <div class="icon">
        <div class="icon-inner" >
        <img width="60" height="50" src="https://sim4g.com/wp-content/uploads/icon-khong-phi-bh.png" class="attachment-medium size-medium" alt="" loading="lazy" />					
        </div>
        </div>
        </div>
        <div class="icon-box-text last-reset">
        <p>CSKH <br />chu đáo</p>
        </div>
        </div>
        <div class="icon-box featured-box icon-box-left text-left"  >
        <div class="icon-box-img" style="width: 50px">
        <div class="icon">
        <div class="icon-inner" >
        <img width="60" height="50" src="https://sim4g.com/wp-content/uploads/icon-khong-phi-hs.png" class="attachment-medium size-medium" alt="" loading="lazy" />					
        </div>
        </div>
        </div>
        <div class="icon-box-text last-reset">
        <p>Giá cả<br />cạnh tranh</p>
        </div>
        </div>
        <div class="icon-box featured-box icon-box-left text-left"  >
        <div class="icon-box-img" style="width: 50px">
        <div class="icon">
        <div class="icon-inner" >
        <img width="60" height="50" src="https://sim4g.com/wp-content/uploads/icon-khong-can-tt.png" class="attachment-medium size-medium" alt="" loading="lazy" />					
        </div>
        </div>
        </div>
        <div class="icon-box-text last-reset">
        <p>Ưu đãi<br />khuyến mại</p>
        </div>
        </div>
        <div  class="text-policy">
        <p>BẢO HÀNH CHÍNH HÃNG</p>
        </div>
        </div>
        <style>
        #col-59377851 > .col-inner {
        padding: 0px 10px 0px 10px;
        }
        @media (min-width:550px) {
        #col-59377851 > .col-inner {
        padding: 0 0px 0px 0px;
        }
        }
        </style>
        </div>
        </div>
        </div>
        <style>
        #section_494112313 {
        padding-top: 0px;
        padding-bottom: 0px;
        }
        #section_494112313 .ux-shape-divider--top svg {
        height: 150px;
        --divider-top-width: 100%;
        }
        #section_494112313 .ux-shape-divider--bottom svg {
        height: 150px;
        --divider-width: 100%;
        }
        </style>
        </section>                                                        