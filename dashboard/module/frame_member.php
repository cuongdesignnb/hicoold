<div class="container-fluid">

	<div class="page-title">

		<div class="row">

			<div class="col-6">

				<h4>Quản thành viên</h4>

			</div>

			<div class="col-6">

				<ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="index.html">                                       

                        <svg class="stroke-icon">

							<use href="assets/svg/icon-sprite.svg#stroke-home"></use>

						</svg></a></li>

						<li class="breadcrumb-item">Quản thành viên</li>

						<li class="breadcrumb-item active">Danh sách thành viên</li>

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

									<th style="width:20px;">ID</th>

									<th>Họ tên</th>

									<th>Số điện thoại</th>

									<th>Điểm</th>
									<th> Loại khách </th>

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

									$db->where('user_id ',$edit);

									$pro = $db->getOne("user");

								}

								if(!empty($copy)){

									$db->where('user_id ',$edit);

									$pro = $db->getOne("user");

								}

								if($copy!=''){echo '<input type="hidden" name="btCopy" value="ok" style="display:none;"/> ';

									}else if($edit!=''){echo '<input type="hidden" name="btEdit" value="'.$edit.'" style="display:none;"/> ';

									}else{echo '<input type="hidden" name="btNew" value="ok" style="display:none;"/> ';

								}

							?>

							<input type="hidden" name="a" value="add_member" style="display:none;"/> 

							<label class="col-sm-12 control-label" for="user_hoten">Họ tên</label> 

							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['user_hoten'];?>" name="user_hoten" id="user_hoten" placeholder="Họ Tên" class="form-control"> </div>

						</div>

						<div class="form-group col-sm-12 btm_border">

							<label class="col-sm-12 control-label" for="user_name">Tên đăng nhập</label> 

							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['user_name'];?>" name="user_name" id="user_name" placeholder="Tên đăng nhập" class="form-control"> </div>

						</div>

						<div class="form-group col-sm-12 btm_border">

							<label class="col-sm-12 control-label" for="user_pass">Mật khẩu</label> 

							<div class="col-sm-12"> <input type="password" value="<?php echo @$pro['user_pass'];?>" name="user_pass" id="user_pass" placeholder="Mật khẩu" class="form-control"> </div>

						</div>

						<div class="form-group col-sm-12 btm_border">

							<label class="col-sm-12 control-label frame_member.php" for="user_email">Email</label> 

							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['user_email'];?>" name="user_email" id="user_email" placeholder="Email" class="form-control"> </div>

						</div>

						<div class="form-group col-sm-12 btm_border">

							<label class="col-sm-12 control-label" for="user_didong">Số điện thoại</label> 

							<div class="col-sm-12"> <input type="text" value="<?php echo @$pro['user_didong'];?>" name="user_didong" id="user_didong" placeholder="Số điện thoại" class="form-control"> </div>

						</div>

						<!-- danng add !-->
						<?php 
						$checked = '';
						if($pro['user_si']){
							$checked = 'checked';
						}
						?>
						<div class="form-group col-sm-12 btm_border">

							<label class="col-sm-12 control-label frame_member.php" for="user_email">Khách sỉ: </label> 

							<div class="col-sm-12"> 
								<input type="checkbox"  value="<?php echo @$pro['user_si'];?>"   <?php echo $checked; ?> name="user_si" id="user_si"  /> </div>

						</div>
						<!--  END. danng add !-->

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

    	var t = $('#product_add').serialize();
    	console.log('data:');
    	console.log(t);
    	console.log('123');
        $.ajax({

            type: "POST",

            url: "ajax/",

            data: $('#product_add').serialize(), // serializes the form's elements.

            beforeSend: function( xhr ) {

                $('#successful-v-wizard').html('<div class="form-completed text-center"><img src="assets/images/ajax-loader.gif" alt="successful"><h6>Đang tải lên, vui lòng chờ trong giây lát.</h6></div>');

			},

            success: function(data)

            {	
            	// console.log('data:');
            	// console.log(data);
            	// console.log('end data');
            	// return 1;

                if(data == 'Cập nhật thành công!'){

					alert('Đã cập nhật thành công!');

                    window.location.href = 'member';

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

						d.a = "member";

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
						console.log('data:');
						console.log(data);

						return ' <ul class="action"><li class="edit"> <a href="user_view?id='+data[4]+'"><i class="icon-search"></i></a></li>  <li class="edit"> <a href="#"><i class="icon-pencil-alt"></i></a></li> <li class="delete"><a href="#"><i class="icon-trash"></i></a></li></ul>';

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

				window.location.href = "member?edit="+data[4];

			});

			$('#product_list tbody').on('click', '.delete', function() {

				var data = table.row($(this).parents('tr')).data();

				var datas = $(this).parents('tr');

				if (confirm('Bạn có chắc chắn muốn XÓA thành viên này không thể phục hồi') == true) {

					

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