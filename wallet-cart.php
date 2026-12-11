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


include("front_header.php");
?>
<div class="page-content">
	<div class="row">
									
<div class="col-xs-12">
<div class="txt-heading">Total Coupon Cart</div>

<a id="btnEmpty" href="index.php?action=empty">Empty your coupon cart</a>
<?php
if(isset($_SESSION["cart_item"])){
    $total_quantity = 0;
    $total_price = 0;
?>	
<table id="simple-table" class="table  table-bordered table-hover">
<tbody>
<tr>
<th style="text-align:left;">Coupon No</th>
<th style="text-align:left;">Coupon Points</th>
<th style="text-align:right;" width="5%">Coupon Quantity</th>
<th style="text-align:right;" width="10%">Coupon Price</th>
<th style="text-align:center;" width="5%">Action</th>
</tr>	
<?php		
    foreach ($_SESSION["cart_item"] as $item){
        //$item_price = $item["quantity"]*$item["price"];
		?>
				<tr>
				<td><?php echo $item["coupon_no"]; ?></td>
				<td><?php echo $item["coupon_points"]; ?></td>
				<td style="text-align:right;"><?php echo $item["quantity"]; ?></td>
				<td  style="text-align:right;"><?php echo "Rs ".$item["coupon_price"]; ?></td>
				
				<td style="text-align:center;"><a href="index.php?action=remove&code=<?php echo $item["pid"]; ?>" class="btnRemoveAction"><i class="ace-icon fa fa-times red fa-2x"></i></a></td>
				</tr>
				<?php
				$total_quantity += $item["quantity"];
				$total_price += $item["coupon_price"];
		}
		?>

<tr border="0">
<td colspan="2" align="right">Total:</td>
<td align="right"><?php echo $total_quantity; ?></td>
<td align="right"><strong><?php echo "Rs ".number_format($total_price, 2); ?></strong></td>
<td></td>
</tr>

</tbody>
</table>
	<div class="row">
									
<div class="col-xs-12" align="right">
<button  type="submit" class="btn btn-info btn-sm"> <h4>Pay Now</h4></button>
</div>
</div>
  <?php
} else {
?>
<div class="no-records">Your wallet cart is empty please buy your points.</div>
<?php 
}
?>
</div>
									

									

									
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
                <p> <a href="#">Coupon Auction</a> All rights reserved.</p>
            </div>
        </div>
    </div>
 
    
    <!-- Login Form -->
  

    <!-- Remind Passowrd -->
   

  </div>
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
