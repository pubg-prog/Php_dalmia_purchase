<?php
	
   require_once 'app/classes/config.php';
   require_once 'app/classes/dbclass.php';
   $rec_id =  $_POST['rec_id'];
   $query="SELECT * FROM ts_agent_rowdata WHERE id='".$rec_id."'"; 
    $r_id = $db->fetchRow($query);
	 	
	$date 						= trim($r_id["date"]);
	$login_id 					= trim($r_id["login_id"]);
	$agent_id  					= trim($r_id["agent_id"]);
	$agent_name    				= trim($r_id["agent_name"]);
	$calls_answered				= trim($r_id["calls_answered"]);
	$call_answerd_preview		= trim($r_id["call_answerd_preview"]);
	$call_answered_progressive  = trim($r_id["call_answered_progressive"]);
	$call_answered_predictive	= trim($r_id["call_answered_predictive"]);
	$disposition_set			= trim($r_id["disposition_set"]);
	$no_disposition_set			= trim($r_id["no_disposition_set"]);
	$actual_talk_time			= trim($r_id["actual_talk_time"]);
	$talk_time					= trim($r_id["talk_time"]);
	$ring_time					= trim($r_id["ring_time"]);
	$hold_time					= trim($r_id["hold_time"]);
	$avg_call_handling_time	    = trim($r_id["avg_call_handling_time"]);
	$avg_hold_time_of_held		= trim($r_id["avg_hold_time_of_held"]);
	$avg_hold_time_of_answd		= trim($r_id["avg_hold_time_of_answd"]);
	$avg_wrap_time				= trim($r_id["avg_wrap_time"]);
	$call_handling_time			= trim($r_id["call_handling_time"]);
	$avg_talk_time				= trim($r_id["avg_talk_time"]);
	$calls_held					= trim($r_id["calls_held"]);
	$wrap_count					= trim($r_id["wrap_count"]);
	$wrap_time					= trim($r_id["wrap_time"]);
	$login_time					= trim($r_id["login_time"]);
	$aux_time					= trim($r_id["aux_time"]);
	$ready_time					= trim($r_id["ready_time"]);
	$idle_time					= trim($r_id["idle_time"]);
	$average_wait_time			= trim($r_id["average_wait_time"]);
	$conference_time			= trim($r_id["conference_time"]);
	$occupancy					= trim($r_id["occupancy"]);
	$campaign_name				= trim($r_id["campaign_name"]);
	$itdowntime					= trim($r_id["itdowntime"]);
	$lunch						= trim($r_id["lunch"]);
	$quality_feedback			= trim($r_id["quality_feedback"]);
	$tl_feedback				= trim($r_id["tl_feedback"]);
	$tea_break					= trim($r_id["tea_break"]);
	$supervised_transfer		= trim($r_id["supervised_transfer"]);
	$transfer					= trim($r_id["transfer"]);
	$total						= trim($r_id["total"]);
	$actual_break				= trim($r_id["actual_break"]);
	$tl_name					= trim($r_id["tl_name"]);
	$e_code						= trim($r_id["e_code"]);
	$present					= trim($r_id["present"]);
	$half_day					= trim($r_id["half_day"]);
	$attandance					= trim($r_id["attandance"]);
	$average_qa_score			= trim($r_id["average_qa_score"]);	
   
   ?>
									<div class="modal-dialog">
										<div class="modal-content">
											<div class="modal-header no-padding">
												<div class="table-header">
													<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
														<span class="white">&times;</span>
													</button>
													Customer Detail
												</div>
											</div>

											<div class="modal-body no-padding">
												<table class="table table-striped table-bordered table-hover no-margin-bottom no-border-top">
													
													<tbody>
														<tr>
														<td><strong>Date</strong></td><td><?php echo $date;?></td>
														<td><strong>Login Id</strong></td><td><?php echo $login_id;?></td>
														</tr>
														

														<tr>
															<td><strong>Agent Id</strong></td><td><?php echo $agent_id;?></td>
															<td><strong>Agent Name</strong></td><td><?php echo $agent_name;?></td>
														</tr>

														<tr>
															<td><strong>Calls Answered</strong></td><td><?php echo $calls_answered;?></td>
															<td><strong>Calls Answered Preview</strong></td><td><?php echo $call_answerd_preview;?></td>
														</tr>


														<tr>
															<td><strong>Calls Answered Progressive</strong></td><td><?php echo $call_answered_progressive;?></td>
															<td><strong>Call Answered Predictive</strong></td><td><?php echo $call_answered_predictive;?></td>
														</tr>

														

														<tr>
															<td><strong>Disposition Set</strong></td><td><?php echo $disposition_set;?></td>
															<td><strong>No Disposition Set</strong></td><td><?php echo $no_disposition_set;?></td>
														</tr>

														
														<tr>
															<td><strong>Actual Talk Time</strong></td><td><?php echo $actual_talk_time;?></td>
															<td><strong>Talk Time</strong></td><td><?php echo $talk_time;?></td>
														</tr>
														
														<tr>
															<td><strong>Ring Time</strong></td><td><?php echo $ring_time;?></td>
															<td><strong>Hold Time</strong></td><td><?php echo $hold_time;?></td>
														</tr>

														

														<tr>
															<td><strong>Avg Call Handling Time</strong></td><td><?php echo $avg_call_handling_time;?></td>
															<td><strong>Avg Hold Time of Held</strong></td><td><?php echo $avg_hold_time_of_held;?></td>
														</tr>
														
														<tr>
															<td><strong>Avg Hold Time of Answd</strong></td><td><?php echo $avg_hold_time_of_answd;?></td>
															<td><strong>Avg Wrap Time</strong></td><td><?php echo $avg_wrap_time;?></td>
														</tr>
														<tr>
															<td><strong>Call Handling Time</strong></td><td><?php echo $call_handling_time;?></td>
															<td><strong>Avg Talk Time</strong></td><td><?php echo $avg_talk_time;?></td>
														</tr>
														<tr>
															<td><strong>Calls Held</strong></td><td><?php echo $calls_held;?></td>
															<td><strong>Wrap Count</strong></td><td><?php echo $wrap_count;?></td>
														</tr>
														<tr>
															<td><strong>Wrap Time</strong></td><td><?php echo $wrap_time;?></td>
															<td><strong>Login Time</strong></td><td><?php echo $login_time;?></td>
														</tr>
														<tr>
															<td><strong>Aux Time</strong></td><td><?php echo $aux_time;?></td>
															<td><strong>Ready Time</strong></td><td><?php echo $ready_time;?></td>
														</tr>
														<tr>
															<td><strong>Idle Time</strong></td><td><?php echo $idle_time;?></td>
															<td><strong>Average Wait Time</strong></td><td><?php echo $average_wait_time;?></td>
														</tr>
														<tr>
															<td><strong>Conference Time</strong></td><td><?php echo $conference_time;?></td>
															<td><strong>Occupancy</strong></td><td><?php echo $occupancy;?></td>
														</tr>
														<tr>
															<td><strong>Campaign Name</strong></td><td><?php echo $campaign_name;?></td>
															<td><strong>It Down Time</strong></td><td><?php echo $itdowntime;?></td>
														</tr>
														<tr>
															<td><strong>Lunch</strong></td><td><?php echo $lunch;?></td>
															<td><strong>Quality Feedback</strong></td><td><?php echo $quality_feedback;?></td>
														</tr>
														<tr>
															<td><strong>TL Feedback</strong></td><td><?php echo $tl_feedback;?></td>
															<td><strong>Tea Break</strong></td><td><?php echo $tea_break;?></td>
														</tr>
														<tr>
															<td><strong>Supervised Transfer</strong></td><td><?php echo $supervised_transfer;?></td>
															<td><strong>Transfer</strong></td><td><?php echo $transfer;?></td>
														</tr>
														<tr>
															<td><strong>Total</strong></td><td><?php echo $total;?></td>
															<td><strong>Actual Break</strong></td><td><?php echo $actual_break;?></td>
														</tr>
														<tr>
															<td><strong>TL Name</strong></td><td><?php echo $tl_name;?></td>
															<td><strong>E_Code</strong></td><td><?php echo $e_code;?></td>
														</tr>
														<tr>
															<td><strong>Present</strong></td><td><?php echo $present;?></td>
															<td><strong>Half Day</strong></td><td><?php echo $half_day;?></td>
														</tr>
														<tr>
															<td><strong>Attandance</strong></td><td><?php echo $attandance;?></td>
															<td><strong>Average Qa Score</strong></td><td><?php echo $average_qa_score;?></td>
														</tr>
													</tbody>
												</table>
											</div>

											<div class="modal-footer no-margin-top">
												<button class="btn btn-sm btn-danger pull-left" data-dismiss="modal">
													<i class="ace-icon fa fa-times"></i>
													Close
												</button>

												
											</div>
										</div><!-- /.modal-content -->
									</div><!-- /.modal-dialog -->
						