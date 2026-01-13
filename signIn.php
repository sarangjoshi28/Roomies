<?php 
    session_start();
    include "config.php";
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql="insert into signIn (name,email,password) values (?,?,?)";
    $statement=$con->prepare($sql);
    $statement->bind_param("sss",$name,$email,$password);
    if($statement->execute())
    {
        $_SESSION['email']=$email;
        header("Location: home.php");

        
    }
    else 
    echo '<script>
    alert("sign unsuccesful");
    </script>';
?>