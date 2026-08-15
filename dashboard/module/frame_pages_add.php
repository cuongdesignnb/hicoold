<?php
    $pro_id=isset($_GET['id'])?($_GET['id']): '';
	$product_id=isset($_GET['id'])?($_GET['id']): '';
	$copy=isset($_GET['copy'])?($_GET['copy']): '';
	$new=isset($_GET['new'])?($_GET['new']): '';
	$edit=isset($_GET['edit'])?($_GET['edit']): '';
	$product_id=isset($_GET['id'])?($_GET['id']): '';
	$arraygy='';
	$pro=array(); 
	$ac=isset($_GET['ac'])?($_GET['ac']): '';
	if(!empty($edit)){
		$db->where('tintuc_id',$edit);
		$pro = $db->getOne("pages");
	}
	if(!empty($copy)){
		$db->where('tintuc_id',$edit);
		$pro = $db->getOne("pages");
	}
    ?>
    <script src="assets/js/select2/select2.full.min.js"></script><div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Thêm / Sửa trang</h4>
			</div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
                            <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
                        <li class="breadcrumb-item">Trang</li>
                        <li class="breadcrumb-item active"> Thêm / Sửa trang</li>
				</ol>
			</div>
		</div>
	</div>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="ssss col-sm-12"> 
            <div class="card">
                <div class="card-body">
					<form action="" method="post" id="product_add" enctype="multipart/form-data" accept-charset="utf-8">
						<div class="form-group col-sm-12 btm_border">
							<?php
								if($copy!=''){echo '<input type="hidden" name="btCopy" value="ok" style="display:none;"/> ';
									}else if($edit!=''){echo '<input type="hidden" name="btEdit" value="'.$edit.'" style="display:none;"/> ';
									}else{echo '<input type="hidden" name="btNew" value="ok" style="display:none;"/> ';
								}
							?>
							<input type="hidden" name="csrf_test_name" value="07d8477be5f5a7fe1cd6348bd99610b2" style="display:none;"/> 
							<input type="hidden" name="a" value="add_page" style="display:none;"/> 
							<label class="col-sm-12 control-label" for="demo-hor-1">Tiêu đề trang</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['tintuc_name_vn'];?>" name="tintuc_name_vn" id="tintuc_name_vn" placeholder="Tiêu đề trang" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="tintuc_url">Đường dẫn</label> 
							<div class="col-sm-12"><input type="text" value="<?php if(!empty($copy)){$nu = '-'.substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyz"), 0, 1);}else{$nu ='';} echo @$pro['tintuc_url'].$nu;?>" name="tintuc_url" id="product_url" placeholder="Đường dẫn" class="form-control"><span id="review_url"><?php if(isset($pro['tintuc_url'])){echo 'https://'.$_SERVER['SERVER_NAME'].'/'.$pro['tintuc_url'].'';};?></span>
								<style>
									span#review_url {
									font-size: 12px;
									color: #999;
									}
								</style>
							</div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="form-label col-12" for="validationCustom05">Hình đại diện</label>
							<input type="text" style="width:50%;float: left;" data-toggle="tooltip" class="form-control" name="tintuc_thumb" value="<?php echo @$pro['tintuc_thumb'];?>" data-original-title="Url hình đại diện" id="icon" placeholder="Url hình đại diện" required>
							<div class="fileinputs" style="float: left;">
								<div class="image-upload">
									<label id="upload_previews" for="field-up">
										<img id="image_upload_preview" style="max-height:36px;" src="assets/images/placeholder.jpg"/>
									</label>
									<input type="file" title="Upload" accept="image/*" size="40" id="field-up"  class="file" style="display:none;">
								</div>
							</div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="demo-hor-2">Thể loại</label> 
							<div class="col-sm-12">
								<select class="form-select" data-placeholder="Chọn thể loai" tabindex="2" data-hide-disabled="true" id="tintuc_cat" name="tintuc_cat">
									<option value="0">===Chọn thể loại===</option>
									<?php
										
										$mnr= Array ("cat_id", "cat_name", "cat_desc", "cat_icon", "cat_status", "cat_stt", "cat_parent");
										$db->where ("cat_parent", 0);
										$db->orderBy("cat_stt","asc");
										$mnr = $db->get ("cat_pages", null, $mnr);
										if ($db->count > 0){
											$i=1;$sf='';
											foreach ($mnr as $mnr) {
												if($pro['tintuc_cat']==$mnr['cat_id'])$sf=' selected';
												echo'<option'.$sf.' value="'.$mnr['cat_id'].'" >'.$mnr['cat_name'].'</option>';
												$sf='';
											}
										}
									?>
								</select>
							</div>
						</div>
						
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="demo-hor-13">Miêu tả</label> 
							<div class="col-sm-12"><textarea rows="10" class="form-control" id="summernotes" contenteditable="true" runat="server" data-height="100" name="tintuc_desc_vn" data-name="tintuc_desc_vn"><?php echo @$pro['tintuc_desc_vn'];?></textarea> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="demo-hor-13">Giới thiệu chi tiết</label> 
							<div class="col-sm-12"><textarea rows="1" class="form-control editor" id="summernotes" contenteditable="true" name="tintuc_content_vn" data-name="tintuc_content_vn"> <?php echo @stripslashes($pro['tintuc_content_vn']);?></textarea></div>
						</div>
						<div class="form-group col-sm-12">
							<label class="col-sm-12 control-label" for="demo-hor-1">Meta Title</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['tintuc_title'];?>" name="tintuc_title" id="tintuc_title" placeholder="Meta Title" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12">
							<label class="col-sm-12 control-label" for="demo-hor-1">Meta Description</label> 
							<div class="col-sm-12"> <textarea placeholder="Meta Description" rows="3" class="form-control" name="tintuc_description" data-name="tintuc_description"><?php echo @$pro['tintuc_description'];?></textarea></div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="demo-hor-1">Meta Keywords</label> 
							<div class="col-sm-12"><em>Cách nhau bởi dấu phẩy (,)</em> <textarea placeholder="Meta Keywords" rows="3" class="form-control" name="tintuc_keywords" data-name="tintuc_keywords"><?php echo @$pro['tintuc_keywords'];?></textarea></div>
						</div>
						<hr>
						
						
						
						
						<div class="form-group col-sm-12 btm_border">
							<div id="more_additional_options">
								
								
								<?php
								if(!empty($pro['tintuc_contents_vn'])){
									$all_op = json_decode($pro['tintuc_contents_vn'],true);
									$x = $r = 0;
										foreach($all_op as $i=>$row1){
											$r = 1;
											$x++;
											if($row1['type'] != 'tuychon'){
												echo'
												
												<div class="form-group row border mt-5 pt-3 mb-5 pb-3" data-no="'.$row1['no'].'">
												<div class="col-sm-6">
												<input type="text" name="op_title[]" class="form-control" value="'.$row1['title'].'" placeholder="Tên nhóm">
												</div>
												<div class="col-sm-5">
												<select class="demo-chosen-select op_type" name="op_type[]" >
												<option value=""';if($row1['type'] == ''){ echo 'selected'; }echo' >(none)</option>
												<option value="1"';if($row1['type'] == '1'){ echo 'selected'; }echo' >1 Cột</option>
												<option value="2"';if($row1['type'] == '2'){ echo 'selected'; }echo' >2 Cột</option>
												<option value="3"'; if($row1['type'] == '3'){ echo 'selected'; } echo'>3 Cột</option>
												<option value="4"'; if($row1['type'] == '4'){ echo 'selected'; } echo'>4 Cột</option>
												<option value="text"'; if($row1['type'] == 'text'){ echo 'selected'; } echo'>Khách hàng nhập</option>
												<option value="texts"'; if($row1['type'] == 'texts'){ echo 'selected'; } echo'>Nội dung</option>
												<option value="single_select"'; if($row1['type'] == 'single_select'){ echo 'selected'; } echo'>Dropdown Single Select</option>
												<option value="multi_select"'; if($row1['type'] == 'multi_select'){ echo 'selected'; } echo'>Dropdown Multi Select</option>
												<option value="radio"'; if($row1['type'] == 'radio'){ echo 'selected'; } echo'>Radio</option>
												</select>
												</div>
												<div class="col-sm-1">
												<span class="remove_it_o rmo btn btn-danger btn-icon btn-circle icon-lg" onclick="delete_row(this)"> <i class="fa fa-trash"></i></span>
												</div>
												<div class="col-sm-12 options">';
												
												$final = array();
												if(!empty($row1['option']['noidung'])){
													foreach ($row1['option']['noidung'] as $n => $row) {
														$final[] = array(
														'noidung' => $row,
														'images' => $row1['option']['images'][$n]
														);
													}
												}
												foreach ($final as $key => $row2) { 
													$rn=rand();
													echo '
													<div class="row">
													<div class="col-sm-11">
													<div class="row">
													<div class="col-sm-11">
													<input type="text" name="op_img'.$row1['no'].'[]" data-toggle="tooltip" class="op_img'.$rn.' form-control" value="'.$row2['images'].'" placeholder="Banner (nếu có)">
													</div>
													<div class="col-sm-1">
													<div class="fileinputs" style="float: left;"><div class="image-upload"><label id="upload_previews" for="field-up2'.$rn.'"><img id="image_upload_preview2" class="image_upload_previews'.$rn.'" style="max-height:36px;" src="../'.$row2['images'].'"/></label><input type="file" title="Upload" accept="image/*" data-id="'.$rn.'" size="40" id="field-up2'.$rn.'" class="file upload_img" style="display:none;"></div></div>
													</div>
													</div>
													<textarea rows="1" class="form-control editor" name="op_set'.$row1['no'].'[]">'.$row2['noidung'].'</textarea>
													</div>
													<div class="col-sm-1">
													<span class="remove_it_n rmon btn btn-danger btn-icon btn-circle icon-sm" onclick="delete_row(this)"><i class="fa fa-trash"></i></span>
													</div>
													</div>';
												}
												echo'</div>
												
																<div class="col-sm-12">
																	<div class="col-sm-12 options margin-bottom-10 row"></div><br>
																	<div class="btn btn-success btn-labeled pull-right add_op"><i class="fa fa-plus"></i> Thêm nội dung</div>
																</div>
												<input type="hidden" name="op_no[]" value="'.$row1['no'].'" >
												</div>
												';
											?> 
											<?php
											}}
									}
								?>
								
								
								
							</div>
						</div>
						<div class="form-group col-sm-12 btm_border text-center">
							<div class="col-sm-12">
								<em>Nếu bạn cần thêm lựa chọn lựa chọn cho khách hàng của sản phẩm này, xin vui lòng bấm vào đây.</em>
							</div>
							<div class="col-sm-12">
								<div id="more_option_btn" class="btn btn-warning btn-labeled"><i class="fa fa-plus"></i> Thêm tùy chọn nội dung</div>
							</div>
						</div>
						<input type="hidden" id="option_count" value="<?php if($r == 1){ echo $x; } else { echo '0'; } ?>">
						
						<script>
							function delete_row(){                  
							}
							$('body').on('click', '.rmo', function(){
								$(this).parent().parent().remove();
							});
							
							$('body').on('click', '.rmon', function(){
								var co = $(this).closest('.form-group').data('no');
								$(this).parent().parent().remove();
								if($(this).parent().parent().parent().html() == ''){
									$(this).parent().parent().parent().html(''
									+'   <input type="hidden" name="op_set'+co+'[]" value="none" >'
									);
								}
							});
							function set_select(){
								$('.form-select,select').select2();
								
								
        tinymce.init({
            selector:'.editor',  // change this value according to your HTML
            language: 'vi_VN',
            entity_encoding : 'raw',
            images_upload_base_path: '/some/basepath',
            images_upload_credentials: true,
            images_upload_handler: function (blobInfo, success, failure) {
                var xhr, formData;
                
                xhr = new XMLHttpRequest();
                xhr.withCredentials = false;
                xhr.open('POST', 'source/uploads.php');
                
                xhr.onload = function() {
                    var json;
                    
                    if (xhr.status != 200) {
                        failure('HTTP Error: ' + xhr.status);
                        return;
                    }
                    
                    json = JSON.parse(xhr.responseText);
                    
                    if (!json || typeof json.location != 'string') {
                        failure('Invalid JSON: ' + xhr.responseText);
                        return;
                    }
                    
                    success(json.location);
                };
                
                formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                
                xhr.send(formData);
            },
            fontsize_formats: "8pt 9pt 10pt 11pt 12pt 14pt 18pt 24pt 30pt 36pt 48pt 60pt 72pt 96pt",
            theme: 'modern',
            plugins: 'autoresize print preview searchreplace autolink directionality visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists textcolor wordcount imagetools contextmenu colorpicker textpattern help code',
            toolbar1: 'fontselect fontsizeselect formatselect | bold italic strikethrough forecolor backcolor | link | alignleft aligncenter alignright alignjustify  | numlist bullist outdent indent  | removeformat | fullscreen',
            image_advtab: true,
            
            theme_advanced_buttons3_add : "fullscreen",
            fullscreen_new_window : true,
            fullscreen_settings : {
                theme_advanced_path_location : "top"
            },
            
            statusbar: false,
            setup: function (editor) {
                editor.on('change', function () {
                    editor.save();
                });
            },
            
        });
								function readURL(input,id) {
									if (input.files && input.files[0]) {
										var reader = new FileReader();
										
										reader.onload = function (e) {
											$('.image_upload_previews'+id).attr('src', e.target.result);
										}
										
										reader.readAsDataURL(input.files[0]);
									}
								}				
								$(".upload_img").change(function () {
									readURL(this,$(this).data('id'));
									var formData = new FormData();
									formData.append('file', $(this)[0].files[0]);
									$.ajax({
										url: "source/icon.php", // Change name according to your php script to handle uploading on server
										type: 'post',
										context: this,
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
												$('.op_img'+$(this).data('id')).val(json.url);
												// $(this).parent('.row').find(".image_link").val(json.url)
												}else{
												alert(json.loinhan)
											}
										}
									});
								});
							}
							function option_count(type){
								var count = $('#option_count').val();
								if(type == 'add'){
									count++;
								}
								if(type == 'reduce'){
									count--;
								}
								$('#option_count').val(count);
							}
							$("#more_option_btn").click(function(){
								option_count('add');
								var co = $('#option_count').val();
								$("#more_additional_options").append(''
								+'<div class="form-group row border mt-5 pt-3 mb-5 pb-3" data-no="'+co+'">'
								+'    <div class="col-sm-6">'
								+'        <input type="text" name="op_title[]" class="form-control"  placeholder="Tên nhóm">'
								+'    </div>'
								+'    <div class="col-sm-5">'
								+'        <select class="demo-chosen-select op_type" name="op_type[]" >'
								+'            <option value="">Không</option>'
								+'            <option value="1">1 Cột</option>'
								+'            <option value="2">2 Cột</option>'
								+'            <option value="3">3 Cột</option>'
								+'            <option value="4">4 Cột</option>'
								+'            <option value="texts">Nội dung</option>'
								+'            <option value="single_select">Dropdown Single Select</option>'
								+'            <option value="multi_select">Dropdown Multi Select</option>'
								+'            <option value="radio">Radio</option>'
								+'        </select>'
								+'    </div>'
								+'    <div class="col-sm-1">'
								+'        <span class="remove_it_o rmo btn btn-danger btn-icon btn-circle icon-lg" onclick="delete_row(this)"> <i class="fa fa-trash"></i></span>'
								+'    </div>'
								+'    <div class="col-sm-12 options">'
								+'          <input type="hidden" name="op_set'+co+'[]" value="none" >'
								+'          <input type="hidden" name="op_val'+co+'[]" value="none" >'
								+'    </div>'
								+'    <input type="hidden" name="op_no[]" value="'+co+'" >'
								+'</div>'
								);
								set_select();
							});
							$("#more_additional_options").on('click','.add_op',function(){
								var co = $(this).closest('.form-group').data('no');
								var idg = (Math.floor(Math.random()*126)+621);
								$(this).closest('.col-sm-12').find(".options").append(''
								+'        <div class="row">'
								+'        <div class="col-sm-11">'
								+'        <div class="row">'
								+'        <div class="col-sm-11">'
								+'          <input type="text" name="op_img'+co+'[]" data-toggle="tooltip" class="op_img'+idg+' form-control" value="" placeholder="Banner (nếu có)">'
								+'        </div>'
								+'        <div class="col-sm-1">'
								+'        <div class="fileinputs" style="float: left;"><div class="image-upload"><label id="upload_previews" for="field-up2'+idg+'"><img id="image_upload_preview2" class="image_upload_previews'+idg+'" style="max-height:36px;" src="assets/images/placeholder.jpg"/></label><input type="file" title="Upload" accept="image/*" data-id="'+idg+'" size="40" id="field-up2'+idg+'" class="file upload_img" style="display:none;"></div></div>'
								+'        </div>'
								+'        </div>'
								+'          <textarea rows="1" class="form-control editor" name="op_set'+co+'[]"></textarea>'
								+'        </div>'
								+'        <div class="col-sm-1">'
								+'          <span class="remove_it_n rmon btn btn-danger btn-icon btn-circle icon-sm" onclick="delete_row(this)"><i class="fa fa-trash"></i></span>'
								+'        </div>'
								+'        </div>'
								);
								set_select();
							});
							
							$("#more_additional_options").on('change','.op_type',function(){
								var co = $(this).closest('.form-group').data('no');
								if($(this).val() !== 'text' && $(this).val() !== ''){
									$(this).parent().parent().closest('div').find(".options").html(''
									+'    <div class="col-sm-12">'
									+'        <div class="col-sm-12 options margin-bottom-10 row"></div><br>'
									+'        <div class="btn btn-success btn-labeled pull-right add_op"><i class="fa fa-plus"></i> Thêm nội dung</div>'
									+'    </div>'
									);
									} else if ($(this).val() == 'text' || $(this).val() == ''){
									$(this).closest('div').find(".options").html(''
									+'    <input type="hidden" name="op_set'+co+'[]" value="none" ><input type="hidden" name="op_val'+co+'[]" value="none" >'
									);
								}
							});
							set_select();
						</script>	
						
						<style>
							.options > div:hover {
							background-color: inherit;
							}.options {
							gap: initial;
							}.options > div {
							border: none;
							}
						</style>
						
						<hr>
						<div class="form-group col-sm-12 btm_border">
							<div class="col-12">
								<div class="form-completed text-center">
									<button class="btn btn-primary" id="nextbtn" onclick="add_pro_submit();" type="button">Cập nhật <i class="fa fa-paper-plane-o proceed-next pe-2"></i></button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
	
    function add_pro_submit() {
        $.ajax({
            type: "POST",
            url: "ajax/",
            data: $('#product_add').serialize(), // serializes the form's elements.
            beforeSend: function( xhr ) {
                $('#successful-v-wizard').html('<div class="form-completed text-center"><img src="assets/images/ajax-loader.gif" alt="successful"><h6>Đang tải lên, vui lòng chờ trong giây lát.</h6></div>');
			},
            success: function(data)
            {
                if(data == 1){
					alert('Đã cập nhật thành công!');
                    window.location.href = 'pages';
                    // location.reload();
					}else{
					alert(data);
				}
			}
		});
	}
    
	function readURL(input) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			
			reader.onload = function (e) {
				$('#image_upload_preview').attr('src', e.target.result);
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
	
	$("#tintuc_name_vn").change(function () {
        $('#tintuc_title').val(this.value);
		$.ajax({
			type: 'POST',
			url: 'ajax/',
			data: {
				'a': 'check_url',
				'name': this.value
			},
			success: function(data) {
				$('#product_url').val(data.replace(/\s/g, ''));
				$('#review_url').text('https://<?php echo $_SERVER['SERVER_NAME'];?>/'+data.replace(/\s/g, '')+'');
			}
		});
	});
	
	$("#product_url").change(function () {
		$.ajax({
			type: 'POST',
			url: 'ajax/',
			data: {
				'a': 'check_url',
				'name': this.value
			},
			success: function(data) {
				$('#product_url').val(data.replace(/\s/g, ''));
				$('#review_url').text('https://<?php echo $_SERVER['SERVER_NAME'];?>/ten-danh-muc/'+data.replace(/\s/g, '')+'.html');
			}
		});
	});
</script>																									