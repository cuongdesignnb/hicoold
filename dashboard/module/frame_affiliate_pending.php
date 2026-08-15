<?php
	if(!empty($_GET['affiliate'])){
		if($_GET['affiliate'] == 1){
			$data_user['user_level'] = 2;
			$data_user['user_affiliate']=$rand6;
			$db->where ('user_id',$_GET['id']);
			if ($db->update ('user', $data_user)){
			exit('<script>window.location.href = "affiliate"</script>');
			}
			}else{
			$data_user['user_level'] = 3;
			$db->where ('user_id',$_GET['id']);
			if ($db->update ('user', $data_user)){
			exit('<script>window.location.href = "member"</script>');
			}
		}
	}
?>
<div class="container-fluid">
	<div class="page-title">
		<div class="row">
			<div class="col-6">
				<h4>Quản Xét duyệt</h4>
			</div>
			<div class="col-6">
				<ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
							<use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
						<li class="breadcrumb-item">Quản Xét duyệt</li>
						<li class="breadcrumb-item active">Danh sách Xét duyệt</li>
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
						<th>Họ tên</th>
						<th>Số điện thoại</th>
						<th>Điểm</th>
						<th style="width:150px;">Hành Động</th>
						</tr>
						</thead>
						</table>
						</div>
				</div>
			</div>
		</div>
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
						d.a = "affiliate_pending";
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
						return ' <ul class="action"> <li class="edit"> <a href="javascript:;"><i class="icon-check-box"></i></a></li> <li class="delete"><a href="javascript:;"><i class="icon-close"></i></a></li></ul>';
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
				if (confirm('Bạn có chắc chắn ĐỒNG Ý thành viên này làm Affiliate?') == true) {
					var data = table.row($(this).parents('tr')).data();
					window.location.href = "affiliate_pending?affiliate=1&id="+data[4];
				}
			});
			$('#product_list tbody').on('click', '.delete', function() {
				var data = table.row($(this).parents('tr')).data();
				var datas = $(this).parents('tr');
				if (confirm('Bạn có chắc chắn TỪ CHỐI thành viên này làm Affiliate?') == true) {
					
					window.location.href = "affiliate_pending?affiliate=2&id="+data[4];
				}
			});
			
		}
		
		// for ajax to init again
		init();
		
	})(jQuery);
</script>			