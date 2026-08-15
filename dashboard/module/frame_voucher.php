<div class="container-fluid">
	<div class="page-title">
		<div class="row">
			<div class="col-6">
				<h4>Quản voucher</h4>
			</div>
			<div class="col-6">
				<ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
							<use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
						<li class="breadcrumb-item">Quản voucher</li>
						<li class="breadcrumb-item active">Danh sách voucher</li>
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
									<th>Tên</th>
									<th>Code</th>
									<th>Giá</th>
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
									$db->where('id ',$edit);
									$pro = $db->getOne("voucher");
								}
								if(!empty($copy)){
									$db->where('id ',$edit);
									$pro = $db->getOne("voucher");
								}
								if($copy!=''){
									echo '<input type="hidden" name="btCopy" value="ok" style="display:none;"/> ';
									}else if($edit!=''){
									echo '<input type="hidden" name="btEdit" value="'.$edit.'" style="display:none;"/> ';
									}else{
									echo '<input type="hidden" name="btNew" value="ok" style="display:none;"/> ';
								}
							?>
							<input type="hidden" name="a" value="add_voucher" style="display:none;"/> 
							<label class="col-sm-12 control-label" for="name">Tên</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['name'];?>" name="name" id="name" placeholder="Tên voucher" class="form-control"> </div>
						</div>
						<div class="form-group btm_border d-none">
							<label class="col-sm-12 control-label" for="type">Loại Voucher</label> 
							<div class="col-sm-12">
								<select class="demo-chosen-select"  data-placeholder="Loại Voucher" tabindex="2" data-hide-disabled="true" id="type" name="type">
									<option value="1"<?php if(@$pro['type'] == 1) echo' selected';?>>Áp dụng cho user</option>
									<option value="2"<?php if(@$pro['type'] == 2) echo' selected';?>>Áp dụng sản phẩm</option>
									<!--option value="3"<?php if(@$pro['type'] == 3) echo' selected';?>>Áp dụng cho danh mục</option-->
								</select>
							</div>
						</div>
						<?php if(1==2){?>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="subject">Khách hàng</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['member'];?>" name="member" id="member" placeholder="ID Khách hàng" class="form-control tagsinputx"> 
							</div>
						</div> 
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="subject">Sản phẩm</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['product'];?>" name="product" id="product" placeholder="ID Sản phẩm" class="form-control tagsinputx"> 
							</div>
						</div>
						<?php }?>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="subject">Khách hàng</label> 
							<div class="col-sm-12">
								<select class="form-select" multiple="multiple" data-placeholder="Chọn Khách hàng" tabindex="2" data-hide-disabled="true" id="member" name="member[]">
									<option value="0">===Chọn Khách hàng===</option>
									<option <?php if(!empty($pro)){if(in_array('*', @json_decode($pro['member']))){echo ' selected';}}?> value="*">Tất cả</option>
									<?php
										if(!empty($_GET['t'])){
											
											print_r(json_decode($pro['member']));
											
										}
										$sanpham_list = $db->orderby('user_hoten','asc')->get ("user");
										// print_r($sanpham_list);
										if ($db->count > 0){
											$i=1;$sfs='';
											foreach ($sanpham_list as $mnr) {
												if(!empty($pro)){
													if(@in_array($mnr['user_id'], @json_decode($pro['member']))){$sfs=' selected'; }else{$sfs='';};
												}
												echo'<option'.$sfs.' value="'.$mnr['user_id'].'" >'.$mnr['user_hoten'].'</option>';
												$sfs='';
											}
										}
									?>
								</select>
							</div>
						</div> 
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="subject">Sản phẩm</label> 
							<div class="col-sm-12">
								<select class="form-select" multiple="multiple" data-placeholder="Chọn Sản phẩm" tabindex="2" data-hide-disabled="true" id="product" name="product[]">
									<option value="0">===Chọn Sản phẩm===</option>
									<option <?php if(!empty($pro)){if(in_array('*', @json_decode($pro['product']))){echo ' selected';}}?> value="*">Tất cả</option>
									<?php
										if(!empty($_GET['t'])){
											
											print_r(json_decode($pro['product']));
											
										}
										$sanpham_list = $db->orderby('product_name','asc')->get ("products");
										// print_r($sanpham_list);
										if ($db->count > 0){
									$i=1;$sfs='';
									foreach ($sanpham_list as $mnr) {
										if(!empty($pro['product'])){
											if(in_array($mnr['product_id'], @json_decode($pro['product']))){$sfs=' selected'; }else{$sfs='';};
										}
										echo'<option'.$sfs.' value="'.$mnr['product_id'].'" >'.$mnr['product_name'].'</option>';
										$sfs='';
									}
								}
								?>
						</select>
					</div>
				</div> 
				<div class="form-group col-sm-12 btm_border">
					<label class="col-sm-12 control-label" for="code">Code</label> 
					<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['code'];?>" name="code" id="code" placeholder="Mã voucher" class="form-control"> </div>
				</div>
				<div class="form-group col-sm-12 d-none"> 
					<label class="col-sm-12 control-label" for="tyle">Loại</label> 
					<div class="col-sm-12"> 
						<select class="demo-chosen-select" data-placeholder="Loại chiết khấu" tabindex="2" data-hide-disabled="true" id="tyle" name="tyle">
							<option<?php if(@$pro['tyle']==0)echo' selected';?> value="0">Số tiền</option>
							<option<?php if(@$pro['tyle']==1)echo' selected';?> value="1">%</option>
						</select>
					</div>
				</div>
				<div class="form-group col-sm-12 btm_border">
					<label class="col-sm-12 control-label" for="money">Giá trị</label> 
					<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['money'];?>" name="money" id="money" placeholder="Giá trị" class="form-control"> </div>
				</div>
				<div class="form-group col-sm-12 btm_border">
					<label class="col-sm-12 control-label" for="minmoney">Đơn hàng tối thiểu</label> 
					<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['minmoney'];?>" name="minmoney" id="minmoney" placeholder="Đơn hàng tối thiểu" class="form-control"> </div>
				</div>
				<div class="form-group col-sm-12 btm_border">
					<label class="col-sm-12 control-label" for="qty">Số lượng</label> 
					<div class="col-sm-12"> <input type="number" value="<?php echo @$pro['qty'];?>" name="qty" id="qty" placeholder="Số lượng voucher" class="form-control"> </div>
				</div>
				<div class="form-group col-sm-12 btm_border">
					<label class="col-sm-12 control-label" for="s_day">Ngày bắt đầu</label> 
					<div class="col-sm-12"> <input value="<?php echo @$pro['s_day'];?>" id="cleave-date1 digits" type="date" name="s_day" id="s_day" placeholder="Ngày bắt đầu" class="form-control"> </div>
				</div>
				<div class="form-group col-sm-12 btm_border">
					<label class="col-sm-12 control-label" for="e_day">Ngày kết thúc</label> 
					<div class="col-sm-12"> <input value="<?php echo @$pro['e_day'];?>" id="cleave-date2 digits" type="date" name="e_day" id="e_day" placeholder="Ngày kết thúc" class="form-control"> </div>
				</div>
				<div class="form-group col-sm-12 btm_border">
					<label class="col-sm-12 control-label" for="content">Nội dung giới thiệu</label> 
					<div class="col-sm-12"> <textarea rows="10" class="form-control editor" id="summernotes" contenteditable="true" runat="server" data-height="200" name="content" placeholder="Nội dung giới thiệu" data-name="content"><?php echo @stripslashes($pro['content']);?></textarea> </div>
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
                    window.location.href = 'voucher';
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
				d.a = "voucher";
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
				window.location.href = "voucher?edit="+data[4];
				});
				$('#product_list tbody').on('click', '.delete', function() {
				var data = table.row($(this).parents('tr')).data();
				var datas = $(this).parents('tr');
				if (confirm('Bạn có chắc chắn muốn XÓA voucher này không thể phục hồi') == true) {
				
				var a = $.ajax({
				url: 'ajax/',
				data: {
				"a": 'user_del',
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
				
				})(jQuery);
				</script>																		