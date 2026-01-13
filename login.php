<?php
    session_start();
    include "config.php";
    $email=$_POST['email'];
    if(strpos($email,"@")==false || strpos($email,".")==false)
    {
        echo '<script>alert(invalid email);</script>';
        exit();
    }
    $password=$_POST['password'];
    
    $sql="select * from signIn where email=? and password=?";
    $statement=$con->prepare($sql);
    $statement->bind_param("ss",$email,$password);
    $statement->execute();
    $result=$statement->get_result();
    if($result->num_rows==1)
    {
        $_SESSION['email']=$email;
        header("Location: home.php");
        
    }
    else 
    echo '<scritp>alert("invalid email or password");</script>';

?>