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


    $name = '';
    $email = '';
    $phone = '';
    $address = '';

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $name = $_POST["name"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];
        $address= $_POST["address"];


        if(empty($name)){
            echo '<script> alert("name required"); </script>';
        }
        else{
            
            $query = "INSERT INTO CLIENTS(name, email, phone, address)" . 
            "VALUES ('$name', '$email', '$phone', '$address')";
            
            $result = $conn->query($query);
            
            if(!$result){
                die("Invalid query: ". $conn->error);
            }      

            header("location: /myshop/index.php");
            exit;
        }


}
?>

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
        <h2>New Client</h2>

   <form action="create.php" method="post">
  <div class="form-group">
    <label for="">Name</label>
    <input type="text" class="form-control" id="" name="name" aria-describedby="">
    
  </div>
  <div class="form-group">
    <label for="exampleInputEmail1">Email address</label>
    <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp">
    
  </div>
  <div class="form-group">
    <label for="">Phone</label>
    <input type="number" class="form-control" id="" name="phone" aria-describedby="">
    
  </div>
  <div class="form-group">
    <label for="">Address</label>
    <input type="text" class="form-control" id="" name="address" aria-describedby="">
    
  </div>
<br>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
 
 </div>

</body>
<html></html>