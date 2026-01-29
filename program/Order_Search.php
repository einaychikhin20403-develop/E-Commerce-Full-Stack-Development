<?php  
session_start();
include('connect.php');
include('AutoID_Functions.php');
include('Purchase_Order_Functions.php');

if(isset($_POST['btnSearch'])) 
{
	$rdoSearchType=$_POST['rdoSearchType'];

	if($rdoSearchType == 1) 
	{
		$cboOrderID=$_POST['cboOrderID'];

		$query="SELECT o.*, c.CustomerID,c.CustomerName
				FROM orders o, customer c
				WHERE o.OrderID='$cboOrderID'
				AND o.CustomerID=c.CustomerID  
				";
		$ret=mysqli_query($connection,$query);
	}
	elseif($rdoSearchType == 2)
	{
		$From=date('Y-m-d',strtotime($_POST['txtFrom']));
		$To=date('Y-m-d',strtotime($_POST['txtTo']));

		$query="SELECT o.*, c.CustomerID,c.CustomerName
				FROM orders o, customer c
				WHERE o.OrderDate BETWEEN '$From' AND '$To'
				AND o.CustomerID=c.CustomerID  
				";
		$ret=mysqli_query($connection,$query);
	}
	elseif($rdoSearchType == 3)
	{
		$cboStatus=$_POST['cboStatus'];

		$query="SELECT o.*, c.CustomerID,c.CustomerName
				FROM orders o, customer c
				WHERE o.Status='$cboStatus'
				AND o.CustomerID=c.CustomerID   
				";
		$ret=mysqli_query($connection,$query);
	}
}
elseif (isset($_POST['btnShowall'])) 
{
	$query="SELECT o.*, c.CustomerID,c.CustomerName
			FROM orders o, customer c
			WHERE o.CustomerID=c.CustomerID 
			";
	$ret=mysqli_query($connection,$query);
}
else
{
	$Today=date('Y-m-d');

	$query="SELECT o.*, c.CustomerID,c.CustomerName
			FROM orders o, customer c
			WHERE o.OrderDate='$Today'
			AND o.CustomerID=c.CustomerID 
			";
	$ret=mysqli_query($connection,$query);
}

?>

<!DOCTYPE html>
<html>
<head>
	<title>Order Search & Report</title>
	<script type="text/javascript" src="DatePicker/datepicker.js"></script>
	<link rel="stylesheet" type="text/css" href="DatePicker/datepicker.css" />
</head>
<body>
<form action="Order_Search.php" method="post">
<fieldset>
<legend>Order Search Options :</legend>
<table cellpadding="5px">
<tr>
	<td>
		<input type="radio" name="rdoSearchType" value="1" checked />Search by ID
		<br/>
		<select name="cboOrderID">
			<option>--Choose OrderID--</option>
			<?php  
			$O_query="SELECT * FROM orders";
			$O_ret=mysqli_query($connection,$O_query);
			$O_count=mysqli_num_rows($O_ret);

			for ($i=0;$i<$O_count;$i++) 
			{ 
				$O_arr=mysqli_fetch_array($O_ret);
				$OrderID=$O_arr['OrderID'];
				echo "<option value='$OrderID' >$OrderID</option>";
			}
			?>
		</select>
	</td>
	<td>
		<input type="radio" name="rdoSearchType" value="2" />Search by Date
		<br/>
		From <input type="text" name="txtFrom" value="<?php echo date('Y-m-d') ?>" onClick="showCalender(calender,this)"/>
		To <input type="text" name="txtTo" value="<?php echo date('Y-m-d') ?>" onClick="showCalender(calender,this)" />
	</td>
	<td>
		<input type="radio" name="rdoSearchType" value="3" />Search by Status
		<br/>
		<select name="cboStatus">
			<option>Pending</option>
			<option>Confirmed</option>
		</select>
	</td>
	<td>
		<br/>
		<input type="submit" name="btnSearch" value="Search" />
		<input type="submit" name="btnShowall" value="Show All" />
		<input type="reset" value="Clear" />
	</td>
</tr>
</table>
<hr/>
<?php  
$count=mysqli_num_rows($ret);

if($count < 1) 
{
	echo "<p>No Order Record Found.</p>";
}
else
{
?>
	<table border="1" width="100%">
		<tr>
			<th>#</th>
			<th>OrderID</th>
			<th>OrderDate</th>
			<th>CustomerID</th>
			<th>Total Amount</th>
			<th>Total Quantity</th>
			<th>VAT</th>
			<th>Grand Total</th>
			<th>Status</th>
			<th>Action</th>
		</tr>
		<?php 
		for($i=0;$i<$count;$i++) 
		{ 
			$row=mysqli_fetch_array($ret);
			$OrderID=$row['OrderID'];

			echo "<tr>";
				echo "<td>" . ($i+1) . "</td>";
				echo "<td>". $OrderID ."</td>";
				echo "<td>". $row['OrderDate'] ."</td>";
				echo "<td>". $row['CustomerName'] ."</td>";
				echo "<td>". $row['TotalAmount'] ."</td>";
				echo "<td>". $row['TotalQuantity'] ."</td>";
				echo "<td>". $row['VAT'] ."</td>";
				echo "<td>". $row['GrandTotal'] ."</td>";
				echo "<td>". $row['Status'] ."</td>";
				echo "<td> 
						<a href='Order_Details.php?OrderID=$OrderID'>Details</a> 
					  </td>";
			echo "</tr>";
		}
		?>
	</table>
<?php
}
?>
<hr/>
</fieldset>
</fieldset>
</form>
</body>
</html>