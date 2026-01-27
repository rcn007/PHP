<?php
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$Repeatpassword = $_POST['Repeatpassword'] ?? '';
if ($password !== $Repeatpassword) {
    echo "<script>alert('Passwords do not match. Please try again.'); window.history.back();</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body style="background-color: #f5f4f3ff ;">
     <div class="container mt-4 p-3 shadow " style="background-color: #c0fafcff; width: 100%; height: auto; border-radius: 10px;">
        <table class="table text-center table-hover mt-4" style="border: 2px solid black;">
            <thead>
                <tr class="table table-warning">
                    <th>Email</th>
                    <th>Password</th>
                    <th>Repeat Password</th>
                </tr>
                <tr>
                    <td><?php echo $email; ?></td>
                    <td><?php echo $password; ?></td>
                    <td><?php echo $Repeatpassword; ?></td>
                </tr>
            </thead>
        </table>
    </div>    
</body>
</html>