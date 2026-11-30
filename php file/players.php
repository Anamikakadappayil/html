<html>
<body>
<title>Cricket Players</title>
</head>
<body>
<h2>List of Indian Cricket Players</h2>
<?php
$players=array("SANJU SAMSON","M S DHONI","VIRAT KOHLI","ROHIT SHARMA","SHREYAS IYER");
echo"<table border='1'>";
echo"<tr>";
echo"<th>SI.No</th>";
echo"<th>Player Name</th>";
echo"</tr>";
for($i=0; $i<count($players);$i++)
{
echo"<tr>";
echo"<td>".($i+1)."</td>";
echo"<td>".$players[$i]."</td>";
echo"</tr>";
}
echo"</table>";
?>
</body>
</html>