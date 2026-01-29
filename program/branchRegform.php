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
	$select= "SELECT * FROM branch WHERE branchaddress= $_POST['branchaddress']";
	$executeselect= mysqli_query($dbs, $select);

	$count= mysqli_num_rows($executeselect);
	if ($count == true) {
		echo "<script> window.alert('The branch is already registered.')</script>";
		echo "<script>window.location='branchRegform.php'</script>";
	}

	else {
		$insert=" INSERT INTO branch (address, zipcode) VALUES ('$_POST['address']', '$_POST['zipcode']')";
	}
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
	<title>Branch Registration</title>
</head>
<body>


	<div> <!-- class="container center" -->

	<!-- START of reg form -->
		<form action="branchRegform.php" method="post">
			<div> <!-- class="center" -->
				<h1>Branch Registration</h1>
			</div>
			<hr>
			
		<!-- Start of required info -->
			<div class="form-element">
				<label>Address</label>
				<input type="text" name="address" required="" autofocus="">

				<label>zipcode</label>
				<input type="text" name="zipcode" required="">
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



	<!-- Start of Branch Display -->
	<div>
		<fieldset>
			<legend>Total Branch List</legend>
			<?php 
			$query= "SELECT * FROM branch WHERE branchid= $_POST['branchid']";
			$execute= mysqli_query($dbs, $query);
			$count= mysqli_num_rows($execute);
			if ($count==0) {
				echo "<p>No Record Exists.</p>";
				exit();
			}
			 ?>
			<table>
				<tr>
					<th>BRANCH ID</th>
					<th>ADDRESS</th>
					<th>ZIPCODE</th>
					<th>ACTION</th>
					<?php 
                for ($i=0; $i < $count ; $i++)
                { 
                  $array= mysqli_fetch_array($execute);
                  $branchid=$array['branchid'];
                  $address=$array['address'];
                  $zipcode=$array['zipcode'];
                  echo "<tr>";
                    echo "<td>$branchid</td>";
                    echo "<td>$address</td>";
                    echo "<td>$zipcode</td>";
                    echo "<td><a href='branchDelete.php?branchid=$branchid'>Delete</a></td>";
                    echo "</tr>";
              }
            ?>
			</table>
		</fieldset>
	</div>
	<!-- End of Supplier Display -->

</body>
</html>