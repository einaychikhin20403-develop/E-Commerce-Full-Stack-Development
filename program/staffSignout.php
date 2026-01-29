<!-- staff logout -->
<?php 
session_start();
session_destroy();
echo "<script>window.alert('Would you like to log out?')</script>";
echo "<script>window.location='staffRegform.php'</script>";
 ?>