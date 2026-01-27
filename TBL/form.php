<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body style="background-color: #ffefecff;">
    <div class="container mt-4 p-4 shadow rounded-2" style=" border-radius: 10px; width: 800px; background-color: #facbc3ff ">
        <a href="table.php" class=" btn btn-outline-dark shadow "><i class="fa-solid fa-circle-left"></i></a>
        
        <h1 class="text-center text-danger fw-bold ">Register Form</h1>
        <form action="insert.php " method="post" enctype="multipart/form-data">
            <div class="R-2">
                <label for="" class="form-label">Employee Name</label>
                <input name="name" type="text" class="form-control" placeholder="Enter Employee Name...">
            </div>

            <div class="R-2">
                <label for="" class="form-label">Gender</label>
                <select name="gender" id="" class="form-select">
                    <option value="male">male</option>
                    <option value="female">female</option>
                </select>
            </div>
            <div class="R-2">
                <label for="" class="form-label">Email</label>
                <input name="email" type="text" class="form-control" placeholder="Enter Email...">
            </div>
            <div class="R-2">
                <label for="" class="form-label">Position</label>
                <select name="position" id="" class="form-select">
                    <option value="" disabled selected> ---Select Position--- </option>
                    <option value="manager">Manager</option>
                    <option value="assistant">Assistant</option>
                    <option value="deverloper">deverloper</option>
                    <option value="designer">designer</option>
                    <option value="accountant">accountant</option>
                    <option value="hr">hr</option>
                    <option value="sales">sales</option>
                    <option value="intern">intern</option>
                </select>
            </div>
            <div class=R-2>
                <label for="" class="form-label">Salary</label>
                <input name="salary" type="number" class="form-control" placeholder="Enter Salary...">
            </div>
            <button name="btnsubmit" class="btn btn-primary mt-4 fw-bold w-20 d-flex mx-auto">Submit</button>

    </div>