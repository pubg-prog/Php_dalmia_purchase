<?php

require_once 'app/classes/config.php';
require_once 'app/classes/dbclass.php';
//require 'PHPMailerAutoload.php';
//require 'class.phpmailer.php';
$query="SELECT * FROM ts_home_setting WHERE id=1"; 
    $r_id = $db->fetchRow($query);
	$project_name     = trim($r_id["project_name"]);
	$project_title     = trim($r_id["project_title"]);
	$image     = trim($r_id["image"]);
$query_product="SELECT * FROM ts_coupon_points"; 
    $arr_data= $db->fetchResult($query_product);


//code for Cart
if(!empty($_GET["action"])) {
	
switch($_GET["action"]) {
	//code for adding product in cart
	case "add":
		if(!empty($_POST["quantity"])) {
			$pid=$_POST["pid"];
		
			//$result=mysqli_query($con,"SELECT * FROM ts_coupon_points WHERE id='$pid'");
			 $query_data="SELECT * FROM ts_coupon_points WHERE id='$pid'"; 
    $arrList = $db->fetchResult($query_data);
		
	          foreach($arrList as $productByCode){
			$itemArray = array($productByCode["id"]=>array('pid'=>$_POST["pid"], 'coupon_no'=>$productByCode["coupon_no"], 'quantity'=>$_POST["quantity"], 'coupon_price'=>$productByCode["coupon_amount"], 'coupon_points'=>$productByCode["coupon_points"]));
			
			if(!empty($_SESSION["cart_item"])) {
				if(in_array($productByCode["id"],array_keys($_SESSION["cart_item"]))) {
					foreach($_SESSION["cart_item"] as $k => $v) {
							if($productByCode["id"] == $k) {
								if(empty($_SESSION["cart_item"][$k]["quantity"])) {
									$_SESSION["cart_item"][$k]["quantity"] = 0;
								}
								$_SESSION["cart_item"][$k]["quantity"] += $_POST["quantity"];
								if(empty($_SESSION["cart_item"][$k]["coupon_price"])) {
									$_SESSION["cart_item"][$k]["coupon_price"] = 0;
								}
								$_SESSION["cart_item"][$k]["coupon_price"] += $productByCode["coupon_amount"];
							}
					}
				} else {
					$_SESSION["cart_item"] = array_merge($_SESSION["cart_item"],$itemArray);
				}
			}  else {
				$_SESSION["cart_item"] = $itemArray;
			}
		}
	}
	//print_r($itemArray); die;
	break;

	// code for removing product from cart
	case "remove":
		if(!empty($_SESSION["cart_item"])) {
			
			foreach($_SESSION["cart_item"] as $k => $v) {
				
					if($_GET["code"] == $k)
						//echo "Mukesh"; die;
						unset($_SESSION["cart_item"][$k]);				
					if(empty($_SESSION["cart_item"]))
						unset($_SESSION["cart_item"]);
			}
		}
	break;
	// code for if cart is empty
	case "empty":
		unset($_SESSION["cart_item"]);
	break;	
}
}
include("front_header.php");
?>
<div class="page-content">
<div class="row">
<img src="assets/images/banner-slider.jpg" width="100%" height="450px" alt="" />
</div>
</div>
	<div class="row">
									
									<?php foreach($arr_data as $values)
									{
										//echo "mukeshshshsh";
										
			
										?>
										
			
										<form method="post" action="index.php?action=add">
									<div class="col-xs-6 col-sm-3 pricing-box">
										<div class="widget-box widget-color-blue">
											<div class="widget-header">
												<h5 class="widget-title bigger lighter"><?php echo $values["coupon_for"];?></h5>
											</div>

											<div class="widget-body">
												<div class="widget-main">
													<ul class="list-unstyled spaced2">
														<li>
															<i class="ace-icon fa fa-check green"></i>
															<b>Coupon:</b> <?php echo $values["coupon_no"];?>
															<input type="hidden" name="coupon_no" value="<?php echo $values["coupon_no"];?>" />
															<input type="hidden" name="pid" value="<?php echo $values["id"];?>" />
															<input type="hidden" name="quantity" value="1" size="2" />
														</li>

														<li>
															<i class="ace-icon fa fa-check green"></i>
															<b>Coupon Points:</b> <?php echo $values["coupon_points"];?>
														</li>

														<li>
															<i class="ace-icon fa fa-check green"></i>
															
															<b>Coupon Price:Rs. </b><?php echo $values["coupon_amount"];?>
														</li>
														<li>
															<i class="ace-icon fa fa-check green"></i>
															<b>Transaction No: </b><?php echo $values["transaction_no"];?>
														</li>
														<li>
															<i class="ace-icon fa fa-check green"></i>
															<b>Status: </b><?php echo $values["coupon_status"];?>
														</li>

														<li>
															<i class="ace-icon fa fa-check green"></i>
															<b>Sold By: </b><?php echo $values["user_id"];?>
														</li>														
													</ul>

													<hr />
													<div class="price">Rs.
														<?php echo $values["coupon_amount"];?>
														<input type="hidden" name="coupon_amount" value="<?php echo $values["coupon_amount"];?>" />
													</div>
												</div>

												<div>
													<a href="#" class="btn btn-block btn-primary">
														<i class="ace-icon fa fa-shopping-cart bigger-110"></i>
														<input type="submit" value="Buy Now" class="btn btn-sm btn-primary" />
													</a>
												</div>
											</div>
										</div>
									</div>
									</form>
<?php
									}
									?>
									

									

									
								</div>
	<div class="wrapper fadeInDown">
  <div id="formContent">
  <div class="section-admin container-fluid">
            <div class="row admin text-center">
                <div class="col-md-12">
                    <div class="row">                 
                        
                        
                        <div class="hpanel">
                    <div class="panel-body">
                        <div class="widget-program-bg">
            <div class="container-fluid">
                <div class="row">
				<?php 
										$sr=1;
										foreach($arrData as $values)
									{
										
										?>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                        <div class="hpanel hbggreen responsive-mg-b-30">
                            <div class="panel-body">
                                <div class="text-center content-bg-pro">
                                    <h3><?php echo $values->coupon_name ;?></h3>
									
                                    <p class="text-big font-light">Coupon No:
                                       <?php echo $values->coupon_auto_no ;?>
                                    </p>
                                    <div   class="single-new-trend mg-t-40">
												 <img style="width:200px; height:200px; " src="<?php echo base_url(); ?>upload/<?php echo $values->coupon_photo ;?>" alt="" />
											</div>
											<?php echo form_open_multipart("Coupons/couponsmg");?>
											<input class="form-control" type="hidden" name="coupon_id" value="<?php  echo $values->id;?>" >
											<input class="form-control" type="hidden" name="coupon_no" value="<?php  echo $values->coupon_auto_no;?>">
											<input class="form-control" type="hidden" name="coupon_id" value="<?php  echo $values->id;?>" >
									<button  type="submit" class="btn btn-info btn-sm"> <h4>Bid Now</h4></button>	
 <?php echo form_close(); ?>									
                                </div>
                            </div>
                        </div>
						<table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Top Bidder Name</th>
                                                <th>Heighest Bider points</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <span class="text-success font-bold">Ram</span>
                                                </td>
                                                <td>90</td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <span class="text-success font-bold">Rahul</span>
                                                </td>
                                                <td>80</td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <span class="text-success font-bold">Mukesh</span>
                                                </td>
                                                <td>75</td>
                                            </tr>
											<tr><td>
                                                   
                                                </td>
                                                <td>View All</td></tr>
                                        </tbody>
                                    </table>
                    </div>
                    
                    <?php
									}
									?>
                    
						
                    </div>
					
                </div>
            </div>
        </div>
                    </div>
                </div>
                    </div>
					
                </div>
		<!--end the code-->
        <div class="row" style="padding-top:50px;">
            <div class="col-md-12 col-md-12 col-sm-12 col-xs-12 text-center">
                <p> <a href="#">Dalmia Money Coupon</a> All rights reserved.</p>
            </div>
        </div>
    </div>
 
    
    <!-- Login Form -->
  

    <!-- Remind Passowrd -->
   

  </div>
</div>
		

		<!-- basic scripts -->

		<!--[if !IE]> -->
		<script src="assets/js/jquery-2.1.4.min.js"></script>
		<script src="assets/js/jquery.validate.min.js"></script>
		<script>
		 function user_login(usrid,pswdid,msg){
         
         //return false;
         
        var new_user =  jQuery("#"+usrid).val();
        var user_pass =  jQuery("#"+pswdid).val();
        
          if((new_user == '') || (user_pass == '')){
               
               var message = 'Please fill in the field';
              $("."+msg).html(message);
              return false;
          }
         
    }
	
	 
	
	jQuery(function($) {
			 $(document).on('click', '.toolbar a[data-target]', function(e) {
				e.preventDefault();
				var target = $(this).data('target');
				$('.widget-box.visible').removeClass('visible');//hide others
				$(target).addClass('visible');//show target
			 });
			});
			
			
			
			//you don't need this, just used for changing background
			jQuery(function($) {
			 $('#btn-login-dark').on('click', function(e) {
				$('body').attr('class', 'login-layout');
				$('#id-text2').attr('class', 'white');
				$('#id-company-text').attr('class', 'blue');
				
				e.preventDefault();
			 });
			 $('#btn-login-light').on('click', function(e) {
				$('body').attr('class', 'login-layout light-login');
				$('#id-text2').attr('class', 'grey');
				$('#id-company-text').attr('class', 'blue');
				
				e.preventDefault();
			 });
			 $('#btn-login-blur').on('click', function(e) {
				$('body').attr('class', 'login-layout blur-login');
				$('#id-text2').attr('class', 'white');
				$('#id-company-text').attr('class', 'light-blue');
				
				e.preventDefault();
			 });
			 
			});
			
			 jQuery(function() {
  
    // Setup form validation on the #register-form element
    $("#frm1").validate({
    
        
        // Specify the validation rules
        rules: {
            
			uemail: {
                required: true,
                email: true
            }
			
         },
        
        // Specify the validation error messages
        messages: {
            uemail: "Please enter email id"
			
           },
        
        submitHandler: function(form) {
            form.submit();
        }
    });

  });
   
   
   
   
   
	
</script>

		
	</body>
</html>
