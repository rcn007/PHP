<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body style="background-color: #fcdbd6ff ;">
    <div class="container mt-4 p-4 shadow w-5 " style="background-color: #ffa9d0ff; width: 50%; height: 100%; border-radius: 10px; border: 2px solid black;">
    <h1 style="color: #ff0000;">form</h1>
    <form action="Data.php" method="post">
      <div class="mb-3">
        <label for="name"  class="form-label">Username</label>
        <input id ="name"  name="username" class="form-control" type="text" placeholder="Enter your username...">
      </div>
      <div class="mb-3">
        <label for="gender" class="form-label">Gemder</label>
        <select name="gender" id="gender" class="form-control">
          <option value=" disabled select">---other---</option>
          <option value="male">male</option>
          <option value="female">female</option>
        </select>
      </div>
        <div>
          <class="mb-3"> 
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" class="form-control" type="email" placeholder="Enter your email...">
        </div>
        <div class="table text-center table-hover mt-4">
          <button class="btn btn-success">Submit</button>
        </div>
    </form>
  </div>    
  </body>
</html>