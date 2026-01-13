<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RoomieMatch</title>
    <link rel="stylesheet" href="home.css"> <!-- Link to external CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> <!-- For icons -->
</head>
<body>

<header id="header">
    <div class="container">
        <div class="logo">
            Room<span>ies</span>
        </div>

        <nav>
            <a href="filter.html"><i class="fas fa-filter"></i> Filter</a>
            <a href="applied.php"><i class="fas fa-check-circle"></i> Applied</a>
        </nav>

        <div class="profile-button">
            <button onclick="window.location.href='profile.php'">
                <i class="far fa-user-circle"></i>
            </button>
        </div>
    </div>
</header>

<section class="hero-section">
    <h1>Your College Life Starts with the Right Roommate🤝</h1>
    <p>Simple. Fast. Free for All Students.</p>

    <div class="action-cards">
        <div class="card">
            <h2>Have a Room?</h2>
            <button onclick="window.location.href='postAd.html'">Post Your Room ➔</button>
        </div>

        <div class="card">
            <h2>Need a Room?</h2>
            <button onclick="window.location.href='needRoom.html'">Find a Room ➔</button>
        </div>
    </div>
</section>

<section class="ads-section">
    <h2 style="text-align:center; margin-top: 40px;">Available Ads</h2>
    <div class="ads-container" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin: 40px 0;">

        <?php 
        session_start();
        include "config.php";

        // Check if user is logged in
        $email = $_SESSION['email'] ;
       

        // Show ads from both tables (ads and needRoom)
        // Ads from postAd (Available Room)
        $sql1 = "SELECT 'available' AS ad_type,id, email,address, roommates, description, gender_pref, religion_pref, rent, image FROM ads ORDER BY id DESC";
        $statement1 = $con->prepare($sql1);

        if ($statement1) {
            $statement1->execute();
            $result1 = $statement1->get_result();

            if ($result1->num_rows > 0) {
                while ($row = $result1->fetch_assoc()) {
                    echo "
                    <div class='ad-card' style='border: 1px solid #ccc; border-radius: 8px; width: 300px; padding: 20px; background: #f9f9f9; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);'>
                        <h3>Available Room</h3>
                         <img src='uploads/{$row['image']}' alt='Room Image' style='width:100%; height:200px; object-fit:cover; border-radius:8px; margin-bottom:10px;'>
                        <p><strong>Address:</strong> {$row['address']}</p>
                        <p><strong>No. of Roommates:</strong> {$row['roommates']}</p>
                        <p><strong>Description:</strong> {$row['description']}</p>
                        <p><strong>Gender Preference:</strong> {$row['gender_pref']}</p>
                        <p><strong>Religion Preference:</strong> {$row['religion_pref']}</p>
                        <p><strong>Rent:</strong> ₹{$row['rent']}</p>
                       
                          <form action='apply.php' method='POST'>
                          <input type='hidden' name='email' value='{$email}'> <!-- Applicant's email -->
                          <input type='hidden' name='ad_id' value='{$row['id']}'> <!-- Ad ID -->
                          <input type='hidden' name='appEmail' value='{$row['email']}'> <!-- Ad poster's email -->
                          <button type='submit' class='apply-btn'>Apply</button>
                          </form>

                    </div>
                    <br>
                    ";
                }
            } else {
                echo "<p>No Available Rooms posted yet.</p>";
            }
        } else {
            echo "Prepare failed for available room ads: " . $con->error;
        }

        // Ads from needRoom (Need Room)
        $sql2 = "SELECT 'need' AS ad_type, id,email,address, description, gender_pref, religion_pref, image FROM needRoom ORDER BY id DESC";
        $statement2 = $con->prepare($sql2);

        if ($statement2) {
            $statement2->execute();
            $result2 = $statement2->get_result();

            if ($result2->num_rows > 0) {
                while ($row = $result2->fetch_assoc()) {
                    echo "
                    <div class='ad-card' style='border: 1px solid #ccc; border-radius: 8px; width: 300px; padding: 20px; background: #f9f9f9; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);'>
                        <h3>Need Room</h3>
                        <img src='needRoom/{$row['image']}' alt='Room Image' style='width:100%; height:200px; object-fit:cover; border-radius:8px; margin-bottom:10px;'>
                        <p><strong>Address:</strong> {$row['address']}</p>
                        <p><strong>Description:</strong> {$row['description']}</p>
                        <p><strong>Gender Preference:</strong> {$row['gender_pref']}</p>
                        <p><strong>Religion Preference:</strong> {$row['religion_pref']}</p>
                        
                         <form action='apply.php' method='POST'>
                          <input type='hidden' name='email' value='{$email}'> <!-- Applicant's email -->
                          <input type='hidden' name='ad_id' value='{$row['id']}'> <!-- Ad ID -->
                          <input type='hidden' name='appEmail' value='{$row['email']}'> <!-- Ad poster's email -->
                          <button type='submit' class='apply-btn'>Apply</button>
                          </form>

                    </div>
                    <br>
                    ";
                }
            } else {
                echo "<p>No one is currently looking for a room.</p>";
            }
        } else {
            echo "Prepare failed for need room ads: " . $con->error;
        }
        ?>

    </div>
</section>

</body>
</html>
