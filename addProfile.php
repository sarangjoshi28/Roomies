<?php 
    session_start();
    include "config.php";
    $email=$_SESSION['email'];
    $mobno=$_POST['mobno'];
    $age=$_POST['age'];
    $gender=$_POST['gender'];
    $religion=$_POST['religion'];
    $caste=$_POST['caste'];
    $trade=$_POST['trade'];
    $year=$_POST['year'];

    $sql="insert into profile (email,mobno,age,gender,religion,caste,trade,year) values(?,?,?,?,?,?,?,?)";
    $statement=$con->prepare($sql);
    $statement->bind_param("ssssssss",$email,$mobno,$age,$gender,$religion,$caste,$trade,$year);
    if($statement->execute())
    {
        echo'
           <script> alert("profile updated sucessfully");
           </script>';
           header("Location: home.php");
           exit();
        
    }
    else 
    {
         echo '
            <script> alert("profile not updated sucessfully");
           
           </script>';
           header("Location: home.php");
           exit();
            
    }
?>