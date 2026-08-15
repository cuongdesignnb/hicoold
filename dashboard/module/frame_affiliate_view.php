<div class="container-fluid">
	<div class="page-title">
		<div class="row">
			<div class="col-6">
				<h4>Quản Affiliate</h4>
			</div>
			<div class="col-6">
				<ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
							<use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
						<li class="breadcrumb-item">Quản Affiliate</li>
						<li class="breadcrumb-item active">Chi tiết Affiliate</li>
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
                    
					
					
					<?php $user = $db->where ('user_id',$_GET['id'])->getOne("user");?>
					
					
					
					<ul class="simple-wrapper nav nav-tabs" id="myTab" role="tablist">
						<li class="nav-item"><a class="nav-link active txt-primary" id="home-tab" data-bs-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Thông tin tài khoản</a></li>
						<li class="nav-item"><a class="nav-link txt-primary" id="donhang-tabs" data-bs-toggle="tab" href="#donhang" role="tab" aria-controls="donhang" aria-selected="false">Đơn hàng</a></li>
						<li class="nav-item"><a class="nav-link txt-primary" id="donhang-tabs" data-bs-toggle="tab" href="#donhangaff" role="tab" aria-controls="donhangaff" aria-selected="false">Đơn hàng aff</a></li>
						<li class="nav-item"><a class="nav-link txt-primary" id="lichsuruttien-tabs" data-bs-toggle="tab" href="#lichsuruttien" role="tab" aria-controls="lichsuruttien" aria-selected="false">Lich sử rút tiền</a></li>
						<li class="nav-item"><a class="nav-link txt-primary" id="biendongsodu-tab" data-bs-toggle="tab" href="#biendongsodu" role="tab" aria-controls="biendongsodu" aria-selected="false">Biến động số dư</a></li>
						<li class="nav-item"><a class="nav-link txt-primary" id="biendongdiem-tab" data-bs-toggle="tab" href="#biendongdiem" role="tab" aria-controls="biendongdiem" aria-selected="false">Biến động điểm</a></li>
					</ul>
					<div class="tab-content" id="myTabContent">
						<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
							<div class="accordin-market">
								<div class="row">
									<div class="col-lg-6 col-12">
										<div class="lienket" style="padding: 10px;">
											Mã giới thiệu: <span onclick="selectText('urlsharesxx')" id="urlsharesxx" style="border: 1px dotted;padding: 5px;background: #ededed;"><?php echo '<strong style="color:red">'.$user['user_affiliate'].'</strong>';?></span><a class="bt-all btn-success" style="border-radius: 0px;padding: 7px 10px;" copytoclipboard="<?php echo $user['user_affiliate'];?>" href="javascript:void(0);" data-bs-toggle="tooltip" aria-label="Copied!" data-bs-original-title="Copied!" data-original-title="Copied!"><span class="btn-inner"><i class="fa fa-copy"></i></span></a>
										</div>
										
										<div class="lienket" style="padding: 10px;">
											Liên kết giới thiệu của bạn: <span onclick="selectText('urlsharesx')" id="urlsharesx" style="border: 1px dotted;padding: 5px;background: #ededed;"><?php echo $cauhinh['cauhinh_siteurl'].'?aff=<strong style="color:red">'.$user['user_affiliate'].'</strong>';?></span><a class="bt-all btn-success" style="border-radius: 0px;padding: 7px 10px;" copytoclipboard="<?php echo $cauhinh['cauhinh_siteurl'].'?aff='.$user['user_affiliate'];?>" href="javascript:void(0);" data-bs-toggle="tooltip" aria-label="Copied!" data-bs-original-title="Copied!" data-original-title="Copied!"><span class="btn-inner"><i class="fa fa-copy"></i></span></a>
										</div>
									</div>
									<div class="col-lg-6 col-12">
										<div class="lienket" style="padding: 10px;">
										<?php $tongtien = $db->where('user',$user['user_id'])->where('loai','+')->get('tien_log');
											$tongthu = 0;
											foreach($tongtien as $tien){
											$tongthu = $tongthu + $tien['tien'];
												}
											?>
											Số dư:<br> <strong style="color:red"><?php echo number_format($user['user_tien'],0,",",".").' ₫';?>/<?php echo number_format($tongthu,0,",",".").' ₫';?></strong>
											
											<br>
										</div>
										
										<div class="lienket" style="padding: 10px;">
										<?php $tondiem = $db->where('user',$user['user_id'])->where('loai','+')->get('diem_log');
											$tongdiemthu = 0;
											foreach($tondiem as $tien){
											$tongdiemthu = $tongdiemthu + $tien['diem'];
												}
											?>
											Điểm:<br> <strong style="color:red"><?php echo number_format($user['user_diem'],0,",",".").' ₫';?>/<?php echo number_format($tongdiemthu,0,",",".").' ₫';?></strong>
											
											<br>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="lichsuruttien" role="tabpanel" aria-labelledby="lichsuruttien-tabs">
						<div class="accordin-market">
											
											<table class="table">
												<thead>
													<tr>
														<th scope="col">STT</th>
														<th scope="col">Code</th>
														<th scope="col">Thời gian</th>
														<th scope="col">Số tiền</th>
														<th scope="col">Nội dung</th>
														<th scope="col">Hiện trạng</th>
													</tr>
												</thead>
												<tbody>
													<?php
														$tien_user = $db->where("user",$user['user_id'])->orderby('id','desc')->get("ruttien");
														if ($db->count > 0){$v=1;
															foreach ($tien_user as $row_t){
																$donhang_status=$row_t['status'];
																if($donhang_status==0)$htmst='<strong class="badge badge-danger">Chưa xác nhận</strong>';
																if($donhang_status==2)$htmst='<strong class="badge badge-success">Đã hoàn thành</strong>';
																if($donhang_status==3)$htmst='<strong class="badge badge-dark">Bị từ chối</strong>';
																echo'
																<tr>
																<th scope="row">'.$v.'</th>
																<td>#'.$row_t['thoigian'].'</td>
																<td>'.date('d/m/Y H:i:s', $row_t['thoigian']).'</td>
																<td>'.$row_t['loai'].''.number_format($row_t['tien'],0,",",".").'</td>
																<td>'.$row_t['noidung'].'</td>
																<td>'.$htmst.'</td>
																</tr>';
																$v++;
															}
															
															}else{
															echo 'Chưa có biến động nào';
														}
													?>
												</tbody>
											</table>
											
											
										</div>
						</div>
						<div class="tab-pane fade" id="donhang" role="tabpanel" aria-labelledby="donhang-tabs">
							<div class="accordin-market">
											
											<table class="table">
												<thead>
													<tr>
														<th scope="col">STT</th>
														<th scope="col">Thời gian</th>
														<th scope="col">Đơn hàng</th>
														<th scope="col">Chiết khẩu</th>
														<th scope="col">Trạng thái</th>
													</tr>
												</thead>
												<tbody>
													<?php
														$tien_user = $db->where("donhang_user",$user['user_id'])->orderby('donhang_id','desc')->get("donhang");
														if ($db->count > 0){$v=1;
															foreach ($tien_user as $row_t){$htmst='';
																$donhang_status=$row_t['donhang_status'];
																if($donhang_status==0)$htmst='<strong class="badge badge-danger">Chưa xác nhận</strong>';
																if($donhang_status==1)$htmst='<strong class="badge badge-primary">Đã duyệt</strong>';
																if($donhang_status==2)$htmst='<strong class="badge badge-success">Đã hoàn thành</strong>';
																if($donhang_status==3)$htmst='<strong class="badge badge-dark">Đã hủy</strong>';
																echo'
																<tr>
																<th scope="row">'.$v.'</th>
																<td>'.date('d/m/Y H:i:s', $row_t['donhang_date']).'</td>
																<td><a target="_blank" style="color:red;font-weight: bold;" href="../thankyou?code='.$row_t['donhang_code'].'">#'.$row_t['donhang_code'].'</a></td>
																<td>'.number_format($row_t['tong_aff'],0,",",".").'</td>
																<td class="dhonfang">'.$htmst.'</td>
																</tr>';
																$v++;
															}
															
															}else{
															echo 'Chưa có đơn hàng nào';
														}
													?>
												</tbody>
											</table>
											
											
										</div>
						</div>
						<div class="tab-pane fade" id="donhangaff" role="tabpanel" aria-labelledby="donhangaff-tabs">
							<div class="accordin-market">
											
											<table class="table">
												<thead>
													<tr>
														<th scope="col">STT</th>
														<th scope="col">Thời gian</th>
														<th scope="col">Đơn hàng</th>
														<th scope="col">Chiết khẩu</th>
														<th scope="col">Trạng thái</th>
													</tr>
												</thead>
												<tbody>
													<?php
														$tien_user = $db->where("affiliate",$user['user_affiliate'])->orderby('donhang_id','desc')->get("donhang");
														if ($db->count > 0){$v=1;
															foreach ($tien_user as $row_t){$htmst='';
																$donhang_status=$row_t['donhang_status'];
																if($donhang_status==0)$htmst='<strong class="badge badge-danger">Chưa xác nhận</strong>';
																if($donhang_status==1)$htmst='<strong class="badge badge-primary">Đã duyệt</strong>';
																if($donhang_status==2)$htmst='<strong class="badge badge-success">Đã hoàn thành</strong>';
																if($donhang_status==3)$htmst='<strong class="badge badge-dark">Đã hủy</strong>';
																echo'
																<tr>
																<th scope="row">'.$v.'</th>
																<td>'.date('d/m/Y H:i:s', $row_t['donhang_date']).'</td>
																<td><a style="color:red;font-weight: bold;" target="_blank" href="../thankyou?code='.$row_t['donhang_code'].'">#'.$row_t['donhang_code'].'</a></td>
																<td>'.number_format($row_t['tong_aff'],0,",",".").'</td>
																<td class="dhonfang">'.$htmst.'</td>
																</tr>';
																$v++;
															}
															
															}else{
															echo 'Chưa có đơn hàng nào';
														}
													?>
												</tbody>
											</table>
											
											
										</div>
						</div>
						<div class="tab-pane fade" id="biendongsodu" role="tabpanel" aria-labelledby="biendongsodu-tab">
							<div class="accordin-market">
											
											<table class="table">
												<thead>
													<tr>
														<th scope="col">STT</th>
														<th scope="col">Thời gian</th>
														<th scope="col">Nội dung</th>
														<th scope="col">Biến động</th>
													</tr>
												</thead>
												<tbody>
													<?php
														$tien_user = $db->where("user",$user['user_id'])->orderby('id','desc')->get("tien_log");
														if ($db->count > 0){$v=1;
															foreach ($tien_user as $row_t){
																echo'
																<tr>
																<th scope="row">'.$v.'</th>
																<td>'.date('d/m/Y H:i:s', $row_t['thoigian']).'</td>
																<td>'.$row_t['noidung'].'</td>
																<td>'.$row_t['loai'].''.number_format($row_t['tien'],0,",",".").'</td>
																</tr>';
																$v++;
															}
															
															}else{
															echo 'Chưa có biến động nào';
														}
													?>
												</tbody>
											</table>
											
											
										</div>
						</div>
						<div class="tab-pane fade" id="biendongdiem" role="tabpanel" aria-labelledby="biendongdiem-tab">
							<div class="accordin-market">
											
											<table class="table">
												<thead>
													<tr>
														<th scope="col">STT</th>
														<th scope="col">Thời gian</th>
														<th scope="col">Nội dung</th>
														<th scope="col">Biến động</th>
													</tr>
												</thead>
												<tbody>
													<?php
														$tien_user = $db->where("user",$user['user_id'])->orderby('id','desc')->get("diem_log");
														if ($db->count > 0){$v=1;
															foreach ($tien_user as $row_t){
																echo'
																<tr>
																<th scope="row">'.$v.'</th>
																<td>'.date('d/m/Y H:i:s', $row_t['thoigian']).'</td>
																<td>'.$row_t['noidung'].'</td>
																<td>'.$row_t['loai'].''.number_format($row_t['diem'],0,",",".").'</td>
																</tr>';
																$v++;
															}
															
															}else{
															echo 'Chưa có biến động nào';
														}
													?>
												</tbody>
											</table>
											
											
										</div>
						</div>
					</div>
					
					
					
					
					
					
					
					
					
					
					
					
					
					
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
                    window.location.href = 'users';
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
						d.a = "affiliate";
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
				window.location.href = "affiliate?edit="+data[4];
			});
			$('#product_list tbody').on('click', '.delete', function() {
				var data = table.row($(this).parents('tr')).data();
				var datas = $(this).parents('tr');
				if (confirm('Bạn có chắc chắn muốn XÓA Affiliate này không thể phục hồi') == true) {
					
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