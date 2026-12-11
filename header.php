<!DOCTYPE html>
<html lang="en">
	<head>
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		<meta charset="utf-8" />
		
		<meta name="description" content="overview &amp; stats" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

		<!-- bootstrap & fontawesome -->
		<link rel="stylesheet" href="assets/css/bootstrap.min.css" />
		<link rel="stylesheet" href="assets/font-awesome/4.5.0/css/font-awesome.min.css" />

		<!-- page specific plugin styles -->

		<!-- text fonts -->
		<link rel="stylesheet" href="assets/css/fonts.googleapis.com.css" />

		<!-- ace styles -->
		<link rel="stylesheet" href="assets/css/ace.min.css" class="ace-main-stylesheet" id="main-ace-style" />

		<!--[if lte IE 9]>
			<link rel="stylesheet" href="assets/css/ace-part2.min.css" class="ace-main-stylesheet" />
		<![endif]-->
		<link rel="stylesheet" href="assets/css/ace-skins.min.css" />
		<link rel="stylesheet" href="assets/css/ace-rtl.min.css" />
		<link rel="stylesheet" href="assets/css/style.css" />		
		<script src="assets/js/ace-extra.min.js"></script>

	</head>
	<?php
	
   require_once 'app/classes/config.php';
   require_once 'app/classes/dbclass.php';
    $query="SELECT * FROM ts_home_setting WHERE id=1"; 
    $r_id = $db->fetchRow($query);
	$project_name     = trim($r_id["project_name"]);
	$project_title     = trim($r_id["project_title"]);
	$footer_content    = trim($r_id["footer_content"]);
	$image     = trim($r_id["image"]);
	if(!isset($_SESSION['user_name'])){
	header("location: index.php"); 
	}
	$user_id = $_SESSION['user_id'];
	$query="SELECT * FROM ts_employee WHERE id='".$user_id."'"; 
  $r_user_id = $db->fetchRow($query);	
  $user_type = $r_user_id['emp_type'];
  if($user_type=="Broker")
  {
	$query_total_points="SELECT id,total_points FROM ts_coupon_points WHERE payment_status='paid' and coupon_status='open' and coupon_type='buy' and coupon_buyer_id='".$user_id."' and user_id='".$_SESSION['user_name']."' ORDER BY id DESC limit 1";
  }
  else if($user_type=="Agent")
  {
	  $query_total_points="SELECT id,total_points FROM ts_coupon_points WHERE payment_status='paid' and coupon_type='sale' and coupon_status='open' and coupon_saler_id='".$user_id."' and user_id='".$_SESSION['user_name']."' ORDER BY id DESC limit 1";
  }
	$r_total_points = $db->fetchRow($query_total_points);
	$total_coupon_points=$r_total_points['total_points'];
	
	
	//die;
	//$r_agent_wallet_points = $db->fetchRow($agent_wallet_points);
	//$agent_wallet_coupon_points=$r_agent_wallet_points['total_points'];
	//generate auto transaction no......
	$query_trans_no="SELECT id FROM ts_coupon_points WHERE 1 ORDER BY id DESC limit 1";
	$query_trans_row = $db->fetchRow($query_trans_no);
	$trans_row_values=10000+$query_trans_row['id'];
	//end code
   ?>
   <title><?php echo $project_title; ?></title>

	<body class="no-skin">
		<div id="navbar" class="navbar navbar-default ace-save-state" style="text-align:center; background=#FF9C03; !important">
			<div class="navbar-container ace-save-state" id="navbar-container">
				<button type="button" class="navbar-toggle menu-toggler pull-left" id="menu-toggler" data-target="#sidebar">
					<span class="sr-only">Toggle sidebar</span>

					<span class="icon-bar"></span>

					<span class="icon-bar"></span>

					<span class="icon-bar"></span>
				</button>

				<div class="navbar-header pull-left">
					<a href="index.php" class="navbar-brand">
						<small>
							<img src="upload/<?php echo $image; ?>" style="width:150px; height:120px;" title="<?php echo $project_title; ?>">
						</small>
					</a>
					
				</div>
				<div class="navbar-header" style="display:inline-block; float:none; color:#ffffff; margin-top:40px;">
					<b style="font-size:15px;"><h1><?php echo $project_title; ?></h1><br></b>
					
				</div>

				<div class="navbar-buttons navbar-header pull-right" role="navigation" style=" margin-top:40px;">
					<ul class="nav ace-nav">
						
<li>
									<a href="app/action/logout.php">
										<i class="ace-icon fa fa-list"></i>
										wallet:<?php echo $total_coupon_points;?>
									</a>
								</li>
						
						
						<li class="light-blue dropdown-modal">
						
							<a data-toggle="dropdown" href="#" class="dropdown-toggle">
								
								<span class="user-info">
									<small>Welcome,</small>
									<?php echo $_SESSION['user_name'];?>
								</span>

								<i class="ace-icon fa fa-caret-down"></i>
							</a>

							<ul class="user-menu dropdown-menu-right dropdown-menu dropdown-yellow dropdown-caret dropdown-close">
								
								<!--<li>
									<a href="edit-profile.php">
										<i class="ace-icon fa fa-user"></i>
										Profile
									</a>
								</li>-->

								<li class="divider"></li>

								<li>
									<a href="app/action/logout.php">
										<i class="ace-icon fa fa-power-off"></i>
										Logout
									</a>
								</li>
							</ul>
						</li>
					</ul>
				</div>
			</div><!-- /.navbar-container -->
		</div>

		<div class="main-container ace-save-state" id="main-container">
			<script type="text/javascript">
				try{ace.settings.loadState('main-container')}catch(e){}
			</script>