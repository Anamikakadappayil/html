<!DOCTYPE html>
<html>
<head>
<title> Registration Form</title>
</head>
<body>
<h2>Student Registration Form</h2>
<form method="POST">
Name:
<input type="text" name="name">
<br><br>
Age:
<input type="number" name="age">
<br><br>
Phone Number:
<input type="text" name="phone" maxlength="10">
<br><br>
Email:
<input type="text" name="email">
<br><br>
Password:
<input type="password" name="password">
<br><br>

<input type="submit" name="submit" value="Register">

</form>

<?php

if(isset($_POST['submit']))
{
$name=$_POST['name'];
$age=$_POST['age'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$password=$_POST['password'];

$errors=[];
if(empty($name))
{
$errors[]="Name is required";
}
elseif(!preg_match("/^[a-zA-Z]+$/",$name))
{
$errors[]="Invalid name";
}
if(empty($age))
{
$errors[]="Age is required";
}
if(empty($phone))
{
$errors[]="phone number is requied";
}
if(empty($email))
{
$errors[]="Email is required";
}
if(empty($pssword))
{
$errors[]="password is required";
}
elseif(strlen($password) <8)
{
$errors[]="password must contain at least 8 characters";
}
if(!empty($errors))
{
$message=implode("\n",$errors);
echo"<script>
alert(".json_encode($message).");
</script>";
}
else
{
echo"<script>
alert('Successfully Registered!');
</script>";
}
}
?>
</body>
</html>
