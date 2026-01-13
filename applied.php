<?php 
    session_start();
    include "config.php";

    // Get the logged-in user's email from the session
    $email = $_SESSION['email'];

    // Corrected SQL query
    $sql = "SELECT signIn.name, apply.email, profile.mobno
            FROM apply 
            INNER JOIN profile ON apply.appEmail = profile.email
            INNER JOIN signIn ON profile.email = signIn.email
            WHERE apply.appEmail = ?";

    // Prepare and bind the statement
    $statement = $con->prepare($sql);
    if ($statement === false) {
        // Output an error if statement preparation fails
        echo "Error preparing statement: " . $con->error;
        exit;
    }

    $statement->bind_param("s", $email); // Bind the email parameter
    $statement->execute();

    // Get the result
    $result = $statement->get_result();

    // Check if there are any results
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '
                <div class="applicant-card">
                    <h1>Name: ' . $row['name'] . '</h1>
                    <h1>Applicant Email: ' . $row['email'] . '</h1>
                    <h1>Mobile No: ' . $row['mobno'] . '</h1>
                </div>
            ';
        }
    } else {
        echo "No applicants found for your ads.";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applicant Details</title>
    <style>
        /* Internal CSS for applicant cards */
        .applicant-card {
            background-color: #dff6ff; /* Light grey background */
            border: 1px solid #ccc; /* Light border */
            border-radius: 8px; /* Rounded corners */
            padding: 20px;
            margin: 10px 0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Light shadow for 3D effect */
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .applicant-card h1 {
            font-size: 18px;
            color: #333;
            margin-bottom: 10px;
        }

        .applicant-card h1:first-child {
            font-weight: bold;
        }
    </style>
</head>
<body>

</body>
</html>
