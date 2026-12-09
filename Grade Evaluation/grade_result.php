<!DOCTYPE html>
<html>
<body>

<?php

$name    = $_POST['name'];
$program = $_POST['program'];
$studnum = $_POST['studnum'];
$grade   = $_POST['grade'];

$point   = "";
$remarks = "";
$img     = "";

// GRADE + IMAGES
if ($grade >= 98 && $grade <= 100) {
    $point = "1.0";
    $remarks = "Excellent";
    $img = "assets/excellent.png";
}
else if ($grade >= 95 && $grade <= 97) {
    $point = "1.25";
    $remarks = "Perfect";
    $img = "assets/Perfect.png";
}
else if ($grade >= 90 && $grade <= 94) {
    $point = "1.75";
    $remarks = "Very Good";
    $img = "assets/Very good.png";
}
else if ($grade >= 85 && $grade <= 89) {
    $point = "2.0";
    $remarks = "Good";
    $img = "assets/good.png";
}
else if ($grade >= 75 && $grade <= 84) {
    $point = "3.0";
    $remarks = "Passed";
    $img = "assets/passed.png";
}
else if ($grade >= 50 && $grade <= 74) {
    $point = "5.0";
    $remarks = "Failed";
    $img = "assets/failed.png";
}
else {
    $point = "Undefined";
    $remarks = "You are not yet enrolled.";
    $img = "assets/Undefined.gif";
}

//OUTPUT
echo "Name: $name<br>";
echo "Program: $program<br>";
echo "Student number: $studnum<br>";
echo "Grade: $grade<br><br>";

echo "Equivalent: $point<br>";
echo "Remarks: $remarks<br><br>";

// Size of images with width + height
echo "<img src='$img' width='200' height='200'>";

?>

</body>
</html>