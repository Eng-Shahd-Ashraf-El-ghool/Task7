<?php
$students = [
    ["Ahmed", 95],
    ["Mohamed", 82],
    ["Ali", 74],
    ["Sara", 61],
    ["Mona", 48]
];
$success = 0;
$fail = 0;
$total = 0;
$studentName = "";
$maxDegree = 0;
foreach ($students as $student) {
    echo $student[0];
    echo "<br>";
    echo $student[1];
    echo "<br>";
    if ($student[1] >= 90) {
    echo "Grade: A";
} elseif ($student[1] >= 80) {
    echo "Grade: B";
} elseif ($student[1] >= 70) {
    echo "Grade: C";
} elseif ($student[1] >= 60) {
    echo "Grade: D";
} else {
    echo "Grade: F";
}
echo "<br><br>";
    if ($student[1] >= 60) {
    $success++;
} else {
    $fail++;
}
$total += $student[1];
if ($student[1] > $maxDegree) {
    $maxDegree = $student[1];
    $studentName = $student[0];
}
}

echo "Number of Success: " . $success;
echo "<br>";
echo "Number of Fail: " . $fail;
echo "<br><br>";

$average = $total / count($students);
echo "Average: " . $average;
echo "<br><br>";


echo "The student with the highest degree is: " . $studentName;
echo "<br>";
echo "Degree: " . $maxDegree;