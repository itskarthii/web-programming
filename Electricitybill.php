<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill Calculation</title>
</head>
<body>

<h2>Electricity Bill Rate</h2>

<table border="1">
    <tr>
        <th>UNITS CONSUMED</th>
        <th>AMOUNT</th>
    </tr>

    <tr>
        <td>Below 100</td>
        <td>200</td>
    </tr>

    <tr>
        <td>100-149</td>
        <td>200 + Unit x 50</td>
    </tr>

    <tr>
        <td>150-200</td>
        <td>200 + (50 x 50) + Unit x 75</td>
    </tr>

    <tr>
        <td>Above 200</td>
        <td>200 + (50 x 50) + (50 x 75) + Unit x 1.00</td>
    </tr>
</table>

<br>

<h2>Enter Consumer Details</h2>

<form method="post" action="">

    Name:
    <input type="text" name="name" required>
    <br><br>

    Units:
    <input type="number" name="units" min="0" required>
    <br><br>

    <button type="submit">Submit</button>

</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'] ?? "";
    $units = (int)($_POST['units'] ?? 0);

    echo "<h3>Electricity Bill Details</h3>";

    echo "Name: " . htmlspecialchars($name);

    echo "<br>Units Consumed: " . $units;

    if ($units < 100) {
        $bill = 200;
    }

    elseif ($units < 150) {
        $bill = 200 + ($units * 50);
    }

    elseif ($units <= 200) {
        $bill = 200 + (50 * 50) + (($units - 150) * 75);
    }

    else {
        $bill = 200 + (50 * 50) + (50 * 75) + (($units - 200) * 1.00);
    }

    echo "<br>Electricity Bill: Rs. " . $bill;

}

?>

</body>
</html>
 