<?php
	// ghidiem(1,100,'+','Test thử cộng điểm thôi');
	$pro = $db->getOne("cauhinh");
    ?><div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Cấu Hình Website</h4>
			</div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
                            <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
						</svg></a></li>
                        <li class="breadcrumb-item active">Cấu Hình Website</li>
				</ol>
			</div>
		</div>
	</div>
</div>
<div class="container-fluid">
    <form action="" method="post" id="product_add" enctype="multipart/form-data" accept-charset="utf-8">
		<div class="row">
			<div class="col-sm-6"> 
				<div class="card">
					<div class="card-header">
						<h4>Thông tin cơ bản</h4>
					</div>
					<div class="card-body"><input type="hidden" name="a" value="capnhatcauhinh" style="display:none;"/> 
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_email">Email</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_email'];?>" name="cauhinh_email" id="cauhinh_email" placeholder="Email" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_hotline">Hotline</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_hotline'];?>" name="cauhinh_hotline" id="cauhinh_hotline" placeholder="Hotline" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_diachi">Địa chỉ</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_diachi'];?>" name="cauhinh_diachi" id="cauhinh_diachi" placeholder="Địa chỉ" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="demo-hor-13">Phí vận chuyển</label> 
							<div class="col-sm-12"><textarea rows="1" class="form-control editor" id="summernotes" contenteditable="true" name="cauhinh_vanchuyen" data-name="cauhinh_vanchuyen"><?php echo @stripslashes($pro['cauhinh_vanchuyen']);?></textarea></div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="demo-hor-13">Ghi chú đơn hàng</label> 
							<div class="col-sm-12"><textarea rows="1" class="form-control editor" id="summernotes" contenteditable="true" name="cauhinh_ghichudonhang" data-name="cauhinh_ghichudonhang"><?php echo @stripslashes($pro['cauhinh_ghichudonhang']);?></textarea></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-6"> 
				<div class="card">
					<div class="card-header">
						<h4>Meta Mặc định</h4>
					</div>
					<div class="card-body">
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_sitetitle">Meta title</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_sitetitle'];?>" name="cauhinh_sitetitle" id="cauhinh_sitetitle" placeholder="Meta title" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_sitedesc">Meta Description</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_sitedesc'];?>" name="cauhinh_sitedesc" id="cauhinh_sitedesc" placeholder="Meta Description" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_sitekey">Meta Keywords</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_sitekey'];?>" name="cauhinh_sitekey" id="cauhinh_sitekey" placeholder="Meta Keywords" class="form-control"> </div>
						</div>
					</div>
				</div>
			</div>
			
			<div class="col-sm-6"> 
				<div class="card">
					<div class="card-header">
						<h4>Hình mặc định</h4>
					</div>
					<div class="card-body">
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_logomax">Logo To</label> 
							<div class="col-sm-12">
								<div class="row">
									<div class="col-sm-6">
										<input type="text" name="cauhinh_logomax" data-toggle="tooltip" class="op_img1 form-control" value="<?php echo @$pro['cauhinh_logomax'];?>" placeholder="Logo To">
									</div>
									<div class="col-sm-6">
										<div class="fileinputs" style="float: left;">
											<div class="image-upload">
												<label id="upload_previews" for="field-up1">
													<img id="image_upload_preview1" class="image_upload_preview1" style="max-height:36px;max-width: 100%;" src="../<?php echo @$pro['cauhinh_logomax'];?>"/>
												</label>
												<input type="file" title="Upload" accept="image/*" data-id="1" size="40" id="field-up1" class="file upload_img" style="display:none;">
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_logomin">Logo Nhỏ</label> 
							<div class="col-sm-12">
								<div class="row">
									<div class="col-sm-6">
										<input type="text" name="cauhinh_logomin" data-toggle="tooltip" class="op_img2 form-control" value="<?php echo @$pro['cauhinh_logomin'];?>" placeholder="Logo Nhỏ">
									</div>
									<div class="col-sm-6">
										<div class="fileinputs" style="float: left;">
											<div class="image-upload">
												<label id="upload_previews" for="field-up2">
													<img id="image_upload_preview2" class="image_upload_preview2" style="max-height:36px;max-width: 100%;" src="../<?php echo @$pro['cauhinh_logomin'];?>"/>
												</label>
												<input type="file" title="Upload" accept="image/*" data-id="2" size="40" id="field-up2" class="file upload_img" style="display:none;">
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_thumb">Thumb share</label> 
							<div class="col-sm-12">
								<div class="row">
									<div class="col-sm-6">
										<input type="text" name="cauhinh_thumb" data-toggle="tooltip" class="op_img3 form-control" value="<?php echo @$pro['cauhinh_thumb'];?>" placeholder="Thumb share">
									</div>
									<div class="col-sm-6">
										<div class="fileinputs" style="float: left;">
											<div class="image-upload">
												<label id="upload_previews" for="field-up3">
													<img id="image_upload_preview3" class="image_upload_preview3" style="max-height:36px;max-width: 100%;" src="../<?php echo @$pro['cauhinh_thumb'];?>"/>
												</label>
												<input type="file" title="Upload" accept="image/*" data-id="3" size="40" id="field-up3" class="file upload_img" style="display:none;">
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_shortcut">Shortcut icon</label> 
							<div class="col-sm-12">
								<div class="row">
									<div class="col-sm-6">
										<input type="text" name="cauhinh_shortcut" data-toggle="tooltip" class="op_img4 form-control" value="<?php echo @$pro['cauhinh_shortcut'];?>" placeholder="Shortcut icon">
									</div>
									<div class="col-sm-6">
										<div class="fileinputs" style="float: left;">
											<div class="image-upload">
												<label id="upload_previews" for="field-up4">
													<img id="image_upload_preview4" class="image_upload_preview4" style="max-height:36px;max-width: 100%;" src="../<?php echo @$pro['cauhinh_shortcut'];?>"/>
												</label>
												<input type="file" title="Upload" accept="image/*" data-id="4" size="40" id="field-up4" class="file upload_img" style="display:none;">
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						
						
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_salengay">Sale Ngày</label> 
							<div class="col-sm-12">
								<div class="row">
									<div class="col-sm-6">
										<input type="text" name="cauhinh_salengay" data-toggle="tooltip" class="op_img6 form-control" value="<?php echo @$pro['cauhinh_salengay'];?>" placeholder="sale ngay">
									</div>
									<div class="col-sm-6">
										<div class="fileinputs" style="float: left;">
											<div class="image-upload">
												<label id="upload_previews" for="field-up6">
													<img id="image_upload_preview6" class="image_upload_preview6" style="max-height:36px;max-width: 100%;" src="../<?php echo @$pro['cauhinh_salengay'];?>"/>
												</label>
												<input type="file" title="Upload" accept="image/*" data-id="6" size="40" id="field-up6" class="file upload_img" style="display:none;">
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_salethang">Sale Tháng</label> 
							<div class="col-sm-12">
								<div class="row">
									<div class="col-sm-6">
										<input type="text" name="cauhinh_salethang" data-toggle="tooltip" class="op_img7 form-control" value="<?php echo @$pro['cauhinh_salethang'];?>" placeholder="sale thang">
									</div>
									<div class="col-sm-6">
										<div class="fileinputs" style="float: left;">
											<div class="image-upload">
												<label id="upload_previews" for="field-up7">
													<img id="image_upload_preview7" class="image_upload_preview7" style="max-height:36px;max-width: 100%;" src="../<?php echo @$pro['cauhinh_salethang'];?>"/>
												</label>
												<input type="file" title="Upload" accept="image/*" data-id="7" size="40" id="field-up7" class="file upload_img" style="display:none;">
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-6"> 
				<div class="card">
					<div class="card-header">
						<h4>Thông tin KiotViet</h4>
					</div>
					<div class="card-body"><input type="hidden" name="a" value="capnhatcauhinh" style="display:none;"/> 
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_kiot_gianhang">Tên Gian Hàng</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_kiot_gianhang'];?>" name="cauhinh_kiot_gianhang" id="cauhinh_kiot_gianhang" placeholder="Tên Gian Hàng" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_kiot_clien">Client ID</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_kiot_clien'];?>" name="cauhinh_kiot_clien" id="cauhinh_kiot_clien" placeholder="Client ID" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_kiot_secret">Secret ID</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_kiot_secret'];?>" name="cauhinh_kiot_secret" id="cauhinh_diachi" placeholder="Secret ID" class="form-control"> </div>
						</div>
					</div>
				</div>
			</div>
			
			<div class="col-sm-6"> 
				<div class="card">
					<div class="card-header">
						<h4>Bảng điểm cộng</h4>
					</div>
					<div class="card-body">
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_diemmuahang">Điểm mua sản phẩm</label> 
							<div class="col-sm-12"> <input type="number" value="<?php echo @$pro['cauhinh_diemmuahang'];?>" name="cauhinh_diemmuahang" id="cauhinh_diemmuahang" placeholder="Điểm mua sản phẩm" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_diemdanhgia">Điểm đánh giá</label> 
							<div class="col-sm-12"> <input type="number" value="<?php echo @$pro['cauhinh_diemdanhgia'];?>" name="cauhinh_diemdanhgia" id="cauhinh_diemdanhgia" placeholder="Điểm đánh giá" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_diemdangkytaikhoan">Điểm đăng ký tài khoản</label> 
							<div class="col-sm-12"> <input type="number" value="<?php echo @$pro['cauhinh_diemdangkytaikhoan'];?>"  name="cauhinh_diemdangkytaikhoan" id="cauhinh_diemdangkytaikhoan" placeholder="Điểm đăng ký tài khoản"  class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_diemgioithieubanbe">Điểm giới thiệu bạn bè</label> 
							<div class="col-sm-12"> <input type="number" value="<?php echo @$pro['cauhinh_diemgioithieubanbe'];?>" name="cauhinh_diemgioithieubanbe" id="cauhinh_diemgioithieubanbe" placeholder="Điểm giới thiệu bạn bè"  class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_diemdoitien">Số điểm đổi được 1.000đ</label> 
							<div class="col-sm-12"> <input type="number" value="<?php echo @$pro['cauhinh_diemdoitien'];?>" name="cauhinh_diemdoitien" id="cauhinh_diemdoitien" placeholder="Số điểm đổi được 1.000đ" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border d-none">
							<label class="col-sm-12 control-label" for="cauhinh_diemdangkibantin">Điểm đăng ký bản tin</label> 
							<div class="col-sm-12"> <input type="number" value="<?php echo @$pro['cauhinh_diemdangkibantin'];?>" name="cauhinh_diemdangkibantin" id="cauhinh_diemdangkibantin" placeholder="Điểm đăng ký bản tin" class="form-control"> </div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-6"> 
				<div class="card">
					<div class="card-header">
						<h4>API Buy ESIM</h4>
					</div>
					<div class="card-body">
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_merchantId">Merchant Id</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_merchantId'];?>" name="cauhinh_merchantId" id="cauhinh_merchantId" placeholder="Merchant Id" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_deptId">Dept Id</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_deptId'];?>" name="cauhinh_deptId" id="cauhinh_deptId" placeholder="Dept Id" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_esim_token">Token</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_esim_token'];?>" name="cauhinh_esim_token" id="cauhinh_esim_token" placeholder="Token" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_paypal_demo">Demo</label> 
							<div class="col-sm-12"> <input type="checkbox" value="<?php echo @$pro['cauhinh_esim_demo'];?>" <?php if($pro['cauhinh_esim_demo']){echo 'checked';}else{}?> name="cauhinh_esim_demo" id="cauhinh_esim_demo" placeholder="Demo" > </div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-6"> 
				<div class="card">
					<div class="card-header">
						<h4>Thanh toán Paypal</h4>
					</div>
					<div class="card-body">
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_paypal_clientid">Client ID</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_paypal_clientid'];?>" name="cauhinh_paypal_clientid" id="cauhinh_paypal_clientid" placeholder="Paypal Client ID" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_paypal_clientsecret">Client Secret</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_paypal_clientsecret'];?>" name="cauhinh_paypal_clientsecret" id="cauhinh_paypal_clientsecret" placeholder="Paypal Client Secret" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_paypal_demo">Demo</label> 
							<div class="col-sm-12"> <input type="checkbox" value="<?php echo @$pro['cauhinh_paypal_demo'];?>" <?php if($pro['cauhinh_paypal_demo']){echo 'checked';}else{}?> name="cauhinh_paypal_demo" id="cauhinh_paypal_demo" placeholder="Demo" > </div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-6"> 
				<div class="card">
					<div class="card-header">
						<h4>Thanh toán Sepay</h4>
					</div>
					<div class="card-body">
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_paypal_clientsecret">Ngân hàng</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_sepay_nganhang'];?>" name="cauhinh_sepay_nganhang" id="cauhinh_sepay_nganhang" placeholder="Ngân hàng" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_paypal_clientid">Số tài khoản</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_sepay_sotaikhoan'];?>" name="cauhinh_sepay_sotaikhoan" id="cauhinh_sepay_sotaikhoan" placeholder="Số tài khoản ngân hàng" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_paypal_clientid">Chủ tài khoản</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_sepay_chutaikhoan'];?>" name="cauhinh_sepay_chutaikhoan" id="cauhinh_sepay_chutaikhoan" placeholder="Chủ tài khoản" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_paypal_demo">Demo</label> 
							<div class="col-sm-12"> <input type="checkbox" value="<?php echo @$pro['cauhinh_sepay_demo'];?>" <?php if($pro['cauhinh_sepay_demo']){echo 'checked';}else{}?> name="cauhinh_sepay_demo" id="cauhinh_sepay_demo" placeholder="Demo" > </div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-6"> 
				<div class="card">
					<div class="card-header">
						<h4>Mạng xã hội</h4>
					</div>
					<div class="card-body">
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_youtube">Youtube</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_youtube'];?>" name="cauhinh_youtube" id="cauhinh_youtube" placeholder="Youtube" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_facebookpage">Facebook</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_facebookpage'];?>" name="cauhinh_facebookpage" id="cauhinh_facebook" placeholder="Facebook" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_tiktok">Tiktok</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_tiktok'];?>" name="cauhinh_tiktok" id="cauhinh_tiktok" placeholder="Tiktok" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_zalo">Zalo</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_zalo'];?>" name="cauhinh_zalo" id="cauhinh_zalo" placeholder="Zalo" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border d-none">
							<label class="col-sm-12 control-label" for="cauhinh_twitter">Twitter</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_twitter'];?>" name="cauhinh_twitter" id="cauhinh_twitter" placeholder="Twitter" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_instagram">Google Maps</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['cauhinh_instagram'];?>" name="cauhinh_instagram" id="cauhinh_instagram" placeholder="Google Maps" class="form-control"> </div>
						</div>
						
						
					</div>
				</div>
			</div>
			
			<div class="col-sm-6"> 
				<div class="card">
					<div class="card-header">
						<h4>Chân trang</h4>
					</div>
					<div class="card-body">
						
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="demo-hor-13">Giới thiệu</label> 
							<div class="col-sm-12"><textarea rows="1" class="form-control editor" id="summernotes" contenteditable="true" name="cauhinh_loingo2" data-name="cauhinh_loingo2"><?php echo @stripslashes($pro['cauhinh_loingo2']);?></textarea></div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="demo-hor-13">Tổng đài</label> 
							<div class="col-sm-12"><textarea rows="1" class="form-control editor" id="summernotes" contenteditable="true" name="cauhinh_tongdai" data-name="cauhinh_tongdai"><?php echo @stripslashes($pro['cauhinh_tongdai']);?></textarea></div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_uptime">Tư vấn mua hàng</label> 
							<div class="col-sm-12"><textarea rows="1" class="form-control editor" id="summernotes" contenteditable="true" name="cauhinh_uptime" data-name="cauhinh_uptime"><?php echo @stripslashes($pro['cauhinh_uptime']);?></textarea></div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="demo-hor-13">Mạng xã hội</label> 
							<div class="col-sm-12"><textarea rows="1" class="form-control editor" id="summernotes" contenteditable="true" name="cauhinh_mangxahoi" data-name="cauhinh_mangxahoi"><?php echo @stripslashes($pro['cauhinh_mangxahoi']);?></textarea></div>
						</div>
					</div>
				</div>
			</div>
			
			<div class="col-sm-12"> 
				<div class="card">
					<div class="card-header">
						<h4>Trang chủ</h4>
					</div>
					<div class="card-body">
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="demo-hor-13">Giới thiệu ngắn</label> 
							<div class="col-sm-12"><textarea rows="1" class="form-control editor" id="summernotes" contenteditable="true" name="cauhinh_baohanh" data-name="cauhinh_baohanh"><?php echo @stripslashes($pro['cauhinh_baohanh']);?></textarea></div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="demo-hor-13">Lưu ý thanh toán</label> 
							<div class="col-sm-12"><textarea rows="1" class="form-control editor" id="summernotes" contenteditable="true" name="cauhinh_loingo" data-name="cauhinh_loingo"> <?php echo @stripslashes($pro['cauhinh_loingo']);?></textarea></div>
						</div>
						
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_sitetheme">Maps</label> 
							<div class="col-sm-12">
							<textarea rows="1" class="form-control" id="summernotes" contenteditable="true" name="cauhinh_sitetheme" data-name="cauhinh_sitetheme"><?php echo @stripslashes($pro['cauhinh_sitetheme']);?></textarea></div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_videohome1">Video Home 1</label> 
							<div class="col-sm-12"> <textarea rows="1" class="form-control" contenteditable="true" name="cauhinh_videohome1" data-name="cauhinh_videohome1" placeholder="CSS"><?php echo @stripslashes($pro['cauhinh_videohome1']);?></textarea> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_videohome2">Video Home 2</label> 
							<div class="col-sm-12"> <textarea rows="1" class="form-control" contenteditable="true" name="cauhinh_videohome2" data-name="cauhinh_videohome2" placeholder="CSS"><?php echo @stripslashes($pro['cauhinh_videohome2']);?></textarea></div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_lienhe">Copyright</label> 
							<div class="col-sm-12"> <input type="text" value="<?php echo @stripslashes($pro['cauhinh_lienhe']);?>" name="cauhinh_lienhe" id="cauhinh_lienhe" placeholder="Copyright" class="form-control"> </div>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_lienhe">Video</label> 
							<textarea rows="1" class="form-control" contenteditable="true" name="cauhinh_video" data-name="cauhinh_video" placeholder="Video trang chủ"><?php echo @stripslashes($pro['cauhinh_video']);?></textarea>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_css">CSS</label> 
							<textarea rows="1" class="form-control" contenteditable="true" name="cauhinh_css" data-name="cauhinh_css" placeholder="CSS"><?php echo @stripslashes($pro['cauhinh_css']);?></textarea>
						</div>
						<div class="form-group col-sm-12 btm_border">
							<label class="col-sm-12 control-label" for="cauhinh_js">Javascript</label> 
							<textarea rows="1" class="form-control" contenteditable="true" name="cauhinh_js" data-name="cauhinh_js" placeholder="JS"><?php echo @stripslashes($pro['cauhinh_js']);?></textarea>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-sm-12"> 
			<div class="card">
				<div class="card-body">
					<div class="form-group col-sm-12 btm_border">
						<div class="form-completed text-center">
							<button class="btn btn-primary" id="nextbtn" onclick="add_pro_submit();" type="button">Cập nhật <i class="fa fa-paper-plane-o proceed-next pe-2"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</form>
</div>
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
		if(data == 1){
		alert('Đã cập nhật thành công!');
		window.location.href = 'news';
		// location.reload();
		}else{
		alert(data);
		}
		}
		});
		}
		
		$("#product_add").change(function () {
		setTimeout(function() { 
		$.ajax({
		type: "POST",
		url: "ajax/",
		data: $('#product_add').serialize(), // serializes the form's elements.
		beforeSend: function( xhr ) {
		$('#successful-v-wizard').html('<div class="form-completed text-center"><img src="assets/images/ajax-loader.gif" alt="successful"><h6>Đang tải lên, vui lòng chờ trong giây lát.</h6></div>');
		},
		success: function(data)
		{
		// if(data == 1){
		// alert('Đã cập nhật thành công!');
		// window.location.href = 'news';
		// location.reload();
		// }else{
		// alert(data);
		// }
		}
		});
		}, 500);
		});
		
		
		function readURL(input,id) {
		if (input.files && input.files[0]) {
		var reader = new FileReader();
		
		reader.onload = function (e) {
		$('.image_upload_preview'+id).attr('src', e.target.result);
		}
		
		reader.readAsDataURL(input.files[0]);
		}
		}				
		$(".upload_img").change(function () {
		readURL(this,$(this).data('id'));
		var formData = new FormData();
		formData.append('file', $(this)[0].files[0]);
		$.ajax({
		url: "source/icon.php", // Change name according to your php script to handle uploading on server
		type: 'post',
		context: this,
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
		$('.op_img'+$(this).data('id')).val(json.url);
		// $(this).parent('.row').find(".image_link").val(json.url)
		}else{
		alert(json.loinhan)
		}
		}
		});
		});
		
		
		
		
		
		
		
		
		$("#tintuc_name_vn").change(function () {
		$('#tintuc_title').val(this.value);
		$.ajax({
		type: 'POST',
		url: 'ajax/',
		data: {
		'a': 'check_url',
		'name': this.value
		},
		success: function(data) {
		$('#product_url').val(data.replace(/\s/g, ''));
		$('#review_url').text('https://<?php echo $_SERVER['SERVER_NAME'];?>/'+data.replace(/\s/g, '')+'');
		}
		});
		});
		
		$("#product_url").change(function () {
		$.ajax({
		type: 'POST',
		url: 'ajax/',
		data: {
		'a': 'check_url',
		'name': this.value
		},
		success: function(data) {
		$('#product_url').val(data.replace(/\s/g, ''));
		$('#review_url').text('https://<?php echo $_SERVER['SERVER_NAME'];?>/ten-danh-muc/'+data.replace(/\s/g, '')+'.html');
		}
		});
		});
		</script>																														