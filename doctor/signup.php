<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (isset($_POST['submit'])) {
	$fname = $_POST['fname'];
	$mobno = $_POST['mobno'];
	$email = $_POST['email'];
	$sid = $_POST['specializationid'];
	$password = $_POST['password'];
	$ret = "select Email from tbldoctor where Email='$email' ";
	$res = mysqli_query($cn, $sql);
	$rowCount = mysqli_num_rows($res);
	if ($rowCount == 0) {
		$sql = "Insert Into tbldoctor(FullName,MobileNumber,Email,Specialization,Password)Values('$fname','$mobno','$email','$sid','$password')";

		if ($lastInsertId) {

			echo "<script>alert('You have signup  Successfully');</script>";
		} else {

			echo "<script>alert('Something went wrong.Please try again');</script>";
		}
	} else {

		echo "<script>alert('Email-id already exist. Please try again');</script>";
	}
}


?>
<!doctype html>
<!DOCTYPE html>
<html lang="en">

<head>

	<title>PMEAS - Login Page</title>


	<link rel="stylesheet" href="libs/bower/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="libs/bower/material-design-iconic-font/dist/css/material-design-iconic-font.min.css">
	<link rel="stylesheet" href="libs/bower/animate.css/animate.min.css">
	<link rel="stylesheet" href="assets/css/bootstrap.css">
	<link rel="stylesheet" href="assets/css/core.css">
	<link rel="stylesheet" href="assets/css/misc-pages.css">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:400,500,600,700,800,900,300">
</head>

<body class="simple-page">
	<div class="simple-page-wrap">
		<div class="simple-page-logo animated swing">

			<span style="color: white"><i class="fa fa-gg"></i></span>
			<span style="color: white">PMEAS</span>

		</div><!-- logo -->
		<div class="simple-page-form animated flipInY" id="login-form">
			<h4 class="form-title m-b-xl text-center">Sign Up With Your DAMS Account</h4>
			<form action="" method="post">
				<div class="form-group">
					<input id="fname" type="text" class="form-control" placeholder="Full Name" name="fname" required="true">
				</div>

				<div class="form-group">
					<input id="email" type="email" class="form-control" placeholder="Email" name="email" required="true">
				</div>
				<div class="form-group">
					<input id="mobno" type="text" class="form-control" placeholder="Mobile" name="mobno" maxlength="10" pattern="[0-9]+" required="true">
				</div>
				<div class="form-group">
					<select class="form-control" name="specializationid">
						<option value="">Choose Specialization</option>
						<?php
						$sql1 = "SELECT * from tblspecialization";
						$result = mysqli_query($cn, $sql1);
						$cnt = 1;
						while ($row = mysqli_fetch_array($result)) { ?>
							<option value="<?php echo ($row1['ID']); ?>"><?php echo ($row1['Specialization']); ?></option>
						<?php $cnt = $cnt + 1;
						}																																					?>
					</select>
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
				<a href="index.php">SIGN IN</a>
			</p>
		</div>


	</div><!-- .simple-page-wrap -->
</body>

</html>