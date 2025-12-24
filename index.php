<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container my-5">
        <h2>List of clients</h2>
        <br>
        <a href="/myshop/create.php" class="btn btn-primary">New Client</a>
        <br>
        <br>
        <table class="table">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Created at</th>
                    <th>Action</th>
                </tr>
            </thead>
            
            <tbody>
            
                <?php
                $servername = 'localhost';
                $username = 'root';
                $password = '';
                $database = 'myshop';
                
                //create connection
                $conn = new mysqli($servername, $username, $password, $database);

                if($conn->connect_error){
                    die("connection error: ". $conn->connect_error);
                }

                //fetch all rows from table

                $query = "SELECT * FROM CLIENTS";
                $result = $conn->query($query);
                

                if(!$result){
                die("Invalid query: ". $conn->error);
                }

                while($row = $result->fetch_assoc()){
                    echo "<tr>
                    <td>$row[id]</td>
                    <td>$row[name]</td>
                    <td>$row[email]</td>
                    <td>$row[phone]</td>
                    <td>$row[address]</td>
                    <td>$row[created_at]</td>
                    <td>
                        <a href='/myshop/update.php?id=$row[id]' class='btn btn-warning'>Update</a>
                        <a href='/myshop/delete.php?id=$row[id]' class='btn btn-danger'>Delete</a>
                    </td>
                </tr>";
                }
                ?>
            
            </tbody>

        </table>

    </div>

</body>
</html>