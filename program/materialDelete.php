<!-- material delete -->
<?php 
session_start();
include('connect.php');

$delete= "DELETE * FROM material WHERE materialid= '$_GET['materialid']'";
$execute= mysqli_query($dbs, $delete);

if ($execute) {
	echo "<script>window.alert('The material is deleted!')</script>";
	echo "<script>window.location='materialRegform.php'</script>";
}

else{
	echo "<p>ERROR: Something went worng".mysqli_error($dbs)."</p>";
}

 ?>