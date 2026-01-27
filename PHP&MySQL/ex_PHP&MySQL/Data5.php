<?php
$username=$_POST['username']??'';
$gender=$_POST['gender'] ??'';
$email=$_POST['email']??'';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body style="background-color: #fcdbd6ff  ;">
    <div class="container mt-4 p-3 shadow " style="background-color: #ffa9d0ff; width: 100%; height: 100%; border-radius: 10px;">
        <table class="table text-center table-hover mt-4" style="border: 2px solid black;">
            <thead>
                <tr class="table-warning">
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                </tr>
              <tbody>  
                <tr>
                    <td><?= $username ?></td>
                    <td><?= $gender ?></td>
                    <td><?= $email ?></td>
                </tr>
              </tbody>  
            </thead>
        </table>
    </div>
</body>
</html>