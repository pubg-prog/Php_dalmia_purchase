<?php    
	
   
    include_once('header.php'); 
    include_once('left-sidebar.php'); 
	$from_date 	   = $_REQUEST['from_date'];
	if($from_date!=""){
	$from_date_qur = "AND date >='".$from_date."'";	
	}
	$to_date = $_REQUEST['to_date'];
	$to_date_new= date("Y-m-d", strtotime($to_date . " +24 hours"));
	if($to_date_new!=""){
	$to_date_qur = "AND date <'".$to_date_new."'";	
	}
	$emp_type 	   = $_REQUEST['emp_type'];
	if($emp_type!=""){
	$emp_type_qur = "AND ts_employee.emp_type ='".$emp_type."'";
		
	}
	 if($user_type=="Admin")
	 {
		$query_user_list="SELECT  * FROM ts_employee WHERE 1 ORDER BY date_of_joining DESC";
	 }
	 else if($user_type=="Broker")
	 {
		$query_user_list="SELECT  * FROM ts_employee WHERE emp_no='".$user_id."' ORDER BY date_of_joining DESC";
	 }
		$r_user_list = $db->fetchResult($query_user_list);
	  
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
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="#">Home</a>
							</li>

							
							<li class="active">All User Details</li>
						</ul><!-- /.breadcrumb -->

						
					</div>

					<div class="page-content">
						
						<div class="page-header">
							<h1>
							All User Details
								
							</h1>
							
						</div><!-- /.page-header -->
						
								
								<div class="row">
									<div class="col-xs-12">
									
										<?php if(isset($_SESSION['sess_mess'])){ ?>

										<div class="col-md-offset-3 col-md-9">


										<span class="msg"> <?php 
										echo $_SESSION['sess_mess']; ?>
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
														<th>User Id</th>
														<th>Password</th>
														<th>Email Id</th>
														<!--<th>Father Name</th>-->
														<th>Mobile No</th>
														
														<th>User Type</th>
														<th>Joining Date</th>
														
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
															<?php echo ucwords($value['name']);?>
														</td>	
														
														<td>
															<?php echo ucwords($value['user_name']); ?>
														</td>
														<td>
															<?php echo ucwords($value['password']); ?>
														</td>
														
														<td>
															<?php echo ucwords($value['email']); ?>
														</td>
														<!--<td>
															<?php echo ucwords($value['father_name']); ?>
														</td>-->
														<td>
															<?php echo ucwords($value['mobile_no']); ?>
														</td>
														
														<td>
															<?php echo ucwords($value['emp_type']); ?>
														</td>
														<td>
															<?php echo ucwords($value['date_of_joining']); ?>
														</td>
														
														<td>
															<div class="hidden-sm hidden-xs action-buttons">
																
																<a class="green" href="emp_add.php?id=<?php echo md5($value['id']);?>">
																	<i class="ace-icon fa fa-pencil bigger-130"></i>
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