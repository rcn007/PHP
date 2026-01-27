<?php
class persion{
    private $id;
    private $name;
    private $gender;
    public function data($id,$name,$gender){
        $this->id=$id;
        $this->name=$name;
        $this->gender=$gender;
    }
    public function getId(){
        return $this->id;
    }
    public function getName(){
        return $this->name;
    }
    public function getGender(){
        return $this->gender;
    }
   
}  

$persion=new persion();
if(isset($_POST['btnsubmit'])){
    $persion->data($_POST['id'],$_POST['name'],$_POST['gender']); 
    $id=$persion->getid();
    $name=$persion->getname();
    $gender=$persion->getgender();
   
}
?> 


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    
</head>
<body>

    <div class="container mt-4 p-5 shadow-lg " style="background-color: #fee1dfff  ; border-radius: 10px;" 
    class="btn btn-warning bg-light bg-gradient">

    <button type="button"
            class="btn btn-outline-dark float-end btn-light mb-3"
            data-bs-toggle="modal"
            data-bs-target="#exampleModal">
        +Add Person

    </button>
     <table class="table table-hover text-center align-middle mt-5" style="border: 1px solid #781616ff;">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= $persion->getId() ?></td>
                <td><?= $persion->getName() ?></td>
                <td><?= $persion->getGender() ?></td>
                <td>
                    <button class="btn btn-outline-danger">Delete</button>
                    <button class="btn btn-outline-info">Edit</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
<div class="modal fade"
     id="exampleModal"
     tabindex="-1"
     aria-labelledby="exampleModalLabel"
     aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h1 class="modal-title fs-5 btn-danger" style="color: #781616ff;" role="button" id="exampleModalLabel"> Add Person</h1>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <form action="" method="post">
                <div class="modal-body" style="background-color: #fee1dfff  ;" >
                 


                    <div class="mb-2 ">
                        <label for="id" class="form-label">ID</label>
                        <input type="text"
                               id="id"
                               class="form-control"
                               placeholder="Enter id...">
                    </div>

                    <div class="mb-2">
                        <label for="name" class="form-label">Name</label>
                        <input type="text"
                               id="name"
                               class="form-control" 
                               placeholder="Enter name...">
                    </div>

                    <div class="mb-2">
                        <label for="gender" class="form-label">Gender</label>
                        <select name="id" id="gender" class="form-select">
                            <option value="" disabled selected>---other---</option>
                            <option value="male">male</option>
                            <option value="female">female</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">Close</button>
                    <button type="submit"
                            class="btn btn-primary">Save</button>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>