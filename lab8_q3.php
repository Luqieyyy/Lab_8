<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q3</title>
</head>
<body>

<?php
// Step 1: Create the function
function calculateArea($length, $width) {
    return $length * $width;
}

// Step 2: Call the function with any values (example: 4 and 2)
$length = 4;
$width = 2;

$area = calculateArea($length, $width);
?>

<h3>
    The area of a rectangle with a width of <?php echo $length; ?> 
    and <?php echo $width; ?> is <?php echo $area; ?>
</h3>

</body>
</html>
