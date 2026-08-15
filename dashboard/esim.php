<?php
	require_once("lib/config.php");
		error_reporting(E_ALL);
	ini_set('display_errors',0);
	$encStr = sha1($cauhinh['cauhinh_merchantId'].$cauhinh['cauhinh_esim_token']);
																							
	$data_ord = [
	"merchantId" => $cauhinh['cauhinh_merchantId'],
	"encStr" => $encStr
	];
	if($cauhinh['cauhinh_esim_demo']){
		$url_esim = "https://fmshippingsys.fastmove.com.tw/Api/QuoteMg/myQueryAll"; // Thay đổi URL cho phù hợp
		}else{
		$url_esim = "https://fmshippingsys.fastmove.com.tw/Api/QuoteMg/myQueryAll"; // Thay đổi URL cho phù hợp
		
	}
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
	if (curl_errno($ch)) {
		echo 'Error:' . curl_error($ch);
		} else {
		$data_esim = json_decode($response_esim, true);
		$html='';
		$i=1;
		foreach($data_esim['prodList'] as $row){
			
			$html.= '  <tr>
    <td>'.$i.'</td>
    <td>'.$row['wmproductId'].'</td>
    <td>'.$row['productId'].'</td>
    <td>'.$row['productName'].'</td>
    <td>'.$row['productNamelang'].'</td>
    <td>'.$row['productRegion'].'</td>
    <td>'.$row['productType'].'</td>
    <td>'.$row['productPrice'].'</td>
    <td>'.$row['productcPrice'].'</td>
    <td>'.$row['csight'].'</td>
    <td>'.$row['leSIM'].'</td>
  </tr>';
			
			
			
			
			
			
			$i++;
			
			}
	}
	curl_close($ch);
// }
?><style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
<table>
  <tr>
    <th>STT</th>
    <th>WM Product ID</th>
    <th>Product ID</th>
    <th>Product Name </th>
    <th>Product Language</th>
    <th>Applicable Region</th>
    <th>Product Type</th>
    <th>Price (wholesaler cost)</th>
    <th>C-end Price </th>
    <th>C-end Product </th>
    <th>leSIM</th>
  </tr>
  <?php echo $html;?>
</table>
  Ghi chú:<br>
  Product Type: 0: Virtual (eSIM) / 1: SIM card / 2: Top-Up SIM card<br>
  C-end Product: 0: N / 1: Y<br>
  leSIM : Is it supported by API－eSIM Order and Redeem? => true: supported / false: not supported<br>