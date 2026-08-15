<!--div id="fixedPrice">Giá đang KM chỉ còn: <span  style="color: white" id="productPrice"></span></div-->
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
<div id="content" class="blog-wrapper blog-archive page-wrapper">
	<div class="archive-page-header">
		<div class="row">
			<div class="large-12 text-center col">
				<div class="menu-blog-menu-container">
					<ul id="menu-blog-menu" class="menu">
						<?php
							$cat_new= $db->where('cat_status',true)->get('cat_news');
							if($db->count > 0){
								foreach($cat_new as $r_cat){
									if($r_cat['cat_id'] == $noidung_tintuc['cat_id']){
										echo'<li id="menu-item-'.$r_cat['cat_id'].'" class="menu-item menu-item-type-post_type menu-item-object-page current-post-ancestor current-menu-parent current-post-parent menu-item-'.$r_cat['cat_id'].'"><a href="'.$r_cat['cat_url'].'">'.$r_cat['cat_name'].'</a></li>';
										}else{
										echo'<li id="menu-item-'.$r_cat['cat_id'].'" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-'.$r_cat['cat_id'].'"><a href="'.$r_cat['cat_url'].'">'.$r_cat['cat_name'].'</a></li>';
									}
								}
							}
						?>
					</ul>
				</div>
				<h1 class="page-title is-large uppercase">
					<span><?php echo $noidung_tintuc['cat_name'];?></span>	
				</h1>
				<div class="row row-collapse"  id="row-388723215">
					<div id="col-1558926876" class="col top-news small-12 large-12"  >
						<div class="col-inner"  >
							<style>
								#row-456219770 .grid-col-1{height: 460px}
								#row-456219770 .grid-col-1-2{height: 230px}
								#row-456219770 .grid-col-1-3{height:153.33333333333px}
								#row-456219770 .grid-col-2-3{height: 306.66666666667px}
								#row-456219770 .grid-col-1-4{height: 115px}
								#row-456219770 .grid-col-3-4{height: 345px}
								/* Tablet */
								@media (max-width: 850px){
								#row-456219770 .grid-col-1{height: 306.66666666667px}
								#row-456219770 .grid-col-1-2{height: 153.33333333333px}
								#row-456219770 .grid-col-1-3{height:102.22222222222px}
								#row-456219770 .grid-col-2-3{height: 204.44444444444px}
								#row-456219770 .grid-col-1-4{height: 76.666666666667px}
								#row-456219770 .grid-col-3-4{height: 230px}
								}
								/* Mobile */
								@media (max-width: 550px){
								#row-456219770 .grid-col-1{height: 306.66666666667px}
								#row-456219770 .grid-col-1-2{height: 153.33333333333px}
								#row-456219770 .grid-col-1-3{height:102.22222222222px}
								#row-456219770 .grid-col-2-3{height: 204.44444444444px}
								#row-456219770 .grid-col-1-4{height: 76.666666666667px}
								#row-456219770 .grid-col-3-4{height: 230px}
								}
							</style>
							<?php
								$page = $p+1;
								$count = $db->where("tintuc_cat",$tin_id)->getValue ("news", "count(*)");
								$db->pageLimit = $sotintrang;
								$db->where("tintuc_cat",$tin_id);
								$pro_list = $db->orderBy("tintuc_id","desc")->arraybuilder()->paginate("news", $page);
								$html1=$html2=$html3=$html4='';$i=0;
								if ($db->count > 0){
									foreach ($pro_list as $tin){
										if($i==0){
											$html1='<div class="col-inner">
											<a href="'.$tin['tintuc_url'].'" class="plain" title="'.$tin['tintuc_name_vn'].'">
											<div class="box box-shade dark box-text-bottom box-blog-post has-hover">
											<div class="box-image" >
											<div class="image-zoom image-cover" style="padding-top:56%;">
											<img width="800" height="450" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20800%20450%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$tin['tintuc_thumb'].'" class="lazy-load attachment-large size-large wp-post-image" alt="" loading="lazy" srcset="" data-srcset="'.$tin['tintuc_thumb'].' 800w, '.$tin['tintuc_thumb'].' 500w, '.$tin['tintuc_thumb'].' 768w" sizes="(max-width: 800px) 100vw, 800px" />
											<div class="overlay" style="background-color: rgba(0, 0, 0, 0.05)"></div>
											<div class="shade"></div>
											</div>
											</div>
											<div class="box-text text-left" >
											<div class="box-text-inner blog-post-inner">
											<p class="cat-label tag-label is-xxsmall op-7 uppercase">
											<span>Đánh giá</span> 
											</p>
											<h5 class="post-title is-larger ">'.$tin['tintuc_name_vn'].'</h5>
											<div class="is-divider"></div>
											</div>
											</div>
											</div>
											</a>
											</div>';
										}
										if($i==1){
											$html2.='<div class="col-inner">
											<a href="'.$tin['tintuc_url'].'" class="plain" title="'.$tin['tintuc_name_vn'].'">
											<div class="box box-shade dark box-text-bottom box-blog-post has-hover">
											<div class="box-image" >
											<div class="image-zoom image-cover" style="padding-top:56%;">
											<img width="800" height="534" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20800%20534%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$tin['tintuc_thumb'].'" class="lazy-load attachment-medium size-medium wp-post-image" alt="" loading="lazy" srcset="" data-srcset="'.$tin['tintuc_thumb'].' 800w, '.$tin['tintuc_thumb'].' 500w, '.$tin['tintuc_thumb'].' 768w" sizes="(max-width: 800px) 100vw, 800px" />
											<div class="overlay" style="background-color: rgba(0, 0, 0, 0.05)"></div>
											<div class="shade"></div>
											</div>
											</div>
											<div class="box-text text-left" >
											<div class="box-text-inner blog-post-inner">
											<p class="cat-label tag-label is-xxsmall op-7 uppercase">
											<span>Đánh giá</span> 
											</p>
											<h5 class="post-title is-larger ">'.$tin['tintuc_name_vn'].'</h5>
											<div class="is-divider"></div>
											</div>
											</div>
											</div>
											</a>
											</div>';
										}
										if($i==2 || $i==3){
											$html3.='<div class="col post-item grid-col grid-col-1-2 large-3 medium-6" >
											<div class="col-inner">
											<a href="'.$tin['tintuc_url'].'" class="plain" title="'.$tin['tintuc_name_vn'].'">
											<div class="box box-shade dark box-text-bottom box-blog-post has-hover">
											<div class="box-image" >
											<div class="image-zoom image-cover" style="padding-top:56%;">
											<img width="100" height="100" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20100%20100%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="'.$tin['tintuc_thumb'].'" class="lazy-load attachment-thumbnail size-thumbnail wp-post-image" alt="" loading="lazy" />
											<div class="overlay" style="background-color: rgba(0, 0, 0, 0.05)"></div>
											<div class="shade"></div>
											</div>
											</div>
											<!-- .box-image -->
											<div class="box-text text-left" >
											<div class="box-text-inner blog-post-inner">
											<p class="cat-label tag-label is-xxsmall op-7 uppercase">
											<span>Đánh giá</span> 
											</p>
											<h5 class="post-title is-larger ">'.$tin['tintuc_name_vn'].'</h5>
											<div class="is-divider"></div>
											</div>
											</div>
											</div>
											</a>
											</div>
											</div>';
										}
										if($i >=4){
											$html4.='<div class="col post-item" >
											<div class="col-inner">
											<a href="'.$tin['tintuc_url'].'" class="plain" title="'.$tin['tintuc_name_vn'].'">
											<div class="box box-vertical box-text-bottom box-blog-post has-hover">
											<div class="box-image" style="width:40%;">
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
											</div>';
										}
										
										
										
										
										
										
										
										
										
										
										
										
										
										
										$i++;
									}
								}
							?>
							<div id="row-456219770" class="row row-xsmall row-full-width row-grid" data-packery-options='{"itemSelector": ".col", "gutter": 0, "presentageWidth" : true}'>
								<div class="col post-item grid-col grid-col-1 large-6 medium-12" ><?php echo $html1;?></div>
								<div class="col post-item grid-col grid-col-1-2 large-6 medium-6" ><?php echo $html2;?></div>
								<?php echo $html3;?>
							</div>
							<div id="gap-991101326" class="gap-element clearfix" style="display:block; height:auto;">
								<style>
									#gap-991101326 {
									padding-top: 30px;
									}
								</style>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row row-large row-divided ">
		<div class="large-9 col">
			<div class="row large-columns-1 medium-columns- small-columns-1">
				<?php echo $html4;?>
			</div>
			<ul class="page-numbers nav-pagination links text-center">
				
				<?php
					$pages = countPages($count,$sotintrang);
					$param="";
					if ($p>0) echo '<li><a class="page-number" href="'.$url.'?p='.($p-1).'" aria-label="Previous"><i class="icon-angle-left"></i></a></li>';
					$from=($p-10>0?$p-10:0);
					$to=($p+10<$pages?$p+10:$pages);
					for ($i=$from;$i<$to;$i++){
						if ($i!=$p) echo '<li><a class="page-number" href="'.$url.'?p='.($i).'">'.($i+1).'</a></li>';
						else echo '<li><span aria-current="page" class="page-number current">'.($i+1).'</span></li>';
					}
					if ($p<$i-1) echo '<li><a class="page-number" href="'.$url.'?p='.($p+1).'"><i class="icon-angle-right"></i></a></li>';
					
				?>
			</ul>
		</div>
		<div class="post-sidebar large-3 col">
			<div id="secondary" class="widget-area " role="complementary">
				<aside id="flatsome_recent_posts-2" class="widget flatsome_recent_posts">
					<span class="widget-title "><span>Bài mới nhất</span></span>
					<div class="is-divider small"></div>
					<ul><?php
                            $tintuc=$db->where('tintuc_cat',$tin_id)->orderby('tintuc_id','desc')->get('news',10);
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
                        ?></ul>
				</aside>
			</div>
		</div>
	</div>
</div>								