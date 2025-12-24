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


    $id = '';
     $name = '';
    $email = '';
    $phone = '';
    $address = '';


    if($_SERVER['REQUEST_METHOD'] == 'GET'){
       
        //get client data
       
        if(!isset ($_GET["id"])){
            header("location: /myshop/index.php");
            exit;
        }

        $id = $_GET["id"];

        $sql = "select * from clients where id = $id";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if(!$row){
            header("location: /myshop/index.php");
            exit;
        }

        $name = $row["name"];
        $email = $row["email"];
        $phone = $row["phone"];
        $address = $row["address"];
   
}else{

        $id = $_POST["id"];
        $name = $_POST["name"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];
        $address = $_POST["address"];


          if(empty($name)){
            echo '<script> alert("name required"); </script>';
        }
        else{
            
            $query = "UPDATE CLIENTS set name = '$name', email = '$email', phone = '$phone', address = '$address' where id  = $id";

            // echo $query; exit;
            
            $result = $conn->query($query);
            
            if(!$result){
                die("Invalid query: ". $conn->error);
            }      

             echo '<script> alert("client updated"); </script>';
       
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

   <form action="update.php" method="post">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
  <div class="form-group">
    <label for="">Name</label>
    <input type="text" class="form-control" id="" name="name" value="<?php echo $name; ?>">
    
  </div>
  <div class="form-group">
    <label for="exampleInputEmail1">Email address</label>
    <input type="email" class="form-control" name="email" value="<?php echo $email; ?>">
    
  </div>
  <div class="form-group">
    <label for="">Phone</label>
    <input type="text" class="form-control" id="" name="phone" value="<?php echo $phone; ?>">
    
  </div>
  <div class="form-group">
    <label for="">Address</label>
    <input type="text" class="form-control" id="" name="address" value="<?php echo $address; ?>">
    
  </div>
<br>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
 
</div>

</body>
<html></html>