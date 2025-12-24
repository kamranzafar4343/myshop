<?php

        if(isset ($_GET["id"])){
           
            $id = $_GET["id"];
            
            $servername = 'localhost';
            $username = 'root';
            $password = '';
            $database = 'myshop';

            //create connection
            $conn = new mysqli($servername, $username, $password, $database);

            
            
            $sql = "delete from clients where id = $id";

            // echo $sql; exit;
            
            $conn->query($sql);
            
        }
    
       header("location: /myshop/index.php");
            exit;
?>
