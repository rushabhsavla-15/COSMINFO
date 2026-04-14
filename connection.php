<?php
	$servername = "localhost";
	$username   = "root";
	$password   = "";
	$dbname     = "cosminfo";

//To create a conection
$connection = mysqli_connect($servername, $username, $password, $dbname);

if($connection)
{
	echo "";
}
else
{
	die("Connection Failed".mysqli_connect_error());
}
	
?>