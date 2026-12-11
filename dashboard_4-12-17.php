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
	$from_date 	   = $_REQUEST['from_date'];
	$to_date 	   = $_REQUEST['to_date'];
	if(isset($_POST['submitsearch'])|| $_REQUEST['back']=='back')
	{
	 
	
	/*else
	{
	$from_date 	   ="2017-03-10";
	$to_date 	   ="2017-06-09";
	}*/

	///
				$availabilityManpower = $db->availabilitymanpower($from_date, $to_date); 
				//print_r($availabilityManpower);
				$applicationUptime=0;
				$availabilityScore= $availabilityManpower['avmanmetricScore']+$applicationUptime;
				$strAvailability = serialize($availabilityManpower);
				$strAvailabilityUrl = urlencode($strAvailability);
				$average_call_handling = $db->average_call_handling($from_date, $to_date);                                                               
				$average_occupancy =  $db->occupancy($from_date, $to_date);
				//print_r($average_occupancy);
				$keycallActualScore=$average_call_handling['acpointaht']+$average_occupancy['ocpointoccupancy'];
				$keyCallMergeArray=array_merge($average_call_handling,$average_occupancy);
				//print_r($average_call_handling);
				$strkeyCallencrip = serialize($keyCallMergeArray);
				$strKeyUrl = urlencode($strkeyCallencrip);
				$feedbacksmsArray=$db->smsFeedbackOnCall($from_date,$to_date);
				//print_r($feedbacksmsArray);
				//end the feedback sms
				//performance section......
				$performanceArray=$db->performanceCallHeardPerday($from_date,$to_date);
				//$coord_array = serialize(coord_array);											 
				$qaulityScoreArray=$db->performanceCallQualityScore($from_date,$to_date);
				//print_r($qaulityScoreArray);
				
				$performanceAllValues=array_merge($feedbacksmsArray,$performanceArray,$qaulityScoreArray);
				//print_r($performanceAllValues);
				
$totalActualScore= $performanceAllValues['fbmetricScore']+$performanceAllValues['metricScore']+$performanceAllValues['qmetricScore']+$performanceAllValues['qinbounmetricScore'];
				//echo $totalActualScore;
				$strPerformance = serialize($performanceAllValues);
				$strPerformanceUrl = urlencode($strPerformance);
				$environmentArray=$db->MCTFCEnvironmentScore($from_date,$to_date);
				//$coord_array = serialize(coord_array);
				$environmentActualScore=$environmentArray['mcmetricScore'];
				$strEnvironment = serialize($environmentArray);
				$strEnvironmentValue = urlencode($strEnvironment);
				$finalActualScore=$availabilityScore+$keycallActualScore+$totalActualScore+$environmentActualScore;
				$allValueArrayMerge=array_merge($availabilityManpower,$feedbacksmsArray,$performanceArray,$qaulityScoreArray,$average_call_handling,$average_occupancy,$environmentArray);
				$strAllValueArray = serialize($allValueArrayMerge);
				$strAllValueArrayUrl = urlencode($strAllValueArray);
				$allParameterScoreArray=array(
				"availabilityActualScore"=>$availabilityScore,
				"keycallActualScore"=>$keycallActualScore,
				"performanceActualScore"=>$totalActualScore,
				"performanceActualScore"=>$totalActualScore,
				"environmentActualScore"=>$environmentActualScore,
				"finalActualScore"=>$finalActualScore,
				"mcfromDate"=>$from_date,
				"mctoDate"=>$to_date
		         );
				 $strAllParameterArray = serialize($allParameterScoreArray);
				$strAllParameterArrayUrl = urlencode($strAllParameterArray);
	}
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
                           <button class="btn btn-primary btn-xs" type="submit" name="downloadpdf" id="submit"  onclick="this.form.action='pdflib/func/dashboard_summary_download.php?values=<?php echo $strAllParameterArrayUrl;?>'"> <i class="fa fa-download"></i>
        Download</button>
										<!--<input class="btn btn-primary btn-xs" type="submit" name="downloadexcelf" id="submit"  onclick="this.form.action='export_filter_sms_summary.php'" value="Download">-->
                                        <!--<inpun bt class="btn btn-primary btn-xs" type="submit" name="downloadexcelf" id="submit"  onclick="this.form.action='pdflib/func/sms_pdf.php'" value="PDF Download">-->	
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
														<!--<th>Deviation Score</th>-->												
                                                        </tr>
                                                        </thead>
                                                        <tr><td align="left">A.</td><td align="left">Availability</td><td>35</td><td><a href="availability-score.php?values=<?php echo $strAvailabilityUrl;?>" title="Availability Score"><?php echo $availabilityScore;?></a></td></tr>
                                                         <tr><td align="left">B.</td><td align="left">Performance</td>																						
                                                         <td>30</td>                                                       
                                                         <td><a href="performance-score.php?values=<?php echo $strPerformanceUrl;?>" title="Performance Score"> <?php //$performanceArray=$db->performanceCallHeardPerday($from_date,$to_date);
														 //print_r($performanceArray);
														 echo $totalActualScore;
														 ?></a></td></tr>
                                                          <tr><td align="left">C.</td><td align="left">Key call centre parameters</td><td>15</td><td><a href="key-call-centre-score.php?values=<?php echo $strKeyUrl;?>" title="Key Call Centre Score"><?php echo $keycallActualScore;?></a></td></tr>
<tr><td align="left">D.</td><td  align="left">MCTFC Environment</td><td>20</td><td><a href="mctfc-environment-score.php?values=<?php echo $strEnvironmentValue;?>" title="MCTFC Environment Score"><?php echo  $environmentArray['mcmetricScore'];?></a></td></tr>
                                                       
                                                        <tr><td>Total</td><td></td><td><b>100</b></td><td><a href="overall-score-summary.php?values=<?php echo $strAllValueArrayUrl;?>" title="Overall Score Summary"><b><?php echo $finalActualScore;?></b></td></tr>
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
	