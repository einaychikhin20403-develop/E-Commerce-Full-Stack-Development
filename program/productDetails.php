<!-- Product Details -->
<?php 
session_start();
include('dbs.php');
// include('header.php');

// check for login-----------------------------------

if (!isset($_SESSION['staffid'])) {
    echo "<script>window.alert('Let's log in first.')</script>";
    echo "<script>window.location='staffSigninform.php'</script>";
}

// check for login-----------------------------------



// check for productid-----------------------------------

$productid= $_GET['productid'];
$select= "SELECT * FROM product WHERE productid=$productid";
$execute= mysqli_query($select);
$array= mysqli_fetch_array($execute);

$productimage1= $array['productimage1'];
$productimage2= $array['productimage2'];
$productimage3= $array['productimage3'];

list($width,$height)=getimagesize($ProductImage1);
$w=$width/1.5;
$h=$height/1.5;

// check for productid-----------------------------------

 ?>


 <!DOCTYPE html>
 <html>
 <head>
 	<title>Product Details</title>
 </head>
 <body>
 <form action="productDetails.php" method="post">
 	<table>
 		<tr>
 			<td>
 				<img src="<?php echo $productimage1 ?>" width="<?php echo $w ?>" height="<?php echo $h ?>">
 			</td>
 			<td>
 				<img src="<?php echo $productimage2 ?>" width="106px" height="130px" onclick="document.getElementById('Pimage').src='<?php echo $productimage2 ?>'">
 			</td>
 			<td>
 				<img src="<?php echo $productimage3 ?>" width="106px" height="130px" onclick="document.getElementById('Pimage').src='<?php echo $productimage3 ?>'">
 			</td>
 			<td>
 				<fieldset>
 					<table>
 						<tr>
 							<h1>
 								<?php echo $array['productname']; ?>
 							</h1>
 						</tr>
 						<tr>
 						<b>
 						<?php echo $array['productprice']; ?>
 						</b>
 						</tr>
 						<tr>
 						<?php echo $array['description']; ?>
 						</tr>
 						<tr>
 							<?php echo $array['']; ?>
 						</tr>
 						<tr>
 						<a href=""><?php echo $array['productname']; ?></a>
 						</tr>
 					</table>
 				</fieldset>
 			</td>
 		</tr>
 	</table>
 </form>
 </body>
 </html>