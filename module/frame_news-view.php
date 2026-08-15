<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NewsArticle",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://hico.socdo.com/<?= $noidung_tintuc['tintuc_url'] ?>"
  },
  "headline": "<?= htmlspecialchars($noidung_tintuc['tintuc_title']) ?>",
  "description": "<?= htmlspecialchars(strip_tags($noidung_tintuc['tintuc_desc'])) ?>",
  "image": [
    "<?= $noidung_tintuc['tintuc_thumb'] ?>"
  ],
  "author": {
    "@type": "Person",
    "name": "Hico",
    "url": "https://hico.vn/"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Sim 4G Du Lịch Quốc Tế, eSIM du lịch đa quốc gia",
    "logo": {
      "@type": "ImageObject",
      "url": "<?= $cauhinh['cauhinh_logomax'] ? 'https://' . $_SERVER['HTTP_HOST'] . '/' . ltrim($cauhinh['cauhinh_logomax'], '/') : '' ?>"
    }
  },
  "datePublished": "<?= date('c', $noidung_tintuc['tintuc_time']) ?>",
  "dateModified": "<?= date('c', $noidung_tintuc['tintuc_time']) ?>"
}
</script>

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
<style>
@media screen and (max-width: 640px) {
.col {
    -ms-flex-preferred-size: 0;
    flex-basis: auto;
    -ms-flex-positive: 1;
    flex-grow: 1;
    max-width: 100%;
}
	}
</style>
<div id="content" class="blog-wrapper blog-single page-wrapper">
    <div class="row row-large row-divided ">
        <div class="large-9 col">
            <article id="post-1843" class="post-1843 post type-post status-publish format-standard has-post-thumbnail hentry category-danh-gia">
                <div class="article-inner ">
                    <div class="entry-header">
                        <div class="entry-header-text entry-header-text-top text-left">
                            <nav class="blog-menu">
                                <ul id="menu-blog-menu" class="menu">
                                    <?php
                                        $cat_new= $db->where('cat_status',true)->get('cat_news');
                                        if($db->count > 0){
                                            foreach($cat_new as $r_cat){
                                                if($r_cat['cat_id'] == $noidung_tintuc['tintuc_cat']){
                                                    echo'<li id="menu-item-'.$r_cat['cat_id'].'" class="menu-item menu-item-type-post_type menu-item-object-page current-post-ancestor current-menu-parent current-post-parent menu-item-'.$r_cat['cat_id'].'"><a href="'.$r_cat['cat_url'].'">'.$r_cat['cat_name'].'</a></li>';
                                                    }else{
                                                    echo'<li id="menu-item-'.$r_cat['cat_id'].'" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-'.$r_cat['cat_id'].'"><a href="'.$r_cat['cat_url'].'">'.$r_cat['cat_name'].'</a></li>';
                                                }
                                            }
                                        }
                                    ?>
                                </ul>
                            </nav>
                            <!-- <h6 class="entry-category is-xsmall">
                            </h6> -->
                            <h1 class="entry-title"><?php echo $noidung_tintuc['tintuc_title'];?></h1>
                            <div class="entry-divider is-divider small"></div>
                            <div class="social-icons share-icons share-row relative share-single-post" ><span class="share-icons-title">Chia sẻ trên</span><a href="https://www.facebook.com/sharer.php?u=noi-dung-chi-tiet-tin-tuc" data-label="Facebook" onclick="window.open(this.href,this.title,'width=500,height=500,top=300px,left=300px');  return false;" rel="noopener noreferrer nofollow" target="_blank" class="icon plain tooltip facebook" title="Share on Facebook" aria-label="Share on Facebook"><i class="icon-facebook" ></i></a><a href="https://twitter.com/share?url=noi-dung-chi-tiet-tin-tuc" onclick="window.open(this.href,this.title,'width=500,height=500,top=300px,left=300px');  return false;" rel="noopener noreferrer nofollow" target="_blank" class="icon plain tooltip twitter" title="Share on Twitter" aria-label="Share on Twitter"><i class="icon-twitter" ></i></a><a href="https://pinterest.com/pin/create/button/?url=noi-dung-chi-tiet-tin-tuc&amp;media=https://sim4g.com/wp-content/uploads/galaxybuds-5-_2048x1152-800-resize.jpg&amp;description=Tr%C3%AAn%20tay%20Samsung%20Galaxy%20Buds%20Plus%3A%20H%E1%BB%99p%20%C4%91%E1%BB%B1ng%20nh%E1%BB%8F%20g%E1%BB%8Dn%2C%20phong%20c%C3%A1ch%2C%20tai%20nghe%20thi%E1%BA%BFt%20k%E1%BA%BF%20%C4%91%E1%BA%B9p%20m%E1%BA%AFt%2C%20ch%E1%BA%A5t%20%C3%A2m%20%E1%BA%A5n%20t%C6%B0%E1%BB%A3ng" onclick="window.open(this.href,this.title,'width=500,height=500,top=300px,left=300px');  return false;" rel="noopener noreferrer nofollow" target="_blank" class="icon plain tooltip pinterest" title="Pin on Pinterest" aria-label="Pin on Pinterest"><i class="icon-pinterest" ></i></a></div>
                        </div>
                        <div class="entry-image relative">
                            <a href="noi-dung-chi-tiet-tin-tuc">
                            <img width="800" height="450" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20800%20450%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="<?php echo $noidung_tintuc['tintuc_thumb'];?>" class="lazy-load attachment-large size-large wp-post-image" alt="" srcset="" data-srcset="<?php echo $noidung_tintuc['tintuc_thumb'];?> 800w, <?php echo $noidung_tintuc['tintuc_thumb'];?> 500w, <?php echo $noidung_tintuc['tintuc_thumb'];?> 768w" sizes="(max-width: 800px) 100vw, 800px" /></a>
                            
                        </div>
                    </div>
                    <div class="entry-content single-page"><?php echo stripcslashes($noidung_tintuc['tintuc_content_vn']);?></div>
                    <footer class="entry-meta text-left">
                        <div class="danh-muc"><span class="title">Danh mục:</span>  <a href="<?php echo $noidung_tintuc['cat_url'];?>" rel="category tag"><?php echo $noidung_tintuc['cat_name'];?></a></div>
                    </footer>
                    <div class="container section-title-container" style="margin-top:10px;margin-bottom:0px;">
                        <h4 class="section-title section-title-normal"><b></b><span class="section-title-main" >Bài viết liên quan</span><b></b></h4>
                    </div>
                    <div class="row bai-cung-chuyen-muc large-columns-3 medium-columns- small-columns-1">
                        
                        <?php
                            $tintuc=$db->where('tintuc_cat',$noidung_tintuc['cat_id'])->get('news',9);
                            if($db->count > 0){
                                foreach($tintuc as $tin){
                                    echo'
                                    <div class="col post-item" >
                                    <div class="col-inner">
                                    <a href="'.$tin['tintuc_url'].'" class="plain" title="'.$tin['tintuc_name_vn'].'">
                                    <div class="box box-normal box-text-bottom box-blog-post has-hover">
                                    <div class="box-image" >
                                    <div class="image-cover" style="padding-top:56%;">
                                    <img width="800" height="450" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20800%20450%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$tin['tintuc_thumb'].'" class="lazy-load attachment-medium size-medium wp-post-image" alt="" loading="lazy" srcset="" data-srcset="'.$tin['tintuc_thumb'].' 800w, '.$tin['tintuc_thumb'].' 500w, '.$tin['tintuc_thumb'].' 768w" sizes="(max-width: 800px) 100vw, 800px" />
                                    </div>
                                    </div>
                                    <!-- .box-image -->
                                    <div class="box-text text-left is-small" >
                                    <div class="box-text-inner blog-post-inner">
                                    <p class="cat-label tag-label is-xxsmall op-7 uppercase">
                                    <span>'.$noidung_tintuc['cat_name'].'</span> 
                                    </p>
                                    <h5 class="post-title is-large ">'.$tin['tintuc_name_vn'].'</h5>
                                    <div class="is-divider"></div>
                                    </div>
                                    <!-- .box-text-inner -->
                                    </div>
                                    <!-- .box-text -->
                                    </div>
                                    <!-- .box -->
                                    </a>
                                    <!-- .link -->
                                    </div>
                                    <!-- .col-inner -->
                                    </div>';
                                }
                            }
                        ?>
                    </div>
                </div>
            </article>
            <div id="comments" class="comments-area">
            </div>
        </div>
        <div class="post-sidebar large-3 col">
            <div id="secondary" class="widget-area " role="complementary">
                <aside id="flatsome_recent_posts-2" class="widget flatsome_recent_posts">
                    <span class="widget-title "><span>Bài mới nhất</span></span>
                    <div class="is-divider small"></div>
                    <ul>
                        <?php
                            $tintuc=$db->where('tintuc_cat',$noidung_tintuc['cat_id'])->orderby('tintuc_id','desc')->get('news',10);
                            if($db->count > 0){
                                foreach($tintuc as $tin){
                                    echo '
                                    <li class="recent-blog-posts-li">
                                    <div class="flex-row recent-blog-posts align-top pt-half pb-half">
                                    <div class="flex-col mr-half">
                                    <div class="badge post-date  badge-outline">
                                    <div class="badge-inner bg-fill" style="background: url('.$tin['tintuc_thumb'].'); border:0;">
                                    </div>
                                    </div>
                                    </div>
                                    <div class="flex-col flex-grow">
                                    <a href="'.$tin['tintuc_url'].'" title="'.$tin['tintuc_name_vn'].'">'.$tin['tintuc_name_vn'].'</a>
                                    <span class="post_comments op-7 block is-xsmall"><a href="'.$tin['tintuc_url'].'"></a></span>
                                    </div>
                                    </div>
                                    </li>';
                                }
                            }
                        ?>
                    </ul>
                </aside>
            </div>
        </div>
    </div>
</div>