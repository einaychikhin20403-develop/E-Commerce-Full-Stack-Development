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




// Insert Data----------------------------------------

if (isset($_POST['btnreg'])) {
	$select= "SELECT * FROM material WHERE materialid= {$_POST['materialid']} ";
	$executeselect= mysqli_query($dbs, $select);

	$count= mysqli_num_rows($executeselect);
	if ($count == true) {
		echo "<script> window.alert('The material is already registered.')</script>";
		echo "<script>window.location='materialnameRegform.php'</script>";
	}

	else {
		$insert="INSERT INTO material (materialname, materialtypeid, totalquantity, remark) VALUES ({$_POST['materialname']}, {$_POST['materialtypeid']}, {$_POST['totalquantity']}, {$_POST['remark']}";

		$execute= mysqli_query($dbs, $insert);

		if ($execute) {
			echo "<script> window.alert('Material Registered Successfully')</script>";
			echo "<script> window.location='materialnameRegform.php'</script>";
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
	<title>Material Registration</title>
</head>
<body>


	<div> <!-- class="container center" -->

	<!-- START of reg form -->
		<form action="materialRegform.php" method="post">
			<div> <!-- class="center" -->
				<h1>Material Registration</h1>
			</div>
			<hr>
			
		<!-- Start of required info -->
			<div class="form-element">
				<label>Material Name</label>
				<input type="text" name="materialname" required="" autofocus="">

				<label>Material Type</label>
				<select>
					<option></option>
				</select>

				<label>Total Quantity</label>
				<input type="number" name="totalquantity">

				<label>Remark</label>
				<input type="text" name="remark">

		<!-- Button Start -->
			<div>
				<button type="Submit" name="btnreg">Submit</button>
				<button type="reset" name="btnclear">Clear All</button>
				</div>
		<!-- Button End -->

		</form>
	<!-- End of Reg form -->

	</div>



	<!-- Start of Material Display -->
	<div>
		<fieldset>
			<legend>Total Material List</legend>
			<?php 
			$query= "SELECT * FROM material WHERE materialid= $_POST['materialid']";
			$execute= mysqli_query($dbs, $query);
			$count= mysqli_num_rows($execute);
			if ($count==0) {
				echo "<p>No Record Exists.</p>";
				exit();
			}
			 ?>
			<table>
				<tr>
					<th>MATERIAL ID</th>
					<th>MATERIAL NAME</th>
					<th>MATERIAL TYPE</th>
					<th>TOTAL QUANTITY</th>
					<th>ACTION</th>
				</tr>
				<?php 
                for ($i=0; $i < $count ; $i++)
                { 
                  $array= mysqli_fetch_array($execute);
                  $materialid=$array['materialid'];
                  $materialname=$array['materialname'];
                  $totalquantity=$array['totalquantity'];
                  $materialtypeid=$array['materialtypeid'];
                  $remark=$array['remark'];
                
                  echo "<tr>";
                    echo "<td>$materialid</td>";
                    echo "<td>$materialname</td>";
                    echo "<td>$totalquantity</td>";
                    echo "<td>$materialtypeid</td>";
                    echo "<td>$remark</td>";
                    echo "<td>
                      <a href='materialUpdateform.php?materialid='$materialid'>Edit</a>
                      <a href='materialDelete.php?materialid='$materialid'>Delete</a>
                    </td>";
                    echo "</tr>";
                }
               ?>
			</table>
		</fieldset>
	</div>
	<!-- End of Material Type Display -->

</body>
</html>