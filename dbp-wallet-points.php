<?php    
	
   
    include_once('header.php'); 
    include_once('left-sidebar.php'); 
	$from_date 	   = $_REQUEST['from_date'];
	if($from_date!=""){
	$from_date_qur = "AND coupon_buy_date >='".$from_date."'";	
	}
	$to_date = $_REQUEST['to_date'];
	$to_date_new= date("Y-m-d", strtotime($to_date . " +24 hours"));
	if($to_date_new!=""){
	$to_date_qur = "AND coupon_buy_date <'".$to_date_new."'";	
	}
	$emp_type 	   = $_REQUEST['emp_type'];
	if($emp_type!=""){
	$emp_type_qur = "AND ts_employee.emp_type ='".$emp_type."'";
		
	}
	$user_name=$_SESSION['user_name'];
	 if($user_type=="Admin")
	 {
		$query_user_list="SELECT  * FROM ts_coupon_points WHERE 1 $from_date_qur $to_date_qur ORDER BY coupon_buy_date DESC";
		$query_total="select SUM(CASE WHEN payment_status='paid' THEN coupon_amount END) AS 'TotalPaidCoupon',
	  SUM(CASE WHEN payment_status='unpaid' THEN coupon_amount END) AS 'TotalUnpaidCoupon',
	  SUM(if(coupon_status='open' ,1,0)) AS 'TotalOpenCoupon',
	 SUM(if(coupon_status='closed' ,1,0)) AS 'TotalClosedCoupon'
	  from ts_coupon_points WHERE 1 $from_date_qur $to_date_qur";
	 }
	 else if($user_type=="Broker")
	 {
	   $query_user_list="SELECT  * FROM ts_coupon_points WHERE coupon_buyer_id='".$user_id."' $from_date_qur $to_date_qur ORDER BY coupon_buy_date DESC";
		$query_total="select SUM(CASE WHEN payment_status='paid' THEN coupon_amount END) AS 'TotalPaidCoupon',
	  SUM(CASE WHEN payment_status='unpaid' THEN coupon_amount END) AS 'TotalUnpaidCoupon',
	  SUM(if(coupon_status='open' ,1,0)) AS 'TotalOpenCoupon',
	 SUM(if(coupon_status='closed' ,1,0)) AS 'TotalClosedCoupon'
	  from ts_coupon_points WHERE coupon_buyer_id='".$user_id."' $from_date_qur $to_date_qur";
	 }
	 else if($user_type=="Agent")
	 {
		$query_user_list="SELECT  * FROM ts_coupon_points WHERE coupon_saler_id='".$user_id."' $from_date_qur $to_date_qur  ORDER BY coupon_buy_date DESC";
		$query_total="select SUM(CASE WHEN payment_status='paid' THEN coupon_amount END) AS 'TotalPaidCoupon',
	  SUM(CASE WHEN payment_status='unpaid' THEN coupon_amount END) AS 'TotalUnpaidCoupon',
	  SUM(if(coupon_status='open' ,1,0)) AS 'TotalOpenCoupon',
	 SUM(if(coupon_status='closed' ,1,0)) AS 'TotalClosedCoupon'
	  from ts_coupon_points WHERE coupon_saler_id='".$user_id."' $from_date_qur $to_date_qur";
	 }
		$r_user_list = $db->fetchResult($query_user_list);
	  
	 
	 $arr_data = $db->fetchRow($query_total);
	 $TotalPaidCoupon=$arr_data['TotalPaidCoupon'];
	 $TotalUnpaidCoupon=$arr_data['TotalUnpaidCoupon'];
	  $TotalOpenCoupon=$arr_data['TotalOpenCoupon'];
	 $TotalClosedCoupon=$arr_data['TotalClosedCoupon'];
?>

	

			<div class="main-content">
			<link rel="stylesheet" type="text/css" media="all" href="jsDatePick_ltr.min.css" />
<script type="text/javascript" src="jsDatePick.min.1.3.js"></script>
    <script type="text/javascript">
	window.onload = function(){
		new JsDatePick({
			useMode:2,
			target:"from_date",
			dateFormat:"%Y-%m-%d"
			
		});
		new JsDatePick({
			useMode:2,
			target:"to_date",
			dateFormat:"%Y-%m-%d"
			
		});
	};
</script> 
<style>
.infobox
{
	width:25%; important!
	margin:0px;
	padding:0px;
}
.infobox-dark
{
	margin:0px;
	padding:0px;
}
</style>       
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="#">Home</a>
							</li>

							
							<li class="active">DBP Wallet Points</li>
						</ul><!-- /.breadcrumb -->

						
					</div>

					<div class="page-content">
						
						<div class="page-header1">
							
							<form name="frm1" id="frm1" method="get">
							   <table class="table table-bordered table-hover">
							   <tr><td>From Date <span style="color:#F33;">*</span></td><td><input type="text" name="from_date" value="<?php echo $from_date; ?>" id="from_date"></td><td>To Date  <span style="color:#F33;">*</span></td><td><input type="text" name="to_date" value="<?php echo $to_date;?>" id="to_date"></td>
							    
							   <td colspan="2"><input class="btn btn-primary btn-xs" type="submit" name="submit" id="submit" value="Search"></td>
								</tr>   
								</table>
							 </form>
							 <div class="infobox infobox-blue infobox-big infobox-dark col-xs-3">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-briefcase"></i>
											</div>
											<div class="infobox-data">
												<div class="infobox-content">Rs. <b><?php echo $TotalPaidCoupon;?></b></div>
												<div class="infobox-content">Total Paid Amount</div>
											</div>
										</div>
										<div class="infobox infobox-purple infobox-big infobox-dark col-xs-3">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-briefcase"></i>
											</div>

											<div class="infobox-data">
											<div class="infobox-content">Rs. <?php echo $TotalUnpaidCoupon;?></div>
												<div class="infobox-content">Total Unpaid Amount</div>
												
											</div>
										</div>
										<div class="infobox infobox-blue infobox-big infobox-dark col-xs-3">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-hdd-o"></i>
											</div>
	
											<div class="infobox-data">
												<div class="infobox-content"><?php echo $TotalOpenCoupon;?></div>
												<div class="infobox-content">Total Open Coupons</div>
											</div>
										</div>
										<div class="infobox infobox-grey infobox-big infobox-dark col-xs-3">
											<div class="infobox-chart">
												<span class="sparkline" data-values="3,4,2,3,4,4,2,2"></span>
											</div>

											<div class="infobox-data">
												<div class="infobox-content"><?php echo $TotalClosedCoupon;?></div>
												<div class="infobox-content">Total Closed Coupons</div>
											</div>
										</div>
										
								
						</div><!-- /.page-header -->
						
								
								<div class="row">
									<div class="col-xs-12">
									
									
							 
										<?php if(isset($_SESSION['sess_mess'])){ ?>

										<div class="col-md-offset-3 col-md-9">
										
										<span class="msg"> <?php 
										//echo $_SESSION['sess_mess']; ?>
										</span>
										</div><br>
										<?php } ?>
									<!--	<div class="panel-heading" style="text-align:right;">
								<a href="export_emplyeemaster.php">Download Employee Maste List</a>&nbsp;&nbsp;&nbsp;&nbsp;
                           
                               </div> -->
										<div>
											<table id="dynamic-table" class="table table-striped table-bordered table-hover">
												<thead>
													<tr>
													<th>Sr No.</th>
														<th>User Name</th>
														<th>Transaction No</th>
														<th>Coupon Points</th>
														<th>Coupon Amt(Rs.)</th>
														<th>Payment Status</th>														
														<th>Coupon Status</th>
														<th>Coupon Date</th>
														
														<th>Action</th>
													</tr>
												</thead>

												<tbody>
												  <?php 
												  $sr=1;
												  foreach($r_user_list as $value)
											       {?>
											          <tr>
														<td><?php echo $sr; ?></td>
														<td>
															<?php echo ucwords($value['user_id']);?>
														</td>	
														
														<td>
															<?php echo ucwords($value['transaction_no']); ?>
														</td>
														<td style="background:#11AA22BB">
															<?php echo ucwords($value['coupon_points']); ?>
														</td>
														
														<td>
															<?php echo $value['coupon_amount']; ?>
														</td>
														<td>
															<?php echo ucwords($value['payment_status']); ?>
														</td>
														<td>
															<?php echo ucwords($value['coupon_status']); ?>
														</td>
														
														<td>
															<?php echo ucwords($value['coupon_buy_date']); ?>
														</td>
														
														
														<td>
															<div class="hidden-sm hidden-xs action-buttons">
																
																<a class="green" href="#?id=<?php echo md5($value['id']);?>" title="send">
																	<i class="ace-icon fa fa-share bigger-130"></i>
																</a>

															</div>

															
														</td>
														
														
													</tr>

													 <?php
													 $sr=$sr+1;


													 }  ?>
												</tbody>
											</table>
									
										</div>
									</div>
								</div>

					</div><!-- /.page-content -->
				</div>
			</div><!-- /.main-content -->
 <?php unset($_SESSION['sess_mess']); ?>
			<script src="assets/js/jquery-2.1.4.min.js"></script>
			 <script src="assets/js/jquery.validate.min.js"></script>
  
  <!-- jQuery Form Validation code -->
  
  <script>

  
    jQuery(function() {
  
    // Setup form validation on the #register-form element
    $("#frm1").validate({
    
        
        // Specify the validation rules
        rules: {
           
            from_date: "required",	
			to_date: "required"		
			
         },
        
        // Specify the validation error messages
        messages: {
           
			from_date: "required",
			to_date: "required"
			
           },
        
        submitHandler: function(form) {
            form.submit();
        }
    });

  });
   

        </script>
			<script type="text/javascript">
			jQuery(function($) {
				//initiate dataTables plugin
				var myTable = 
				$('#dynamic-table')
				
				.DataTable( {
					bAutoWidth: false,
					"aoColumns": [
					  { "bSortable": false },
					  null,null,null,null,null,null,null,
					  { "bSortable": false }
					],
					"aaSorting": [],
					
					
			
					select: {
						style: 'multi'
					}
			    } );
			
			
			})
		</script>
            <?php
			
             include_once('footer.php'); 
            ?>