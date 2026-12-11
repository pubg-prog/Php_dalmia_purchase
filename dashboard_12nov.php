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
	if(isset($_POST['submitsearch']))
	{
	echo $from_date 	   = $_REQUEST['from_date'];
	echo $to_date 	   = $_REQUEST['to_date'];
	
	if($from_date!=""){
	$from_date_qur = "AND a.start_date >='".$from_date."'";	
	}
	
	$to_date_new= date("Y-m-d", strtotime($to_date . " +24 hours"));
	if($to_date_new!=""){
	$to_date_qur = "AND a.start_date<'".$to_date_new."'";	
	}
	}
	///
	
	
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
                            <form name="frm1" id="frm1" method="POST">
							   <table class="table table-bordered table-hover">
							   <tr><td>From Date</td><td><input type="text" name="from_date" value="<?php echo $from_date; ?>" id="from_date"></td><td>To Date</td><td><input type="text" name="to_date" value="<?php echo $to_date;?>" id="to_date"></td>
							    
							  <td colspan="2"><input class="btn btn-primary btn-xs" type="submit" name="submitsearch" id="submit" onclick="this.form.action='dashboard.php'" value="Search">
										<!--<input class="btn btn-primary btn-xs" type="submit" name="downloadexcelf" id="submit"  onclick="this.form.action='export_filter_sms_summary.php'" value="Download">-->
                                        <!--<input class="btn btn-primary btn-xs" type="submit" name="downloadexcelf" id="submit"  onclick="this.form.action='pdflib/func/sms_pdf.php'" value="PDF Download">-->	
										</td>
								</tr>   
								</table>
							 </form>
								<!-- PAGE CONTENT BEGINS -->								
								<div class="row">
									<div class="col-xs-12" style="text-align:center;">
									 <table id="dynamic-table" class="table table-striped table-bordered table-hover">
												<thead>
													<tr>
														<th> S. No</th>
														<th>Metric</th>
														<th>Baseline Metric</th>
														<th>Actual Score</th>
														<th>Deviation Score</th>											
														
                                                        </tr>
                                                        </thead>
                                                        <tr><td align="left">A.</td><td align="left">Availability</td><td>35</td><td><a href="availability-score.php" title="Availability Score">27</a></td><td>8</td></tr>
                                                         <tr><td align="left">B.</td><td align="left">Performance</td><td>30</a></td>
                                                         <?php
														 //$performanceArray=$db->performanceCallHeardPerday($from_date,$to_date);
														 //$coord_array = serialize(coord_array);
														 $str = serialize($performanceArray);
                                                           $strenc = urlencode($str);
														 ?>
                                                         <td><a href="performance-score.php?values=<?php echo $strenc;?>" title="Performance Score"> <?php //$performanceArray=$db->performanceCallHeardPerday($from_date,$to_date);
														 //print_r($performanceArray);
														 //echo $performanceArray[3];
														 ?></a></td><td>
														</td></tr>
                                                          <tr><td align="left">C.</td><td align="left">Key call centre parameters</td><td>15</td><td><a href="#" onclick="this.form.action='key-call-centre-score.php?values=20'" title="Key Call Centre Score">
														  <?php 
											$average_call_handling = $db->average_call_handling($from_date, $to_date);
											print_r($average_call_handling);			  
											//$average_occupancy =  $db->occupancy($from_date, $to_date);
											//print_r($average_occupancy);
														  ?>
														  </a></td><td>1</td></tr>
<tr><td align="left">D.</td><td  align="left">MCTFC Environment</td><td>20</td><td><a href="mctfc-environment-score.php" title="MCTFC Environment Score">19</a></td><td>1</td></tr>
                                                         <tr>
														<td>Total</td>
														<td></td>
														<td><b>100</b></td>
														<td><a href="overall-score-summary.php" title="Overall Score Summary"><b>87</b></td>
														<td><b>13</b></td>														
                                                        </tr>
                                    </table>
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
	