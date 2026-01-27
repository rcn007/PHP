<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
    <style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .nav{
        width: 100%;
        height: 60px;
        background-color: black;
        display: flex;
        align-items: center;
        justify-content: space-between;

    }
    h4{
        margin-left: 30px;
    }
    .nav ul{
        width: 50%;
        height: 100%;
        display: flex;
        justify-content: space-evenly;
        align-items: center;
    }
    .nav ul li{
        list-style-type: none;
        
    }
    .nav ul li a{
        text-decoration: none;
        color: white;
        font-size: 19px;
        text-transform: capitalize;
    }
    .main{
        width: 70%;
        display: flex;
        flex-direction: column;
        gap: 25px;
    }
    .main-btn{
        display: flex;
        justify-content: space-between;
    }
    .main-btn .btn-right input{
        padding: 7px;
        border-radius: 10px;
    }
    .data-section {
        display: flex;
        gap: 20px;
        margin-top: 20px;
        padding: 20px;
    }
    table{
        table-layout: fixed;
        text-align: center;
    }
    
    </style>
  <body>
      <div class="  nav bg-dark text-white">
          <div>
              <h4>Welcome to my SHOPE</h4>
          </div>
          <ul>
              <li><a href="">home</a></li>
              <li><a href="">about</a></li>
              <li><a href="">service</a></li>
              <li><a href="">other</a></li>
            </ul>
    </div>
    <div class="data-section">
        <div style="width: 30%;">
            <img style="width: 100%" src="../PHP_ETEC/images/mobile-shopping.png" alt="">
        </div>
    <div class="main">
        <h1 style="color: red; font-size:40px; font-style: italic" >please choise Menu</h1>
        <div class="main-btn m-1">
            <div class="btn-left ">
                <button class="btn btn-warning" ">facorite menu</button>
                <button class="btn btn-primary">buy for eat</button>
            </div>
            <div class="btn-right">
                <label for="">search</label>
                <input type="search" name="" id="">
            </div>
        </div>
        <table class="table "  border="2" rules="all">
                <tr class="table-dark">
                        <th>ID</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Price</th>
                        <th>Quality</th>
                </tr>
                <tr class="table-danger">
                        <td>007</td>
                        <td>Ice-cream</td>
                        <td>phnom penh</td>
                        <td>2.00$</td>
                        <td>8/10</td>
                </tr>
                    <tr class="table-success">
                        <td>006</td>
                        <td>matcha</td>
                        <td>phnom penh</td>
                        <td>3.00$</td>
                        <td>10/10</td>
                        
                </tr>
                <tr class="table-info">
                        <td>005</td>
                        <td>Hot pot</td>
                        <td>phnom penh</td>
                        <td>5.00$</td>
                        <td>10/10</td>
                        
                </tr>
                <tr class="table-warning">
                        <td>004</td>
                        <td>tubuki</td>
                        <td>phnom penh</td>
                        <td>1.25$</td>
                        <td>9/10</td>
                </tr>
                
            </table>
    </div>
               
</div>
    </body>
</html>
