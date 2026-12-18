<?php
session_start();
error_reporting(0);
include('dbconnection.php');

if (isset($_POST['login'])) {
	$email = $_POST['email'];
	$password = $_POST['password'];
	$sql = "SELECT id,email FROM patient WHERE email='$email' and pass='$password'";
	$result = mysqli_query($cn, $sql);
	if ($a = mysqli_fetch_array($result)) {

		$_SESSION['patientid'] = $a['id'];
		$_SESSION['patientemailid'] = $a['email'];

		$_SESSION['login'] = $_POST['email'];
		echo "<script type='text/javascript'> document.location ='patient/index.php'; </script>";
	} else {
		echo "<script>alert('Invalid Details');</script>";
	}
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>PMEAS - Login Page</title>
	<link rel="stylesheet" href="libs/bower/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="libs/bower/material-design-iconic-font/dist/css/material-design-iconic-font.min.css">
	<link rel="stylesheet" href="libs/bower/animate.css/animate.min.css">
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/core.css">
	<link rel="stylesheet" href="css/misc-pages.css">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:400,500,600,700,800,900,300">
</head>

<body class="simple-page">

	<div class="simple-page-wrap">
		<div class="simple-page-logo animated swing">

			<span style="color: white"><i class="fa fa-gg"></i></span>
			<span style="color: white">PMEAS</span>

		</div>
		<div class="simple-page-form animated flipInY" id="login-form">
			<h4 class="form-title m-b-xl text-center">Sign In With Your Account</h4>
			<form method="post" name="login">
				<div class="form-group">
					<input type="email" class="form-control" placeholder="Email ID" required="true" name="email">
				</div>

				<div class="form-group">
					<input type="password" class="form-control" placeholder="Password" name="password" required="true">
				</div>


				<input type="submit" class="btn btn-primary" name="login" value="Sign In">
			</form>
			<hr />
			<a href="signup.php">Sign Up/Registration</a>
		</div><!-- #login-form -->

		<div class="simple-page-footer">
			<p><a href="forgot-password.php">FORGOT YOUR PASSWORD ?</a></p>

		</div><!-- .simple-page-footer -->


	</div><!-- .simple-page-wrap -->
</body>

</html>