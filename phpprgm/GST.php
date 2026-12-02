<html>
<body>

<form method="post">
    Enter Amount:
    <input type="number" name="amount">
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $amount = $_POST['amount'];
    $gst = $amount * 18 / 100;
    $total = $amount + $gst;

    echo "Original Amount: Rs. $amount <br>";
    echo "GST Amount: Rs. $gst <br>";
    echo "Final Amount: Rs. $total";
}
?>

</body>
</html>