<div class="container-fluid">
	<div class="page-title">
		<div class="row">
			<div class="col-6">
				<h4>Quản lý review</h4>
			</div>
			<div class="col-6">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="index.html">                                       
						<svg class="stroke-icon">
							<use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
						<li class="breadcrumb-item">Quản lý review</li>
				</ol>
			</div>
		</div>
	</div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
	<div class="row">
		<div class="col-xl-12">
			<div class="card">
				<div class="card-body" id="list">
				</div>
			</div>
		</div>
	</div>
</div>

<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script>
	var confstile={
		tlw: 'warning',
		tlp: 'primary',
		tls: 'success'
	};
	
	function ajax_set_list(){
		$('#list').html('<table id="product_list" id="product_list" class="table table-bordered table-hover"><thead><tr><th style="width:20px;">STT</th><th>Khách</th><th style="">Loại</th><th>Hiện trạng</th><th style="width:170px;">Hành Động</th></tr></thead></table>')
		var e = 0,table = $('#product_list').DataTable({
			// "dom": '<"top"f><"bottom"rtilp><"clear">',
			"processing": true,
			"serverSide": true,
			"ajax": {
				"url": "ajax/",
				"type": "POST",
				"data": function (d) {
					d.a = "comment";
				}
			},
			"bSort" : false,
			"columnDefs": [{
				"targets": 2,
				"data": null,
				"render": function(data, type, full, meta) {
					return '<b style="color:red">'+data[4]+'</b>';
					// return '<i class="icon-edit green pe-7s-photo" data-src="'+data[2]+'"></i>';
					// return '<img src="'+data[2]+'" alt="" title="" />';
					// return '<img src="images/icons/48/edit-paste.png" alt="" title="" />';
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
				// "data": null,
				'createdCell': function(td, cellData, rowData, row, col) {
					$(td).attr('data-id', '' + rowData[5]);
					// return '<b>'+rowData[2]+'</b>';
				},
				"defaultContent": ""
				}, {
				"targets": -1,
				"class": "adsgdas",
				"data": null,
				"render": function(data, type, full, meta) {
					if(data[4]==1){var clss='vio fa-eye';}else{var clss='red fa-eye-slash';}
					return ' <ul class="action"><li class="delete"><a href="javascript:;"><i data-toggle="tooltip" title="Xóa" class="icon-trash"></i></a></li></ul>';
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
					'a': 'xemcomment',
					'id': ids
				},
				type: 'post',
				dataType: 'json',
				success: function(json) {
					div.html(json.html).removeClass('loading');
					$('input[type=radio][name=tabset]').change(function() {
						if (confirm("Bạn có chắc chắn thay đổi trạng thái!") == true) {
							if($(this).val() == 1){
								if (confirm("Chú ý! Trạng thái này không thay đổi được nữa!") == true) {
									$.ajax({
										url: "ajax/",
										data: {
											'a': 'comment_changestatus',
											'v': $(this).val(),
											'id': ids
										},
										type: 'post',
										dataType: 'json'
									});alert('Trạng thái được cập nhật!');
								}
								}else{
								$.ajax({
										url: "ajax/",
										data: {
											'a': 'comment_changestatus',
											'v': $(this).val(),
											'id': ids
										},
										type: 'post',
										dataType: 'json'
									});alert('Trạng thái được cập nhật!');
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
				// alert(ids);
				if (row.child.isShown()) {
				tr.removeClass('details');
				row.child.hide();
				detailRows.splice(idx, 1);
				} else {
				if (table.row('.details').length) {
					$('.details-control', table.row('.details').node()).click();
				}
				
				tr.addClass('details');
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
			$('#product_list tbody').on('click', '.delete', function() {
			var data = table.row($(this).parents('tr')).data();
			var datas = $(this).parents('tr');
			if (confirm('Bạn có chắc chắn muốn xóa, hãy thay đổi trạng thái của nó!')) {
			
			$.ajax({
			url: 'ajax/',
			data: {
			"a": 'cmdel',
			"pid": data[5]
			},
			type: 'post',
			success: function(result) {
			datas.fadeOut("slow");
			}
			});
			
			}
			
			});
			
			}
			ajax_set_list();
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			function proceed(type){
			if(type == 'to_list'){
			$(".pro_list_btn").show();
			$(".add_pro_btn").hide();
			} else if(type == 'to_add'){
			$(".add_pro_btn").show();
			$(".pro_list_btn").hide();
			}
			}
			
			var height = $( window ).height();
			var f_h = height/5;
			var loading = '<div style="height:'+height+'px; width:100%;">'
			+'<div class="spinner" style="top:'+f_h+'px;position:relative;">'
			+'<div class="rect1"></div>'
			+'  <div class="rect2"></div>'
			+'  <div class="rect3"></div>'
			+'  <div class="rect4"></div>'
			+'  <div class="rect5"></div>'
			+'</div>';
			+'</div>';
			
			
			function ajax_load(url,id,type){
			var list = $('#'+id);
			$.ajax({
			url: url, // form action url
			cache: false,
			dataType: "html",
			beforeSend: function() {
			list.fadeOut();
			if(type !== 'other'){
			list.html(loading);
			}
			},
			success: function(data) {
			if(data !== ''){
			list.html('');
			// alert(data);
			list.html(data).fadeIn(); // fade in response data
			}
			if(type == 'first'){
			$('#demo-table').bootstrapTable();
			set_switchery();
			$('#demo-table img').each(function() {
			if($(this).attr('src') !== ''){
			if($(this).data('im') !== 'fb'){
			$(this).attr('src', $(this).attr('src')+'?random='+new Date().getTime());
			}
			}
			});
			} else if(type=='form') {
			//reloadStylesheets();
			$('#demo-tp-textinput').timepicker({
			minuteStep: 5,
			showInputs: false,
			disableFocus: true
			});
			
			} else if(type=='delete') {
			ajax_load(base_url+''+user_type+'/'+module+'/'+list_cont_func,'list','first');
			other_delete();
			} else if(type=='other') {
			other();
			} else {
			
			}
			},
			error: function(e) {
			console.log(e)
			}
			});
			}
			function ajax_set_full(type,title,noty,form_id,style,id){
			//full_form(title,noty,form_id);
			ajax_load(''+type+'?'+style+'='+id,'list','form');
			// sound('ajax_load');
			}
			
			
			
			
			
			
			
			
			
			function sound(type){
			document.getElementById(type).volume = 0.7;
			document.getElementById(type).play();
			}
			
			
			
			
			
			
			
			
			
			var req = "Cần thiết";
			var mbn = "Phải là một số";
			var working = "Đang làm việc... ";
			
			
			
			
			function form_submit(form_id,noty,e){
			
			var alerta = $('#form'); // alert div for show alert message
			var form = $('#'+form_id);
			var can = '';
			if(!extra){
			var extra = '';
			}
			form.find('.summernotes').each(function() {
			var now = $(this);
			now.closest('div').find('.val').val(now.code());
			});
			
			//var form = $(this);
			var formdata = false;
			if (window.FormData){
			formdata = new FormData(form[0]);
			}
			
			var a = 0;
			var take = '';
			form.find(".required").each(function(){
			var txt = '*'+req;
			a++;
			if(a == 1){
			take = 'scroll';
			}
			var here = $(this);
			if(here.val() == ''){
			if(!here.is('select')){
			here.css({borderColor: 'red'});
			if(here.attr('type') == 'number'){
			txt = '*'+mbn;
			}
			
			if(here.closest('div').find('.require_alert').length){
			
			} else {
			sound('form_submit_problem');
			here.closest('div').append(''
			+'  <span id="'+take+'" class="label label-danger require_alert" >'
			+'      '+txt
			+'  </span>'
			);
			}
			} else if(here.is('select')){
			here.closest('div').find('.chosen-single').css({borderColor: 'red'});
			if(here.closest('div').find('.require_alert').length){
			
			} else {
			sound('form_submit_problem');
			here.closest('div').append(''
			+'  <span id="'+take+'" class="label label-danger require_alert" >'
			+'      *Required'
			+'  </span>'
			);
			}
			
			}
			var topp = 100;
			if(form_id == 'product_add' || form_id == 'product_edit'){
			} else {
			$('html, body').animate({
			scrollTop: $("#scroll").offset().top - topp
			}, 500);
			}
			can = 'no';
			}
			
			if (here.attr('type') == 'email'){
			if(!isValidEmailAddress(here.val())){
			here.css({borderColor: 'red'});
			if(here.closest('div').find('.require_alert').length){
			
			} else {
			sound('form_submit_problem');
			here.closest('div').append(''
			+'  <span id="'+take+'" class="require_alert" >'
			+'      *'+mbe
			+'  </span>'
			);
			}
			can = 'no';
			}
			}
			
			take = '';
			});
			
			if(can !== 'no'){
			if(form_id !== 'vendor_pay'){
			$.ajax({
			url: form.attr('action'), // form action url
			type: 'POST', // form submit method get/post
			dataType: 'html', // request type html/json/xml
			data: formdata ? formdata : form.serialize(), // serialize form data 
			cache       : false,
			contentType : false,
			processData : false,
			beforeSend: function() {
			var buttonp = $('.enterer');
			buttonp.addClass('disabled');
			buttonp.html(working);
			},
			success: function() {
			// ajax_load(base_url+''+user_type+'/'+module+'/'+list_cont_func+'/'+extra,'list','first');
			if(form_id == 'vendor_approval'){
			noty = enb_ven;
			}
			// $.activeitNoty({
			// type: 'success',
			// icon : 'fa fa-check',
			// message : noty,
			// container : 'floating',
			// timer : 4000
			// });
			$('.bootbox-close-button').click();
			('form_submit_success');
			other_forms();
			},
			error: function(e) {
			console.log(e)
			}
			});
			} else {
			//form.html('fff');
			form.submit();
			
			//alert('ff');
			return false;
			}
			} else {
			sound('form_submit_problem');
			if(form_id == 'product_add' || form_id == 'product_edit'){
			var ih = $('.require_alert').last().closest('.tab-pane').attr('id');
			$("[href=#"+ih+"]").click();
			}
			$('body').scrollTo('#scroll');
			
			return false;
			}
			// ajax_set_list();
			location.reload();
			$(document).remove(".xdsoft_datetimepicker");
			}
			
			</script>						