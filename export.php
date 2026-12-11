<?php 
require_once 'app/classes/config.php';
require_once 'app/classes/dbclass.php';

$file = date('dmY-His');

header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=Score-card-$file.csv");
header("Pragma: no-cache");
header("Expires: 0");
$user_id = $_SESSION['user_id'];

	$from_date = $_REQUEST['from_date'];
	if($from_date!=""){
	$from_date_qur = "AND date >='".$from_date."'";	
	}
	$to_date = $_REQUEST['to_date'];
	$to_date_new= $to_date;
	if($to_date_new!=""){
	$to_date_qur = "AND date <'".$to_date_new."'";	
	}
	
	
	  $query_user_list="SELECT `agent_id`, `agent_name`, `attandance`, SEC_TO_TIME( SUM( TIME_TO_SEC( `login_time` ) ) ) as logi_time, 
	  SEC_TO_TIME( SUM( TIME_TO_SEC( `talk_time` ) ) ) as tal_time, SEC_TO_TIME(CEIL( AVG( TIME_TO_SEC( `actual_break` ) ) )) as break_time,
	  SEC_TO_TIME(CEIL( AVG( TIME_TO_SEC( `wrap_time` ) ) )) as wrap_time,  SEC_TO_TIME( SUM( TIME_TO_SEC( `idle_time` ) ) ) as idle_time,
      SEC_TO_TIME(CEIL( AVG( TIME_TO_SEC( `avg_call_handling_time` ) ) )) as avg_call_handling_time,  SUM(`calls_answered`) as calls_answered,
	  SEC_TO_TIME( SUM( TIME_TO_SEC( `conference_time` ))) as conference_time	
	  FROM   ts_agent_rowdata WHERE 1 $from_date_qur $to_date_qur GROUP BY agent_name";
     
$r_user_list = $db->fetchResult($query_user_list);
 
$data = array();
$data[] = array('Agent Id', 'Agent Name', 'Attendance (Number of Present Days)','Login Time', 'Talk Time',  'Break Time', 'Wrap-UP Time', 'Idle Time', 'Avg Call Handling Time',
'Calls Answered', 'Conference Time'
 
 
 );
foreach($r_user_list as $value) {
    //$value['break_time'];
	$data[] = array_values($value);
	
}
	
$output = fopen("php://output", "w");
foreach ($data as $val) {
    fputcsv($output, $val);
}
fclose($output);

?>

