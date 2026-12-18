<?php
session_start();
error_reporting(0);
include('dbconnection.php');
if (isset($_POST['submit'])) {
	$fname = $_POST['fname'];
	$email = $_POST['email'];
	$add = $_POST['add'];
	$mobno = $_POST['mobno'];
	$age = $_POST['age'];
	$password = $_POST['password'];
	$q = "insert into patient values('','$fname','$email','$add','$mobno','$age','$password')";
	mysqli_query($cn, $q);
	mysqli_close($cn);
	echo "<script>alert('You have signup  Successfully');</script>";
}
?>


<!doctype html>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>PMEAS - Register Page</title>

	<link rel="stylesheet" href="libs/bower/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="libs/bower/material-design-iconic-font/dist/css/material-design-iconic-font.min.css">
	<link rel="stylesheet" href="libs/bower/animate.css/animate.min.css">
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/core.css">
	<link rel="stylesheet" href="css/misc-pages.css">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:400,500,600,700,800,900,300">
</head>

<body class="simple-page">
	<style>
		body.simple-page {
			background-color: #188ae2;
			padding-top: 1%;
		}
	</style>

	<div class="simple-page-wrap">
		<div class="simple-page-logo animated swing">

			<span style="color: white"><i class="fa fa-gg"></i></span>
			<span style="color: white">PMEAS</span>

		</div>
		<div class="simple-page-form animated flipInY" id="login-form">
			<h4 class="form-title m-b-xl text-center">Sign Up</h4>
			<form action="" method="post">
				<div class="form-group">
					<input id="fname" type="text" class="form-control" placeholder="Full Name" name="fname" required="true">
				</div>

				<div class="form-group">
					<input id="email" type="email" class="form-control" placeholder="Email" name="email" required="true">
				</div>
				<div class="form-group">
					<input id="add" type="text" class="form-control" placeholder="Address" name="add" required="true">
				</div>
				<div class="form-group">
					<input id="mobno" type="text" class="form-control" placeholder="Mobile" name="mobno" maxlength="10" pattern="[0-9]+" required="true">
				</div>
				<div class="form-group">
					<input id="age" type="text" class="form-control" placeholder="Age" name="age" maxlength="3" pattern="[0-9]+" required="true">
				</div>
				<div class="form-group">
					<input id="password" type="password" class="form-control" placeholder="Password" name="password" required="true">
				</div>

				<input type="submit" class="btn btn-primary" value="Register" name="submit">
			</form>
		</div><!-- #login-form -->

		<div class="simple-page-footer">
			<p>
				<small>Do you have an account ?</small>
				<a href="index.php">Sign In</a>
			</p>
		</div>


	</div><!-- .simple-page-wrap -->
</body>

</html>