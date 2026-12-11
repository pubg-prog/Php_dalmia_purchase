<?php    
    include_once('header.php'); 
    include_once('left-sidebar.php'); 	
	$user_id = $_SESSION['user_id'];	
    $query="SELECT * FROM ts_home_setting WHERE id=1"; 
    $r_id = $db->fetchRow($query);
	$project_name     = trim($r_id["project_name"]);
	$project_title     = trim($r_id["project_title"]);
	$footer_content    = trim($r_id["footer_content"]);
	$image     = trim($r_id["image"]);
	//
	
	
	
	
	?>


			<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">					
					</div>
					<div class="page-content">
						<div class="ace-settings-container" id="ace-settings-container">
						</div><!-- /.ace-settings-container -->

						<div class="page-header">
							<h1>
							Dashboard								
							</h1>
						</div><!-- /.page-header -->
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
		new JsDatePick({
			useMode:2,
			target:"to_date_hide",
			dateFormat:"%Y-%m-%d"
			
		});
		new JsDatePick({
			useMode:2,
			target:"from_date_hide",
			dateFormat:"%Y-%m-%d"
			
		});
	};
</script>
						<div class="row">
							<div class="col-xs-12">
                            
								<!-- PAGE CONTENT BEGINS -->								
								<div class="row">
									<div class="col-xs-12" style="text-align:center;">
									 
									 <?php
									 if($user_type=="Broker")
									 {
									 
									  include_once('dashboard-broker.php');
									 }
									 else  if($user_type=="Agent")
									 {
										 include_once('dashboard-agent.php');
									 }
									 else  if($user_type=="Admin")
									 {
										 include_once('dashboard-admin.php');
									 }
									 ?>
									 
									 
									 
									</div>
								</div>
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.page-content -->
				</div>
			</div><!-- /.main-content -->
			 <script src="assets/js/jquery-2.1.4.min.js"></script>
			<?php
             include_once('footer.php'); 
            ?>
	