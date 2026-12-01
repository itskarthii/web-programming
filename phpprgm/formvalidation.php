<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
</head>

<body bgcolor="lightblue">
<center>
<h2>Registration Form</h2>

<form method="POST">

    Name:
    <input type="text" name="name">
    <br><br>

    Age:
    <input type="number" name="age">
    <br><br>

    Phone Number:
    <input type="text" name="phone" maxlength="10">
    <br><br>

    Email:
    <input type="text" name="email">
    <br><br>

    Address:
    <textarea name="address"></textarea>
    <br><br>

    Password:
    <input type="password" name="password">
    <br><br>

    <input type="submit" name="submit" value="Register">

</form>

<?php

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    $errors = [];
    if(empty($name))
    {
        $errors[] = "Name is required";
    }
    elseif(!preg_match("/^[a-zA-Z ]+$/", $name))
    {
        $errors[] = "Invalid name";
    }

    if(empty($age))
    {
        $errors[] = "Age is required";
    }
    elseif($age < 1 || $age > 120)
    {
        $errors[] = "Invalid age";
    }

    // Phone number validation
    if(empty($phone))
    {
        $errors[] = "Phone number is required";
    }
    elseif(!preg_match("/^[0-9]{10}$/", $phone))
    {
        $errors[] = "Phone number must contain exactly 10 digits";
    }

    if(empty($email))
    {
        $errors[] = "Email is required";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL) ||
           !preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email))
    {
        $errors[] = "Please enter a valid Gmail address";
    }

    if(empty($address))
    {
        $errors[] = "Address is required";
    }
    if(empty($password))
    {
        $errors[] = "Password is required";
    }
    elseif(strlen($password) < 8)
    {
        $errors[] = "Password must contain at least 8 characters";
    }
    if(!empty($errors))
    {
        $message = implode("\n", $errors);

        echo "<script>
                alert(" . json_encode($message) . ");
              </script>";
    }
    else
    {
        echo "<script>
                alert('Successfully Registered!');
              </script>";
    }
}

?>
</center>
</body>
</html>