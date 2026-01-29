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



// check materialid to show data---------------------------------------

if (isset($_GET['materialid'])) //Reg.php
{
	$select= mysqli_query($dbs, "SELECT * FROM material WHERE materialid= $_GET['materialid']");

if ($select==false) {
	echo "<script>window.alert('Requested information does not exist.')</script>";
	echo "<script>window.location='materialRegform.php'</script>";
}

else {
	$array= mysqli_fetch_array($select);
}

}

// check materialid to show data---------------------------------------



// update table-----------------------------------

if (isset($_POST[btnupdate])) {
	$update= "UPDATE material SET (materialname='$_POST['materialname']', materialtype= '$_POST['materialtype']',
		totalquantity= '$_POST['totalquantity']',
		remark= '$_POST['remark']'
		";

		$execute= mysqli_query($dbs, $update);

		if ($execute) {
			echo "<script> window.alert('Material Information was Updated Successfully.')</script>";
			echo "<script> window.location='materialUpdateform.php'</script>";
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
	<title>Material Update</title>
</head>
<body>


	<div> <!-- class="container center" -->

	<!-- START of reg form -->
		<form action="materialUpdateform.php" method="post">
			<div> <!-- class="center" -->
				<h1>Material Update</h1>
			</div>
			<hr>
			
		<!-- Start of required info -->
			<div class="form-element">
				<label>Material Name</label>
				<input type="text" name="materialname" value="<?php echo($array['materialname']) ?>" required="" autofocus="">

				<label>Material Type</label>
				<select>
					<option><?php echo "$array['materialtype']"; ?></option>
				</select>

				<label>Total Quantity</label>
				<input type="number" name="totalquantity" value="<?php echo($array['totalquantity']) ?>">

				<label>Remark</label>
				<input type="text" name="remark" value="<?php echo($array['remark']) ?>">

		<!-- Button Start -->
			<div>
				<button type="Submit" name="btnreg">Submit</button>
				<button type="reset" name="btnclear">Clear All</button>
				</div>
		<!-- Button End -->

		</form>
	<!-- End of Update form -->

	</div>
</body>
</html>