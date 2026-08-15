<div class="container-fluid">
	<div class="page-title">
		<div class="row">
			<div class="col-6">
				<h4>Quản hạng thành viên</h4>
			</div>
			<div class="col-6">
				<ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
							<use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
						<li class="breadcrumb-item">Quản hạng thành viên</li>
						<li class="breadcrumb-item active">Danh sách hạng thành viên</li>
				</ol>
			</div>
		</div>
	</div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
	<div class="row">
		<!-- Zero Configuration  Starts-->
		<div class="col-sm-6">
			<div class="card">
				<div class="card-body">
                    <div class="table-responsive">
						<table id="product_list" class="table table-bordered table-hover">
							<thead>
								<tr>
									<th style="width:20px;">STT</th>
									<th>Tên hạng</th>
									<th>Số điểm</th>
									<th>Hình ảnh</th>
									<th style="width:150px;">Hành Động</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
		
        <div class="ssss col-sm-6"> 
            <div class="card">
                <div class="card-body">
					<form action="" method="post" id="product_add" enctype="multipart/form-data" accept-charset="utf-8">
						<div class="form-group col-sm-12 btm_border">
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
									$db->where('level_id ',$edit);
									$pro = $db->getOne("user_level");
								}
								if(!empty($copy)){
									$db->where('level_id ',$edit);
									$pro = $db->getOne("user_level");
								}
								if($copy!=''){echo '<input type="hidden" name="btCopy" value="ok" style="display:none;"/> ';
									}else if($edit!=''){echo '<input type="hidden" name="btEdit" value="'.$edit.'" style="display:none;"/> ';
									}else{echo '<input type="hidden" name="btNew" value="ok" style="display:none;"/> ';
								}
							?>
							<input type="hidden" name="a" value="add_users_level" style="display:none;"/> 
							<label class="col-sm-12 control-label" for="user_hoten">Tên cấp độ</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['level_ten'];?>" name="user_hoten" id="user_hoten" placeholder="Tên cấp độ" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="user_name">Điểm tối thiểu</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['level_diem'];?>" name="user_name" id="user_name" placeholder="Số điểm tối thiểu" class="form-control"> </div>
						</div>
						
						<div class="col-12">
							<label class="col-sm-12 control-label" for="validationCustom05">Hình ảnh</label>
							<input type="text" style="width:50%;float: left;" name="level_img" data-toggle="tooltip" class="form-control" value="<?php echo @$pro['level_img'];?>" data-original-title="Icon" id="banner1" placeholder="Hình ảnh" required>
							<div class="fileinputs" style="float: left;">
								<div class="image-upload">
									<label id="upload_previews" for="field-up2">
										<img id="image_upload_preview2" style="max-height:36px;" src="assets/images/placeholder.jpg"/>
									</label>
									<input type="file" title="Upload" accept="image/*" size="40" id="field-up2" class="file" style="display:none;">
								</div>
							</div>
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

<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<!--script src="assets/js/datatable/datatables/datatable.custom.js"></script-->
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
                if(data == 'Cập nhật thành công!'){
					alert('Đã cập nhật thành công!');
                    window.location.href = 'users_level';
                    // location.reload();
					}else{
					alert(data);
				}
			}
		});
	}
	(function ($) {
		"use strict";
		var init = function(){
			
			var e = 0,table = $('#product_list').DataTable({
				"ajax": {
					"url": "ajax/",
					"type": "POST",
					"data": function (d) {
						d.a = "user_level";
					}
				},
				createdRow: function(t, e, n) {
					$(t).attr("id", "row_" + e[6])
				},
				lengthMenu: [
				[10, 25, 50, 100, -1],
				[10, 25, 50, 100, "Tất cả"]
				],
				"columnDefs": [{
					"targets": 1,
					"class": "infosub",
					"orderable": false,
					'createdCell': function(td, cellData, rowData, row, col) {
						$(td).attr('data-id', '' + rowData[4]);
					},
					"defaultContent": ""
					},{
					"targets": -1,
					"class": "adsgdas",
					"data": null,
					"render": function(data, type, full, meta) {
						return ' <ul class="action"> <li class="edit"> <a href="#"><i class="icon-pencil-alt"></i></a></li> <li class="delete"><a href="#"><i class="icon-trash"></i></a></li></ul>';
					}
				}],
				dom: "BRfrtlip",
				select: {
					style: "multi"
				},
				language: {
					select: {
						rows: "%d hàng được chọn"
					}
				}
			});
			$('#product_list tbody').on('click', '.edit', function() {
				var data = table.row($(this).parents('tr')).data();
				window.location.href = "users_level?edit="+data[4];
			});
			$('#product_list tbody').on('click', '.delete', function() {
				var data = table.row($(this).parents('tr')).data();
				var datas = $(this).parents('tr');
				if (confirm('Bạn có chắc chắn muốn XÓA hạng thành viên này không thể phục hồi') == true) {
					
					var a = $.ajax({
						url: 'ajax/',
						data: {
							"a": 'user_del_level',
							"id": data[4]
						},
						type: 'post',
						success: function(result) {
							datas.fadeOut("slow");
						}
					});
					datas.fadeOut("slow");
					return a
				}
			});
			
		}
		
		// for ajax to init again
		init();
		
	function readURL2(input) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			
			reader.onload = function (e) {
				$('#image_upload_preview2').attr('src', e.target.result);
			}
			
			reader.readAsDataURL(input.files[0]);
		}
	}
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
	})(jQuery);
</script>			