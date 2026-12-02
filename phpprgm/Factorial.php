<html>
<body>

<form method="post">
    Enter a Number:
    <input type="number" name="num">
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $n = $_POST['num'];
    $fact = 1;

    for($i = 1; $i <= $n; $i++)
    {
        $fact = $fact * $i;
    }

    echo "Factorial = $fact";
}
?>

</body>
</html>