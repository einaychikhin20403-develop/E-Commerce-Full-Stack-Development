<?php 
session_start();
include("connect.php");

// check for login-----------------------------------

if (!isset($_SESSION['staffid'])) {
	echo "<script>window.alert('Let's log in first.)</script>";
	echo "<script>window.location='staffSigninform.php'</script>";
}

// check for login-----------------------------------




// Insert Data----------------------------------------

if (isset($_POST['btnreg'])) {
	$select= "SELECT * FROM supplier WHERE supplierid= $_POST['supplierid']";
	$executeselect= mysqli_query($dbs, $select);

	$count= mysqli_num_rows($executeselect);
	if ($count == true) {
		echo "<script> window.alert('The supplier is already registered.')</script>";
		echo "<script>window.location='supplierRegform.php'</script>";
	}

	else {
		$insert=" INSERT INTO supplier (suppliername, suppliermail, supplierphone, supplieraddress, supplierlicense, dateofpartnership) VALUES ('$_POST['suppliername']', '$_POST['suppliermail']', '$_POST['supplierphone']', '$_POST['staffpw']', '$_POST['staffsupplierlicense']', '$_POST['cbodateofpartnership']' )";

		$execute= mysqli_query($dbs, $insert);

		if ($execute) {
			echo "<script> window.alert('Account created successfully')</script>";
			echo "<script> window.location='staffRegform.php'</script>";
		}
		else{
			echo "<p>ERROR: Something went wrong.". mysqli_error($dbs). "</p>";
		}
	}
}

// Insert Data----------------------------------------

?>





<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="">
	<title>Supplier Registration</title>



<!-- Activate Date Picker Function -->

	<script type="text/javascript" src="DatePicker/datepicker.js"></script>
	<link rel="stylesheet" type="text/css" href="DatePicker/datepicker.css" />

<!-- Activate Date Picker Function -->



</head>
<body>


	<div> <!-- class="container center" -->

	<!-- START of reg form -->
		<form action="supplierRegform.php" method="post">
			<div> <!-- class="center" -->
				<h1>Supplier Registration</h1>
			</div>
			<hr>
			
		<!-- Start of required info -->
			<div class="form-element">
				<label>Name</label>
				<input type="text" name="suppliername" required="" autofocus="">

				<label>supplierlicense</label>
				<input type="text" name="staffsupplierlicense" required="">

				<label>dateofpartnership</label>
				<input type="text" name="dateofpartnership" onclick="showCalendar(calendar,this)">	

				<label>Email Address</label>
				<input type="Email" name="suppliermail" required="">
				
				<label>Phone Number</label>
				<input type="text" name="supplierphone" required="">
			</div>
		<!-- End of Required Info -->

		<!-- Button Start -->
			<div>
				<button type="Submit" name="btnreg">Submit</button>
				<button type="reset" name="btnclear">Clear All</button>
				</div>
		<!-- Button End -->

		</form>
	<!-- End of Reg form -->

	</div>



	<!-- Start of Supplier Display -->
	<div>
		<fieldset>
			<legend>Total Supplier List</legend>
			<?php 
			$query= "SELECT * FROM supplier WHERE supplierid= $_POST['supplierid']";
			$execute= mysqli_query($dbs, $query);
			$count= mysqli_num_rows($execute);
			if ($count==0) {
				echo "<p>No Record Exists.</p>";
				exit();
			}
			 ?>
			<table>
				<tr>
					<th>SUPPLIER ID</th>
					<th>PARTNERSHIP DATE</th>
					<th>NAME</th>
					<th>SUPPLIER LICENSE</th>
					<th>PHONE NUMBER</th>
					<th>EMAIL ADDRESS</th>
					<th>ADDRESS</th>
					<th>DATE OF SEPARATION</th>
					<th>ACTION</th>
				</tr>
				<?php 
                for ($i=0; $i < $count ; $i++)
                { 
                  $array= mysqli_fetch_array($execute);
                  $supplierid=$array['supplierid'];
                  $dateofpartnership=$array['dateofpartnership'];
                  $suppliername=$array['suppliername'];
                  $supplierlicense=$array['supplierlicense'];
                  $supplierphone= $array['supplierphone'];
                  $supplieraddress= $array['supplieraddress'];
                  $dateofseparation= $array['dateofseparation'];
                
                  echo "<tr>";
                    echo "<td>$supplierid</td>";
                    echo "<td>$dateofpartnership</td>";
                    echo "<td>$suppliername</td>";
                    echo "<td>$supplierlicense</td>";
                     echo "<td>$supplierphone</td>";
                      echo "<td>$supplieraddress</td>";
                    echo "<td>$dateofseparation</td>";
                    echo "<td>
                      <a href='supplierUpdateform.php?supplierid='$supplierid'>Edit</a>
                       <a href='supplierDelete.php?supplierid='$supplierid'>Delete</a>
                    </td>";
                    echo "</tr>";
                }
               ?>
			</table>
		</fieldset>
	</div>
	<!-- End of Supplier Display -->

</body>
</html>