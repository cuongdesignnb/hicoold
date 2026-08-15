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
		$pro = $db->getOne("news");
	}
	if(!empty($copy)){
		$db->where('tintuc_id',$edit);
		$pro = $db->getOne("news");
	}
    ?><div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Thêm / Sửa tin tức</h4>
			</div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
                            <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
                        <li class="breadcrumb-item">tin tức</li>
                        <li class="breadcrumb-item active"> Thêm / Sửa tin tức</li>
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
						<input type="hidden" name="a" value="add_new" style="display:none;"/> 
						<label class="col-sm-12 control-label" for="demo-hor-1">Tiêu đề tin tức</label> 
						<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['tintuc_name_vn'];?>" name="tintuc_name_vn" id="tintuc_name_vn" placeholder="Tiêu đề tin tức" class="form-control"> </div>
						<div class="col-sm-12 mt-2">
                         <button type="button" class="btn btn-info btn-sm" onclick="generateNewsContent()">
                         <i class="fa fa-magic"></i> Tự động sinh nội dung & SEO
                         </button>
                         <span id="news-ai-status" style="margin-left: 10px; font-style: italic;"></span>
                        </div>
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
									$mnr = $db->get ("cat_news", null, $mnr);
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
						<label class="col-sm-12 control-label" for="demo-hor-13">Mô tả ngắn</label> 
						<div class="col-sm-12"><textarea rows="10" class="form-control" id="news_desc_ai" contenteditable="true" runat="server" data-height="100" name="tintuc_desc_vn" data-name="tintuc_desc_vn"><?php echo @$pro['tintuc_desc_vn'];?></textarea> </div>
					</div>
					<div class="form-group col-sm-12 btm_border">
						<label class="col-sm-12 control-label" for="demo-hor-13">Giới thiệu chi tiết</label> 
						<div class="col-sm-12"><textarea rows="1" class="form-control editor" id="news_content_ai" contenteditable="true" name="tintuc_content_vn" data-name="tintuc_content_vn"> <?php echo @stripslashes($pro['tintuc_content_vn']);?></textarea></div>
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
					<div class="form-group col-sm-12 btm_border">
						<div class="form-completed text-center">
							<button class="btn btn-primary" id="nextbtn" onclick="add_pro_submit();" type="button">Cập nhật <i class="fa fa-paper-plane-o proceed-next pe-2"></i></button>
						</div>
					</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
function generateNewsContent() {
    const title = document.getElementById('tintuc_name_vn').value;
    if (!title.trim()) {
        alert('Vui lòng nhập tiêu đề tin tức.');
        return;
    }

    const btn = event.target;
    const statusEl = document.getElementById('news-ai-status');

    btn.disabled = true;
    statusEl.innerText = '⏳ Đang sinh nội dung từ AI...';

    fetch('/dashboard/lib/auto-news.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'title=' + encodeURIComponent(title)
    })
    .then(res => res.json())
    .then(data => {
        if (data.error) {
            statusEl.innerText = '❌ Lỗi AI: ' + data.error;
            btn.disabled = false;
            return;
        }

        // ✅ Gán mô tả ngắn - tự động nhận dạng textarea thường hoặc TinyMCE
        const descField = document.getElementById('news_desc_ai');
        if (tinymce.get('news_desc_ai')) {
            tinymce.get('news_desc_ai').setContent(data.description || '');
        } else if (descField) {
            descField.value = data.description || '';
        }

        // ✅ Gán nội dung chi tiết (TinyMCE bắt buộc)
        if (tinymce.get('news_content_ai')) {
            tinymce.get('news_content_ai').setContent(data.content || '');
        }

        // ✅ Gán trường SEO
        document.querySelector('input[name="tintuc_title"]').value = data.meta_title || '';
        document.querySelector('textarea[name="tintuc_description"]').value = data.meta_description || '';
        document.querySelector('textarea[name="tintuc_keywords"]').value = data.meta_keywords || '';

        statusEl.innerText = '✅ Đã sinh nội dung & SEO từ AI'
        btn.disabled = false;
    })
    .catch(err => {
        console.error(err);
        statusEl.innerText = '❌ Lỗi khi gọi AI';
        btn.disabled = false;
    });
}
</script>
<script>
	
    function add_pro_submit() {
    // Đồng bộ nội dung từ tất cả trình TinyMCE về textarea trước khi submit
    if (typeof tinymce !== "undefined") {
        tinymce.triggerSave();
    }

    $.ajax({
        type: "POST",
        url: "ajax/",
        data: $('#product_add').serialize(), // gửi toàn bộ form
        beforeSend: function(xhr) {
            $('#successful-v-wizard').html(
                '<div class="form-completed text-center">' +
                    '<img src="assets/images/ajax-loader.gif" alt="Đang tải...">' +
                    '<h6>Đang tải lên, vui lòng chờ trong giây lát.</h6>' +
                '</div>'
            );
        },
        success: function(data) {
            if (data == 1) {
                alert('✅ Đã cập nhật thành công!');
                window.location.href = 'news';
            } else {
                alert('❌ Lỗi: ' + data);
            }
        },
        error: function(xhr, status, error) {
            alert('❌ Lỗi hệ thống: ' + error);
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