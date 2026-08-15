<div class="container-fluid">
	<div class="page-title">
		<div class="row">
			<div class="col-6">
				<h4>Quản lý Liên hệ</h4>
			</div>
			<div class="col-6">
				<ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
							<use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
						<li class="breadcrumb-item">Quản lý Liên hệ</li>
						<li class="breadcrumb-item active">Danh sách Liên hệ</li>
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
						<div class="col-sm-12" id="list"></div>
					</div>
				</div>
			</div>
		</div>
		<!-- Zero Configuration  Ends-->
	</div>
</div>
<style>
.tabset .form-check{width: max-content;
    float: left;
    margin-right: 14px;
    margin-top: 13px;}
	#product_list tr:hover{cursor: pointer;}
</style>
<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<!--script src="assets/js/datatable/datatables/datatable.custom.js"></script-->
<script>
	
	function ajax_set_list(){$('#list').html('<table id="product_list" class="table table-bordered table-hover"><thead><tr><th style="width:20px;">STT</th><th>Name</th><th style="">Phone</th><th style="">Subject</th><th>Status</th></tr></thead></table>')
				var e = 0,table = $('#product_list').DataTable({
					// "dom": '<"top"f><"bottom"rtilp><"clear">',
					"processing": true,
					"serverSide": true,
					"ajax": {
						"url": "ajax/",
						"type": "POST",
						"data": function (d) {
							d.a = "contact";
						}
					},
					"bSort" : false,
					"columnDefs": [
					// {
						// "targets": 2,
						// "data": null,
						// "render": function(data, type, full, meta) {
							// return '<b style="color:red">'+data[4]+'</b>';
							// }
						// },
					{
						"targets": 0,
						"class": "details-control",
						"orderable": false,
						"data": null,
						'createdCell': function(td, cellData, rowData, row, col) {
							$(td).attr('data-id', '' + rowData[5]);
						},
						"defaultContent": ""
						}, {
						"targets": 1,
						"class": "infosub",
						"orderable": false,
						// "data": null,
						'createdCell': function(td, cellData, rowData, row, col) {
							$(td).attr('data-id', '' + rowData[5]);
							// return '<b>'+rowData[2]+'</b>';
						},
						"defaultContent": ""
						}],
					"fnDrawCallback": function() {
						var elems = Array.prototype.slice.call(document.querySelectorAll('.switchery'));
						elems.forEach(function(html) {
							var switchery = new Switchery(html, { size: 'small', secondaryColor: 'red'});
						});
					}
				});
				
				function format(d, ids){
					var div = $('<div/>')
					.addClass('loading')
					.text('Đang tải vui lòng chờ...');
					$.ajax({
						url: "ajax/",
						data: {
							'a': 'xemlienhe',
							'id': ids
						},
						type: 'post',
						dataType: 'json',
						success: function(json) {
							div.html(json.html).removeClass('loading');
							$('input[type=radio][name=tabset]').change(function() {
							$.ajax({
								beforeSend: function( xhr ) {
									// Swal.fire('Thông báo!','Đã cập nhật trạng thái!','warning')
								},
								url: "ajax/",
								data: {
									'a': 'cstatus',
									'v': $(this).val(),
									'id': ids
								},
								type: 'post',
								dataType: 'json'
							});
});
						}
					});
					return div;
				};
				var detailRows = [];
				$('#product_list tbody').on('click', 'tr td.details-control, .infosub', function() {
					var tr = $(this).closest('tr');
					var row = table.row(tr);
					var idx = $.inArray(tr.attr('id'), detailRows);
					var ids = $(this).data("id");
					// alert(ids);
					if (row.child.isShown()) {
						tr.removeClass('shown');
						row.child.hide();
						detailRows.splice(idx, 1);
						} else {
						if (table.row('.shown').length) {
							$('.details-control', table.row('.shown').node()).click();
						}
						
						tr.addClass('shown');
						row.child(format(row.data(), ids)).show();
						if (idx === -1) {
							detailRows.push(tr.attr('id'));
						}
					}
				});
				table.on('draw', function() {
					$.each(detailRows, function(i, id) {
						$('#' + id + ' td.details-control').trigger('click');
					});
				});
				
				
				$('#product_list_filter input').addClass('input-1');
				$('#product_list tbody').on('click', '.del', function() {
					
					
					var data = table.row($(this).parents('tr')).data();
					$.confirm({
						message: 'Bạn không thể xóa đơn hàng, hãy thay đổi trạng thái của nó!',
						title: 'Thông báo',
						labelOk: 'Đồng ý',
						labelCancel: 'Hủy',
						template: confstile.tlw,
						onOk: function() {
						}
					});
					
				});
				
	}
	ajax_set_list();
	
	
	(function ($) {
		"use strict";
		
	})(jQuery);
</script>			