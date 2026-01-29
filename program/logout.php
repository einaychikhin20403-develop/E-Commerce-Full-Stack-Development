<!-- staff logout -->
<?php 
session_start();
session_destroy();
echo "<script>window.alert('Would you like to sign out?')</script>";
echo "<script>window.location='staffRegform.php'</script>";
 ?>