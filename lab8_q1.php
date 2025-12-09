<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q1</title>
</head>
<body>

<?php

// Personal details
$name = "MUHAMMAD LUQMAN BIN BAHRIN";     
$matric = "AI230278";  
$course = "Bachelor of Computer Science";
$year = "Year 3";           
$address = "Taman Pelangi,Selandar, Jasin,Melaka"; 
?>

<h2>My Personal Details</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <td><b>Name</b></td>
        <td><?php echo $name; ?></td>
    </tr>
    <tr>
        <td><b>Matric Number</b></td>
        <td><?php echo $matric; ?></td>
    </tr>
    <tr>
        <td><b>Course</b></td>
        <td><?php echo $course; ?></td>
    </tr>
    <tr>
        <td><b>Year of Study</b></td>
        <td><?php echo $year; ?></td>
    </tr>
    <tr>
        <td><b>Address</b></td>
        <td><?php echo $address; ?></td>
    </tr>
</table>

</body>
</html>
