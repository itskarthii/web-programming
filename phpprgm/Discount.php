<html>
<body>

<form method="post">
    Enter Shopping Amount:
    <input type="number" name="amount">
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $amount = $_POST['amount'];

    if($amount >= 5000)
    {
        $discount = $amount * 20 / 100;
    }
    else if($amount >= 3000)
    {
        $discount = $amount * 10 / 100;
    }
    else if($amount >= 1000)
    {
        $discount = $amount * 5 / 100;
    }
    else
    {
        $discount = 0;
    }

    $total = $amount - $discount;

    echo "Shopping Amount: Rs. $amount <br>";
    echo "Discount: Rs. $discount <br>";
    echo "Final Amount: Rs. $total";
}
?>

</body>
</html>