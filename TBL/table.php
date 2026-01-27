
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body style="background-color: #ffefecff;">
    <div class="container mt-4 p-3 shadow  rounded-2 w-75 " style=" border-radius: 10px; background-color: #facbc3ff">
        <form action="form.php" method="get" class="float-end">
        <button type="submit" class="btn btn-outline-dark float-end fw-bold mb-2">
          + Add Person</button>
        </form>
        <form action="form.php" method="post">
        <table class="table text-center table-hover mt-4" style="border: 2px solid black; border-radius: 10px;">
            <thead>
                <tr class="table-warning">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Salary</th> 
                    <th>Actions</th>
                </tr>
              <tbody> 
                <?php
                include 'connection.php';
                $select="SELECT * FROM  tbl_employee";
                $ex=mysqli_query($conn,$select);
                while($row=mysqli_fetch_assoc($ex)){
                    echo'
                <tr>
                    <td>'.$row['id'].'</td>
                    <td>'.$row['name'].'</td>
                    <td>'.$row['gender'].'</td>
                    <td>'.$row['email'].'</td>
                    <td>'.$row['position'].'</td>
                    <td>'.$row['salary'].'</td>

                    <td> 
                    <div class="d-flex justify-content-center gap-2">
                        <form action="delete.php" method="post">
                           <input type="hidden" name="id" value="'.$row['id'].'">
                           <button name="delete" class="btn btn-outline-danger onclick"return comfirm (\'Are you sure?\')">Delete</button>
                        </form>
                           <a href="formedit.php?id='.$row['id'].'" class="btn btn-outline-info">Edit</a>
                    </div>
                    </td>
                </tr>
                    ';
                }
                ?>
              </tbody>  
            </thead>
        </table>
    </div>
</body>
</html>