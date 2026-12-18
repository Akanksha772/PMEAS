<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (isset($_POST['submit'])) {
    $eid = $_GET['editid'];
    $status = $_POST['status'];
    $remark = $_POST['remark'];
    $sql = "update tblappointment set Visited_Status='$status', Remark='$remark' where AppointmentNumber='$eid' ";
    $results = mysqli_query($cn, $sql);
    if ($results) {
        echo '<script>alert("Remark and status has been updated")</script>';
        echo "<script>window.location.href ='all-appointment.php'</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <title>PMEAS|| View Appointment Detail</title>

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
                                <h4 class="widget-title" style="color: blue">Appointment Details</h4>
                            </header><!-- .widget-header -->
                            <hr class="widget-separator">
                            <div class="widget-body">
                                <div class="table-responsive">
                                    <?php
                                    $eid = $_GET['editid'];
                                    $sql = "SELECT appointment.*, patient.* FROM tblappointment AS appointment JOIN patient AS patient ON appointment.PatientId = patient.id WHERE appointment.AppointmentNumber='$eid' ";
                                    $results = mysqli_query($cn, $sql);
                                    $count = mysqli_field_count($cn);
                                    $row = mysqli_fetch_assoc($results);
                                    $cnt = 1;
                                    if ($count > 0) {
                                    ?>
                                        <table border="1" class="table table-bordered mg-b-0">
                                            <tr>
                                                <th>Appointment Number</th>
                                                <td><?php echo $aptno = ($row['AppointmentNumber']); ?></td>
                                                <th>Patient Name</th>
                                                <td><?php echo $row['name']; ?></td>
                                            </tr>

                                            <tr>
                                                <th>Mobile Number</th>
                                                <td><?php echo $row['mobileno']; ?></td>
                                                <th>Email</th>
                                                <td><?php echo $row['email']; ?></td>
                                            </tr>
                                            <tr>
                                                <th>Appointment Date</th>
                                                <td><?php echo $row['AppointmentDate']; ?></td>
                                                <th>Appointment Time</th>
                                                <td><?php echo $row['AppointmentTime']; ?></td>
                                            </tr>

                                            <tr>
                                                <th>Apply Date</th>
                                                <td><?php echo $row['ApplyDate']; ?></td>
                                                <th>Appointment Final Status</th>

                                                <td colspan="4"> <?php $status = $row['Status'];
                                                                    $visit = $row['Visited_Status'];

                                                                    if ($row['Status'] == "") {
                                                                        echo "Not yet updated";
                                                                    }

                                                                    if ($row['Status'] == "Approved") {
                                                                        echo "Your appointment has been approved";
                                                                    }


                                                                    if ($row['Status'] == "Cancelled") {
                                                                        echo "Your appointment has been cancelled";
                                                                    }; ?></td>
                                            </tr>
                                            <tr>

                                                <th>Remark</th>
                                                <?php if ($row['Remark'] == "") { ?>

                                                    <td colspan="3"><?php echo "Not Updated Yet"; ?></td>
                                                <?php } else { ?> <td colspan="3"> <?php echo htmlentities($row['Remark']); ?>
                                                    </td>
                                                <?php } ?>

                                            </tr>






                                            <?php
                                            if ($visit == "Visited") {
                                            ?>
                                                <th>Visit Status</th>
                                                <td><?php echo $row['Visited_Status']; ?></td>
                                                <th>Visit Time</th>
                                                <td><?php echo $row['UpdationDate']; ?></td>


                                        <?php $cnt = $cnt + 1;
                                            }
                                        }

                                        ?>
                                        </table>
                                        <br>


                                        <?php
                                        if ($status == "Approved" && $visit == "") {
                                        ?>

                                            <p align="center" style="padding-top: 20px">
                                                <button class="btn btn-primary waves-effect waves-light w-lg" data-toggle="modal" data-target="#myModal">Take Action</button>
                                            </p>

                                        <?php } ?>
                                        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Take Action</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <table class="table table-bordered table-hover data-tables">

                                                            <form method="post" name="submit">



                                                                <tr>
                                                                    <th>Remark :</th>
                                                                    <td>
                                                                        <textarea name="remark" placeholder="Remark" rows="12" cols="14" class="form-control wd-450" required="true"></textarea>
                                                                    </td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Status :</th>
                                                                    <td>

                                                                        <select name="status" class="form-control wd-450" required="true">
                                                                            <option value="" disabled>Select Status</option>
                                                                            <option value="Visited">Visited</option>
                                                                            <option value="Cancelled">Cancelled</option>

                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                        </table>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                        <button type="submit" name="submit" class="btn btn-primary">Update</button>

                                                        </form>


                                                    </div>


                                                </div>
                                            </div>

                                        </div>

                                </div><!-- .widget-body -->


                            </div><!-- .widget -->
                        </div><!-- END column -->


                    </div><!-- .row -->
            </section><!-- .app-content -->
        </div><!-- .wrap -->
        <!-- APP FOOTER -->
        <?php include_once('includes/footer.php'); ?>
        <!-- /#app-footer -->
    </main>

    <!-- build:js assets/js/core.min.js -->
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