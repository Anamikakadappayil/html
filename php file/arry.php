<html>
<head>
<title>Student Name</title>
</head>
<body>
<h2>Student Name</h2> 
<?php

$name=["Ramu","Raju","Rani","Chiers","Kings"];
$t=$name;
echo"<h3>Displaying using prin_r()</h3>";
print_r($name); 
echo"<br><br>";

echo"<h3>Sorting using arsort()</h3>";
asort($name);
print_r($name);
echo"<br><br>";

echo"<h3>Sorting using arsort()</h3>";
arsort($name);
print_r($name);

?>
</body>
</html>