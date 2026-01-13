<?php
session_start();
include "config.php";

// Check if user is logged in
$email = $_SESSION['email'] ?? null;
if (!$email) {
    echo "User not logged in.";
    exit;
}

// Filtering
$filters = [];
$params = [];
$types = "";

// Start query
$sql = "SELECT 'available' AS ad_type, ads.id, ads.email, ads.address, ads.roommates, ads.description, ads.gender_pref, ads.religion_pref, ads.rent, ads.image, profile.caste
        FROM ads
        INNER JOIN signIn ON ads.email = signIn.email
        INNER JOIN profile ON signIn.email = profile.email
        WHERE 1=1";

// Apply filters from POST parameters
if (!empty($_POST['gender_pref'])) {
    $sql .= " AND ads.gender_pref = ?";
    $filters[] = $_POST['gender_pref'];
    $types .= "s";
}
if (!empty($_POST['religion_pref'])) {
    $sql .= " AND ads.religion_pref = ?";
    $filters[] = $_POST['religion_pref'];
    $types .= "s";
}
if (!empty($_POST['caste'])) {
    $sql .= " AND profile.caste = ?";
    $filters[] = $_POST['caste'];
    $types .= "s";
}
if (!empty($_POST['rent'])) {
    $sql .= " AND ads.rent <= ?";
    $filters[] = $_POST['rent'];
    $types .= "d";
}

$sql .= " ORDER BY ads.id DESC";

$statement = $con->prepare($sql);
if ($statement === false) {
    echo "Error preparing statement: " . $con->error;
    exit;
}

if (!empty($filters)) {
    $statement->bind_param($types, ...$filters);
}

$statement->execute();
$result = $statement->get_result();
?>

<!-- Now HTML starts for displaying ads -->

<div class="ads-container" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin: 40px 0;">

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "
        <div class='ad-card' style='border: 1px solid #ccc; border-radius: 8px; width: 300px; padding: 20px; background: #f9f9f9; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);'>
            <h3>Available Room</h3>
            <img src='uploads/{$row['image']}' alt='Room Image' style='width:100%; height:200px; object-fit:cover; border-radius:8px; margin-bottom:10px;'>
            <p><strong>Address:</strong> {$row['address']}</p>
            <p><strong>No. of Roommates:</strong> {$row['roommates']}</p>
            <p><strong>Description:</strong> {$row['description']}</p>
            <p><strong>Gender Preference:</strong> {$row['gender_pref']}</p>
            <p><strong>Religion Preference:</strong> {$row['religion_pref']}</p>
            <p><strong>Caste:</strong> {$row['caste']}</p>
            <p><strong>Rent:</strong> ₹{$row['rent']}</p>

            <form action='apply.php' method='POST'>
                <input type='hidden' name='email' value='{$email}'>
                <input type='hidden' name='ad_id' value='{$row['id']}'>
                <input type='hidden' name='appEmail' value='{$row['email']}'>
                <button type='submit' class='apply-btn' style='margin-top:10px;'>Apply</button>
            </form>
        </div>
        ";
    }
} else {
    echo "<p>No ads found matching your filters.</p>";
}
?>
</div>
