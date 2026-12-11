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

   
	if ($user_type=="Agent")
  {
$query_agent="SELECT * FROM ts_employee WHERE id='".$user_id."'"; 
$r_agent_list = $db->fetchRow($query_agent);	
$user_id_broker=$r_agent_list['emp_no'];
$query_agent="SELECT * FROM ts_employee WHERE id='".$user_id_broker."'"; 
$r_broker_user_name = $db->fetchRow($query_agent);	
$broker_user_name=$r_broker_user_name['user_name'];
	 $query_total_points="SELECT id,total_points FROM ts_coupon_points WHERE payment_status='paid' and coupon_status='open' and coupon_buyer_id='".$user_id_broker."' and user_id='".$broker_user_name."' ORDER BY id DESC limit 1";
	 //$query_total_points="SELECT id,total_points FROM ts_coupon_points WHERE payment_status='transfer' and coupon_status='open' and coupon_saler_id='".$_SESSION['user_name']."'  ORDER BY id DESC limit 1";
  
  }
  else
  {
	   $query_total_points="SELECT id,total_points FROM ts_coupon_points WHERE payment_status='paid' and coupon_status='open' and coupon_buyer_id='".$user_id."' and user_id='".$_SESSION['user_name']."' ORDER BY id DESC limit 1";
  }
  $r_total_points = $db->fetchRow($query_total_points);
	$broker_total_coupon_points=$r_total_points['total_points'];
	
	if($_REQUEST['id']=="" && isset($_POST['submit']))
    {
		if ($user_type=="Agent")
  {
	  $user_id=$user_id_broker;
	   $emp_no_agent 				= trim($_POST['emp_no']);  
	  $emp_no 				= $user_id;
$agent_total_points="SELECT id,total_points FROM ts_coupon_points WHERE payment_status='paid' and coupon_status='open' and coupon_buyer_id='".$user_id."' and coupon_saler_id='".$emp_no_agent."'  ORDER BY id DESC limit 1";	  
  }
  else
  {
	  $emp_no 				= trim($_POST['emp_no']); 
	   $expload_arr=(explode("_",$_POST['transfer_user_name']));
	  $emp_no_agent 				= $expload_arr[0];  
	  $agent_total_points="SELECT id,total_points FROM ts_coupon_points WHERE payment_status='paid' and coupon_type='sale' and coupon_status='open' and coupon_buyer_id='".$user_id."' and coupon_saler_id='".$emp_no_agent."'  ORDER BY id DESC limit 1";
  }
    
	//die;
	$r_agent_total_points = $db->fetchRow($agent_total_points);
	$agent_total_coupon_points=$r_agent_total_points['total_points'];
	$coupon_for 				= trim($_POST['couponFor']);
	$transaction_no 			= trim($_POST['transaction_no']);
	$couponGenNo 			= trim($_POST['couponGenNo']); 	
	$coupon_points			= trim($_POST['coupon_points']);
	$couponAmount 				= trim($_POST['couponAmount']); 
	$payment_type = trim($_POST['payment_type']); 
	$total_points			= trim($_POST['coupon_points'])+$agent_total_coupon_points;
	if ($user_type=="Agent")
  {
	
	  $coupon_saler_id 				=$_SESSION['user_name']; 
  }
  else
  {
	 
	$coupon_saler_id 				= $_POST['transfer_user_name'];  
  }
	$couponDate 			    = trim($_POST['couponDate']); 	
	//$total_points = $_POST['total_points'];
	$post_array = array(
       'coupon_buyer_id' => $emp_no,
	   'coupon_for' =>$coupon_for,
	   'coupon_saler_id' =>$emp_no_agent,
	   'user_id'=>$coupon_saler_id,
	   'transaction_no' => $transaction_no,
	   'coupon_no' => $couponGenNo,
       'coupon_points' => $coupon_points,
	   'total_points' => $total_points,
	   'coupon_amount' => $couponAmount,
	   'coupon_type' => 'sale',
	   'payment_status' => "unpaid",
	   'payment_type' => $payment_type,
	   'coupon_status' => "pending",
       'coupon_buy_date' => $couponDate
	   );	
	$result = $db->insert_query('ts_coupon_points', $post_array, '');
	//print_r($result); die;
	
	$post_array_update = array(
	   'total_points' =>$broker_total_coupon_points-$coupon_points	   
	   );	   
		$where = array('id'=>$r_total_points['id']);
		$result = $db->update_query('ts_coupon_points', $post_array_update, $where);
	$_SESSION['sess_mess']="transfered points successfully to agent";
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
											<div class="infobox infobox-blue">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-check"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $coupon_saler_id; ?></span>
												<div class="infobox-content">Customer</div>
											</div>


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
										<div class="infobox infobox-grey">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-check"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $payment_type;?></span>
												<div class="infobox-content">Payment Mode</div>
											</div>
											
										</div>
										<div class="infobox infobox-purple">
											<div class="infobox-data ">
												<span class="infobox-data-number">User For</span>
												<div class="infobox-content"><?php echo $coupon_for; ?></div>
											</div>
											
										</div>
										<div class="infobox infobox-orange">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-check"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $couponDate; ?></span>
												<div class="infobox-content">Date</div>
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