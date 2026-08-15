<div class="container-fluid">
	<div class="page-title">
		<div class="row">
			<div class="col-6">
				<h4>Quản lý sản phẩm</h4>
			</div>
			<div class="col-6">
				<ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
							<use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
						<li class="breadcrumb-item">Quản lý sản phẩm</li>
						<li class="breadcrumb-item active">Danh sách sản phẩm</li>
				</ol>
			</div>
		</div>
	</div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
	<div class="row">
		<!-- Zero Configuration  Starts-->
		<div class="col-sm-12">
			<div class="card">
				<div class="card-header pb-0 card-no-border">
                    <h4>Danh sách sản phẩm</h4>
				</div><?php
			$typr= isset($_SESSION['typr'])?$_SESSION['typr']:4;?>
				<div class="card-body">
					<label class="col-sm-12 control-label" for="product_loaisanpham">Loại sản phẩm</label> 
                    <select class="form-select"  data-placeholder="Chọn thể loai" tabindex="2" data-hide-disabled="true" id="product_loaisanpham" name="product_loaisanpham">
						<option <?php if($typr == 4){echo 'selected';};?> value="4">Tất cả</option>
						<option <?php if($typr == 0){echo 'selected';};?> value="0">Sản phẩm vật lý</option>
						<option <?php if($typr == 1){echo 'selected';};?> value="1">Sản phẩm Mã QR</option>
						<option <?php if($typr == 2){echo 'selected';};?> value="2">Sản phẩm API</option>
					</select>
                    <div class="table-responsive" id="list"></div>
				</div>
			</div>
		</div>
		<!-- Zero Configuration  Ends-->
	</div>
</div>

<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script src="assets/js/datatable/datatable-extension/dataTables.buttons.min.js"></script>
<script src="assets/js/datatable/datatable-extension/buttons.colVis.min.js"></script>
<script src="assets/js/datatable/datatable-extension/dataTables.fixedHeader.min.js"></script>
<script src="assets/js/datatable/datatable-extension/jszip.min.js"></script>
<script src="assets/js/datatable/datatable-extension/pdfmake.min.js"></script>
<script src="assets/js/datatable/datatable-extension/vfs_fonts.js"></script>
<script src="assets/js/datatable/datatable-extension/buttons.html5.min.js"></script>
<script>
	(function ($) {
		"use strict";
		
		var init = function(){
			$('#list').html('<table id="product_list" class="display dataTable table table-striped table-bordered" style="width:100%"><thead><tr><th>ID</th><th>Tên sản phẩm</th><th>Danh mục</th><th>Hành Động</th></tr></thead><tfoot><tr><th>ID</th><th>Tên sản phẩm</th><th>Danh mục</th><th>Hành Động</th></tr></tfoot></table>')
			var e = 0,table = $('#product_list').DataTable({
				"processing": true,
				"serverSide": true,
				"select": true,
				"ajax": {
					"url": "ajax/",
					"type": "POST",
					"data": function (d) {
						d.a = "pr";
						d.z = "";
					}
				},
				dom: "Bfrtipl",
				buttons: ["copyHtml5", "excelHtml5", "csvHtml5", "pdfHtml5"],
				"columnDefs": [{
					"targets": 2,
					"data": null,
					"render": function(data, type, full, meta) {
						return data[3]; // Assuming data[3] is the category data
					}
					},{
					"targets": 1,
					"data": null,
					"render": function(data, type, full, meta) {
						return '<div class="product-names"><div class="light-product-box"><img class="img-fluid" src="'+data[2]+'"></div><p>'+data[1]+'</p></div>';
					}
					}, {
					"targets": 0,
					"orderable": false,
					"data": null,
					'createdCell': function(td, cellData, rowData, row, col) {
						$(td).attr('data-id', '' + rowData[5]);
					},
					"render": function(data, type, full, meta) {
						return data[0];
					},
					"defaultContent": ""
					}, {
					"targets": -1,
					"class": "set-activate",
					"data": null,
					"render": function(data, type, full, meta) {
						if(data[4]==1){var clss='vio fa-eye';}else{var clss='red fa-eye-slash';}
						return ' <ul class="action"> <li class="show"><a href="javascript:;" onclick="window.open(\'http://'+location.hostname+'/'+data[7]+'\', \'_blank\').focus();o"><i class="icon-search"></i></a></li>  <li class="edit"><a href="javascript:;"><i class="icon-pencil-alt"></i></a></li> <li class="copy"><a href="javascript:;"><i class="icon-files"></i></a></li><li class="delete"><a href="#"><i class="icon-trash"></i></a></li></ul>';
					}
				}]
			});
			
			$('#product_list tbody').on('click', '.edit', function() {
				var data = table.row($(this).parents('tr')).data();
				window.location.href = "product_add?edit="+data[5];
			});
			$('#product_list tbody').on('click', '.copy', function() {
				var data = table.row($(this).parents('tr')).data();
				window.location.href = "product_add?copy="+data[5];
			});
			$('#product_list tbody').on('click', '.delete', function() {
				var data = table.row($(this).parents('tr')).data();
				var datas = $(this).parents('tr');
				if (confirm('Bạn có chắc chắn muốn XÓA sản phẩm này không thể phục hồi') == true) {
					var a = $.ajax({
						url: 'ajax/',
						data: {
							"a": 'pdel',
							"pid": data[5]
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
			
			$('#product_list tbody').on('click', '.renew', function() {
				var data = table.row($(this).parents('tr')).data();
				$.confirm({
					message: 'Làm mới sản phẩm này?',
					title: 'Thông báo',
					labelOk: 'Đồng ý',
					labelCancel: 'Hủy',
					template: confstile.tls,
					onOk: function() {
						$.ajax({
							url: '../ajax/',
							data: {
								"a": 'renew',
								"id": data[5]
							},
							type: 'post',
							success: function(result) {}
						});
					}
				});
			});
			
			$('#product_list tbody').on('click', '.fa-eye', function() {
				var data = table.row($(this).parents('tr')).data();
				var fdsesd = $(this).parents('tr');
				$.confirm({
					template: confstile.tlw,
					title: 'Thông báo',
					labelOk: 'Đồng ý',
					labelCancel: 'Hủy',
					message: 'Bạn có chắc chắn muốn ẩn sản phẩm này?',
					onOk: function() {
						$.ajax({
							url: '../ajax/',
							data: {
								"a": 'status',
								"id": data[5]
							},
							type: 'post',
							success: function(result) {
								location.reload();
							}
						});
						fdsesd.toggleClass('red vio').toggleClass('fa-eye-slash fa-eye');
					}
				});
			});
			$('#product_list tbody').on('click', '.fa-eye-slash', function() {
				var data = table.row($(this).parents('tr')).data();
				var fdsesd = $(this).parents('tr');
				$.confirm({
					message: 'Bạn có chắc chắn muốn hiển thị sản phẩm này?',
					title: 'Thông báo',
					template: confstile.tlw,
					labelOk: 'Đồng ý',
					labelCancel: 'Hủy',
					onOk: function() {
						$.ajax({
							url: '../ajax/',
							data: {
								"a": 'status',
								"id": data[5]
							},
							type: 'post',
							success: function(result) {
								location.reload();
							}
						});
						fdsesd.toggleClass('red vio').toggleClass('fa-eye-slash fa-eye');
					}
				});
			});
			
			$('#button').click(function () {
				$.confirm({
					message: 'Bạn có chắc chắn muốn xóa CÁC sản phẩm này?',
					title: 'Thông báo',
					labelOk: 'Đồng ý',
					labelCancel: 'Hủy',
					template: confstile.tlw,
					onOk: function() {
						var data = table.rows('.selected').data();
						data.each(function (value, index) {
							$.ajax({
								url: '../ajax/',
								data: {
									"a": 'pdel',
									"pid": value[5]
								},
								type: 'post',
								success: function(result) {
									location.reload();
								}
							});
							location.reload();
						});
					}
				});
			});
			console.log(1234);
		}
		
		// for ajax to init again
		init();
		
		$('.card-body').on('change', '#product_loaisanpham', function() {
			$.ajax({
				url: 'ajax/',
				data: {
					"a": 'proviweby',
					"pid": $(this).val(),
				},
				type: 'post',
				success: function(result) {
					location.reload();
				}
			});
		});
	})(jQuery);
</script>

<style>
	#list .dt-buttons .dt-button {
    background-color: var(--theme-secondary) !important;
    border-color: var(--theme-secondary) !important;
	}
	#list .dt-buttons .dt-button {
    background-color: #838383 !important;
    border-color: #838383 !important;
    -webkit-tap-highlight-color: transparent;
    transform: translateZ(0);
	}
	#list .dt-buttons .dt-button {
    --bs-btn-color: #fff;
    --bs-btn-bg: #6c757d;
    --bs-btn-border-color: #6c757d;
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: #5c636a;
    --bs-btn-hover-border-color: #565e64;
    --bs-btn-focus-shadow-rgb: 130, 138, 145;
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: #565e64;
    --bs-btn-active-border-color: #51585e;
    --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
    --bs-btn-disabled-color: #fff;
    --bs-btn-disabled-bg: #6c757d;
    --bs-btn-disabled-border-color: #6c757d;
	}
	#product_list em{font-size: 10px;display: block;width: max-content;}
	#product_list .dsfdsfs{    font-size: 10px;
    line-height: 10px;
    padding: 0;
    margin: 0;
    color: #686868;
    font-style: italic;}
	#product_list .dsfdsfs:hover{cursor: pointer;
    font-size: 13px;
    font-style: normal;
    font-weight: bold;
	color: red;}
</style>