<?php
$img = "";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <style>
    /* Basic Reset */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 20px;
}

/* Report Container Styling */
.report-container {
    max-width: 900px;
    margin: 0 auto;
    background-color: #fff;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Header and Actions */
.report-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
    margin-bottom: 15px;
}

.report-header h2 {
    margin: 0;
    font-size: 1.5em;
}

/* Buttons Styling */
.btn {
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 3px;
    font-size: 0.9em;
    margin-left: 10px;
    transition: background-color 0.3s;
}

.btn.primary {
    background-color: #007bff; /* Example primary color */
    color: white;
    border: 1px solid #007bff;
}

.btn.secondary {
    background-color: #f8f8f8; /* Example secondary/light color */
    color: #333;
    border: 1px solid #ccc;
}

.btn.primary:hover {
    background-color: #0056b3;
}
.btn.secondary:hover {
    background-color: #e2e6ea;
}


/* Search and Data Controls */
.data-controls {
    display: flex;
    justify-content: flex-end; /* Puts search on the right */
    margin-bottom: 15px;
}

.search-box label {
    font-weight: bold;
    margin-right: 5px;
}

.search-box input[type="text"] {
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 3px;
    width: 150px;
}

/* Table Styling */
.products-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.products-table th, .products-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
}

.products-table th {
    background-color: #f0f0f0;
    color: #333;
    font-weight: bold;
}

.products-table tbody tr:hover {
    background-color: #f9f9f9;
}

/* Align numeric data to the right for better readability */
.products-table td:nth-child(2), /* Inventory */
.products-table td:nth-child(3), /* Unit Price */
.products-table td:nth-child(4)  /* Quantity Sold */
{
    text-align: right;
}
  </style>
  <body>
    <div class="report-container">
        <h1>Best Selling Products</h1>
        <div class="report-header">
            <div class="actions">
                <a href="#" class="btn primary">Download CSV</a>
                <a href="#" class="btn secondary">Email Report</a>
            </div>
        </div>
        <div class="data-section">
            <div class="data-controls">
                <div class="search-box">
                    <label for="search">Search:</label>
                    <input type="text" id="search" placeholder="...">
                </div>
            </div><table class="products-table">
    </div>
<img src="../images/bug.png" alt="image" width="200" height="200">
<table class="table" border="2" rules="all">
               <tr class="table-dark">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Price</th>
                    <th>Quality</th>
               </tr>
               <tr class="table-danger">
                    <td>007</td>
                    <td>Ice-srceam</td>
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