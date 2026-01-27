<?php
include 'connection.php';
    $id=$_GET['id'];
    $select="SELECT * FROM tbl_employee WHERE id='$id'";
    $rs=$conn->query($select);
    $row=mysqli_fetch_assoc($rs);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body style="background-color:#ffefecff;">
    <div class="container mt-4 p-4 shadow rounded-2" style=" border-radius: 10px; width: 800px; background-color: #facbc3ff ">
        <a href="table.php" class=" btn btn-outline-dark shadow "><i class="fa-solid fa-circle-left"></i></a>
        <h1 class="text-center text-danger fw-bold ">Register Form Edit</h1>
        <form action="update.php " method="post">
            <div class="R-2">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <label for="" class="form-label">Employee Name</label>
                <input name="name" value="<?= $row['name'] ?>" type.="text" class="form-control" placeholder="Enter Employee Name...">
            </div>

            <div class="R-2">
                <label for="" class="form-label">Gender</label>
                <select name="gender" id="" class="form-select">
                    <option value="male" <?= $row['gender']=='male'?'selected':'' ?>>male</option>
                    <option value="female" <?= $row['gender']=='female'?'selected':'' ?>>female</option>
                </select>
            </div>
            <div class="R-2">
                <label for="" class="form-label">Email</label>
                <input name="email" value="<?= $row['email'] ?>" type="text" class="form-control" placeholder="Enter Email...">
            </div>
            <div class="R-2">
                <label for="" class="form-label">Position</label>
                <select name="position" id="" class="form-select">
                    <option value="" disabled selected> ---Select Position--- </option>
                    <option value="manager" <?= $row['position']=='manager'?'selected':'' ?> >Manager</option>
                    <option value="assistant" <?= $row['position']=='assistant'?'selected':'' ?>>Assistant</option>
                    <option value="deverloper" <?= $row['position']=='deverloper'?'selected':'' ?>>deverloper</option>
                    <option value="designer" <?= $row['position']=='designer'?'selected':'' ?>>designer</option>
                    <option value="accountant"<?= $row['position']=='accountant'?'selected':'' ?>>accountant</option>
                    <option value="hr" <?= $row['position']=='hr'?'selected':'' ?>>hr</option>
                    <option value="sales" <?= $row['position']=='sales'?'selected':'' ?>>sales</option>
                    <option value="intern" <?= $row['position']=='intern'?'selected':'' ?>>intern</option>
                </select>
                <!-- 
                 $position=[
                 'maganer'=>'manager',
                 'assistant'=>'assistant',
                 'developer'=>'deverloper',
                 'designer'=>'designer',
                 'accountant'=>'accountant',
                 'hr'=>'hr',
                 'sales'=>'sales',
                 'intern'=>'intern'
                 ];
                 foreach($position as $key=>$value) {
                 echo' <option value="'.$key.'" '.($row['position']==$key?'seleted':'').'>'.$vslue.'</option>
                 }
                 -->
            </div>
            <div class=R-2>
                <label for="" class="form-label">Salary</label>
                <input name="salary" value<?= $row['salary'] ?> type="number" class="form-control" placeholder="Enter Salary...">
            </div>
            <button name="btnupdate" class="btn btn-primary mt-4 fw-bold w-20 d-flex mx-auto">update</button>

    </div>