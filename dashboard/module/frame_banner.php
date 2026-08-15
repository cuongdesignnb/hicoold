<?php
	$get_id = isset($_GET['edit'])?$_GET['edit']:0;
	if($get_id !=0){
			$banner = $db->where('banner_id',$get_id)->getOne('banner');
		}
	?><div class="container-fluid">
	<div class="page-title">
		<div class="row">
			<div class="col-6">
				<h4>Quản lý banner</h4>
			</div>
			<div class="col-6">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="index.html">                                       
						<svg class="stroke-icon">
							<use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
						<li class="breadcrumb-item">Quản lý banner</li>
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
					
					<table id="product_list" class="table table-bordered table-hover">
						<thead>
							<tr>
								<th style="width:20px;">STT</th>
								<th>Tên</th>
								<th>Vị trí</th>
								<th>Hình ảnh</th>
								<th style="width:150px;">Hành Động</th>
							</tr>
						</thead>
					</table>
					
					
					
				</div>
			</div>
		</div>
		<div class="col-xl-6">
			<div class="card height-equal">
				<div class="card-header">
					<h4>Thêm mới / Chỉnh sửa Banner</h4>
				</div>
				<div class="card-body">
					<form class="row g-3 needs-validation custom-input" novalidate=""  action="" id="idForm" method="post" accept-charset="utf-8">
						<div class="col-12">
							<label class="form-label" for="validationCustom01">Tên Banner</label>
							<input type="text" data-toggle="tooltip" name="banner_name" class="form-control" data-original-title="Nhập tên banner" id="label" placeholder="Tên banner" value="<?php echo @$banner['banner_name'];?>" required>
							<input type="hidden" name="banner_id" value="<?php echo @$banner['banner_id'];?>" required>
						</div>
						<div class="col-12">
							<label class="col-sm-12 col-form-label" for="inputPassword1">Đường dẫn</label>
							<input type="text" data-toggle="tooltip" class="form-control" data-original-title="Đường dẫn danh mục" name="banner_url" id="banner_url" id="banner_url" placeholder="Đường dẫn " value="<?php echo @$banner['banner_url'];?>" required>
						</div>
						<div class="col-12">
							<label class="form-label col-12" for="validationCustom05">Vị trí</label>
							<div class="col-12">
								<select class="form-control" name="theloai" id="theloai">
									<option value="9999999">Slide trang chủ</option>
									<option value="9999998">Trang chủ 2</option>
									<option value="9999997">Banner danh mục</option>
									<option value="9999996">Aside tin tức</option>
									<option value="9999995">Top</option>
									<option value="9999994">Footer</option>
									<option value="9999993">Deal</option>
									<option value="9999988">Popup</option>
									<?php
										function Category_banner($table='',$name='',$index='',$css=''){
											global  $prefix,$conn;
											function subcat($parentid = 0, $table='', $space = "", $trees = array()){
												global  $prefix,$conn;
												if(!$trees){
													$trees = array();
												}
												$sql = "SELECT * FROM ".$prefix."cat_product WHERE cat_parent = $parentid";
												$query = mysqli_query($conn,$sql);
												while($rs = mysqli_fetch_assoc($query))
												{
													$trees[] = array('cat_id' => $rs['cat_id'],'cat_codes' => $rs['cat_codes'],'cat_name'=>$space.$rs['cat_name']); 
													$trees = subcat($rs['cat_id'],$table, $space.'=', $trees); 
												}
												return $trees;
											}
											$menu = subcat(0,$table);
											foreach($menu as $k => $row){
												$selected = $row['cat_id'] == $index ? 'selected' : '';
												echo '<option value="'.$row['cat_id'].'" '.$selected.'>='.$row['cat_name'].'</option>';
											}
											
										}
										echo Category_banner();					
									?>
								</select>
							</div>
						</div>
						<div class="col-12">
							<label class="form-label col-12" for="validationCustom05">Hình ảnh</label>
							<input type="text" style="width:50%;float: left;" name="banner_thumb" data-toggle="tooltip" class="form-control" value="<?php echo @$banner['banner_thumb'];?>" data-original-title="Icon" id="banner1" placeholder="Hình ảnh" required>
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
							<label class="form-label" for="validationCustom01">Nội dung 1 (nếu có)</label>
							<input type="text" data-toggle="tooltip" name="banner_text1" class="form-control" data-original-title="Nội dung (nếu có)" id="banner_text1" placeholder="Nội dung (nếu có)" value="<?php echo @$banner['banner_text1'];?>" required>
						</div>
						<div class="col-12">
							<label class="form-label" for="validationCustom01">Nội dung 2 (nếu có)</label>
							<input type="text" data-toggle="tooltip" name="banner_text2" class="form-control" data-original-title="Nội dung (nếu có)" id="banner_text2" placeholder="Nội dung (nếu có)" value="<?php echo @$banner['banner_text2'];?>" required>
						</div>
						<div class="col-12">
							<label class="form-label" for="validationCustom01">Nội dung 3 (nếu có)</label>
							<input type="text" data-toggle="tooltip" name="banner_text3" class="form-control" data-original-title="Nội dung (nếu có)" id="banner_text3" placeholder="Nội dung (nếu có)" value="<?php echo @$banner['banner_text3'];?>" required>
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

<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script>
	
	$("#idForm").submit(function(e) {
		e.preventDefault();
		var form = $(this);
		var formData = form.serializeArray();
		<?php
			if($get_id != 0){echo'formData.push({ name: "a", value: "edit_banner" });';}else{echo'formData.push({ name: "a", value: "add_banner" });';}
		?>
		$.ajax({
			type: "POST",
			url: 'ajax/',
			data: formData,
			success: function(data)
			{
				alert(data);
				if(data == 'Cập nhật thành công!'){
					window.location.href = 'banner';
				}
			}
		});
		
	});
	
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
	
	var e = 0,table = $('#product_list').DataTable({
		"ajax": {
			"url": "ajax/",
			"type": "POST",
			"data": function (d) {
				d.a = "banner"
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
				$(td).attr('data-id', '' + rowData[2]);
			},
			"defaultContent": ""
			}, {
			"targets": -3,
			"data": null,
			"render": function(data, type, full, meta) {
				var ss='Banner danh mục';
				if(data[4]==9999988) var ss='Popup';if(data[4]==9999989) var ss='Icon HOT';if(data[4]==9999999) var ss='Slide trang chủ';if(data[4]==9999998) var ss='Trang chủ 2';if(data[4]==9999997) var ss='Banner danh mục';if(data[4]==9999996) var ss='Aside tin tức';if(data[4]==9999995) var ss='Top';if(data[4]==9999994) var ss='Footer';if(data[4]==9999993) var ss='Deal';if(data[4]==9999992) var ss='Thương Hiệu';
				return ss;
			}
			}, {
			"targets": -2,
			"data": null,
			"render": function(data, type, full, meta) {
				return '<img id="" style="max-height:50px;max-width:150px;" src="../'+data[5]+'">';
			}
			}, {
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
		buttons: [{
			extend: "colvis",
			text: '<i class="fa fa-eye"></i>'
			}, {
			extend: "copyHtml5",
			text: '<i class="fa fa-files-o"></i>',
			className: "red",
			exportOptions: {
				columns: ":visible:not(.not-exported)",
				modifier: {
					selected: !0
				}
			},
			titleAttr: "Copy"
			}, {
			extend: "excelHtml5",
			exportOptions: {
				columns: ":visible:not(.not-exported)",
				modifier: {
					selected: !0
				}
			},
			messageTop: "The information in this table is copyright to Sirius Cybernetics Corp.",
			text: '<i class="fa fa-file-excel-o"></i>',
			titleAttr: "Excel"
			}, {
			extend: "csvHtml5",
			exportOptions: {
				columns: ":visible:not(.not-exported)",
				modifier: {
					selected: !0
				}
			},
			text: '<i class="fa fa-file-text-o"></i>',
			titleAttr: "CSV"
			}, {
			extend: "pdfHtml5",
			messageBottom: "Danh sách",
			exportOptions: {
				columns: ":visible:not(.not-exported)",
				modifier: {
					selected: !0
				}
			},
			text: '<i class="fa fa-file-pdf-o"></i>',
			titleAttr: "PDF"
			}, {
			extend: "print",
			text: '<i class="fa fa-print"></i>',
			titleAttr: "In Bảng",
			autoPrint: !0,
			customize: function(t) {
				$(t.document.body).css("font-size", "10pt").prepend('<img src="" style="position:absolute; top:0; left:0;" />'), $(t.document.body).find("table").addClass("compact").css("font-size", "inherit")
			},
			exportOptions: {
				columns: ":visible:not(.not-exported)",
				modifier: {
					selected: !0
				}
			},
			messageTop: function() {
				return e++, 1 === e ? "This is the first time you have printed this document." : "You have printed this document " + e + " times"
			},
			messageBottom: null
		}],
		language: {
			select: {
				rows: "%d hàng được chọn"
			}
		}
	});
	$('#product_list tbody').on('click', '.edit', function() {
				var data = table.row($(this).parents('tr')).data();
				window.location.href = "banner?edit="+data[3];
			});
			$('#product_list tbody').on('click', '.delete', function() {
				var data = table.row($(this).parents('tr')).data();
				var datas = $(this).parents('tr');
				if (confirm('Bạn có chắc chắn muốn XÓA Banner này không thể phục hồi') == true) {
					var a = $.ajax({
							url: 'ajax/',
							data: {
								"a": 'del_banner',
								"id": data[3]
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
			
</script>