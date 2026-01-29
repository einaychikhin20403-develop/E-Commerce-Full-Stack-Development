<!-- MATERIAL TYPE REGISTRATION-->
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
	$select= "SELECT * FROM materialtype WHERE materialtypeid= $_POST['materialtypeid']";
	$executeselect= mysqli_query($dbs, $select);

	$count= mysqli_num_rows($executeselect);
	if ($count == true) {
		echo "<script> window.alert('The material type is already registered.')</script>";
		echo "<script>window.location='materialtypeRegform.php'</script>";
	}

	else {
		$insert=" INSERT INTO material (materialtype, description) VALUES ('$_POST['materialtype']', '$_POST['description']'";

		$execute= mysqli_query($dbs, $insert);

		if ($execute) {
			echo "<script> window.alert('Material Type Registered Successfully')</script>";
			echo "<script> window.location='materialtypeRegform.php'</script>";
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
	<title>Material Type Registration</title>
</head>
<body>


	<div> <!-- class="container center" -->

	<!-- START of reg form -->
		<form action="materialtypeRegform.php" method="post">
			<div> <!-- class="center" -->
				<h1>Material Type Registration</h1>
			</div>
			<hr>
			
		<!-- Start of required info -->
			<div class="form-element">
				<label>Material Type</label>
				<input type="text" name="materialtype" required="" autofocus="">

				<label>Description</label>
				<textarea></textarea>

		<!-- Button Start -->
			<div>
				<button type="Submit" name="btnreg">Submit</button>
				<button type="reset" name="btnclear">Clear All</button>
				</div>
		<!-- Button End -->

		</form>
	<!-- End of Reg form -->

	</div>



	<!-- Start of Material Type Display -->
	<div>
		<fieldset>
			<legend>Total Material Type List</legend>
			<?php 
			$query= "SELECT * FROM material WHERE materialtypeid= $_POST['materialtypeid']";
			$execute= mysqli_query($dbs, $query);
			$count= mysqli_num_rows($execute);
			if ($count==0) {
				echo "<p>No Record Exists.</p>";
				exit();
			}
			 ?>
			<table>
				<tr>
					<th>MATERIAL TYPE ID</th>
					<th>MATERIAL TYPE</th>
					<th>DESCRIPTION</th>
					<th>ACTION</th>
				</tr>
				<?php 
                for ($i=0; $i < $count ; $i++)
                { 
                  $array= mysqli_fetch_array($execute);
                  $materialtypeid=$array['materialtypeid'];
                  $materialtype=$array['materialtype'];
                  $description=$array['description'];
                
                  echo "<tr>";
                    echo "<td>$materialtypeid</td>";
                    echo "<td>$description</td>";
                    echo "<td>
                      <a href='materialtypeUpdateform.php?materialtypeid='$materialtypeid'>Edit</a>
                      <a href='materialtypeDelete.php?materialtypeid='$materialtypeid'>Edit</a>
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