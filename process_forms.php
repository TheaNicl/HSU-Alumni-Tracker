<?php
include('db.php'); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Sanitize input data to prevent SQL injection
    $full_name = mysqli_real_escape_string($conn, $_POST['first_name'] . ' ' . $_POST['middle_name'] . ' ' . $_POST['last_name']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $sex = mysqli_real_escape_string($conn, $_POST['sex']);
    $birthdate = mysqli_real_escape_string($conn, $_POST['birthdate']);
    $home_address = mysqli_real_escape_string($conn, $_POST['home_address']);  
    $contact_number = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $school_year_graduated = mysqli_real_escape_string($conn, $_POST['school_year_graduated']);
    $track = mysqli_real_escape_string($conn, $_POST['track']);
    $strand = mysqli_real_escape_string($conn, $_POST['strand']);
    $school = mysqli_real_escape_string($conn, $_POST['school']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $college_level = mysqli_real_escape_string($conn, $_POST['college_level']);
    $signature = mysqli_real_escape_string($conn, $_POST['signature']);  // E-signature

    // Check for empty fields
    if (
        empty($full_name) || empty($age) || empty($sex) || empty($birthdate) || empty($home_address) || empty($contact_number) ||
        empty($email) || empty($school_year_graduated) || empty($track) || empty($strand) || empty($school) ||
        empty($course) || empty($college_level) || empty($signature)
    ) {
        echo "<p style='color:red;'>All fields are required!</p>";
        exit;
    }

    // Prepare the SQL query
    $sql = "INSERT INTO alumni_information 
            (full_name, age, sex, birthdate, home_address, contact_number, email, school_year_graduated, track, strand, school, course, college_level, signature)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {

        // Bind the parameters to the query
        $stmt->bind_param(
            'sissssssssssss',
            $full_name,
            $age,
            $sex,
            $birthdate,
            $home_address,
            $contact_number,
            $email,
            $school_year_graduated,
            $track,
            $strand,
            $school,
            $course,
            $college_level,
            $signature
        );

        // Execute the query and check for success
        if ($stmt->execute()) {
            session_unset(); 
            session_destroy(); 

            // Redirect to document.php with a success message
            header("Location: document.php?status=success");
            exit;
        } else {
            echo "<p style='color:red;'>Error: " . htmlspecialchars($stmt->error) . "</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color:red;'>Error: Could not prepare the SQL query.</p>";
    }

    $conn->close();
}
?>
