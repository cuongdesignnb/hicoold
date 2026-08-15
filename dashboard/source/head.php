<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Dashboard Technology">
        <meta name="keywords" content="Dashboard Technology">
        <meta name="author" content="pixelstrap">
        <link rel="icon" href="assets/images/favicon.png" type="image/x-icon">
        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
        <title>Dashboard Technology - PVS</title>
        <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">
        <!-- ico-font-->
        <link rel="stylesheet" type="text/css" href="assets/css/vendors/icofont.css">
        <!-- Themify icon-->
        <link rel="stylesheet" type="text/css" href="assets/css/vendors/themify.css">
        <!-- Flag icon-->
        <link rel="stylesheet" type="text/css" href="assets/css/vendors/flag-icon.css">
        <!-- Feather icon-->
        <link rel="stylesheet" type="text/css" href="assets/css/vendors/feather-icon.css">
        <!-- Plugins css start-->
        <link rel="stylesheet" type="text/css" href="assets/css/vendors/slick.css">
        <link rel="stylesheet" type="text/css" href="assets/css/vendors/slick-theme.css">
        <link rel="stylesheet" type="text/css" href="assets/css/vendors/scrollbar.css">
        <link rel="stylesheet" type="text/css" href="assets/css/vendors/animate.css">
        <link rel="stylesheet" type="text/css" href="assets/css/vendors/select2.css">
        <link rel="stylesheet" type="text/css" href="assets/js/datetimepicker/jquery.datetimepicker.min.css">
        
        <link rel="stylesheet" type="text/css" href="assets/css/vendors/datatables.css">
        <!-- Plugins css Ends-->
        <!-- Bootstrap css-->
        <link rel="stylesheet" type="text/css" href="assets/css/vendors/bootstrap.css">
        <!-- App css-->
        <link rel="stylesheet" type="text/css" href="assets/css/style.css">
        <link id="color" rel="stylesheet" href="assets/css/color-1.css" media="screen">
        <!-- Responsive css-->
        <link rel="stylesheet" type="text/css" href="assets/css/responsive.css">
        
        <script src="assets/js/jquery.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.icon-fullscreen').click(function() {
                    if (!document.fullscreenElement) {
                        document.documentElement.requestFullscreen();
                        } else {
                        document.exitFullscreen();
                    }
                    $(this).toggleClass('active');
                });
            });
        </script>
    </head>
    <body class="light"<?php if($frame == 'home')echo ' onload="startTime()"';?>>
        <!-- loader starts-->
        <div class="loader-wrapper">
            <div class="loader-index"> <span></span></div>
            <svg>
                <defs></defs>
                <filter id="goo">
                    <fegaussianblur in="SourceGraphic" stddeviation="11" result="blur"></fegaussianblur>
                <fecolormatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="goo"> </fecolormatrix>
            </filter>
            </svg>
        </div>
        <!-- loader ends-->
        <!-- tap on top starts-->
        <div class="tap-top"><i data-feather="chevrons-up"></i></div>
        <!-- tap on tap ends-->
        <!-- page-wrapper Start-->
        <div class="page-wrapper compact-wrapper" id="pageWrapper">
            <!-- Page Header Start-->
            <div class="page-header">
                <div class="header-wrapper row m-0">
                    <form class="form-inline search-full col" action="#" method="get">
                        <div class="form-group w-100">
                            <div class="Typeahead Typeahead--twitterUsers">
                                <div class="u-posRelative">
                                    <input class="demo-input Typeahead-input form-control-plaintext w-100" type="text" placeholder="Search Cuba .." name="q" title="" autofocus>
                                    <div class="spinner-border Typeahead-spinner" role="status"><span class="sr-only">Loading...</span></div>
                                    <i class="close-search" data-feather="x"></i>
                                </div>
                                <div class="Typeahead-menu"></div>
                            </div>
                        </div>
                    </form>
                    <div class="header-logo-wrapper col-auto p-0">
                        <div class="logo-wrapper"><a href="index.html"><img class="img-fluid" src="assets/images/logo/logo.png" alt=""></a></div>
                        <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i></div>
                    </div>
                    <div class="left-header col-xxl-5 col-xl-6 col-lg-5 col-md-4 col-sm-3 p-0">
                        <div class="notification-slider">
                            <div class="d-flex h-100">
                                <img src="assets/images/giftools.gif" alt="gif">
                                <h6 class="mb-0 f-w-400"><span>Hãy thường xuyên đổi mật khẩu để đảm bảo an toàn dữ liệu</span></h6>
                                
                            </div>
                            <div class="d-flex h-100">
                                <img src="assets/images/giftools.gif" alt="gif">
                                <h6 class="mb-0 f-w-400"><span class="f-light">Thường xuyên kiểm tra cập nhật hệ thống</span></h6>
                                <a target="_blank" href="https://support.socdo.com/"><i class="icon-arrow-top-right f-light"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="nav-right col-xxl-7 col-xl-6 col-md-7 col-8 pull-right right-header p-0 ms-auto">
                        <ul class="nav-menus">
                            <li><a href="javasctipt:;">
                                <div><i class="icon-fullscreen" style="font-size: 18px; color: gray;"></i>
                                </div></a>
                            </li>
                            <li><a target="_blank" href="/">
                                <div>
                                    <svg>
                                        <use href="assets/svg/icon-sprite.svg#web"></use>
                                    </svg>
                                </div></a>
                            </li>
                            <li>
                                <div class="mode">
                                    <svg>
                                        <use href="assets/svg/icon-sprite.svg#moon"></use>
                                    </svg>
                                </div>
                            </li>
                            <li class="profile-nav onhover-dropdown pe-0 py-0">
                                <div class="media profile-media">
                                    <img class="b-r-10" src="assets/images/dashboard/user-profile.jpg" alt="">
                                    <div class="media-body">
                                        <span><?php echo @$_COOKIE['sesshoten'];?></span>
                                        <p class="mb-0"><?php if($_COOKIE['user_level'] == 1){echo 'Admin';}else if($_COOKIE['user_level'] == 2){echo 'Affiliate';}else{echo 'Thành viên';}?> <i class="middle fa fa-angle-down"></i></p>
                                    </div>
                                </div>
                                <ul class="profile-dropdown onhover-show-div">
                                    <li><a href="users?edit=<?php echo @$_COOKIE['sessuid'];?>"><i data-feather="user"></i><span>Tài khoản </span></a></li>
                                   <li><a href="?act=logout"><i data-feather="log-in"> </i><span>Đăng xuất</span></a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <script class="result-template" type="text/x-handlebars-template">
                        <div class="ProfileCard u-cf">                        
                    <div class="ProfileCard-avatar"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-airplay m-0"><path d="M5 17H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1"></path><polygon points="12 15 17 21 7 21 12 15"></polygon></svg></div>
                    <div class="ProfileCard-details">
                        <div class="ProfileCard-realName">{{name}}</div>
                    </div>
        </div>
    </script>
<script class="empty-template" type="text/x-handlebars-template"><div class="EmptyMessage">Your search turned up 0 results. This most likely means the backend is down, yikes!</div></script>
</div>
</div>
<!-- Page Header Ends                              -->
<!-- Page Body Start-->
<div class="page-body-wrapper">
    <!-- Page Sidebar Start-->
    <div class="sidebar-wrapper" sidebar-layout="stroke-svg">
        <div>
            <div class="logo-wrapper">
                <a href="index.html"><img class="img-fluid for-light" src="assets/images/logo/logo.png" alt=""><img class="img-fluid for-dark" src="assets/images/logo/logo_dark.png" alt=""></a>
                <div class="back-btn"><i class="fa fa-angle-left"></i></div>
                <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i></div>
            </div>
            <div class="logo-icon-wrapper"><a href="index.html"><img class="img-fluid" src="assets/images/logo/logo-icon.png" alt=""></a></div>
            <nav class="sidebar-main">
                <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
                <div id="sidebar-menu">
                    <ul class="sidebar-links" id="simple-bar">
                        <li class="back-btn">
                            <a href="index.html"><img class="img-fluid" src="assets/images/logo/logo-icon.png" alt=""></a>
                            <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i></div>
                        </li>
                        <li class="pin-title sidebar-main-title">
                            <div>
                                <h6>Đã ghim</h6>
                            </div>
                        </li>
                        <li class="sidebar-main-title" onclick="location.href='index.html';">
                            <div>
                                <h6>Bảng điều khiển</h6>
                            </div>
                        </li>
                        <?php 
                            if($_COOKIE['user_level'] == 1){
                            ?>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <label class="badge badge-light-primary"></label>
                            <a class="sidebar-link sidebar-title" href="#">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-ecommerce"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#fill-ecommerce"></use>
                                </svg>
                                <span>Quản lý sản phẩm</span>
                            </a>
                            <ul class="sidebar-submenu">
                                <li><a href="products">Danh sách sản phẩm</a></li>
                                <li><a href="product_add">Thêm sản phẩm mới</a></li>
                                <li><a href="product_cat">Danh mục</a></li>
                                <li><a target="_blank" href="esim.php">Danh sách Esim API</a></li>
                            </ul>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="orders">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#new-order"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#new-order"></use>
                                </svg>
                                <span>Đơn hàng</span>
                            </a>
                            </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="comment">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-chat"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#fill-chat"></use>
                                </svg>
                                <span>Reviews/Bình luận</span>
                            </a>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title" href="#">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-learning"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#fill-learning"></use>
                                </svg>
                                <span>Affiliate</span>
                            </a>
                            <ul class="sidebar-submenu">
                                <li><a href="affiliate">Danh sách affiliate</a></li>
                                <li><a href="affiliate_pending">Danh sách chờ</a></li>
                                <li><a href="ruttien">Rút tiền</a></li>
                            </ul>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="banner">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-gallery"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#fill-gallery"></use>
                                </svg>
                                <span>Banners</span>
                            </a>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title" href="#">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-blog"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#fill-blog"></use>
                                </svg>
                                <span>Tin tức</span>
                            </a>
                            <ul class="sidebar-submenu">
                                <li><a href="news">Danh sách tin tức</a></li>
                                <li><a href="news_add">Thêm tin tức</a></li>
                                <li><a href="news_cat">Danh mục tin tức</a></li>
                            </ul>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="menus">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-learning"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#fill-learning"></use>
                                </svg>
                                <span>Menu</span>
                            </a>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="member">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-user"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#fill-user"></use>
                                </svg>
                                <span>Thành viên</span>
                            </a>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="users_level">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-user"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#fill-user"></use>
                                </svg>
                                <span>Hạng thành viên</span>
                            </a>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="voucher">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-landing-page"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#fill-landing-page"></use>
                                </svg>
                                <span>Voucher</span>
                            </a>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="users">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-user"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#fill-user"></use>
                                </svg>
                                <span>Nhân viên</span>
                            </a>
                        </li>
                        <?php if(2==3){?>
                        <?php }?>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="setting">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#setting"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#setting"></use>
                                </svg>
                                <span>Cấu hình</span>
                            </a>
                        </li>
                    
                        <?php }if($_COOKIE['user_level'] == 3){
                            ?>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="orders">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#new-order"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#new-order"></use>
                                </svg>
                                <span>Đơn hàng</span>
                            </a>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="contact">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-contact"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="assets/svg/icon-sprite.svg#fill-contact"></use>
                                </svg>
                                <span>Liên hệ</span>
                            </a>
                        </li>
                        <?php }?>
                    </ul>
                </div>
                <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
            </nav>
        </div>
    </div>
    <div class="page-body">                