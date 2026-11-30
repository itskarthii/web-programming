<html>
<head>
<title>Student Details</title>
</head>
<body>
<h2>List of S3MCA Students</h2>
<?php
$students = array("Manu", "Vinay", "Karthi", "Abhi", "Anamika");
echo "<table border='1'>";
echo "<tr>";
echo "<th>Sl. No</th>";
echo "<th>Student Name</th>";
echo "</tr>";
for ($i = 0; $i < count($students); $i++)
{
echo "<tr>";
echo "<td>" . ($i + 1) . "</td>";
echo "<td>" . $students[$i] . "</td>";
echo "</tr>";
}
echo "</table>";
?>
</body>
</html>