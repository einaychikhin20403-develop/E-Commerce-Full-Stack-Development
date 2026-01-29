<!-- branch delete -->
<?php 
session_start();
include('connect.php');

$delete= "DELETE FROM branch WHERE branchid= '$_GET['branchid']'";
$execute= mysql_query($dbs, $delete);

if ($execute) {
	echo "<script>window.alert('The branch is deleted!')</script>";
	echo "<script>window.location='branchRegform.php'</script>";
}

else{
	echo "<p>ERROR: Something went worng".mysql_error($dbs)."</p>";
}

 ?>