<!-- code.php -->

<!-- Insert Statement -->
<?php 
inclue();
session_start();

$link= mysqli_connect("localhost", "root", "dbsname");

if (isset($_POST['btn'])) {
	$att= $_POST['name'];
	$att= $_POST['name'];
	$att= $_POST['name'];
	$att= $_POST['name'];

	// Upload Image-------------------------------

	$img1= $_FILES['filename']['imgname']; // filename will be the given name of the insert field
	$folder="foldername/";
	$path1= $folder . '_' . $img1 // save the image in the folder
	$copy= copy($_FILES['$img1']['tmp_name'], $path1);

	if (!$copied){
		echo "<p>The first image can not be uploaded.</p>";
	}

	// Upload Image-------------------------------

	$query= "INSERT INTO tbname (col1, col2, col3) VALUES ('$att', '$att', '$att', '$path1')";
	$execute= mysqli_query($link, $query);

	if ($execute) {
		// echo "Saved";
		$_SESSION['name']= "Notified message";
		header('Location: page.php');
	}

	else{
		$_SESSION['name']= "Notified message (failure)";
		header('Location: page.php');
	}
}

else{

}
 ?>
 <!-- Insert Statement -->


<!-- purchase_order function -->
 <?php 
function fname ($parameter1, $para2, $para3, $para4)
{
	include('');
	$query= "SELECT * FROM tbname WHERE Colname= '$parameter1'";
	$execute= mysqli_query($dbs, $query);
	$count= mysqli_num_rows($execute);
	$rows= mysqli_fetch_array($execute);

	if ($count < 1) {
		echo "No products found";
		exit();
	}
	else{

	}
}

  ?>
  <!-- purchase_order function -->