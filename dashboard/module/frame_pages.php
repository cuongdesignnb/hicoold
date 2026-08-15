<div class="container-fluid">
	<div class="page-title">
		<div class="row">
			<div class="col-6">
				<h4>Quản lý trang</h4>
			</div>
			<div class="col-6">
				<ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
							<use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
						<li class="breadcrumb-item">Quản lý trang</li>
						<li class="breadcrumb-item active">Danh sách trang</li>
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
				<div class="card-body">
                    <div class="table-responsive">
						<table id="product_list" class="table table-bordered table-hover">
							<thead>
								<tr>
									<th style="width:20px;">STT</th>
									<th>Tên</th>
									<th>Hình ảnh</th>
									<th style="width:150px;">Hành Động</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
		<!-- Zero Configuration  Ends-->
	</div>
</div>

<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<!--script src="assets/js/datatable/datatables/datatable.custom.js"></script-->
<script>
	(function ($) {
		"use strict";
		
		var init = function(){
			
			var e = 0,table = $('#product_list').DataTable({
				"ajax": {
					"url": "ajax/",
					"type": "POST",
					"data": function (d) {
						d.a = "pages";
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
					"targets": 2,
					"data": null,
					"render": function(data, type, full, meta) {
						// return '';
						// return '<i class="icon-edit green pe-7s-photo" data-src="'+data[2]+'"></i>';
						return '<img src="../'+data[2]+'" style="height:50px" />';
						// return '<img src="images/icons/48/edit-paste.png" alt="" title="" />';
					}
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
				window.location.href = "pages_add?edit="+data[4];
			});
			$('#product_list tbody').on('click', '.delete', function() {
				var data = table.row($(this).parents('tr')).data();
				var datas = $(this).parents('tr');
				if (confirm('Bạn có chắc chắn muốn XÓA trang này không thể phục hồi') == true) {
					var a = $.ajax({
						url: 'ajax/',
						data: {
							"a": 'page_del',
							"pid": data[4]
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
			
			$('#button').click(function () {
				$.confirm({
					message: 'Bạn có chắc chắn muốn xóa CÁC trang này?',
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
			}
			);
			console.log(1234);
		}
		
		// for ajax to init again
		init();
		
	})(jQuery);
</script>			