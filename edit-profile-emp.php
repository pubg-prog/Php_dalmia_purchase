<?php    
	
   
    include_once('header.php'); 
    include_once('left-sidebar-emp.php'); 
	 $user_id = $_SESSION['user_id']; 
	
	
    $query="SELECT * FROM ts_supervisor WHERE id='".$user_id."'"; 
    $r_id = $db->fetchRow($query);
	
	$user_type         	= trim($r_id["user_type"]);
	$first_name         = trim($r_id["first_name"]);
	$last_name          = trim($r_id["last_name"]);
	$phone_no			= trim($r_id["phone_no"]);
	$email_id			= trim($r_id["email_id"]);
	
	$user_name         	= trim($r_id["user_name"]);
	$employee_id        = trim($r_id["employee_id"]);
	$card_id          	= trim($r_id["card_id"]);
	$role				= trim($r_id["role"]);
	$date_joining		= trim($r_id["date_joining"]);
	$address			= trim($r_id["address"]);
	
	
	
	
	
?>

			<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="#">Home</a>
							</li>

							<li>
								<a href="#">View Profile</a>
							</li>
							
						</ul><!-- /.breadcrumb -->

						
					</div>

					<div class="page-content">
						<div class="ace-settings-container" id="ace-settings-container">
						
						</div><!-- /.ace-settings-container -->

						<div class="page-header">
							<h1>
								View Profile
								
							</h1>
							
						</div><!-- /.page-header -->

						<div class="row">
						
							<div class="col-xs-12">
							
								<!-- PAGE CONTENT BEGINS -->
								<?php if(isset($_SESSION['sess_mess'])){ ?>
						 
										<div class="col-md-offset-3 col-md-9">
                        
                             
<span class="msg"> <?php if(isset($_SESSION['sess_mess'])){
                                               echo $_SESSION['sess_mess'];
                                               
                                               
                                           } ?>
                            </span>
                        </div>
						<?php } ?><br><br>
						
								 <form class="form-horizontal" role="form" id="department-form" action="" method="post">
									
									<div class="form-group">
									<table cellspacing="20" cellpadding="2" class="col-md-offset-3 col-md-6">
									<tr>
									<td> <b>User Id</b> : </td><td><?php echo $user_name; ?></td>
									
									<td> <b>Employee Id</b> :</td><td> <?php echo $employee_id; ?></td>
									</tr>
									<tr><td>&nbsp;</td></tr>
									<tr>
									<td> <b>Card Id</b> : </td><td><?php echo $card_id; ?></td>
									
									<td> <b>First Name</b> :</td><td> <?php echo $first_name; ?></td>
									</tr>
									<tr><td>&nbsp;</td></tr>
									<tr>
									<td> <b>Last Name</b> : </td><td><?php echo $last_name; ?></td>
									
									<td> <b>Role</b> :</td><td> <?php echo $role; ?></td>
									
									</tr>
									<tr><td>&nbsp;</td></tr>
									<tr>
									<td> <b>Date of joining</b> : </td><td><?php echo $date_joining; ?></td>
									
									<td> <b>Email Id</b> :</td><td> <?php echo $email_id; ?></td>
									
									</tr>
									<tr><td>&nbsp;</td></tr>
									<tr>
									<td> <b>Mobile No</b> : </td><td><?php echo $phone_no; ?></td>
									
									<td> <b>Address</b> :</td><td> <?php echo $address; ?></td>
									
									</tr>
									</table>
									</div>
									
								

										
								
								</form>


							
							</div><!-- /.col -->
						</div><!-- /.row -->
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
    $("#department-form").validate({
    
        
        // Specify the validation rules
        rules: {
            first_name: "required",
			last_name: "required",
			user_name: "required",
			mobile_no: "required"
			
			
         },
        
        // Specify the validation error messages
        messages: {
            first_name: "Please enter first name",
			last_name: "Please enter last name",
			user_name: "Please enter user name",
			mobile_no: "Please enter mobile no"
           },
        
        submitHandler: function(form) {
            form.submit();
        }
    });

  });
   

        </script>

			<?php
			
             include_once('footer.php'); 
            ?>