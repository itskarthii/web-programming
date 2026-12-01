<html>
<body>

<h3>Income Tax Slabs</h3>

<table border="1" cellpadding="10">
    <tr>
        <th>Annual Income</th>
        <th>Tax Rate</th>
    </tr>
    <tr>
        <td>Up to ₹2,50,000</td>
        <td>0%</td>
    </tr>
    <tr>
        <td>₹2,50,001 - ₹5,00,000</td>
        <td>5%</td>
    </tr>
    <tr>
        <td>₹5,00,001 - ₹10,00,000</td>
        <td>20%</td>
    </tr>
    <tr>
        <td>Above ₹10,00,000</td>
        <td>30%</td>
    </tr>
</table>

<br>

<h3>Calculate Income Tax</h3>

<form method="post">
    Enter Annual Income:
    <input type="number" name="income" required>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $income = $_POST['income'];

    if($income <= 250000)
    {
        $rate = "0%";
        $tax = 0;
    }
    elseif($income <= 500000)
    {
        $rate = "5%";
        $tax = $income * 5 / 100;
    }
    elseif($income <= 1000000)
    {
        $rate = "20%";
        $tax = $income * 20 / 100;
    }
    else
    {
        $rate = "30%";
        $tax = $income * 30 / 100;
    }

    echo "<h3>Income Tax Details</h3>";
    echo "Annual Income: ₹" . $income . "<br>";
    echo "Tax Rate: " . $rate . "<br>";
    echo "Income Tax: ₹" . $tax;
}
?>

</body>
</html>