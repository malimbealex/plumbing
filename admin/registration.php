<?php
/*
Author: Javed Ur Rehman
Website: http://www.allphptricks.com/
*/
?>

<!DOCTYPE html>
<html>
<head>
 <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>registration - ProFlow Plumbing</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>
<?php
	session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';
$conn = mysqli_connect("localhost","root","","plumbing_db");
    // If form submitted, insert values into the database.
    if (isset($_REQUEST['username'])){
		$username = stripslashes($_REQUEST['username']); // removes backslashes
		$username = mysqli_real_escape_string($conn,$username); //escapes special characters in a string
		$email = stripslashes($_REQUEST['email']);
		$email = mysqli_real_escape_string($conn,$email);
		$password = stripslashes($_REQUEST['password']);
		$password = mysqli_real_escape_string($conn,$password);
        $full_name = stripslashes($_REQUEST['full_name']);
		$full_name = mysqli_real_escape_string($conn,$full_name);
         $role = stripslashes($_REQUEST['role']);
		$role = mysqli_real_escape_string($conn,$role);

		$trn_date = date("Y-m-d H:i:s");
        $query = "INSERT into `admin_users` (username, email, password, full_name, role) VALUES ('$username', '$email', '".md5($password)."', '$full_name', '$role')";
        $result = mysqli_query($conn,$query);
        if($result){
            echo "<div class='form'><h3>You are registered successfully.</h3><br/>Click here to <a href='login.php'>Login</a></div>";
        }
    }else{
?>

<div class="form">
<h1>Registration</h1>
<form name="registration" action="registration.php" method="post">
<input type="text" name="username" placeholder="Username" required />
<input type="email" name="email" placeholder="Email" required />
<input type="password" name="password" placeholder="Password" required />
<input type="text" name="full_name" placeholder="full_name" required />
<input type="text" name="role" placeholder="role" required />
<input type="submit" name="submit" value="Register" />
</form>
<br /><br />
<a href="http://www.allphptricks.com/simple-user-registration-login-script-in-php-and-mysqli/">Tutorial Link</a> <br /><br />
For More Web Development Tutorials Visit: <a href="http://www.allphptricks.com/">AllPHPTricks.com</a>
</div>
<?php } ?>
</body>
</html>
