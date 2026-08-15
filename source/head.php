<!DOCTYPE html>
<!--[if IE 9 ]> 
	<html lang="vi" class="ie9 loading-site no-js">
<![endif]-->
<!--[if IE 8 ]> 
	<html lang="vi" class="ie8 loading-site no-js">
<![endif]-->
<!--[if (gte IE 9)|!(IE)]><!-->
<html lang="vi" class="loading-site no-js">
	<!--<![endif]-->
	<head>
		<!-- Google Tag Manager -->
		<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
		new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
		j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
		'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
		})(window,document,'script','dataLayer','GTM-MRLKDPG');</script>
		<!-- End Google Tag Manager -->   
		<meta charset="UTF-8" />
		<link rel="profile" href="http://gmpg.org/xfn/11" />
		<base href="<?php echo $sitelink;?>/"/>
		<link rel="pingback" href="xmlrpc.php" />
		<script>(function(html){html.className = html.className.replace(/\bno-js\b/,'js')})(document.documentElement);</script>
		<title><?php echo $title;?></title>
		<meta name="viewport" content="width=device-width,minimum-scale=1">
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE" />
		<meta http-equiv="Content-Language" content="vi" />
		<link rel="alternate" href="<?php echo $cauhinh['cauhinh_siteurl'];?>" hreflang="vi-vn" />
		<meta name="description" content="<?php echo trim(preg_replace('/\s\s+/', ' ',catduoi(strip_tags($desc),255,1)));?>">
		<meta name="keywords" content="<?php echo $key;?>">
		<meta name="robots" content="index, follow" />
		<meta name="googlebot" content="index, follow">
		<meta name="revisit-after" content="1 days" />
		<meta name="generator" content="<?php echo $title;?>" />
		<meta name="rating" content="General">
		<meta name="application-name" content="<?php echo $title;?>" />
		<meta name="theme-color" content="#ed3235" />
		<meta name="msapplication-TileColor" content="#ed3235" />
		<meta name="apple-mobile-web-app-capable" content="yes" />
		<meta name="apple-mobile-web-app-title" content="<?php echo $cauhinh['cauhinh_siteurl'];?>" />
		<link rel="apple-touch-icon-precomposed" href="<?php echo $cauhinh['cauhinh_siteurl'];?>/<?php echo $thumb;?>" sizes="700x700">
		<meta property="og:url" content="">
		<meta property="og:title" content="<?php echo $title;?>">
		<meta property="og:description" content="<?php echo trim(preg_replace('/\s\s+/', ' ',catduoi(strip_tags($desc),255,1)));?>">
		<meta property="og:image" content="<?php echo $cauhinh['cauhinh_siteurl'];?>/<?php echo $thumb;?>">
		<meta property="og:site_name" content="<?php echo $cauhinh['cauhinh_siteurl'];?>">
		<meta property="og:image:alt" content="<?php echo $title;?>">
		<meta property="og:type" content="website" />
		<meta property="og:locale" content="vi_VN" />
		<meta name="twitter:card" content="summary" />
		<meta name="twitter:site" content="@<?php echo $cauhinh['cauhinh_siteurl'];?>" />
		<meta name="twitter:title" content="<?php echo $title;?>" />
		<meta name="twitter:description" content="<?php echo trim(preg_replace('/\s\s+/', ' ',catduoi(strip_tags($desc),255,1)));?>" />
		<meta name="twitter:image" content="<?php echo $cauhinh['cauhinh_siteurl'];?>/<?php echo $thumb;?>" />
		<meta name="twitter:url" content="" />
		
		
		
		
		
		
		<link rel="stylesheet" type="text/css" id="rtl-link" href="assets/css/vendors/bootstrap.css">
		
		
		<!-- swiper css -->
		<link rel="stylesheet" type="text/css" href="assets/css/vendors/swiper-bundle.min.css">
		
		<!-- remixicon css -->
		<link rel="stylesheet" type="text/css" href="assets/css/vendors/remixicon.css">
		
		<!-- Theme css -->
		<link rel="stylesheet" id="change-link" type="text/css" href="assets/css/style.css?_<?php echo time();?>">
		
		
		
		
		<style>
			.skeleton-loader .home-wrapper,.home-wrapper {
			background: #ea5626;
			}
			.search-section .btn,.auth-form .form-input .form-control.search{
			background: white;
			color: #ea5626;
			}
		</style>
		
		
		
		
		
		
		
		
		
		<style id="mobile-contact-bar-css" type="text/css" media="screen">#mobile-contact-bar{box-sizing:border-box;display:block;font-size:100%;font-size:1rem;opacity:1;position:relative;width:100%;z-index:9998;}#mobile-contact-bar:before,#mobile-contact-bar:after{content:"";display:table;}#mobile-contact-bar:after{clear:both;}#mobile-contact-bar-outer{background-color:#ea5626;box-sizing:border-box;height:50px;overflow:hidden;width:100%;}#mobile-contact-bar ul{box-sizing:border-box;line-height:0;list-style-type:none;margin:0;padding:0;position:relative;text-align:center;width:100%;}#mobile-contact-bar ul li{box-sizing:border-box;display:inline-block;height:50px;margin:0;padding:0;text-align:center;height:50px;width:13.285714285714%;}#mobile-contact-bar ul li{border-top:1px solid #ffffff;border-bottom:1px solid #ffffff;border-left:1px solid #ffffff;}#mobile-contact-bar ul li:last-child{border-right:1px solid #ffffff;}#mobile-contact-bar ul li a{color:#ffffff;cursor:pointer;display: block;height:100%;position:relative;z-index:9998;}#mobile-contact-bar ul li a:active,#mobile-contact-bar ul li a:focus{outline:none;}.fa-stack{height:2em;line-height:2em;width:2em;position:relative;top:50%;-webkit-transform:translateY(-50%);-ms-transform:translateY(-50%);transform:translateY(-50%);}.mobile-contact-bar-badge{background-color:#c86414;border-radius:100%;color:#ffffff;display:block;font-size:0.5em;height:1.5em;width:1.5em;line-height:1.5;position:absolute;top:0;right:0;text-indent:0;}#mobile-contact-bar{position:fixed;left:0;bottom:0;}</style>
		<style type="text/css">
			img.wp-smiley,
			img.emoji {
			display: inline !important;
			border: none !important;
			box-shadow: none !important;
			height: 1em !important;
			width: 1em !important;
			margin: 0 0.07em !important;
			vertical-align: -0.1em !important;
			background: none !important;
			padding: 0 !important;
			}
			.main_content main{padding-top: calc(72px + 20 * (100vw - 320px) / 1600);}
			.menu-blog-menu-container li.current-post-parent a,.main_content header{background: #ea5626;}
			.menu-blog-menu-container li.current-post-parent a,.top-news .cat-label.tag-label,.post-sidebar aside>.widget-title span{background: #ea5626!important;}
			
			.dropdown-submenu:hover .dropdown-menu {
			display: block;
			}
			/* Định vị dropdown cấp 3 */
			.dropdown-submenu .dropdown-menu {
			top: 0;
			left: 100%;
			margin-top: -1px;
			}
			
			/* Đảm bảo dropdown không bị ẩn */
			.navbar-nav .dropdown-menu {
			position: static;
			}
			
			@media (min-width: 850px) {
			.navbar-nav .dropdown-menu {
			position: absolute;
			}
			
			.dropdown-submenu .dropdown-menu {
			position: absolute;
			}
			}
			.col-lg-3 .nav{align-items: baseline!important;}
			.navbar .dropdown-menu li {
			width: 100%;
			}
			.main_content .navbar .navbar-nav .nav-item .nav-link:hover {
			color: white;
			font-weight: bold;
			}
			.searchform-wrapper .form-flat input:not([type=submit]), .form-flat textarea, .form-flat select {
			background-color: white;
			}
			.z-top {
			z-index: 99999;
			position: absolute;
			background: white;
			width: 382px;
			}
		</style>
		<style id="woo-sctr-frontend-countdown-style" type="text/css">.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout{font-size:16px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout.woo-sctr-countdown-timer-layout-same-line{width:auto;}@media screen and (max-width:600px){.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout{font-size:12.8px;}}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-layout-1{background:#ffffff;color:#e52e2e;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-layout-1 .woo-sctr-countdown-timer-text-wrap{color:#e52e2e;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-layout-1{border: 1px solid #ffffff;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-layout-1.woo-sctr-countdown-timer-layout-same-line{background:#ffffff;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-layout-1.woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-text-wrap{color:#212121;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-layout-1.woo-sctr-countdown-timer-layout-same-line{}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-layout-1{padding:0px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-layout-1.woo-sctr-countdown-timer-layout-same-line{padding:0px;}@media screen and (max-width:600px){.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-layout-1{padding:0px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-layout-1.woo-sctr-countdown-timer-layout-same-line{padding:0px;}}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer{grid-gap:10px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer{grid-gap: 7.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer{grid-gap: 5.5px;}@media screen and (max-width:600px){.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer{grid-gap: 8px;}}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer .woo-sctr-value-bar{transition: transform 1s ease;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-2 .woo-sctr-countdown-unit{grid-template-rows: 65% 35%;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-2 .woo-sctr-countdown-unit{border-radius:3px;height:70px;width:70px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-2 .woo-sctr-countdown-value{color:#212121;background:#ea9898;font-size:30px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-2 .woo-sctr-countdown-text{color:#0c0c0c;background:#eeeeee;font-size:14px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-2 .woo-sctr-countdown-unit{border-radius:2.25px;height:52.5px;width:52.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-2 .woo-sctr-countdown-value{font-size:22.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-2 .woo-sctr-countdown-text{font-size:10.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-2 .woo-sctr-countdown-unit{border-radius:1.65px;height:38.5px;width:38.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-2 .woo-sctr-countdown-value{font-size:16.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-2 .woo-sctr-countdown-text{font-size:7.7px;}@media screen and (max-width:600px){.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-2 .woo-sctr-countdown-unit{border-radius:2.4px;height:56px;width:56px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-2 .woo-sctr-countdown-value{font-size:24px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-2 .woo-sctr-countdown-text{font-size:11.2px;}}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-3 .woo-sctr-countdown-value{color:#212121;font-size:30px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-3 .woo-sctr-countdown-text{color:#666666;font-size:14px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-3 .woo-sctr-countdown-value{font-size:22.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-3 .woo-sctr-countdown-text{font-size:10.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-3 .woo-sctr-countdown-value{font-size:16.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-3 .woo-sctr-countdown-text{font-size:7.7px;}@media screen and (max-width:600px){.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-3 .woo-sctr-countdown-value{font-size:24px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-3 .woo-sctr-countdown-text{font-size:11.2px;}}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container{background:#ececec;color:#212121;font-size:30px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container.woo-sctr-over50 .woo-sctr-first50-bar{background-color:#cccccc;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container .woo-sctr-value-bar{border-color:#cccccc;border-width:3px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container:after{background:#ffffff;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-text{color:#212121;font-size:14px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container {width:70px;height:70px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container:not(.woo-sctr-over50) .woo-sctr-left-half-clipper,.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-over50 .woo-sctr-first50-bar {clip: rect(0,70px,70px,35px);}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-value-bar {clip: rect(0,35px,70px,0);}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container:after {width:64px;height:64px;top:3px;left:3px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container{font-size:22.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container .woo-sctr-value-bar{border-width:2.25px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-text{font-size:10.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container {width:52.5px;height:52.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container:not(.woo-sctr-over50) .woo-sctr-left-half-clipper ,.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-4 .woo-sctr-over50 .woo-sctr-first50-bar {clip: rect(0,52.5px,52.5px,26.25px) ;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-value-bar {clip: rect(0,26.25px,52.5px,0);}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container:after {width:48px;height:48px;top:2.25px;left:2.25px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container{font-size:16.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container .woo-sctr-value-bar{border-width:1.65px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-4 .woo-sctr-countdown-text{font-size:7.7px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container {width:38.5px;height:38.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer   .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container:not(.woo-sctr-over50) .woo-sctr-left-half-clipper ,.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-layout-same-line  .woo-sctr-countdown-timer-4 .woo-sctr-over50 .woo-sctr-first50-bar {clip: rect(0,38.5px,38.5px,19.25px);}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-4 .woo-sctr-value-bar {clip: rect(0,19.25px,38.5px,0);}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container:after {width:35.2px;height:35.2px;top:1.65px;left:1.65px;}@media screen and (max-width:600px){.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container {font-size:24px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container .woo-sctr-value-bar{border-width:2.4px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-text{font-size:11.2px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container {width:56px;height:56px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container:not(.woo-sctr-over50) .woo-sctr-left-half-clipper ,.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-4 .woo-sctr-over50 .woo-sctr-first50-bar {clip: rect(0,56px,56px,28px)}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-4 .woo-sctr-value-bar {clip: rect(0,28px,56px,0);}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-4 .woo-sctr-countdown-value-circle-container:after {width:51.2px;height:51.2px;top:2.4px;left:2.4px;}}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-circle-container {width:90px;height:90px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5  .woo-sctr-countdown-circle{border-width:4px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-circle .woo-sctr-countdown-value{color:#212121;font-size:30px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-text{color:#212121;font-size:14px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-circle-container:not(.woo-sctr-over50) .woo-sctr-left-half-clipper{clip: rect(0,90px,90px,45px)}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5  .woo-sctr-value-bar {clip: rect(0,45px,90px,0);border-width:4px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-over50 .woo-sctr-first50-bar{clip: rect(0,90px,90px,45px);border-width:4px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-date .woo-sctr-countdown-circle{border-color:#ececec;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-date .woo-sctr-value-bar,.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-date.woo-sctr-over50 .woo-sctr-first50-bar{border-color:#cccccc;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-hour .woo-sctr-countdown-circle{border-color:#ececec;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-hour .woo-sctr-value-bar,.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-hour.woo-sctr-over50 .woo-sctr-first50-bar{border-color:#cccccc;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-minute .woo-sctr-countdown-circle{border-color:#ececec;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-minute .woo-sctr-value-bar,.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-minute.woo-sctr-over50 .woo-sctr-first50-bar{border-color:#cccccc;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-second .woo-sctr-countdown-circle{border-color:#ececec;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-second .woo-sctr-value-bar,.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-second.woo-sctr-over50 .woo-sctr-first50-bar{border-color:#cccccc;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-circle-container {width:67.5px;height:67.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5  .woo-sctr-countdown-circle{border-width:3px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-value{font-size:22.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-text{font-size:10.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-circle-container:not(.woo-sctr-over50) .woo-sctr-left-half-clipper{clip: rect(0,67.5px,67.5px,33.75px)}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5  .woo-sctr-value-bar {clip: rect(0,33.75px,67.5px,0);border-width:3px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-over50 .woo-sctr-first50-bar {clip: rect(0,67.5px,67.5px,33.75px);border-width:3px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-5 .woo-sctr-countdown-circle-container{width:49.5px;height:49.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-5  .woo-sctr-countdown-circle{border-width:2.2px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-5 .woo-sctr-countdown-value{font-size:16.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-5 .woo-sctr-countdown-text{font-size:7.7px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-5 .woo-sctr-countdown-circle-container:not(.woo-sctr-over50) .woo-sctr-left-half-clipper{clip: rect(0,49.5px,49.5px,24.75px)}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-5  .woo-sctr-value-bar {clip: rect(0,24.75px,49.5px,0);border-width:2.2px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-5 .woo-sctr-over50 .woo-sctr-first50-bar {clip: rect(0,49.5px,49.5px,24.75px);border-width:2.2px;}@media screen and (max-width:600px){.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-circle-container {width:72px;height:72px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5  .woo-sctr-countdown-circle{border-width:3.2px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-circle .woo-sctr-countdown-value{font-size:24px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-circle .woo-sctr-countdown-text{font-size:11.2px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-countdown-circle-container:not(.woo-sctr-over50) .woo-sctr-left-half-clipper{clip: rect(0,72px,72px,36px)}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5  .woo-sctr-value-bar {clip: rect(0,36px,72px,0);border-width:3.2px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-5 .woo-sctr-over50 .woo-sctr-first50-bar {clip: rect(0,72px,72px,36px);border-width:3.2px;}}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6 .woo-sctr-countdown-unit-two-vertical-wrap{grid-gap:4px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6 .woo-sctr-countdown-two-vertical-wrap{width:48px;height:40px;border-radius:10px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-6 .woo-sctr-countdown-two-vertical-wrap{box-shadow: 0 3px 4px 0 rgba(0,0,0, 0.15), inset 2px 4px 0 0 rgba(255,255, 255, 0.08);}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6 .woo-sctr-countdown-two-vertical-wrap  span{font-size:30px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6  .woo-sctr-countdown-two-vertical-top{color:#cccccc;background:#1f1e1e;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6   .woo-sctr-countdown-two-vertical-bottom{color:#ffffff;background:#383636;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-6  .woo-sctr-countdown-two-vertical-top.woo-sctr-countdown-two-vertical-top-cut-default{border-bottom: 1px solid #000000;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6  .woo-sctr-countdown-text{font-size:14px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6 .woo-sctr-countdown-unit-two-vertical-wrap{grid-gap:3px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6 .woo-sctr-countdown-two-vertical-wrap{width:36px;height:30px;border-radius:7.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6 .woo-sctr-countdown-two-vertical-wrap  span{font-size:22.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6  .woo-sctr-countdown-text{font-size:10.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line  .woo-sctr-countdown-timer-6 .woo-sctr-countdown-unit-two-vertical-wrap{grid-gap:2.2px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-6 .woo-sctr-countdown-two-vertical-wrap{width:26.4px;height:22px;border-radius:5.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-6 .woo-sctr-countdown-two-vertical-wrap  span{font-size:16.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-6  .woo-sctr-countdown-text{font-size:7.7px;}@media screen and (max-width:600px){.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6 .woo-sctr-countdown-unit-two-vertical-wrap{grid-gap:3.2px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6 .woo-sctr-countdown-two-vertical-wrap{width:38.4px;height:32px;border-radius:8px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6 .woo-sctr-countdown-two-vertical-wrap  span{font-size:24px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer  .woo-sctr-countdown-timer-6  .woo-sctr-countdown-text{font-size:11.2px;}}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-unit-two-vertical-wrap{grid-gap:5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-two-vertical-wrap{width:50px;height:75px;border-radius:8px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-two-vertical-wrap{box-shadow: 0 3px 4px 0 rgba(0,0,0, 0.15), inset 2px 4px 0 0 rgba(255,255, 255, 0.08) ;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-two-vertical-wrap span{font-size:50px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7  .woo-sctr-countdown-two-vertical-top{color:#cccccc;background:#1f1e1e;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7  .woo-sctr-countdown-two-vertical-bottom{color:#ffffff;background:#383636;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-two-vertical-top.woo-sctr-countdown-two-vertical-top-cut-default{border-bottom: 1px solid #000000;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7  .woo-sctr-countdown-text{font-size:16px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-unit-two-vertical-wrap{grid-gap:3.75px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-two-vertical-wrap{width:37.5px;height:56.25px;border-radius:6px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-two-vertical-wrap span{font-size:37.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7  .woo-sctr-countdown-text{font-size:12px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-value-wrap-wrap{grid-gap: 2.75px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-7 .woo-sctr-countdown-value-wrap-wrap{grid-gap: 2.75px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-7 .woo-sctr-countdown-unit-two-vertical-wrap{grid-gap:2.75px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-7 .woo-sctr-countdown-two-vertical-wrap{width:27.5px;height:41.25px;border-radius:4.4px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-7 .woo-sctr-countdown-two-vertical-wrap span{font-size:27.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-7  .woo-sctr-countdown-text{font-size:8.8px;}@media screen and (max-width:600px){.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-value-wrap-wrap{grid-gap: 4px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-unit-two-vertical-wrap{grid-gap:4px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-two-vertical-wrap{width:40px;height:60px;border-radius:6.4px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7 .woo-sctr-countdown-two-vertical-wrap span{font-size:40px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-7  .woo-sctr-countdown-text{font-size:12.8px;}}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-1 .woo-sctr-countdown-value{color:#212121;background:transparent;border-radius:3px;width:50px;height:50px;font-size:30px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-1 .woo-sctr-countdown-value{border: 1px solid #666666;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-1 .woo-sctr-countdown-text{background:transparent;font-size:14px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-1 .woo-sctr-countdown-value{width:37.5px;height:37.5px;font-size:22.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-loop.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-1 .woo-sctr-countdown-text{font-size:10.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-1 .woo-sctr-countdown-value{width:27.5px;height:27.5px;font-size:16.5px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-layout-same-line .woo-sctr-countdown-timer-1 .woo-sctr-countdown-text{font-size:7.7px;}@media screen and (max-width:600px){.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-1 .woo-sctr-countdown-value{width:40px;height:40px;font-size:24px;}.woo-sctr-shortcode-countdown-timer-wrap.woo-sctr-shortcode-countdown-timer-wrap-shortcode-salescountdowntimer .woo-sctr-countdown-timer-1 .woo-sctr-countdown-text{font-size:11.2px;}}.woo-sctr-progress-bar-wrap-container.woo-sctr-progress-bar-wrap-container-shortcode-salescountdowntimer .woo-sctr-progress-bar-wrap{width: 100%;}.woo-sctr-progress-bar-wrap-container.woo-sctr-progress-bar-wrap-container-shortcode-salescountdowntimer .woo-sctr-progress-bar-message{color:#0c0c0c;font-size:13px;}.woo-sctr-progress-bar-wrap-container.woo-sctr-progress-bar-wrap-container-shortcode-salescountdowntimer .woo-sctr-progress-bar-wrap{height:12px;border-radius:20px;background:#eb1d1d;}.woo-sctr-progress-bar-wrap-container.woo-sctr-progress-bar-wrap-container-shortcode-salescountdowntimer .woo-sctr-progress-bar-fill{background:#ffb600;}.woo-sctr-single-product-shortcode-salescountdowntimer{}</style>
		<style id='wp-block-library-inline-css' type='text/css'>
			:root{--wp-admin-theme-color:#007cba;--wp-admin-theme-color--rgb:0,124,186;--wp-admin-theme-color-darker-10:#006ba1;--wp-admin-theme-color-darker-10--rgb:0,107,161;--wp-admin-theme-color-darker-20:#005a87;--wp-admin-theme-color-darker-20--rgb:0,90,135;--wp-admin-border-width-focus:2px}@media (-webkit-min-device-pixel-ratio:2),(min-resolution:192dpi){:root{--wp-admin-border-width-focus:1.5px}}:root{--wp--preset--font-size--normal:16px;--wp--preset--font-size--huge:42px}:root .has-very-light-gray-background-color{background-color:#eee}:root .has-very-dark-gray-background-color{background-color:#313131}:root .has-very-light-gray-color{color:#eee}:root .has-very-dark-gray-color{color:#313131}:root .has-vivid-green-cyan-to-vivid-cyan-blue-gradient-background{background:linear-gradient(135deg,#00d084,#0693e3)}:root .has-purple-crush-gradient-background{background:linear-gradient(135deg,#34e2e4,#4721fb 50%,#ab1dfe)}:root .has-hazy-dawn-gradient-background{background:linear-gradient(135deg,#faaca8,#dad0ec)}:root .has-subdued-olive-gradient-background{background:linear-gradient(135deg,#fafae1,#67a671)}:root .has-atomic-cream-gradient-background{background:linear-gradient(135deg,#fdd79a,#004a59)}:root .has-nightshade-gradient-background{background:linear-gradient(135deg,#330968,#31cdcf)}:root .has-midnight-gradient-background{background:linear-gradient(135deg,#020381,#2874fc)}.has-regular-font-size{font-size:1em}.has-larger-font-size{font-size:2.625em}.has-normal-font-size{font-size:var(--wp--preset--font-size--normal)}.has-huge-font-size{font-size:var(--wp--preset--font-size--huge)}.has-text-align-center{text-align:center}.has-text-align-left{text-align:left}.has-text-align-right{text-align:right}#end-resizable-editor-section{display:none}.aligncenter{clear:both}.items-justified-left{justify-content:flex-start}.items-justified-center{justify-content:center}.items-justified-right{justify-content:flex-end}.items-justified-space-between{justify-content:space-between}.screen-reader-text{border:0;clip:rect(1px,1px,1px,1px);-webkit-clip-path:inset(50%);clip-path:inset(50%);height:1px;margin:-1px;overflow:hidden;padding:0;position:absolute;width:1px;word-wrap:normal!important}.screen-reader-text:focus{background-color:#ddd;clip:auto!important;-webkit-clip-path:none;clip-path:none;color:#444;display:block;font-size:1em;height:auto;left:5px;line-height:normal;padding:15px 23px 14px;text-decoration:none;top:5px;width:auto;z-index:100000}html :where(.has-border-color),html :where([style*=border-width]){border-style:solid}html :where(img[class*=wp-image-]){height:auto;max-width:100%}
		</style>
		<link rel='stylesheet' id='contact-form-7-css'  href='themes/plugins/contact-form-7/includes/css/styles.css?ver=5.5.6.1' type='text/css' media='all' />
		<link rel='stylesheet' id='magnific-popup-css'  href='themes/plugins/devvn-woocommerce-reviews/library/magnific-popup/magnific-popup.css?ver=1.0.7' type='text/css' media='all' />
		<link rel='stylesheet' id='devvn-reviews-style-css'  href='themes/plugins/devvn-woocommerce-reviews/css/devvn-woocommerce-reviews.css?ver=1.0.7' type='text/css' media='all' />
		<link rel='stylesheet' id='photoswipe-css'  href='themes/plugins/woocommerce/assets/css/photoswipe/photoswipe.min.css?ver=6.5.1' type='text/css' media='all' />
		<link rel='stylesheet' id='photoswipe-default-skin-css'  href='themes/plugins/woocommerce/assets/css/photoswipe/default-skin/default-skin.min.css?ver=6.5.1' type='text/css' media='all' />
		<style id='woocommerce-inline-inline-css' type='text/css'>
			.woocommerce form .form-row .required { visibility: visible; }
		</style>
		<link rel='stylesheet' id='megamenu-css'  href='uploads/maxmegamenu/style.css?ver=f7fcaf3' type='text/css' media='all' />
		<link rel='stylesheet' id='dashicons-css'  href='themes/css/dashicons.min.css?ver=6.0.9' type='text/css' media='all' />
		<link rel='stylesheet' id='fa-css'  href='themes/plugins/mobile-contact-bar/assets/css/public.min.css?ver=5.15.4%20' type='text/css' media='all' />
		<link rel='stylesheet' id='woo-sctr-shortcode-countdown-style-css'  href='themes/plugins/sctv-sales-countdown-timer/assets/css/shortcode-countdown.min.css?ver=1.0.8' type='text/css' media='all' />
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"><div class="shop-page-title category-page-title page-title ">
			
			<link rel='stylesheet' id='flatsome-main-css'  href='themes/flatsome/assets/css/flatsome.css?ver=3.15.7' type='text/css' media='all' />
			<style id='flatsome-main-inline-css' type='text/css'>
				@font-face {
				font-family: "fl-icons";
				font-display: block;
				src: url(themes/flatsome/assets/css/icons/fl-icons.eot?v=3.15.5);
				src:
				url(themes/flatsome/assets/css/icons/fl-icons.eot#iefix?v=3.15.5) format("embedded-opentype"),
				url(themes/flatsome/assets/css/icons/fl-icons.woff2?v=3.15.5) format("woff2"),
				url(themes/flatsome/assets/css/icons/fl-icons.ttf?v=3.15.5) format("truetype"),
				url(themes/flatsome/assets/css/icons/fl-icons.woff?v=3.15.5) format("woff"),
				url(themes/flatsome/assets/css/icons/fl-icons.svg?v=3.15.5#fl-icons) format("svg");
				}
			</style>
			<link rel='stylesheet' id='flatsome-shop-css'  href='themes/flatsome/assets/css/flatsome-shop.css?ver=3.15.5' type='text/css' media='all' />
			<link rel='stylesheet' id='flatsome-style-css'  href='themes/flatsome-child/style.css?ver=6.0' type='text/css' media='all' />
			
			<script type='text/javascript' src='themes/js/jquery/jquery.min.js?ver=3.6.0' id='jquery-core-js'></script>
			<script type='text/javascript' src='themes/js/jquery/jquery-migrate.min.js?ver=3.3.2' id='jquery-migrate-js'></script>
			<script type='text/javascript' src='themes/flatsome-child/script.js?ver=6.0.9' id='custom-js-js'></script>
			<script type='text/javascript'>
				document.querySelectorAll('.dropdown-submenu > a').forEach(function(element) {
					element.addEventListener('click', function(e) {
						e.preventDefault();
						e.stopPropagation();
						var submenu = this.nextElementSibling;
						submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
					});
				});
				
				// Simple cart loader without jQuery conflicts
				window.addEventListener('load', function() {
					setTimeout(function() {
						updateCartCount();
					}, 1000);
				});
				
				function updateCartCount() {
					var xhr = new XMLHttpRequest();
					xhr.open('POST', 'ajax/cart.php', true);
					xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
					
					xhr.onreadystatechange = function() {
						if (xhr.readyState === 4 && xhr.status === 200) {
							try {
								var response = JSON.parse(xhr.responseText);
								if (response && response.success) {
									var indicators = document.querySelectorAll('.btn-cart-indicator');
									indicators.forEach(function(indicator) {
										indicator.textContent = response.message;
									});
									console.log('Cart count updated to:', response.message);
								}
							} catch (e) {
								console.log('JSON parse error:', e);
								console.log('Response text:', xhr.responseText);
							}
						}
					};
					
					xhr.send('action=check');
				}
				
				// Global function để update cart từ bất kỳ đâu
				window.addToCart = function(data, callback) {
					var xhr = new XMLHttpRequest();
					xhr.open('POST', 'ajax/cart.php', true);
					xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
					
					var formData = '';
					for (var key in data) {
						if (formData !== '') formData += '&';
						formData += encodeURIComponent(key) + '=' + encodeURIComponent(data[key]);
					}
					
					xhr.onreadystatechange = function() {
						if (xhr.readyState === 4 && xhr.status === 200) {
							try {
								var response = JSON.parse(xhr.responseText);
								if (response && response.success) {
									// Update cart indicators
									var indicators = document.querySelectorAll('.btn-cart-indicator');
									indicators.forEach(function(indicator) {
										indicator.textContent = response.message;
									});
									
									// Update cart list if exists
									var cartLists = document.querySelectorAll('.cart-list');
									if (cartLists.length > 0 && response.html) {
										cartLists.forEach(function(list) {
											list.innerHTML = response.html;
										});
									}
									
									// Update total if exists
									var totals = document.querySelectorAll('.tamtinhcart');
									if (totals.length > 0 && response.tamtinh) {
										totals.forEach(function(total) {
											total.innerHTML = response.tamtinh;
										});
									}
								}
								
								if (callback) callback(response);
							} catch (e) {
								console.log('JSON parse error:', e);
								if (callback) callback(null);
							}
						}
					};
					
					xhr.send(formData);
				};
			</script>
			
			
			<style>
				.main_content .home-wrapper.home2 .row{padding-top: 0;}
				.main_content .home-wrapper.home2 .row .col-lg-5.position-relative,.main_content .home-wrapper.home2 .row h2{display:none;}
				.main_content .home-wrapper.home2{
				padding: calc(0px + 0 * (100vw - 320px) / 1600) 0 calc(16px + 14 * (100vw - 320px) / 1600) !important;
				}
				.scrolled-f header{
				padding-top: calc(0px + 6 * (100vw - 320px) / 1600);
				}
				.main_content .bnvtsearch{position: fixed!important;
    z-index: 999!important;top: 40px;}
				@media (max-width: 849px){
				.tab-style2.restaurant-tab .nav-item {
				width: 30%;
				}
				.main_content .bnvtsearch{top: 69px;}
				}
			</style>
		</head>
		
		<body class="position-relative <?php echo $class_main;?>">
			<!-- skeleton loader start -->
			<?php if(1==2){?>
			<div class="skeleton-loader">
				<header>
					<div class="container">
						<nav class="navbar navbar-expand-lg p-0">
							<button class="navbar-toggler" type="button" data-bs-toggle="collapse"
							data-bs-target="#offcanvasNavbar">
								<span class="navbar-toggler-icon">
									<i class="ri-menu-line"></i>
								</span>
							</button>
							<a href='/'>
								<img class="img-fluid logo" src="assets/images/logo/logo.svg" alt="logo">
							</a>
							<div class="nav-option order-md-2">
								<div class="dropdown-button" id="xgiohangtop">
									<div class="cart-button">
										<span class="btn-cart-indicator"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
										<i class="ri-shopping-cart-line text-white cart-bag"></i>
									</div>
									<div class="onhover-box">
										<ul class="cart-list"></ul>
										<div class="price-box tamtinhcartx"></div>
										<div class="button-group">
											<a href="gio-hang/" class="btn btn-sm theme-btn w-100 d-block rounded-2">
											Chi Tiết</a>
										</div>
									</div>
								</div>
								<div class="profile-part dropdown-button order-md-2">
									<img class="img-fluid profile-pic" src="assets/images/icons/p5.png" alt="profile">
									<?php
										if (empty($_COOKIE['username'])) {
											echo '<div>
											<h6 class="fw-normal">Thành Viên</h6>
											<h5 class="fw-medium"><a class="dropdown-item" href="account/">Đăng nhập</a></h5>
											</div>';
											}else{
											echo '<div>
											<h6 class="fw-normal">Hi, '.$_COOKIE['sesshoten'].'</h6>
											<h5 class="fw-medium">Tài Khoản</h5>
											</div><div class="onhover-box onhover-sm">
											<ul class="menu-list">
											<li>
											<a class="dropdown-item" href="account/">Tài Khoản</a>
											</li>
											<li>
											<a class="dropdown-item" href="account?ac=orders">Đơn Hàng</a>
											</li>
											
											</ul>
											<div class="bottom-btn">
											<a href="account?act=logout" class="theme-color fw-medium d-flex"><i
											class="ri-login-box-line me-2"></i>Đăng Xuất</a>
											</div>
											</div>';
										}
									?>
								</div>
							</div>
							<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar">
								<div class="offcanvas-header">
									<h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
									<button class="navbar-toggler btn-close" id="offcanvas-close" type="button"  data-bs-toggle="collapse" data-bs-target="#offcanvasNavbar" aria-expanded="true" data-bs-dismiss="offcanvas"></button>
								</div>
								<div class="offcanvas-body">
									<ul class="navbar-nav justify-content-center flex-grow-1">
										<li class="nav-item">
											<a class="nav-link" href="/">Trang chủ</a>
										</li>
										
										<li class="nav-item dropdown mega-menu">
											<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Sản phẩm</a>
										</li>
										<?php 
											$menu1= $db->orderby('cat_stt','asc')->where('cat_parent',4)->get('menus');
											if($db->count > 0){
												foreach($menu1 as $menu){
													$menu2= $db->orderby('cat_stt','asc')->where('cat_parent',$menu['cat_id'])->get('menus');
													if($db->count > 0){
														echo'<li class="nav-item dropdown">
														<a class="nav-link dropdown-toggle" href="'.$menu['cat_url'].'" role="button" data-bs-toggle="dropdown" aria-expanded="false">'.$menu['cat_name'].'</a>
														<ul class="dropdown-menu">';
														foreach($menu2 as $menus){
															echo '<li><a class="dropdown-item" href="'.$menus['cat_url'].'">'.$menus['cat_name'].'</a></li>';
														}
														echo'</ul></li>';
														}else{
														echo'<li class="nav-item"><a class="nav-link" href="'.$menu['cat_url'].'">'.$menu['cat_name'].'</a></li>';
													}
												}
											}
										?>
									</ul>
								</div>
							</div>
							
						</nav>
					</div>
				</header>
				<section class="home-wrapper">
					<div class="container text-center">
						<div class="loader-gif">
							<img src="assets/images/gif/sim.gif" alt="food-gif" class="img-fluid">
						</div>
						<h2>Chọn quốc gia bạn tới...</h2>
					</div>
				</section>
				<div class="categories-section">
					<div class="container">
						<div class="position-relative category-top">
							<div class="swiper categories-no-arrow categories-style">
								<div class="swiper-wrapper">
									<div class="swiper-slide">
										<a href="#" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
									<div class="swiper-slide">
										<a href="restaurant-listing.html" class="food-categories">
											<span class="categories-img"></span>
											<h4 class="placeholder col-10"></h4>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<section class="section-b-space">
					<div class="container">
						<div class="title placeholder-glow">
							<span class="placeholder col-md-2 col-5"></span>
							<p class="placeholder col-5 w-50"></p>
						</div>
						<div class="position-relative">
							<div class="swiper banner1-slider">
								<div class="swiper-wrapper">
									<div class="swiper-slide placeholder-glow">
										<div class="banner-part">
											<a href="offer.html" class="placeholder"></a>
										</div>
									</div>
									<div class="swiper-slide">
										<div class="banner-part">
											<a href="offer.html" class="placeholder"></a>
										</div>
									</div>
									<div class="swiper-slide">
										<div class="banner-part">
											<a href="offer.html" class="placeholder"></a>
										</div>
									</div>
									<div class="swiper-slide">
										<div class="banner-part">
											<a href="offer.html" class="placeholder"></a>
										</div>
									</div>
									<div class="swiper-slide">
										<div class="banner-part">
											<a href="offer.html" class="placeholder"></a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
			</div>
			<!-- skeleton loader end -->
			<?php }?>
			<!-- Header section start -->
			<header>
				<div class="container">
					<nav class="navbar navbar-expand-lg p-0">
						<button class="navbar-toggler" type="button" data-bs-toggle="collapse"
						data-bs-target="#offcanvasNavbar">
							<span class="navbar-toggler-icon">
								<i class="ri-menu-line"></i>
							</span>
						</button>
						<a href='/' style="margin-bottom: 20px;">
							<img class="img-fluid logo" src="assets/images/logo/logo.svg" alt="logo">
						</a>
						<a href="javascript:;" class="bn-search<?php echo $class_bnsearch;?>" style="">
							<i class="icon-search"></i> Tìm kiếm
						</a>
						<div class="nav-option order-md-2">
							<div class="dropdown-button" id="giohangtop">
								<a href="gio-hang/"><div class="cart-button">
									<span class="btn-cart-indicator"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
									<i class="ri-shopping-cart-line text-white cart-bag"></i>
								</div></a>
								<div class="onhover-box d-none">
									<ul class="cart-list"></ul>
									<div class="price-box tamtinhcart"></div>
									<div class="button-group">
										<a href="gio-hang/" class="btn btn-sm theme-btn w-100 d-block rounded-2">
										Chi Tiết</a>
									</div>
								</div>
							</div>
							<div class="profile-part dropdown-button order-md-2">
								<img class="img-fluid profile-pic" src="assets/images/icons/p5.png" alt="profile">
								<?php
									if (empty($_COOKIE['username'])) {
										echo '<div>
										<h6 class="fw-normal">Thành Viên</h6>
										<h5 class="fw-medium"><a class="dropdown-item" href="account/" style="    background: transparent!important;color: white!important;padding: 0;">Đăng nhập</a></h5>
										</div>';
										}else{
										echo '<div>
										<h6 class="fw-normal">Hi, '.$_COOKIE['sesshoten'].'</h6>
										<h5 class="fw-medium">Tài Khoản</h5>
										</div><div class="onhover-box onhover-sm">
										<ul class="menu-list">
										<li>
										<a class="dropdown-item" href="account/">Tài Khoản</a>
										</li>
										<li>
										<a class="dropdown-item" href="account?ac=orders">Đơn Hàng</a>
										</li>
										
										</ul>
										<div class="bottom-btn">
										<a href="account?act=logout" class="theme-color fw-medium d-flex"><i
										class="ri-login-box-line me-2"></i>Đăng Xuất</a>
										</div>
										</div>';
									}
								?>
							</div>
						</div>
						<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar">
							<div class="offcanvas-header">
								<h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
								<button class="navbar-toggler btn-close" id="offcanvas-close" type="button"  data-bs-toggle="collapse" data-bs-target="#offcanvasNavbar" aria-expanded="true" data-bs-dismiss="offcanvas"></button>
							</div>
							<div class="offcanvas-body">
								<ul class="navbar-nav justify-content-center flex-grow-1">
									<li class="nav-item">
										<a class="nav-link" href="/">Trang chủ</a>
									</li>
									
									<li class="nav-item dropdown mega-menu">
										<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" data-bs-auto-close="false" aria-expanded="false">Sản phẩm</a>
										<div class="dropdown-menu mega-menu-container">
											<div class="row">
												<div class="col-lg-3" style="width: 40%;border-right: 1px solid #ddd;">
													<ul class="nav nav-pills flex-column">
														<?php
															$cols_mn=Array ("cat_id", "cat_name", "cat_url");
															$row_menu1 = $db->where('cat_parent',0)->orderBy("cat_stt","asc")->get("cat_product", null, $cols_mn);
															$htmlmf='';$htmlmt='';$htmlmtm='';$isv=1;
															if($db->count > 0){
																foreach ($row_menu1 as $row1){
																	if($isv==1){$classmf=' active';$classmt=' show active';}else{$classmf='';$classmt='';}
																	$htmlmt.='<li class="nav-item show_cat_pc"><a class="nav-link'.$classmf.'" data-bs-toggle="pill" href="#'.bodaunao($row1['cat_name']).'" href="'.$row1['cat_url'].'">'.$row1['cat_name'].'</a></li>';
																	$htmlmtm.='<li class="nav-item show_cat_mb"><a class="nav-link dropdown-toggle"  role="button" data-bs-toggle="dropdown" aria-expanded="false" href="'.$row1['cat_url'].'">'.$row1['cat_name'].'</a><ul class="dropdown-menu">';
																	$row_menu2 = $db->where('cat_parent',$row1['cat_id'])->orderBy("cat_stt","asc")->get("cat_product", null, $cols_mn);
																	if($db->count > 0){
																		$htmlmf.='<div class="tab-pane show_cat_pc fade'.$classmt.'" id="'.bodaunao($row1['cat_name']).'" role="tabpanel"><div class="row">';
																		foreach ($row_menu2 as $row2){
																			$htmlmtm.='<li><a  class="dropdown-item" title="'.$row2['cat_name'].'" alt="'.$row2['cat_name'].'" href="'.$row2['cat_url'].'">'.$row2['cat_name'].'</a></li>';
																			$htmlmf.='<div class="col-4"><a class="mega-menu-link" title="'.$row2['cat_name'].'" alt="'.$row2['cat_name'].'" href="'.$row2['cat_url'].'">'.$row2['cat_name'].'</a></div>';
																		}
																		$htmlmtm.='</ul></li>';
																		$htmlmf.='</div></div>';
																		}else{
																		$htmlmtm.='<li class="nav-item  show_cat_mb"><a class="nav-link'.$classmf.'" data-bs-toggle="pill" href="'.$row1['cat_url'].'">'.$row1['cat_name'].'</a></li>';
																		$htmlmt.='<li class="nav-item show_cat_pc"><a class="nav-link'.$classmf.'" data-bs-toggle="pill" href="'.$row1['cat_url'].'">'.$row1['cat_name'].'</a></li>';
																	}
																	$isv++;
																}
															}
															echo $htmlmt.$htmlmtm;
															
														?>
													</ul>
												</div>
												<style>
													.navbar-nav .row .col-lg-3 .show_cat_pc{display: block;}
													.navbar-nav .row .col-lg-3 .show_cat_mb{display: none;}
													@media (max-width: 849px) {
													.navbar-nav .row .col-lg-3{width: auto;}
													.navbar-nav .row .col-lg-3 .show_cat_pc{display: none;}
													.tab-content .show_cat_pc{display: none;}
													.navbar-nav .row .col-lg-3 .show_cat_mb{display: block;}
													}
													#main #home,.btvsearch{color: transparent!important;}
													#main #home.bnvtsearch{display:block!important;}
													.bn-search,.bn-search:active, .bn-search:hover{text-decoration: none;color: white;font-weight: bold;}
													.bn-search{margin-bottom: 12px;
    margin-left: 28px;}
												</style>
												<div class="col-lg-9">
													<div class="tab-content"><?php echo $htmlmf;?></div>
												</div>
											</div>
										</div>
									</li>
									<?php 
										$menu1= $db->orderby('cat_stt','asc')->where('cat_parent',4)->get('menus');
										if($db->count > 0){
											foreach($menu1 as $menu){
												$menu2= $db->orderby('cat_stt','asc')->where('cat_parent',$menu['cat_id'])->get('menus');
												if($db->count > 0){
													echo'<li class="nav-item dropdown">
													<a class="nav-link dropdown-toggle" href="'.$menu['cat_url'].'" role="button" data-bs-toggle="dropdown" aria-expanded="false">'.$menu['cat_name'].'</a>
													<ul class="dropdown-menu">';
													foreach($menu2 as $menus){
														echo '<li><a class="dropdown-item" href="'.$menus['cat_url'].'">'.$menus['cat_name'].'</a></li>';
													}
													echo'</ul></li>';
													}else{
													echo'<li class="nav-item"><a class="nav-link" href="'.$menu['cat_url'].'">'.$menu['cat_name'].'</a></li>';
												}
											}
										}
									?>
								</ul>
							</div>
						</div>
						
					</nav>
				</div>
			</header>
			<main id="main" >
<section id="home" class="home-wrapper home2 section-b-space<?php echo $class_search;?>"style="position: relative; z-index: 2;">
    <div class="container text-center">
        <div class="row" style="padding-bottom: 0;">
            <div class="col-lg-7 col-12">
                <div class="search-section position-relative">
                    <div class="searchform-wrapper ux-search-box relative search-header-mobile form-flat is-normal">
                        <form role="search" method="get" class="searchform" id="searchform" action="/search">
                            <div class="flex-row relative">
                                <div class="flex-col flex-grow">
                                    <label class="screen-reader-text" for="woocommerce-product-search-field-0">Tìm kiếm:</label>
                                    <input type="search" id="woocommerce-product-search-field-0" style="background-color: white;" class="search-field mb-0" placeholder="Bạn tìm gì..." value="" name="query" />
                                    <input type="hidden" name="post_type" value="product" />
                                </div>
                                <div class="flex-col">
                                    <button type="submit" value="Tìm kiếm" class="ux-search-submit submit-button secondary button icon mb-0" aria-label="Submit">
                                    <i class="icon-search" ></i>			</button>
                                </div>
                            </div>
                            <div class="live-search-results text-left z-top"></div>
                        </form>
                    </div>
                    <a class="btn theme-btn mt-0" type="submit" role="button"  onclick="document.getElementById('searchform').submit()">Tìm Kiếm</a>
                </div>
                <h2>Giải Pháp Kết Nối Toàn Cầu – Esim Du Lịch & WiFi 4G/5G Chính Hãng</h2>
            </div>
            <div class="col-lg-5 position-relative">
                <img src="assets/images/gif/travelsim.webp" class="img-fluid right-vector" alt="right-vector">
            </div>
        </div>
    </div>
</section>			

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-NNDLDN');</script>
<!-- End Google Tag Manager -->
