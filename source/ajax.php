<?php
	$id=isset($_GET['id'])?($_GET['id']): 'null';
	require_once(dirname(__DIR__)."/dashboard/lib/config.php");
	$w=isset($_POST['w'])?($_POST['w']): 0;
	$p=isset($_POST['p'])?($_POST['p']): '';
	$c=isset($_POST['c'])?($_POST['c']): '';
	$s=isset($_POST['s'])?($_POST['s']): '';
	$d=isset($_POST['d'])?($_POST['d']): '';
	$k=isset($_POST['k'])?($_POST['k']): '';
	
	if(!empty($s) and $s=="s") {
		if(!empty($k)) {
			$cols = Array ("tintuc_name_vn");
			$db->where ("tintuc_name_vn", '%'.$k.'%', 'like');
			$results = $db->get("tintuc_phongthuynn", null, $cols);
			if(!empty($results)) {
			?>
			<ul id="country-list">
				<?php
					foreach($results as $country) {
					?>
					<li onClick="selectCountry('<?php echo $country["tintuc_name_vn"]; ?>');"><?php echo $country["tintuc_name_vn"]; ?></li>
				<?php } ?>
			</ul>
		<?php } } }
		
		if($s=="v"){
			$noidung = $db->where("tintuc_id", $d)->getOne ("tintuc_phongthuynn");
			echo'<div class="container">
			<div class="content wow bounceInLeft" data-wow-delay="0.1s">
			<h1>'.$noidung['tintuc_name_vn'].'</h1>
			<strong>'.$noidung['tintuc_desc_vn'].'</strong>
			<p>'.preg_replace('/(<[^>]+) style=".*?"/i', '$1',preg_replace('/\s+/', ' ',$noidung['tintuc_content_vn'])).'</p>
			</div>
			
			<div class="content">
			<strong>Cùng chuyên mục</strong>
			<div class="btn-group">
            <a href="#" id="list" class="btn btn-default btn-sm"><i class="fa fa-list" aria-hidden="true"></i>
            </span>List</a> <a href="#" id="grid" class="btn btn-default btn-sm"><i class="fa fa-th" aria-hidden="true"></i>Grid</a>
			</div>
			<div id="products" class="list-group">';
			$cols = Array ("tintuc_name_vn,tintuc_desc_vn,tintuc_thumb,tintuc_id,tintuc_cat");
			$db->where ("tintuc_cat", $noidung['tintuc_cat']);
			$results = $db->get("tintuc_phongthuynn", 6, $cols);
			if(!empty($results)) {
				foreach($results as $country) {
					$cat_cols = Array ("cat_id,cat_name");
					$cat = $db->where ("cat_id", $country['tintuc_cat'])->getOne ("cat_phongthuynn", null, $cat_cols);
					if($cat['cat_name']=='')$cat['cat_name']='tu-minh-lam-thay-tam-linh';
					if (file_exists($country['tintuc_thumb'])){$country['tintuc_thumb']=$country['tintuc_thumb'];}else{$country['tintuc_thumb'] = 'upload/default.jpg';}
					echo'<div class="item col-xs-4 col-lg-4 quitview" data-style="v" title="'.$country['tintuc_name_vn'].'" data-img="'.$country['tintuc_thumb'].'" data-id="'.$country['tintuc_id'].'" data-url="'.bodaunao($cat['cat_name']).'/'.bodaunao($country['tintuc_name_vn']).'-'.$country['tintuc_id'].'">
					<div class="thumbnail">
					<img class="group list-group-image img_pc" src="'.$country['tintuc_thumb'].'" alt="" />
					<div class="caption">
                    <h4 class="group inner list-group-item-heading">'.$country['tintuc_name_vn'].'</h4>
					<img class="group list-group-image img_mb" src="'.$country['tintuc_thumb'].'" alt="" />
                    <p class="group inner list-group-item-text">'.catduoi($country['tintuc_desc_vn'],200,0).'</p>
                    <div class="row">
					<div class="col-xs-12 col-md-6">
					<a class="btn btn-success quitview" data-style="v" title="'.$country['tintuc_name_vn'].'" data-img="'.$country['tintuc_thumb'].'" data-id="'.$country['tintuc_id'].'" data-url="'.bodaunao($cat['cat_name']).'/'.bodaunao($country['tintuc_name_vn']).'-'.$country['tintuc_id'].'" href="'.bodaunao($cat['cat_name']).'/'.bodaunao($country['tintuc_name_vn']).'-'.$country['tintuc_id'].'.html">Chi tiết...</a>
					</div>
                    </div>
					</div>
					</div>
					</div>';
				}}
				echo'
				</div>
				</div>
				</div>
				';
		}
		if($s=="q"){
			echo'<div class="container wow fadeInRight">
			<div class="well well-sm">
			<strong>Tìm kiếm: '.$k.'</strong>
			<div class="btn-group">
            <a href="#" id="list" class="btn btn-default btn-sm"><i class="fa fa-list" aria-hidden="true"></i>
            </span>List</a> <a href="#" id="grid" class="btn btn-default btn-sm"><i class="fa fa-th" aria-hidden="true"></i>Grid</a>
			</div>
			</div>
			<div class="content">
			<div id="products" class="list-group">';
			$cols = Array ("tintuc_name_vn,tintuc_desc_vn,tintuc_thumb,tintuc_id,tintuc_cat");
			$db->orderBy("tintuc_stt","asc");
			$db->where ("tintuc_name_vn", '%'.$k.'%', 'like');
			$results = $db->get("tintuc_phongthuynn", null, $cols);
			if(!empty($results)) {
				foreach($results as $country) {
					$cat_cols = Array ("cat_id,cat_name");
					$cat = $db->where ("cat_id", $country['tintuc_cat'])->getOne ("cat_phongthuynn", null, $cat_cols);
					if($cat['cat_name']=='')$cat['cat_name']='tu-minh-lam-thay-tam-linh';
					if (file_exists($country['tintuc_thumb'])){$country['tintuc_thumb']=$country['tintuc_thumb'];}else{$country['tintuc_thumb'] = 'upload/default.jpg';}
					echo'<div class="item col-xs-4 col-lg-4 quitview" data-style="v" title="'.$country['tintuc_name_vn'].'" data-img="'.$country['tintuc_thumb'].'" data-id="'.$country['tintuc_id'].'" data-url="'.bodaunao($cat['cat_name']).'/'.bodaunao($country['tintuc_name_vn']).'-'.$country['tintuc_id'].'">
					<div class="thumbnail">
					<img class="group list-group-image img_pc" src="'.$country['tintuc_thumb'].'" alt="" />
					<div class="caption">
                    <h4 class="group inner list-group-item-heading">'.$country['tintuc_name_vn'].'</h4>
					<img class="group list-group-image img_mb" src="'.$country['tintuc_thumb'].'" alt="" />
                    <p class="group inner list-group-item-text">'.catduoi($country['tintuc_desc_vn'],200,0).'</p>
                    <div class="row">
					<div class="col-xs-12 col-md-6">
					<a class="btn btn-success quitview" data-style="v" title="'.$country['tintuc_name_vn'].'" data-img="'.$country['tintuc_thumb'].'" data-id="'.$country['tintuc_id'].'" data-url="'.bodaunao($cat['cat_name']).'/'.bodaunao($country['tintuc_name_vn']).'-'.$country['tintuc_id'].'" href="'.bodaunao($cat['cat_name']).'/'.bodaunao($country['tintuc_name_vn']).'-'.$country['tintuc_id'].'.html">Chi tiết...</a>
					</div>
                    </div>
					</div>
					</div>
					</div>';
				}}
				echo'
				</div>
				</div>
				</div>
				';
		}
		if($s=="t"){
			$gcatarr = Array ("cat_id","cat_name","cat_status","cat_stt", "cat_parent");
			$db->where ('cat_id',$d);
			$pro = $db->getOne("cat_phongthuynn",$gcatarr);
			$theloai_id = $pro['cat_id'];
			$title=$pro['cat_name'];
			echo'<div class="container wow bounceInRight" data-wow-delay="0.1s">
			<div class="well well-sm">
			<strong>'.$title.'</strong>
			<div class="btn-group">
            <a href="#" id="list" class="btn btn-default btn-sm"><i class="fa fa-list" aria-hidden="true"></i>
            </span>List</a> <a href="#" id="grid" class="btn btn-default btn-sm"><i class="fa fa-th" aria-hidden="true"></i>Grid</a>
			</div>
			</div>
			<div class="content">
			<div id="products" class="list-group">';
			$cols = Array ("tintuc_name_vn,tintuc_desc_vn,tintuc_thumb,tintuc_id,tintuc_cat");
			$page = $w + 1;
			$count = $db->where("tintuc_cat", $d)->getValue ("tintuc_phongthuynn", "count(*)");
			$db->pageLimit = $sotintrang;
			$db->where("tintuc_cat", $d);
			$results = $db->orderBy("tintuc_stt","asc")->arraybuilder()->paginate("tintuc_phongthuynn", $page);
			$p_lists_news='';
			$map_lists_news='';
			if ($db->count > 0)
			if(!empty($results)) {
				foreach($results as $country) {
					$cat_cols = Array ("cat_id,cat_name");
					$cat = $db->where ("cat_id", $country['tintuc_cat'])->getOne ("cat_phongthuynn", null, $cat_cols);
					if($cat['cat_name']=='')$cat['cat_name']='tu-minh-lam-thay-tam-linh';
					if (file_exists($country['tintuc_thumb'])){$country['tintuc_thumb']=$country['tintuc_thumb'];}else{$country['tintuc_thumb'] = 'upload/default.jpg';}
					echo'<div class="item col-xs-4 col-lg-4 quitview" data-style="v" title="'.$country['tintuc_name_vn'].'" data-img="'.$country['tintuc_thumb'].'" data-id="'.$country['tintuc_id'].'" data-url="'.bodaunao($cat['cat_name']).'/'.bodaunao($country['tintuc_name_vn']).'-'.$country['tintuc_id'].'">
					<div class="thumbnail">
					<img class="group list-group-image img_pc" src="'.$country['tintuc_thumb'].'" alt="" />
					<div class="caption">
                    <h4 class="group inner list-group-item-heading">'.$country['tintuc_name_vn'].'</h4>
					<img class="group list-group-image img_mb" src="'.$country['tintuc_thumb'].'" alt="" />
                    <p class="group inner list-group-item-text">'.catduoi($country['tintuc_desc_vn'],200,0).'</p>
                    <div class="row">
					<div class="col-xs-12 col-md-6">
					<a class="btn btn-success quitview" data-style="v" title="'.$country['tintuc_name_vn'].'" data-img="'.$country['tintuc_thumb'].'" data-id="'.$country['tintuc_id'].'" data-url="'.bodaunao($cat['cat_name']).'/'.bodaunao($country['tintuc_name_vn']).'-'.$country['tintuc_id'].'" href="'.bodaunao($cat['cat_name']).'/'.bodaunao($country['tintuc_name_vn']).'-'.$country['tintuc_id'].'.html">Chi tiết...</a>
					</div>
                    </div>
					</div>
					</div>
					</div>';
				}}
				echo'
				</div>
				</div>
				<ul class="pagination">';
				$pages = countPages($count,$sotintrang);
				$param="";
				if ($w>0) echo '<li class="quitview" title="'.$title.'" data-style="t" data-page="'.($w-1).'" data-id="'.$d.'" data-url="'.$p.'"><a href="'.$p.'.html?p='.($w-1).'" aria-label="Previous">«</a></li>';
				$from=($w-10>0?$w-10:0);
				$to=($w+10<$pages?$w+10:$pages);
				for ($i=$from;$i<$to;$i++){
					if ($i!=$w) echo '<li class="quitview" title="'.$title.'" data-style="t" data-page="'.($i).'" data-id="'.$d.'" data-url="'.$p.'"><a href="'.$p.'.html?p='.($i).'">'.($i+1).'</a></li>';
					else echo '<li class="active"><span>'.($i+1).'</span></li>';
				}
				if ($w<$i-1) echo '<li class="quitview" title="'.$title.'" data-style="t" data-page="'.($w+1).'" data-id="'.$d.'" data-url="'.$p.'"><a href="'.$p.'.html?p='.($w+1).'" aria-label="Next">»</a></li>';
				echo'
				</ul>
				</div>
				';
		}
?>