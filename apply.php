<?php 
session_start();
include "config.php";

// Get form data
$email = $_POST['email'];  // Applicant's email
$appEmail = $_POST['appEmail'];  // Ad poster's email
$ad_id = $_POST['ad_id'];  // Ad ID (from either 'ads' or 'needRoom')

// Debugging: Check if ad_id is being received
if (empty($ad_id)) {
    die('Error: No ad_id received.');
}

echo "Received ad_id: " . $ad_id; // Debugging output

// Insert the application into the 'apply' table
$sql = "INSERT INTO apply (email, appEmail, ad_id) VALUES (?, ?, ?)";
$statement = $con->prepare($sql);

if ($statement === false) {
    // Prepare error
    echo '
        <script>
            alert("Prepare error: ' . $con->error . '");
        </script>
    ';
    header("Location: home.php");
   exit();
}

$statement->bind_param("ssi", $email, $appEmail, $ad_id);

if ($statement->execute()) {
    echo '
    <script>
        alert("Applied successfully");
        
    </script>
';
header("Location: home.php");
  
} else {
    echo '
        <script>
            alert("Execution error: ' . $statement->error . '");
        </script>
    ';
    header("Location: home.php");
    exit();  // Stop further execution if execution fails
}
?>
 
