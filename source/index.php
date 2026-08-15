<?php 
	// Include session configuration for Docker localhost
	require_once(dirname(__DIR__)."/session_config.php");
	$id=isset($_GET['id'])?($_GET['id']): 'null';
	require_once(dirname(__DIR__)."/dashboard/lib/config.php");
	require_once(dirname(__DIR__)."/dashboard/lib/func.lib.php");
	$url=full_path();
	$f=isset($_GET['f'])?($_GET['f']): '';
	$start=isset($_GET['start'])?($_GET['start']): '';
	// $sub=isset($_GET['sub'])?($_GET['sub']): '';
	// $p = round($start/$sotintrang);
	$pcat=explode("-",$id);
	$cols = Array ("product_id","product_pid", "product_name", "product_thumb", "product_status", "product_cat", "product_hot", "product_giaban", "product_gia", "product_discount", "product_color", "product_deal", "product_views");
	$db->where ("product_cat", $pcat[0]);
	if(!empty($pcat[1])){$jg=$pcat[1]; $db->where ("product_search", '%"'.$jg.'"%', 'like');};
	$db->orderBy("product_id","Desc");
	$page = $start+1;
	$db->pageLimit = $sotintrang;
	$lispros = $db->paginate("products", $page);
	$db->where ("product_cat", $pcat[0]);
	if(!empty($pcat[1])){$jg=$pcat[1]; $db->where ("product_search", '%"'.$jg.'"%', 'like');};
	$count = $db->getValue ("products", "count(*)");
	$pagenu=round($count/$sotintrang);
	$i=1;$html='';
	$giampt='0';
	if ($db->count > 0)
	foreach ($lispros as $row){
		$all_c = json_decode($row['product_color']);
		$giampt=100 - @round((intval($row['product_discount'])/intval($row['product_giaban'])) * 100).'%';	
		$html.='<li class="deal" >
		<div class="img">
		<a href="'.$sitelink.'/'.bodaunao($arrayprocat[$row['product_cat']]).'/'.bodaunao($row['product_name']).'-pv'.$row['product_id'].'.html"><img src="upload/thumb/300x300/'.$row['product_thumb'].'" alt="'.$row['product_name'].'"/></a>
		<div class="pcode">Mã SP: '.$row['product_pid'].'</div>
		<div class="priceinfo">';
		
		if(!empty($row['product_id'])){
			$all_ch = get_additional_fieldsch($row['product_id']);
			if(!empty($all_ch)){
				foreach($all_ch as $row1){
					$html.='<span>'.$row1['value'].': '.number_format((int)$row1['name'],0,",",".").'₫</span>';
				}
			}
		}
		$html.='<a class="fastview" href="'.$sitelink.'/'.bodaunao($arrayprocat[$row['product_cat']]).'/'.bodaunao($row['product_name']).'-pv'.$row['product_id'].'.html">Xem chi tiết</a>			
		</div>
		</div>
		<a href="'.$sitelink.'/'.bodaunao($arrayprocat[$row['product_cat']]).'/'.bodaunao($row['product_name']).'-pv'.$row['product_id'].'.html"><h3 class="name">'.$row['product_name'].'</h3></a>
		<div class="price2"><span>Giá lẻ: </span>'.number_format($row['product_gia'],0,",",".").'₫</div>
		<div class="info">
		<div class="price">
		<span>Giá Bán: </span><span>'.number_format($row['product_giaban'],0,",",".").'₫</span>
		</div>
		<div class="sum-buyer">
		<span class="text"></span>
		<span class="sum">'.$row['product_views'].'</span>
		
		</div>
		</div>
		<a class="view-more" href="'.$sitelink.'/'.bodaunao($arrayprocat[$row['product_cat']]).'/'.bodaunao($row['product_name']).'-pv'.$row['product_id'].'.html"></a>
		</li>';
		
	}
	$htmls = str_replace(array("\r\n", "\r", "\n", "\t"," "), ' ',$html);
	$myObj = new \stdClass();
	$myObj->html = $htmls;
	if($pagenu == $page){$myObj->result = 0;}else{$myObj->result = 1500;}
	$myObj->sssss = $pagenu;
	$myJSON = json_encode($myObj);
	echo $myJSON;	
?>	