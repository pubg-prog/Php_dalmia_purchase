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
	
	if($_REQUEST['id']=="" && isset($_POST['submit']))
    {
	$emp_no 				= trim($_POST['emp_no']); 
	$first_name 			= trim($_POST['first_name']); 	
	$emp_user_name			= trim($_POST['emp_user_name']);
	$user_password 				= trim($_POST['user_password']); 
	$last_name 			    = trim($_POST['last_name']); 
	$name 					= $first_name.' '.$last_name; 
	$father_name 			= trim($_POST['father_name']); 
	$mobile_no 				= trim($_POST['mobile_no']); 
	$email 					= trim($_POST['email']); 
	$emp_type 				= trim($_POST['emp_type']); 
	$date_of_joining 		= trim($_POST['date_of_joining']); 
	$date_of_relieving 		= trim($_POST['date_of_relieving']); 
	
	
	
	$post_array = array(
       'emp_no' => $emp_no,
	   'user_name' => $emp_user_name,
       'password' => $user_password,
	   'name' => $name,
	   'father_name' => $father_name,
	   'mobile_no' => $mobile_no,
       'email' => $email,
	   'emp_type' => $emp_type,
	   'date_of_joining' => $date_of_joining,
	   'emp_status' => '1'
	   );	
	$result = $db->insert_query('ts_employee', $post_array, '');
	
	$_SESSION['sess_mess']="user inserted successfully";
     echo ("<SCRIPT LANGUAGE='JavaScript'>    
    window.location.href='emp_list.php';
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
   alert(usercounter);
   var first_name = $('#first_name').val();
   var dddd = '_';
   var user_name =  usercounter + dddd + first_name;
   $('#emp_user_name').val(user_name);
}


</script>   

    
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="#">Home</a>
							</li>

							<li>
								<a href="#">Create New User</a>
							</li>
							
						</ul><!-- /.breadcrumb -->

						
					</div>

					<div class="page-content">
						<div class="ace-settings-container" id="ace-settings-container">
						
						</div><!-- /.ace-settings-container -->

						
						<div class="row">						
							<div class="col-xs-12">
							
							<form class="form-horizontal" role="form" id="department-form" action="" method="post" enctype="multipart/form-data">
								
									<input type="hidden" name="empid" id="counter" value="<?php echo $empid; ?>">
									<input type="hidden" name="counter" id="usercounter" value="<?php echo $emp_count; ?>">
									<input type="hidden" name= "emp_no" id="emp_no" value="<?php echo $user_id; ?>"/>
									
									
									
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> First Name <font color="red">*</font></label>

										<div class="col-sm-9">
								<input type="text" name= "first_name" id="first_name" value="<?php echo $first_name; ?>"  placeholder="First Name" class="col-xs-10 col-sm-5"  onblur="myFunction('counter', 'first_name');" />
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Last Name </label>

										<div class="col-sm-9">
											<input type="text" name= "last_name" id="last_name" value="<?php echo $last_name; ?>"  placeholder="Last Name" class="col-xs-10 col-sm-5" />
										</div>
									</div>
									<?php
									if($_REQUEST['id']==""){
									?>
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1">  User Id<font color="red">*</font></label>

										<div class="col-sm-9">
											<input type="text" name= "emp_user_name" id="emp_user_name"  placeholder="User Name" class="col-xs-10 col-sm-5" readonly/>
										</div>
									</div>
									<?php } ?>
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Passsword </label>

										<div class="col-sm-9">
											<input type="text" name= "user_password" id="user_password" value="<?php echo $password; ?>"  placeholder="Enter Password" class="col-xs-10 col-sm-5" />
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Father Name </label>

										<div class="col-sm-9">
											<input type="text" name= "father_name" id="father_name" value="<?php echo $father_name; ?>"  placeholder="Father Name" class="col-xs-10 col-sm-5" />
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Mobile No <font color="red">*</font></label>

										<div class="col-sm-9">
											<input type="text" name= "mobile_no" id="mobile_no" value="<?php echo $mobile_no; ?>"  placeholder="Mobile No" class="col-xs-10 col-sm-5" />
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Email <font color="red">*</font> </label>

										<div class="col-sm-9">
											<input type="text" name= "email" id="email" value="<?php echo $email; ?>"  placeholder="Email" class="col-xs-10 col-sm-5" />
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> User Type <font color="red">*</font></label>

										<div class="col-sm-9">
									   <select name="emp_type" id="emp_type" class="col-sm-5">
									   <option value="">--User Type--</option>
									   <option value='Agent' <?php if($emp_type=='Agent'){?> selected <?php } ?>> Agent </option>
									   <option value='Admin' <?php if($emp_type=='Admin'){?> selected <?php } ?>> Admin </option>
									   <option value='Broker' <?php if($emp_type=='Broker'){?> selected <?php } ?>> Broker </option>
									   
	
									  
									   </select>
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Date of Joining <font color="red">*</font></label>

										<div class="col-sm-9">
											<input type="text" name= "date_of_joining" id="date_of_joining" value="<?php echo $date_of_joining; ?>"  placeholder="Date of Joining" class="col-xs-10 col-sm-5" />
										</div>
									</div>
									

									<div class="clearfix">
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
			
			
			emp_user_name: "required",
			
			first_name: "required",
			
			
			mobile_no: {
			required: true,
			number: true,
			minlength: 10,
			maxlength: 10
            },
			email: "required",
			emp_type: "required",
			date_of_joining: "required"
         },
        
        // Specify the validation error messages
        messages: {
			
			
			emp_user_name: "Please Enter user name",
			
			first_name: "Please Enter first name",
			
			mobile_no: "Please Enter mobile no",
			email: "Please Enter email id",
			emp_type: "Please Enter emp type",
			date_of_joining: "Please Enter date of joining"
					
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