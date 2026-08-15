<?php 
	
	$code=(isset($_GET['code']) ? $_GET['code'] : '');
	
	$noidung_tintuc = $db->where ('donhang_code',$code)->getOne("donhang");
	
	if(@count($noidung_tintuc)){}else{
		
		exit();
		
	}
	
	$user = $db->where ('user_id',$_COOKIE['sessuid'])->getOne("user");
	$is_user_si = 0;
	if($user && $user['user_si'] == 1){
		$is_user_si = 1;
	}
	$url = "https://fmshippingsys.fastmove.com.tw/Api/OrderRedemption/redemption";
	$token = $cauhinh['cauhinh_esim_token'];
	$merchantId = $cauhinh['cauhinh_merchantId'];
	$list_don= $db->where('data','0')->get('rede_esim');
	if($db->count > 0){
		foreach($list_don as $row){
						$data_fx['data'] = '1';
						$db->where('id',$row['id'])->update('rede_esim',$data_fx);
			$dataString = $merchantId.$row['orderId'].'0'. $token;
			$encStr = sha1($dataString);
			$data = [
			"merchantId" => $merchantId,
			"rcode" => $row['orderId'],
			"qrcodeType" => 0,
			"encStr" => $encStr
			];
			$jsonData = json_encode($data);
			$ch = curl_init($url);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, [
			"Content-Type: application/json",
			"Content-Length: " . strlen($jsonData)
			]);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
			$response = curl_exec($ch);
			if (curl_errno($ch)) {
				} else {
			}
			curl_close($ch);
			
		}
		
	}
?>


<!DOCTYPE html>

<html lang="vi">

<head>
	
	<title>Báo giá sản phẩm</title>
	
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
	
	<style>
		
		.list_table {
		
		border-collapse:collapse;
		
		}
		
		.list_table td{border:solid 1px #aaa; padding:5px; text-algin:center; vertical-align:middle;}
		
		.cart_first_tr {
		
		background-color:#cccccc;
		
		}
		
		BODY, FORM, TABLE, TD, SPAN, DIV {
		
		font-family: Arial, Helvetica, sans-serif;
		
		font-size:12px;
		
		}
		
		.title a {
		
		color:#0000FF;
		
		font-family:Arial, Helvetica, sans-serif;
		
		font-size:12px;
		
		text-decoration:none;
		
		}
		
		.title a:hover {
		
		color:#0000FF;
		
		text-decoration:underline;
		
		}
		
		
		
		ul{list-style-type: none;}
		
	</style>
	
	
	
</head>

<body>
	
	<div style="width: 700px;margin: 0 auto;">
		
		<table width="700">
			
			<tr>
				
				<td colspan="3" valign="top">
					<a href="<?php echo $cauhinh['cauhinh_siteurl']; ?>" target="_blank">
						<img style="max-height: 115px;" src="<?php echo $cauhinh['cauhinh_siteurl']; ?>/<?php echo $cauhinh['cauhinh_logomax']; ?>" alt=""/>
					</a>
				</td>
				
				<td colspan="5" align="right" style="line-height: 19px;">
					
					<?php echo $cauhinh['cauhinh_loingo2']?>
					
				</td>
				
			</tr>
			
			<tr><td colspan="8"></td></tr>
			
			<tr>
				
				<td colspan="8" style="border-top: 4px double #ccc;;font-size:21px; font-weight:bold; text-align:center; padding:15px 0;">
					
					<?php
						echo '<br><a style="margin-top: 15px;padding: 9px;background-color: #007bff;color:#fff" class="no-pjax nav-link py-2 px-4 " href="'.$cauhinh['cauhinh_siteurl'].'/thankyou?code='.$noidung_tintuc['donhang_code'].'">CHI TIẾT ĐƠN HÀNG</a>';
					?>
					
				</td>
				
				
			</tr>
			
		</table>  
		
		
		
		<table><tr><td colspan="8">&nbsp;</td></tr></table>
		
		<table width="700">
			
			<tr>
				
				<td colspan="5" align="left"></td>
				
				<td colspan="3" align="right">
					
					Ngày báo giá: <span id="price_time"><?php echo date('d-m-Y, g:i:s a',time());?></span>
					
				</td>
				
			</tr>
			
			<tr>
				
				<td colspan="5" align="left"></td>
				
				<td colspan="3" align="right">
					
					<i>Đơn vị tính: VNĐ</i>
					
				</td>
				
			</tr>
			
		</table>  
		
		
		
		<div class="order-container hide-print">
			<p><strong>Hướng dẫn khách hàng</strong></p>
			<p>Đối với đơn hàng là eSim, sau khi thanh toán thành công, vui lòng bấm nút <strong>"Chi tiết đơn hàng"</strong> để nhận Qrcode eSim chính thức</p>
		</div>
		
		<div style="padding: 10px;"></div>
		
		Mã đơn hàng: <b style="color:red;"><?php echo $noidung_tintuc['donhang_code'];?></b><br>
		
		Khách hàng: <b><?php echo $noidung_tintuc['mua_ten'];?>.</b><br>
		
		Điện thoại: <b><?php echo $noidung_tintuc['mua_phone'];?>.</b><br>
		
		Email: <b><?php echo $noidung_tintuc['mua_ghichu'];?>.</b><br>
		
		Địa chỉ: <b><?php echo $noidung_tintuc['mua_diachi'];?>.</b><br>
		
		Ghi chú: <b><?php echo $noidung_tintuc['nhan_ghichu'];?>.</b><br>
		
		<?php if($noidung_tintuc['noiduong_thanhtoan'] == null){
			
			// echo '<a style="background-color: #8b3dff;color:#fff" class="no-pjax nav-link py-2 px-4 " href="./thanhtoan/paypal/?id='.$row['donhang_code'].'&order_c='.$row['donhang_code'].'">Thục hiện thanh toán bằng Paypal</a>';
			
			echo '<br><a style="margin-top: 15px; padding: 9px; background-color: red; color: #fff; font-weight: bold; font-size: 18px" target="_blank" class="no-pjax nav-link py-2 px-4" href="'.$cauhinh['cauhinh_siteurl'].'/thanhtoan/sepay/?id='.$noidung_tintuc['donhang_code'].'&order_c='.$noidung_tintuc['donhang_code'].'"><i class="fa fa-dollar-sign"></i> 👉 $ CHUYỂN KHOẢN NHẬN HÀNG NGAY</a>';
			
			
			
			}else{
			
			echo 'Thông tin thanh toán: <b>'.$noidung_tintuc['noiduong_thanhtoan'];
			
		}
		
		
		
		?></b><br><?php echo @stripslashes($cauhinh['cauhinh_ghichudonhang']);?><br><br>
		
		
		
		<table width="700" class="list_table line179" border="1">
			
			<thead >
				
				<tr>
					
					<td scope="col"><strong>#<?php echo $noidung_tintuc['donhang_code']; ?></strong></td>
					
					
					
					<td scope="col" colspan="3"><?php
						
						$donhang_status=$noidung_tintuc['donhang_status'];
						
						if($donhang_status==0)$htmst='<span class="badge badge-danger">Chưa xác nhận</span>';
						
						if($donhang_status==1)$htmst='<span class="badge badge-primary">Đã duyệt</span>';
						
						if($donhang_status==4)$htmst='<span class="badge badge-success">Đang giao hàng</span>';
						
						if($donhang_status==2)$htmst='<span class="badge badge-success">Đã hoàn thành</span>';
						
						if($donhang_status==3)$htmst='<span class="badge badge-dark">Đã hủy</span>';
						
						echo $htmst;
						
					?></td>
					
				</tr>
				
				<tr style="color: #ffffff; background-color: blue;">
					
					<th scope="col">Sản phẩm</th>
					
					<th scope="col">Đơn giá</th>
					
					<th scope="col">Số lượng</th>
					
					<th scope="col">Thành tiền</th>
					
				</tr>
				
			</thead>
			
			<tbody>
				
				<?php
					
					$i=0;
					
					$tong=0;
					
					$html_p='';
					
					
					
					// print_r(json_decode($noidung_tintuc['donhang'],true));
					
					if (!empty(json_decode($noidung_tintuc['donhang'],true))) {
						
						foreach(json_decode($noidung_tintuc['donhang'],true) as $pro_cart=>$rowa){
							
							$data_donhang=json_decode($noidung_tintuc['donhang'],true);
							
							$data_pro = $db->where('product_id',$rowa['product_id'])->getone('products');
							
							if($db->count > 0){
								
								$option ='';
								
								if(!empty($rowa['option'])){
									
									foreach($rowa['option'] as $v){
										
										$option .=' / '.$v;
										
										
										
									}
									
								}
								
								
								
								echo ' <tr>
								
								<td>'.$data_pro['product_name'].' ('.$rowa['color'].'/'.$rowa['size'].')
								
								';
								
								if($data_pro['product_sanphamso'] == 1){
									
									$sanpham_mua = $db->where('product_id',$rowa['product_id'])->where('color',$rowa['color'])->where('size',$rowa['size'])->getone('product_variations');
									
									if(($donhang_status == 4 || $donhang_status == 2) && $noidung_tintuc['code_order_esim'] == 0){
										
										for($h=1;$h <= $rowa['quantity']; $h++){
											
											
											
											// $list_qr = $db->where('donhang_code','0')->where('unique_id',$sanpham_mua['unique_id'])->get('product_variation_images');
											
											$dtid['donhang_code'] = $noidung_tintuc['donhang_code'];
											
											
											
											$list_qrsf = $db->where('donhang_code','0')->where('unique_id',$sanpham_mua['unique_id'])->getone('product_variation_images');
											
											$list_qr = $db->where('donhang_code','0')->where('id',$list_qrsf['id'])->update('product_variation_images',$dtid);
											
											
											
										}
										
										
										
										$data_donup['code_order_esim'] = 1;
										
										// $data_donup['donhang'] = json_encode($list_qr);
										
										$db->where('donhang_code',$noidung_tintuc['donhang_code'])->update('donhang',$data_donup);
										
										$user_aff = $db->where('user_affiliate',$noidung_tintuc['affiliate'])->getOne("user");
										
										ghidiem($noidung_tintuc['donhang_user'],$cauhinh['cauhinh_diemmuahang'],'+','Điểm điểm hoàn thành đơn hàng: #'.$noidung_tintuc['donhang_code'].'.');
										
										ghitien($user_aff['user_id'],$donhang['tong_aff'],'+',"Thanh toán chiết khấu đơn hàng <strong>#".$noidung_tintuc['donhang_code']."</strong>");
										
										
										
									}
									
									$list_qr = $db->where('donhang_code',$noidung_tintuc['donhang_code'])->where('unique_id',$sanpham_mua['unique_id'])->get('product_variation_images');
									
									foreach($list_qr as $data_esi){
										
										echo '<table  class="list_table" border="1">
										
										<tr>
										
										<td rowspan="6"><img style="max-width: 80%;" src="'.$cauhinh['cauhinh_siteurl'].'/'.str_replace('../../', '',$data_esi['image_url']).'" alt="Qrcode"></td>
										
										</tr>
										
										</table>';
										
									}	
									
								}
								
								if($data_pro['product_sanphamso'] == 2){
									if(($donhang_status == 4 || $donhang_status == 2) && $noidung_tintuc['code_order_esim'] == 0){
									
												$data_donup['code_order_esim'] = 5;
												$db->where('donhang_code',$noidung_tintuc['donhang_code'])->update('donhang',$data_donup);
												
										$sanpham_mua = $db->where('product_id',$rowa['product_id'])->where('color',$rowa['color'])->where('size',$rowa['size'])->getone('product_variations');
										$emailb = "kinhdoanh.sim4g@gmail.com";
										if($data_pro['product_esim'] == 1){
											$encStr = sha1($cauhinh['cauhinh_merchantId'].$cauhinh['cauhinh_deptId'].$emailb.$sanpham_mua['wmproductId'].$rowa['quantity'].$cauhinh['cauhinh_esim_token']);
											$data_ord = [
											"merchantId" => $cauhinh['cauhinh_merchantId'],
											"deptId" => $cauhinh['cauhinh_deptId'],
											"qrcodeType" => 0,
											"prodList" => [
											[
											"wmproductId" => $sanpham_mua['wmproductId'],
											"qty" => $rowa['quantity']
											]
											],
											"systemMail" => false,
											"email" => $emailb,
											"encStr" => $encStr
											];
											
											if($cauhinh['cauhinh_esim_demo']){
												$url_esim = "https://tfmshippingsys.fastmove.com.tw/Api/SOrder/mybuyesim"; // Thay đổi URL cho phù hợp
												}else{
												$url_esim = "https://fmshippingsys.fastmove.com.tw/Api/SOrder/mybuyesim"; // Thay đổi URL cho phù hợp
											}
											}else{
											$encStr = sha1($cauhinh['cauhinh_merchantId'].$cauhinh['cauhinh_deptId'].'0'.$sanpham_mua['wmproductId'].$rowa['quantity'].$cauhinh['cauhinh_esim_token']);
											$data_ord = [
											"merchantId" => $cauhinh['cauhinh_merchantId'],
											"deptId" => $cauhinh['cauhinh_deptId'],
											"qrcodeType" => 0,
											"prodList" => [
											[
											"wmproductId" => $sanpham_mua['wmproductId'],
											"qty" => $rowa['quantity']
											]
											],
											"systemMail" => false,
											"encStr" => $encStr
											];
											if($cauhinh['cauhinh_esim_demo']){
												$url_esim = "https://tfmshippingsys.fastmove.com.tw/Api/SOrder/mybuyesimRedemption"; // Thay đổi URL cho phù hợp
												}else{
												$url_esim = "https://fmshippingsys.fastmove.com.tw/Api/SOrder/mybuyesimRedemption"; // Thay đổi URL cho phù hợp
												
											}
										}
										$data_donupx['code_order_esim'] = 5;
											$db->where('donhang_code',$row['donhang_code'])->update('donhang',$data_donupx);
													
										$ch = curl_init($url_esim);
										
										curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
										
										curl_setopt($ch, CURLOPT_POST, true);
										
										curl_setopt($ch, CURLOPT_HTTPHEADER, [
										
										'Content-Type: application/json',
										
										]);
										
										curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_ord));
										
										curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
										
										curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
										
										$response_esim = curl_exec($ch);
										// print_r($response_esim);
										if (curl_errno($ch)) {
											
											echo 'Error:' . curl_error($ch);
											
											} else {
											
											$data_esim = json_decode($response_esim, true);
											
											// print_r($data_esim);
											
											if(!is_null($data_esim['orderId'])){
												
												$orderId = $data_esim['orderId'];
												
												$dataghi['orderId'] = $orderId;
												
												$dataghi['donhang_code'] = $noidung_tintuc['donhang_code'];
												
												$dataghi['time'] = time();
												
												$db->insert('log_esim',$dataghi);
												
												$get_one_don = $db->where('donhang_id',$noidung_tintuc['donhang_id'])->getone('donhang');
												
												$data_one_donhang=json_decode($get_one_don['donhang'],true);
												
												$data_one_donhang[$i]['orderId']=$orderId;
												
												$data_donup['code_order_esim'] = 1;
												
												$data_donup['donhang'] = json_encode($data_one_donhang);
												
												$db->where('donhang_code',$noidung_tintuc['donhang_code'])->update('donhang',$data_donup);
												
												$user_aff = $db->where('user_affiliate',$noidung_tintuc['affiliate'])->getOne("user");
												
												// ghidiem($noidung_tintuc['donhang_user'],$cauhinh['cauhinh_diemmuahang'],'+','Điểm điểm hoàn thành đơn hàng: #'.$donhang['donhang_code'].'.');
												
												// ghitien($user_aff['user_id'],$donhang['tong_aff'],'+',"Thanh toán chiết khấu đơn hàng <strong>#".$donhang['donhang_code']."</strong>");
												
												
												
											}
											
										}
										
										curl_close($ch);
										
									}
									
									if(!empty($rowa['orderId'])){
										
										$data_code_sim = $db->where('orderId',$rowa['orderId'])->getone('log_esim');
										
										$data_i_esim = json_decode($data_code_sim['data'],true);
										
										// print_r($data_i_esim );
										
										if($data_code_sim['data']){
											
											foreach($data_i_esim['itemList'] as $data_esi){
												if (isset($data_esi['redemptionCode'])) {
													$test_rend = $db->where('orderId',$data_esi['redemptionCode'])->getOne('rede_esim');
													if($db->count > 0){
														$data_esi['qrcode'] = json_decode($test_rend['data'],true)['qrcode'];
														$data_esi['msg'] =  json_decode($test_rend['data_full'],true)['msg'];
														$data_esi['rcode'] = $data_esi['redemptionCode'];
													}
												}
												// $qr_decode = file_get_contents('https://qr.socdo.com/?url='.$data_esi['qrcode']);
												
												// if($data_code_sim['data_text']==''){
												$qr_decode = file_get_contents('https://qr.socdo.com/?url='.$data_esi['qrcode']);
												$update_datatext['data_text'] = $qr_decode;
												$db->where('orderId',$rowa['orderId'])->update('log_esim',$update_datatext);
												// }
												$data_code_sim = $db->where('orderId',$rowa['orderId'])->getone('log_esim');
												$fsysg = explode(':',$data_code_sim['data_text']);
												$fsysg = explode('$',$fsysg[1]);
												echo '<table class="list_table ajax_order.php" border="1">
												
												<tr>
												
												<td rowspan="9"><img src="'.$data_esi['qrcode'].'" alt="Qrcode"></td>
												
												</tr>
												
												<tr>
												
												<td>Tên gói:</td>
												
												<td>'.$data_esi['productName'].'</td>
												
												</tr>
												
												
												<tr>
												
												<td>Mã kiểm tra eSim:</td>
												
												<td><b style="color: #d60000;">'.$data_esi['rcode'].'</b></td>

												
												</tr>
												<tr>
												<td></td>
												<td>THÔNG TIN MÃ KÍCH HOẠT THỦ CÔNG:</td>
												
												
												</tr>
												
												<tr>
												<td>Địa chỉ SM-DP+ (iPhone):</td>
												<td>'.$fsysg[1].'</td>
												</tr>
												<tr>
												<td>Mã kích hoạt (iPhone):</td>
												<td>'.$fsysg[2].'</td>
												</tr>
												<tr>
												<td>Mã kích hoạt (Android)</td>
												<td style="word-wrap: break-word; white-space: pre-wrap;    max-width: 54px;">'.$data_code_sim['data_text'].'</td>
												</tr>
												</table>';
												
											}
											
											}else{
											
											echo '<table>
											
											<tr>
											
											<td>Order Id:</td>
											
											<td>'.$rowa['orderId'].'</td>
											
											</tr>
											
											</table>';
											
											
											
										}
										
									}
									
								}
								
								// print_r($data_i_esim['itemList'][0]);
								$html_price = $sub_price = '';
								if($is_user_si && $rowa['price_si'] > 0){
									$html_price = number_format($rowa['price_si'],0,",",".");
									$sub_price = number_format($rowa['price_si']*$rowa['quantity'],0,",",".");
									$tong = $tong+($rowa['price_si']*$rowa['quantity']);
									} else {
									$html_price = number_format($rowa['price'],0,",",".");
									$sub_price = number_format($rowa['price']*$rowa['quantity'],0,",",".");
									$tong = $tong+($rowa['price']*$rowa['quantity']);
								}
								
								echo '</td>
								
								
								<td class="price_line">'.$html_price.'</td>
								
								<td>'.$rowa['quantity'].'</td>
								
								<td>'.$sub_price.'</td>
								
								</tr>';
								
								$i++;
								
								//$tong = $tong+($rowa['price']*$rowa['quantity']);
								
							}
							
						}
						
					}
					
					echo $html_p;
					
				?>
				
				
				
				<tr>
					
					<th></th>
					
					<th colspan="2">Tiền hàng</th>
					
					<th><?php echo number_format($tong,0,",",".");?></th>
					
				</tr>
				
			<?php
			
			if($noidung_tintuc['coupon_code'] != null){
			
			$tong = $tong - $noidung_tintuc['coupon_gia'];
			
			?>
			
			<tr>
			
			<td></td>
			
			<td colspan="2">Tiết kiệm</td>
			
			<td>-<?php echo number_format($noidung_tintuc['coupon_gia'],0,",",".");?></td>
			
			</tr>
			
			<?php }?>
			
			<tr>
			
			<th></th>
			
			<th colspan="2">Tổng tiền</th>
			
			<th><?php echo number_format($tong,0,",",".");?></th>
			
			</tr>
			
			</tbody>
			
			</table>
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			</div>
			
			<style>
			
			@media print{
			
			.hide-print{display:none;}
			
			}
			
			.badge {
			
			color:white;
			
			padding: 3px 8px;
			
			font-family: tahoma, sans-serif;
			
			font-weight: 500;
			
			display: inline;
			
			border-radius: 30px;
			
			font-size: 11px;
			
			}
			
			.badge-danger {
			
			background-color: #FC4438;
			
			}.badge-primary {
			
			background-color: #7366FF;
			
			}.badge-success {
			
			background-color: #54BA4A;
			
			}.badge-dark {
			
			background-color: #2c323f;
			
			}
			
			
			
			</style>
			<div style="text-align: center;padding: 20px 0;" class="hide-print">
			
			<a href="javascript:window.print()" style="width:100px;display:inline-block;" class="btn_red">In đơn hàng</a>
			
			<a href="<?php echo $cauhinh['cauhinh_siteurl']?>/thankyou?code=<?php echo $noidung_tintuc['donhang_code'];?>" style="width:100px;display:inline-block;" class="btn_red">Chi tiết đơn hàng</a>
			
			</div>
			
			
			</body>
			
			</html>
			
			
			
			
			
						