<!-- supplier delete -->
<?php 
session_start();
include('connect.php');

$delete= "DELETE FROM supplier WHERE supplierid= '$_GET['supplierid']'";
$execute= mysqli_query($dbs, $delete);

if ($execute) {
	echo "<script>window.alert('The supplier is deleted!')</script>";
	echo "<script>window.location='supplierRegform.php'</script>";
}

else{
	echo "<p>ERROR: Something went worng".mysqli_error($dbs)."</p>";
}

 ?>