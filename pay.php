<?php
//print_r($_POST); die;
require('config.php');
require('razorpay-php/Razorpay.php');
//session_start();

//post data buy coupons
include_once('header.php'); 
    include_once('left-sidebar.php'); 	
	$id = $_REQUEST['id'];
	function get_time_difference($time1, $time2) {
    $time1 = strtotime("1980-01-01 $time1");
    $time2 = strtotime("1980-01-01 $time2");    
    if ($time2 < $time1) {
        $time2 += 86400;
    }
    
    return date("H:i:s", strtotime("1980-01-01 00:00:00") + ($time2 - $time1));
}

    $query="SELECT max(id) as emp_count FROM ts_employee WHERE 1"; 
    $r_id = $db->fetchRow($query);
	$emp_count	     			= trim($r_id["emp_count"]);
	$emp_count					= $emp_count+1;
	$query_total_points="SELECT total_points FROM ts_coupon_points WHERE payment_status='paid' and coupon_status='open' and coupon_buyer_id='".$user_id."' and user_id='".$_SESSION['user_name']."' ORDER BY id DESC limit 1";
	$r_total_points = $db->fetchRow($query_total_points);
	$total_coupon_points=$r_total_points['total_points'];
	if($_REQUEST['id']=="" && isset($_POST['submit']))
    {
	$emp_no 				= trim($_POST['emp_no']); 
	$transaction_no 			= trim($_POST['transaction_no']);
	$couponGenNo 			= trim($_POST['couponGenNo']); 	
	$coupon_points			= trim($_POST['coupon_points']);
	$couponAmount 				= trim($_POST['couponAmount']); 
	$payment_type 				= trim($_POST['payment_type']); 
	$couponDate 			    = trim($_POST['couponDate']); 	
	$post_array = array(
       'coupon_buyer_id' => $emp_no,
	   'coupon_saler_id' =>'',
	   'user_id'=>$_SESSION['user_name'],
	   'transaction_no' => $transaction_no,
	   'coupon_no' => $couponGenNo,
       'coupon_points' => $coupon_points,
	   'total_points' => $coupon_points+$total_coupon_points,
	   'coupon_amount' => $couponAmount,
	   'payment_status' => "unpaid",
	   'payment_type' => $payment_type,
	   'coupon_type' => "buy",
	   'coupon_status' => "pending",
       'coupon_buy_date' => $couponDate
	   );	
	$result = $db->insert_query('ts_coupon_points', $post_array, '');
	}
//end the buy coupons
// Create the Razorpay Order
?>
<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">	
<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="#">Home</a>
							</li>							
							<li class="active">Confirmation Payment</li>
						</ul><!-- /.breadcrumb -->
					
					</div>
					<div class="page-content">
						<div class="ace-settings-container" id="ace-settings-container">
						</div><!-- /.ace-settings-container -->

						<div class="page-header">
							<h1>
							Money Coupon details								
							</h1>
						</div><!-- /.page-header -->
						<div class="row">
							<div class="col-xs-12">
                            <div class="space-6"></div>
							

									<div class="col-sm-12 infobox-container">
									<div class="widget-header widget-header-flat widget-header-small" style="text-align:left;">
												<h5 class="widget-title">
													<i class="ace-icon fa fa-check"></i>
													Confirm your Coupons and Pay Now
												</h5>												
											</div>
										<div class="infobox infobox-pink">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-check"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $transaction_no;?></span>
												<div class="infobox-content">Tansaction No</div>
											</div>

											
										</div>

										<div class="infobox infobox-red">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-check"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $coupon_points; ?></span>
												<div class="infobox-content">Coupons</div>
											</div>


										</div>

										<div class="infobox infobox-green">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-check"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number">Rs.<?php echo $couponAmount; ?></span>
												<div class="infobox-content">Total Pay Coupons</div>
											</div>
											
										</div>
										<div class="infobox infobox-pink">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-check"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $couponDate; ?></span>
												<div class="infobox-content">Date</div>
											</div>
											
										</div>
										<div class="infobox infobox-grey">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-check"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number">Online</span>
												<div class="infobox-content">Payment Mode</div>
											</div>
											
										</div>
										
										 <div class="space-6"></div>
										  <div class="space-6"></div>
										   <div class="space-6"></div>
								<!-- PAGE CONTENT BEGINS -->								
								
<?php
require("pay_data.php");

require("checkout/{$checkout}.php");
?>
</div>
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.page-content -->
				</div>
			</div><!-- /.main-content -->
 <script src="assets/js/jquery-2.1.4.min.js"></script>
			<?php
             include_once('footer.php'); 
            ?>