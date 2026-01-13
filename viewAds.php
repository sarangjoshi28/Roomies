<?php
// Assuming you already connected to the database
session_start();
include "config.php";
// Fetch latest 4 ads
$sql = "SELECT * FROM ads ORDER BY id DESC LIMIT 4";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recent Ads</title>
    <style>
        .container {
            width: 600px;
            margin: auto;
        }

        .ad-row {
            display: inline-block;
            width: 48%;
            margin: 1%;
            background-color: #f5f5f5;
            border: 1px solid #ccc;
            padding: 10px;
            vertical-align: top;
            text-align: center;
            border-radius: 10px;
        }

        .ad-row img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }

        h2 {
            font-size: 20px;
            color: #1e3a8a;
        }

        p {
            font-size: 14px;
            color: #333;
        }
    </style>
</head>
<body>

<div class="container">
<?php
while($row = mysqli_fetch_assoc($result)) {
    echo '<div class="ad-row">';
    echo '<img src="uploads/'.$row['image'].'" alt="Ad Image">';
    echo '<h2>₹'.$row['rent'].' / month</h2>';
    echo '<p><strong>Address:</strong> '.$row['address'].'</p>';
    echo '<p><strong>No. of Roommates:</strong> '.$row['no_of_roommates'].'</p>';
    echo '<p><strong>Gender Preference:</strong> '.$row['gender_preference'].'</p>';
    echo '<p><strong>Religion Preference:</strong> '.$row['religion_preference'].'</p>';
    echo '<p><strong>Description:</strong> '.$row['description'].'</p>';
    echo '</div>';
}
?>
</div>

</body>
</html>
