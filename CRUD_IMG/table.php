<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"  integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"  integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</head>
<body style="background-color: rgb(253, 241, 241);">
    <div class="container mt-4 p-3 shadow  rounded-2 w-75 " style=" border-radius: 10px; background-color: rgb(253, 171, 198)">
      <!-- Button trigger modal -->
      <button type="button" class="btn btn-outline-dark float-end mb-3" data-bs-toggle="modal" data-bs-target="#exampleModal">
       + Add Product
      </button> 
        <table class="table text-center table-hover mt-4" style="border: 2px solid black; border-radius: 10px;">
            <thead>
                <tr class="table-warning " >
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
              <tbody>
                    <?php
                include 'connection.php';
                $select="SELECT * FROM  tbl_product";
                $ex=mysqli_query($conn,$select);
                while($row=mysqli_fetch_assoc($ex)){
                    echo'
                <tr class="align-middle">
                    <td>'.$row['id'].'</td>
                    <td>'.$row['product_name'].'</td>
                    <td>'.$row['qty'].'</td>
                    <td>$ '.$row['price'].'</td>
                    <td>$ '.$row['total'].'</td>
                    <td>
                      <img width="60px" height="55px" class="rounded-circle object-fit-cover" 
                      src="image/'.$row['image'].'" alt="">
                    </td>
                    <td>
                    <div class="d-flex justify-content-center gap-2">
                        <form action="delete.php" method="post">
                           <input type="hidden" name="id" value="'.$row['id'].'">
                           <button name="delete" class="btn btn-outline-danger onclick"return comfirm (\'Are you sure?\')">Delete</button>
                        </form>
                        <button id="edit" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#exampleModal">Edit</button>

                    </div>
                    </td>
                </tr>
                    ';
                }
                ?>
              <!-- Modal -->
              <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel">Modal title</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                    <form action="table.php" method="post" enctype="multipart/form-data">
                      <div class="mb-3">
                        <label for="product_name" class="fw-bold form-label" >Product Name</label> 
                        <input  value="<?= $row['product_name'] ?>" type="text" name="product_name" id="product_name" class="form-control"  placeholder="Product Name...">
                      </div>
                      <div class="mb-3">
                        <label for="qty" class="fw-bold form-label" >Qty</label> 
                        <input  value="<?= $row['qty'] ?>" type="number" name="qty" id="qty" class="form-control" placeholder="Qty...">
                      </div>
                      <div class="mb-3">
                        <label for="price" class="fw-bold form-label" >Price</label> 
                        <input  value="<?= $row['price'] ?>" type="number" name="price" id="prfice" class="form-control" placeholder="Price...">
                      </div>
                      <div class="mb-3">
                        <label for="file" class="fw-bold form-label" >image</label> <br>
                        <img id="image" width="170px" height="170px" class="rounded-circle object-fit-cover" 
                        src="../images/Homemade Strawberry Ice Cream.jpg" alt="">
                        <input value="<?= $row['image'] ?>" type="file" name="file" id="file" class="form-control" >
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      
                      <button  type="submit" name="submit" class="btn btn-primary">Save Change</button>
                      
                    </div>
                  </form>
                  </div>
                </div>
              </div>    
            </thead>
        </table>
    </div>
</body>
</html>
<script>
    $(document).ready(function(){
        $('#file').hide()
        $('#image').click(function(){
            $('#file').click()
        })
        $('#file').change(function(){
            const file=this.files[0];
            if(file){
                const image=URL.createObjectURL(file)
                $('#image').attr('src',image)
            }
        })
    })
</script>
