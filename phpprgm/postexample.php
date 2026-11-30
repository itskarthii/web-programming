<html>
<body>

<form method="post"
action="http://localhost/phpprgm/getexample.php">

Name: <input name="name">

<button type="submit">Send</button>

</form>

<?php

$name = $_POST['name'] ?? 'Guest';

$age = (int) ($_POST['age'] ?? 0);

echo "Hello, " . $name;

echo '<a href="getexample.php"><br>Enter another name</a>';

?>

</body>
</html>