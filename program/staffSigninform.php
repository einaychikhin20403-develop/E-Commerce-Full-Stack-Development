<?php 
session_start();
include('connect.php');


if (isset($_POST['btnsignin'])) {
	$staffmail=$_POST['staffmail'];
	$pw=$_POST['staffpw'];
	$encrypt= md5($pw);

	$select= "SELECT * FROM staff WHERE staffmail= '$staffmail' AND staffpassword= '$encrypt'";
	$execute= mysqli_query($dbs, $select);


	$count= mysqli_num_rows($execute);
	$array= mysql_fetch_array($execute);
	if ($count==1) {
		$_SESSION['staffid']= $array['staffid'];
		$_SESSION['staffimage']= $array['staffimage'];
		$_SESSION['staffname']= $array['staffname'];
		$_SESSION['staffmail']= $array['staffmail'];
		$_SESSION['personalmail']= $array['personalmail'];
		$_SESSION['staffpw']= $array['staffpassword'];
		$_SESSION['NRC']= $array['NRC'];
		$_SESSION['function']= $array['function'];
		$_SESSION['role']= $array['role'];
		$_SESSION['formerrole']= $array['formerrole'];
		$_SESSION['joineddate']= $array['joineddate'];
		$_SESSION['staffphone']= $array['staffphone'];
		$_SESSION['altstaffphone']= $array['altstaffphone'];
		$_SESSION['staffaddress']= $array['staffaddress'];
		$_SESSION['altstaffaddress']= $array['altstaffaddress'];
		$_SESSION['staffdescription']= $array['staffdescription'];
		$_SESSION['staffstatus']= $array['staffstatus'];
		$_SESSION['leftdate']= $array['leftdate'];
		// $_SESSION['productionid']= $array['productionid'];
		echo "<script>window.alert('Welcome Dear.')</script>";
		echo "<script>window.location='dashboard.php'</script>";

	}
	else{
		if (isset($_SESSION['error']) {
			$error= $_SESSION['error'];
			if ($error==1) {
				$_SESSION['error']=2;
				echo "<script>window.alert('Please try again.')</script>";
			}
			if ($error==2) {
				echo "<script>Let's try log in after 10 minutes.</script>";
			}
			else{
				$_SESSION['error']=1;
				echo "<script>window.alert('Please try again.')</script>";
			}
		}
	}

}

 ?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title>Signin</title>
</head>
<body>
<div class="container center">
	<form action="staffSigninform.php" method="post">
		<div class="center">
			<h1>SIGN IN</h1>
		</div>
		<hr>
		<div class="form-element">
			<label>Email</label>
			<input type="Email" name="staffmail" required="" autofocus="">
			<label>Password</label>
			<input type="Password" name="staffpw" required="">
		</div>
		<div>
		<button type="Submit" name="btnsignin">Sign in</button>
		<button type="reset" name="btncancel">Cancel</button>
  </div>
	</form>
</div>
</body>
</html>