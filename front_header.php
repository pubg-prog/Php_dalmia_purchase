
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		<meta charset="utf-8" />
		<title><?php echo $project_title; ?></title>

		<meta name="description" content="User login page" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

		<!-- bootstrap & fontawesome -->
		<link rel="stylesheet" href="assets/css/bootstrap.min.css" />
		<link rel="stylesheet" href="assets/font-awesome/4.5.0/css/font-awesome.min.css" />

		<!-- text fonts -->
		<link rel="stylesheet" href="assets/css/fonts.googleapis.com.css" />

		<!-- ace styles -->
		<link rel="stylesheet" href="assets/css/ace.min.css" />

		<!--[if lte IE 9]>
			<link rel="stylesheet" href="assets/css/ace-part2.min.css" />
		<![endif]-->
		<link rel="stylesheet" href="assets/css/ace-rtl.min.css" />
		<link href="assets/css/style.css" rel="stylesheet" />

	</head>

<body class="no-skin" >
	<div id="navbar" class="navbar navbar-default ace-save-state" style="padding-top:10px;">
			<div class="navbar-container ace-save-state" id="navbar-container">
				<button type="button" class="navbar-toggle menu-toggler pull-left" id="menu-toggler" data-target="#sidebar">
					<span class="sr-only">Toggle sidebar</span>

					<span class="icon-bar"></span>

					<span class="icon-bar"></span>

					<span class="icon-bar"></span>
				</button>

				<div class="navbar-header pull-left">
					<a href="index.html" class="navbar-brand">
						<small>
							<i class="fa fa-leaf"></i>
							Dalmia Money Coupons
						</small>
					</a>
				</div>
				<div class="navbar-buttons navbar-header pull-right" role="navigation"><span>	<?php if($send_msg!=""){?>
												<i class="ace-icon fa fa-coffee green"><?php echo $send_msg; ?></i>
											<?php } ?>
											<span class="pwd_msg"><?php if(isset($_REQUEST['msg'])){

												echo $_REQUEST['msg'];
												}  ?></span>	</span>
					<ul class="nav ace-nav">
						<li>
      <form  action="app/action/user-login.php" method="post">    
	  <input type="text" name="user_name" id="user_name" class="fadeIn second" placeholder="User Name" />
	  <input type="password" name="password" id="password" class="fadeIn third" placeholder="Password" />        
	  <input type="submit" name="users_login" class="btn btn-sm btn-primary fadeIn fourth" value="Login" onclick="return user_login('user_name','password','pwd_msg');" />	 
    </form>

					
						</li>					

						<li>
							<a  href="#">
								
								New Register
							</a>							
						</li>
					</ul>
				</div>
			</div><!-- /.navbar-container -->
		</div>
		 <?php 
	  //unset($_SESSION["cart_item"]);
	 // echo "<pre>";
	  //print_r($_SESSION["cart_item"]);
	  //echo "</pre>";
	  ?>
		<!-- Navbar -->
<nav class="navbar navbar-default">
  <div class="container-fluid" style="padding-left:300px;">    
    <ul class="nav navbar-nav">
      <li ><a href="index.php">Home</a></li>
      <li><a href="#">About Us</a></li>
      <li><a href="#">How To Redeem</a></li>
	  <li><a href="wallet-cart.php">Your Wallet
	  </a></li>
      <li><a href="#">Contact Us</a></li>
    </ul>
  </div>
</nav>
<!-- Navbar -->