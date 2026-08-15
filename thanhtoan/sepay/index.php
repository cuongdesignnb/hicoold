<?php 
    
    /*
        File order.php
        Đây là file chính. Dùng để tạo đơn hàng và hiển thị giao diện cổng thanh toán (Checkout)
        
        URL tạo đơn hàng:           https://yourwebsite.tld/order.php
        URL giao diện thanh toán:   https://yourwebsite.tld/order.php?id={order_id}
        
    */
    // Include file db_connect.php, file chứa toàn bộ kết nối CSDL
    require_once("../../dashboard/lib/config.php");
    
    // Khởi tạo biến $order_id
    if(isset($_GET["id"]))
    $order_id = $_GET["id"];
    else 
    $order_id = '';
    
    // Nếu method là POST thì tạo đơn hàng
    if (isset($_POST) && isset($_POST["total"])) {
        
        $order_total = $_POST["total"];
        if(is_numeric($order_total)) {
            
            // Cố định tên cho đơn hàng
            $name = "Kem Merino";
            
            // Tao query SQL insert dữ liệu đơn hàng vào bảng tb_orders
            $sql = "INSERT INTO tb_orders (total, name) VALUES ('{$order_total}', '{$name}')";
            
            // Nếu query insert thành công
            if ($conn->query($sql) === TRUE) {
                
                // Lấy ID của đơn hàng vừa insert
                $order_id = $conn->insert_id;
                
                // Redirect đến trang checkout để hiển thị giao diện thanh toán
                header("Location: https://payment-gateway-demo.sepay.dev/order.php?id=" . $order_id);
                
                } else {
                echo json_encode(['success'=>FALSE, 'message' => 'Can not insert record to mysql: ' . $conn->error]);
            }
        }
    } 
    
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Thanh toán đơn hàng</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    </head>
    <body>
        <div class="row my-5 px-2">
            <div class="col-md-8 mx-auto">
                
                <!-- Hiển thị Giao diện thanh toán (Checkout) khi tạo đơn hàng thành công-->
                <?php 
                    // Lấy thông tin đơn hàng
                    $result = $conn->query("SELECT * FROM donhang where donhang_code='{$order_id}'");
                    if ($result) {
                        $order_details = $result->fetch_object();
                        if(!$order_details)
                        die('Không tìm thấy đơn hàng');
                        
                        } else {
                        die('Không tìm thấy đơn hàng');
                        
                    } 
                ?>
                
                
                <div class="row">
                    <div class="col-md-12 border-top">
                        <h1> Thanh toán đơn hàng</h1>
                        <span class="text-muted">Mã đơn hàng <strong>#DH<?= $order_id;?></strong></span>
                        
                    </div>
                    <div class="col-md-4 border-top bd-example">
                        <p class="fw-bold p-2 text-center border mt-5">Thông tin đơn hàng</p>
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td><span class="fw-bold"><?= $order_id;?></span></td>
                                    <td class="text-end fw-bold"><?= number_format($order_details->total);?>đ</td>
                                </tr>
                               <td><span class="fw-bold">Tổng</span></td>
                                <td class="text-end fw-bold"><?= number_format($order_details->total);?>đ</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="border p-2">
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <svg class="bi flex-shrink-0 me-2" role="img" aria-label="Danger:"><use xlink:href="#exclamation-triangle-fill"></use></svg>
                        <div class="fw-bold">Lưu ý khi thanh toán.</div>
                        
                    </div><?php echo @stripslashes($cauhinh['cauhinh_loingo']);?></div>
                    <style>
                        .bd-example>.nav+.nav, .bd-example>.alert+.alert, .bd-example>.navbar+.navbar, .bd-example>.progress+.progress {
                        margin-top: 1rem;
                        }
                        .bd-example>:last-child, .bd-example>nav:last-child .breadcrumb {
                        margin-bottom: 0;
                        }.bi {
                        width: 1em;
                        height: 1em;
                        vertical-align: -.125em;
                        fill: currentcolor;
                        }
                        </style><svg xmlns="http://www.w3.org/2000/svg" class="d-none">
                        <symbol id="check-circle-fill" viewBox="0 0 16 16">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"></path>
                        </symbol>
                        <symbol id="info-fill" viewBox="0 0 16 16">
                            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"></path>
                        </symbol>
                        <symbol id="exclamation-triangle-fill" viewBox="0 0 16 16">
                            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"></path>
                        </symbol>
                    </svg>
                </div>
                <div class="col-md-8">
                    <div id="success_pay_box" class="p-2 text-center border border-2 mt-5" style="display:none">
                        <h2 class="text-success"><svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-check-circle text-success" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                            <path d="m10.97 4.97-.02.022-3.473 4.425-2.093-2.094a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05"/>
                        </svg> Thanh toán thành công</h2>
                      
                        <p class="text-center text-success">Chúng tôi đã nhận được thanh toán, thông tin đơn hàng sẽ được cập nhật qua email quý khách và chi tiết đơn hàng trong giây lát </p>
   <div style="text-align: center; margin-top: 20px;">
    <?php
        echo '<a style="padding: 5px 15px; background-color: #007bff; color: #fff; font-size: 14px; border-radius: 4px; text-decoration: none;" 
            href="'.$cauhinh['cauhinh_siteurl'].'/thankyou?code='.$order_id.'" target="_blank">
            CHI TIẾT ĐƠN HÀNG
        </a>';
    ?>
</div>





						
					</td>
                    </div>
                    <div class="row mt-5 px-2" id="checkout_box">
                        <div class="col-12 text-center border"><p class="mt-2">Hướng dẫn thanh toán qua chuyển khoản ngân hàng</p></div>
                        <div class="col-md-6 border text-center p-2">
                            <p class="fw-bold">Cách 1: Mở app ngân hàng và quét mã QR</p>
                            <div class="my-2">
                                <img src="https://qr.sepay.vn/img?bank=<?php echo @$cauhinh['cauhinh_sepay_nganhang'];?>&acc=<?php echo @$cauhinh['cauhinh_sepay_sotaikhoan'];?>&template=compact&amount=<?= intval($order_details->total);?>&des=<?= $order_id;?>" class="img-fluid">
                                <span>Trạng thái: Chờ thanh toán... <div class="spinner-border" role="status">
                                    <span class="sr-only"></span>
                                </div></span>
                            </div>
                        </div>
                        <div class="col-md-6 border p-2">
                            <p class="fw-bold">Cách 2: Chuyển khoản thủ công theo thông tin</p>
                            <div class="text-center"><img src="https://qr.sepay.vn/assets/img/banklogo/MB.png" class="img-fluid" style="max-height:50px">
                            <p class="fw-bold">Ngân hàng <?php echo @$cauhinh['cauhinh_sepay_nganhang'];?></p></div>
                            
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Chủ tài khoản: </td>
                                        <td><b><?php echo @$cauhinh['cauhinh_sepay_chutaikhoan'];?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Số TK: </td>
                                        <td><b><?php echo @$cauhinh['cauhinh_sepay_sotaikhoan'];?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Số tiền: </td>
                                        <td><b><?= number_format($order_details->total);?>đ</b></td>
                                    </tr>
                                    <tr>
                                        <td>Nội dung CK: </td>
                                        <td><b><?= $order_details->donhang_code;?></b></td>
                                    </tr>
                                </tbody>
                                </table>
                                <p class="bg-light p-2">Lưu ý: Vui lòng giữ nguyên nội dung chuyển khoản <strong><?= $order_details->donhang_code;?></strong> và <strong>không thay đổi số tiền</strong> để hệ thống tự động xác nhận thanh toán</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                <p class="mt-5"><a class="text-decoration-none" href="../../account?ac=orders"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/>
                </svg> Quay lại</a></p>
            </div>
            
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-1.10.2.js"></script>
    
    
    <?php
        // Nếu đang ở giao diện checkout
        if(isset($order_id)) {?>
        <script>
            var pay_status = 'Unpaid';
            
            // Hàm kiểm tra trạng thái đơn hàng
            // Sử dụng Ajax để lấy trạng thái đơn hàng. Nếu thanh toán thành công thì hiển thị Box đã thanh toán thành công, ẩn box checkout
            function check_payment_status() {
                if(pay_status == 'Unpaid') {
                    $.ajax({
                        type: "POST",
                        data: {order_id: '<?= $order_id;?>'},
                        url: "check_payment_status.php",
                        dataType:"json",
                        success: function(data){
                            if(data.payment_status == "Paid") {
                                $("#checkout_box").hide();
                                $("#success_pay_box").show();
                                pay_status = 'Paid';
                            }
                        }
                    });
                }
            }
            //Kiểm tra trạng thái đơn hàng 1 giây một lần
            setInterval(check_payment_status, 1000);
        </script>
    <?php } ?>
    
</body>
</html>                