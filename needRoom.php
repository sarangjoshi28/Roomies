<?php 
    session_start();
    include "config.php";
    $email=$_SESSION['email'];
    $address=$_POST['address'];
    $description=$_POST['description'];
    $genderPref=$_POST['gender_pref'];
    $religionPref=$_POST['religion_pref'];

    $imageName = $_FILES['image']['name'];
    $imageTmpName = $_FILES['image']['tmp_name'];
    $imageFolder = 'needRoom/' . $imageName; // Folder where images will be stored

// Move the uploaded image to the uploads folder
if (move_uploaded_file($imageTmpName, $imageFolder)) {

   
    $sql = "insert into needRoom ( email,address, description, gender_pref, religion_pref, image) 
            values (?,?, ?, ?, ?, ?)";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("ssssss",$email, $address, $description, $genderPref, $religionPref, $imageName);

    if ($stmt->execute()) {
        echo '<script>alert("Ad posted successfully!"); window.location.href="home.php";</script>';
    } else {
        echo '<script>alert("Error posting ad."); window.history.back();</script>';
    }

} else {
    echo '<script>alert("Failed to upload image."); window.history.back();</script>';
}
?>