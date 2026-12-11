<?php

require('config.php');

//session_start();
include_once('header.php'); 
    include_once('left-sidebar.php'); 	
require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$success = true;

$error = "Payment Failed";

if (empty($_POST['razorpay_payment_id']) === false)
{
    $api = new Api($keyId, $keySecret);

    try
    {
        // Please note that the razorpay order ID must
        // come from a trusted source (session here, but
        // could be database or something else)
        $attributes = array(
            'razorpay_order_id' => $_SESSION['razorpay_order_id'],
            'razorpay_payment_id' => $_POST['razorpay_payment_id'],
            'razorpay_signature' => $_POST['razorpay_signature']
        );

        $api->utility->verifyPaymentSignature($attributes);
    }
    catch(SignatureVerificationError $e)
    {
        $success = false;
        $error = 'Razorpay Error : ' . $e->getMessage();
    }
}

if ($success === true)
{
	//print_r($_POST);
	//print_r($_SESSION);
	$shopping_order_id=$_POST['shopping_order_id'];
	$razorpay_payment_id=$_POST['razorpay_payment_id'];
	$razorpay_order_id=$_POST['razorpay_order_id'];
	$payment_status="paid";
	$coupon_status="open";
	$razorpay_payment_status="success";
    $html = "<p>Thank you! Your payment was successful and add your coupon into your wallet.</p>
             <p>Your successful Payment ID is:".$_POST['razorpay_payment_id']."</p>";
}
else
{
	$shopping_order_id=$_POST['shopping_order_id'];
	$razorpay_payment_id=$_POST['razorpay_payment_id'];
	$razorpay_order_id=$_POST['razorpay_order_id'];
	$payment_status="unpaid";
	$razorpay_payment_status="failed";
	$coupon_status="pending";
    $html = "<p>Your payment failed please try again..</p>
             <p>".$error."</p>";
}


$post_array_update = array(
'razorpay_payment_id' =>$razorpay_payment_id,
'razorpay_order_id' =>$razorpay_order_id,
'payment_status' =>$payment_status,	
'coupon_status' =>$coupon_status, 
'razorpay_payment_status' =>$razorpay_payment_status  
	   );	   
		$where = array('transaction_no'=>$shopping_order_id);
		$result = $db->update_query('ts_coupon_points', $post_array_update, $where);
?>
<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">	
<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="#">Home</a>
							</li>							
							
						</ul><!-- /.breadcrumb -->
					
					</div>
					<div class="page-content">
						<div class="ace-settings-container" id="ace-settings-container">
						</div><!-- /.ace-settings-container -->

						<div class="page-header">
							<h1>
							Successful Payment Details						
							</h1>
						</div><!-- /.page-header -->
						<div class="row">
							<div class="col-xs-12">
                            <div class="space-6"></div>
							

									<div class="col-sm-12 infobox-container">
									<div class="widget-header widget-header-flat widget-header-small" style="text-align:left;">
												<h5 class="widget-title">
													<i class="ace-icon fa fa-check"></i>
													Payment Status Details
												</h5>												
											</div>
											<div class="infobox infobox-blue">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-check"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $shopping_order_id; ?></span>
												<div class="infobox-content">Transaction No</div>
											</div>


										</div>
										<div class="infobox infobox-pink">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-check"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $razorpay_payment_status;?></span>
												<div class="infobox-content"> Your Payment</div>
											</div>

											
										</div>

										<div class="infobox infobox-red">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-check"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $payment_status; ?></span>
												<div class="infobox-content">Payment</div>
											</div>


										</div>

										
										
							<div><?php echo $html; ?></div>			
										
										
										
										 <div class="space-6"></div>
										  <div class="space-6"></div>
										   <div class="space-6"></div>
								<!-- PAGE CONTENT BEGINS -->								
								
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