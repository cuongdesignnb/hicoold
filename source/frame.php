<?php
file_put_contents('/tmp/frame_debug.log', date('Y-m-d H:i:s') . " - Frame: " . $frame . "\n", FILE_APPEND);
// echo $frame;
switch (addslashes($frame)){
	case "pro_view"		: include("module/frame_pro-views.php");break;
	case "room_view"		: include("module/frame_room_view.php");break;
	case "cat_product"		: include("module/frame_cat_product.php");break;
	case "cat_noibat"		: include("module/frame_cat_noibat.php");break;
	case "room_cat"		: include("module/frame_room_cat.php");break;
	case "page_view"			: include("module/frame_page-view.php");break;
	case "cat_news"			: include("module/frame_news-cat.php");break;
	case "new_view"			: include("module/frame_news-view.php");break;
	case "account"			: include("module/frame_account.php");break;
	case "booking"			: include("module/frame_booking.php");break;
	case "contact"			: include("module/frame_contact.php");break;
	case "cart"			: include("module/frame_cart.php");break;
	
	
	
	
	
	
	
	case "buses_views"			: include("module/frame_buses_views.php");break;
	case "buses_cat"			: include("module/frame_buses-cat.php");break;
	case "user"			: include("module/frame_user.php");break;
	case "thankyou"			: include("module/frame_thankyou.php");break;
	
	
	
	
	
	
	
	
	case "pro_deal"			: include("module/frame_pro-deal.php");break;
	case "pro_brand"		: include("module/frame_pro-brand.php");break;
	case "search"			: include("module/frame_search.php");break;
	case "pro_viewed"		: include("module/frame_product-viewed.php");break;
	case "pro_view"			: include("module/frame_pro-view.php");break;
	case "pages"			: include("module/frame_page-view.php");break;
	case "thanh_toan"		: include("module/frame_cart.php");break;
	case "buildpc"			: include("module/frame_buildpc.php");break;
	case "cart"				: include("module/frame_cart.php");break;
	case "support"			: include("module/frame_support.php");break;
	case "finish"			: include("module/frame_finish.php");break;
	case "logout"           : 
		session_unset();
		echo "<script>window.location='".$wrbsitelink."/home.html'</script>";
		break;
		
		
		
		
		
		
		
		
	case "home"             : include("module/frame_home.php");break;
	default                 : include("module/frame_home.php");break;

}
?>