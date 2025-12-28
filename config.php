<?php
    $conn=mysqli_connect("localhost","root","","db_train_10",3306);
    if($conn){
        echo'<h1>Connection Is Success</h1>';
    }
?>