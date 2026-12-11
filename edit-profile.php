<?php    
	
   
    include_once('header.php'); 
    include_once('left-sidebar.php'); 
	 $user_id = $_SESSION['user_id']; 
	if(isset($_POST['submit']))
    {
			
	$first_name    =  trim(addslashes($_POST["first_name"]));
	$last_name    =  trim(addslashes($_POST["last_name"]));
	
	$user_name    =  trim(addslashes($_POST["user_name"]));
	$mobile_no    =  trim(addslashes($_POST["mobile_no"]));
	
	
	$post_array = array(
       
	   'first_name' => $first_name,
	   'last_name' => $last_name,
	   'user_name' => $user_name,
	   'mob_no' => $mobile_no,
	   
	   );
    $where = array('id'=>$user_id);
	$result = $db->update_query('ts_user_login', $post_array, $where, $exc);
	$_SESSION['sess_mess']="Record updated successfully";

    }
   
	
    $query="SELECT * FROM ts_user_login WHERE id='".$user_id."'"; 
    $r_id = $db->fetchRow($query);
	
	$first_name         = trim($r_id["first_name"]);
	$last_name         = trim($r_id["last_name"]);
	$user_name          = trim($r_id["user_name"]);
	$mobile_no			= trim($r_id["mob_no"]);
	$email_id			= trim($r_id["email_id"]);
	
	
	
	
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
								<a href="#">Edit Profile</a>
							</li>
							
						</ul><!-- /.breadcrumb -->

						
					</div>

					<div class="page-content">
						<div class="ace-settings-container" id="ace-settings-container">
						
						</div><!-- /.ace-settings-container -->

						<div class="page-header">
							<h1>
								Edit Profile
								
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
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> First Name <font color="red">*</font></label>

										<div class="col-sm-9">
											<input type="text" name= "first_name" id="first_name" value="<?php echo $first_name; ?>" placeholder="First Name" class="col-xs-10 col-sm-5" />
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Last Name <font color="red">*</font></label>

										<div class="col-sm-9">
											<input type="text" name= "last_name" id="last_name" value="<?php echo $last_name; ?>" placeholder="Last Name" class="col-xs-10 col-sm-5" />
										</div>
									</div>

									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> User Name <font color="red">*</font></label>

										<div class="col-sm-9">
											<input type="text" name="user_name" id="user_name" value="<?php echo $user_name; ?>" placeholder="User Name" class="col-xs-10 col-sm-5" />
										</div>
									</div>

									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Mobile No <font color="red">*</font></label>

										<div class="col-sm-9">
											<input type="text" name= "mobile_no" id="mobile_no" value="<?php echo $mobile_no; ?>"  placeholder="Mobile No" class="col-xs-10 col-sm-5" />
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Email Id <font color="red">*</font></label>

										<div class="col-sm-9">
											<input type="text" name= "email_id" id="email_id" value="<?php echo $email_id; ?>"  placeholder="Email Id" class="col-xs-10 col-sm-5" readonly />
										</div>
									</div>
									



									<div class="clearfix form-actions">
										<div class="col-md-offset-3 col-md-9">
											
											<button type="submit" name="submit"  id="department_submit_id" class="btn btn-info">
											<i class="ace-icon fa fa-check bigger-110"></i>
											Submit
											</button>

											&nbsp; &nbsp; &nbsp;
											<button class="btn" type="reset">
												<i class="ace-icon fa fa-undo bigger-110"></i>
												Reset
											</button>
										</div>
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