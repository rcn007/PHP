<?php 
 $User=[
    [
        'id'=>101,
        'name'=>'RNC',
        'gender'=>'female',
    ],
    [
        'id'=>102,
        'name'=>'F16',
        'gender'=>'male'
    ],
    [
        'id'=>103,
        'name'=>'MWW',
        'gender'=>'male'
    ],
];
foreach($User as $user){
    echo $user['id']."<br>";
    echo $user['name']."<br>";
    echo $user['gender']."<br>"; 
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <table class="table table-bordered text-center  ">
    <thead class=" font-weight-bold border-5 border-info">
        <tr class="table-dark border-3 border-info">
            <th  scope="col" style="color: rgba(238, 69, 69, 1);">#.ID</th>
            <th  scope="col" style="color: rgba(238, 69, 69, 1);">#.Name</th>
            <th  scope="col" style="color: rgba(238, 69, 69, 1);">#.Gender</th> 
        </tr>
        </div>
        <tr>
            <td class="table-danger">101</td>
            <td class="table-danger">RNC</td>
            <td class="table-danger">Female</td>
        </tr>
        <tr>
            <td class="table-success">102</td>
            <td class="table-success">Kitty</td>
            <td class="table-success">Female</td>
        </tr>
        <tr>
            <td class="table-warning">103</td>
            <td class="table-warning">Tom</td>
            <td class="table-warning">male</td>
        </tr>
        </thead>
    </table>
 </body>
</html>
 