<div class="container-fluid">
	<div class="page-title">
		<div class="row">
			<div class="col-6">
				<h4>Quản lý đơn hàng</h4>
			</div>
			<div class="col-6">
				<ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
							<use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
						<li class="breadcrumb-item">Quản lý đơn hàng</li>
						<li class="breadcrumb-item active">Danh sách đơn hàng</li>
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
	#product_list span{    font-size: 9px;
    font-style: normal;}
	#product_list span hr{    margin: 1px 0;}
</style>
<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<!--script src="assets/js/datatable/datatables/datatable.custom.js"></script-->
<script>
	
	function ajax_set_list(){
		$('#list').html('<table id="product_list" class="table table-bordered table-hover"><thead><tr><th style="width:20px;">STT</th><th>Người mua</th><th style="">Mã Đơn Hàng</th><th>Hiện trạng</th><th style="">Thời gian</th><th style="width:80%;">Nội dung</th><th style="">Affiliate</th><th style="width:30px;">Hành Động</th></tr></thead></table>')
		var e = 0,table = $('#product_list').DataTable({
			"processing": true,
			"serverSide": true,
			"ajax": {
				"url": "ajax/",
				"type": "POST",
				"data": function (d) {
					d.a = "donhang";
				}
			},
			"bSort" : false,
			"columnDefs": [{
				"targets": 2,
				"data": null,
				"render": function(data, type, full, meta) {
					return '<b style="color:red">'+data[4]+'</b>';
				}
				},{
				"targets": 4,
				"data": null,
				"render": function(data, type, full, meta) {
					return ''+data[6]+'';
				}
				},{
				"targets": 5,
				"data": null,
				"render": function(data, type, full, meta) {
					return '<span>'+data[8]+'</span>';
				}
				},{
				"targets": 6,
				"data": null,
				"render": function(data, type, full, meta) {
					return '<span class="badge rounded-pill badge-dark">'+data[7]+'</span>';
				}
				},{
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
				'createdCell': function(td, cellData, rowData, row, col) {
					$(td).attr('data-id', '' + rowData[5]);
				},
				"defaultContent": ""
				}, {
				"targets": -1,
				"class": "adsgdas",
				"data": null,
				"render": function(data, type, full, meta) {
					if(data[4]==1){var clss='vio fa-eye';}else{var clss='red fa-eye-slash';}
					return '<ul class="action"><li class="delete"><a href="javascript:;"><i class="icon-trash"></i></a></li></ul>';
				}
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
					'a': 'xemhonhang',
					'id': ids
				},
				type: 'post',
				dataType: 'json',
				success: function(json) {
					div.html(json.html).removeClass('loading');
					$('input[type=radio][name=tabset]').change(function() {
						if (confirm("Bạn có chắc chắn thay đổi trạng thái!") == true) {
							if($(this).val() == 2){
								if (confirm("Chú ý! Trạng thái này không thay đổi được nữa!") == true) {
									$.ajax({
										url: "ajax/",
										data: {
											'a': 'changestatus',
											'v': $(this).val(),
											'id': ids
										},
										type: 'post',
										dataType: 'json',
										beforeSend: function( xhr ) {
										},
									});
								}
								}else{
								$.ajax({
									url: "ajax/",
									data: {
										'a': 'changestatus',
										'v': $(this).val(),
										'id': ids
									},
									type: 'post',
									dataType: 'json',
									beforeSend: function( xhr ) {
									},
								});
							}
						}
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
		$(document).on('change', '#status_content', function() {
			var content = $(this).val();
			$.ajax({
				url: 'ajax/',
				type: 'POST',
				data: { content: content ,id: $(this).data('id'),a:'status_content_dh'},
				success: function(response) {
				alert('Nội dung đã được cập nhật');
				}
				});
				});
				
		
		$('#product_list_filter input').addClass('input-1');
		$('#product_list').on('click', '.delete', function() {
			alert('Đơn hàng không thể xoá, hãy thay đổi trạng thái của đơn hàng!');
			if(1==2){
			var data = table.row($(this).parents('tr')).data();
			var datas = $(this).parents('tr');
			if (confirm('Bạn có chắc chắn muốn XÓA Đơn hàng này không thể phục hồi?') == true) {
				var a = $.ajax({
					url: 'ajax/',
					data: {
						"a": 'dhdel',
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
			}
			
			
		});
		
	}
	ajax_set_list();
	
	
	(function ($) {
		"use strict";
		
	})(jQuery);
</script>					