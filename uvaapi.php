<?php

if(isset($_POST['cid'])){

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '2021#REcord12#');
define('DB_NAME', 'dalmiapointsystem');
define('ADMIN_URL',$_SERVER['HTTP_HOST'].'/dalmiapointsystem/');
	$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$cid=$_POST['cid'];

date_default_timezone_set('Asia/Kolkata'); 


$cdate=date("Y-m-d");

$sql1 = "SELECT * FROM ts_employee WHERE emp_no=$cid";
$result = $conn->query($sql1);

if ($result->num_rows > 0) {

$sql = "UPDATE ts_employee SET password='$password' WHERE emp_no=$cid";
$conn->query($sql);
 echo " updating record: success or fail ";
 $conn->close();
 return ;


}
else
{

$sql2 = "INSERT INTO ts_employee (emp_no,user_name, password, name, email, emp_type, date_of_joining, emp_status)
VALUES ('$cid','$email', '$password', '$name', '$email', 'Agent', '$cdate', 'active')";


	$conn->query($sql2);
	$last_id = $conn->insert_id;
	$sql3 = "INSERT INTO ts_coupon_points (coupon_saler_id, user_id, payment_status, coupon_type, coupon_status)
VALUES ('$last_id','$email', 'paid', 'sale', 'open')";
$conn->query($sql3);
  echo "New record: success or fail ";
  $conn->close();
  return;


}

 }
  else{

  	echo "customer id can not be empty";
  	return;
  }

