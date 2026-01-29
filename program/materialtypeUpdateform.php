<!-- MATERIAL TYPE UPDATE -->
<?php 
session_start();
include("connect.php");

// check for login-----------------------------------

if (!isset($_SESSION['staffid'])) {
	echo "<script>window.alert('Let's log in first.)</script>";
	echo "<script>window.location='staffSigninform.php'</script>";
}

// check for login-----------------------------------



// check materialtypeid to show data---------------------------------------

if (isset($_GET['materialtypeid'])) //Reg.php
{
	$select= mysqli_query($dbs, "SELECT * FROM staff WHERE materialtypeid= $_GET['materialtypeid']");

if ($select==false) {
	echo "<script>window.alert('Requested information does not exist.')</script>";
	echo "<script>window.location='materialtypeRegform.php'</script>";
}

else {
	$array= mysqli_fetch_array($select);
}

}

// check materialtypeid to show data---------------------------------------



// update table-----------------------------------

if (isset($_POST[btnupdate])) {
	$update= "UPDATE materialtype SET (materialtype='$_POST['materialtype']', description= '$_POST['description']'";

		$execute= mysqli_query($dbs, $update);

		if ($execute) {
			echo "<script> window.alert('Material Type Information was Updated Successfully.')</script>";
			echo "<script> window.location='supplierUpdateform.php'</script>";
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
	<title>Material Type Update</title>
</head>
<body>

	<div>
		<a href="materialtypeRegform.php">Back</a>
	</div>

	<div> <!-- class="container center" -->

	<!-- START of reg form -->
		<form action="materialtypeUpdateform.php" method="post">
			<div> <!-- class="center" -->
				<h1>Material Type Update</h1>
			</div>
			<hr>
			
		<!-- Start of required info -->
			<div class="form-element">
				<label>Material Type ID</label>
				<input type="text" name="materialtypeid" value="<?php echo($array['materialtypeid']) ?>" required="" disabled="">

				<label>Material Type</label>
				<input type="text" name="materialtype" value="<?php echo($array['materialtype']) ?>" required="" autofocus="">

				<label>Description</label>
				<textarea><?php echo "$array['description']"; ?></textarea>

		<!-- Button Start -->
			<div>
				<button type="Submit" name="btnreg">Update</button>
				<button type="reset" name="btnclear">Clear All</button>
				</div>
		<!-- Button End -->

		</form>
	<!-- End of Reg form -->

	</div>

</body>
</html>