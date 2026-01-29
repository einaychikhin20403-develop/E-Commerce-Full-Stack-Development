<!-- STAFF PROFILE UPDATE by the manager-->

<?php 
include('connect.php');
session_start();

// check for login-----------------------------------

if (!isset($_SESSION['staffid'])) {
	echo "<script>window.alert('Let's log in first.')</script>";
	echo "<script>window.location='staffSigninform.php'</script>";
}

// check for login-----------------------------------




// update table-----------------------------------

if (isset($_POS[btnupdate])) {
	$staffname= $_POST['staffname'];
	$joineddate= $_POST['joineddate'];
	$NRC= $_POST['NRC'];
	$role= $_POST['role'];
	$functions= $_POST['functions'];
	$staffmail= $_POST['staffmail'];
	$personalmail= $_POST['[personalmail'];
	$staffphone= $_POST['staffphone'];
	$altstaffphone= $_POST['altstaffphone'];
	$staffaddress= $_POST['staffaddress'];
	$altstaffaddress= $_POST['altstaffaddress'];
	$staffdescription= $_POST['staffdescription'];
	$staffstatus= $_POST['staffstatus'];
	$update= "UPDATE staff SET joineddate= '$joineddate', staffname= '$staffname, NRC= '$_POST['NRC']', role= '$_POST['role']', functions= '$_POST['functions']', staffmail= '$_POST['staffmail'], personalmail= '$_POST['personalmail']', staffphone= '$_POST['staffphone']', altstaffphone= '$_POST['altstaffphone']', staffaddress= '$_POST['staffaddress']', altstaffaddress= '$_POST['altstaffaddress']', staffdescription= '$_POST['staffdescription']', status= '$_POST['staffstatus']' WHERE staffid= $_POST['staffid']";

	$execute= mysqli_query($dbs, $update);

	if ($execute) {
		echo "<script>window.alert('Staff information is successfully updated.')</script>";
		echo "<script>window.location='staffUpdateform.php'</script>";
	}
	else{
			echo "<p>ERROR: Something went wrong.". mysqli_error($dbs). "</p>";
		}
}

// update table-----------------------------------



// check staffid---------------------------------------

if (isset($_GET['staffid'])) {
	$select= "SELECT * FROM staff WHERE staffid= $_GET['staffid']";
	$executeselect= mysqli_query($dbs,$select);
	$count=mysqli_num_rows($executeselect);
	$array= mysqli_fetch_array($executeselect);

	if ($count==0) {
		echo "<script>window.alert('ERROR: Information Not Found.')</script>";
		echo "<script>window.location='staffRegform.php'</script>";
	}

}

else{
	$_GET['staffid']="";
	echo "<script>window.location='staffRegform.php'</script>";
}

// check staffid---------------------------------------

 ?>



<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="">
	<title>Staff Information</title>



<!-- Activate Date Picker Function -->

	<script type="text/javascript" src="DatePicker/datepicker.js"></script>
	<link rel="stylesheet" type="text/css" href="DatePicker/datepicker.css" />

<!-- Activate Date Picker Function -->



</head>
<body>
<div> <!-- class="container center" -->

	<div>
		<button type="reset" name="btnclear"><a href="#">Back</a></button>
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
				<input type="text" name="joineddate" value="<?php echo date('Y-m-d') ?>" onclick="showCalendar(calendar,this)" disabled="">
				<input type="text" name="joineddate" value="<?php echo ($array['joineddate']) ?>" onclick="showCalendar(calendar,this)" required="">

				<label>NRC</label>
				<input type="text" name="NRC" value="<?php echo $array[NRC]?>" required="" readonly="">

				<label>Role</label>
				<select name="role" value="<?php echo $array[role]?>" required="">
					<option>--Choose Role--</option>
					<option>Manager</option>
					<option></option>
				</select>

				<label>Function</label>
				<select name="functions" value="<?php echo $array[functions]?>" required="">
					<option>--Choose Function--</option>
				</select>

				<label>Email Address</label>
				<input type="Email" name="staffmail" value="<?php echo $array[staffmail]?>" placeholder="name@happydayeveryday.com" required="">
				
				<label>Email Address</label>
				<input type="Email" name="personalmail" value="<?php echo $array[personalmail]?>" required="" readonly="">
							
				<label>Phone Number</label>
				<input type="text" name="staffphone" value="<?php echo $array[staffphone]?>" readonly="">
				
				<label>Alternate Phone Number</label>
				<input type="text" name="altstaffphone" value="<?php echo $array[altstaffphone]?>" readonly="">
				
				<label>Address</label>
				<textarea name="staffaddress" value="<?php echo $array[staffaddress]?>" readonly=""></textarea>
				
				<label>Alternate Address</label>
				<textarea name="altstaffaddress" value="<?php echo $array[altstaffaddress]?>" readonly=""></textarea>
				
				<label>Description</label>
				<textarea name="staffdescription"><?php echo "$array[staffdescription]"; ?></textarea>

				<label>Status</label>
				<select name="staffstatus" value="<?php echo $array[status]?>" required="">
				<option>Present</option>
				<option>Left</option>
				<option>Ban for a short period</option>
				<option>Ban for a long run</option>
				</select>

				<label>Left Date</label>
				<!-- date picker -->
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