<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body style="background-color: #fcdbd6ff ;">
    <div class="container mt-4 p-4 shadow w-5 " style="background-color: #ffa9d0ff; width: 40%;">
    <h1 style="color: #ff0000;">form</h1>
    <form action="">
      <div class="mb-3">
        <label for="name" class="form-label">Username</label>
        <input id ="name" class="form-control" type="text" placeholder="Enter your username...">
      </div>
      <div class="mb-3">
        <label for="gender" class="form-label">Gemder</label>
        <select name="" id="gender" class="form-control">
          <option value=" disabled select">---other---</option>
          <option value="male">male</option>
          <option value="female">female</option>
        </select>
      </div>
        <div>
          <class="mb-3"> 
            <label for="email" class="form-label">Email</label>
            <input id="email" class="form-control" type="email" placeholder="Enter your email...">
        </div>
        <div class="table text-center table-hover mt-4">
          <button class="btn btn-success">Submit</button>
        </div>
    </form>
  </div>
   
  <table class="table tect-center table-hover mt-4 ">
    <thead>
      <tr class="table-warning">
        <th>Name</th>
        <th>Gender</th>
        <th>Email</th>
      </tr>
      <tr>
        <td>RCN</td>
        <td>famale</td>
        <td>RCNM@example.com</td>
      </tr>
      <td>CLH</td>
        <td>male</td>
        <td>CLH@gmail.com</td>
    </thead>
  </table>
  </body>
</html>