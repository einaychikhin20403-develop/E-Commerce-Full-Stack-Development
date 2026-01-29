<?php 
session_start();
include('connect.php');

// check for login-----------------------------------

if (!isset($_SESSION['staffid'])) {
	echo "<script>window.alert('Let's log in first.)</script>";
	echo "<script>window.location='staffSigninform.php'</script>";
}

// check for login-----------------------------------

// check supplierid to show data---------------------------------------

if (isset($_GET['supplierid'])) //Reg.php
{
	$select= mysqli_query($dbs, "SELECT * FROM staff WHERE supplierid= $_GET['supplierid']");

if ($select==false) {
	echo "<script>window.alert('Requested information does NOT exist.')</script>";
	echo "<script>window.location='supplierRegform.php'</script>";
}

else {
	$array= mysqli_fetch_array($select);
}

}

// check supplierid to show data---------------------------------------



// update table-----------------------------------

if (isset($_POST[btnupdate])) {
	$update= "UPDATE supplier SET (suppliername='$_POST['suppliername']', suppliermail= '$_POST['suppliermail']', supplierphone= '$_POST['supplierphone']', supplieraddress= '$_POST['staffpw']', supplierlicense= '$_POST['supplierlicense']', dateofpartnership= '$_POST['dateofpartnership']', dateofseparation= '$_POST['dateofseparation']' WHERE supplierid= '$_POST['supplierid']'";

		$execute= mysqli_query($dbs, $update);

		if ($execute) {
			echo "<script> window.alert('Supplier Information was Updated Successfully.')</script>";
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
	<title>Supplier Information Update</title>



<!-- Activate Date Picker Function -->

	<script type="text/javascript" src="DatePicker/datepicker.js"></script>
	<link rel="stylesheet" type="text/css" href="DatePicker/datepicker.css" />

<!-- Activate Date Picker Function -->



</head>
<body>

<div> 

	<div>
		<a href="supplierRegform.php">Back</a>
	</div>

	<!-- Start of update form -->
		<form action="supplierUpdateform.php" method="post">
			<div> <!-- class="center" -->
				<h1>Supplier Information Update</h1>
			</div>
			<hr>
			
		<!-- Start of required info -->
			<div class="form-element">
				<label>ID</label>
				<input type="number" name="supplierid" value="<?php echo $array['supplierid']?>">

				<label>Name</label>
				<input type="text" name="suppliername" value="<?php echo $array['suppliername']?>" autofocus="" required="">

				<label>supplierlicense</label>
				<input type="text" name="supplierlicense" value="<?php echo $array['supplierlicense']?>" required="">

				<label>dateofpartnership</label>
				<input type="text" name="dateofpartnership" value="<?php echo ($array['dateofpartnership']) ?>" onclick="showCalendar('calendar,this')" required="">	
				<label>Email Address</label>
				<input type="Email" name="suppliermail" value="<?php echo($array['suppliermail']) ?>" required="">
				
				<label>Phone Number</label>
				<input type="text" name="supplierphone" value="<?php echo($array['supplierphone']) ?>" required="">

				<label>dateofseparation</label>
				<input type="text" name="dateofseparation" value="<?php echo($array['dateofseparation']) ?>" onclick="showCalendar(calendar,this)">
			</div>
		<!-- End of required info -->

		<!-- Button Start -->
			<div>
				<button type="Submit" name="btnupdate">Update</button>
				<button type="reset" name="btnclear">Clear All</button>
			</div>
		<!-- Button End -->

		</form>
	<!-- End of update form -->
</div>
</body>
</html>