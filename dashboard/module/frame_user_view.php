<div class="container-fluid">
	<div class="page-title">
		<div class="row">
			<div class="col-6">
				<h4>Quản Thành viên</h4>
			</div>
			<div class="col-6">
				<ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
						<use href="assets/svg/icon-sprite.svg#stroke-home"></use>
					</svg></a></li>
					<li class="breadcrumb-item">Quản Thành viên</li>
					<li class="breadcrumb-item active">Chi tiết Thành viên</li>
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
						<li class="nav-item"><a class="nav-link txt-primary" id="lichsuruttien-tabs" data-bs-toggle="tab" href="#lichsuruttien" role="tab" aria-controls="lichsuruttien" aria-selected="false">Lich sử rút tiền</a></li>
						<li class="nav-item"><a class="nav-link txt-primary" id="biendongsodu-tab" data-bs-toggle="tab" href="#biendongsodu" role="tab" aria-controls="biendongsodu" aria-selected="false">Biến động số dư</a></li>
						<li class="nav-item"><a class="nav-link txt-primary" id="biendongdiem-tab" data-bs-toggle="tab" href="#biendongdiem" role="tab" aria-controls="biendongdiem" aria-selected="false">Biến động điểm</a></li>
					</ul>
					<div class="tab-content" id="myTabContent">
						<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
							<div class="accordin-market">
								<?php 
								// Tính tổng thu
								$tongtien = $db->where('user',$user['user_id'])->where('loai','+')->get('tien_log');
								$tongthu = 0;
								if($tongtien) foreach($tongtien as $tien){ $tongthu += $tien['tien']; }
								// Tính tổng chi
								$tongtien_chi = $db->where('user',$user['user_id'])->where('loai','-')->get('tien_log');
								$tongchi = 0;
								if($tongtien_chi) foreach($tongtien_chi as $tien){ $tongchi += $tien['tien']; }
								// Tính tổng điểm
								$tondiem = $db->where('user',$user['user_id'])->where('loai','+')->get('diem_log');
								$tongdiemthu = 0;
								if($tondiem) foreach($tondiem as $tien){ $tongdiemthu += $tien['diem']; }
								?>
								<!-- Wallet Summary Cards -->
								<div class="row mb-4 mt-3">
									<div class="col-lg-3 col-md-6 col-12 mb-3">
										<div class="card shadow-sm border-0 mb-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; border-radius: 12px;">
											<div class="card-body text-center py-3">
												<div style="font-size: 13px; opacity: 0.85; margin-bottom: 5px;">💰 Số dư khả dụng</div>
												<div style="font-size: 22px; font-weight: 700;"><?php echo number_format($user['user_tien'],0,',','.'); ?> ₫</div>
											</div>
										</div>
									</div>
									<div class="col-lg-3 col-md-6 col-12 mb-3">
										<div class="card shadow-sm border-0 mb-0" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: #fff; border-radius: 12px;">
											<div class="card-body text-center py-3">
												<div style="font-size: 13px; opacity: 0.85; margin-bottom: 5px;">📈 Tổng thu</div>
												<div style="font-size: 22px; font-weight: 700;"><?php echo number_format($tongthu,0,',','.'); ?> ₫</div>
											</div>
										</div>
									</div>
									<div class="col-lg-3 col-md-6 col-12 mb-3">
										<div class="card shadow-sm border-0 mb-0" style="background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); color: #fff; border-radius: 12px;">
											<div class="card-body text-center py-3">
												<div style="font-size: 13px; opacity: 0.85; margin-bottom: 5px;">📉 Tổng chi</div>
												<div style="font-size: 22px; font-weight: 700;"><?php echo number_format($tongchi,0,',','.'); ?> ₫</div>
											</div>
										</div>
									</div>
									<div class="col-lg-3 col-md-6 col-12 mb-3">
										<div class="card shadow-sm border-0 mb-0" style="background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%); color: #fff; border-radius: 12px;">
											<div class="card-body text-center py-3">
												<div style="font-size: 13px; opacity: 0.85; margin-bottom: 5px;">⭐ Điểm thưởng</div>
												<div style="font-size: 22px; font-weight: 700;"><?php echo number_format($user['user_diem'],0,',','.'); ?></div>
											</div>
										</div>
									</div>
								</div>
								<!-- End Wallet Summary Cards -->

								<div class="row">
									<div class="col-lg-6 col-12">
										<div class="lienket" style="padding: 10px;">
											Mã giới thiệu: <span onclick="selectText('urlsharesxx')" id="urlsharesxx" style="border: 1px dotted;padding: 5px;background: #ededed;"><?php echo '<strong style="color:red">'.$user['user_affiliate'].'</strong>';?></span><a class="bt-all btn-success" style="border-radius: 0px;padding: 7px 10px;" copytoclipboard="<?php echo $user['user_affiliate'];?>" href="javascript:void(0);" data-bs-toggle="tooltip" aria-label="Copied!" data-bs-original-title="Copied!" data-original-title="Copied!"><span class="btn-inner"><i class="fa fa-copy"></i></span></a>
										</div>
										
										<div class="lienket" style="padding: 10px;">
											Liên kết giới thiệu: <span onclick="selectText('urlsharesx')" id="urlsharesx" style="border: 1px dotted;padding: 5px;background: #ededed;"><?php echo $cauhinh['cauhinh_siteurl'].'?aff=<strong style="color:red">'.$user['user_affiliate'].'</strong>';?></span><a class="bt-all btn-success" style="border-radius: 0px;padding: 7px 10px;" copytoclipboard="<?php echo $cauhinh['cauhinh_siteurl'].'?aff='.$user['user_affiliate'];?>" href="javascript:void(0);" data-bs-toggle="tooltip" aria-label="Copied!" data-bs-original-title="Copied!" data-original-title="Copied!"><span class="btn-inner"><i class="fa fa-copy"></i></span></a>
										</div>
									</div>
									<div class="col-lg-6 col-12">
										<div class="lienket" style="padding: 10px;">
											<strong>Thông tin thành viên:</strong><br>
											Họ tên: <?php echo @$user['user_hoten']; ?><br>
											Email: <?php echo @$user['user_email']; ?><br>
											SĐT: <?php echo @$user['user_didong']; ?><br>
										</div>
										<div class="lienket" style="padding: 10px; margin-top: 10px;">
											<a href="javascript:;" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#ModalDieuChinhSoDu">
												<i class="fa fa-edit"></i> Điều chỉnh số dư
											</a>
											<a href="javascript:;" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#ModalDieuChinhDiem" style="margin-left:5px;">
												<i class="fa fa-star"></i> Điều chỉnh điểm
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- Modal Điều Chỉnh Số Dư -->
						<div class="modal fade" id="ModalDieuChinhSoDu" tabindex="-1" role="dialog" aria-labelledby="ModalDieuChinhSoDuLabel" aria-hidden="true">
							<div class="modal-dialog" role="document">
								<div class="modal-content">
									<div class="modal-header">
										<h5 class="modal-title" id="ModalDieuChinhSoDuLabel">Điều chỉnh số dư - <?php echo @$user['user_hoten']; ?></h5>
										<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
									</div>
									<div class="modal-body">
										<div class="mb-3" style="background: #f8f9fa; padding: 12px; border-radius: 8px;">
											Số dư hiện tại: <strong style="color: #667eea; font-size: 18px;"><?php echo number_format($user['user_tien'],0,',','.'); ?> ₫</strong>
										</div>
										<form id="formDieuChinhSoDu">
											<input type="hidden" name="a" value="adjust_balance">
											<input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
											<div class="mb-3">
												<label for="adjust_type" class="form-label">Loại điều chỉnh</label>
												<select class="form-select" id="adjust_type" name="adjust_type" required>
													<option value="+">➕ Cộng tiền</option>
													<option value="-">➖ Trừ tiền</option>
												</select>
											</div>
											<div class="mb-3">
												<label for="adjust_amount_display" class="form-label">Số tiền</label>
												<input type="text" class="form-control" id="adjust_amount_display" placeholder="Nhập số tiền (VD: 200.000)" required autocomplete="off">
												<input type="hidden" id="adjust_amount" name="adjust_amount">
												<small class="form-text text-muted">Nhập số tiền cần điều chỉnh (VNĐ). Tối thiểu: 1.000₫</small>
											</div>
											<div class="mb-3">
												<label for="adjust_note" class="form-label">Ghi chú</label>
												<input type="text" class="form-control" id="adjust_note" name="adjust_note" placeholder="Lý do điều chỉnh" required>
											</div>
										</form>
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
										<button type="button" class="btn btn-primary" onclick="submitAdjustBalance()">Xác nhận điều chỉnh</button>
									</div>
								</div>
							</div>
						</div>
						<!-- Modal Điều Chỉnh Điểm -->
						<div class="modal fade" id="ModalDieuChinhDiem" tabindex="-1" role="dialog" aria-labelledby="ModalDieuChinhDiemLabel" aria-hidden="true">
							<div class="modal-dialog" role="document">
								<div class="modal-content">
									<div class="modal-header">
										<h5 class="modal-title" id="ModalDieuChinhDiemLabel">Điều chỉnh điểm - <?php echo @$user['user_hoten']; ?></h5>
										<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
									</div>
									<div class="modal-body">
										<div class="mb-3" style="background: #f8f9fa; padding: 12px; border-radius: 8px;">
											Điểm hiện tại: <strong style="color: #f7971e; font-size: 18px;"><?php echo number_format($user['user_diem'],0,',','.'); ?></strong>
										</div>
										<form id="formDieuChinhDiem">
											<input type="hidden" name="a" value="adjust_point">
											<input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
											<div class="mb-3">
												<label for="adjust_diem_type" class="form-label">Loại điều chỉnh</label>
												<select class="form-select" id="adjust_diem_type" name="adjust_type" required>
													<option value="+">➕ Cộng điểm</option>
													<option value="-">➖ Trừ điểm</option>
												</select>
											</div>
											<div class="mb-3">
												<label for="adjust_diem_amount_display" class="form-label">Số điểm</label>
												<input type="text" class="form-control" id="adjust_diem_amount_display" placeholder="Nhập số điểm" required autocomplete="off">
												<input type="hidden" id="adjust_diem_amount" name="adjust_amount">
											</div>
											<div class="mb-3">
												<label for="adjust_diem_note" class="form-label">Ghi chú</label>
												<input type="text" class="form-control" id="adjust_diem_note" name="adjust_note" placeholder="Lý do điều chỉnh" required>
											</div>
										</form>
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
										<button type="button" class="btn btn-warning" onclick="submitAdjustPoint()">Xác nhận điều chỉnh</button>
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
														<td>'.$row_t['loai'].''.number_format($row_t['tien'],0,",",".").' ₫</td>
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
												<th scope="col">Tổng tiền</th>
												<th scope="col">Thanh toán</th>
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
														if($donhang_status==4)$htmst='<strong class="badge" style="background-color:#17a2b8;color:#fff">Đã thanh toán</strong>';
														$payment_st = isset($row_t['payment_status']) ? $row_t['payment_status'] : '';
														$payment_badge = '';
														if($payment_st == 'Paid') $payment_badge = '<strong class="badge badge-success">Đã TT</strong>';
														else if($payment_st == 'Unpaid') $payment_badge = '<strong class="badge badge-danger">Chưa TT</strong>';
														else $payment_badge = '<strong class="badge badge-secondary">'.$payment_st.'</strong>';
														echo'
														<tr>
														<th scope="row">'.$v.'</th>
														<td>'.date('d/m/Y H:i:s', $row_t['donhang_date']).'</td>
														<td><a style="color:red;font-weight: bold;" target="_blank" href="../thankyou?code='.$row_t['donhang_code'].'">#'.$row_t['donhang_code'].'</a></td>
														<td>'.number_format($row_t['total'],0,",",".").' ₫</td>
														<td>'.$payment_badge.'</td>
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
												<th scope="col">Số dư sau GD</th>
											</tr>
										</thead>
										<tbody>
											<?php
												$tien_user = $db->where("user",$user['user_id'])->orderby('id','desc')->get("tien_log");
												if ($db->count > 0){$v=1;
													foreach ($tien_user as $row_t){
														$color = ($row_t['loai'] == '+') ? 'color:#11998e;font-weight:bold;' : 'color:#eb3349;font-weight:bold;';
														echo'
														<tr>
														<th scope="row">'.$v.'</th>
														<td>'.date('d/m/Y H:i:s', $row_t['thoigian']).'</td>
														<td>'.$row_t['noidung'].'</td>
														<td style="'.$color.'">'.$row_t['loai'].''.number_format($row_t['tien'],0,",",".").' ₫</td>
														<td>'.( isset($row_t['sodu_sau']) ? number_format($row_t['sodu_sau'],0,",",".").' ₫' : '-' ).'</td>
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
														$color = ($row_t['loai'] == '+') ? 'color:#11998e;font-weight:bold;' : 'color:#eb3349;font-weight:bold;';
														echo'
														<tr>
														<th scope="row">'.$v.'</th>
														<td>'.date('d/m/Y H:i:s', $row_t['thoigian']).'</td>
														<td>'.$row_t['noidung'].'</td>
														<td style="'.$color.'">'.$row_t['loai'].''.number_format($row_t['diem'],0,",",".").'</td>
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

<style>
.badge { padding: 3px 8px; font-weight: 500; display: inline-block; border-radius: 30px; font-size: 11px; color: #fff; }
.badge-danger { background-color: #FC4438; }
.badge-primary { background-color: #7366FF; }
.badge-success { background-color: #54BA4A; }
.badge-dark { background-color: #2c323f; }
.badge-secondary { background-color: #6c757d; }
</style>

<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script>
	// Format số tiền VND khi nhập
	function formatVND(input, hiddenId) {
		var val = input.value.replace(/[^0-9]/g, '');
		document.getElementById(hiddenId).value = val;
		if(val) {
			input.value = parseInt(val).toLocaleString('vi-VN');
		}
	}
	
	// Gắn event format VND cho input số tiền
	$(document).ready(function(){
		$('#adjust_amount_display').on('input', function(){
			formatVND(this, 'adjust_amount');
		});
		$('#adjust_diem_amount_display').on('input', function(){
			formatVND(this, 'adjust_diem_amount');
		});
	});

	// Submit điều chỉnh số dư
	function submitAdjustBalance() {
		var amount = $('#adjust_amount').val();
		var note = $('#adjust_note').val();
		var type = $('#adjust_type').val();
		
		if(!amount || parseInt(amount) < 1000) {
			alert('Số tiền phải tối thiểu 1.000₫');
			return;
		}
		if(!note) {
			alert('Vui lòng nhập ghi chú');
			return;
		}
		
		if(!confirm('Xác nhận ' + (type=='+' ? 'CỘNG' : 'TRỪ') + ' ' + parseInt(amount).toLocaleString('vi-VN') + '₫ cho thành viên?')) return;
		
		$.ajax({
			type: "POST",
			url: "ajax/",
			data: $('#formDieuChinhSoDu').serialize(),
			success: function(data) {
				if(data == 'OK' || data.indexOf('thành công') > -1) {
					alert('Điều chỉnh số dư thành công!');
					location.reload();
				} else {
					alert(data || 'Có lỗi xảy ra');
				}
			},
			error: function() {
				alert('Có lỗi kết nối, vui lòng thử lại');
			}
		});
	}
	
	// Submit điều chỉnh điểm
	function submitAdjustPoint() {
		var amount = $('#adjust_diem_amount').val();
		var note = $('#adjust_diem_note').val();
		var type = $('#adjust_diem_type').val();
		
		if(!amount || parseInt(amount) < 1) {
			alert('Số điểm phải lớn hơn 0');
			return;
		}
		if(!note) {
			alert('Vui lòng nhập ghi chú');
			return;
		}
		
		if(!confirm('Xác nhận ' + (type=='+' ? 'CỘNG' : 'TRỪ') + ' ' + parseInt(amount).toLocaleString('vi-VN') + ' điểm cho thành viên?')) return;
		
		$.ajax({
			type: "POST",
			url: "ajax/",
			data: $('#formDieuChinhDiem').serialize(),
			success: function(data) {
				if(data == 'OK' || data.indexOf('thành công') > -1) {
					alert('Điều chỉnh điểm thành công!');
					location.reload();
				} else {
					alert(data || 'Có lỗi xảy ra');
				}
			},
			error: function() {
				alert('Có lỗi kết nối, vui lòng thử lại');
			}
		});
	}
</script>