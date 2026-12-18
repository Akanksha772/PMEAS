<?php
session_start();
error_reporting(0);
include('dbconnection.php');
?>

<html lang="en">

<head>
    <title>Appointment Booking</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <link href="css/owl.carousel.min.css" rel="stylesheet">
    <link href="css/owl.theme.default.min.css" rel="stylesheet">
    <link href="css/templatemo-medic-care.css" rel="stylesheet">
    <?php include_once('header.php'); ?>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/scrollspy.min.js"></script>
    <script src="js/custom.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script>
        function getdoctors(val) {
            //  alert(val);
            $.ajax({

                type: "POST",
                url: "get_doctors.php",
                data: 'sp_id=' + val,
                success: function(data) {
                    $("#doctorlist").html(data);
                }
            });
        }

        function validate() {
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var minDate = year + '-' + month + '-' + day;

            return minDate;
        }
    </script>
</head>

<body>





    <section class="section-padding" id="booking">
        <div class="container">
            <div class="row">

                <div class="col-lg-8 col-12 mx-auto">
                    <div class="booking-form">

                        <h2 class="text-center mb-lg-3 mb-2">Book an appointment</h2>
                        <form role="form" method="post">
                            <div class="row">


                                <div class="col-lg-6 col-12">
                                <script>
// Function to set the min attribute of the date input
function setMinDate() {
    // Get the current date
    var today = new Date();
    
    // Get the input element
    var dateInput = document.getElementById('date');
    
    // Format the date as "YYYY-MM-DD" for setting the min attribute
    var formattedDate = today.toISOString().split('T')[0]; // Format: YYYY-MM-DD
    
    // Set the min attribute of the input element
    dateInput.min = formattedDate;
}

// Call the function to set the min attribute when the document is fully loaded
document.addEventListener('DOMContentLoaded', setMinDate);
</script>

                                    <input type="date" name="date" id="date" value="" class="form-control" required>

                                </div>

                                <div class="col-lg-6 col-12">
                                    <input type="time" name="time" id="time" value="" class="form-control" required>

                                </div>

                                <div class="col-lg-6 col-12">
                                    <select name="specialization" onChange="getdoctors(this.value);" id="specialization" class="form-control" required>
                                        <!--- Fetching States--->
                                        <?php
                                        $sql = "SELECT * FROM tblspecialization";
                                        $result = mysqli_query($cn, $sql);
                                        $mystring = '<option selected disabled>Select Specialization</option>';
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $mystring .= '<option value="' . $row['ID'] . '">' . $row['Specialization'] . '</option>';
                                        }
                                        echo $mystring;
                                        ?>
                                    </select>
                                </div>


                                <div class="col-lg-6 col-12">
                                    <select name="doctorlist" id="doctorlist" class="form-control" required>
                                        <option value="">Select Doctor</option>
                                    </select>
                                </div>



                                <div class="col-12">
                                    <textarea class="form-control" rows="5" id="message" name="message" placeholder="Additional Message"></textarea>
                                </div>

                                <div class="col-lg-3 col-md-4 col-6 mx-auto">
                                    <button type="submit" class="form-control" name="submit" id="submit-button">Book Now</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <?php
    include_once('footer.php');
    if (isset($_POST['submit'])) {
        $appdate = $_POST['date'];
        $aaptime = $_POST['time'];
        $specialization = $_POST['specialization'];
        $doctorlist = $_POST['doctorlist'];
        $message = $_POST['message'];
        $cdate = date('Y-m-d');
        $pid = $_SESSION['patientid'];
        $q = 'select';
        $sql = "insert into tblappointment(AppointmentNumber,PatientID,AppointmentDate,AppointmentTime,Specialization,Doctor,Message)values('$aptnumber','$pid','$appdate','$aaptime','$specialization','$doctorlist','$message')";
        mysqli_query($cn, $sql);
        mysqli_close($cn);
        echo '<script>alert("Your Appointment Request Has Been Send. We Will Contact You Soon")</script>';
    }
    ?>
</body>

</html>