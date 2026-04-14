<html>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Add Website</title>
<style>
input {
	font-family: Arial, Helvetica, sans-serif;
	width:450px;
	height:35px;
	border:1.5px solid maroon;
	border-radius:6px;
}
#addbtn
{
	font-family: Arial, Helvetica, sans-serif;
	width: 95px;
	height: 35px;
	border: 3px solid green;
	border-radius: 6px;
	background-color: white;
	color: #009933;
}
#cancelbtn
{
	font-family: Arial, Helvetica, sans-serif;
	width: 95px;
	height: 35px;
	border: 3px solid red;
	border-radius: 6px;
	background-color: white;
	color: #FF0000;
}
#addbtn:hover
{
	border-width: thin;
	border-color: #000000;
	color: black;
	background-color: lime;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 20px;
}
#cancelbtn:hover
{
	border-width: thin;
	border-color: #000000;
	color: black;
	background-color: #FF5050;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 20px;
}
#description
{ width:450px;
  height:105px;
  border-radius: 6px;
	
}
</style>
</head>

<body>
<form action="" method="POST" enctype="multipart/form-data">
<table border="0" width="50%" align="center" cellspacing="10">
<caption align="center"><h1>Add a Website</h1></caption>
<tr>
<td>Website Title</td>
<td><input type="text" name="websitetitle"></td>
</tr>
<tr>
<td>Website Link</td>
<td><input type="text" name="websitelink"></td>
</tr>
<tr>
<td>Website Keywords</td>
<td><input type="text" name="websitekeywords"></td>
</tr>
<tr>
<td>Website Description</td>
<td><textarea name="websitedescription" id="description"></textarea> </td>
</tr>
<tr>
<td>Website Images</td>
<td><input type="file" name="upload"></td>
</tr>
<tr>
<td colspan="2" align="center">
<input type="Submit" name="addwebsite" id="addbtn"> &nbsp &nbsp &nbsp
<input type="reset" name="reset" id="cancelbtn"></td>
</tr>
</table>
</form>

</body>

</html>

<?php
include("connection.php");
if($_POST['addwebsite'])
{
$website_title = $_POST['websitetitle'];
$website_link = $_POST['websitelink'];
$website_keywords = $_POST['websitekeywords'];
$website_description = $_POST['websitedescription'];

$filename = $_FILES["upload"]["name"];
$tempname = $_FILES["upload"]["tmp_name"];

$folder = "website_images/".$filename;
move_uploaded_file($tempname, $folder);

if($website_title!="" && $website_link!="" && $website_keywords!="" && $website_description!="" && $filename!="")
{
	$query = "INSERT INTO website_addition values('$website_title','$website_link','$website_keywords','$website_description','$folder')";
	$data = mysqli_query($connection, $query);
		
		if($data)
		{
		echo "<script>alert('Website Inserted')</script>";
		}
}
else
	{
		echo "<script>alert('Failed')</script>";
	}

}
?>