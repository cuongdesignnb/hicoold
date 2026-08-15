<?php
	$get_id = isset($_GET['id'])?$_GET['id']:0;
	$table_sq = 'menus';
	try {
		$dbs = new PDO('mysql:host='.$hostname.';dbname='.$databasename.';charset=utf8', $username, $password);
		} catch (PDOException $e) {
		print "Error!: " . $e->getMessage() . "<br/>";
		die();
	}	
	if($get_id !=0){
		$cat_get = $db->where('cat_id',$get_id)->getOne($table_sq);
	}
?>
<div class="container-fluid">
	<div class="page-title">
		<div class="row">
			<div class="col-6">
				<h4>Quản lý menu</h4>
			</div>
			<div class="col-6">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="index.html">                                       
						<svg class="stroke-icon">
							<use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
						<li class="breadcrumb-item">Quản lý menu</li>
						<li class="breadcrumb-item active">Danh mục menu</li>
				</ol>
			</div>
		</div>
	</div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
	<div class="row">
		<div class="col-xl-6">
			<div class="card">
				<div class="card-body">
					<input type="hidden" value="<?php echo @$cat_get['cat_id'];?>" id="id">
					<div class="cf nestable-lists">
						
						<menu id="nestable-menu">
							<button type="button" data-action="expand-all" class="btn btn-success radius"><i class="fa fa-expand"></i> Mở rộng</button>
							<button type="button" data-action="collapse-all" class="btn btn-primary radius"><i class="fa fa-compress"></i> Thu gọn</button>
						</menu>
						
						<div class="dd" id="nestable">
							
							<?php
								
								$query = $dbs->query("select * from ".$prefix.$table_sq." order by cat_stt ");
								
								$ref   = [];
								$items = [];
								
								while($data = $query->fetch(PDO::FETCH_OBJ)) {
									
									$thisRef = &$ref[$data->cat_id];
									/*
										$check= $db->where('router_url',bodaunao($data->cat_name))->getOne('router');
										if($db->count >0){
										$datai['router_url'] = bodaunao($data->cat_name).'-'.substr(str_shuffle("0123456789"), 0, 1);
										$datai['router_frame'] = 'pro_cat';
										$datai['router_pro'] = $data->cat_id;
										$db->insert('router',$datai);
										$datac['cat_url'] = $datai['router_url'];
										$db->where('cat_id',$data->cat_id)->update($table_sq,$datac);
										}else{
										$datai['router_url'] = bodaunao($data->cat_name);
										$datai['router_frame'] = 'pro_cat';
										$datai['router_pro'] = $data->cat_id;
										$db->insert('router',$datai);
										$datac['cat_url'] = $datai['router_url'];
										$db->where('cat_id',$data->cat_id)->update($table_sq,$datac);
										}
									*/
									$thisRef['cat_parent'] = $data->cat_parent;
									$thisRef['cat_name'] = $data->cat_name;
									$thisRef['cat_status'] = $data->cat_status;
									$thisRef['cat_id'] = $data->cat_id;
									$thisRef['cat_desc'] = $data->cat_desc;
									$thisRef['cat_icon'] = $data->cat_icon;
									
									if($data->cat_parent == 0) {
										$items[$data->cat_id] = &$thisRef;
										} else {
										$ref[$data->cat_parent]['child'][$data->cat_id] = &$thisRef;
									}
									
								}
								
								
								function get_menu($items,$class = 'dd-list') {
									$html = "<ol class=\"".$class."\" id=\"menu-id\">";
									foreach($items as $key=>$value) {
										if($value['cat_status']=='false'){$status='<i class="fa fa-eye-slash" data-icon="'.$value['cat_icon'].'" data-desc="'.$value['cat_desc'].'" data-label="'.$value['cat_name'].'" data-id="'.$value['cat_id'].'" style="color:red;"></i>';}else{$status='<i class="fa fa-eye" data-icon="'.$value['cat_icon'].'" data-desc="'.$value['cat_desc'].'" data-label="'.$value['cat_name'].'" data-id="'.$value['cat_id'].'" style="color:#2996cc;"></i>';}
										$html.= '<li class="dd-item dd3-item" data-id="'.$value['cat_id'].'" >
										<div class="dd-handle dd3-handle fa fa-arrows"></div>
										<div class="dd3-content"><span id="label_show'.$value['cat_id'].'">'.$value['cat_name'].'</span> 
										<span class="span-right"><span id="link_show'.$value['cat_id'].'">'.$status.'</span>
										<a class="edit-button" id="'.$value['cat_id'].'" icon="'.$value['cat_icon'].'" desc="'.$value['cat_desc'].'" label="'.$value['cat_name'].'" link="'.$value['cat_status'].'" ><i class="fa fa-pencil"></i></a>
										<a class="del-button" id="'.$value['cat_id'].'" label="'.$value['cat_name'].'"><i class="fa fa-trash"></i></a></span> 
										</div>';
										if(array_key_exists('child',$value)) {
											$html .= get_menu($value['child'],'child');
										}
										$html .= "</li>";
									}
									$html .= "</ol>";
									
									return $html;
									
								}
								
								print get_menu($items);
								
							?>
							
							
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-xl-6">
			<div class="card height-equal">
				<div class="card-header">
					<h4>Thêm mới / Chỉnh sửa danh mục</h4>
				</div>
				<div class="card-body">
					<form class="row needs-validation custom-input" novalidate=""  action="" id="idForm" method="post" accept-charset="utf-8">
						<div class="col-12">
							<label class="form-label" for="validationCustom01">Tên danh mục</label>
							<input type="text" data-toggle="tooltip" name="cat_name" class="form-control" data-original-title="Nhập tên danh mục menu" id="label" placeholder="Tên danh mục" value="<?php echo @$cat_get['cat_name'];?>" required>
							<input type="hidden" name="cat_id" value="<?php echo @$cat_get['cat_id'];?>" required>
							<input type="hidden" name="this_menu" value="ok" required>
						</div>
						<div class="col-12">
							<label class="col-sm-12 col-form-label" for="inputPassword1">Đường dẫn</label>
							<input type="text" data-toggle="tooltip" class="form-control" data-original-title="Đường dẫn danh mục" name="cat_url" id="cat_url" id="cat_url" placeholder="Đường dẫn danh mục" value="<?php echo @$cat_get['cat_url'];?>" required><span id="review_url"><?php if(isset($cat_get['cat_url'])){echo 'https://'.$_SERVER['SERVER_NAME'].'/'.$cat_get['cat_url'].'';};?></span><style>
								span#review_url {
								font-size: 12px;
								color: #999;
								} 
							</style>
							</div><?php 
							
							$danhmuctintuc='';
							$sspham = Array ("cat_name", "cat_id", "cat_parent", "cat_stt","cat_status","cat_url");
							$db->where ("cat_parent", "0");
							$db->where ("cat_status", "true");
							$db->orderBy("cat_stt","asc");
							$spham = $db->get ("cat_news", null, $sspham);
							if ($db->count > 0){
								$i=1;
								foreach ($spham as $spham) { 
									$danhmuctintuc.='<option value="'.$spham['cat_url'].'">='.$spham['cat_name'].'</option>';
									$ssphams = Array ("cat_name", "cat_id", "cat_parent", "cat_stt","cat_status","cat_url");
									$db->where ("cat_parent", $spham['cat_id']);	
									$db->where ("cat_status", "true");
									$db->orderBy("cat_stt","asc");
									$sphams = $db->get ("cat_news", null, $ssphams);
									if ($db->count > 0){
										foreach ($sphams as $sphams) {
											$danhmuctintuc.='<option value="'.$sphams['cat_url'].'">=='.$sphams['cat_name'].'</option>';
										}
									}
								}
							}
							$danhmucsanpham='';
							$sspham = Array ("cat_name", "cat_id", "cat_parent", "cat_stt","cat_status","cat_url");
							$db->where ("cat_parent", "0");
							$db->where ("cat_status", "true");
							$db->orderBy("cat_stt","asc");
							$spham = $db->get ("cat_product", null, $sspham);
							if ($db->count > 0){
								$i=1;
								foreach ($spham as $spham) { 
									$danhmucsanpham.='<option value="'.$spham['cat_url'].'">='.$spham['cat_name'].'</option>';
									$ssphams = Array ("cat_name", "cat_id", "cat_parent", "cat_stt","cat_status","cat_url");
									$db->where ("cat_parent", $spham['cat_id']);	
									$db->where ("cat_status", "true");
									$db->orderBy("cat_stt","asc");
									$sphams = $db->get ("cat_product", null, $ssphams);
									if ($db->count > 0){
										foreach ($sphams as $sphams) {
											$danhmucsanpham.='<option value="'.$sphams['cat_url'].'">=='.$sphams['cat_name'].'</option>';
										}
									}
								}
							}
							
							$danhsachchuyentrang="";
							$stmnb = Array ("tintuc_id", "tintuc_name_vn", "tintuc_cat", "tintuc_status", "tintuc_url");	
							$db->orderBy("tintuc_id","asc");
							$sphams = $db->get ("pages", null, $stmnb);
							if ($db->count > 0){
								foreach ($sphams as $sphams) {
									$danhsachchuyentrang.='<option value="'.$sphams['tintuc_url'].'">=='.$sphams['tintuc_name_vn'].'</option>';
								}
							}
							
							
							
							$macdinh='<option value="index.html">== Trang chủ</option>';
							$macdinh.='<option value="he-phong">== Hệ phòng</option>';
							$macdinh.='<option value="contact">== Liên hệ</option>';
							$macdinh.='<option value="booking">== Booking</option>';
							
							
							?><div class="col-12">
							<label class="col-sm-12 col-form-label" for="inputPassword1">Hoạc chọn</label>
							<select style=""class="form-control " style="width:100%" name="menu_surl" id="menu_surl">
								<option style="font-weight: bold;">===CHỌN ĐƯỜNG DẪN ĐẾN===</option>
								<?php echo $macdinh;?>
								<option disabled="disabled" style="font-weight: bold;color:red">===DANH MỤC TIN TỨC===</option>
								<?php echo $danhmuctintuc;?>
								<option disabled="disabled" style="font-weight: bold;color:red">===CHUYÊN TRANG===</option>
								<?php echo $danhsachchuyentrang;?>
								<option disabled="disabled" style="font-weight: bold;color:red">===DANH MỤC SẢN PHẨM===</option>
								<?php echo $danhmucsanpham;?>
							</select>
						</div>
						<div class="col-12">
							<label class="form-label col-12" for="validationCustom05">Icon</label>
							<input type="text" style="width:50%;float: left;" data-toggle="tooltip" class="form-control" name="cat_icon" value="<?php echo @$cat_get['cat_icon'];?>" data-original-title="Icon" id="icon" placeholder="Icon (nếu có)" required>
							<div class="fileinputs" style="float: left;">
								<div class="image-upload">
									<label id="upload_previews" for="field-up">
										<img id="image_upload_preview" style="max-height:36px;" src="assets/images/placeholder.jpg"/>
									</label>
									<input type="file" title="Upload" accept="image/*" size="40" id="field-up"  class="file" style="display:none;">
								</div>
							</div>
						</div>
						<div class="col-12">
							<label class="form-label col-12" for="validationCustom05">Banner 1</label>
							<input type="text" style="width:50%;float: left;" name="cat_banner1" data-toggle="tooltip" class="form-control" value="<?php echo @$cat_get['cat_banner1'];?>" data-original-title="Icon" id="banner1" placeholder="Banner 1 (nếu có)" required>
							<div class="fileinputs" style="float: left;">
								<div class="image-upload">
									<label id="upload_previews" for="field-up2">
										<img id="image_upload_preview2" style="max-height:36px;" src="assets/images/placeholder.jpg"/>
									</label>
									<input type="file" title="Upload" accept="image/*" size="40" id="field-up2" class="file" style="display:none;">
								</div>
							</div>
						</div>
						<div class="col-12">
							<label class="form-label col-12" for="validationCustom05">Banner 2</label>
							<input type="text" style="width:50%;float: left;" name="cat_banner2" data-toggle="tooltip" class="form-control" value="<?php echo @$cat_get['cat_banner2'];?>" data-original-title="Icon" id="banner2" placeholder="Banner 2 (nếu có)" required>
							<div class="fileinputs" style="float: left;">
								<div class="image-upload">
									<label id="upload_previews" for="field-up3">
										<img id="image_upload_preview3" style="max-height:36px;" src="assets/images/placeholder.jpg"/>
									</label>
									<input type="file" title="Upload" accept="image/*" size="40" id="field-up3" class="file" style="display:none;">
								</div>
							</div>
						</div>
						<div class="col-12">
							<label class="form-label" for="validationCustom04">Meta title</label>
							<input type="text" data-toggle="tooltip" class="form-control" name="cat_title" id="cat_title" data-original-title="Meta title" placeholder="Meta title" value="<?php echo @$cat_get['cat_title'];?>" required>
						</div>
						<div class="col-12">
							<label class="form-label" for="validationCustom03">Meta Keywords</label>
							<textarea rows="5" class="form-control" id="cat_keywords" contenteditable="true" runat="server" data-height="20" name="cat_keywords" data-name="cat_keywords"><?php echo @$cat_get['cat_keywords'];?></textarea>
						</div>
						<div class="col-12">
							<label class="form-label" for="validationCustom05">Meta Description</label>
							<textarea rows="5" class="form-control" id="desc" contenteditable="true" runat="server" data-height="20" name="cat_description" data-name="description"><?php echo @$cat_get['cat_description'];?></textarea>
						</div>
						<div class="col-12">
							<label class="form-label" for="validationCustom05">Header</label>
							<textarea rows="5" class="form-control editor" id="cat_header" contenteditable="true" runat="server" data-height="20" name="cat_header" data-name="cat_header"><?php echo @stripcslashes($cat_get['cat_header']);?></textarea>
						</div>
						<div class="col-12">
							<label class="form-label" for="validationCustom05">Footer</label>
							<textarea rows="5" class="form-control editor" id="cat_footer" contenteditable="true" runat="server" data-height="20" name="cat_footer" data-name="cat_footer"><?php echo @stripcslashes($cat_get['cat_footer']);?></textarea>
						</div>
						<div class="col-12">
							<div class="form-check">
								<input class="form-check-input" name="cat_status" id="invalidCheck" type="checkbox" <?php if(@$cat_get['cat_status'] == 'true')echo 'checked';?> value="" required="">
								<label class="form-check-label" for="invalidCheck">Hiển thị</label>
							</div>
						</div>
						<div class="col-12">
							<button class="btn btn-primary" type="submit"><i class="fa fa-send"></i> Cập nhật</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<input type="hidden" id="nestable-output">
<script src="assets/js/jquery.nestable.js"></script>

<script>
	var table_sq = '<?php echo $table_sq;?>';
	$("#idForm").submit(function(e) {
		e.preventDefault();
		var form = $(this);
		var formData = form.serializeArray();
		<?php
			if(empty($_GET['id'])){echo'formData.push({ name: "a", value: "add_catm" });';}else{echo'formData.push({ name: "a", value: "edit_catm" });';}
		?>
		formData.push({ name: "type", value: table_sq});
		$.ajax({
			type: "POST",
			url: 'ajax/',
			data: formData,
			success: function(data)
			{
				alert(data);
				if(data == 'Cập nhật thành công!'){
					window.location.href = 'menus';
				}
			}
		});
		
	});
	$(document).on('change', '#cat_group', function() {
		if ($(this).is(':checked')){//To CHECK CHECK BOX IS CHECKED OR NOT
			$('.select2').show();
			}else{
			$('.select2').hide();
		}
	});
	
	
	$(document).ready(function()
	{
		
		var updateOutput = function(e)
		{
			var list   = e.length ? e : $(e.target),
			output = list.data('output');
			if (window.JSON) {
				output.val(window.JSON.stringify(list.nestable('serialize')));//, null, 2));
				} else {
				output.val('Trình duyệt của bạn không hỗ trợ chức năng này, vui lòng quay lại sau.');
			}
		};
		
		// activate Nestable for list 1
		$('#nestable').nestable({
			maxDepth:3,
			group: 1
		})
		.on('change', updateOutput);
		
		
		
		// output initial serialised data
		updateOutput($('#nestable').data('output', $('#nestable-output')));
		
		$('#nestable-menu').on('click', function(e)
		{
			var target = $(e.target),
			action = target.data('action');
			if (action === 'expand-all') {
				$('.dd').nestable('expandAll');
			}
			if (action === 'collapse-all') {
				$('.dd').nestable('collapseAll');
			}
		});
		
		
	});
	$(document).ready(function(){
		$("#load").hide();
		
		$('.dd').on('change', function() {
			$("#load").show();
			
			var dataString = { 
				a : 'save_sort_cat',
				type : table_sq,
				data : $("#nestable-output").val()
			};
			
			$.ajax({
				type: "POST",
				url: "ajax/",
				data: dataString,
				cache : false,
				success: function(data){
					$("#load").hide();
					} ,error: function(xhr, status, error) {
					//alert(error);
				},
			});
		});
		
		$(document).on("click",".edit-button",function() {
			var id = $(this).attr('id');
			window.location.href = 'menus?id='+id;
		});
		$(document).on("click",".del-button",function() {
			
			
			var id = $(this).attr('id');
			var title = $(this).attr('label');
			if (confirm('Bạn có chắc chắn muốn XÓA doanh mục: '+title+'?') == true) {
				
				var a =  $.ajax({
					type: "POST",
					url: "ajax/",
					data: { id : id, a:'del_cat', type:table_sq },
					cache : false,
					success: function(data){
						$("#load").hide();
						$("li[data-id='" + id +"']").remove();
						} ,error: function(xhr, status, error) {
						//alert(error);
					},
				});
				return a
			} 
			/*
				$.confirm({
				message: 'Bạn có chắc chắn muốn XÓA doanh mục <b>'+title+'</b>?',
				title: 'Thông báo',
				template: 'warning',
				labelOk: 'Đồng ý',
				labelCancel: 'Hủy',
				onOk: function() {
				var a =  $.ajax({
				type: "POST",
				url: "?style=delete",
				data: { id : id },
				cache : false,
				success: function(data){
				$("#load").hide();
				$("li[data-id='" + id +"']").remove();
				} ,error: function(xhr, status, error) {
				//alert(error);
				},
				});
				return a
				
				}});
			*/
			
			
		});
		
		
	});
	
	$(document).on('click', '.chonicon', function() {
		$('#myModal').modal('show');
	});
	$(".glyph-icon").click(function() {
		var myClass = $(this).attr("class");
		ret = myClass.replace('glyph-icon ','');
		$('#icon').val(ret);
		$('#myModal').modal('hide');
	});
	
	function readURL(input) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			
			reader.onload = function (e) {
				$('#image_upload_preview').attr('src', e.target.result);
			}
			
			reader.readAsDataURL(input.files[0]);
		}
	}
	function readURL2(input) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			
			reader.onload = function (e) {
				$('#image_upload_preview2').attr('src', e.target.result);
			}
			
			reader.readAsDataURL(input.files[0]);
		}
	}
	function readURL3(input) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			
			reader.onload = function (e) {
				$('#image_upload_preview3').attr('src', e.target.result);
			}
			
			reader.readAsDataURL(input.files[0]);
		}
	}
	
	$("#field-up").change(function () {
		readURL(this);
		var formData = new FormData();
		formData.append('file', $('#field-up')[0].files[0]);
		$.ajax({
			url: "source/icon.php?id=<?php echo$groups;?>", // Change name according to your php script to handle uploading on server
			type: 'post',
			data: formData,
			dataType: 'json',
			processData: false,
			contentType: false,
			error: function(request) {
				alert('Có lỗi đã xảy ra trong khi tải lên ảnh.');
			},
			success: function(json) {
				if(json.loi==0){
					$('#icon').val(json.url);
					}else{
					alert(json.loinhan)
				}
			}
		});
	});
	$("#field-up2").change(function () {
		readURL2(this);
		var formData = new FormData();
		formData.append('file', $('#field-up2')[0].files[0]);
		$.ajax({
			url: "source/icon.php?id=<?php echo$groups;?>", // Change name according to your php script to handle uploading on server
			type: 'post',
			data: formData,
			dataType: 'json',
			processData: false,
			contentType: false,
			error: function(request) {
				alert('Có lỗi đã xảy ra trong khi tải lên ảnh.');
			},
			success: function(json) {
				if(json.loi==0){
					$('#banner1').val(json.url);
					}else{
					alert(json.loinhan)
				}
			}
		});
	});
	$("#field-up3").change(function () {
		readURL3(this);
		var formData = new FormData();
		formData.append('file', $('#field-up3')[0].files[0]);
		$.ajax({
			url: "source/icon.php?id=<?php echo$groups;?>", // Change name according to your php script to handle uploading on server
			type: 'post',
			data: formData,
			dataType: 'json',
			processData: false,
			contentType: false,
			error: function(request) {
				alert('Có lỗi đã xảy ra trong khi tải lên ảnh.');
			},
			success: function(json) {
				if(json.loi==0){
					$('#banner2').val(json.url);
					}else{
					alert(json.loinhan)
				}
			}
		});
	});
	
	$("#menu_surl").change(function(){
		var str = stt = "";
		str = $('#menu_surl :selected').val();
		stt = $('#menu_surl :selected').text();
		$("#cat_url").val(str);
		stt = stt.replace("=", "");
		stt = stt.replace("=", "");
		$("#label").val(stt);
	});
</script>
<style>
	[class^="flaticon-"]:before, [class*=" flaticon-"]:before, [class^="flaticon-"]:after, [class*=" flaticon-"]:after{font-size: 50px;}
	.glyph{display: table;width: 5%;
	float: left;
	display: table;}
	.author-name,.class-name{display:none}
</style>
<style>
	.cf:after {visibility: hidden;display: block;font-size: 0;content: " ";clear: both;height: 0;}* html .cf {zoom: 1;}*:first-child + html .cf {zoom: 1;}html {margin: 0;padding: 0;}body {font-size: 100%;margin: 0;font-family: Arial, sans-serif;color: #505050;font-size: 15px;}h1 {font-size: 1.75em;margin: 0 0 0.6em 0;}a {color: #2996cc;}a:hover {text-decoration: none;}p {line-height: 1.5em;}.small {color: #666;font-size: 0.875em;}.large {font-size: 1.25em;}.dd {position: relative;display: block;margin: 0;padding: 0;max-width: 600px;list-style: none;font-size: 13px;line-height: 20px;}.dd-list {display: block;position: relative;margin: 0;padding: 0;list-style: none;}.dd-list .dd-list {padding-left: 30px;}.dd-collapsed .dd-list {display: none;}.dd-item, .dd-empty, .dd-placeholder {display: block;position: relative;margin: 0;padding: 0;min-height: 20px;font-size: 13px;line-height: 20px;}.dd-handle {display: block;height: 30px;margin: 5px 0;padding: 5px 10px;color: #333;text-decoration: none;font-weight: bold;border: 1px solid #ccc;background: #fafafa;background: -webkit-linear-gradient(top, #fafafa 0%, #eee 100%);background: -moz-linear-gradient(top, #fafafa 0%, #eee 100%);background: linear-gradient(top, #fafafa 0%, #eee 100%);-webkit-border-radius: 3px;border-radius: 3px;box-sizing: border-box;-moz-box-sizing: border-box;}.dd-handle:hover {color: #2ea8e5;background: #fff;}.dd-item > button {display: block;position: relative;cursor: pointer;float: left;width: 25px;height: 20px;margin: 5px 0;padding: 0;text-indent: 100%;white-space: nowrap;overflow: hidden;border: 0;background: transparent;font-size: 18px;line-height: 1;text-align: center;color: #ff7600;}.dd-item > button:before {display: block;position: absolute;width: 100%;text-align: center;text-indent: 0;}.dd-item > button[data-action="collapse"]:before {}.dd-placeholder, .dd-empty {margin: 5px 0;padding: 0;min-height: 30px;background: #f2fbff;border: 1px dashed #b6bcbf;box-sizing: border-box;-moz-box-sizing: border-box;}.dd-empty {border: 1px dashed #bbb;min-height: 100px;background-color: #e5e5e5;background-image: -webkit-linear-gradient( 45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff ), -webkit-linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff);background-image: -moz-linear-gradient( 45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff ), -moz-linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff);background-image: linear-gradient( 45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff ), linear-gradient( 45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff );background-size: 60px 60px;background-position: 0 0, 30px 30px;}.dd-dragel {position: absolute;pointer-events: none;z-index: 9999;}.dd-dragel > .dd-item .dd-handle {margin-top: 0;}.dd-dragel .dd-handle {-webkit-box-shadow: 2px 4px 6px 0 rgba(0, 0, 0, 0.1);box-shadow: 2px 4px 6px 0 rgba(0, 0, 0, 0.1);}.nestable-lists {display: block;clear: both;padding: 0px 0;width: 100%;border: 0;}#nestable-menu {padding: 0;margin: 20px 0;}#nestable-output, #nestable2-output {width: 100%;height: 7em;font-size: 0.75em;line-height: 1.333333em;font-family: Consolas, monospace;padding: 5px;box-sizing: border-box;-moz-box-sizing: border-box;}#nestable2 .dd-handle {color: #fff;border: 1px solid #999;background: #bbb;background: -webkit-linear-gradient(top, #bbb 0%, #999 100%);background: -moz-linear-gradient(top, #bbb 0%, #999 100%);background: linear-gradient(top, #bbb 0%, #999 100%);}#nestable2 .dd-handle:hover {background: #bbb;}#nestable2 .dd-item > button:before {color: #fff;}@media only screen and (min-width: 700px) {.dd {float: left;width: 100%;}.dd + .dd {margin-left: 2%;}}.dd-hover > .dd-handle {background: #2ea8e5 !important;}.dd3-content {display: block;height: 30px;margin: 5px 0;padding: 5px 10px 5px 53px;color: #333;text-decoration: none;font-weight: bold;border: 1px solid #ccc;background: #fafafa;background: -webkit-linear-gradient(top, #fafafa 0%, #eee 100%);background: -moz-linear-gradient(top, #fafafa 0%, #eee 100%);background: linear-gradient(top, #fafafa 0%, #eee 100%);-webkit-border-radius: 3px;border-radius: 3px;box-sizing: border-box;-moz-box-sizing: border-box;}.dd3-content:hover {color: #2ea8e5;background: #fff;}.dd-dragel > .dd3-item > .dd3-content {margin: 0;}.dd3-item > button {margin-left: 30px;}.dd3-handle {position: absolute;margin: 0;left: 0;top: 0;cursor: pointer;width: 30px;text-indent: 100%;white-space: nowrap;overflow: hidden;border: 1px solid #aaa;background: #ddd;background: -webkit-linear-gradient(top, #ddd 0%, #bbb 100%);background: -moz-linear-gradient(top, #ddd 0%, #bbb 100%);background: linear-gradient(top, #ddd 0%, #bbb 100%);border-top-right-radius: 0;border-bottom-right-radius: 0;}.dd3-handle:before {color: #2996cc;display: block;position: absolute;left: 0;top: 6px;width: 100%;text-align: center;text-indent: 0;font-size: 15px;font-weight: normal;}.dd3-handle:hover {background: #ddd;}.del-button {cursor: pointer;text-decoration: none;}.edit-button {cursor: pointer;text-decoration: none;}.span-right {float: right;}.btn-success {color: #fff;background-color: #5eb95e;border-color: #5eb95e;}.btn-success:hover, .btn-success:focus, .btn-success:active, .btn-success.active {color: #fff;background-color: #429842;border-color: #429842;}.btn-primary {color: #fff;background-color: #5a98de;border-color: #5a98de;}.btn-primary:hover, .btn-primary:focus, .btn-primary:active, .btn-primary.active {color: #fff;background-color: #0a6999;border-color: #0a6999;}.btn-warning {color: #fff;background-color: #f37b1d;border-color: #f37b1d;}.btn-warning:hover, .btn-warning:focus, .btn-warning:active, .btn-warning.active {color: #fff;background-color: #c85e0b;border-color: #c85e0b;}.btn {display: inline-block;box-sizing: border-box;cursor: pointer;text-align: center;font-weight: 400;white-space: nowrap;vertical-align: middle;-moz-padding-start: npx;-moz-padding-end: npx;border: solid 1px #ddd;width: auto;padding: 9px;-webkit-transition: background-color 0.1s linear;-moz-transition: background-color 0.1s linear;-o-transition: background-color 0.1s linear;transition: background-color 0.1s linear;}.btn, .btn.size-M {padding: 4px 12px;}.input-text, .textarea {box-sizing: border-box;border: solid 1px #ddd;width: 100%;-webkit-transition: all 0.2s linear 0s;-moz-transition: all 0.2s linear 0s;-o-transition: all 0.2s linear 0s;transition: all 0.2s linear 0s;}.input-text, .btn, .input-text.size-M, .btn.size-M {font-size: 14px;height: 31px;line-height: 1.42857;padding: 4px;}.breadcrumb {border-bottom: 1px solid #e5e5e5;line-height: 39px;height: 39px;overflow: hidden;}.breadcrumb span {padding: 0 5px;}@media (max-width: 767px) {.breadcrumb > .container {padding: 0;}}.breadcrumb {background-color: #f5f5f5;padding: 0 20px;position: relative;z-index: 99;}@media (max-width: 767px) {.breadcrumb {padding: 0 15px;}.show_iframe {-webkit-overflow-scrolling: touch;overflow-y: scroll;}}.l, .f-l {float: left !important;_display: inline;}.r, .f-r {float: right !important;_display: inline;}.radius {border-radius: 4px;}.page-container {padding: 20px;}.span-right i:hover {color: white !important;background: #038003 !important;cursor: pointer !important;}.span-right i {padding: 4px;border: 1px solid;border-radius: 50%;top: -3px;}.tooltip-inner {background-color: #2196f3 !important;}.tooltip-arrow {border-top-color: #2196f3 !important;}.container {display: block;position: relative;padding-left: 35px;margin-bottom: 25px;cursor: pointer;font-size: 22px;-webkit-user-select: none;-moz-user-select: none;-ms-user-select: none;user-select: none;}.container input {position: absolute;opacity: 0;cursor: pointer;}.checkmark {position: absolute;top: 0;left: 0;height: 25px;width: 25px;background-color: #eee;}.container:hover input ~ .checkmark {background-color: #ccc;}.container input:checked ~ .checkmark {background-color: #2196f3;}.checkmark:after {content: "";position: absolute;display: none;}.container input:checked ~ .checkmark:after {display: block;}.container .checkmark:after {left: 9px;top: 5px;width: 5px;height: 10px;border: solid white;border-width: 0 3px 3px 0;-webkit-transform: rotate(45deg);-ms-transform: rotate(45deg);transform: rotate(45deg);}.inputs tr {height: 37px;}.inputs tr td {height: 37px;vertical-align: middle;}
</style>																																																																										