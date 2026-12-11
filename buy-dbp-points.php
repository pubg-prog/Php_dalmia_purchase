<?php 	
   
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
	$query_total_points="SELECT total_points FROM ts_coupon_points WHERE payment_status='paid' and coupon_status='open' and coupon_buyer_id='".$user_id."' ORDER BY id DESC limit 1";
	$r_total_points = $db->fetchRow($query_total_points);
	$total_coupon_points=$r_total_points['total_points'];
	if($_REQUEST['id']=="" && isset($_POST['submit']))
    {
	$emp_no 				= trim($_POST['emp_no']); 
	$transaction_no 			= trim($_POST['transaction_no']);
	$couponGenNo 			= trim($_POST['couponGenNo']); 	
	$coupon_points			= trim($_POST['coupon_points']);
	$couponAmount 				= trim($_POST['couponAmount']); 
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
	   'payment_status' => "paid",
	   'coupon_status' => "open",
       'coupon_buy_date' => $couponDate
	   );	
	$result = $db->insert_query('ts_coupon_points', $post_array, '');
	$_SESSION['sess_mess']="new coupon created successfully";
     echo ("<SCRIPT LANGUAGE='JavaScript'>    
    window.location.href='dbp-wallet-points.php';
    </SCRIPT>");
    }
	
	if($_REQUEST['id']!="" && isset($_POST['submit']))
    {
	
	$id 				= trim($_POST['empid']); 
	$first_name 			= trim($_POST['first_name']);	
	$password 				= trim($_POST['user_password']); 	
	$last_name 			    = trim($_POST['last_name']); 
	$name 					= $first_name.' '.$last_name; 
	$father_name 			= trim($_POST['father_name']); 
	$mobile_no 				= trim($_POST['mobile_no']); 
	$email 					= trim($_POST['email']); 
	$emp_type 				= trim($_POST['emp_type']); 
	$date_of_joining 		= trim($_POST['date_of_joining']); 
	$date_of_relieving 		= trim($_POST['date_of_relieving']); 
	
		
		$post_array_update = array(
	   'password' => $password,
	   'name' => $name,
	   'father_name' => $father_name,
	   'mobile_no' => $mobile_no,
       'email' => $email,
	   'emp_type' => $emp_type,
	   'date_of_joining' => $date_of_joining	   
	   );  		
		$where = array('id'=>$id);
		$result = $db->update_query('ts_employee', $post_array_update, $where);	
		$_SESSION['sess_mess']="Record updated successfully";
		echo ("<SCRIPT LANGUAGE='JavaScript'>
		window.location.href='emp_list.php';
		</SCRIPT>");
		
	}

	$query="SELECT * FROM ts_employee WHERE md5(id)='".$id."'"; 
    $r_id = $db->fetchRow($query);	
	$empid     			    = trim($r_id["id"]);
	$emp_no     			    = trim($r_id["emp_no"]);
	$emp_user_name 	     		= trim($r_id["emp_user_name"]);	
	$password 	     			= trim($r_id["password"]);
	$name 	    			= trim($r_id["name"]);
	$name 					= explode(' ',$name);
	$first_name		=  $name[0];
	$last_name		=  $name[1];	
	$father_name     			= trim($r_id["father_name"]);
	$mobile_no 	     			= trim($r_id["mobile_no"]);
	$email 	    				= trim($r_id["email"]);
	$emp_type     			    = trim($r_id["emp_type"]);
	$date_of_joining 	        = trim($r_id["date_of_joining"]);
	
	
$autoGenCouponNo="DBPOFF".rand(0,100000);
$coupon_percentage=85;
?>

			<div class="main-content">
			<link rel="stylesheet" type="text/css" media="all" href="admin/jsDatePick_ltr.min.css" />
<script type="text/javascript" src="admin/jsDatePick.min.1.3.js"></script>
    <script type="text/javascript">
	window.onload = function(){
		new JsDatePick({
			useMode:2,
			target:"date_of_joining",
			dateFormat:"%Y-%m-%d"
			
		});
		new JsDatePick({
			useMode:2,
			target:"date_of_relieving",
			dateFormat:"%Y-%m-%d"
			
		});
	};
	
function myFunction(counter, first_name) {
   var usercounter = $('#usercounter').val();
   //alert(usercounter);
   var first_name = $('#first_name').val();
   var dddd = '_';
   var user_name =  usercounter + dddd + first_name;
   $('#emp_user_name').val(user_name);
}


</script>   

    <style>
	.content_header {
    
    font-size: 16px;
   
    color: #2679B5;
	</style>
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="#">Home</a>
							</li>

							<li>
								<a href="#">Buy DBP Points</a>
							</li>
							
						</ul><!-- /.breadcrumb -->

						
					</div>
<div class="ace-settings-container" id="ace-settings-container">
					
						</div><!-- /.ace-settings-container -->

					<div class="page-content">
						
						<div class="page-header1">
							<div class="col-sm-6"><span class="content_header">
							Add Coupon Points
								
							</span>
							</div>
							
						</div>
						
						<div class="row">			
					
							<div class="col-xs-12">
							
							<form class="form-horizontal" role="form" id="department-form" action="pay.php?checkout=automatic" method="post" enctype="multipart/form-data">
								
									<input type="hidden" name="empid" id="counter" value="<?php echo $empid; ?>">
									<input type="hidden" name="counter" id="usercounter" value="<?php echo $emp_count; ?>">
									<input type="hidden" name= "emp_no" id="emp_no" value="<?php echo $user_id; ?>"/>
									
									<input type="hidden" name= "coupon_percentage" id="coupon_percentage" value="<?php echo $coupon_percentage; ?>"/>
									
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1">Transaction No <font color="red">*</font></label>

										<div class="col-sm-9">
										<input type="text" name= "transaction_no" style="color:#fff;" id="transaction_no" value="<?php echo $trans_row_values ;?>"  readonly class="col-xs-10 col-sm-5" />
								<input type="hidden" name= "couponGenNo" id="couponGenNo" value="<?php echo $autoGenCouponNo; ?>"  class="col-xs-10 col-sm-5"  onblur="myFunction('counter', 'first_name');" />
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Coupon Points <font color="red">*</font></label>

										<div class="col-sm-9">
											<input type="text" name= "coupon_points" id="coupon_points" value=""  placeholder="coupon points" class="col-xs-10 col-sm-5" />
										</div>
									</div>
									
									
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Coupon Amount <font color="red">*</font> </label>

										<div class="col-sm-9">
											<input type="text" style="color:#fff; font-weight:bold;" name= "couponAmount" id="couponAmount" readonly value=""  placeholder="coupon amount" class="col-xs-10 col-sm-5" />
										</div>
									</div>
									
									
									
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Coupon Date <font color="red">*</font></label>

										<div class="col-sm-9">
											<input type="text" name= "couponDate" id="couponDate" value="<?php echo date('Y-m-d'); ?>"  placeholder="Date of Joining" class="col-xs-10 col-sm-5" />
										<input type="hidden" name= "payment_type" id="payment_type" value="online"/>
										
										</div>
									</div>
									

									<div class="clearfix">
										<div class="col-md-offset-3 col-md-9">
											
											<button type="submit" name="submit"  id="department_submit_id" class="btn btn-info">
											
											Buy Now
											</button>

										
										</div>
									</div>

														
								
								</form>
								
								


							
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.page-content -->
				</div>
			</div><!-- /.main-content -->
			
		
  
  <script src="assets/js/jquery-2.1.4.min.js"></script>
  <script src="assets/js/jquery.validate.min.js"></script>
  
  <!-- jQuery Form Validation code -->
  
  <script>
 
$(document).ready(function () {
	
	 <?php if($id==""){?>
	$('#department_id').hide();
	
  <?php } else{ ?>
 
  display_hide_dept('<?php echo $user_type; ?>');
   <?php } ?>
   });
  
    jQuery(function() {
  
    // Setup form validation on the #register-form element
    $("#department-form").validate({
    
        
        // Specify the validation rules
        rules: {
			
			
			couponGenNo: "required",			
			coupon_points: "required",			
			couponAmount: "required",
			couponDate: "required"
         },
        
        // Specify the validation error messages
        messages: {
			
			
			couponGenNo: "Please Enter coupon no",
			
			coupon_points: "Please Enter coupon points",
			
			
			couponAmount: "Please Enter coupon amount",
			couponDate: "Please Enter coupon date"
					
           },
        
        submitHandler: function(form) {
            form.submit();
        }
    });

  });
   
$('#coupon_points').change(function() {
			//var total_points = $('#total_points').val();
			//alert('total_points');
			var total_points = $('#coupon_points').val();
			var coupon_percentage = $('#coupon_percentage').val();
			//alert(total_points);
			var total_amt=total_points*coupon_percentage/100;
			//alert(total_amt);
			$('#couponAmount').val(total_amt);
			
    });
        </script>

			<?php
			
             include_once('footer.php'); 
            ?>