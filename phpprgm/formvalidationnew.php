<html>
<head> 
<title>Email Validation</title> 
</head>
<body bgcolor="lightyellow">
<center>
<h2>Email Validation</h2>
<form method="post">
<label>Name: </label>
<input type="text" name="name"  > <br><br>
<label>Email:</label>
<input type="email" name="email"> <br><br>
<label>Password:</label>
<input type="password" name="password"> <br><br>
<label>Confirm password:</label>
<input type="password" name="confirm"> <br><br>
<label>Age:</label>
<input type="number" name="age"  >
<br><br>

<label>Gender: </label>
<input type="radio" name="gender" value="male" checked> Male 
<input type="radio" name="gender" value="female"> Female
<br><br>
<label>Address: </label><br>
<textarea name="address" rows="4" cols="30"></textarea>
<br><br>
<label>Phone:</label>
<input type="number" name="phone"  >
<br><br>
<input type="submit" name="register" value="register">
<input type="reset" value="clear">
</form>

<?php
if(isset($_POST["register"]))
{
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];
    $age = $_POST["age"];
    $address = $_POST["address"];
    $phone = $_POST["phone"];
   $error = "";
    if(empty($name) || empty($email) || empty($password) || empty($confirm) || empty($age) || empty($address) || empty($phone))
    {
    $error .="All fields are required<br>";
	
    }
   if(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
	$error .="Invalid email address<br>";

    }
    if(strlen($password) < 6)
    {
        $error .="Password must contain at least 6 characters<br>";

    }
   if($password != $confirm)
    {
       $error .="Passwords do not match<br>";

    }
    if(!preg_match("/^[0-9]{10}$/", $phone))
    {
        $error .="Enter a valid 10-digit phone number<br>";

    }
   if(!preg_match("/^[a-zA-Z]+$/", $name))
    {
        $error .="Enter valid user name<br>";

    }
    if($error == "") {
        echo "success";
    } else {
        echo $error;
    }
}
?>
</body>
</html> 