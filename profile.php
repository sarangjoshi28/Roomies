
<?php 
    session_start();
    include "config.php";
    $email=$_SESSION['email'];
    $sql="select name from signIn where email=?";
    $statement=$con->prepare($sql);
    $statement->bind_param("s",$email);
    $statement->execute();
    $result=$statement->get_result();
    if($result->num_rows==1)
    {
        $row=$result->fetch_assoc();
        $name=$row['name'];
    }
    echo '
    <!DOCTYPE html>
    <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
             <link rel="stylesheet" href="profile.css">
        </head>
        <body>
            <div>
                <h1>Name:-'.$name.'</h1>
                <h1>email:-'.$email.'</h1>
                <button onclick="window.location.href=\'addProfile.html\'">Edit</button>
                <button onclick="window.location.href=\'home.html\'">back</button>
            </div>
        </body>
    </html>
    ';
?>