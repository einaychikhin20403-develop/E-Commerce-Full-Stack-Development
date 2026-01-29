<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title>Signup</title>
</head>
<body>
<div class="container center">
	<form action="customerRegform.php" method="post">
		<div class="center">
			<h1>SIGN UP</h1>
		</div>
		<hr>
		<div class="form-element">
			<label>Username</label>
			<input type="text" name="Username" required="" autofocus="">
			<label>Email</label>
			<input type="Email" name="Usermail" required="">
			<label>Password</label>
			<input type="Password" name="userpw" required="">
		</div>
		<p>By creating an account you agree to our <span><a href="#" class="link">Terms & Privacy</a></span>.</p>
		<button type="Submit" class="btnReg">Submit</button>
		<button type="reset" class="btnReg">Cancel</button>
		<div>
    <p>Already have an account? <a href="#" class="link">Sign in</a>.</p>
  </div>
	</form>
</div>
</body>
</html>