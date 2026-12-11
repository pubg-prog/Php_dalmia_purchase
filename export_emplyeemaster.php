<?php 
require_once 'app/classes/config.php';
require_once 'app/classes/dbclass.php';

$file = date('dmY-His');

header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=CRM-Employee-List-$file.csv");
header("Pragma: no-cache");
header("Expires: 0");
$user_id = $_SESSION['user_id'];

	$query_user_list="SELECT  card_no,  emp_no, user_name, dialer_id, name, father_name, mobile_no, email, emp_type, date_of_joining, date_of_relieving, emp_status FROM ts_employee WHERE 1 ORDER BY date_of_joining DESC";
     
$r_user_list = $db->fetchResult($query_user_list);
 
$data = array();
$data[] = array('Card No', 'Emp No', 'User Name', 'Dialer Id',  'Name', 'Father Name', 'Mobile No', 'Email', 'Emp Type', 'Date Of Joining', 'Date of Relieving', 'Emp Status' );
foreach($r_user_list as $value) {
    
	$data[] = array_values($value);
	
}
	
$output = fopen("php://output", "w");
foreach ($data as $val) {
    fputcsv($output, $val);
}
fclose($output);

?>

