<?php
session_start();
error_reporting(0);
include('dbconnection.php');

?>
<!doctype html>
<html lang="en">

<head>
    <title>Appointment History</title>

    <!-- CSS FILES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/bootstrap-icons.css" rel="stylesheet">

    <link href="css/owl.carousel.min.css" rel="stylesheet">

    <link href="css/owl.theme.default.min.css" rel="stylesheet">

    <link href="css/templatemo-medic-care.css" rel="stylesheet">
    <script>
        function getdoctors(val) {
            alert(val);
            $.ajax({

                type: "POST",
                url: "get_doctors.php",
                data: 'sp_id=' + val,
                success: function(data) {
                    $("#doctorlist").html(data);
                }
            });
        }
    </script>
</head>

<body id="top">
    <main>
        <?php include_once('header.php'); ?>
        <section class="section-padding" id="booking">
            <div class="container">
                <div class="row">

                    <div class="col-lg-12 col-12 mx-auto">
                        <div class="booking-form">

                            <h1 class="text-center mb-lg-3 mb-2">Appointment History</h1>

                        </div>
                        <?php
                        if (isset($_SESSION['patientid'])) {

                            $sdata = $_SESSION['patientid'];
                        ?>
                            <div class="widget-body">
                                <div class="table-responsive" style="text-align: center;">
                                    <table class="table table-bordered table-hover js-basic-example dataTable table-custom">
                                        <thead>
                                            <tr>
                                                <th>Appointment Number</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Status</th>
                                                <th>Remark</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sql = "SELECT * from tblappointment where PatientID = '$sdata'";
                                            $results = mysqli_query($cn, $sql);

                                            $cnt = 1;
                                            $count = mysqli_field_count($cn);
                                            if ($count > 0) {
                                                while ($row = mysqli_fetch_assoc($results)) {          ?>
                                                    <tr>
                                                        <td style="width: 20%;"><?php echo ($row['AppointmentNumber']); ?></td>
                                                        <td><?php echo ($row['AppointmentDate']); ?></td>
                                                        <td><?php echo ($row['AppointmentTime']); ?></td>
                                                        <?php if ($row['Status'] == "") { ?>

                                                            <td><?php echo "Not Updated Yet"; ?></td>
                                                        <?php } else { ?> <td><?php echo ($row['Status']); ?>
                                                            </td>
                                                        <?php } ?>

                                                        <?php if ($row['Remark'] == "") { ?>

                                                            <td><?php echo "Not Updated Yet"; ?></td>
                                                        <?php } else { ?> <td><?php echo ($row['Remark']); ?>
                                                            </td>
                                                        <?php } ?>

                                                    </tr>


                                        </tbody>

                                    <?php
                                                    $cnt = $cnt + 1;
                                                }
                                            } else { ?>
                                    <tr>
                                        <td colspan="8"> No record found against this search</td>

                                    </tr>
                            <?php }
                                        }
                            ?>
                                    </table>
                                </div>

                            </div>
                    </div>
        </section>

    </main>
    <?php include_once('footer.php'); ?>
    <!-- JAVASCRIPT FILES -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/scrollspy.min.js"></script>
    <script src="js/custom.js"></script>
</body>

</html>