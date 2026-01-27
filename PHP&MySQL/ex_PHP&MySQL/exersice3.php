<?php
$subject1 = "Mathematics";
$subject2 = "Physics";
$subject3 = "Chemistry";
$subject4 = "English";  
$subject5 = "Biology";
$score1 = 90.5;
$score2 = 88.0;
$score3 = 72.5;
$score4 = 65.0;
$score5 = 55.5;




$total = $score1 + $score2 + $score3 + $score4 + $score5;
$average = $total / 5;




if ($average >= 90 && $average <= 100) {
    $grade = "A";
} elseif ($average >= 80) {
    $grade = "B";
} elseif ($average >= 70) {
    $grade = "C";
} elseif ($average >= 60) {
    $grade = "D";
} elseif ($average >= 50) {
    $grade = "E";
} else {
    $grade = "F";
}
?>




<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <u><h1 style="color: red; font-size:40px;  text-align: center;">Score Calculator</h1></u>
<table class="table table-dark table-striped-columns">

        <tbody style=" border: 2px solid;" >
            <tr>
                <th>Subject</th><th>Score</th>
            </tr>
            <tr>
            <td><?php echo $subject1; ?></td>
            <td><?php echo $score1; ?></td>
    
            </tr>
            <tr>
            <td><?php echo $subject2; ?></td>
            <td><?php echo $score2; ?></td>
            </tr>
            <tr>
            <td><?php echo $subject3; ?></td>
            <td><?php echo $score3; ?></td>
            </tr>
            <tr>
            <td><?php echo $subject4; ?></td>
            <td><?php echo $score4; ?></td>
            </tr>
            <tr>
            <td><?php echo $subject5; ?></td>
            <td><?php echo $score5; ?></td>
            </tr>
            <tr>
            <th style="color: pink; text-align: center; border: 2px solid; border-radius: 5px;">Total</th>
            <th style="color: pink; text-align: center; border: 2px solid; border-radius: 5px;"><?php echo $total; ?></th>
            </tr>
            <tr>
            <th style="color: pink; text-align: center; border: 2px solid; border-radius: 5px;">Average</th>
            <th style="color: pink; text-align: center; border: 2px solid; border-radius: 5px;"><?php echo $average; ?></th>
            </tr>
            <tr>
            <th style="color: pink; text-align: center; border: 2px solid; border-radius: 5px;">Grade</th>
            <th style="color: pink; text-align: center; border: 2px solid; border-radius: 5px;"><?php echo $grade; ?></th>
            </tr>
        </tbody>
    </table>
  </body>
</html>
