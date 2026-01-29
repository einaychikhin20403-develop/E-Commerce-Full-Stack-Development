<!-- customer logout -->
<?php 
session_start();
session_destroy();
echo "<script>window.alert('Do you want to log out.')</script>";
echo "<script>window.location='index.php'</script>";
 ?>