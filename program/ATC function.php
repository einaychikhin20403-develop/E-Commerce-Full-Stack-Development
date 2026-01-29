<!-- add to cart functions -->
<?php 
if (isset($_SESSION[functionname])) {
	# condition2/3
	$index= IndexOf($prouductid);
	#con2
	if ($index==-1) {
		# code...
	}
	#con3
	else{

	}
}
else {
	# condition1
	$_SESSION['functionname']= array(); //create session array
	$_SESSION[functionname][0]['dbscol']
}

// function IndexOf ($prouductid)
// {

// }

 ?>
