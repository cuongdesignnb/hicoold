<?php
	require_once("dashboard/lib/config.php");
	
	$pay_order_id ='DH202410090839';
	$amount_in =8000;
	$result = $db->where('donhang_code',$pay_order_id)->where('total',$amount_in)->where('payment_status','Paid')->getone('donhang');
	 if($db->count){
		 echo 'Có';
		 
		 }else{
		 echo 'Không';
		 }
	 // $result = $conn->query("SELECT * FROM donhang where donhang_code='{$pay_order_id}' AND total={$amount_in}");
print_r($result);
	 if(!$result) {
		 
		 }
	
	?>