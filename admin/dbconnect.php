<?php
// $conn=mysqli_connect("103.212.121.208","vhuvcckq_test","sparklabit@gmail.com","vhuvcckq_voter_survey");
$conn=mysqli_connect("localhost","root","","online_hostel");

 
// Set MySQL connection charset
mysqli_set_charset($conn, "utf8mb4");

$error="";
error_reporting(1);  
if(!$conn)
{
	die("Connection Failed:".$conn->connect_error);

}





 ?>