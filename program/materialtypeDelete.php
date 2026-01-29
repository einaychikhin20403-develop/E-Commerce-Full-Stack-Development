<!-- material type delete -->
<?php 
session_start();
include('connect.php');

$delete= "DELETE * FROM materialtype WHERE materialtypeid= '$_GET['materialtypeid']'";
$execute= mysqli_query($dbs, $delete);

if ($execute) {
	echo "<script>window.alert('The material type is deleted!')</script>";
	echo "<script>window.location='materialtypeRegform.php'</script>";
}

else{
	echo "<p>ERROR: Something went worng".mysqli_error($dbs)."</p>";
}

 ?>