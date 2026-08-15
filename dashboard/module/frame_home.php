<div class="container-fluid">        
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Bảng tin</h4>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">                                       
                        <svg class="stroke-icon">
                            <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                        <li class="breadcrumb-item">Trình quản lý</li>
                        <li class="breadcrumb-item active">Bảng tin</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row widget-grid">
        <div class="col-xxl-4 col-sm-6 box-col-6"> 
            <div class="card profile-box">
                <div class="card-body">
                    <div class="media media-wrapper justify-content-between">
                        <div class="media-body"> 
                            <div class="greeting-user">
                                <h4 class="f-w-600">Chào mức bạn quay lại</h4>
                                <p>Chúc bạn một ngày làm việc tốt lành và thất nhiều thành công!</p>
                                <div class="whatsnew-btn"><a class="btn btn-outline-white">Có gì mới !</a></div>
                            </div>
                        </div>
                        <div>  
                            <div class="clockbox">
                                <svg id="clock" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600">
                                    <g id="face">
                                        <circle class="circle" cx="300" cy="300" r="253.9"></circle>
                                        <path class="hour-marks" d="M300.5 94V61M506 300.5h32M300.5 506v33M94 300.5H60M411.3 107.8l7.9-13.8M493 190.2l13-7.4M492.1 411.4l16.5 9.5M411 492.3l8.9 15.3M189 492.3l-9.2 15.9M107.7 411L93 419.5M107.5 189.3l-17.1-9.9M188.1 108.2l-9-15.6"></path>
                                        <circle class="mid-circle" cx="300" cy="300" r="16.2"></circle>
                                    </g>
                                    <g id="hour">
                                        <path class="hour-hand" d="M300.5 298V142"></path>
                                        <circle class="sizing-box" cx="300" cy="300" r="253.9"></circle>
                                    </g>
                                    <g id="minute">
                                        <path class="minute-hand" d="M300.5 298V67">   </path>
                                        <circle class="sizing-box" cx="300" cy="300" r="253.9"></circle>
                                    </g>
                                    <g id="second">
                                        <path class="second-hand" d="M300.5 350V55"></path>
                                        <circle class="sizing-box" cx="300" cy="300" r="253.9">   </circle>
                                    </g>
                                </svg>
                            </div>
                            <div style="line-height:16px" class="badge f-10 p-0" id="txt"></div>
                        </div>
                    </div>
                    <div class="cartoon"><img class="img-fluid" src="assets/images/dashboard/cartoon.svg" alt="vector women with leptop"></div>
                </div>
            </div>
        </div>
        <div class="col-xxl-auto col-xl-3 col-sm-6 box-col-6"> 
            <div class="row"> 
                <div class="col-xl-12"> 
                    <div class="card widget-1"> 
                        <div class="card-body"> 
                            <div class="widget-content">
                                <div class="widget-round secondary">
                                    <div class="bg-round">
                                        <svg class="svg-fill">
                                            <use href="assets/svg/icon-sprite.svg#cart"> </use>
                                        </svg>
                                        <svg class="half-circle svg-fill">
                                            <use href="assets/svg/icon-sprite.svg#halfcircle"></use>
                                        </svg>
                                    </div>
                                </div>
                                <div> 
                                    <h4><?php echo $db->getValue ("donhang", "count(*)");?></h4><span class="f-light">Đơn hàng</span>
                                </div>
                            </div>
                            <div class="font-secondary f-w-500"><i class="icon-arrow-up icon-rotate me-1"></i><span>+50%</span></div>
                        </div>
                    </div>
                    <div class="col-xl-12"> 
                        <div class="card widget-1">
                            <div class="card-body"> 
                                <div class="widget-content">
                                    <div class="widget-round primary">
                                        <div class="bg-round">
                                            <svg class="svg-fill">
                                                <use href="assets/svg/icon-sprite.svg#stroke-user"> </use>
                                            </svg>
                                            <svg class="half-circle svg-fill">
                                                <use href="assets/svg/icon-sprite.svg#halfcircle"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div> 
                                        <h4><?php echo $db->where ('user_id > 1')->getValue ("user", "count(*)");?></h4><span class="f-light">Nhân viên</span>
                                    </div>
                                </div>
                                <div class="font-primary f-w-500"><i class="icon-arrow-up icon-rotate me-1"></i><span>+70%</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-auto col-xl-3 col-sm-6 box-col-6"> 
            <div class="row"> 
                <div class="col-xl-12"> 
                    <div class="card widget-1">
                        <div class="card-body"> 
                            <div class="widget-content">
                                <div class="widget-round warning">
                                    <div class="bg-round">
                                        <svg class="svg-fill">
                                            <use href="assets/svg/icon-sprite.svg#return-box"> </use>
                                        </svg>
                                        <svg class="half-circle svg-fill">
                                            <use href="assets/svg/icon-sprite.svg#halfcircle"></use>
                                        </svg>
                                    </div>
                                </div>
                                <div> 
                                    <h4><?php echo $db->getValue ("products", "count(*)");?></h4><span class="f-light">Sản phẩm</span>
                                </div>
                            </div>
                            <div class="font-warning f-w-500"><i class="icon-arrow-down icon-rotate me-1"></i><span>-20%</span></div>
                        </div>
                    </div>
                    <div class="col-xl-12"> 
                        <div class="card widget-1">
                            <div class="card-body"> 
                                <div class="widget-content">
                                    <div class="widget-round success">
                                        <div class="bg-round">
                                            <svg class="svg-fill">
                                                <use href="assets/svg/icon-sprite.svg#fill-email"> </use>
                                            </svg>
                                            <svg class="half-circle svg-fill">
                                                <use href="assets/svg/icon-sprite.svg#halfcircle"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div> 
                                        <h4><?php echo $db->getValue ("contact", "count(*)");?></h4><span class="f-light">Liên hệ</span>
                                    </div>
                                </div>
                                <div class="font-success f-w-500"><i class="icon-arrow-up icon-rotate me-1"></i><span>+70%</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid flat-link">        
    <div class="row g-3 mx-0">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    
                    <div class="col-3 col-md-2 col-lg-2 mb-4">
                        <a href="products">
                            <div class="rounded-3 h-100 px-1">
                                <i class="float-end bi bi-star-fill text-info"></i>
                                <span class="d-block text-center"><svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-ecommerce"></use>
                                </svg></span>
                                <span class="d-block text-center p-2 text-info">Sản phẩm</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-3 col-md-2 col-lg-2 mb-4">
                        <a href="orders">
                            <div class="rounded-3 h-100 px-1">
                                <i class="float-end bi bi-star-fill text-info"></i>
                                <span class="d-block text-center"><svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#new-order"></use>
                                </svg></span>
                                <span class="d-block text-center p-2 text-info">Đơn hàng</span>
                            </div>
                        </a>
                    </div>
                     <div class="col-3 col-md-2 col-lg-2 mb-4">
                        <a href="contact">
                            <div class="rounded-3 h-100 px-1">
                                <i class="float-end bi bi-star-fill text-info"></i>
                                <span class="d-block text-center"><svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-contact"></use>
                                </svg></span>
                                <span class="d-block text-center p-2 text-info">Liên hệ</span>
                            </div>
                        </a>
                    </div>
                     <div class="col-3 col-md-2 col-lg-2 mb-4">
                        <a href="orders">
                            <div class="rounded-3 h-100 px-1">
                                <i class="float-end bi bi-star-fill text-info"></i>
                                <span class="d-block text-center"><svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#new-order"></use>
                                </svg></span>
                                <span class="d-block text-center p-2 text-info">Đơn hàng</span>
                            </div>
                        </a>
                    </div>
                     <div class="col-3 col-md-2 col-lg-2 mb-4">
                        <a href="news">
                            <div class="rounded-3 h-100 px-1">
                                <i class="float-end bi bi-star-fill text-info"></i>
                                <span class="d-block text-center"><svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-blog"></use>
                                </svg></span>
                                <span class="d-block text-center p-2 text-info">Tin tức</span>
                            </div>
                        </a>
                    </div>
                     <div class="col-3 col-md-2 col-lg-2 mb-4">
                        <a href="pages">
                            <div class="rounded-3 h-100 px-1">
                                <i class="float-end bi bi-star-fill text-info"></i>
                                <span class="d-block text-center"><svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-landing-page"></use>
                                </svg></span>
                                <span class="d-block text-center p-2 text-info">Chuyên trang</span>
                            </div>
                        </a>
                    </div>
                     <div class="col-3 col-md-2 col-lg-2 mb-4">
                        <a href="menus">
                            <div class="rounded-3 h-100 px-1">
                                <i class="float-end bi bi-star-fill text-info"></i>
                                <span class="d-block text-center"><svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-learning"></use>
                                </svg></span>
                                <span class="d-block text-center p-2 text-info">Menu</span>
                            </div>
                        </a>
                    </div>
                     <div class="col-3 col-md-2 col-lg-2 mb-4">
                        <a href="user">
                            <div class="rounded-3 h-100 px-1">
                                <i class="float-end bi bi-star-fill text-info"></i>
                                <span class="d-block text-center"><svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-user"></use>
                                </svg></span>
                                <span class="d-block text-center p-2 text-info">Nhân viên</span>
                            </div>
                        </a>
                    </div>
                     <div class="col-3 col-md-2 col-lg-2 mb-4">
                        <a href="setting">
                            <div class="rounded-3 h-100 px-1">
                                <i class="float-end bi bi-star-fill text-info"></i>
                                <span class="d-block text-center"><svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#setting"></use>
                                </svg></span>
                                <span class="d-block text-center p-2 text-info">Cấu hình</span>
                            </div>
                        </a>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .flat-link .rounded-3:hover{box-shadow: 5px 5px 5px #ddd;}
    .flat-link .rounded-3{
        border: 1px solid #ddd;
    padding-top: 10px;
    }
    .flat-link svg{
    stroke: #2c323f;
    width: 60px;
    height: 60px;
    font-size: 70px;}
</style>