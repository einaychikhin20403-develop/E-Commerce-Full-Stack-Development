<!-- staff account delete -->
<?php 
session_start();
include('connect.php');

$delete= "DELETE * FROM staff WHERE staffid= '$_GET['staffid']'";
$execute= mysqli_query($dbs, $delete);

if ($execute) {
	echo "<script>window.alert('The account is deleted!')</script>";
	echo "<script>window.location='staffRegform.php'</script>";
}

else{
	echo "<p>ERROR: Something went worng".mysqli_error($dbs)."</p>";
}

 ?>