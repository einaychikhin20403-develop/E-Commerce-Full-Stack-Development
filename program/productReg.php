<!-- Product Registration -->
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
	$select= "SELECT * FROM product";
	$executeselect= mysqli_query($dbs, $select);

	$count= mysqli_num_rows($executeselect);
	if ($count == true) {
		echo "<script> window.alert('The product is already registered.')</script>";
		echo "<script>window.location='productnameRegform.php'</script>";
	}

	else {
		$productname= $_POST['productname'];
		$launcheddate= $_POST['launcheddate'];
		$productprice= $_POST['productprice'];
		$productdescription= $_POST['productdescription'];
		$shelflife= $_POST['shelflife'];
		$insert="INSERT INTO product (productname, launcheddate, productprice, productsize, productypeid, productdescription, shelflife, status) VALUES ('$productname', 'launcheddate', 'productprice', '$productdescription'";

		$execute= mysqli_query($dbs, $insert);

		if ($execute) {
			echo "<script> window.alert('product Registered Successfully')</script>";
			echo "<script> window.location='productnameRegform.php'</script>";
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
	<title>product Registration</title>
</head>
<body>


	<div> <!-- class="container center" -->

	<!-- START of reg form -->
		<form action="productRegform.php" method="post">
			<div> <!-- class="center" -->
				<h1>product Registration</h1>
			</div>
			<hr>
			
		<!-- Start of required info -->
			<div class="form-element">
				<label>product Name</label>
				<input type="text" name="productname" required="" autofocus="">

				<label>product Type</label>
				<select>
					<option></option>
				</select>

				<label>Total Quantity</label>
				<input type="number" name="productprice">

				<label>productdescription</label>
				<input type="text" name="productdescription">

		<!-- Button Start -->
			<div>
				<button type="Submit" name="btnreg">Submit</button>
				<button type="reset" name="btnclear">Clear All</button>
				</div>
		<!-- Button End -->

		</form>
	<!-- End of Reg form -->

	</div>



	<!-- Start of product Display -->
	<div>
		<fieldset>
			<legend>Total product List</legend>
			<?php 
			$query= "SELECT * FROM product WHERE productid= $_POST['productid']";
			$execute= mysqli_query($dbs, $query);
			$count= mysqli_num_rows($execute);
			if ($count==0) {
				echo "<p>No Record Exists.</p>";
				exit();
			}
			 ?>
			<table>
				<tr>
					<th>product ID</th>
					<th>product NAME</th>
					<th>product TYPE</th>
					<th>TOTAL QUANTITY</th>
					<th>ACTION</th>
				</tr>
				<?php 
                for ($i=0; $i < $count ; $i++)
                { 
                  $array= mysqli_fetch_array($execute);
                  $productid=$array['productid'];
                  $productname=$array['productname'];
                  $productprice=$array['productprice'];
                  $launcheddate=$array['launcheddate'];
                  $productdescription=$array['productdescription'];
                
                  echo "<tr>";
                    echo "<td>$productid</td>";
                    echo "<td>$productname</td>";
                    echo "<td>$productprice</td>";
                    echo "<td>$launcheddate</td>";
                    echo "<td>$productdescription</td>";
                    echo "<td>
                      <a href='productUpdateform.php?productid='$productid'>Edit</a>
                      <a href='productDelete.php?productid='$productid'>Delete</a>
                    </td>";
                    echo "</tr>";
                }
               ?>
			</table>
		</fieldset>
	</div>
	<!-- End of product Type Display -->

</body>
</html>