<html>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>COSMINFO Search</title>
<style>
#searchbtn {
	font-size: 20px;
	font-family: Arial, Helvetica, sans-serif;
	font-style: normal;
	color: #000000;
	border-radius: 5px;}
#searchbar {
	border-color: #999999;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 20px;
	border-radius: 15px;
	width: 500px;
}
a {
	color: #0000FF;
	font-family: Arial, Helvetica, sans-serif;
	text-decoration:none;
}
a:hover {
	color: #FF0000;
	font-family: Arial, Helvetica, sans-serif;
}
#searchbtn:hover
{
	background-color: #0000FF;
	color: #FFFFFF;
	font-family: Arial, Helvetica, sans-serif;
	border-color: #000000;
	border-width: thin;
}
#all
{
	color: #FF0000;
	font-family: Arial, Helvetica, sans-serif;
}
#all:hover
{
	color: #0000FF;
	font-family: Arial, Helvetica, sans-serif;
	text-decoration:underline;
}


.auto-style1 {
	text-align: center;
}
.auto-style2 {
	margin-left: 0px;
}
.auto-style3 {
	text-align: left;
}
#table {
	border-bottom:0.5px #07051D solid
}

</style>


</head>


<body>

<form action="" method="GET">
	<div id="table"><table border="0">
			<tr>
				<td rowspan="2" style="width: 20" class="auto-style4">
					<a href="COSMINFO.php">
					<img src=".2..jpg" width="161" height="162"></a>
				</td>
				
				<td colspan="4" class="auto-style3"><br> <br>
					<input type="text" name="searchbar" id="searchbar" class="auto-style2" style="width: 467px">&nbsp;&nbsp;&nbsp;
					<input type="submit" name="Search" value="Search!" id="searchbtn">
				</td>
			</tr>
			<tr>
				<td style="width: 22px"> <a href="">
				<div id="all"  style="width: 46px" class="auto-style1"><img src="Search/Capture.JPG" width="20px">All</div></a>
				</td> 
				<td style="width: 22px"> <a href="">
				<div id="all"  style="width: 79px" class="auto-style1"><img src="Search/images ..jpg" width="20px">Images</div></a>
				</td> 
				<td style="width: 20px"> <a href="">
				<div id="all"  style="width: 74px" class="auto-style1"><img src="Search/video.jpg" width="20px">Videos</div></a>
				</td>
				<td style="width: 454px"> <a href="">
				<div id="all" style="width: 68px" class="auto-style1"><img src="Search/news.jpg" width="20px">News</div></a>
				</td>
					</tr>
	</table></div>
<table border="0" style="margin-left:100px">
<tr>
<?php
include("connection.php");
if(isset($_GET['Search']))
{
$search = $_GET['searchbar'];
	
	if($search=="")
	{
		echo "<b><p align='center'>Please write something in search box</p><b>";
		exit();
	}
	
	$query = "select * from website_addition where website_keywords like '%$search%' ";
	$data = mysqli_query($connection,$query);
	
	if(mysqli_num_rows($data)<1)
	{
		echo "<b><p align='center'>Sorry, no result found for following search</p><b>";
		exit();
		}
	echo "<br><a href= '#' style='margin-left:105px;'><font size = '4.2'> More Images for $search</font></a>";
	
	while($result = mysqli_fetch_array($data))
	{
		echo "
			<td>
			<img src = '$result[4]' width='200px;'>
			</td>
		";
	}
}
?>	
</tr>
</table>
	
</form>

<?php include("Final_search.php"); ?>

<p>&nbsp;</p>

</body>

</html>