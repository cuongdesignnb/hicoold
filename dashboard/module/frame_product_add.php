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

		$db->where ('product_id ="'.$edit.'"');

		if($ac!=''){

			$pro = $db->getOne("products_backup");

			}else{

			$pro = $db->getOne("products");

        }

		if(!empty($pro['product_group']))$groups = $pro['product_group'];

    }

	if(!empty($copy)){

		$db->where ('product_id ="'.$copy.'"');

		if($ac!=''){

			$pro = $db->getOne("products_backup");

			}else{

			$pro = $db->getOne("products");

        }

    } 

    ?><div class="container-fluid">

    <div class="page-title">

        <div class="row">

            <div class="col-6">

                <h4>Thêm / Sửa sản phẩm</h4>

            </div>

            <div class="col-6">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="index.html">                                       

                        <svg class="stroke-icon">

                            <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>

                        </svg></a></li>

                        <li class="breadcrumb-item">Sản phẩm</li>

                        <li class="breadcrumb-item active"> Thêm / Sửa sản phẩm</li>

                </ol>

            </div>

        </div>

    </div>

</div>

<div class="container-fluid">

    <div class="row">

        <div class="ssss col-sm-12"> 

            <div class="card">

                <div class="card-header">

                    <h4>Thêm / Sửa sản phẩm</h4>

                </div>

                <div class="card-body">

                    <div class="horizontal-wizard-wrapper vertical-options">

                        <div class="row g-3">

                            <div class="col-md-3 main-horizontal-header vertical-main-wizard">

                                <div class="nav flex-column header-vertical-wizard" id="vertical-wizard-tab" role="tablist" aria-orientation="vertical">

                                    <a class="nav-link active" id="wizard-v-info-tab" data-bs-toggle="pill" href="#wizard-v-info" role="tab" aria-controls="wizard-v-info" aria-selected="true"> 

                                        <div class="vertical-wizard">

                                            <div class="stroke-icon-wizard"><i class="fa fa-info-circle"></i></div>

                                            <div class="vertical-wizard-content"> 

                                                <h6>Thông tin cơ bản</h6>

                                                <p>Nội dung cơ bản sản phẩm</p>

                                            </div>

                                        </div>

                                    </a>

                                    <a class="nav-link" id="bank-v-wizard-tab" data-bs-toggle="pill" href="#bank-v-wizard" role="tab" aria-controls="bank-v-wizard" aria-selected="false"> 

                                        <div class="vertical-wizard">

                                            <div class="stroke-icon-wizard"><i class="fa fa-image"></i></div>

                                            <div class="vertical-wizard-content"> 

                                                <h6>Hình ảnh</h6>

                                                <p>Hình ảnh sản phẩm</p>

                                            </div>

                                        </div>

                                    </a>

                                    <a class="nav-link <?php if(@$pro['product_sanphamso']){}else{echo 'd-none';};?>" id="sanphamso-v-wizard-tab" data-bs-toggle="pill" href="#sanphamso-v-wizard" role="tab" aria-controls="bank-v-wizard" aria-selected="false"> 

                                        <div class="vertical-wizard">

                                            <div class="stroke-icon-wizard"><i class="fa fa-qrcode"></i></div>

                                            <div class="vertical-wizard-content"> 

                                                <h6>Sản phẩm số</h6>

                                                <p>Là sản phẩm số</p>

                                            </div>

                                        </div>

                                    </a>

                                    <a class="nav-link" id="money-v-wizard-tab" data-bs-toggle="pill" href="#money-v-wizard" role="tab" aria-controls="money-v-wizard" aria-selected="false"> 

                                        <div class="vertical-wizard">

                                            <div class="stroke-icon-wizard"><i class="fa fa-money"></i></div>

                                            <div class="vertical-wizard-content"> 

                                                <h6>Giá Sản phẩm</h6>

                                                <p>Giá, các tuỳ chọn giá sản phẩm</p>

                                            </div>

                                        </div>

                                    </a>

                                    <a class="nav-link" id="inquiry-v-wizard-tab" data-bs-toggle="pill" href="#inquiry-v-wizard" role="tab" aria-controls="inquiry-v-wizard" aria-selected="false"> 

                                        <div class="vertical-wizard">

                                            <div class="stroke-icon-wizard"><i class="fa fa-search"></i></div>

                                            <div class="vertical-wizard-content"> 

                                                <h6>SEO</h6>

                                                <p>Các thiết lập Meta SEO</p>

                                            </div>

                                        </div>

                                    </a>

                                    <a class="nav-link" id="successful-v-wizard-tab" data-bs-toggle="pill" href="#successful-v-wizard" role="tab" aria-controls="successful-v-wizard" aria-selected="false"> 

                                        <div class="vertical-wizard">

                                            <div class="stroke-icon-wizard"><i class="fa fa-check"></i></div>

                                            <div class="vertical-wizard-content"> 

                                                <h6>Hoàn thành</h6>

                                                <p>Xác nhận Cập nhật</p>

                                            </div>

                                        </div>

                                    </a>

                                </div>

                            </div>

                            <div class="col-md-9 border-start border-2"><form action="" method="post" id="product_add" enctype="multipart/form-data" accept-charset="utf-8">

                                <div class="tab-content dark-field" id="vertical-wizard-tabContent">

                                    <div class="tab-pane fade show active" id="wizard-v-info" role="tabpanel" aria-labelledby="wizard-v-info-tab">

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="product_sanphamso">Sản phẩm số</label> 

                                            

                                            

                                            

                                            

                                            <select class="form-select"  data-placeholder="Chọn thể loai" tabindex="2" data-hide-disabled="true" id="product_sanphamso" name="product_sanphamso">

                                                <option <?php if(@$pro['product_sanphamso'] == 0){echo 'selected';};?> value="0">Sản phẩm vật lý</option>

                                                <option <?php if(@$pro['product_sanphamso'] == 1){echo 'selected';};?> value="1">Sản phẩm Mã QR</option>

                                                <option <?php if(@$pro['product_sanphamso'] == 2){echo 'selected';};?> value="2">Sản phẩm API</option>

                                            </select>

                                            

                                        </div>

                                        <div class="form-group col-sm-12 btm_border">

                                            <?php

                                                if($copy!=''){echo '<input type="hidden" name="btCopy" value="ok" style="display:none;"/> ';

                                                    }else if($edit!=''){echo '<input type="hidden" name="btEdit" value="'.$edit.'" style="display:none;"/> ';

                                                    }else{echo '<input type="hidden" name="btNew" value="ok" style="display:none;"/> ';

                                                }

                                            ?>

                                            <input type="hidden" name="csrf_test_name" value="07d8477be5f5a7fe1cd6348bd99610b2" style="display:none;"/> 

                                            <input type="hidden" name="a" value="add_pro" style="display:none;"/> 

                                            <label class="col-sm-12 control-label" for="demo-hor-1">Tiêu đề sản phẩm</label> 

                                            <div class="col-sm-12"> <input type="text" value="<?php echo @$pro['product_name'];?>" name="title" id="product_name" placeholder="Tiêu đề sản phẩm" class="form-control"> </div>

                                        </div>
                                        <div class="col-sm-12 mt-2">
                                         <button type="button" class="btn btn-warning btn-sm" onclick="$('#outlineModal').modal('show')">
                                          <i class="fa fa-magic"></i> Tự động sinh nội dung
                                        </button>
                                        <span id="ai-status" style="margin-left: 10px; color: #666;"></span>
                                        </div>

                                        

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="product_url">Đường dẫn</label> 

                                            <div class="col-sm-12"><input type="text" value="<?php if(!empty($copy)){$nu = '-'.substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyz"), 0, 1);}else{$nu ='';} echo @$pro['product_url'].$nu;?>" name="product_url" id="product_url" placeholder="Đường dẫn sản phẩm" class="form-control"><span id="review_url"><?php if(isset($pro['product_url'])){echo 'https://'.$_SERVER['SERVER_NAME'].'/'.$pro['product_url'].'';};?></span>

                                                <style>

                                                    span#review_url {

                                                    font-size: 12px;

                                                    color: #999;

                                                    }

                                                </style>

                                            </div>

                                        </div>

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-5">Tên ngắn gọn</label> 

                                            <div class="col-sm-12"> <input type="text" name="product_donvi" value="<?php echo @$pro['product_donvi'];?>" id="product_donvi" placeholder="Tên ngắn gọn" class="form-control unit"> </div>

                                        </div>

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-1">Mã sản phẩm</label> 

                                            <div class="col-sm-12"> <input type="text" value="<?php echo @$pro['product_pid'];?>" name="product_pid" id="demo-hor-1" placeholder="Mã sản phẩm" class="form-control"> </div>

                                        </div>

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-2">Thể loại</label> 

                                            <div class="col-sm-12">

                                                <select class="form-select"  data-placeholder="Chọn thể loai" tabindex="2" data-hide-disabled="true" id="categoryaa" name="category">

                                                    <option value="0">===Chọn thể loại===</option>

                                                    <?php

                                                        

                                                        $mnr= Array ("cat_id", "cat_name", "cat_desc", "cat_icon", "cat_status", "cat_stt", "cat_parent");

                                                        $db->where ("cat_parent", 0);

                                                        $db->orderBy("cat_stt","asc");

                                                        $mnr = $db->get ("cat_product", null, $mnr);

                                                        if ($db->count > 0){

                                                            $i=1;$sf='';

                                                            foreach ($mnr as $mnr) {

                                                                if(@$pro['product_cat']==$mnr['cat_id'])$sf=' selected';

                                                                echo'<option'.$sf.' value="'.$mnr['cat_id'].'" >'.$mnr['cat_name'].'</option>';

                                                                $sf='';

                                                            }

                                                        }

                                                    ?>

                                                </select>

                                            </div>

                                        </div>

                                        <div class="form-group col-sm-12 btm_border" id="brn"></div>

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-5">Sản phẩm gợi Ý</label> 

                                            <div class="col-sm-12"> 

                                                <select class="form-select" multiple="multiple" data-placeholder="Chọn thể loai" tabindex="2" data-hide-disabled="true" id="product_goiy" name="product_goiy[]">

                                                    <option value="0">===Chọn thể loại===</option>

                                                    <?php

                                                        if(!empty($_GET['t'])){

                                                            

                                                            print_r(json_decode($pro['product_goiy']));

                                                            

                                                        }

                                                        $sanpham_list = $db->get ("products");

                                                        // print_r($sanpham_list);

                                                        if ($db->count > 0){

                                                            $i=1;$sfs='';

                                                            foreach ($sanpham_list as $mnr) {

                                                                if(!empty($pro['product_goiy'])){

                                                                    if(in_array($mnr['product_id'], @json_decode($pro['product_goiy']))){$sfs=' selected'; }else{$sfs='';};

                                                                }

                                                                echo'<option'.$sfs.' value="'.$mnr['product_id'].'" >'.$mnr['product_name'].'</option>';

                                                                $sfs='';

                                                            }

                                                        }

                                                    ?>

                                                </select>

                                                

                                                

                                                

                                            <input type="text" name="product_video" value="<?php echo @$pro['product_video'];?>" id="demo-hor-5" placeholder="URL Video Youtube" class="form-control product_video"> </div>

                                        </div>

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-5">Bán Chạy</label> 

                                            <div class="form-check form-switch">

                                                <input class="form-check-input" id="flexSwitchCheckDefault_sanphamhot" type="checkbox" <?php if(@$pro['product_hot']){echo 'checked';};?> name="product_hot" role="switch" required="">

                                                <label class="form-check-label" for="flexSwitchCheckDefault_sanphamhot">Sản phẩm Bán Chạy</label>

                                            </div>

                                        </div> 

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-5">Sản phẩm Giới hạn</label> 

                                            <div class="form-check form-switch">

                                                <input class="form-check-input" id="flexSwitchCheckDefault_sanphamhotthang" type="checkbox" <?php if(@$pro['product_hotthang']){echo 'checked';};?> name="product_hotthang" role="switch" required="">

                                                <label class="form-check-label" for="flexSwitchCheckDefault_sanphamhotthang">Sản phẩm Giới hạn</label>

                                            </div>

                                        </div>

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-5">Nổi bật</label> 

                                            <div class="form-check form-switch">

                                                <input class="form-check-input" id="flexSwitchCheckDefault_noibat" type="checkbox" <?php if(@$pro['product_noibat']){echo 'checked';};?> name="product_noibat" role="switch" required="">

                                                <label class="form-check-label" for="flexSwitchCheckDefault_noibat">Sản phẩm Nổi bật</label>

                                            </div>

                                        </div>


                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-5">Phổ biến</label> 

                                            <div class="form-check form-switch">

                                                <input class="form-check-input" id="flexSwitchCheckDefault_phobien" type="checkbox" <?php if(@$pro['product_phobien']){echo 'checked';};?> name="product_phobien" role="switch" required="">

                                                <label class="form-check-label" for="flexSwitchCheckDefault_phobien">Sản phẩm Phổ biến</label>

                                            </div>

                                        </div>


                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-5">Trang chủ</label> 

                                            <div class="form-check form-switch">

                                                <input class="form-check-input" id="flexSwitchCheckDefault_trangchu" type="checkbox" <?php if(@$pro['product_trangchu']){echo 'checked';};?> name="product_trangchu" role="switch" required="">

                                                <label class="form-check-label" for="flexSwitchCheckDefault_trangchu">Sản phẩm Trang chủ</label>

                                            </div>

                                        </div>


                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-5">Hết Hàng</label> 

                                            <div class="form-check form-switch">

                                                <input class="form-check-input" id="flexSwitchCheckDefault_hethang" type="checkbox" <?php if(@$pro['product_hethang']){echo 'checked';};?> name="product_hethang" role="switch" required="">

                                                <label class="form-check-label" for="flexSwitchCheckDefault_hethang">Sản phẩm đã hết</label>

                                            </div>

                                        </div>

                                        <div class="form-group col-sm-12 btm_border" style="display:none">

                                            <label class="col-sm-12 control-label" for="demo-hor-11">Thẻ</label> 

                                            <div class="col-sm-12"> <input type="text" name="tag" value="<?php echo @$pro['product_tag'];?>" data-role="tagsinput" placeholder="Thẻ" class="form-control"> </div>

                                        </div>

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-13">Mô tả ngắn</label> 

                                            <div class="col-sm-12"><textarea rows="10" class="form-control editor" id="description_ai" contenteditable="true" runat="server" data-height="200" name="description" data-name="description"><?php echo @stripslashes($pro['product_desc']);?></textarea> </div>

                                        </div> 

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-13">Giới thiệu chi tiết</label> 

                                            <div class="col-sm-12"><textarea rows="1" class="form-control editor" id="content_ai" contenteditable="true" name="content" data-name="content"><?php echo @stripslashes($pro['product_content']);?></textarea></div>

                                        </div>

                                        

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-13">Thông số kỹ thuật</label> 

                                            <div class="col-sm-12"><textarea rows="1" class="form-control editor" id="product_thongsokythuat" contenteditable="true" name="product_thongsokythuat" data-name="product_thongsokythuat"><?php echo @stripslashes($pro['product_thongsokythuat']);?></textarea></div>

                                        </div>

                                    </div>

                                    <div class="tab-pane fade" id="bank-v-wizard" role="tabpanel" aria-labelledby="bank-v-wizard-tab">

                                        <div class="form-group col-sm-12 btm_border">

                                            <div class="col-sm-12">

                                                <input type="hidden" value="<?php echo @$pro['product_thumb'];?>" class="thumb" name="thumb"><input type="hidden" value="<?php echo @$groups;?>" class="groupimg" name="groupimg">

                                                <div class="row">

                                                    <div class="col-sm-10">

                                                        <div class="img-zone text-center" id="img-zone">

                                                            <div class="img-drop">

                                                                <i class="icons-uploadz fa fa-cloud-upload" aria-hidden="true"></i>

                                                                

                                                                <h2 style="font-weight: bold; margin-right: 10px; text-align: center; width: 100%;font-size: 13px; color: #5a5a5a;">Kéo và thả hình <em> - hoạc - </em> <span class="btn btn-success btn-file">Chọn file hình<input type="file" id="upload_photo" multiple="" accept="image/*"></span></h2>

                                                            </div>

                                                        </div>

                                                        <div class="progress hidden">

                                                            <div style="width: 0%" aria-valuemax="100" aria-valuemin="0" aria-valuenow="0" role="progressbar" class="progress-bar progress-bar-success progress-bar-striped active">

                                                                <span class="sr-only">0% Hoàn thành</span>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-sm-2 hinhdaidien"><img class="thumb" style="height:100px;" src="<?php echo isset($pro['product_thumb'])?('../'.$pro['product_thumb']): 'assets/images/placeholder.jpg';?>"></div>

                                                </div>

                                                <div id="img-preview" class="col-sm-12">

                                                    <?php

                                                        if(!empty($groups)){

                                                            $cols = Array ("images_id", "images_groups", "images_link");

                                                            $db->where ("images_groups", $groups);

                                                            $img = $db->get ("images", null, $cols);

                                                            if ($db->count > 0)

                                                            foreach ($img as $img) { 

                                                                if($pro['product_thumb']==$img['images_link']){$imgac='tick';}else{$imgac='untick';}

                                                                echo'<div class="thumbsid'.$img['images_id'].'" style="padding-left: 9px;float: left;height: 111px;max-width:100px;"><div style="height: 111px;max-width:100px;" class="thumbnail ">

                                                                <img data-id="'.$img['images_id'].'" class="xoahinh" style="position: absolute;z-index: 2;" src="assets/images/details_close.png" /><img class="thumb" style="height:100px;" src="../'.$img['images_link'].'" /><img data-url="'.$img['images_link'].'" class="setthumb" style="top:-17px;position:relative;z-index:2;" src="assets/images/'.$imgac.'.png" />

                                                                </div></div>';

                                                            }

                                                        }

                                                    ?>

                                                </div>

                                            </div>

                                            <style>.icons-uploadz{

                                                font-size: 105px;

                                                color: #9d9d9d;}#img-zone{padding: 16px;

                                                border: 1px dashed #ddd;}

                                                .btn.btn-file > input[type='file'] {

                                                position: absolute;

                                                top: 0;

                                                right: 0;

                                                min-width: 100%;

                                                min-height: 100%;

                                                text-align: right;

                                                opacity: 0;

                                                filter: alpha(opacity=0);

                                                outline: none;

                                                background: white;

                                                cursor: inherit;

                                                display: block;

                                                }

                                            </style>

                                        </div>

                                    </div>

                                    <div class="tab-pane fade" id="sanphamso-v-wizard" role="tabpanel" aria-labelledby="inquiry-v-wizard-tab">

                                        <div class="form-group btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-6">Sản phẩm số</label> 

                                            <div class="col-sm-12"> 

                                                

                                                

                                                <div class="col-sm-12">

                                                    <input type="hidden" value="<?php echo @$pro['product_thumb'];?>" class="thumb" name="thumb"><input type="hidden" value="<?php echo @$groups;?>" class="groupimg" name="groupimg">

                                                    <div class="row">

                                                        <div class="col-sm-10">

                                                            <div class="img-zone text-center" id="img-zone">

                                                                <div class="img-drop">

                                                                    <i class="icons-uploadz fa fa-cloud-upload" aria-hidden="true"></i>

                                                                    

                                                                    <h2 style="font-weight: bold; margin-right: 10px; text-align: center; width: 100%;font-size: 13px; color: #5a5a5a;">Kéo và thả hình <em> - hoạc - </em> <span class="btn btn-success btn-file">Chọn file hình<input type="file" id="upload_qrcode" multiple="" accept="image/*"></span></h2>

                                                                </div>

                                                            </div>

                                                            <div class="progress hidden">

                                                                <div style="width: 0%" aria-valuemax="100" aria-valuemin="0" aria-valuenow="0" role="progressbar" class="progress-bar progress-bar-success progress-bar-striped active">

                                                                    <span class="sr-only">0% Hoàn thành</span>

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="col-sm-2 hinhdaidien"><img class="thumb" style="height:100px;" src="<?php echo isset($pro['product_thumb'])?('../'.$pro['product_thumb']): 'assets/images/placeholder.jpg';?>"></div>

                                                    </div>

                                                    <div id="code-preview" class="col-sm-12">

                                                        <?php

                                                            if(!empty($groups)){

                                                                $cols = Array ("images_id", "images_groups", "images_link");

                                                                $db->where ("images_groups", $groups);

                                                                $img = $db->get ("images", null, $cols);

                                                                if ($db->count > 0)

                                                                foreach ($img as $img) { 

                                                                    if($pro['product_thumb']==$img['images_link']){$imgac='tick';}else{$imgac='untick';}

                                                                    echo'<div class="thumbsid'.$img['images_id'].'" style="padding-left: 9px;float: left;height: 111px;max-width:100px;"><div style="height: 111px;max-width:100px;" class="thumbnail ">

                                                                    <img data-id="'.$img['images_id'].'" class="xoahinh" style="position: absolute;z-index: 2;" src="assets/images/details_close.png" /><img class="thumb" style="height:100px;" src="../'.$img['images_link'].'" /><img data-url="'.$img['images_link'].'" class="setthumb" style="top:-17px;position:relative;z-index:2;" src="assets/images/'.$imgac.'.png" />

                                                                    </div></div>';

                                                                }

                                                            }

                                                        ?>

                                                    </div>

                                                </div>

                                                

                                                

                                                

                                                

                                                

                                                

                                                

                                                

                                                

                                                

                                            </div>

                                        </div>

                                    </div>

                                    <div class="tab-pane fade" id="money-v-wizard" role="tabpanel" aria-labelledby="inquiry-v-wizard-tab">

                                        <div class="form-group btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-6">Loại SIM</label> 

                                            <select class="form-select"  data-placeholder="Chọn loai" tabindex="2" data-hide-disabled="true" id="product_esim" name="product_esim">

                                                <option <?php if($pro['product_esim'] == '0'){echo 'selected';};?> value="0">LESIM</option>

                                                <option <?php if($pro['product_esim'] == '1'){echo 'selected';};?> value="1">ESIM</option>

                                            </select>
                                        </div>

                                        <div class="form-group btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-6">Giá bán</label> 

                                            <div class="col-sm-12"> <input type="number" name="sale_price" id="demo-hor-6" min='0' step='.01' placeholder="Giá bán" value='<?php echo @$pro['product_giaban']?>' class="form-control"> </div>

                                        </div>

                                        <div class="form-group btm_border hidden">

                                            <label class="col-sm-12 control-label" for="demo-hor-7">Giá mua</label> 

                                            <div class="col-sm-12"> <input type="number" name="purchase_price" id="demo-hor-7" min='0' step='.01' value='0' placeholder="Giá mua" class="form-control"> </div>

                                        </div>

                                        <div class="form-group btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-10">Giảm giá sản phẩm</label> 

                                            <div class="col-sm-12"> <input type="number" name="discount" id="demo-hor-10" min='0' value='<?php echo @$pro['product_discount']?>' step='.01' placeholder="Giảm giá sản phẩm" class="form-control"> </div> 

                                        </div>

                                        <div class="form-group btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-10">Số lượng</label> 

                                            <div class="col-sm-12"> <input type="text" name="product_quantity" min='0' value='<?php echo @$pro['product_quantity'];?>' step='.01' placeholder="Số lượng" class="form-control"> </div>

                                            <span class="btn unit_set"></span> 

                                        </div>

                                        

                                        <div class="form-group btm_border">

                                            <div class="col-sm-12"> 

                                                <div class="row"> 

                                                    <div class="col-sm-8"> 

                                                        <label class="col-sm-12 control-label" for="product_affiliate">Giá cho Affiliate</label> 

                                                        <div class="col-sm-12"> <input type="number" name="product_affiliate" min='0' value='<?php echo isset($pro['product_affiliate'])?$pro['product_affiliate']:'0';?>' step='.01' placeholder="Giá chiết khấu cho affiliate" class="form-control"> </div>

                                                    </div>

                                                    <div class="col-sm-4"> 

                                                        <label class="col-sm-12 control-label" for="product_affiliate_type">Loại</label> 

                                                        <div class="col-sm-12"> 

                                                            <select class="demo-chosen-select"  data-placeholder="Loại chiết khấu" tabindex="2" data-hide-disabled="true" id="product_affiliate_type" name="product_affiliate_type">

                                                                <option<?php if(@$pro['product_affiliate_type']==0)echo' selected';?> value="0">Số tiền</option>

                                                                <option<?php if(@$pro['product_affiliate_type']==1)echo' selected';?> value="1">%</option>

                                                                

                                                            </select>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="form-group btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-10">Biến thể</label>

                                            <div class="row">

                                                <div class="col-sm-6">

                                                    <label class="col-sm-12 control-label" for="demo-hor-10">Tên biến thể (Thời gian)</label> 

                                                    <div class="col-sm-12"> <input type="text" name="product_bienthe1" placeholder="Tên biến thể 1" value="<?php echo @$pro['product_bienthe1']?>" class="form-control"> </div>

                                                </div>

                                                <div class="col-sm-6">

                                                    <label class="col-sm-12 control-label" for="demo-hor-10">Tên biến thể (Dung lượng)</label> 

                                                    <div class="col-sm-12"> <input type="text" name="product_bienthe2" placeholder="Tên biến thể 2" value="<?php echo @$pro['product_bienthe2']?>" class="form-control"> </div>

                                                </div>

                                            </div>

                                            <div id="variations"></div>

                                            <button type="button" id="add-variation" class="btn btn-secondary mt-3">Thêm biến thể</button>

                                            <br>

                                        </div>

                                        

                                        <div class="form-group btm_border">

                                            <label class="col-sm-12 control-label" for="product_events">Sự kiện</label> 

                                            <div class="col-sm-12">

                                                <select class="demo-chosen-select"  data-placeholder="Chọn Sự kiện" tabindex="2" data-hide-disabled="true" id="product_events" name="product_events">

                                                    <option value="0">===Sự kiện===</option>

                                                    <?php

                                                        $eventss = $db->get ("events");

                                                        if ($db->count > 0){

                                                            foreach ($eventss as $events) { $sf='';

                                                                if($pro['product_events']==$events['events_id'])$sf=' selected';

                                                                echo'<option '.$sf.' value="'.$events['events_id'].'" >'.$events['name'].'</option>';

                                                                $sf='';

                                                            }

                                                        }

                                                    ?>

                                                </select>

                                            </div>

                                        </div>

                                        <div class="form-group btm_border d-none">

                                            <label class="col-sm-12 control-label" for="demo-hor-10">Thời gian deal</label> 

                                            <div class="col-sm-12"> <input type="text" name="deal" id="time_deal" min='0' value='<?php echo @date('d-m-Y H:i',$pro['product_deal'])?>' step='.01' placeholder="Thời gian deal" class="form-control"> </div>

                                            <span class="btn unit_set"></span> 

                                        </div>

                                        

                                        <div class="form-group btm_border d-none">

                                            <label class="col-sm-12 control-label" for="demo-hor-10">Số lượng deal</label> 

                                            <div class="col-sm-12"> <input type="number" name="product_deal_soluong" min='0' value='<?php echo isset($pro['product_deal_soluong'])?$pro['product_deal_soluong']:'0';?>' step='.01' placeholder="Số lượng DEAL" class="form-control"> </div>

                                        </div>

                                        <div class="form-group btm_border d-none">

                                            <label class="col-sm-12 control-label" for="demo-hor-10">Đã bán</label> 

                                            <div class="col-sm-12"> <input type="number" name="product_deal_daban" min='0' value='<?php echo isset($pro['product_deal_daban'])?$pro['product_deal_daban']:'0';?>' step='.01' placeholder="Số lượng DEAL đã bán" class="form-control"> </div>

                                        </div>

                                        <div class="form-group btm_border d-none">

                                            <label class="col-sm-12 control-label" for="demo-hor-13">Ưu đãi</label> 

                                            <div class="col-sm-12"><textarea rows="10" class="form-control editor" id="summernotes" contenteditable="true" runat="server" data-height="200" name="product_uudai" data-name="product_uudai"><?php echo @stripslashes($pro['product_uudai']);?></textarea> </div>

                                        </div>

                                        <div class="form-group btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-10">Quà tặng</label> 

                                            <div class="col-sm-12"> <textarea rows="5" class="form-control editor"" contenteditable="true" runat="server" name="quatang" data-name="quatang" placeholder="Quà tặng"><?php echo @stripslashes($pro['product_quatang'])?></textarea></div>

                                            <span class="btn unit_set"></span> 

                                        </div>

                                    </div>

                                    

                                    

                                    <div class="tab-pane fade" id="inquiry-v-wizard" role="tabpanel" aria-labelledby="inquiry-v-wizard-tab">

                                        

                                        <div class="form-group col-sm-12">

                                            <label class="col-sm-12 control-label" for="demo-hor-1">Meta Title</label> 

                                            <div class="col-sm-12"> <input type="text" value="<?php echo @$pro['product_title'];?>" name="product_title" id="product_title" placeholder="Meta Title" class="form-control"> </div>

                                        </div>

                                        <div class="form-group col-sm-12">

                                            <label class="col-sm-12 control-label" for="demo-hor-1">Meta Description</label> 

                                            <div class="col-sm-12"> <textarea placeholder="Meta Description" rows="3" class="form-control" name="product_description" data-name="product_keywords"><?php echo @$pro['product_description'];?></textarea></div>

                                        </div>

                                        <div class="form-group col-sm-12 btm_border">

                                            <label class="col-sm-12 control-label" for="demo-hor-1">Meta Keywords</label> 

                                            <div class="col-sm-12"><em>Cách nhau bởi dấu phẩy (,)</em> <textarea placeholder="Meta Keywords" rows="3" class="form-control" name="product_keywords" data-name="product_keywords"><?php echo @$pro['product_keywords'];?></textarea></div>

                                        </div>

                                    </div>

                                    <div class="tab-pane fade" id="successful-v-wizard" role="tabpanel" aria-labelledby="successful-v-wizard-tab">

                                        <div class="form-completed text-center"><img src="assets/images/gif/online-shopping.gif" style="    height: 300px;" alt="successful">

                                            <h6>Hãy đảm bảo bạn đã chắc chắn đủ thông tin cần thiết.</h6>

                                            <button class="btn btn-primary" id="nextbtn" onclick="add_pro_submit(this);" type="button">Cập nhật <i class="fa fa-paper-plane-o proceed-next pe-2"></i></button>

                                        </div>

                                    </div>

                                </div></form>
                                <!-- BEGIN: Modal nhập sườn nội dung GPT -->
<div class="modal fade" id="outlineModal" tabindex="-1" role="dialog" aria-labelledby="outlineModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tùy chọn sườn nội dung</h5>
      </div>
      <div class="modal-body">
        <p>Bạn có thể nhập sườn nội dung sản phẩm theo ý muốn. Nếu bỏ trống, GPT sẽ tự tạo sườn mặc định.</p>
        <textarea id="custom_outline" class="form-control" rows="6" placeholder="Ví dụ:
1. Giới thiệu sản phẩm
2. Tính năng nổi bật
3. Hướng dẫn sử dụng
4. Câu hỏi thường gặp"></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Bỏ qua</button>
        <button type="button" class="btn btn-primary" onclick="confirmOutline()">OK</button>
      </div>
    </div>
  </div>
</div>
<!-- END: Modal nhập sườn nội dung GPT -->


                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
function confirmOutline() {
    const outline = document.getElementById('custom_outline').value.trim();
    $('#outlineModal').modal('hide');

    setTimeout(() => {
        generateProductContent(outline); // truyền outline vào
    }, 100); // đợi modal đóng xong mới gọi
}

function generateProductContent(outline = '') {
    const title = document.getElementById('product_name').value;
    if (!title.trim()) {
        alert('Vui lòng nhập tiêu đề sản phẩm.');
        return;
    }

    const statusEl = document.getElementById('ai-status');
    statusEl.innerText = '⏳ Đang sinh nội dung...';

    fetch('/dashboard/lib/auto-content.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'title=' + encodeURIComponent(title) + '&outline=' + encodeURIComponent(outline)
    })
    .then(res => res.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
            statusEl.innerText = '❌ AI lỗi hoặc trả sai định dạng';
            return;
        }

        // ✅ Đổ mô tả ngắn
        if (tinymce.get('description_ai')) {
            tinymce.get('description_ai').setContent(data.description || '');
        } else {
            const descField = document.getElementById('description_ai');
            if (descField) descField.value = data.description || '';
        }

        // ✅ Đổ nội dung chi tiết
        if (tinymce.get('content_ai')) {
            tinymce.get('content_ai').setContent(data.content || '');
        } else {
            const contentField = document.getElementById('content_ai');
            if (contentField) contentField.value = data.content || '';
        }

        // ✅ Đổ các trường SEO
        document.querySelector('input[name="product_title"]').value = data.meta_title || '';
        document.querySelector('textarea[name="product_description"]').value = data.meta_description || '';
        document.querySelector('textarea[name="product_keywords"]').value = data.meta_keywords || '';

        statusEl.innerText = '✅ Đã sinh nội dung & SEO từ AI';
    })
    .catch(err => {
        console.error(err);
        statusEl.innerText = '❌ Có lỗi khi gọi AI';
    });
}
</script>



<script>

    

    $(document).on('change', '.images', function() {

        var uniqueId = $(this).data('unique-id');

        var files = this.files;

        if (files.length === 0) {

            return; 

        }

        var formData = new FormData();

        

        for (var i = 0; i < files.length; i++) {

            formData.append('images[]', files[i]);

        }

        formData.append('unique_id', uniqueId);

        

        var previewContainer = $(this).closest('.variation').find('.image-preview');

        var uploadStatus = $(this).closest('.variation').find('.upload-status');

        

        uploadStatus.show();

        $.ajax({

            url: 'source/upload_qrcode.php',

            method: 'POST',

            data: formData,

            processData: false,

            contentType: false,

            success: function(response) {

                var images = JSON.parse(response);

                images.forEach(image => {

                    console.log(image);

                    previewContainer.append('<img src="' + image + '" class="img-thumbnail" style="max-width: 100px; margin: 5px;">');

                });

                uploadStatus.hide();

            },

            error: function() {

                alert('Có lỗi xảy ra trong quá trình tải lên.');

                uploadStatus.hide();

            }

        });

    });

</script>

<script>

    $(document).ready(function() {

        // Lắng nghe sự kiện click trên các hình ảnh có class img-thumbnail

        // $('.img-thumbnail').on('click', function() {

        $(document).on('click', '.img-thumbnail', function() {

            var userConfirm = confirm('Bạn có chắc muốn xoá Hình này?');

            if (userConfirm) {

                var imgElement = $(this);

                var imageUrl = imgElement.attr('src');

                // var fullUrl = './../' + imageUrl.replace('../../', '');

                $.ajax({

                    url: 'ajax/',

                    type: 'POST',

                    data: {

                        a: 'del_qrcode',

                        id: imageUrl

                    },

                    success: function(response) {

                        if (response === 'success') {

                            imgElement.fadeOut();

                            } else {

                            alert('Có lỗi xảy ra khi xóa hình ảnh.');

                        }

                    },

                    error: function() {

                        alert('Lỗi kết nối đến server.');

                    }

                });

            }

        });

    });

    function add_pro_submit(button) {
    button.disabled = true;
    button.textContent = "Đang xử lý..."; 
        if (typeof tinymce !== "undefined") {
        tinymce.triggerSave(); // Đồng bộ nội dung TinyMCE về <textarea>
    }

        // var datasend = $('#product_add').serializeArray();

        var formData = new FormData(document.getElementById('product_add'));

        // formData.append('product_id', productId);

        

        $('.variation').each(function(index) {

            var variationId = $(this).data('variation-id');

            var color = $(this).find('.color').val();

            var size = $(this).find('.size').val();

            var price = $(this).find('.price').val();

            var price_si = $(this).find('.price_si').val(); // danng 

            var price_aff = $(this).find('.price_aff').val();

            var quantity = $(this).find('.quantity').val();

            var wmproductId = $(this).find('.wmproductId').val();

            var uniqueId = $(this).find('.images').data('unique-id');

            var gioithieu = $(this).find('.gioithieu').val();

            formData.append('variations[' + index + '][id]', variationId);

            formData.append('variations[' + index + '][color]', color);

            formData.append('variations[' + index + '][size]', size);

            formData.append('variations[' + index + '][price]', price);

            formData.append('variations[' + index + '][price_si]', price_si);

            formData.append('variations[' + index + '][price_aff]', price_aff);


            formData.append('variations[' + index + '][quantity]', quantity);

            formData.append('variations[' + index + '][wmproductId]', wmproductId);

            formData.append('variations[' + index + '][unique_id]', uniqueId);

            formData.append('variations[' + index + '][gioithieu]', gioithieu);

            var images = $(this).find('.images')[0].files;

            for (var i = 0; i < images.length; i++) {

                formData.append('variations[' + index + '][images][]', images[i]);

            }

        });

        $.ajax({

            type: "POST",

            url: "ajax/",

            data:formData, // serializes the form's elements.

            processData: false,

            contentType: false,

            beforeSend: function( xhr ) {

                // $('#successful-v-wizard').html('<div class="form-completed text-center"><img src="assets/images/ajax-loader.gif" alt="successful"><h6>Đang tải lên, vui lòng chờ trong giây lát.</h6></div>');

            },

            success: function(data)

            {

                if(data == 1){

                    $('#successful-v-wizard').html('<div class="form-completed text-center"><img src="assets/images/gif/successful.gif" alt="successful"> <h6>Tải lên thành công!</h6><button class="btn btn-primary" id="nextbtn" onclick="location.href=\'products\';" type="button">Quay lại danh sách sản phẩm</button></div>');

                    // window.location.href = 'product_list.html';

                    // location.reload();

                }

            }

        });

    }

    

    jQuery(document).ready(function() {

        

        $('#time_deal').datetimepicker({format:'d-m-Y H:i'});

        var img_zone = document.getElementById('img-zone'),

        collect = {

            filereader: typeof FileReader != 'undefined',

            zone: 'draggable' in document.createElement('span'),

            formdata: !!window.FormData

        },

        acceptedTypes = {

            'image/png': true,

            'image/jpeg': true,

            'image/jpg': true,

            'image/gif': true

        };

        // Function to show messages

        function ajax_msg(status, msg) {

            var the_msg = '<div class="alert alert-' + (status ? 'success' : 'danger') + '">';

            the_msg += '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>';

            the_msg += msg;

            the_msg += '</div>';

            $(the_msg).insertBefore(img_zone);

        }

        // Function to upload image through AJAX

        function ajax_upload(files,sty) {

            $('.progress').removeClass('hidden');

            $('.progress-bar').css({

                "width": "0%"

            });

            $('.progress-bar span').html('0% hoàn thành');

            var formData = new FormData();

            //formData.append('any_var', 'any value');

            for (var i = 0; i < files.length; i++) {

                //formData.append('img_file_' + i, files[i]); 

                if(sty == 1){

                    formData.append('qrcode', 1);   

                    }else{

                    formData.append('qrcode', 0);   

                }

                formData.append('img_file[]', files[i]);

            }

            $.ajax({

                url: "source/upload.php?id=<?php echo @$groups;?>", // Change name according to your php script to handle uploading on server

                type: 'post',

                data: formData,

                dataType: 'json',

                processData: false,

                contentType: false,

                error: function(request) {

                    ajax_msg(false, 'Có lỗi đã xảy ra trong khi tải lên ảnh.');

                },

                success: function(json) {

                    var i=1;

                    if(sty == 1){

                        var img_preview = $('#code-preview');

                        }else{

                        var img_preview = $('#img-preview');

                    }

                    var col = '.col-sm-2';

                    $('.progress').addClass('hidden');

                    var photos = $('<div class="photos"></div>');

                    $(photos).html(json.img);

                    var lt = $(col, photos).length;

                    $('col', photos).hide();

                    $(img_preview).prepend(photos.html());

                    $(col + ':lt(' + lt + ')', img_preview).fadeIn(2000);

                    var ssss = $('.thumbnail').data('url'); 

                    $('.hinhdaidien').html('<img class="thumb" style="height:100px;" src="../'+ssss+'" />')

                    $('.thumb').val(ssss)

                    if (json.error != '')

                    ajax_msg(false, json.error);

                },

                progress: function(e) {

                    if (e.lengthComputable) {

                        var pct = (e.loaded / e.total) * 100;

                        $('.progress-bar').css({

                            "width": pct + "%"

                        });

                        $('.progress-bar span').html(pct + '% hoàn thành');

                        } else {

                        console.warn('Nội dung Thời lượng không được báo cáo!');

                    }

                }

            });

        }

        // Call AJAX upload function on drag and drop event

        function dragHandle(element) {

            element.ondragover = function() {

                return false;

            };

            element.ondragend = function() {

                return false;

            };

            element.ondrop = function(e) {

                e.preventDefault();

                ajax_upload(e.dataTransfer.files);

            }

        }

        if (collect.zone) {

            dragHandle(img_zone);

            } else {

            alert("Chức năng kéo thả không được hỗ trợ, sử dụng Chọn File để tải ảnh.");

        }

        // Call AJAX upload function on image selection using file browser button

        $(document).on('change', '#upload_photo:file', function() {

            ajax_upload(this.files,0);

        });

        $(document).on('change', '#upload_qrcode:file', function() {

            ajax_upload(this.files,1);

        });

        // File upload progress event listener

        (function($, window, undefined) {

            var hasOnProgress = ("onprogress" in $.ajaxSettings.xhr());

            if (!hasOnProgress) {

                return;

            }

            var oldXHR = $.ajaxSettings.xhr;

            $.ajaxSettings.xhr = function() {

                var xhr = oldXHR();

                if (xhr instanceof window.XMLHttpRequest) {

                    xhr.addEventListener('progress', this.progress, false);

                }

                if (xhr.upload) {

                    xhr.upload.addEventListener('progress', this.progress, false);

                }

                return xhr;

            };

        })(jQuery, window);

        $(document).on('click', '.xoahinh', function() {

            if (confirm("Xóa sẻ không thể phục hồi được!\n Bạn có chắc chắn muốn xóa?")) {

                var book_id = $(this).data("id");

                $.ajax({

                    url: 'source/upload.php',

                    data: {

                        "imgid": book_id

                    },

                    type: 'post',

                    success: function(result) {}

                });

                $('.thumbsid'+book_id).fadeOut("slow");

                // $(this).fadeOut("slow");

            }

        });

        

        

        $(document).on('click', '.setthumb', function() {

            if (confirm("Xét làm hình chính?")) {

                var url = $(this).data("url");

                $('#img-preview img').each(function(){

                    var src = $(this).attr('src').replace("assets/img/tick.png","assets/img/untick.png");

                    $(this).attr('src', src);

                });  

                $(this).attr('src', "assets/images/tick.png");

                $('.thumb').val(url);

                $('.hinhdaidien').html('<img class="thumb" style="height:100px;" src="../'+url+'" />')

                

                

            }

        });

    });

    

    $("#categoryaa").change(function () {

        $.ajax({

            type: 'POST',

            url: 'ajax/',

            data: {

                'a': 'sub_cat',

                'id': this.value

            },

            success: function(data) {

                $('#brn').html(data);

            }

        });

    });

    

    $("#product_namex").change(function () {

        $('#product_title').val(this.value);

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

    

    $("#product_urlx").change(function () {

    <?php if(!empty($pro)){

            echo "if(this.value == '".$pro['product_url']."'){return false;}";

            }?>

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

    <?php 

        if(!empty($pro['product_search'])){

            $idfs = empty($_GET['edit'])?$_GET['copy']:$_GET['edit'];

            echo "$.ajax({

            type: 'POST',

            url: 'ajax/',

            data: {

            'a': 'sub_cat',

            'product_search': '".$pro['product_search']."',

            'id': ".$pro['product_cat']."

            },

            success: function(data) {

            $('#brn').html(data);

            }

            });";

            echo "$.ajax({

            type: 'POST',

            url: 'ajax/',

            data: {

            'a': 'get_variation',

            'id': ".$idfs."

            },

            success: function(response) {

            const data = JSON.parse(response);

            if (Array.isArray(data.variations)) {

            data.variations.forEach(variation => {";

            if(!empty($_GET['copy'])) {echo "variation.unique_id = variation.id = ''";}

            echo"

            addVariationRow(variation);

            });

            }

            },

            error: function(xhr, status, error) {

            console.error(xhr.responseText);

            }

            });";

        }

        

        

    ?> 

    // document.getElementById('flexSwitchCheckDefault_sanphamso').addEventListener('change', function() {

    // const toggleDiv = document.getElementById('sanphamso-v-wizard-tab');

    // if (this.checked) {

    // toggleDiv.classList.remove('d-none');

    // } else {

    // toggleDiv.classList.add('d-none');

    // }

    // });

    

    $('#add-variation').click(function() {

        addVariationRow();

    });

    

    function addVariationRow(variation = {}) {

        const variationId = variation.id || '';

        const color = variation.color || '';

        const size = variation.size || '';

        const price = variation.price || '';

        const price_si = variation.price_si || 0; // danng 

        const price_aff = variation.price_aff || 0;

        const quantity = variation.quantity || 0;

        const wmproductId = variation.wmproductId || '';

        const gioithieu = variation.gioithieu || '';

        const images = variation.images || [];

        const uniqueId = variation.unique_id || Date.now();

        $('#variations').append(`

        <div class="row g-3 variation m-1 p-1 border" style="background: #f5f5f5;margin-bottom: 25px !important;" data-variation-id="${variationId}">

        <div class="col-md-2 p-0">

    <label class="col-sm-12 control-label m-0">Thời gian</label> 

    <input type="text" class="form-control color" placeholder="Thời gian" value="${color}" required>

</div>

<div class="col-md-2 p-0">

    <label class="col-sm-12 control-label m-0">Dung lượng</label> 

    <input type="text" class="form-control size" placeholder="Dung lượng" value="${size}" required>

</div>

<div class="col-md-2 p-0">

    <label class="col-sm-12 control-label m-0">Giá bán</label> 

    <input type="number" step="0.01" class="form-control price" placeholder="Giá" value="${price}" required>

</div>

<!-- danng add !-->
<div class="col-md-2 p-0">

    <label class="col-sm-12 control-label m-0">Giá sỉ</label> 

    <input type="number" step="0.01" class="form-control price_si" placeholder="Giá" value="${price_si}" required>

</div>

<!-- end danng !-->

<div class="col-md-1 p-0 d-none">

    <label class="col-sm-12 control-label m-0">Giá Aff</label> 

    <input type="number" step="0.01" class="form-control price_aff" placeholder="Affiliate" value="${price_aff}" required>

</div>

<div class="col-md-2 p-0">

    <label class="col-sm-12 control-label m-0">Mã WMID</label> 

    <input type="text" class="form-control wmproductId" name="wmproductId" value="${wmproductId}" placeholder="Mã WM Product ID " required>

</div>

<div class="col-md-2 p-0">

    <label class="col-sm-12 control-label m-0">Số Lượng</label> 

    <input type="number" class="form-control quantity" value="${quantity}" placeholder="Số lượng" required>

</div>

<div class="col-md-2 p-0">

    <label class="col-sm-12 control-label m-0">Up hình</label> 

    <input type="file" class="form-control images" data-unique-id="${uniqueId}" multiple>

</div>



<div class="col-md-4 p-0">

    <label class="col-sm-12 control-label m-0">Giới thiệu</label> 

    <input type="text" class="form-control gioithieu" name="gioithieu" value="${gioithieu}" placeholder="Giới thiệu ngắn" required>

</div>

<div class="col-md-1 p-0">

    <label class="col-sm-12 control-label m-0">Xoá</label> 

    <button type="button" data-unique-id="${uniqueId}" class="btn btn-danger remove-variation">Xóa</button>

</div>

<div class="upload-status col-md-12" style="display: none;">

    <img src="assets/images/ajax-loader.gif" alt="Uploading..." style="width: 20px; height: 20px;">

    <span>Đang tải lên...</span>

</div>

<div class="col-md-12">

    <div class="image-preview">

        ${Object.values(images).map(image => 

        `<img src="${image.url}" class="img-thumbnail ${image.donhang_code != 0 ? 'acbd' : ''}" style="max-width: 100px; margin: 5px;">`

        ).join('')}

    </div>

</div>

</div>

`);

}

$('body').on('click', '.remove-variation', function(){

if (confirm('Bạn chắc chắn xoá không khôi phục được?') == true) {



        $.ajax({

            type: 'POST',

            url: 'ajax/',

            data: {

                'a': 'del_bienthe',

                'id': $(this).data('unique-id')

            },

            success: function(data) {

           }

        });

















var co = $(this).closest('.form-group').data('no');

$(this).parent().parent().remove();

}

});



<?php if(!empty($_GET['edit'])){

    

    

    

    

    

    

    

    

    

    

?>

<?php }?>

</script>

<style>                    

    .acbd{opacity: 10%;

    border: 1px solid red;

    background: red;}

    </style>                                                                                            