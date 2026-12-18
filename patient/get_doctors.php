<?php
include('dbconnection.php');
if (!empty($_POST["sp_id"])) {
    $spid = $_POST["sp_id"];
$sql = "SELECT * FROM tbldoctor WHERE Specialization='$spid'";
$result = mysqli_query($cn, $sql);
$mystring = '<option selected disabled>Select Doctor</option>';
while ($row = mysqli_fetch_assoc($result)) {
    $mystring .= '<option value="' . $row['ID'] . '">' . $row['FullName'] . '</option>';
}
echo $mystring;
}
?>