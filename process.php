<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars(trim($_POST["Name"]));
        $email = htmlspecialchars(trim($_POST["Email"]));
        $gender = isset($_POST["Gender"]) ? htmlspecialchars($_POST["Gender"]) : '';
        $hobbies = isset($_POST["Hobbies"]) ? $_POST["Hobbies"] : [];

        // Sanitize hobbies array
        $hobbies_sanitized = array_map('htmlspecialchars', $hobbies);
        $hobbies_str = !empty($hobbies_sanitized) ? implode(", ", $hobbies_sanitized) : 'None';

        if (!empty($name) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($gender)) {
            $data = "Name: $name | Email: $email | Gender: $gender | Hobbies: $hobbies_str" . PHP_EOL;
            file_put_contents('registrations.txt', $data, FILE_APPEND);
            echo "<h2>Registration Successful!</h2>";
            echo "<p>Thank you, <strong>$name</strong>, for registering.</p>";
            echo "<a href='index.html'>Go Back</a>";
        } else {
            echo "<h2>Error: Please fill all required fields correctly.</h2>";
            echo "<a href='index.html'>Try Again</a>";
        }
    }
?>