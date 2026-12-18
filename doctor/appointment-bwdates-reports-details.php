<?php
session_start();

error_reporting(0);
include('includes/dbconnection.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>

	<title>PMEAS || B/W Dates Appointment Detail</title>

	<link rel="stylesheet" href="libs/bower/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="libs/bower/material-design-iconic-font/dist/css/material-design-iconic-font.css">
	<!-- build:css assets/css/app.min.css -->
	<link rel="stylesheet" href="libs/bower/animate.css/animate.min.css">
	<link rel="stylesheet" href="libs/bower/fullcalendar/dist/fullcalendar.min.css">
	<link rel="stylesheet" href="libs/bower/perfect-scrollbar/css/perfect-scrollbar.css">
	<link rel="stylesheet" href="assets/css/bootstrap.css">
	<link rel="stylesheet" href="assets/css/core.css">
	<link rel="stylesheet" href="assets/css/app.css">
	<!-- endbuild -->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:400,500,600,700,800,900,300">
	<script src="libs/bower/breakpoints.js/dist/breakpoints.min.js"></script>
	<script>
		Breakpoints();
	</script>
</head>

<body class="menubar-left menubar-unfold menubar-light theme-primary">
	<!--============= start main area -->



	<?php include_once('includes/header.php'); ?>

	<?php include_once('includes/sidebar.php'); ?>



	<!-- APP MAIN ==========-->
	<main id="app-main" class="app-main">
		<div class="wrap">
			<section class="app-content">
				<div class="row">
					<!-- DOM dataTable -->
					<div class="col-md-12">
						<div class="widget">
							<header class="widget-header">
								<h4 class="m-t-0 header-title">Between Dates Reports</h4>
								<?php
								$fdate = $_POST['fromdate'];
								$tdate = $_POST['todate'];
								?>
								<h5 align="center" style="color:blue">Report from <?php echo $fdate ?> to <?php echo $tdate ?></h5>
							</header><!-- .widget-header -->
							<hr class="widget-separator">
							<div class="widget-body">
								<div class="table-responsive">
									<table class="table table-bordered table-hover js-basic-example dataTable table-custom">
										<thead>
											<tr>
												<th>S.No</th>
												<th>Appointment Number</th>
												<th>Patient Name</th>
												<th>Mobile Number</th>
												<th>Email</th>
												<th>Date</th>
												<th>Time</th>
												<th>Status</th>
												<th>Visited Status</th>

											</tr>
										</thead>

										<tbody>
											<?php
											$docid = $_SESSION['docid'];
											$sql = "SELECT appointment.*, patient.* 
        FROM tblappointment AS appointment 
        JOIN patient AS patient ON appointment.PatientId = patient.id 
        WHERE (date(appointment.AppointmentDate) BETWEEN '$fdate' AND '$tdate') 
        AND appointment.Doctor = '$docid'";


											$results = mysqli_query($cn, $sql);
											$count = mysqli_num_rows($results);
											$cnt = 1;
											if ($count > 0) {
												while ($row = mysqli_fetch_assoc($results)) {		?>
													<tr>
														<td><?php echo ($cnt); ?></td>
														<td><?php echo ($row['AppointmentNumber']); ?></td>
														<td><?php echo ($row['name']); ?></td>
														<td><?php echo ($row['mobileno']); ?></td>
														<td><?php echo ($row['email']); ?></td>
														<td><?php echo ($row['AppointmentDate']); ?></td>
														<td><?php echo ($row['AppointmentTime']); ?></td>
														<?php if ($row['Status'] == "") { ?>

															<td><?php echo "Not Updated Yet"; ?></td>
														<?php } else { ?> <td><?php echo ($row['Status']); ?>
															</td>
														<?php }
														?>

														<?php if ($row['Visited_Status'] == "") { ?>

															<td><?php echo "Not Yet Visited"; ?></td>
														<?php } else { ?> <td><?php echo ($row['Visited_Status']); ?>
															</td>
														<?php }
														?>

													</tr>
											<?php $cnt = $cnt + 1;
												}
											} ?>

										</tbody>
										<tfoot>
											<tr>
												<th>S.No</th>
												<th>Appointment Number</th>
												<th>Patient Name</th>
												<th>Mobile Number</th>
												<th>Email</th>
												<th>Date</th>
												<th>Time</th>
												<th>Status</th>
												<th>Visited Status</th>
											</tr>
										</tfoot>
									</table>

								</div>
							</div><!-- .widget-body -->
						</div><!-- .widget -->
						<div class="col-sm-12">
							<center>
								<input align="center" type="submit" class="btn btn primary" name="print" onclick="window.print()" value="Print">
							</center>
						</div><br><br><br>
					</div><!-- END column -->


				</div><!-- .row -->
			</section><!-- .app-content -->
		</div><!-- .wrap -->


		<!-- APP FOOTER -->
		<?php include_once('includes/footer.php'); ?>
		<!-- /#app-footer -->
	</main>
	<!--========== END app main -->

	<script src="libs/bower/jquery/dist/jquery.js"></script>
	<script src="libs/bower/jquery-ui/jquery-ui.min.js"></script>
	<script src="libs/bower/jQuery-Storage-API/jquery.storageapi.min.js"></script>
	<script src="libs/bower/bootstrap-sass/assets/javascripts/bootstrap.js"></script>
	<script src="libs/bower/jquery-slimscroll/jquery.slimscroll.js"></script>
	<script src="libs/bower/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
	<script src="libs/bower/PACE/pace.min.js"></script>
	<!-- endbuild -->

	<!-- build:js assets/js/app.min.js -->
	<script src="assets/js/library.js"></script>
	<script src="assets/js/plugins.js"></script>
	<script src="assets/js/app.js"></script>
	<!-- endbuild -->
	<script src="libs/bower/moment/moment.js"></script>
	<script src="libs/bower/fullcalendar/dist/fullcalendar.min.js"></script>
	<script src="assets/js/fullcalendar.js"></script>
</body>

</html>