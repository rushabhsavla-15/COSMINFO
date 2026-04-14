<html>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>New Page 1</title>
</head>

<body>

<table border="0" width="60%" style="margin-left:100px;">
	<?php
		
	$query1 = "select * from website_addition where website_keywords like '%$search%' ";
	$data1 = mysqli_query($connection,$query1);
	

	while($row1 = mysqli_fetch_array($data1))

		{
		echo 
		"
			<tr>
			<td> 
			<font size='4' color='#0000cc'> <b><a href = '$row1[1]' style='color'='#0000cc';>$row1[0]</a></b></font><br>";
			
			 echo
		     "<font color='#009933'>$row1[1]</a></font><br>";
			
			echo 
			"<font color='#000000'>$row1[3]</font><br><br>
			</td>
			</tr>
		";
		}

	?>

</table>

</body>

</html>
