<!-- STAFF PROFILE UPDATE by the staff -->

<?php 
include("happydayeveryday_db");
session_start();

// check for login-----------------------------------

if (!isset($_SESSION['staffid'])) {
	echo "<script>window.alert('Let's log in first.)</script>";
	echo "<script>window.location='staffSigninform.php'</script>";
}

// check for login-----------------------------------



// check staffid to show data---------------------------------------

if (isset($_GET['staffid'])) //Reg.php
{
	$select= mysqli_query($dbs, "SELECT * FROM staff WHERE staffid= $_GET['staffid']");

if ($select==false) {
	echo "<script>window.alert('Requested information does NOT exist.')</script>";
	echo "<script>window.location='dashboard.php'</script>";
}

else {
	$array= mysqli_fetch_array($select);
}

}

// check staffid to show data---------------------------------------




// update table-----------------------------------

if (isset($_POST[btnupdate])) {
	$encrypt= md5($_POST['staffpw']);

	$update= "UPDATE staff SET staffid= '$_POST['staffid']', staffimage= '$_POST['staffimage']', joineddate= '$_POST['joineddate']', staffname= '$_POST['staffname'], NRC= '$_POST['staffnrc']', role= '$_POST['cborole']', functions= '$_POST['cbofunctions']', staffmail= '$_POST['staffmail'], personalmail= '$_POST['personalmail']', staffpassword= '$encrypt', staffphone= '$_POST['staffphone']', altstaffphone= '$_POST['altstaffphone']', staffaddress= '$_POST['staffaddress']', altstaffaddress= '$_POST['altstaffaddress']', altstaffphone= '$_POST['altstaffphone']', staffdescription= '$_POST['staffdescription']', status= '$_POST['staffstatus']' WHERE staffid= $_POST['staffid']";

	$execute= mysqli_query($dbs, $update)

	if ($execute) {
		echo "<script>window.alert('Staff information is successfully updated.')</script>";
		echo "<script>window.location=staffProfile.php</script>";
	}
	else{
			echo "<p>ERROR: Something went wrong.". mysqli_error($dbs). "</p>";
		}
}

// update table-----------------------------------
 ?>



<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="">
	<title>Staff Information</title>
</head>
<body>
<div> <!-- class="container center" -->

	<div>
		<a href="dashboard.php">Back</a>
	</div>

	<!-- Start of update form -->
		<form action="staffUpdateform.php" method="post">
			<div> <!-- class="center" -->
				<h1>Staff Information</h1>
			</div>
			<hr>
			
		<!-- Start of required info -->
			<div class="form-element">
				<label>ID</label>
				<input type="number" name="staffid" value="<?php echo $array[staffid]?>" disabled="">

				<!-- image display -->

				<label>Name</label>
				<input type="text" name="staffname" value="<?php echo $array[staffname]?>" autofocus="" required="">

				<label>Joined Date</label>
				<input type="text" name="joineddate" value="<?php echo($array['joineddate'])?>" onclick="showCalendar(calendar,this)" disabled="">

				<label>NRC</label>
				<input type="text" name="staffnrc" value="<?php echo $array[NRC]?>" required="">

				<label>Role</label>
				<select name="cborole" value="<?php echo $array[role]?>" required="" disabled="">
					<option>--Choose Role--</option>
					<option>Manager</option>
					<option></option>
				</select>

				<label>Function</label>
				<select name="cbofunctions" value="<?php echo $array[functions]?>" required="" disabled="">
					<option>--Choose Function--</option>
				</select>

				<label>Email Address</label>
				<input type="Email" name="staffmail" value="<?php echo $array[staffmail]?>" placeholder="name@happydayeveryday.com" required="">
				
				<label>Email Address</label>
				<input type="Email" name="personalmail" value="<?php echo $array[personalmail]?>" required="">
							
				<label>Phone Number</label>
				<input type="text" name="staffphone" value="<?php echo $array[staffphone]?>">
				
				<label>Alternate Phone Number</label>
				<input type="text" name="altstaffphone" value="<?php echo $array[altstaffphone]?>">
				
				<label>Address</label>
				<textarea name="staffaddress" value="<?php echo $array[staffaddress]?>"></textarea>
				
				<label>Alternate Address</label>
				<textarea name="altstaffaddress" value="<?php echo $array[altstaffaddress]?>"></textarea>
				
				<label>Description</label>
				<textarea name="staffdescription"><?php echo "$array[staffdescription]"; ?></textarea>

				<label>Status</label>
				<select name="staffstatus" value="<?php echo $array[status]?>" disabled="">
				<option>Present</option>
				<option>Left</option>
				<option>Ban for a short period</option>
				<option>Ban for a long run</option>
				</select>
			</div>
		<!-- End of required info -->

		<!-- Button Start -->
			<div>
				<button type="Submit" name="btnupdate">Update</button>
				<button type="reset" name="btnclear">Clear All</button>
				<a href="#">Forgot Password?</a>
			</div>
		<!-- Button End -->

		</form>
	<!-- End of update form -->
</div>
</body>
</html>