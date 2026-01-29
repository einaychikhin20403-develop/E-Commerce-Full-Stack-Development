<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title>Signin</title>
</head>
<body>
<div class="container center">
	<form action="customerSigninform.php" method="post">
		<div class="center">
			<h1>SIGN IN</h1>
		</div>
		<hr>
		<div class="form-element">
			<label>Email</label>
			<input type="Email" name="Usermail" required="" autofocus="">
			<label>Password</label>
			<input type="Password" name="Userpw" required="">
		</div>
		<div>
		<button type="Submit" class="btnReg">Sign in</button>
		<button type="reset" class="btnReg">Cancel</button>
    <p>Haven't had an account? <a href="customerRegform.php" class="link">Sign up</a>.</p>
  </div>
	</form>
</div>
</body>
</html>