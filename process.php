<?php
// Function to sanitize user input
function sanitizeInput($data) {
    $data = trim($data);             // Remove whitespace
    $data = stripslashes($data);     // Remove slashes
    $data = htmlspecialchars($data); // Prevent HTML injection
    return $data;
}

// Check if form submitted using POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitizeInput($_POST["name"]);
    $email = sanitizeInput($_POST["email"]);
    $password = sanitizeInput($_POST["password"]);

    // Simple validation
    if (!empty($name) && !empty($email) && !empty($password)) {
        // Store data in a file
        $file = fopen("registrations.txt", "a");
        fwrite($file, "Name: $name | Email: $email | Password: $password\n");
        fclose($file);

        // Success response
        echo "<h3>Registration Successful!</h3>";
        echo "<p>Thank you, <strong>$name</strong>. Your details have been stored.</p>";
        echo "<a href='index.html'>Go Back</a>";
    } else {
        // Error response
        echo "<h3>Error: Please fill all fields!</h3>";
        echo "<a href='index.html'>Try Again</a>";
    }
} else {
    echo "<h3>Invalid Request Method. Please submit the form.</h3>";
    echo "<a href='index.html'>Back to Form</a>";
}
?>
