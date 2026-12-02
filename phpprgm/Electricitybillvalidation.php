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
        <td>0 - 100</td>
        <td>Unit x 1.50</td>
    </tr>

    <tr>
        <td>101 - 200</td>
        <td>(100 x 1.50) + Remaining Units x 2.50</td>
    </tr>

    <tr>
        <td>201 - 300</td>
        <td>(100 x 1.50) + (100 x 2.50) + Remaining Units x 4.00</td>
    </tr>

    <tr>
        <td>Above 300</td>
        <td>(100 x 1.50) + (100 x 2.50) + (100 x 4.00) + Remaining Units x 5.00</td>
    </tr>
</table>

<br>

<h2>Enter Consumer Details</h2>

<form method="post" action="">

    Name:
    <input type="text" name="name">
    <br><br>

    Units:
    <input type="text" name="units">
    <br><br>

    <button type="submit">Submit</button>

</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name'] ?? "");
    $units = trim($_POST['units'] ?? "");

    // Name validation
    if ($name == "") {

        echo "<script>alert('Name is required');</script>";

    }

    // Units validation
    elseif ($units == "" || !is_numeric($units) || $units < 0) {

        echo "<script>alert('Please enter numerical values only in units consumed');</script>";

    }

    else {

        $units = (float)$units;

        echo "<h3>Electricity Bill Details</h3>";

        echo "Name: " . htmlspecialchars($name);

        echo "<br>Units Consumed: " . $units;

        if ($units <= 100) {
            $bill = $units * 1.50;
        }

        elseif ($units <= 200) {
            $bill = (100 * 1.50) +
                    (($units - 100) * 2.50);
        }

        elseif ($units <= 300) {
            $bill = (100 * 1.50) +
                    (100 * 2.50) +
                    (($units - 200) * 4.00);
        }

        else {
            $bill = (100 * 1.50) +
                    (100 * 2.50) +
                    (100 * 4.00) +
                    (($units - 300) * 5.00);
        }

        echo "<br>Electricity Bill: Rs. " . number_format($bill, 2);

    }

}

?>

</body>
</html>
