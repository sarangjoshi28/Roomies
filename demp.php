<?php 
session_start();
include "config.php"; // Correct the spelling (it was "confilg.php")

$email = $_SESSION['email'];

// First, check where the user has posted

// Check in postAd table
$sql1 = "SELECT * FROM postAd WHERE email = ?";
$statement1 = $con->prepare($sql1);
$statement1->bind_param("s", $email);
$statement1->execute();
$result1 = $statement1->get_result();

if ($result1->num_rows > 0) {
    // User has posted in postAd --> show ads from needRoom
    $sql2 = "SELECT name, email, mobno FROM needRoom ORDER BY id DESC";
    $statement2 = $con->prepare($sql2);
    $statement2->execute();
    $result2 = $statement2->get_result();

    if ($result2->num_rows > 0) {
        echo "<div style='display: flex; flex-wrap: wrap; gap: 20px;'>"; // Simple arrangement
        while($row = $result2->fetch_assoc()) {
            echo "
                <div style='border: 1px solid #ccc; width: 45%; padding: 20px; margin-bottom: 20px;'>
                    <h2>Name: {$row['name']}</h2>
                    <p>Email: {$row['email']}</p>
                    <p>Mobile: {$row['mobno']}</p>
                </div>
            ";
        }
        echo "</div>";
    } else {
        echo "<p>No people needing room found.</p>";
    }

} else {
    // Check in needRoom table
    $sql3 = "SELECT * FROM needRoom WHERE email = ?";
    $statement3 = $con->prepare($sql3);
    $statement3->bind_param("s", $email);
    $statement3->execute();
    $result3 = $statement3->get_result();

    if ($result3->num_rows > 0) {
        // User has posted in needRoom --> show ads from postAd
        $sql4 = "SELECT address, no_of_roommates, description, gender_preference, religion_preference, rent, image FROM postAd ORDER BY id DESC";
        $statement4 = $con->prepare($sql4);
        $statement4->execute();
        $result4 = $statement4->get_result();

        if ($result4->num_rows > 0) {
            echo "<div style='display: flex; flex-wrap: wrap; gap: 20px;'>"; // Simple arrangement
            while($row = $result4->fetch_assoc()) {
                echo "
                    <div style='border: 1px solid #ccc; width: 45%; padding: 20px; margin-bottom: 20px;'>
                        <h2>Address: {$row['address']}</h2>
                        <p>No. of Roommates: {$row['no_of_roommates']}</p>
                        <p>Description: {$row['description']}</p>
                        <p>Gender Preference: {$row['gender_preference']}</p>
                        <p>Religion Preference: {$row['religion_preference']}</p>
                        <p>Rent: ₹{$row['rent']}</p>
                        <img src='uploads/{$row['image']}' alt='Room Image' style='width: 100%; height: auto; margin-top: 10px;'>
                    </div>
                ";
            }
            echo "</div>";
        } else {
            echo "<p>No rooms posted yet.</p>";
        }

    } else {
        echo "<p>You have not posted any ad yet.</p>";
    }
}

?>
