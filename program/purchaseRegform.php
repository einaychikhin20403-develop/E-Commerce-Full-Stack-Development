<?php 
include("connect.php");
include("AutoID_Functions.php");
include("Purchase_Order)Functions.php");

// check for login-----------------------------------

if (!isset($_SESSION['staffid'])) {
	echo "<script>window.alert('Let's log in first.')</script>";
	echo "<script>window.location='staffSigninform.php'</script>";
}

// check for login-----------------------------------



// Add Material----------------------------------------

if (isset($_POST['btnAdd'])) {
	AddMaterial($_POST['materialid'], $_POST['materialname'], $_POST['unitprice'], $_POST['purchasequantity'], $_POST['subtotal']);
}

// Add Material----------------------------------------



// Remove Material----------------------------------------

if (isset($_GET['btn'])) {
	if ($_GET['btn']== 'remove') {
		RemoveMaterial($_GET['materialid'])
	}
	elseif ($btn=='clearall') {
		ClearAll();
	}
}

// Remove Material----------------------------------------




// Insert Data When Save----------------------------------------

if (isset($_POST['btnAdd'])) {
	// insert into purchase

	$insertpurchase= "INSERT INTO purchase (purchasedate, purchasemethod, supplierid, total, staffid) VALUES ($_POST['purchasedate'], $_POST['purchasemethod'], $_POST['supplierid'], $_POST['total'], $_POST['staffid'])";

	$execute= mysqli_query($insertpurchase);

	// insert into purchase



	// insert into purchasedetails

	$countpurchase= count($_SESSION['PurchaseFunction']);
	for ($row=0; $row < $countpurchase ; $row++) { 
		$materialid= $_SESSION['PurchaseFunction'][$row]['materialid'];
		$unitprice= $_SESSION['PurchaseFunction'][$row]['unitprice'];
		$purchasequantity= $_SESSION['PurchaseFunction'][$row]['purchasequantity'];
		$insertdetails= "INSERT INTO purchasedetails (materialid, purchasequantity, unitprice, description) VALUES($materialid, $purchasequantity, $unitprice, $description)";

		$execute= mysqli_query($insertdetails);
	}

	if ($execute) {
		echo "<script>window.alert('Purchase Records Are Saved.')</script>";
		unset($_SESSION['PurchaseFunction']);
	}
	else{
		echo "<p>Something went wrong.".mysqli_error($dbs)."</p>";
	}

	// insert into purchasedetails
}

// Insert Data When Save----------------------------------------

?>





<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="">
	<title>Record Purchases</title>



<!-- Activate Date Picker Function -->

	<script type="text/javascript" src="DatePicker/datepicker.js"></script>
	<link rel="stylesheet" type="text/css" href="DatePicker/datepicker.css" />

<!-- Activate Date Picker Function -->



</head>
<body>


	<div> <!-- class="container center" -->

	<!-- START of reg form -->
		<form action="purchaseRegform.php" method="post">
			<div> <!-- class="center" -->
				<h1>Record Purchases</h1>
			</div>
			<hr>
			
		<!-- Start of required info -->
			<div class="form-element">
				<label>Purchase ID</label>
				<input type="text" name="purchaseid" value="<?php echo AutoID('purchase', 'purchaseid', 'PUR-', 6) ?>" disabled="">


				<label>Purchase Date</label>
				<input type="text" name="purchasedate" value="<?php echo date('d-m-y') ?>" onclick="showCalendar(calendar,this)" required="" disabled="">

				<label>PIC</label>
				<input type="text" name="staffid"  value="<?php echo($_SESSION['staffid']) ?>" required="" disabled="">
				<input type="text" name="staffid"  value="<?php echo($_SESSION['staffname']) ?>" required="" disabled="">		
				
				<label>Purchase Method</label>
				<select name="purchasemethod" required="">
					<option>--Choose Function--</option>
					<option>KBZ pay</option>
					<option>CB pay</option>
					<option>Cash Payment</option>
					<option>Check</option>
					<option>Petty cash</option>
				</select>

				<label>Purchase Material</label>
				<select>
					<option>--Choose Materials--</option>
					<?php $selectmaterial="SELECT * FROM material";
					$executematerial= mysqli_query($selectmaterial);
					$countmaterial= mysqli_num_rows($executematerial);

					for ($i=0; $i < $countmaterial ; $i++) { 
						$arraymaterial= mysql_fetch_array($executematerial);
						$materialid= $array['materialid'];
						$materialname= $array['materialname'];

						echo "<option value=$materialid>$materialname</option>";
					}
					?>
				</select>
				
				<label>Unit Price</label>
				<input type="number" name="unitprice" value="0" required="">
				
				<label>Quantity</label>
				<input type="Number" name="purchasequantity" value="0" required="">
				
				<label>Sub Total</label>
				<input type="decimal" name="subtotal" required="" disabled="">
							
			</div>
		<!-- End of Required Info -->

		<!-- Button Start -->
			<div>
				<button type="Submit" name="btnAdd">Add</button>
				<button type="reset" name="btnclear">Clear All</button>
				</div>
		<!-- Button End -->

		</form>
	<!-- End of Reg form -->

	</div>



	<!-- Start of Purchase Display -->

	<div>
		<fieldset>
			<legend>Purchase Material List</legend>
			<?php 
			if (!isset($_SESSION[''])) {
				echo "<p>No Record Exist.</p>";
			}

			 ?>
			<table>
				<tr>
					<td colspan="5">
						Supplier
					</td>
					<td>
						<select name="suppliername" required="">
					<option>--Choose Supplier--</option>
					<?php 
					$selectsupplier= "SELECT * FROM supplier";
					$executesupplier= mysqli_query($dbs, $selectsupplier);
					$countsupplier= mysqli_num_rows($executesupplier);

					for ($num=0; $num < $countsupplier; $num++) { 
						$arraysupplier= mysqli_fetch_array($executesupplier);
						$supplierid= $arraysupplier['supplierid'];
						$suppliername= $arraysupplier['suppliername'];
						echo "<option value='$supplierid'>$suppliername</option>";
					}
					 ?>
				</select>
					</td>
				</tr>
				<tr>
					<th>MATERIAL NAME</th>
					<th>UNIT PRICE</th>
					<th>QUANTITY</th>
					<th>SUBTOTAL</th>
					<th>#</th>
				</tr>
				<?php 
                $countpurchase= count($_SESSION['PurchaseFunction']);
				for ($row=0; $row < $countpurchase ; $row++) { 
					$materialid= $_SESSION['PurchaseFunction'][$row]['materialid'];
					$materialname= $_SESSION['PurchaseFunction'][$row]['materialname'];
					$unitprice= $_SESSION['PurchaseFunction'][$row]['unitprice'];
					$purchasequantity= $_SESSION['PurchaseFunction'][$row]['purchasequantity'];

					$subtotal= $_SESSION['PurchaseFunction'][$row]['unitprice'] * $_SESSION['PurchaseFunction'][$row]['purchasequantity'];

                  echo "<tr>";
                    echo "<td>$materialid</td>";
                    echo "<td>$materialname</td>";
                    echo "<td>$unitprice</td>";
                    echo "<td>$purchasequantity</td>";
                    echo "<td>$subtotal</td>";
                    echo "<td>
                      <a href='purchaseRegform.php?materialid='$materialid&btn=remove'>Remove</a>
                    </td>";
                    echo "</tr>";
                }
               ?>
               <tr>
					<td colspan="5">
						Total
					</td>
					<td>
						<input type="number" name="total" value="<?php echo CalculateTotal()*0.05+CalculateTotal() ?>">
					</td>
               </tr>
               <tr>
               	<td colspan="6">
               		<textarea placeholder="Description" name="description"></textarea>
               	</td>
               </tr>
			</table>
		</fieldset>
	</div>
	<!-- End of Staff Display -->

</body>
</html>