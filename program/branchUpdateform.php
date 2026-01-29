<!-- MATERIAL REGISTRATION-->
<?php 
session_start();
include("connect.php");

// check for login-----------------------------------

if (!isset($_SESSION['staffid'])) {
	echo "<script>window.alert('Let's log in first.)</script>";
	echo "<script>window.location='staffSigninform.php'</script>";
}

// check for login-----------------------------------



// check branchid to show data---------------------------------------

if (isset($_GET['branchid'])) //Reg.php
{
	$select= mysqli_query($dbs, "SELECT * FROM branch WHERE branchid= $_GET['branchid']");

if ($select==false) {
	echo "<script>window.alert('Requested information does not exist.')</script>";
	echo "<script>window.location='materialRegform.php'</script>";
}

else {
	$array= mysqli_fetch_array($select);
}

}

// check branchid to show data---------------------------------------



// update table-----------------------------------

if (isset($_POST[btnupdate])) {
	$update= "UPDATE branch SET (branchid='$_POST['branchid']', address= '$_POST['address']', zipcode= '$_POST['zipcode']'
		";

		$execute= mysqli_query($dbs, $update);

		if ($execute) {
			echo "<script> window.alert('Branch Information was Updated Successfully.')</script>";
			echo "<script> window.location='branchRegform.php'</script>";
		}
		else{
			echo "<p>ERROR: Something went wrong.". mysqli_error($dbs). "</p>";
		}
	}
}

// Update Table----------------------------------------

?>



<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="">
	<title>Branch Update</title>
</head>
<body>


	<div> <!-- class="container center" -->

	<!-- START of reg form -->
		<form action="branchUpdateform.php" method="post">
			<div> <!-- class="center" -->
				<h1>Branch Update</h1>
			</div>
			<hr>
			
		<!-- Start of required info -->
			<div class="form-element">
				<label>Branch ID</label>
				<input type="text" name="branchid" value="<?php echo($array['branchid']) ?>" required="" disabled="">

				<label>Address</label>
				<input type="text" name="address" value="<?php echo($array['address']) ?>">

				<label>Zipcode</label>
				<input type="number" name="zipcode" value="<?php echo($array['totalquantity']) ?>">

		<!-- Button Start -->
			<div>
				<button type="Submit" name="btnreg">Update</button>
				<button type="reset" name="btnclear">Clear All</button>
				</div>
		<!-- Button End -->

		</form>
	<!-- End of Update form -->

	</div>
</body>
</html>