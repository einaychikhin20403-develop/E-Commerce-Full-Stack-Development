<?php  
function AddProduct($ProductID,$BuyQuantity)
{
	include('connect.php');

	$query="SELECT * FROM Product
		 	WHERE ProductID='$ProductID'";
	$ret=mysqli_query($connection,$query);
	$count=mysqli_num_rows($ret); 
	$rows=mysqli_fetch_array($ret);

	if($count < 1) 
	{
		echo "<p>No Product Information Found!</p>";
		exit();
	}

	if($BuyQuantity < 1) 
	{
		echo "<p>Please enter correct quantity to purchase!</p>";
		exit();
	}

	if(isset($_SESSION['ShoppingCart_Functions'])) 
	{
		$index=IndexOf($ProductID);

		//Condi 2
		if ($index == -1) 
		{
			$count=count($_SESSION['ShoppingCart_Functions']);

			$_SESSION['ShoppingCart_Functions'][$count]['ProductID']=$ProductID;
			$_SESSION['ShoppingCart_Functions'][$count]['BuyQuantity']=$BuyQuantity;

			$_SESSION['ShoppingCart_Functions'][$count]['Price']=$rows['Price'];
			$_SESSION['ShoppingCart_Functions'][$count]['ProductName']=$rows['ProductName'];
			$_SESSION['ShoppingCart_Functions'][$count]['ProductImage1']=$rows['ProductImage1'];
		}
		//Condi 3
		else
		{
			$_SESSION['ShoppingCart_Functions'][$index]['BuyQuantity']+=$BuyQuantity;
		}
	}
	else
	{
		//Condi 1
		$_SESSION['ShoppingCart_Functions']=array(); // Creating Session Array 

		$_SESSION['ShoppingCart_Functions'][0]['ProductID']=$ProductID;
		$_SESSION['ShoppingCart_Functions'][0]['BuyQuantity']=$BuyQuantity;

		$_SESSION['ShoppingCart_Functions'][0]['Price']=$rows['Price'];
		$_SESSION['ShoppingCart_Functions'][0]['ProductName']=$rows['ProductName'];
		$_SESSION['ShoppingCart_Functions'][0]['ProductImage1']=$rows['ProductImage1'];
	}

	echo "<script>window.location='Shopping_Cart.php'</script>";
}

function RemoveProduct($ProductID)
{
	$index=IndexOf($ProductID);

	unset($_SESSION['ShoppingCart_Functions'][$index]);
	$_SESSION['ShoppingCart_Functions']=array_values($_SESSION['ShoppingCart_Functions']);
	echo "<script>window.location='Shopping_Cart.php'</script>";
}

function Clearall()
{
	unset($_SESSION['ShoppingCart_Functions']);
	echo "<script>window.location='Shopping_Cart.php'</script>";
}

function CalculateTotalAmount()
{
	$TotalAmount=0;

	$size=count($_SESSION['ShoppingCart_Functions']);

	for($i=0;$i<$size;$i++) 
	{ 
		$Price=$_SESSION['ShoppingCart_Functions'][$i]['Price'];
		$BQuantity=$_SESSION['ShoppingCart_Functions'][$i]['BuyQuantity'];

		$TotalAmount+=($Price * $BQuantity);
	}

	return $TotalAmount;
}

function CalculateVAT()
{
	$VAT=CalculateTotalAmount() * 0.05;

	return $VAT;
}

function CalculateTotalQuantity()
{
	$TotalQuantity=0;

	$size=count($_SESSION['ShoppingCart_Functions']);

	for($i=0;$i<$size;$i++) 
	{ 
		$BQuantity=$_SESSION['ShoppingCart_Functions'][$i]['BuyQuantity'];

		$TotalQuantity+=$BQuantity;
	}

	return $TotalQuantity;
}

function IndexOf($ProductID)
{	
	if(!isset($_SESSION['ShoppingCart_Functions'])) 
	{
		return -1;
	}

	$size=count($_SESSION['ShoppingCart_Functions']);

	if ($size < 1) 
	{
		return -1;
	}

	for ($i=0; $i < $size; $i++) 
	{ 
		if ($ProductID == $_SESSION['ShoppingCart_Functions'][$i]['ProductID']) 
		{
			return $i;
		}
	}
	return -1;
}
?>