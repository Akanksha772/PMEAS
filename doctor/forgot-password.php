<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (isset($_POST['submit'])) {
	$email = $_POST['email'];
	$mobile = $_POST['mobile'];
	$newpassword = $_POST['newpassword'];
	$sql = "SELECT Email FROM tbldoctor WHERE Email='$email' and MobileNumber='$mobile' ";
	$result = mysqli_query($cn, $sql);
	$rowCount = mysqli_num_rows($result);
	if ($rowCount > 0) {
		$sql = "update tbldoctor set Password='$newpassword' where Email='$email' and MobileNumber='$mobile' ";
		$result = mysqli_query($cn, $sql);
		if($result)
		echo "<script>alert('Your Password succesfully changed');</script>";
	else
	echo "<script>alert('Something went wrong. Please try again');</script>";
	} else {
		echo "<script>alert('Email id or Mobile no is invalid');</script>";
	}
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

	<title>PMEAS - Forgot Page</title>


	<link rel="stylesheet" href="libs/bower/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="libs/bower/material-design-iconic-font/dist/css/material-design-iconic-font.min.css">
	<link rel="stylesheet" href="libs/bower/animate.css/animate.min.css">
	<link rel="stylesheet" href="assets/css/bootstrap.css">
	<link rel="stylesheet" href="assets/css/core.css">
	<link rel="stylesheet" href="assets/css/misc-pages.css">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:400,500,600,700,800,900,300">
	<script type="text/javascript">
		function valid() {
			if (document.chngpwd.newpassword.value != document.chngpwd.confirmpassword.value) {
				alert("New Password and Confirm Password Field do not match  !!");
				document.chngpwd.confirmpassword.focus();
				return false;
			}
			return true;
		}
	</script>
</head>

<body class="simple-page">
	<div class="simple-page-wrap">
		<div class="simple-page-logo animated swing">

			<span style="color: white"><i class="fa fa-gg"></i></span>
			<span style="color: white">PMEAS</span>

		</div><!-- logo -->
		<div class="simple-page-form animated flipInY" id="login-form">
			<h4 class="form-title m-b-xl text-center">Reset Your Password</h4>
			<form method="post" name="chngpwd" onSubmit="return valid();">
				<div class="form-group">
					<input type="text" class="form-control" placeholder="Email Address" required="true" name="email">
				</div>

				<div class="form-group">
					<input type="text" class="form-control" name="mobile" placeholder="Mobile Number" required="true">
				</div>
				<div class="form-group">
					<input class="form-control" type="password" name="newpassword" placeholder="New Password" required="true" />
				</div>
				<div class="form-group">
					<input class="form-control" type="password" name="confirmpassword" placeholder="Confirm Password" required="true" />
				</div>


				<input type="submit" class="btn btn-primary" name="submit" value="RESET">
			</form>
		</div><!-- #login-form -->

		<div class="simple-page-footer">
			<p style="color: white">Do you have an account ?<a href="index.php"> SIGN IN</a></p>

		</div><!-- .simple-page-footer -->


	</div><!-- .simple-page-wrap -->
</body>

</html>