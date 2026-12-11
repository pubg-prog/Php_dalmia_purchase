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
  $r_total_points = $db->fetchRow($query_total_points);
	$broker_total_coupon_points=$r_total_points['total_points'];
  }
/*	
	if($_REQUEST['id']=="" && isset($_POST['submit']))
    {
		if ($user_type=="Agent")
  {
	  $user_id=$user_id_broker;
	   $emp_no_agent 				= trim($_POST['emp_no']);  
	  $emp_no 				= $user_id;
$agent_total_points="SELECT id,total_points FROM ts_coupon_points WHERE payment_status='sale' and coupon_status='open' and coupon_buyer_id='".$user_id."' and coupon_saler_id='".$emp_no_agent."'  ORDER BY id DESC limit 1";	  
  }
  else
  {
	  $emp_no 				= trim($_POST['emp_no']); 
	   $expload_arr=(explode("_",$_POST['transfer_user_name']));
	  $emp_no_agent 				= $expload_arr[0];  
	  $agent_total_points="SELECT id,total_points FROM ts_coupon_points WHERE payment_status='sale' and coupon_status='open' and coupon_buyer_id='".$user_id."' and coupon_saler_id='".$emp_no_agent."'  ORDER BY id DESC limit 1";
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
	 
	$coupon_saler_id 				= trim($_POST['transfer_user_name']); 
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
	   'total_points' =>$_POST['total_points']-$coupon_points	   
	   );
	   
		$where = array('id'=>$r_total_points['id']);

		$result = $db->update_query('ts_coupon_points', $post_array_update, $where);
	$_SESSION['sess_mess']="transfered points successfully to agent";
     echo ("<SCRIPT LANGUAGE='JavaScript'>    
    window.location.href='sale-dbp-points.php';
    </SCRIPT>");
    }	*/
$autoGenCouponNo="DBPGETOFF".rand(0,100000);
$query_agent="SELECT * FROM ts_employee WHERE emp_no='".$user_id."'"; 
$r_agent_list = $db->fetchResult($query_agent);	
	//print_r($r_id); die;	 
  $coupon_percentage=90;
	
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
								<a href="#">Transfer and Sale DBP coupons</a>
							</li>
							
						</ul><!-- /.breadcrumb -->

						
					</div>
<div class="ace-settings-container" id="ace-settings-container">
					
						</div><!-- /.ace-settings-container -->

					<div class="page-content">
						
						
						<div class="page-header1">
							<div class="col-sm-6"><span class="content_header">
							Transfer the DBP Coupons to Customer
								
							</span>
							</div>
							<div class="col-sm-6" align="right"><span class="content_header">
							 <button type="button" name="totalpoints"  class="btn btn-info">Your Wallet points: <?php

if ($user_type=="Agent")
{
	echo $broker_total_coupon_points;
}
else{
							 echo $total_coupon_points; 
}
							 ?></button>
								
							</span>
							</div>
						</div>
						<div class="row">
					
							<div class="col-xs-12">
							
							<form class="form-horizontal" role="form" id="department-form" action="customer-pay.php" method="post" enctype="multipart/form-data">
								
									<input type="hidden" name="empid" id="counter" value="<?php echo $empid; ?>">
									<input type="hidden" name="counter" id="usercounter" value="<?php echo $emp_count; ?>">
									<input type="hidden" name= "emp_no" id="emp_no" value="<?php echo $user_id; ?>"/>
									<input type="hidden" name= "coupon_percentage" id="coupon_percentage" value="<?php echo $coupon_percentage; ?>"/>
									<?php
									if ($user_type=="Agent")
{
	?>
									<input type="hidden" name= "total_points" id="total_points" value="<?php echo $broker_total_coupon_points; ?>"/>
									<input type="hidden" name= "agent_total_points" id="agent_total_points" value="<?php echo $total_coupon_points; ?>"/>
									<?php
}
else{
?>
									<input type="hidden" name= "total_points" id="total_points" value="<?php echo $total_coupon_points; ?>"/>
	<?php
}
?>	
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1">Use for  <font color="red">*</font></label>

										<div class="col-sm-9">
								<input type="radio" name= "couponFor" id="couponFor" value="www.dalmiabestprice.com"> www.dalmiabestprice.com
<input type="radio" name= "couponFor" id="couponFor" value="www.dalmiabestprice.com"> www.dalmiahealth.com
								</div>
									</div>
									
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
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Sale Coupon Amt <font color="red">*</font> </label>

										
										<div class="col-sm-9">
										
											<?php
									if ($user_type=="Agent")
  {
	  ?>
											<input type="text" name= "couponAmount" style="color:#fff; font-weight:bold;" id="couponAmount" value="" readonly  placeholder="coupon amount" class="col-xs-10 col-sm-5" />
											<?php
  }
  else
  {
	  
	  ?>
	 <input type="text" name= "couponAmount"  id="SalecouponAmount" value=""  placeholder="coupon amount" class="col-xs-10 col-sm-5" /> 
	 <?php
  }
  ?>
										</div>
									</div>
									
									<?php
									if ($user_type=="Agent")
  {
	  ?>
	  <div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1">Customer Name </label>

										<div class="col-sm-9">
										<input type="text" name= "transfer_user_name" style="color:#fff;" id="transfer_user_name" value="<?php echo $_SESSION['user_name'];?>"  readonly class="col-xs-10 col-sm-5" />
								
								
										</div>
									</div>
<?php	  
  }
 else
 {
	 ?>
	  
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Select Your Customer<font color="red">*</font> </label>

										<div class="col-sm-9">
											<select name="transfer_user_name" id="transfer_user_name" class="col-sm-5">
									   <option value="">--Select Customer--</option>
									   <?php
									    foreach($r_agent_list as $value)
											       {?>
									   <option value='<?php echo $value['user_name'];?>'> <?php echo ucwords($value['user_name']);?> </option>
									   <?php
												   }
												   ?>	
									  
									   </select>
										</div>
									</div>
									
								<?php
 }
?> 
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Select Payment Type<font color="red">*</font> </label>

										<div class="col-sm-9">
											<select name="payment_type" id="payment_type" class="col-sm-5">
									   <option value="">--Select Payment Type--</option>									  
									   <option value="paytm">Paytm </option>									  
									   <option value="online">Online </option> 
<?php
if ($user_type=="Broker")
  {
	  ?>
	  <option value="cash">Cash </option> 
	  <?php
  }
  ?>
	  
									   </select>
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Coupon Date <font color="red">*</font></label>

										<div class="col-sm-9">
											<input type="text" name= "couponDate" id="couponDate" value="<?php echo date('Y-m-d'); ?>"  placeholder="Date of Joining" class="col-xs-10 col-sm-5" />
										</div>
									</div>
									

									<div class="clearfix">
										<div class="col-md-offset-3 col-md-9">
											
											<button type="submit" name="submit"  id="department_submit_id" class="btn btn-info">
											<?php
									if ($user_type=="Agent")
  {
	  echo "Buy Now";
  }
  else
  {
	  echo "Sale Now";
  }
	  ?>
											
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
			
			couponFor: "required",
			couponGenNo: "required",			
			coupon_points: "required",			
			couponAmount: "required",
			couponDate: "required",
			transfer_user_name: "required"
         },
        
        // Specify the validation error messages
        messages: {
			
			couponFor: "Please check the for coupon use",
			couponGenNo: "Please Enter coupon no",			
			coupon_points: "Please Enter coupon points",			
			couponAmount: "Please Enter coupon amount",
			couponDate: "Please Enter coupon date",
			transfer_user_name: "Please select user name"
					
           },

        submitHandler: function(form) {
            form.submit();
        }
    });

  });
   
   $('#department_submit_id').click(function() {
			var total_points = $('#total_points').val();
			//alert(total_points);
			var transfer_points = $('#coupon_points').val();
			//alert(transfer_points);
			if(total_points=>transfer_points)
			{
				return true;
			
			}
			else
			{ 
		alert('please enter less than to your wallet');			
		return false;
			}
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