
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div style=" background-color: #f5f4f3ff; width: 100%; height: 100%;  display: flex; flex-direction: column; align-items: center;">
        <div class="container mt-4 p-3 shadow " style="background-color: #c0fafcff; width: 80%; height: 100%; border-radius: 10px">
            <form action="" method="post" style="margin-top: 30px;">
                <div class="mb-3">
                    <label for="email" class="form-label" style="font-weight: bold;">Email</label>
                    <input id="email" class="form-control" type="email" name="email" placeholder="Enter email..." required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label" style="font-weight: bold;">Password</label>
                    <input id="password" class="form-control" type="password" name="password" placeholder="Enter password..." required>
                </div>
                <div class="mb-3">
                    <label for="Repeatpassword" class="form-label" style="font-weight: bold;">Repeat Password</label>
                    <input id="Repeatpassword" class="form-control" type="password" name="Repeatpassword" placeholder="Repeat password..." required>
                </div>
                <p style="font-size: small; margin: 30px;">by creating an account you agree to our terms <a href="" style="color: blue;">Terms & Privacy</a></p>
                <div class="text-center">
                    <button class="btn btn-success" type="submit" style="width: 100%;">Register</button>
                </div>
            </form>
        </div>
        <p style="font-size: small; margin: 40px; text-align: center;">Already have an account? <a href="">Login</a></p>
    <div>
</body>


<?php
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$Repeatpassword = $_POST['Repeatpassword'] ?? '';
if ($password !== $Repeatpassword) {
    echo "<script>alert('Passwords do not match. Please try again.'); window.history.back();</script>";
    exit();
}
?>

<body style="background-color: #f5f4f3ff ;">
     <div class="container mt-4 p-3 shadow " style="background-color: #c0fafcff; width: 100%; height: 100%; border-radius: 10px;">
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
