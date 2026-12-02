<!DOCTYPE html>
<html>
<head>
    <title>Student Mark Calculator</title>
</head>
<body>
<center>

<h2>Student Mark Calculator</h2>

<form method="post">

    Enter Student Name:
    <input type="text" name="sname" required>
    <br><br>

    Enter Subject 1 Mark:
    <input type="number" name="m1" min="0" max="100" required>
    <br><br>

    Enter Subject 2 Mark:
    <input type="number" name="m2" min="0" max="100" required>
    <br><br>

    Enter Subject 3 Mark:
    <input type="number" name="m3" min="0" max="100" required>
    <br><br>

    <input type="submit" name="submit" value="Calculate">

</form>

<?php

if(isset($_POST['submit']))
{
    $name = htmlspecialchars($_POST['sname']);

    $m1 = (int)$_POST['m1'];
    $m2 = (int)$_POST['m2'];
    $m3 = (int)$_POST['m3'];



    if($m1 < 35)
        $g1 = "Fail";
    else if($m1 >= 90)
        $g1 = "A+";
    else if($m1 >= 80)
        $g1 = "A";
    else if($m1 >= 70)
        $g1 = "B";
    else if($m1 >= 60)
        $g1 = "C";
    else if($m1 >= 50)
        $g1 = "D";
    else
        $g1 = "E";

    if($m2 < 35)
        $g2 = "Fail";
    else if($m2 >= 90)
        $g2 = "A+";
    else if($m2 >= 80)
        $g2 = "A";
    else if($m2 >= 70)
        $g2 = "B";
    else if($m2 >= 60)
        $g2 = "C";
    else if($m2 >= 50)
        $g2 = "D";
    else
        $g2 = "E";

    if($m3 < 35)
        $g3 = "Fail";
    else if($m3 >= 90)
        $g3 = "A+";
    else if($m3 >= 80)
        $g3 = "A";
    else if($m3 >= 70)
        $g3 = "B";
    else if($m3 >= 60)
        $g3 = "C";
    else if($m3 >= 50)
        $g3 = "D";
    else
        $g3 = "E";

 

    $total = $m1 + $m2 + $m3;

    $average = $total / 3;



    if($m1 < 35 || $m2 < 35 || $m3 < 35)
    {
        $grade = "Fail";
    }
    else if($average >= 90)
    {
        $grade = "A+";
    }
    else if($average >= 80)
    {
        $grade = "A";
    }
    else if($average >= 70)
    {
        $grade = "B";
    }
    else if($average >= 60)
    {
        $grade = "C";
    }
    else if($average >= 50)
    {
        $grade = "D";
    }
    else
    {
        $grade = "E";
    }



    echo "<h3>Student Result</h3>";

    echo "Student Name: $name <br><br>";

    echo "Subject 1 Mark: $m1 <br>";
    echo "Subject 1 Grade: $g1 <br><br>";

    echo "Subject 2 Mark: $m2 <br>";
    echo "Subject 2 Grade: $g2 <br><br>";

    echo "Subject 3 Mark: $m3 <br>";
    echo "Subject 3 Grade: $g3 <br><br>";

    echo "Total Marks: $total / 300 <br>";

    echo "Average Marks: " .
         number_format($average, 2) . "<br>";

    echo "Overall Grade: $grade";

}

?>
</center>
</body>
</html>