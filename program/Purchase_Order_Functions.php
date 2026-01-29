<?php  
function AddProduct($productid,$unitprice,$quantity, $subtotal)
{
	include('connect.php');

	$query="SELECT * FROM product
		 	WHERE productid='$productid'";
	$execute=mysqli_query($dbs,$query);
	$count=mysqli_num_rows($execute); 
	$rows=mysqli_fetch_array($execute);



	// product does not exist in dbs----------------------------

	if($count < 1) 
	{
		echo "<p>No Product Information Found!</p>";
		exit();
	}

	// product does not exist in dbs----------------------------



	// check quantity----------------------------

	if($quantity < 1) 
	{
		echo "<p>Please enter correct quantity to quantity!</p>";
		exit();
	}

	// check quantity----------------------------


	// add items to table----------------------------

	if(isset($_SESSION['Purchase_Functions'])) 
	{
		$index=IndexOf($productid); // check array index for existing items

		//Condi 2
		if ($index == -1) 
		{
			$count=count($_SESSION['Purchase_Functions']);

			$_SESSION['Purchase_Functions'][$count]['productid']=$productid;
			$_SESSION['Purchase_Functions'][$count]['productname']=$rows['productname'];
			$_SESSION['Purchase_Functions'][$count]['unitprice']=$unitprice;
			$_SESSION['Purchase_Functions'][$count]['quantity']=$quantity;
			$_SESSION['Purchase_Functions'][$count]['subtotal']=$subtotal;
		}
		//Condi 3
		else
		{
			$_SESSION['Purchase_Functions'][$index]['quantity']+=$quantity;
		}
	}
	else
	{
		//Condi 1
		$_SESSION['Purchase_Functions']=array();

		$_SESSION['Purchase_Functions'][0]['productid']=$productid;
		$_SESSION['Purchase_Functions'][0]['productname']=$rows['productname'];
		$_SESSION['Purchase_Functions'][0]['unitprice']=$unitprice;
		$_SESSION['Purchase_Functions'][0]['quantity']=$quantity;
		$_SESSION['Purchase_Functions'][0]['subtotal']=$subtotal;
	}

	// add items to table----------------------------

	echo "<script>window.location='purchaseRegform.php'</script>";
}



// remove items----------------------------

function RemoveProduct($productid)
{
	$index=IndexOf($productid);

	unset($_SESSION['Purchase_Functions'][$index]);
	$_SESSION['Purchase_Functions']=array_values($_SESSION['Purchase_Functions']);
	echo "<script>window.location='purchaseRegform.php'</script>";
}

// remove items----------------------------



// empty items----------------------------

function ClearAll()
{
	unset($_SESSION['Purchase_Functions']);
	echo "<script>window.location='purchaseRegform.php'</script>";
}

// empty items----------------------------



// calculate total----------------------------

function Calculatetotal()
{
	$total=0;

	$size=count($_SESSION['Purchase_Functions']);

	for($i=0;$i<$size;$i++) 
	{ 
		$unitprice=$_SESSION['Purchase_Functions'][$i]['unitprice'];
		$quantity=$_SESSION['Purchase_Functions'][$i]['purchase'];

		$total+=($unitprice * $quantity);
	}

	return $total;
}

// calculate total----------------------------



// calculate total quantity----------------------------

function CalculateTotalQuantity()
{
	$TotalQuantity=0;

	$size=count($_SESSION['Purchase_Functions']);

	for($i=0;$i<$size;$i++) 
	{ 
		$quantity=$_SESSION['Purchase_Functions'][$i]['purchase'];

		$TotalQuantity+=$quantity;
	}

	return $TotalQuantity;
}

// calculate total quantity----------------------------



// check existing items----------------------------

function IndexOf($productid) //array index
{	
	if(!isset($_SESSION['Purchase_Functions'])) 
	{
		return -1;
	}

	$size=count($_SESSION['Purchase_Functions']);

	if ($size < 1) 
	{
		return -1;
	}

	for ($i=0; $i < $size; $i++) 
	{ 
		if ($productid == $_SESSION['Purchase_Functions'][$i]['productid']) 
		{
			return $i;
		}
	}
	return -1;
}

// check existing items----------------------------

?>